CREATE DATABASE IF NOT EXISTS jobSearch;
USE jobSearch;

-- ========================================================
-- 2. สร้างตารางเก็บข้อมูลผู้สมัครงาน (jobAppl)
-- ========================================================
CREATE TABLE IF NOT EXISTS `jobAppl` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COMMENT 'ชื่อ-นามสกุล',
  `age` INT(3) NOT NULL COMMENT 'อายุ',
  `education` VARCHAR(100) NOT NULL COMMENT 'วุฒิการศึกษา',
  `marital_status` VARCHAR(50) NOT NULL COMMENT 'สถานภาพ (โสด/สมรส/หย่าร้าง)',
  `address` TEXT NOT NULL COMMENT 'ที่อยู่ปัจจุบัน',
  `email` VARCHAR(150) NOT NULL COMMENT 'อีเมลติดต่อ',
  `phone` VARCHAR(50) NOT NULL COMMENT 'เบอร์โทรศัพท์',
  `status` VARCHAR(50) NOT NULL DEFAULT 'รอพิจารณา' COMMENT 'สถานะ: รอพิจารณา / อนุมัติ / ไม่อนุมัติ',
  `resume_img` VARCHAR(255) DEFAULT NULL COMMENT 'ชื่อไฟล์รูปภาพ/เอกสาร Resume',
  `date_added` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่ยื่นใบสมัคร',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- 3. สร้างตารางสมาชิกและผู้ดูแลระบบ (member)
-- ========================================================
CREATE TABLE IF NOT EXISTS `member` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE COMMENT 'ชื่อผู้ใช้งานสำหรับเข้าสู่ระบบ',
  `password` VARCHAR(255) NOT NULL COMMENT 'รหัสผ่าน',
  `email` VARCHAR(150) NOT NULL COMMENT 'อีเมลสมาชิก',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่สมัครสมาชิก',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- 4. บันทึกบัญชีผู้ดูแลระบบ (Admin) เริ่มต้น
-- ========================================================
INSERT INTO `member` (`username`, `password`, `email`) VALUES
('Piyakorn', '0001', 'piyakorn@gmail.com'),
('Wuttipat', '0002', 'wuttipat@gmail.com'),
('Tanutan', '0003', 'tanutan@gmail.com'),
('ferd2540', '1234', 'Ferd2540@Gmail.com')
ON DUPLICATE KEY UPDATE 
  `password` = VALUES(`password`),
  `email` = VALUES(`email`);

-- ========================================================
-- 5. ตัวอย่างข้อมูลผู้สมัครงานเริ่มต้น (Optional Test Data)
-- ========================================================
INSERT INTO `jobAppl` (`name`, `age`, `education`, `marital_status`, `address`, `email`, `phone`, `status`, `resume_img`) VALUES
('สมศักดิ์ ขยันงาน', 28, 'มัธยมศึกษาตอนปลาย', 'โสด', '123 ม.1 ต.ในเมือง อ.เมือง จ.นครศรีธรรมราช', 'somsak@example.com', '0812345678', 'รอพิจารณา', NULL),
('สมใจ ใจมั่น', 35, 'ประกาศนียบัตรวิชาชีพ', 'สมรส', '45/6 ถ.ราชดำเนิน ต.ท่าวัง อ.เมือง จ.นครศรีธรรมราช', 'somjai@example.com', '0898765432', 'อนุมัติ', NULL),
('ไก่ จังครับ', 50, 'ปริญญาโท', 'สมรส', '789 ต.โพธิ์เสด็จ อ.เมือง จ.นครศรีธรรมราช', 'ferd2540@gmail.com', '0963355132', 'ไม่อนุมัติ', NULL);
