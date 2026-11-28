-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 28, 2026 at 03:36 AM
-- Server version: 8.0.45
-- PHP Version: 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `francois_se460_dev`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `AccountID` int NOT NULL,
  `Username` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Password` varbinary(255) DEFAULT NULL,
  `First_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Last_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Role` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Available_hours_begin` time DEFAULT NULL,
  `Available_hours_end` time DEFAULT NULL,
  `Available_days_begin` date DEFAULT NULL,
  `Available_days_end` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`AccountID`, `Username`, `Password`, `First_name`, `Last_name`, `Role`, `Available_hours_begin`, `Available_hours_end`, `Available_days_begin`, `Available_days_end`) VALUES
(1, 'test_provider', NULL, 'Test', 'Provider', 'provider', NULL, NULL, NULL, NULL),
(2, 'test_student', NULL, 'Test', 'Student', 'student', NULL, NULL, NULL, NULL),
(3, 'GJFV', 0xc63692cff37ce7548e53a83370c48690, 'Francois', 'Gelin', 'Professor', NULL, NULL, NULL, NULL),
(4, 'admin', 0x33f5be04d670ad7303212c4cac50fdcf, 'Francois Joseph', 'Gelin', 'Student', NULL, NULL, NULL, NULL),
(5, 'Tutor 1', 0xc63692cff37ce7548e53a83370c48690, 'John', 'Doe', 'Tutor', NULL, NULL, NULL, NULL),
(6, 'Sample', 0x5f6ec7f22def6925b1edb23682362595, 'Test', '', 'Faculty', NULL, NULL, NULL, NULL),
(7, 'Francois', 0xc63692cff37ce7548e53a83370c48690, 'Francois Joseph', 'Gelin', 'Professor', NULL, NULL, NULL, NULL),
(8, 'Student', 0xc63692cff37ce7548e53a83370c48690, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(9, 'Student1', 0xd8bf70e5f456d953694b6a53bd1dfa62, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(10, 'Student1', 0xd8bf70e5f456d953694b6a53bd1dfa62, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(11, 'Student1', 0xd8bf70e5f456d953694b6a53bd1dfa62, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(12, 'Student1', 0xd8bf70e5f456d953694b6a53bd1dfa62, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(13, 'Student1', 0xd8bf70e5f456d953694b6a53bd1dfa62, 'Student1', '', 'Student', NULL, NULL, NULL, NULL),
(14, 'Tutor1', 0x0df8a23767a7a6660175f7629c7f7796, 'Tutor1', '', 'Tutor', NULL, NULL, NULL, NULL),
(15, 'qwerty', 0x374dcdeb872a75308427f94ee50bee3e, 'qwerty', '', 'Professor', NULL, NULL, NULL, NULL),
(16, 'Tutor1', 0x0df8a23767a7a6660175f7629c7f7796, '', '', 'Tutor', NULL, NULL, NULL, NULL),
(17, 'Student', 0x90403179d4f50c6cf1e45812b4327dd3, '', '', 'Student', NULL, NULL, NULL, NULL),
(18, 'Jhonny', 0xc63692cff37ce7548e53a83370c48690, '', '', 'Student', NULL, NULL, NULL, NULL),
(19, 'Professor1', 0x288ff8e1108d697439a7e7952a2351e1, 'Professor1', 'Professor1', 'Professor', NULL, NULL, NULL, NULL),
(20, 'Student2', 0xce5aa45b66867f8f0b121719cdf0c203, 'Student2', 'Student2', 'Student', NULL, NULL, NULL, NULL),
(21, 'FakeUser', 0x690bc5f4bef0501001c2e4b9a48d18bc, 'John', 'Donald', 'Advisor', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int NOT NULL,
  `student_id` int NOT NULL,
  `provider_id` int NOT NULL,
  `availability_id` int NOT NULL,
  `appointment_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `student_id`, `provider_id`, `availability_id`, `appointment_date`, `start_time`, `end_time`, `status`, `created_at`) VALUES
(1, 9, 3, 5, '2026-11-24', '10:00:00', '10:30:00', 'pending', '2026-11-24 01:35:02'),
(2, 20, 19, 13, '2026-11-25', '10:00:00', '10:30:00', 'pending', '2026-11-24 21:13:37');

-- --------------------------------------------------------

--
-- Table structure for table `availability_periods`
--

CREATE TABLE `availability_periods` (
  `availability_id` int NOT NULL,
  `provider_id` int NOT NULL,
  `availability_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `availability_periods`
--

INSERT INTO `availability_periods` (`availability_id`, `provider_id`, `availability_date`, `start_time`, `end_time`, `created_at`) VALUES
(4, 3, '2026-11-23', '08:30:00', '11:30:00', '2026-11-17 20:59:04'),
(5, 3, '2026-11-24', '10:00:00', '12:00:00', '2026-11-17 20:59:56'),
(6, 8, '2026-11-18', '10:30:00', '13:45:00', '2026-11-19 04:45:37'),
(7, 8, '2026-11-19', '10:45:00', '13:45:00', '2026-11-19 04:46:09'),
(8, 8, '2026-11-23', '08:00:00', '16:00:00', '2026-11-19 04:47:37'),
(9, 8, '2026-11-20', '08:00:00', '15:50:00', '2026-11-19 04:48:20'),
(10, 14, '2026-11-19', '14:30:00', '16:00:00', '2026-11-19 20:55:24'),
(11, 7, '2026-11-17', '16:53:00', '16:57:00', '2026-11-19 22:53:54'),
(12, 5, '2026-11-24', '06:35:00', '23:35:00', '2026-11-24 00:35:37'),
(13, 19, '2026-11-25', '10:00:00', '16:00:00', '2026-11-24 21:09:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`AccountID`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `provider_id` (`provider_id`),
  ADD KEY `availability_id` (`availability_id`);

--
-- Indexes for table `availability_periods`
--
ALTER TABLE `availability_periods`
  ADD PRIMARY KEY (`availability_id`),
  ADD KEY `idx_provider_date` (`provider_id`,`availability_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `AccountID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `availability_periods`
--
ALTER TABLE `availability_periods`
  MODIFY `availability_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `account` (`AccountID`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`provider_id`) REFERENCES `account` (`AccountID`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`availability_id`) REFERENCES `availability_periods` (`availability_id`);

--
-- Constraints for table `availability_periods`
--
ALTER TABLE `availability_periods`
  ADD CONSTRAINT `fk_availability_provider` FOREIGN KEY (`provider_id`) REFERENCES `account` (`AccountID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
