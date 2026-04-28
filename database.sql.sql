-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 28, 2026 at 04:30 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rku_hostel`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','warden') NOT NULL DEFAULT 'warden'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`) VALUES
(11, NULL, 'admin@gmail.com', '$2y$10$uf4FVBWooi2RknDuQw2x6ebE.qJL/viCQEFU8fap.3zvf8jYoRD3C', 'warden');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `complaint` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `priority` enum('Low','Medium','High') DEFAULT 'Medium',
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `student_id`, `complaint`, `category`, `priority`, `status`, `created_at`) VALUES
(3, 29, 'complaint', 'Electricity', 'Low', 'Resolved', '2026-04-23 04:27:53');

-- --------------------------------------------------------

--
-- Table structure for table `disciplinary_actions`
--

CREATE TABLE `disciplinary_actions` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `action_type` varchar(50) DEFAULT NULL,
  `message` text,
  `issued_by` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `disciplinary_actions`
--

INSERT INTO `disciplinary_actions` (`id`, `student_id`, `action_type`, `message`, `issued_by`, `created_at`) VALUES
(5, 18, 'Strict', 'WE HAVE NOTICED THAT MR. TALARI MANOJ KUMAR (24SOEAI11781) IS RAGGING GIRLS IN RKU CAMPUS THIS LAST WARNING IF YOU REPEAT THIS AGAIN YOU WILL BE SUSPENDED 4 YEARS', 'Admin', '2026-03-24 07:30:24'),
(6, 31, 'Strict', 'due to displane', 'Admin', '2026-04-23 16:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int NOT NULL,
  `fee_title` varchar(255) NOT NULL,
  `description` text,
  `amount` decimal(10,2) NOT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `fee_title`, `description`, `amount`, `due_date`, `created_at`) VALUES
(4, 'SEM FEES FOR HOSTEL AND MESS', 'KINDLY PAY BEFORE THE DUE DATE TO AVAOID ANY ACADAMIC ACTIONS', 35000.00, '2026-03-31', '2026-03-20 17:18:49'),
(5, 'HOSTEL DEPOSITE', 'KINDLY PAY BEFORE DUE DATE', 3000.00, '2026-03-31', '2026-03-21 15:34:08'),
(6, 'EVENT FEES', 'KINDLY PAY 2 DAYS BEFORE EVENT', 1200.00, '2026-03-31', '2026-03-21 15:50:25'),
(7, 'CRICKET GAME FEES TR 2026', '300 FEES', 300.00, '2026-04-30', '2026-04-23 16:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `fee_assignments`
--

CREATE TABLE `fee_assignments` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `fee_id` int NOT NULL,
  `assigned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fee_assignments`
--

INSERT INTO `fee_assignments` (`id`, `student_id`, `fee_id`, `assigned_at`) VALUES
(6, 18, 4, '2026-03-22 16:42:21'),
(7, 18, 6, '2026-03-24 07:24:55'),
(8, 31, 7, '2026-04-23 16:58:16');

-- --------------------------------------------------------

--
-- Table structure for table `fee_payments`
--

CREATE TABLE `fee_payments` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `fee_id` int NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `transaction_id` varchar(255) NOT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `proof_path` varchar(255) DEFAULT NULL,
  `receipt_sent` tinyint(1) DEFAULT '0',
  `paid_by` enum('Student','Parent') DEFAULT 'Student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fee_payments`
--

INSERT INTO `fee_payments` (`id`, `student_id`, `fee_id`, `amount_paid`, `payment_date`, `transaction_id`, `receipt_path`, `status`, `proof_path`, `receipt_sent`, `paid_by`) VALUES
(13, 18, 4, 35000.00, '2026-03-22 16:43:46', '5134684846', NULL, 'Approved', '../receipts/1774197826_WhatsApp Image 2026-03-18 at 21.55.51.jpeg', 0, 'Student'),
(14, 18, 6, 1200.00, '2026-03-24 07:26:02', '65448354848485', NULL, 'Approved', 'receipts/1774337162_WhatsApp Image 2026-03-20 at 22.50.46.jpeg', 0, 'Parent'),
(15, 31, 7, 300.00, '2026-04-23 16:58:57', '615313fcdcghvj', NULL, 'Approved', '../receipts/1776963537_Screenshot (2).png', 0, 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `reason` text,
  `status` varchar(20) DEFAULT 'Unpaid',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fines`
--

INSERT INTO `fines` (`id`, `student_id`, `amount`, `reason`, `status`, `created_at`) VALUES
(6, 17, 1200, 'DAMAGING HOSTEL', 'Paid', '2026-03-20 17:22:53'),
(7, 18, 15000, 'your spending in bathroom daily nearly 5 to 6 hrs what are you doing in the bathroom immediately come to my cabin right now', 'Paid', '2026-04-03 10:27:25'),
(8, 18, 15000, 'your spending in bathroom daily nearly 5 to 6 hrs what are you doing in the bathroom immediately come to my cabin right now', 'Paid', '2026-04-03 10:28:06'),
(9, 31, 500, 'DAMAGING', 'Paid', '2026-04-23 16:48:47');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_requests`
--

CREATE TABLE `maintenance_requests` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `category` enum('Plumbing','Electrical','Furniture','Cleaning','Other') DEFAULT 'Other',
  `description` text NOT NULL,
  `room_no` varchar(50) DEFAULT NULL,
  `status` enum('Pending','In Progress','Resolved') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `maintenance_requests`
--

INSERT INTO `maintenance_requests` (`id`, `student_id`, `category`, `description`, `room_no`, `status`, `created_at`) VALUES
(3, 29, 'Cleaning', 'CLEANING', '1005', 'Resolved', '2026-03-27 09:18:18'),
(4, 29, 'Furniture', 'table was broken', '1005', 'Resolved', '2026-04-03 07:16:42'),
(5, 29, 'Plumbing', 'water not comming', '1005', 'Resolved', '2026-04-13 08:03:25'),
(6, 29, 'Plumbing', 'water', '1005', 'Resolved', '2026-04-23 04:28:52');

-- --------------------------------------------------------

--
-- Table structure for table `mess_menu`
--

CREATE TABLE `mess_menu` (
  `id` int NOT NULL,
  `day_name` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `breakfast` text NOT NULL,
  `lunch` text NOT NULL,
  `snacks` text NOT NULL,
  `dinner` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mess_menu`
--

INSERT INTO `mess_menu` (`id`, `day_name`, `breakfast`, `lunch`, `snacks`, `dinner`, `updated_at`) VALUES
(1, 'Monday', 'BONDA WITH CHUTNEY MILK,TEA', 'DAL,RICE,ONE VEG CURRY,PAPAD', 'POP CORN , TEA AND MILK BOOST', 'SAMBAR,VEG CURRY,BUTTER MILK', '2026-03-27 09:14:09'),
(2, 'Tuesday', 'JEERA RICE TEA AND MILK', 'Not Set', 'Not Set', 'Not Set', '2026-03-27 09:15:50'),
(3, 'Wednesday', 'Not Set', 'Not Set', 'Not Set', 'Not Set', '2026-03-20 15:15:36'),
(4, 'Thursday', 'Not Set', 'Not Set', 'Not Set', 'Not Set', '2026-03-20 15:15:36'),
(5, 'Friday', 'Not Set', 'Not Set', 'Not Set', 'Not Set', '2026-03-20 15:15:36'),
(6, 'Saturday', 'Not Set', 'Not Set', 'Not Set', 'Not Set', '2026-03-20 15:15:36'),
(7, 'Sunday', 'Not Set', 'Not Set', 'Not Set', 'Not Set', '2026-03-20 15:15:36');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `priority` enum('Normal','High','Urgent') DEFAULT 'Normal',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `message`, `priority`, `created_at`) VALUES
(2, 'TOMMORW 23-03-2026 IS A HOLIDAY', 'ON OCCUSION OF MANOJ BIRTHDAY', 'Normal', '2026-03-22 16:49:52'),
(3, 'SPORTS EVENT', 'REGISTER AT SPORTS BUILDING', 'Normal', '2026-03-22 16:50:42');

-- --------------------------------------------------------

--
-- Table structure for table `outpass`
--

CREATE TABLE `outpass` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `out_time` time DEFAULT NULL,
  `in_date` date DEFAULT NULL,
  `in_time` time DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `emergency_contact` varchar(20) DEFAULT NULL,
  `parent_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `outpass`
--

INSERT INTO `outpass` (`id`, `student_id`, `reason`, `date`, `out_time`, `in_date`, `in_time`, `destination`, `emergency_contact`, `parent_status`, `status`, `created_at`) VALUES
(7, 17, 'going to home for vacation', '2026-03-20', '22:58:00', '2026-03-31', '22:02:00', 'Hyderabad', '9848514183', 'Approved', 'Approved', '2026-03-20 17:28:03'),
(8, 17, 'going to bank', '2026-03-22', '22:45:00', '2026-03-22', '05:45:00', 'rajkot', '9848514183', 'Approved', 'Approved', '2026-03-21 16:15:32'),
(9, 18, 'going to bank', '2026-03-22', '22:14:00', '2026-03-22', '04:09:00', 'rajkot', '9398102003', 'Approved', 'Approved', '2026-03-22 16:40:03'),
(10, 29, 'going to bank', '2026-03-27', '15:52:00', '2026-03-27', '20:10:00', 'rajkot', '9848514183', 'Approved', 'Approved', '2026-03-27 09:23:08'),
(11, 31, 'going to home for vacation', '2026-04-23', '22:26:00', '2026-04-30', '22:26:00', 'kammam', '8465870438', 'Approved', 'Approved', '2026-04-23 16:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `room_change_requests`
--

CREATE TABLE `room_change_requests` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `current_room` varchar(10) NOT NULL,
  `new_room_requested` varchar(10) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `admin_remark` text,
  `requested_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `room_change_requests`
--

INSERT INTO `room_change_requests` (`id`, `student_id`, `current_room`, `new_room_requested`, `reason`, `status`, `admin_remark`, `requested_at`, `updated_at`) VALUES
(4, 18, '1008', '1013', 'i want to change room', 'Approved', 'meet warden', '2026-03-22 17:04:49', '2026-03-22 17:05:18');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `enrollment_no` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `hostel` varchar(50) DEFAULT NULL,
  `room_no` varchar(10) DEFAULT NULL,
  `parent_phone` varchar(20) DEFAULT NULL,
  `guardian_name` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `temp_password` varchar(255) DEFAULT NULL,
  `status` enum('pre-registered','registered') DEFAULT 'pre-registered',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `phone`, `enrollment_no`, `gender`, `hostel`, `room_no`, `parent_phone`, `guardian_name`, `photo_path`, `password`, `temp_password`, `status`, `created_at`) VALUES
(18, 'TALARI MANOJ KUMAR', 'mtalari004@rku.ac.in', '9346705014', '24SOEAI11781', 'Male', 'Premium Hostel', '1008', '9398102003', 'MADHU', 'uploads/students/1774197505_WhatsApp Image 2026-03-22 at 22.01.03.jpeg', '$2y$10$5/K55TAPstmDJT9Qamx9B.ri8oX8pPD1nrSc8ksZK0pgzHPtV7vVW', NULL, 'pre-registered', '2026-03-22 16:38:25'),
(24, 'JANGALA NAVEEN', 'njangala506@rku.ac.in', '8186916176', '24SOEAD11731', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '1013', '9848830940', 'JANGALA SRINIVAS RAO', 'uploads/students/1774340938_Screenshot (25).png', '$2y$10$42u2OZqvvMzXKDGV6aCRT.pkQzVaz/gqDxiWKs.YaAz5nxDkq1BsC', NULL, 'pre-registered', '2026-03-24 08:28:58'),
(27, 'THOTHA MANOJ SAI', 'mthotha321@rku.ac.in', '9705579331', '24SOEAI11782', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '1013', '9618456564', 'SWAMY', NULL, '$2y$10$ua2UJLZiJG8/ctshcJId9.IQafIgQ51mx2IHLhslvN5Q9N1xZRudq', 'ajsqUyuAto', 'registered', '2026-03-27 04:20:08'),
(28, 'ITHARAJU GANESH', 'gitaraji838@rku.ac.in', '6302192127', '24SOEAD11730', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '1011', '9705579331', 'ITHARAJU VERIAH', NULL, '$2y$10$xwaQWyZ4bRowoeDM2H6ifOkUjBXcThuuOVRq4wLqn19g7TnA7GXVi', NULL, 'registered', '2026-03-27 07:15:52'),
(29, 'LAXMI NARASIMHA CHARY BODDUPALLY', 'lboddupally446@rku.ac.in', '9618456564', '24SOEAI11738', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '1005', '9848514183', 'ADI NARAYANA CHARY B', NULL, '$2y$10$ey/rNI7ZrQ65S1TxYHj0Y./fdsPVTsUqldA1YfB5LiTsgOQhEcdOC', NULL, 'registered', '2026-03-27 07:28:13'),
(30, 'bunny', 'bunny@rku.ac.in', '9618456564', '24SOEAI11739', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '1013', '9848514183', 'ADI NARAYANA CHARY B', NULL, '$2y$10$vdTKiwitgHKYQmLflFxh7Ov7FaD0UvcQ5dxSgWRcCkoJ5GZGz0H9O', '786682', 'registered', '2026-04-13 08:01:23'),
(31, 'MARUTI VENKATESH', 'vmaruthi330@rku.ac.in', '8106750438', '25SOEAI11373', 'Male', 'MAIN HOSTEL C (AHIMANYU)', '802', '8465870438', 'MARUTHI LINGAIAH', NULL, '$2y$10$u.ehw1ZLuHtZMx78pz3b4uOn0t/Yt.HRmFRAv/fOAPmq7c0eHmQE2', NULL, 'registered', '2026-04-23 16:47:26');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_requests`
--

CREATE TABLE `visitor_requests` (
  `id` int NOT NULL,
  `student_id` int NOT NULL,
  `visitor_name` varchar(255) NOT NULL,
  `relation` varchar(100) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wardens`
--

CREATE TABLE `wardens` (
  `id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wardens`
--

INSERT INTO `wardens` (`id`, `name`, `email`, `password`) VALUES
(2, NULL, 'warden@gmail.com', '$2y$10$mMGRaOy7pVqfvwBCyGwp3.8w.F5HZdqrM5Py3YAwPd7IVwC7RByN.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disciplinary_actions`
--
ALTER TABLE `disciplinary_actions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_assignments`
--
ALTER TABLE `fee_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`fee_id`),
  ADD KEY `fee_id` (`fee_id`);

--
-- Indexes for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fee_id` (`fee_id`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `mess_menu`
--
ALTER TABLE `mess_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `outpass`
--
ALTER TABLE `outpass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_change_requests`
--
ALTER TABLE `room_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `enrollment_no` (`enrollment_no`);

--
-- Indexes for table `visitor_requests`
--
ALTER TABLE `visitor_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `wardens`
--
ALTER TABLE `wardens`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `disciplinary_actions`
--
ALTER TABLE `disciplinary_actions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fee_assignments`
--
ALTER TABLE `fee_assignments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fee_payments`
--
ALTER TABLE `fee_payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mess_menu`
--
ALTER TABLE `mess_menu`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `outpass`
--
ALTER TABLE `outpass`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `room_change_requests`
--
ALTER TABLE `room_change_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `visitor_requests`
--
ALTER TABLE `visitor_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wardens`
--
ALTER TABLE `wardens`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fee_assignments`
--
ALTER TABLE `fee_assignments`
  ADD CONSTRAINT `fee_assignments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fee_assignments_ibfk_2` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD CONSTRAINT `fee_payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fee_payments_ibfk_2` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `maintenance_requests`
--
ALTER TABLE `maintenance_requests`
  ADD CONSTRAINT `maintenance_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_change_requests`
--
ALTER TABLE `room_change_requests`
  ADD CONSTRAINT `room_change_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `visitor_requests`
--
ALTER TABLE `visitor_requests`
  ADD CONSTRAINT `visitor_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
