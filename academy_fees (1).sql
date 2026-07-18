-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2026 at 02:25 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `academy_fees`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `password`, `created_at`) VALUES
(1, 'Super Admin', 'admin', '0192023a7bbd73250516f069df18b500', '2026-06-10 05:20:13');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_type_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `due_date` date NOT NULL,
  `month_year` varchar(7) DEFAULT NULL,
  `status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `fee_type_id`, `amount`, `due_date`, `month_year`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(121, 45, 4, 41.00, '2026-06-24', NULL, 'paid', NULL, '2026-06-09 11:49:41', '2026-06-09 11:49:42'),
(122, 46, 3, 50.00, '2026-06-24', NULL, 'paid', NULL, '2026-06-09 11:51:50', '2026-06-12 05:41:16'),
(125, 46, 4, 50.00, '2026-06-25', NULL, 'paid', NULL, '2026-06-10 05:05:28', '2026-06-14 06:02:06'),
(126, 47, 2, 200.00, '2026-06-25', NULL, 'unpaid', NULL, '2026-06-10 05:05:51', '2026-06-10 05:05:51'),
(129, 51, 1, 2000.00, '2026-06-30', NULL, 'paid', NULL, '2026-06-15 05:23:04', '2026-06-15 05:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `fee_types`
--

CREATE TABLE `fee_types` (
  `id` int(11) NOT NULL,
  `fee_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_types`
--

INSERT INTO `fee_types` (`id`, `fee_name`, `description`, `amount`, `is_active`, `created_at`) VALUES
(1, 'Admission Fee', 'One Time Admission Fee', NULL, 1, '2026-06-07 09:16:59'),
(2, 'Monthly Tuition Fee', 'Monthly Tuition Fee', NULL, 1, '2026-06-07 09:16:59'),
(3, 'Board Registration Fee', 'Board Registration Fee', NULL, 1, '2026-06-07 09:16:59'),
(4, 'Examination Sem-1', 'Examination Semester 1', NULL, 1, '2026-06-07 09:16:59'),
(5, 'Examination Sem-2', 'Examination Semester 2', NULL, 1, '2026-06-07 09:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(30) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','check','online','bank_transfer') NOT NULL,
  `remarks` text DEFAULT NULL,
  `paid_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `receipt_no`, `fee_id`, `student_id`, `amount`, `payment_method`, `remarks`, `paid_at`) VALUES
(80, 'RCP-20260609-78897', 121, 45, 41.00, 'cash', NULL, '2026-06-09 11:49:43'),
(85, 'RCP-20260612-49167', 122, 46, 50.00, 'cash', NULL, '2026-06-12 05:41:16'),
(86, 'RCP-20260612-31437', 122, 46, 50.00, 'cash', NULL, '2026-06-12 05:42:20'),
(87, 'RCP-20260614-51067', 125, 46, 50.00, 'cash', NULL, '2026-06-14 06:02:06'),
(88, 'RCP-20260614-71061', 125, 46, 50.00, 'cash', NULL, '2026-06-14 06:03:27'),
(89, 'RCP-20260615-79812', 129, 51, 2000.00, 'cash', NULL, '2026-06-15 05:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `reg_number` varchar(20) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `course` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `reg_number`, `student_name`, `father_name`, `course`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
(45, 'STU-2026-0001', 'Lachman LD', 'Ganga Ram', 'DIT', '03013875343', 'nb', 'active', '2026-06-09 11:49:34', '2026-06-09 11:49:34'),
(46, 'STU-2026-0046', 'lal', 'shamanlal', 'CIT', '03013875343', 'dsada', 'active', '2026-06-09 11:51:34', '2026-06-09 11:51:34'),
(47, 'STU-2026-0047', 'bvcb', 'fgdtg', 'Special', '03013875343', 'fgdf', 'active', '2026-06-09 11:52:48', '2026-06-09 11:52:48'),
(51, 'STU-2026-0051', 'abdul sami', 'Sardar Ahmed', 'Web Development', '03452175855', 'Alyanii town Daharki', 'active', '2026-06-15 05:17:43', '2026-06-15 05:17:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fee_type_id` (`fee_type_id`);

--
-- Indexes for table `fee_types`
--
ALTER TABLE `fee_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `fee_id` (`fee_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_number` (`reg_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `fee_types`
--
ALTER TABLE `fee_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fees_ibfk_2` FOREIGN KEY (`fee_type_id`) REFERENCES `fee_types` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
