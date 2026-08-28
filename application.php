<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

$conn = null;
try {
    $conn = connectDatabase();
} catch (Throwable $e) {
    $conn = null;
}

$successMessage = '';
$errorMessage = '';

// ดึงอีเมลของผู้ใช้หากมีการล็อกอินอยู่ ถ้ายังไม่ล็อกอินจะเป็นค่าว่างให้กรอกเอง
$userEmail = $_SESSION['email'] ?? '';
if (empty($userEmail) && isLoggedIn() && $conn) {
    $userId = (int) ($_SESSION['user_id'] ?? 0);
    $emailStmt = $conn->prepare("SELECT email FROM `member` WHERE id = ? LIMIT 1");
    if ($emailStmt) {
        $emailStmt->bind_param('i', $userId);
        $emailStmt->execute();
        $res = $emailStmt->get_result();
        if ($res && $userRow = $res->fetch_assoc()) {
            $userEmail = $userRow['email'];
            $_SESSION['email'] = $userEmail;
        }
        $emailStmt->close();
    }
}

// จัดการการส่งแบบฟอร์มสมัครงาน
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = (int) ($_POST['age'] ?? 0);
    $education = trim($_POST['education'] ?? '');
    $marital_status = trim($_POST['marital_status'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $resumeImg = null;

    if ($name === '' || $age <= 0 || $education === '' || $marital_status === '' || $address === '' || $email === '' || $phone === '') {
        $errorMessage = 'กรุณากรอกข้อมูลให้ครบถ้วนทุกช่อง';
    } else {
        if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] === UPLOAD_ERR_OK) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
            $fileName = $_FILES['resume_file']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $newFileName = 'resume_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExtension;
                if (move_uploaded_file($_FILES['resume_file']['tmp_name'], $uploadDir . $newFileName)) {
                    $resumeImg = $newFileName;
                }
            }
        }

        if ($conn) {
            $status = 'รอพิจารณา';
            $stmt = $conn->prepare("INSERT INTO `jobappl` (`name`, `age`, `education`, `marital_status`, `address`, `email`, `phone`, `status`, `resume_img`, `date_added`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            if ($stmt) {
                $stmt->bind_param('sisssssss', $name, $age, $education, $marital_status, $address, $email, $phone, $status, $resumeImg);
                if ($stmt->execute()) {
                    $successMessage = 'ส่งใบสมัครงานเรียบร้อยแล้ว';
                } else {
                    $errorMessage = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                }
                $stmt->close();
            }
        } else {
            $errorMessage = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้';
        }
    }
}

// ดึงประวัติเฉพาะเมื่อมีผู้ใช้งานล็อกอินอยู่
$myApplications = null;
if ($conn && isLoggedIn() && !empty($userEmail)) {
    $histStmt = $conn->prepare("SELECT * FROM `jobappl` WHERE `email` = ? ORDER BY `id` DESC");
    if ($histStmt) {
        $histStmt->bind_param('s', $userEmail);
        $histStmt->execute();
        $myApplications = $histStmt->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มสมัครงาน - MyProject Group</title>
    <link rel="stylesheet" href="assetsstyle.css">
    <style>
        .badge { display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 0.85rem; font-weight: 600; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .btn-resume {
            display: inline-block;
            padding: 4px 10px;
            background-color: #0284c7;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .btn-resume:hover {
            background-color: #0369a1;
        }
    </style>
</head>
<body>
    <?php if (file_exists(__DIR__ . '/navbar.php')) include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <header class="page-header">
            <h1>แบบฟอร์มสมัครงานนักการภารโรง</h1>
            <p>กรอกข้อมูลส่วนตัวเพื่อสมัครเข้ารับการพิจารณาในตำแหน่งนักการภารโรง</p>
        </header>

        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success" style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #22c55e;"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-error" style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #dc2626;"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <section class="card form-card">
            <form method="POST" action="application.php" enctype="multipart/form-data">
                <div class="app-form-grid">
                    <div class="form-group">
                        <label for="name">ชื่อ-นามสกุล <span class="required">*</span></label>
                        <input type="text" id="name" name="name" placeholder="กรอกชื่อ-นามสกุล" required>
                    </div>
                    <div class="form-group">
                        <label for="age">อายุ <span class="required">*</span></label>
                        <input type="number" id="age" name="age" min="1" placeholder="อายุ" required>
                    </div>
                    <div class="form-group">
                        <label for="education">วุฒิการศึกษา <span class="required">*</span></label>
                        <select id="education" name="education" required>
                            <option value="">-- เลือก --</option>
                            <option value="มัธยมศึกษาตอนปลาย">มัธยมศึกษาตอนปลาย</option>
                            <option value="ประกาศนียบัตรวิชาชีพ">ประกาศนียบัตรวิชาชีพ</option>
                            <option value="ปริญญาตรี">ปริญญาตรี</option>
                            <option value="ปริญญาโท">ปริญญาโท</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label>สถานภาพ <span class="required">*</span></label>
                        <div class="radio-options">
                            <label class="radio-label"><input type="radio" name="marital_status" value="โสด" checked required> โสด</label>
                            <label class="radio-label"><input type="radio" name="marital_status" value="สมรส"> สมรส</label>
                            <label class="radio-label"><input type="radio" name="marital_status" value="หย่าร้าง"> หย่าร้าง</label>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="address">ที่อยู่ <span class="required">*</span></label>
                        <textarea id="address" name="address" placeholder="กรอกที่อยู่ปัจจุบัน" rows="3" required></textarea>
                    </div>
                    <div class="form-group half-width">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($userEmail) ?>" placeholder="กรอกอีเมล" required>
                    </div>
                    <div class="form-group half-width">
                        <label for="phone">เบอร์โทร <span class="required">*</span></label>
                        <input type="text" id="phone" name="phone" placeholder="กรอกเบอร์โทร" required>
                    </div>
                    <div class="form-group full-width upload-group">
                        <label for="resume_file">แนบไฟล์รูปภาพ Resume / เอกสาร (JPG, PNG, PDF)</label>
                        <input type="file" id="resume_file" name="resume_file" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Submit</button>
                </div>
            </form>
        </section>

        <?php if (isLoggedIn()): ?>
            <!-- แสดงเฉพาะเมื่อผู้ใช้เข้าสู่ระบบเพื่อเช็คสถานะตนเอง -->
            <section class="card" style="margin-top: 30px;">
                <h2 style="color: #8B0000; font-size: 1.25rem; margin-bottom: 15px;">ประวัติและสถานะการสมัครงานของฉัน</h2>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ลำดับ</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>วุฒิการศึกษา</th>
                                <th>เบอร์โทร</th>
                                <th>Resume</th>
                                <th>วันที่ยื่นสมัคร</th>
                                <th>สถานะการพิจารณา</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($myApplications && $myApplications->num_rows > 0): ?>
                                <?php $i = 1; while ($row = $myApplications->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['education']) ?></td>
                                        <td><?= htmlspecialchars($row['phone']) ?></td>
                                        <td>
                                            <?php if (!empty($row['resume_img'])): ?>
                                                <a href="uploads/<?= htmlspecialchars($row['resume_img']) ?>" target="_blank" class="btn-resume">ดูไฟล์</a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 0.85rem;">ไม่มีไฟล์</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['date_added']) ?></td>
                                        <td>
                                            <?php if ($row['status'] === 'อนุมัติ'): ?>
                                                <span class="badge badge-approved">อนุมัติ</span>
                                            <?php elseif ($row['status'] === 'ไม่อนุมัติ'): ?>
                                                <span class="badge badge-rejected">ไม่อนุมัติ</span>
                                            <?php else: ?>
                                                <span class="badge badge-pending">รอพิจารณา</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #64748b; padding: 25px;">ยังไม่มีประวัติการสมัครงานของคุณ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </div>
</body>
</html>