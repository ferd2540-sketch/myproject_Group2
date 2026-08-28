<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || $password === '' || $email === '') {
        $errorMessage = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
    } else {
        try {
            $conn = connectDatabase();
            $checkStmt = $conn->prepare("SELECT id FROM `member` WHERE username = ? LIMIT 1");
            if ($checkStmt) {
                $checkStmt->bind_param('s', $username);
                $checkStmt->execute();
                $checkRes = $checkStmt->get_result();

                if ($checkRes && $checkRes->num_rows > 0) {
                    $errorMessage = 'Username นี้ถูกใช้งานแล้ว กรุณาใช้ชื่ออื่น';
                    $checkStmt->close();
                } else {
                    $checkStmt->close();

                    $insertStmt = $conn->prepare("INSERT INTO `member` (`username`, `password`, `email`, `created_at`) VALUES (?, ?, ?, NOW())");
                    if ($insertStmt) {
                        $insertStmt->bind_param('sss', $username, $password, $email);
                        if ($insertStmt->execute()) {
                            $newUserId = $insertStmt->insert_id;
                            $insertStmt->close();

                            $_SESSION['user_id'] = $newUserId;
                            $_SESSION['username'] = $username;
                            $_SESSION['email'] = $email;

                            if (function_exists('setRememberMeCookie')) {
                                setRememberMeCookie($username);
                            }

                            redirect('index.php');
                        } else {
                            $errorMessage = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                            $insertStmt->close();
                        }
                    }
                }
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
    <title>สมัครสมาชิก - MyProject Group</title>
    <link rel="stylesheet" href="assetsstyle.css">
    <style>
        body.login-page {
            background: radial-gradient(circle at 50% 50%, #700606 0%, #4a0000 60%, #200000 100%) !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            padding: 40px 20px;
        }
        .login-card {
            display: flex;
            background: #ffffff;
            width: 100%;
            max-width: 780px;
            min-height: 420px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.55);
            animation: loginCardAppear 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .login-form-area {
            flex: 1.05;
            padding: 40px 35px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-area h2 { color: #1e293b; font-size: 1.75rem; font-weight: 700; margin: 0 0 4px 0; }
        .login-form-area .subtitle { color: #64748b; font-size: 0.88rem; margin: 0 0 20px 0; }
        .login-banner {
            flex: 0.95;
            background: #8b1313;
            color: #ffffff;
            padding: 45px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-banner h2 { font-size: 2rem; font-weight: 800; letter-spacing: 0.05em; margin: 0 0 16px 0; color: #ffffff; }
        .login-banner p { font-size: 0.92rem; line-height: 1.7; opacity: 0.95; margin: 0; color: #ffffff; }
        .form-group-login { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
        .form-group-login label { font-size: 0.88rem; font-weight: 600; color: #334155; text-align: left; }
        .form-group-login input {
            width: 100%; height: 42px; padding: 8px 12px; background: #f8fafc;
            border: 1.5px solid #cbd5e1; border-radius: 6px; font-family: 'Sarabun', sans-serif;
            font-size: 0.92rem; box-sizing: border-box; outline: none; transition: all 0.25s ease;
        }
        .form-group-login input:focus { border-color: #8b1313; background: #ffffff; box-shadow: 0 0 0 3px rgba(139, 19, 19, 0.15); }
        .btn-register {
            width: 100%; height: 44px; background-color: #800707; color: #ffffff;
            border: none; border-radius: 6px; font-weight: 700; font-size: 1rem;
            cursor: pointer; box-shadow: 0 4px 12px rgba(128, 7, 7, 0.25); transition: all 0.2s ease; margin-top: 10px;
        }
        .btn-register:hover { background-color: #630505; transform: translateY(-1px); }
        @keyframes loginCardAppear {
            0% { opacity: 0; transform: translateY(30px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @media (max-width: 650px) {
            .login-card { flex-direction: column-reverse; }
            .login-banner, .login-form-area { padding: 30px 25px; }
        }
    </style>
</head>
<body class="login-page">
    <?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-form-area">
                <h2>Register</h2>
                <p class="subtitle">กรุณากรอกข้อมูลเพื่อสร้างบัญชีผู้ใช้ใหม่</p>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-error" style="margin-bottom: 15px; font-size: 0.85rem; padding: 8px 12px;"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <div class="form-group-login">
                        <label>ชื่อผู้ใช้</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" placeholder="กรอกชื่อผู้ใช้" required>
                    </div>
                    <div class="form-group-login">
                        <label>รหัสผ่าน</label>
                        <input type="password" name="password" placeholder="กรอกรหัสผ่าน" required>
                    </div>
                    <div class="form-group-login">
                        <label>อีเมล</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="กรอกอีเมล" required>
                    </div>
                    <button type="submit" class="btn-register">Sign Up</button>
                </form>
            </div>
            <div class="login-banner">
                <h2>JOIN US</h2>
                <p>ร่วมเป็นส่วนหนึ่งของระบบสารสนเทศและรับสมัครงานนักการภารโรง สมัครสมาชิกเพื่อเข้าถึงการยื่นใบสมัครและติดตามสถานะได้อย่างสะดวกรวดเร็ว</p>
            </div>
        </div>
    </div>
</body>
</html>
