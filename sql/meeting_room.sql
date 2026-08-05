-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 18, 2024 at 10:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `meeting_room`
--

-- --------------------------------------------------------

--
-- Table structure for table `approve`
--

CREATE TABLE `approve` (
  `approve_id` int(3) NOT NULL COMMENT 'รหัสสถานะการจอง',
  `booking_id` int(3) NOT NULL COMMENT 'รหัสจองห้อง',
  `bstatus` int(3) NOT NULL COMMENT 'รหัสสถานะการจอง',
  `approve_note` text NOT NULL COMMENT 'หมายเหตุ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approve`
--

INSERT INTO `approve` (`approve_id`, `booking_id`, `bstatus`, `approve_note`) VALUES
(9, 31, 2, 'รหัส   B10001 เวลาที่จอง  2024-01-15 17:44:07'),
(10, 32, 2, 'รหัส   B10002 เวลาที่จอง  2024-01-16 07:49:21'),
(11, 33, 2, 'รหัส B10003 เวลาที่จอง 2024-01-16 11:12:48'),
(12, 34, 3, 'รหัส B10004 เวลาที่จอง 2024-01-16 12:12:57');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(2) NOT NULL COMMENT 'รหัสจองห้อง',
  `booking_code` varchar(12) NOT NULL COMMENT 'โค้ดการจอง',
  `booking_date` datetime NOT NULL COMMENT 'วันเวลาที่จอง',
  `subject` varchar(100) NOT NULL COMMENT 'วาระการประชุม/หัวข้อ',
  `nlist` text NOT NULL COMMENT 'ผู้เข้าร่วมประชุม',
  `datemeet` date DEFAULT NULL COMMENT 'วันที่นัดประชุม',
  `s_time` time DEFAULT NULL COMMENT 'เวลาที่เริ่ม',
  `e_time` time DEFAULT NULL COMMENT 'เวลาที่จบ',
  `chairman` varchar(100) NOT NULL COMMENT 'ประธาน',
  `participants` int(4) NOT NULL COMMENT 'จำนวนผู้เข้าประชุม',
  `note` text NOT NULL COMMENT 'เพิ่มเติม',
  `member_id` int(2) NOT NULL COMMENT 'รหัสสมาชิก',
  `room_id` int(2) NOT NULL COMMENT 'รหัสห้อง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `booking_code`, `booking_date`, `subject`, `nlist`, `datemeet`, `s_time`, `e_time`, `chairman`, `participants`, `note`, `member_id`, `room_id`) VALUES
(31, 'B10001', '2024-01-15 17:44:07', 'test', 'test', '2024-01-16', '12:00:00', '14:00:00', 'test', 1, 'test', 1, 2),
(32, 'B10002', '2024-01-16 09:24:44', 'ทดสอบระบบ', 'ทดสอบระบบ', '2024-01-16', '12:00:00', '14:00:00', 'ทดสอบระบบ', 1, 'ทดสอบระบบ', 3, 1),
(33, 'B10003', '2024-01-16 12:37:42', 'test', 'test', '2024-01-16', '09:00:00', '10:00:00', 'test', 1, 'test', 1, 1),
(34, 'B10004', '2024-01-16 13:35:30', 'seezzerrrrrrr', 's', '2024-01-16', '15:30:00', '17:00:00', 's', 1, 's', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `booking_detail`
--

CREATE TABLE `booking_detail` (
  `bd_id` int(3) NOT NULL COMMENT 'รหัสรายละเอียดการจอง',
  `booking_id` int(3) NOT NULL COMMENT 'รหัสจองห้อง',
  `require_id` int(3) NOT NULL COMMENT 'รหัสที่ต้องการ 	'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_detail`
--

INSERT INTO `booking_detail` (`bd_id`, `booking_id`, `require_id`) VALUES
(29, 31, 6),
(30, 31, 7),
(31, 32, 6),
(32, 32, 7),
(39, 34, 5),
(40, 34, 6);

-- --------------------------------------------------------

--
-- Table structure for table `bstatus`
--

CREATE TABLE `bstatus` (
  `bstatus` int(2) NOT NULL COMMENT 'รหัสสถานะการจอง',
  `bname` varchar(50) NOT NULL COMMENT 'สถานะการจอง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bstatus`
--

INSERT INTO `bstatus` (`bstatus`, `bname`) VALUES
(1, 'รออนุมัติ'),
(2, 'อนุมัติ'),
(3, 'ไม่อนุมัติ'),
(4, 'ยกเลิก');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `member_id` int(2) NOT NULL COMMENT 'รหัสสมาชิก',
  `username` varchar(13) NOT NULL COMMENT 'รหัสประจำตัว',
  `password` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'รหัสผ่าน',
  `fname` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'ชื่อจริง',
  `lname` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'นามสกุล',
  `telephone` varchar(11) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'เบอร์โทรศัพท์',
  `email` varchar(100) NOT NULL COMMENT 'อีเมล์',
  `bdate` date NOT NULL COMMENT 'วันเกิด',
  `img` varchar(255) NOT NULL COMMENT 'รูปภาพ',
  `title_id` int(1) NOT NULL COMMENT 'รหัสคำนำหน้า',
  `p_id` int(1) NOT NULL COMMENT 'ตำแหน่งสมาชิก',
  `status` int(1) NOT NULL COMMENT 'สถานะ',
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`member_id`, `username`, `password`, `fname`, `lname`, `telephone`, `email`, `bdate`, `img`, `title_id`, `p_id`, `status`, `reset_token_hash`, `reset_token_expires_at`) VALUES
(1, '1611051541001', '$2y$10$rsrb7q5AfQ/JGWGZ0LV/1uoybsQqlhc76GcR1DaOviI9DwBn5qVnK', 'admin', 'x', '089-4894977', 'llkilluall@gmail.com', '1998-01-31', 'pic_1611051541001.jpg', 1, 1, 1, '0f00d807489155971b2d1038ed440552ccba0284e6fa67bb85e7164fe622d8e4', '2023-12-24 17:39:59'),
(2, '1611051541002', '$2y$10$Q5C5FWIO38THClNtK5YDsOPGTr51GphVgAV5kfQVLcNE6ebvW4qOG', 'member', 'ran', '089-4892222', 'killuakp@hotmail.com', '1999-12-14', 'pic_1611051541002.jpg', 1, 1, 2, NULL, NULL),
(3, '1611051541003', '$2y$10$46jJuSHbuBjNfTyxKVHQbem0bplnLrVv50TSe.Exhn/uOqojzWmQG', 'warintorn', 'choorasri', '087-4532169', 'warintorn.choorasri@gmail.com', '1998-12-31', '', 1, 2, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notice`
--

CREATE TABLE `notice` (
  `notice_id` int(3) NOT NULL COMMENT 'รหัสแจ้งเตือน',
  `notice_subject` varchar(100) NOT NULL COMMENT 'หัวข้อ',
  `notice_detail` text NOT NULL COMMENT 'รายละเอียด',
  `nstatus` int(10) NOT NULL COMMENT 'สถานะแจ้งเตือน',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'สร้างเวลา',
  `member_id` int(3) NOT NULL COMMENT 'สร้างโดย'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notice`
--

INSERT INTO `notice` (`notice_id`, `notice_subject`, `notice_detail`, `nstatus`, `created_at`, `member_id`) VALUES
(5, 'การจองห้องประชุม   รหัส B10001', 'หัวข้อ : test', 1, '2024-01-15 10:44:21', 1),
(6, 'การจองห้องประชุม   รหัส B10002', 'หัวข้อ : ทดสอบระบบ', 1, '2024-01-16 00:55:12', 3),
(7, 'การจองห้องประชุม รหัส B10003', 'หัวข้อ : test', 1, '2024-01-16 04:13:04', 1),
(8, 'การจองห้องประชุม รหัส B10004', 'หัวข้อ : s', 1, '2024-01-16 05:18:04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `position`
--

CREATE TABLE `position` (
  `p_id` int(2) NOT NULL COMMENT 'รหัสประเภทสมาชิก',
  `p_name` varchar(50) NOT NULL COMMENT 'ชื่อตำแหน่งสมาชิก'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `position`
--

INSERT INTO `position` (`p_id`, `p_name`) VALUES
(1, 'นักเรียน/นักศึกษา'),
(2, 'อาจารย์');

-- --------------------------------------------------------

--
-- Table structure for table `reminder`
--

CREATE TABLE `reminder` (
  `reminder_id` int(3) NOT NULL COMMENT 'รหัส',
  `reminder_subject` varchar(150) NOT NULL COMMENT 'เตือนความจำ',
  `status` int(3) NOT NULL COMMENT 'สถานะ',
  `member_id` int(3) NOT NULL COMMENT 'รหัสสมาชิก'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requirement`
--

CREATE TABLE `requirement` (
  `require_id` int(2) NOT NULL COMMENT 'รหัสที่ต้องการ',
  `require_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'ที่ต้องการ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requirement`
--

INSERT INTO `requirement` (`require_id`, `require_name`) VALUES
(1, 'คอมพิวเตอร์'),
(2, 'โปรเจคเตอร์'),
(3, 'สาย HDMI'),
(5, 'ไมโครโฟน'),
(6, 'อาหารว่าง'),
(7, 'เครื่องดื่ม');

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `room_id` int(2) NOT NULL COMMENT 'รหัสห้องประชุม',
  `room_name` varchar(100) NOT NULL COMMENT 'ชื่อห้องประชุม',
  `room_place` varchar(100) NOT NULL COMMENT 'สถานที่',
  `room_capacity` int(3) NOT NULL COMMENT 'จำนวนที่รองรับ',
  `room_detail` text NOT NULL COMMENT 'รายละเอียดห้อง',
  `img` varchar(500) NOT NULL COMMENT 'รูปภาพห้องประชุม',
  `rstatus` int(2) NOT NULL COMMENT 'สถานะห้อง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`room_id`, `room_name`, `room_place`, `room_capacity`, `room_detail`, `img`, `rstatus`) VALUES
(1, 'ห้องประชุม 1', 'อาคาร 1 ชั้น 2', 10, 'ห้องใหญ่ แอร์เย็น', 'pic_682610749.jpg', 1),
(2, 'ห้องประชุม 2', 'อาคาร 1 ชั้น 3', 12, 'ห้องใหญ่', 'pic_636572977.jpg', 1),
(3, 'ห้องประชุม 22', 'อาคาร 1 ชั้น 1', 20, 'w', 'pic_1315294469.png', 3);

-- --------------------------------------------------------

--
-- Table structure for table `rstatus`
--

CREATE TABLE `rstatus` (
  `rstatus` int(2) NOT NULL COMMENT 'รหัสสถานะห้อง',
  `rstatusName` varchar(20) NOT NULL COMMENT 'ชื่อสถานะห้อง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rstatus`
--

INSERT INTO `rstatus` (`rstatus`, `rstatusName`) VALUES
(1, 'ปกติ'),
(3, 'ปิดปรับปรุง');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status` int(2) NOT NULL COMMENT 'รหัสสถานะ',
  `statusName` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'ชื่อสถานะ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status`, `statusName`) VALUES
(1, 'Admin'),
(2, 'Manager'),
(3, 'Member');

-- --------------------------------------------------------

--
-- Table structure for table `title`
--

CREATE TABLE `title` (
  `title_id` int(2) NOT NULL COMMENT 'รหัสคำนำหน้า',
  `title` varchar(50) NOT NULL COMMENT 'คำนำหน้า'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `title`
--

INSERT INTO `title` (`title_id`, `title`) VALUES
(1, 'นาย'),
(2, 'นางสาว'),
(3, 'นาง');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approve`
--
ALTER TABLE `approve`
  ADD PRIMARY KEY (`approve_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `booking_detail`
--
ALTER TABLE `booking_detail`
  ADD PRIMARY KEY (`bd_id`);

--
-- Indexes for table `bstatus`
--
ALTER TABLE `bstatus`
  ADD PRIMARY KEY (`bstatus`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `reset_token_hash` (`reset_token_hash`),
  ADD KEY `mtype_id` (`p_id`),
  ADD KEY `title_id` (`title_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `notice`
--
ALTER TABLE `notice`
  ADD PRIMARY KEY (`notice_id`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `reminder`
--
ALTER TABLE `reminder`
  ADD PRIMARY KEY (`reminder_id`);

--
-- Indexes for table `requirement`
--
ALTER TABLE `requirement`
  ADD PRIMARY KEY (`require_id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `rstatus` (`rstatus`);

--
-- Indexes for table `rstatus`
--
ALTER TABLE `rstatus`
  ADD PRIMARY KEY (`rstatus`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status`);

--
-- Indexes for table `title`
--
ALTER TABLE `title`
  ADD PRIMARY KEY (`title_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approve`
--
ALTER TABLE `approve`
  MODIFY `approve_id` int(3) NOT NULL AUTO_INCREMENT COMMENT 'รหัสสถานะการจอง', AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสจองห้อง', AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `booking_detail`
--
ALTER TABLE `booking_detail`
  MODIFY `bd_id` int(3) NOT NULL AUTO_INCREMENT COMMENT 'รหัสรายละเอียดการจอง', AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `bstatus`
--
ALTER TABLE `bstatus`
  MODIFY `bstatus` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสสถานะการจอง', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `member_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสสมาชิก', AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `notice_id` int(3) NOT NULL AUTO_INCREMENT COMMENT 'รหัสแจ้งเตือน', AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `position`
--
ALTER TABLE `position`
  MODIFY `p_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสประเภทสมาชิก', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reminder`
--
ALTER TABLE `reminder`
  MODIFY `reminder_id` int(3) NOT NULL AUTO_INCREMENT COMMENT 'รหัส', AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `requirement`
--
ALTER TABLE `requirement`
  MODIFY `require_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสที่ต้องการ', AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `room_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสห้องประชุม', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rstatus`
--
ALTER TABLE `rstatus`
  MODIFY `rstatus` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสสถานะห้อง', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `status` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสสถานะ', AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `title`
--
ALTER TABLE `title`
  MODIFY `title_id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'รหัสคำนำหน้า', AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
