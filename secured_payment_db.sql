-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 04:22 PM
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
-- Database: `secured_payment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 13:23:51'),
(2, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 13:24:07'),
(3, NULL, 'Failed Login', 'Attempt for email: test@example.com', NULL, '2026-04-20 13:44:27'),
(4, NULL, 'Failed Login', 'Attempt for email: test@example.com', NULL, '2026-04-20 13:44:27'),
(5, NULL, 'Failed Login', 'Attempt for email: test@example.com', NULL, '2026-04-20 13:44:27'),
(6, NULL, 'Failed Login', 'Attempt for email: test@example.com', NULL, '2026-04-20 13:44:27'),
(7, NULL, 'Failed Login', 'Attempt for email: test@example.com', NULL, '2026-04-20 13:44:27'),
(8, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 13:45:32'),
(9, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 13:45:50'),
(10, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 13:46:08'),
(11, NULL, 'Registration', 'New user registered: admin123', '127.0.0.1', '2026-04-20 13:46:32'),
(12, 2, 'Login', 'User logged in successfully', '127.0.0.1', '2026-04-20 13:46:42'),
(13, 2, 'Payment Initiated', 'Reference: 3e862db5daad8340e1a0, Amount: 11000', '127.0.0.1', '2026-04-20 13:46:57'),
(14, 2, 'Payment Initiated', 'Reference: 8b1c9881a423e2e04ac2, Amount: 11000', '127.0.0.1', '2026-04-20 13:48:30'),
(15, 2, 'Payment Failed', 'Reference: 8b1c9881a423e2e04ac2', '127.0.0.1', '2026-04-20 13:48:56'),
(16, 2, 'Logout', 'User logged out', '127.0.0.1', '2026-04-20 14:10:49'),
(17, NULL, 'Failed Login', 'Attempt for email: admin@example.com', '127.0.0.1', '2026-04-20 14:10:59'),
(18, 2, 'Login', 'User logged in successfully', '127.0.0.1', '2026-04-20 14:11:46'),
(19, 2, 'Add Service', 'Created fee: Adult Consulation (₦11000)', '127.0.0.1', '2026-04-20 14:12:09'),
(20, 2, 'Logout', 'User logged out', '127.0.0.1', '2026-04-20 14:12:29'),
(21, NULL, 'Registration', 'New user registered: staff1', '127.0.0.1', '2026-04-20 14:12:57'),
(22, 4, 'Login', 'User logged in successfully', '127.0.0.1', '2026-04-20 14:13:09'),
(23, 4, 'Payment Initiated', 'Reference: 7cc6804060f2a0bfea4d, Amount: 11000', '127.0.0.1', '2026-04-20 14:13:15'),
(24, 4, 'Payment Initiated', 'Reference: c8a8cf0040a40748bfcf, Amount: 11000', '127.0.0.1', '2026-04-20 14:13:41'),
(25, 4, 'Payment Initiated', 'Reference: ef73b74f325d04d0d2e9, Amount: 11000', '127.0.0.1', '2026-04-20 14:16:56'),
(26, 4, 'Logout', 'User logged out', '127.0.0.1', '2026-04-20 14:21:43');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Consultation', 'General and specialist consultation fees', '2026-04-20 14:07:30'),
(2, 'Pharmacy', 'Drug payments and pharmaceutical services', '2026-04-20 14:07:30'),
(3, 'Laboratory', 'Medical tests and investigations', '2026-04-20 14:07:30'),
(4, 'Surgery', 'Surgical procedures and theatre fees', '2026-04-20 14:07:30'),
(5, 'Ward/Admission', 'Bed space and nursing care', '2026-04-20 14:07:30');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `name`, `amount`, `created_at`) VALUES
(1, 1, 'Adult Consulation', 11000.00, '2026-04-20 14:12:09');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `reference` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','success','failed') DEFAULT 'pending',
  `metadata` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `service_id`, `reference`, `amount`, `status`, `metadata`, `created_at`) VALUES
(1, 2, NULL, '3e862db5daad8340e1a0', 11000.00, 'pending', NULL, '2026-04-20 13:46:57'),
(2, 2, NULL, '8b1c9881a423e2e04ac2', 11000.00, 'failed', NULL, '2026-04-20 13:48:30'),
(3, 4, 1, '7cc6804060f2a0bfea4d', 11000.00, 'pending', NULL, '2026-04-20 14:13:15'),
(4, 4, 1, 'c8a8cf0040a40748bfcf', 11000.00, 'pending', NULL, '2026-04-20 14:13:41'),
(5, 4, 1, 'ef73b74f325d04d0d2e9', 11000.00, 'pending', NULL, '2026-04-20 14:16:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `phone`, `address`, `gender`, `dob`, `password`, `role`, `created_at`) VALUES
(1, 'admin', NULL, 'admin@example.com', NULL, NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-20 13:22:48'),
(2, 'admin123', NULL, 'admin@admin.com', NULL, NULL, NULL, NULL, '$2y$10$PXUr0rmFrfK3d8BLlQhtheBNjumx2Y3X7YEF3IKMPnwwAQ6.w8l6y', 'admin', '2026-04-20 13:46:32'),
(4, 'staff1', NULL, 'admin@gmail.com', NULL, NULL, NULL, NULL, '$2y$10$wz/5Ub/jmTaNWdSlO19pR.I3xPa4DUZMsDAWFDVtUxwBs8Kln/gta', 'user', '2026-04-20 14:12:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_service` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
