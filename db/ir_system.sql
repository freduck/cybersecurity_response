-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2026 at 10:12 AM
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
-- Database: `ir_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `actions`
--

CREATE TABLE `actions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `incident_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(50) NOT NULL,
  `target` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `actions`
--

INSERT INTO `actions` (`id`, `incident_id`, `action`, `target`, `created_at`) VALUES
(1, 1, 'lock_user', 'admin', '2026-06-19 07:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user` varchar(100) NOT NULL,
  `event_type` enum('login_failed','login_success','file_access') NOT NULL,
  `ip` varchar(45) NOT NULL,
  `raw` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw`)),
  `ts` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `user`, `event_type`, `ip`, `raw`, `ts`) VALUES
(1, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:10:06'),
(2, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:10:09'),
(3, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:10:11'),
(4, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:10:13'),
(5, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:02'),
(6, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:03'),
(7, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:16'),
(8, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:17'),
(9, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:17'),
(10, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:18'),
(11, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:19'),
(12, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:20'),
(13, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:20'),
(14, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:11:21'),
(15, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:47:54'),
(16, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-18 17:48:54'),
(17, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:50:22'),
(18, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-18 17:50:25'),
(19, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-18 17:50:44'),
(20, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:12:06'),
(21, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:16:33'),
(22, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:16:35'),
(23, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-19 07:22:12'),
(24, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:24:21'),
(25, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-19 07:24:38'),
(26, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:24:50'),
(27, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:24:55'),
(28, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-19 07:25:03'),
(29, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:27:17'),
(30, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:27:21'),
(31, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:27:24'),
(32, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-19 07:27:32'),
(33, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:27:58'),
(34, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:28:03'),
(35, 'admin', 'login_failed', '::1', '{\"user\":\"admin\",\"event\":\"login_failed\",\"ip\":\"::1\"}', '2026-06-19 07:28:49'),
(36, 'admin', 'login_success', '::1', '{\"user\":\"admin\",\"event\":\"login_success\",\"ip\":\"::1\"}', '2026-06-19 07:28:58');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user` varchar(100) NOT NULL,
  `rule_triggered` varchar(50) NOT NULL DEFAULT 'brute_force',
  `severity` enum('low','medium','high','critical') NOT NULL DEFAULT 'high',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('open','contained') NOT NULL DEFAULT 'open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidents`
--

INSERT INTO `incidents` (`id`, `user`, `rule_triggered`, `severity`, `created_at`, `status`) VALUES
(1, 'admin', 'brute_force', 'high', '2026-06-19 07:28:03', 'contained');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','analyst','user') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `locked_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `is_active`, `locked_until`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NULL, '2026-06-18 17:46:45'),
(2, 'analyst1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'analyst', 1, NULL, '2026-06-18 17:46:45'),
(3, 'user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 1, NULL, '2026-06-18 17:46:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actions`
--
ALTER TABLE `actions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_incident` (`incident_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_event_ts` (`user`,`event_type`,`ts`),
  ADD KEY `idx_ts` (`ts`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actions`
--
ALTER TABLE `actions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `actions`
--
ALTER TABLE `actions`
  ADD CONSTRAINT `actions_ibfk_1` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
