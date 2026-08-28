<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$conn = null;
try {
    $conn = connectDatabase();
} catch (Throwable $e) {
    $conn = null;
}

$currentUserIsAdmin = isAdmin();
$currentUserEmail = $_SESSION['email'] ?? '';

if (!$currentUserIsAdmin && empty($currentUserEmail) && $conn) {
    $userId = (int) ($_SESSION['user_id'] ?? 0);
    $emailStmt = $conn->prepare("SELECT email FROM `member` WHERE id = ? LIMIT 1");
    if ($emailStmt) {
        $emailStmt->bind_param('i', $userId);
        $emailStmt->execute();
        $res = $emailStmt->get_result();
        if ($res && $userRow = $res->fetch_assoc()) {
            $currentUserEmail = $userRow['email'];
            $_SESSION['email'] = $currentUserEmail;
        }
        $emailStmt->close();
    }
}

if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
    if ($currentUserIsAdmin) {
        if (isset($_GET['action'], $_GET['id'])) {
            $id = (int) $_GET['id'];
            $act = $_GET['action'];
            $newStatus = ($act === 'approve') ? 'อนุมัติ' : (($act === 'reject') ? 'ไม่อนุมัติ' : 'รอพิจารณา');
            
            $updateStmt = $conn->prepare("UPDATE `jobappl` SET `status` = ? WHERE `id` = ?");
            if ($updateStmt) {
                $updateStmt->bind_param('si', $newStatus, $id);
                $updateStmt->execute();
                $updateStmt->close();
            }
            redirect('admin_manage.php');
        }

        if (isset($_GET['delete'])) {
            $deleteId = (int) $_GET['delete'];
            $delStmt = $conn->prepare("DELETE FROM `jobappl` WHERE `id` = ?");
            if ($delStmt) {
                $delStmt->bind_param('i', $deleteId);
                $delStmt->execute();
                $delStmt->close();
            }
            redirect('admin_manage.php');
        }
    }

    if ($currentUserIsAdmin) {
        $stmt = $conn->prepare("SELECT * FROM `jobappl` ORDER BY `id` DESC");
        $stmt->execute();
        $applications = $stmt->get_result();
    } else {
        $stmt = $conn->prepare("SELECT * FROM `jobappl` WHERE `email` = ? ORDER BY `id` DESC");
        $stmt->bind_param('s', $currentUserEmail);
        $stmt->execute();
        $applications = $stmt->get_result();
    }
} else {
    $applications = null;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $currentUserIsAdmin ? 'จัดการผู้สมัครงาน' : 'สถานะการสมัครงานของฉัน' ?> - MyProject Group</title>
    <link rel="stylesheet" href="assetsstyle.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Sarabun', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
            color: #334155;
        }
        .main-container {
            max-width: 1380px;
            margin: 30px auto 50px auto;
            padding: 0 20px;
        }
        /* แก้ไขแบนเนอร์หัวข้อให้อ่านง่าย คมชัด */
        .banner-header {
            background: linear-gradient(135deg, #800707 0%, #4a0000 100%);
            border-radius: 12px;
            padding: 32px 20px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(74, 0, 0, 0.25);
            margin-bottom: 25px;
        }
        .banner-header h1 {
            color: #ffffff;
            font-size: 1.85rem;
            font-weight: 700;
            margin: 0 0 8px 0;
            letter-spacing: 0.5px;
        }
        .banner-header p {
            color: #fecdd3;
            font-size: 0.95rem;
            margin: 0;
            opacity: 0.95;
        }
        /* กล่องแสดงตารางขนาดเต็มความกว้าง */
        .table-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            padding: 24px;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        .table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            padding: 14px 16px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }
        .table td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
        }
        .table tbody tr:hover {
            background-color: #fcfcfc;
        }
        .text-center {
            text-align: center !important;
        }

        /* ปุ่มและ Badge */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        .btn-resume {
            display: inline-block;
            padding: 4px 10px;
            background-color: #0284c7;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-resume:hover { background-color: #0369a1; }

        .btn-actions {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }
        .btn-act {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-act-app { background: #dcfce7; color: #15803d; }
        .btn-act-app:hover { background: #15803d; color: #ffffff; }

        .btn-act-rej { background: #ffedd5; color: #c2410c; }
        .btn-act-rej:hover { background: #c2410c; color: #ffffff; }

        .btn-act-del { background: #fee2e2; color: #b91c1c; }
        .btn-act-del:hover { background: #b91c1c; color: #ffffff; }
    </style>
</head>
<body>
    <?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>
    
    <div class="main-container">
        <header class="banner-header">
            <h1><?= $currentUserIsAdmin ? 'จัดการผู้สมัครงานนักการภารโรง' : 'สถานะการสมัครงานของฉัน' ?></h1>
            <p><?= $currentUserIsAdmin ? 'รายชื่อผู้สมัครงานทั้งหมดที่ยื่นคำขอเข้ามาในระบบ' : 'ตรวจสอบประวัติและสถานะการสมัครงานที่เชื่อมโยงกับอีเมล: ' . htmlspecialchars($currentUserEmail) ?></p>
        </header>

        <section class="table-card">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">ID</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th class="text-center">อายุ</th>
                            <th>วุฒิการศึกษา</th>
                            <th>เบอร์โทร</th>
                            <th>อีเมล</th>
                            <th class="text-center">Resume</th>
                            <th class="text-center">สถานะ</th>
                            <?php if ($currentUserIsAdmin): ?>
                                <th class="text-center" style="min-width: 170px;">จัดการสถานะ</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($applications && $applications->num_rows > 0): ?>
                            <?php while ($row = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center" style="color: #94a3b8; font-weight: 600;"><?= (int) $row['id'] ?></td>
                                    <td><strong style="color: #0f172a;"><?= htmlspecialchars($row['name']) ?></strong></td>
                                    <td class="text-center"><?= (int) $row['age'] ?> ปี</td>
                                    <td><?= htmlspecialchars($row['education']) ?></td>
                                    <td><?= htmlspecialchars($row['phone']) ?></td>
                                    <td style="color: #64748b;"><?= htmlspecialchars($row['email']) ?></td>
                                    <td class="text-center">
                                        <?php if (!empty($row['resume_img'])): ?>
                                            <a href="uploads/<?= htmlspecialchars($row['resume_img']) ?>" target="_blank" class="btn-resume">ดูไฟล์</a>
                                        <?php else: ?>
                                            <span style="color: #cbd5e1; font-size: 0.85rem;">ไม่มีไฟล์</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status'] === 'อนุมัติ'): ?>
                                            <span class="badge badge-approved">อนุมัติ</span>
                                        <?php elseif ($row['status'] === 'ไม่อนุมัติ'): ?>
                                            <span class="badge badge-rejected">ไม่อนุมัติ</span>
                                        <?php else: ?>
                                            <span class="badge badge-pending">รอพิจารณา</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if ($currentUserIsAdmin): ?>
                                        <td class="text-center">
                                            <div class="btn-actions">
                                                <a href="admin_manage.php?action=approve&id=<?= (int) $row['id'] ?>" class="btn-act btn-act-app">อนุมัติ</a>
                                                <a href="admin_manage.php?action=reject&id=<?= (int) $row['id'] ?>" class="btn-act btn-act-rej">ไม่อนุมัติ</a>
                                                <a href="admin_manage.php?delete=<?= (int) $row['id'] ?>" class="btn-act btn-act-del" onclick="return confirm('ยืนยันการลบรายการนี้?');">ลบ</a>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= $currentUserIsAdmin ? '9' : '8' ?>" class="text-center" style="color: #94a3b8; padding: 40px;">
                                    <?= $currentUserIsAdmin ? 'ยังไม่มีข้อมูลการสมัครงานในระบบ' : 'ไม่พบประวัติการสมัครงานที่ตรงกับอีเมลของคุณ' ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>