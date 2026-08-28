<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

try {
    $conn = connectDatabase();
} catch (Exception $e) {
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก - ระบบรับสมัครงานนักการภารโรง</title>
    <!-- เชื่อมโยงไฟล์ CSS ตามชื่อไฟล์จริงของคุณ -->
    <link rel="stylesheet" href="assetsstyle.css">
</head>
<body>
    <?php 
    if (file_exists(__DIR__ . '/navbar.php')) {
        include __DIR__ . '/navbar.php';
    } 
    ?>

    <div class="container">
        <header class="page-header">
            <h1>ยินดีต้อนรับสู่ระบบรับสมัครงานนักการภารโรง</h1>
            <p>แพลตฟอร์มกลางในการเผยแพร่ข้อมูลข่าวสาร และอำนวยความสะดวกในการสมัครงานตำแหน่งนักการภารโรงอย่างเป็นระบบ</p>
        </header>

        <section class="card">
            <h2>เกี่ยวกับเว็บไซต์</h2>
            <p class="small-note">เว็บไซต์นี้ออกแบบขึ้นเพื่อประชาสัมพันธ์ตำแหน่งงาน พร้อมระบบรับสมัครงานออนไลน์และการจัดการข้อมูลผู้สมัครที่มีประสิทธิภาพ</p>
            
            <div class="info-grid">
                <div class="info-box">
                    <h3>เป้าหมาย</h3>
                    <p>ส่งเสริมและพัฒนาทักษะที่จำเป็นในการปฏิบัติงาน พร้อมทั้งสร้างความเข้าใจอันดีต่อบทบาทและความสำคัญของอาชีพนักการภารโรงในสังคม</p>
                </div>
                <div class="info-box">
                    <h3>บริการของเรา</h3>
                    <p>ให้บริการข้อมูลตำแหน่งงาน แบบฟอร์มใบสมัครออนไลน์ ระบบลงทะเบียนเข้าสู่ระบบ และเครื่องมือสำหรับผู้ดูแลระบบในการคัดกรองข้อมูล</p>
                </div>
                <div class="info-box">
                    <h3>ผู้ใช้งานระบบ</h3>
                    <p>รองรับนักเรียน นักศึกษา ผู้ว่างงาน และเจ้าหน้าที่ผู้ดูแลระบบที่ต้องการบริหารจัดการข้อมูลการสมัครงานอย่างแม่นยำ</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
