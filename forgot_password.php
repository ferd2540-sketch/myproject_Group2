<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin_manage.php' : 'index.php');
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $newPassword = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($identifier === '' || $newPassword === '' || $confirmPassword === '') {
        $errorMessage = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } elseif (strlen($newPassword) < 4) {
        $errorMessage = 'รหัสผ่านใหม่ต้องมีความยาวอย่างน้อย 4 ตัวอักษร';
    } elseif ($newPassword !== $confirmPassword) {
        $errorMessage = 'รหัสผ่านยืนยันไม่ตรงกัน';
    } else {
        try {
            $conn = connectDatabase();
            $stmt = $conn->prepare('SELECT id FROM member WHERE username = ? OR email = ? LIMIT 1');
            if ($stmt) {
                $stmt->bind_param('ss', $identifier, $identifier);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    $update = $conn->prepare('UPDATE member SET password = ? WHERE id = ?');
                    if ($update) {
                        $update->bind_param('si', $newPassword, $user['id']);
                        if ($update->execute()) {
                            $_SESSION['password_reset_success'] = 'ตั้งรหัสผ่านใหม่เรียบร้อยแล้ว กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่';
                            redirect('login.php');
                        } else {
                            $errorMessage = 'เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน';
                        }
                        $update->close();
                    } else {
                        $errorMessage = 'เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน';
                    }
                } else {
                    $errorMessage = 'ไม่พบชื่อผู้ใช้หรืออีเมลนี้ในระบบ';
                }
                $stmt->close();
            } else {
                $errorMessage = 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล';
            }
        } catch (Throwable $e) {
            $errorMessage = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลืมรหัสผ่าน - MyProject Group</title>
    <link rel="stylesheet" href="assetsstyle.css">
</head>
<body class="login-page">
    <?php include __DIR__ . '/navbar.php'; ?>

    <div class="container">
        <div class="login-card-container" style="max-width: 720px;">
            <div class="login-left-banner" style="flex: 0.9;">
                <h2>RESET</h2>
                <p>ระบบช่วยเหลือการตั้งรหัสผ่านใหม่สำหรับผู้ใช้ทุกคน หากคุณลืมรหัสผ่าน ให้ยืนยันข้อมูลของคุณเพื่อรีเซ็ตรหัสผ่านอย่างปลอดภัย</p>
            </div>

            <div class="login-right-form" style="flex: 1.1;">
                <h2>ลืมรหัสผ่าน</h2>
                <p class="subtitle">กรอกชื่อผู้ใช้หรืออีเมล และตั้งรหัสผ่านใหม่</p>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; border-left: 4px solid #22c55e;">
                        <?= htmlspecialchars($successMessage) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="forgot_password.php">
                    <label>
                        ชื่อผู้ใช้ หรือ อีเมล
                        <input type="text" name="identifier" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>" required>
                    </label>

                    <label>
                        รหัสผ่านใหม่
                        <input type="password" name="new_password" placeholder="กรอกรหัสผ่านใหม่" required>
                    </label>

                    <label>
                        ยืนยันรหัสผ่านใหม่
                        <input type="password" name="confirm_password" placeholder="กรอกยืนยันรหัสผ่านใหม่" required>
                    </label>

                    <button type="submit" style="margin-top: 10px;">ตั้งรหัสผ่านใหม่</button>
                </form>

                <p style="margin-top: 16px; text-align: center; font-size: 0.9rem;">
                    <a href="login.php" style="color: #8B0000; text-decoration: none; font-weight: 600;">กลับไปเข้าสู่ระบบ</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
