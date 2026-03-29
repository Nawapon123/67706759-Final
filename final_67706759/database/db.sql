-- เปลี่ยน [รหัสนักศึกษา] เป็นรหัสของตนเอง เช่น final_db_41970389
CREATE DATABASE IF NOT EXISTS `final_db_67706759`;
USE `final_db_67706759`;

-- โครงสร้างตาราง `members`
CREATE TABLE IF NOT EXISTS `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` varchar(20) NOT NULL COMMENT 'รหัสนักศึกษา/บุคลากร',
  `fullname` varchar(150) NOT NULL COMMENT 'ชื่อ-นามสกุล',
  `faculty` varchar(100) NOT NULL COMMENT 'คณะต้นสังกัด',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP COMMENT 'วันที่เพิ่มข้อมูล',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ข้อมูลตัวอย่างเริ่มต้น
INSERT INTO `members` (`member_id`, `fullname`, `faculty`) VALUES
('41970334', 'อ.ศรทัศน์ อินทรบุตร', 'คณะเทคโนโลยีสารสนเทศ'),
('41970389', 'อ.สิทธิพงษ์ พุทธวงษ์', 'คณะเทคโนโลยีสารสนเทศ');
