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
    <title>เกี่ยวกับ - สมัครงานนักการภารโรง</title>
    <link rel="stylesheet" href="assetsstyle.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>

    <div class="container">
        <header class="page-header">
            <h1>ข้อมูลผู้สร้างโปรเจค</h1>
            <p>รายละเอียดทีมผู้พัฒนาและข้อมูลของวิทยาลัยอาชีวศึกษานครศรีธรรมราช</p>
        </header>

        <section class="card">
            <h2>ทีมผู้พัฒนา</h2>
            <div class="info-grid">
                <div class="info-box">
                    <h3>ผู้จัดทำ</h3>
                    <p>1.นาย.ปิยะกรณ์ รอดแก้ว</p>
                    <p>2.นาย.ทานุฑัด ทิพย์เสภา</p>
                    <p>3.นาย.วุฒิภัทร มากด้วง</p>
                </div>
                <div class="info-box">
                    <h3>หน้าที่</h3>
                    <p>ออกแบบเว็บไซต์, พัฒนาโครงสร้างระบบ, และบริหารจัดการฐานข้อมูล</p>
                </div>
                <div class="info-box">
                    <h3>แนวทาง</h3>
                    <p>มุ่งเน้นความเป็นระเบียบ, ความสวยงาม, และการใช้งานที่ง่ายต่อผู้ใช้</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>วิทยาลัยอาชีวศึกษานครศรีธรรมราช</h2>
            <p class="small-note">วิทยาลัยอาชีวศึกษานครศรีธรรมราชเป็นสถาบันการศึกษาด้านอาชีวศึกษา ที่มุ่งเน้นการพัฒนาทักษะและความพร้อมของนักเรียน นักศึกษา ให้มีความสามารถทางด้านวิชาชีพและนำไปใช้ในภาคอุตสาหกรรมและสังคมได้อย่างมีประสิทธิภาพ</p>
        </section>
    </div>
</body>
</html>
