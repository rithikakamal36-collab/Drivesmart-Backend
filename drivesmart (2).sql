-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 06:29 PM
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
-- Database: `drivesmart`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin One', 'admin@example.com', '$2y$10$abcdefghijklmnopqrstuv1234567890abcdefghijklmnopqrstuv', 'Admin', '2026-01-03 09:58:08'),
(2, 'Rithika ', 'rithika@gmail.com', '$2y$10$1DPDo744xDgLJFideqcAf.y5XLsRuhOfa8ljX8eqKEhwA0KqzXXB.', 'Admin', '2026-01-03 17:23:42'),
(3, 'Rahul Sharma', 'rahul.admin@gmail.com', '$2y$10$Zb6Cz0h8x5TQb0ZpZ3J1Ve4pJY9r6uQ8g0vYkLx2oTQmFq0pM3k7S', 'Admin', '2026-01-03 17:55:31');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(20) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `vehicle` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_name`, `user_email`, `booking_date`, `booking_time`, `instructor`, `vehicle`, `created_at`, `status`) VALUES
(1, 'Nitisha Example', 'nitisha@example.com', '2025-11-08', '10:00 AM', 'John Doe', 'Sedan', '2025-12-11 09:07:33', 'cancelled'),
(2, 'Bhuvi', 'Bhuvi@gmail.com', '2026-01-06', '3:00 PM', 'John Doe', 'Hatchback', '2026-01-05 05:31:28', 'upcoming'),
(3, 'Deva', 'Deva@gmail.com', '2026-01-06', '10:00 AM', 'John Doe', 'Sedan', '2026-01-06 07:43:25', 'cancelled'),
(4, 'Deva', 'Deva@gmail.com', '2026-01-06', '10:00 AM', 'Jane Smith', 'Sedan', '2026-01-06 07:43:37', 'cancelled'),
(5, 'Deva', 'Deva@gmail.com', '2026-01-06', '3:00 PM', 'Alex Lee', 'Hatchback', '2026-01-06 07:44:10', 'cancelled'),
(6, 'Tamil', 'Deva@gmail.com', '2026-02-04', '2:00 PM', 'John Doe', 'Sedan', '2026-01-06 07:48:57', 'cancelled'),
(7, 'Fazil', 'Deva@gmail.com', '2026-01-21', '10:00 AM', 'John Doe', 'Sedan', '2026-01-07 03:20:27', 'cancelled'),
(8, 'Baseer', 'Deva@gmail.com', '2026-01-02', '1:00 PM', 'John Doe', 'Sedan', '2026-01-07 03:40:31', 'upcoming'),
(9, 'Baseer', 'Deva@gmail.com', '2026-02-28', '9:00 AM', 'John Doe', 'Sedan', '2026-01-07 04:28:57', 'upcoming'),
(10, 'Baseer', 'Deva@gmail.com', '2026-02-11', '11:00 AM', 'John Doe', 'SUV', '2026-01-07 04:29:15', 'upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `mybookings`
--

CREATE TABLE `mybookings` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(20) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `vehicle` varchar(50) NOT NULL,
  `status` enum('upcoming','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `test_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `test_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`) VALUES
(1, 1, 'What does red signal mean?', 'Go', 'Stop', 'Slow', 'Turn', 'B'),
(2, 1, 'What does yellow signal mean?', 'Stop', 'Wait', 'Slow', 'Go', 'C'),
(3, 2, 'Speed limit in city?', '20km/h', '40km/h', '60km/h', '80km/h', 'C'),
(4, 2, 'Seat belt is required for?', 'Driver', 'Passenger', 'Both', 'None', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `level` varchar(50) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `title`, `description`, `level`, `total_questions`, `duration_minutes`, `created_at`) VALUES
(1, 'Traffic Signs Test', 'Learn common traffic signs and meanings', 'Intermediate', 10, 20, '2026-01-03 08:35:53'),
(2, 'Road Rules Test', 'Master road rules and driving regulations', 'Intermediate', 10, 15, '2026-01-03 08:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `tests_master`
--

CREATE TABLE `tests_master` (
  `id` int(11) NOT NULL,
  `test_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `total_questions` int(11) NOT NULL,
  `duration_minutes` int(11) NOT NULL,
  `difficulty` varchar(50) DEFAULT 'Intermediate'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests_master`
--

INSERT INTO `tests_master` (`id`, `test_name`, `description`, `total_questions`, `duration_minutes`, `difficulty`) VALUES
(1, 'Traffic Signs Test', 'Learn to identify common traffic signs and their meanings', 25, 20, 'Intermediate'),
(2, 'Road Rules Test', 'Master the rules of the road and driving regulations', 30, 25, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `license_no` varchar(50) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'Student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `license_no`, `location`, `role`, `created_at`) VALUES
(1, 'Rithi', 'john@example.com', '$2y$10$YqOiVbneouRer/yi4Ih2JusHr5mSB1jxjqS9FImEr4vqCAkfq2gXC', '9876543211', 'TN123456780', 'Tamil Nadu', 'Student', '2025-12-10 04:08:31'),
(2, 'Rithika', 'rithika@gmail.com', '$2y$10$9L7M6rpCrOjsykKy0vaqAuQW1J7zptZFGpvItOLF5xd6SBKTWGaue', NULL, NULL, NULL, 'Student', '2026-01-04 06:14:07'),
(3, 'Rithika', 'rithikaa@gmail.com', '$2y$10$ZAxi6kuh8AiVDAmg/a5S5eX6G8OybG8TomDBQu/.HRC.ICSG5FkL.', NULL, NULL, NULL, 'Student', '2026-01-04 06:45:46'),
(4, 'charu', 'charu@gmail.com', '$2y$10$Brkh.p.pS4pdu5ZLU0zKR.rguuygZ/VT.lmlE/lvf.mOS1b6qC2SC', NULL, NULL, NULL, 'Student', '2026-01-04 07:02:27'),
(5, 'Rahul', 'Rahul@gmail.com', '$2y$10$OmSaZZLO7y.ltzo/kjxAu.J2wEuS0AV6KPjpAnU7A29pZUaRMYuxe', NULL, NULL, NULL, 'Student', '2026-01-04 15:28:24'),
(6, 'kamal', 'kamal@gmail.com', '$2y$10$MHF/aIqnroxzIzu52ZDiAOi34fyBxTzKrz/BIQGuORMAh/fQ1ke1S', NULL, NULL, NULL, 'Student', '2026-01-04 15:51:09'),
(8, 'Bhuvi', 'Bhuvi@gmail.com', '$2y$10$q3AtG0o3AzqQQEAny3GfHOvTu7ETQ9Wmkb3nqRAN7mVf77P3Yx9OG', NULL, NULL, NULL, 'Student', '2026-01-05 04:31:23'),
(9, 'Baseer', 'Deva@gmail.com', '$2y$10$QzIY90VVtYZVnk5f143oe.lbMfvjkMtnBXW4TPYGeSDsJSZZuzZY6', '8641304367', NULL, 'Tamilnadu', 'Student', '2026-01-06 03:38:45'),
(10, 'Jasmitha', 'Jas@gmail.com', '$2y$10$36iM.yqzwCalrT66glKIKuCF4PFREyTrIOKJK/MgdusDU2D4kqmrG', NULL, NULL, NULL, 'Student', '2026-01-07 16:23:57'),
(11, 'Raksha', 'Raksha@gmail.com', '$2y$10$5YrWn36zcf0OLWm.S.L7neQTR/Pf5iQWRLP2/FRCvIg2o1GFX9mvK', NULL, NULL, NULL, 'Student', '2026-01-07 16:48:08');

-- --------------------------------------------------------

--
-- Table structure for table `user_test_results`
--

CREATE TABLE `user_test_results` (
  `id` int(11) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `test_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `taken_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_test_results`
--

INSERT INTO `user_test_results` (`id`, `user_email`, `test_id`, `score`, `total_questions`, `taken_at`) VALUES
(1, 'nitisha@example.com', 1, 18, 25, '2025-12-12 04:37:51'),
(2, 'Deva@gmail.com', 1, 7, 25, '2026-01-06 09:04:10'),
(3, 'Deva@gmail.com', 2, 16, 30, '2026-01-06 09:04:58'),
(4, 'Deva@gmail.com', 2, 0, 30, '2026-01-07 05:42:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slot` (`booking_date`,`booking_time`,`instructor`);

--
-- Indexes for table `mybookings`
--
ALTER TABLE `mybookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slot` (`booking_date`,`booking_time`,`instructor`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`test_id`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tests_master`
--
ALTER TABLE `tests_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_test_results`
--
ALTER TABLE `user_test_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`test_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `mybookings`
--
ALTER TABLE `mybookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tests_master`
--
ALTER TABLE `tests_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_test_results`
--
ALTER TABLE `user_test_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_test_results`
--
ALTER TABLE `user_test_results`
  ADD CONSTRAINT `user_test_results_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `tests_master` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
