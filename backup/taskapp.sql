-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Oct 17, 2025 at 07:37 AM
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
-- Database: `taskapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(3, '2025-10-14-022340', 'App\\Database\\Migrations\\AddTimestampsToTask', 'default', 'App', 1760456061, 1),
(4, '2025-10-14-022340', 'App\\Database\\Migrations\\CreateTask', 'default', 'App', 1760456061, 1),
(5, '2025-10-15-203311', 'App\\Database\\Migrations\\CreateUser', 'default', 'App', 1760562017, 2),
(6, '2025-10-17-004505', 'App\\Database\\Migrations\\AddUserIdToTask', 'default', 'App', 1760661994, 3);

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `id` int(5) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(128) NOT NULL,
  `description` varchar(128) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`id`, `user_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(12, NULL, 'Task1', 'Testing!', NULL, NULL),
(13, NULL, 'Task2', 'Testing Again', '2025-10-16 20:22:01', '2025-10-16 20:22:01'),
(14, 13, 'Feature1', 'It works!', '2025-10-17 01:09:51', '2025-10-17 01:09:51'),
(15, 13, 'Working', 'Is it?', '2025-10-17 02:08:00', '2025-10-17 02:08:00'),
(16, 14, 'User test', 'Approved', '2025-10-17 02:11:19', '2025-10-17 02:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(5) UNSIGNED NOT NULL,
  `name` varchar(128) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password_hash`, `created_at`, `updated_at`) VALUES
(7, 'Harold', 'tests@testing.com', '$2y$10$0vapibnm03txkVYRTXo6o.bVGOosnhG9sswXapmtigX/pMJ8fZ3b2', '2025-10-16 03:19:48', '2025-10-16 03:19:48'),
(8, 'Adam', 'adam@me.com', '$2y$10$YyGhQFX.rGJlVJw.xl9L5.WfJvZAE8ifQHOzinD5arp29n50y94C2', '2025-10-16 03:20:32', '2025-10-16 03:20:32'),
(9, 'Neny', 'neny@me.com', '$2y$10$92NzRjHy2dzq0ydmenWeu.cApL7v8.sKa1dtU4cLWpKbChZwhU.KS', '2025-10-16 04:04:07', '2025-10-16 04:04:07'),
(10, 'User1', 'user1@me.com', '$2y$10$94QuWcKdrY5z/RKwPEAW4uO6NAC8iYPffTFpY3u58xdun92xyfEF2', '2025-10-16 06:51:36', '2025-10-16 06:51:36'),
(13, 'Tester', 'tester@example.com', '$2y$10$9yrnw7nxFSSB8VZT9zT7zOSUHsYLxCJvNynXX6H.es8xCC/YhyXru', '2025-10-16 19:16:38', '2025-10-16 19:16:38'),
(14, 'Haloro', 'haloro@me.com', '$2y$10$6elfNDD6/td9DMotRjez5eOxAdQ.yz4cm.wrZ6dgs1JbOfoEd.UjK', '2025-10-17 02:10:43', '2025-10-17 02:10:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_user_id_fk` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `task`
--
ALTER TABLE `task`
  ADD CONSTRAINT `task_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
