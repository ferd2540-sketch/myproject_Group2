mysql -u root -p << 'EOF'
CREATE DATABASE IF NOT EXISTS `jobsearch` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `jobsearch`;

CREATE TABLE IF NOT EXISTS `jobappl` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `age` INT(3) NOT NULL,
  `education` VARCHAR(100) NOT NULL,
  `marital_status` VARCHAR(50) NOT NULL,
  `address` TEXT NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'รอพิจารณา',
  `resume_img` VARCHAR(255) DEFAULT NULL,
  `date_added` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `member` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

TRUNCATE TABLE `jobappl`;
INSERT INTO `jobappl` (`id`, `name`, `age`, `education`, `marital_status`, `address`, `email`, `phone`, `status`, `resume_img`, `date_added`) VALUES
(1, 'สมศักดิ์ ขยันงาน', 28, 'มัธยมศึกษาตอนปลาย', 'โสด', '123 ม.1 ต.ในเมือง อ.เมือง จ.นครศรีธรรมราช', 'somsak@example.com', '0812345678', 'รอพิจารณา', NULL, '2026-08-15 15:35:00'),
(2, 'สมใจ ใจมั่น', 35, 'ประกาศนียบัตรวิชาชีพ', 'สมรส', '45/6 ถ.ราชดำเนิน ต.ท่าวัง อ.เมือง จ.นครศรีธรรมราช', 'somjai@example.com', '0898765432', 'ไม่อนุมัติ', NULL, '2026-08-15 15:35:00'),
(3, 'ปิยะกรณ์ รอดแก้ว', 56, 'ปริญญาโท', 'โสด', '789 ต.โพธิ์เสด็จ อ.เมือง จ.นครศรีธรรมราช', 'ferd2540@gmail.com', '0963355132', 'ไม่อนุมัติ', NULL, '2026-08-24 23:37:53'),
(4, 'ไก่ จังครับ', 50, 'ปริญญาโท', 'สมรส', '789 ต.โพธิ์เสด็จ อ.เมือง จ.นครศรีธรรมราช', 'ferd2540@gmail.com', '0963355132', 'อนุมัติ', NULL, '2026-08-16 16:19:00');

TRUNCATE TABLE `member`;
INSERT INTO `member` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'Piyakorn', '0001', 'piyakorn@gmail.com', '2026-08-01 10:00:00'),
(2, 'Wuttipat', '0002', 'wuttipat@gmail.com', '2026-08-01 10:00:00'),
(3, 'Tanutan', '0003', 'tanutan@gmail.com', '2026-08-01 10:00:00'),
(4, 'ferd2540', '1234', 'ferd2540@gmail.com', '2026-08-23 16:18:29'),
(5, 'rwrwvr', '1234', 'awrvwar@gmail.com', '2026-08-24 16:58:07'),
(6, 'หึหึหึหึหึหึหึหึ', '1234', 'feel0627546143@gmail.com', '2026-08-24 18:34:52');
EOF
