<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin_manage.php' : 'index.php');
}

$conn = null;
$errorMessage = '';
$resetNotice = $_SESSION['password_reset_success'] ?? '';
if ($resetNotice !== '') {
    unset($_SESSION['password_reset_success']);
}

try {
    $conn = connectDatabase();
} catch (Throwable $e) {
    $errorMessage = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errorMessage = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } elseif ($conn && $conn instanceof mysqli && !$conn->connect_error) {
        $stmt = $conn->prepare('SELECT id, username, password, email FROM member WHERE username = ? OR email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('ss', $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if ($user['password'] === $password) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    
                    if (function_exists('setRememberMeCookie')) {
                        setRememberMeCookie($username);
                    }
                    
                    redirect(isAdmin() ? 'admin_manage.php' : 'index.php');
                } else {
                    $errorMessage = 'รหัสผ่านไม่ถูกต้อง';
                }
            } else {
                $errorMessage = 'ไม่พบผู้ใช้นี้ในระบบ';
            }
            $stmt->close();
        } else {
            $errorMessage = 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล';
        }
    } else {
        $errorMessage = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - MyProject Group</title>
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

        .login-banner {
            flex: 0.95;
            background: #8b1313;
            color: #ffffff;
            padding: 45px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-banner h2 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            margin: 0 0 16px 0;
            color: #ffffff;
        }

        .login-banner p {
            font-size: 0.92rem;
            line-height: 1.7;
            opacity: 0.95;
            margin: 0;
            color: #ffffff;
        }

        .login-form-area {
            flex: 1.05;
            padding: 40px 35px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form-area h2 {
            color: #1e293b;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0 0 4px 0;
        }

        .login-form-area .subtitle {
            color: #64748b;
            font-size: 0.88rem;
            margin: 0 0 20px 0;
        }

        .form-group-login {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .form-group-login label {
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            text-align: left;
        }

        .form-group-login input[type="text"],
        .form-group-login input[type="password"] {
            width: 100%;
            height: 42px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            font-family: 'Sarabun', sans-serif;
            font-size: 0.92rem;
            box-sizing: border-box;
            outline: none;
            transition: all 0.25s ease;
        }

        .form-group-login input:focus {
            border-color: #8b1313;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(139, 19, 19, 0.15);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 6px 0 10px 0;
            cursor: pointer;
            font-size: 0.85rem;
            color: #475569;
        }

        .checkbox-container input {
            width: 15px;
            height: 15px;
            cursor: pointer;
            accent-color: #8b1313;
        }

        .forgot-pass-wrap {
            text-align: right;
            margin: -6px 0 16px 0;
        }

        .forgot-pass-wrap a {
            color: #8b1313;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }

        .forgot-pass-wrap a:hover {
            text-decoration: underline;
            opacity: 0.85;
        }

        .btn-signin {
            width: 100%;
            height: 44px;
            background-color: #800707;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(128, 7, 7, 0.25);
            transition: all 0.2s ease;
        }

        .btn-signin:hover {
            background-color: #630505;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(128, 7, 7, 0.35);
        }

        .btn-signin:active {
            transform: scale(0.98);
        }

        @keyframes loginCardAppear {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 650px) {
            .login-card {
                flex-direction: column;
            }
            .login-banner, .login-form-area {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body class="login-page">
    <?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-banner">
                <h2>WELCOME</h2>
                <p>ระบบสารสนเทศและรับสมัครงานนักการภารโรง วิทยาลัยอาชีวศึกษานครศรีธรรมราช ยินดีต้อนรับทุกท่านเข้าสู่ระบบ</p>
            </div>

            <div class="login-form-area">
                <h2>Sign in</h2>
                <p class="subtitle">กรุณากรอกข้อมูลเพื่อเข้าสู่ระบบ</p>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-error" style="margin-bottom: 15px; font-size: 0.85rem; padding: 8px 12px;"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <?php if (!empty($resetNotice)): ?>
                    <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 8px 12px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; border-left: 4px solid #22c55e;">
                        <?= htmlspecialchars($resetNotice) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <div class="form-group-login">
                        <label>ชื่อผู้ใช้ หรือ อีเมล</label>
                        <input type="text" name="username" value="<?= isset($_COOKIE['remember_user']) ? htmlspecialchars($_COOKIE['remember_user']) : '' ?>" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" required>
                    </div>

                    <div class="form-group-login">
                        <label>รหัสผ่าน</label>
                        <input type="password" name="password" placeholder="กรอกรหัสผ่าน" required>
                    </div>

                    <label class="checkbox-container">
                        <input type="checkbox" name="remember_me"> จดจำการเข้าสู่ระบบ
                    </label>

                    <div class="forgot-pass-wrap">
                        <a href="forgot_password.php">ลืมรหัสผ่าน?</a>
                    </div>

                    <button type="submit" class="btn-signin">Sign in</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
