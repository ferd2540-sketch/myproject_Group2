<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$loggedIn = isset($_SESSION['username']) && !empty($_SESSION['username']);
$currentUser = $_SESSION['username'] ?? '';
$isAdmin = isAdmin();
?>
<nav class="navbar">
    <div class="nav-left">
        <a href="index.php" class="brand">MyProject Group</a>
    </div>
    
    <ul class="nav-links">
        <li><a href="index.php">หน้าแรก</a></li>
        <li><a href="job.php">อาชีพ</a></li>

        <?php if (!$isAdmin): ?>
            <li><a href="application.php">สมัครงาน</a></li>
        <?php endif; ?>

        <li><a href="credit.php">ข้อมูลผู้สร้าง</a></li>

        <?php if ($isAdmin): ?>
            <li><a href="admin_manage.php">จัดการผู้สมัคร</a></li>
            <li><a href="member_manage.php">รายการผู้สมัครสมาชิก</a></li>
        <?php endif; ?>
    </ul>

    <div class="auth-area">
        <?php if ($loggedIn): ?>
            <span class="welcome-text">สวัสดี, <?= htmlspecialchars($currentUser) ?></span>
            <a href="logout.php">ออกจากระบบ</a>
        <?php else: ?>
            <a href="register.php">สมัครสมาชิก</a>
            <a href="login.php">เข้าสู่ระบบ</a>
        <?php endif; ?>
    </div>
</nav>
