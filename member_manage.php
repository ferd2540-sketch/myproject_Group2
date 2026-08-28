<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (!isAdmin()) {
    redirect('login.php');
}

$conn = null;
$formMessage = '';
$formError = '';

try {
    $conn = connectDatabase();
} catch (Throwable $e) {
    $formError = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้';
}

$editMember = [
    'id' => '',
    'username' => '',
    'email' => '',
];

if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
    // ลบสมาชิก
    if (isset($_GET['delete'])) {
        $deleteId = (int) $_GET['delete'];
        $deleteStmt = $conn->prepare("DELETE FROM `member` WHERE `id` = ?");
        if ($deleteStmt) {
            $deleteStmt->bind_param('i', $deleteId);
            $deleteStmt->execute();
            $deleteStmt->close();
        }
        redirect('member_manage.php');
    }

    // ดึงข้อมูลมาแก้ไข
    if (isset($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        $editStmt = $conn->prepare("SELECT id, username, email FROM `member` WHERE `id` = ?");
        if ($editStmt) {
            $editStmt->bind_param('i', $editId);
            $editStmt->execute();
            $res = $editStmt->get_result();
            if ($res && $res->num_rows > 0) {
                $editMember = $res->fetch_assoc();
            }
            $editStmt->close();
        }
    }

    // บันทึกการเพิ่ม/แก้ไขสมาชิก
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_member') {
        $id = (int) ($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($username === '' || $email === '') {
            $formError = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        } else {
            if ($id > 0) {
                $saveStmt = $conn->prepare("UPDATE `member` SET `username` = ?, `email` = ? WHERE `id` = ?");
                if ($saveStmt) {
                    $saveStmt->bind_param('ssi', $username, $email, $id);
                }
            } else {
                $defaultPass = '1234';
                $saveStmt = $conn->prepare("INSERT INTO `member` (`username`, `password`, `email`, `created_at`) VALUES (?, ?, ?, NOW())");
                if ($saveStmt) {
                    $saveStmt->bind_param('sss', $username, $defaultPass, $email);
                }
            }

            if ($saveStmt && $saveStmt->execute()) {
                $formMessage = $id > 0 ? 'แก้ไขข้อมูลสมาชิกเรียบร้อยแล้ว' : 'เพิ่มสมาชิกใหม่เรียบร้อยแล้ว';
                $editMember = ['id' => '', 'username' => '', 'email' => ''];
                $saveStmt->close();
            } else {
                $formError = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล (Username อาจซ้ำ)';
            }
        }
    }

    $members = $conn->query("SELECT * FROM `member` ORDER BY `id` DESC");
} else {
    $members = null;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการผู้สมัครสมาชิก - MyProject Group</title>
    <link rel="stylesheet" href="assetsstyle.css">
    <style>
        .card { background: #ffffff; border-radius: 8px; border: 1px solid #e0dcdc; border-left: 5px solid #8B0000; padding: 30px; margin-bottom: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card h2 { color: #8B0000; font-size: 1.25rem; margin-bottom: 18px; }
        .form-grid-member { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .form-group-item { display: flex; flex-direction: column; gap: 6px; }
        .form-group-item label { font-weight: 600; font-size: 0.95rem; color: #2d2d2d; }
        .form-group-item input { width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem; box-sizing: border-box; outline: none; }
        .form-group-item input:focus { border-color: #8B0000; }
        .btn-save-member { width: 100%; background-color: #8B0000; color: #ffffff; border: none; padding: 11px; font-size: 1rem; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background-color 0.2s; }
        .btn-save-member:hover { background-color: #660000; }
        .action-link-edit { color: #0284c7; text-decoration: none; margin-right: 8px; }
        .action-link-delete { color: #dc2626; text-decoration: none; }
        .action-link-edit:hover, .action-link-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <?php if (!empty($formMessage)): ?>
            <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; border-left: 4px solid #22c55e;">
                <?= htmlspecialchars($formMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($formError)): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #b91c1c; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; border-left: 4px solid #dc2626;">
                <?= htmlspecialchars($formError) ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2><?= !empty($editMember['id']) ? 'แก้ไขข้อมูลสมาชิก' : 'เพิ่ม/แก้ไขสมาชิก' ?></h2>
            <form method="POST" action="member_manage.php">
                <input type="hidden" name="action" value="save_member">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $editMember['id']) ?>">

                <div class="form-grid-member">
                    <div class="form-group-item">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars((string) $editMember['username']) ?>" placeholder="กรอก Username" required>
                    </div>
                    <div class="form-group-item">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars((string) $editMember['email']) ?>" placeholder="กรอก Email" required>
                    </div>
                </div>

                <button type="submit" class="btn-save-member"><?= !empty($editMember['id']) ? 'บันทึกการแก้ไข' : 'บันทึกข้อมูล' ?></button>
                <?php if (!empty($editMember['id'])): ?>
                    <a href="member_manage.php" style="display: block; text-align: center; margin-top: 10px; color: #8B0000; text-decoration: none;">ยกเลิก</a>
                <?php endif; ?>
            </form>
        </section>

        <section class="card">
            <h2>สมาชิกทั้งหมด</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>วันที่สมัคร</th>
                            <th style="text-align: center;">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($members && $members->num_rows > 0): ?>
                            <?php while ($row = $members->fetch_assoc()): ?>
                                <tr>
                                    <td><?= (int) $row['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                                    <td><?= htmlspecialchars((string) $row['email']) ?></td>
                                    <td><?= htmlspecialchars((string) $row['created_at']) ?></td>
                                    <td style="text-align: center;">
                                        <a href="member_manage.php?edit=<?= (int) $row['id'] ?>" class="action-link-edit">แก้ไข</a>
                                        <a href="member_manage.php?delete=<?= (int) $row['id'] ?>" class="action-link-delete" onclick="return confirm('ต้องการลบสมาชิกนี้ใช่หรือไม่?');">ลบ</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #64748b; padding: 20px;">ยังไม่มีสมาชิกในระบบ</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
