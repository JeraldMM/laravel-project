-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 12:29 PM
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
-- Database: `laravel_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `approvers`
--

CREATE TABLE `approvers` (
  `approver_ID` bigint(20) UNSIGNED NOT NULL,
  `Name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `approvers`
--

INSERT INTO `approvers` (`approver_ID`, `Name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Justhin Magbuhos', 'jumagbuhos@my.cspc.edu.ph', '2025-11-17 04:13:09', '2025-11-17 04:13:09'),
(2, 'Kath Faith Rojales', 'kfrojales@gmail.com', '2025-11-28 00:39:17', '2025-11-28 00:39:17');

-- --------------------------------------------------------

--
-- Table structure for table `borrowers`
--

CREATE TABLE `borrowers` (
  `borrower_ID` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `role` enum('student','faculty','staff') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrowers`
--

INSERT INTO `borrowers` (`borrower_ID`, `name`, `contact_no`, `email`, `address`, `role`, `created_at`, `updated_at`) VALUES
(2, 'Jerald M. Macalalag', '09156636283', 'macalalagjerald@gmail.com', 'Nabua', 'student', '2025-11-17 04:12:15', '2025-11-17 04:12:15'),
(3, 'John Clyde Balila', '09175554987', 'jobalila@my.cspc.edu.ph', 'Polangui', 'staff', '2025-11-17 21:24:03', '2025-11-17 21:24:18'),
(4, 'Jeffrey Sendon', '09232235678', 'jesendon@my.cspc.edu.ph', 'Bato', 'student', '2025-11-28 00:26:49', '2025-11-28 00:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equipment_records`
--

CREATE TABLE `equipment_records` (
  `equipment_ID` bigint(20) UNSIGNED NOT NULL,
  `equipment_name` varchar(255) NOT NULL,
  `calatergy` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `condition` varchar(255) NOT NULL,
  `status` enum('available','unavailable') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `equipment_records`
--

INSERT INTO `equipment_records` (`equipment_ID`, `equipment_name`, `calatergy`, `quantity`, `condition`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Infinix GT30 Pro', 'Smartphone', 10, 'Good', 'available', '2025-11-17 04:12:27', '2025-11-17 04:12:27'),
(2, 'Lenovo Idea Pad', 'Tablet', 10, 'Good', 'available', '2025-11-17 21:25:01', '2025-11-17 21:25:01');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lending_requests`
--

CREATE TABLE `lending_requests` (
  `request_ID` bigint(20) UNSIGNED NOT NULL,
  `borrower_ID` bigint(20) UNSIGNED NOT NULL,
  `equipment_ID` bigint(20) UNSIGNED NOT NULL,
  `approver_ID` bigint(20) UNSIGNED NOT NULL,
  `request_date` date NOT NULL,
  `purpose` text NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('pending','approved','declined') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lending_requests`
--

INSERT INTO `lending_requests` (`request_ID`, `borrower_ID`, `equipment_ID`, `approver_ID`, `request_date`, `purpose`, `return_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, '2025-11-17', 'I will use it for upcoming school entrams.', '2025-11-28', 'approved', '2025-11-17 04:14:50', '2025-11-28 00:12:27'),
(2, 3, 2, 1, '2025-11-18', 'Gagagmitin sa school project', '2025-11-19', 'approved', '2025-11-17 21:25:57', '2025-12-01 02:24:05'),
(3, 2, 2, 2, '2025-11-28', 'use to make project', '2025-11-30', 'approved', '2025-11-28 00:40:34', '2025-12-01 02:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_11_17_000003_create_borrowers_table', 1),
(5, '2024_11_17_000004_create_equipment_records_table', 1),
(6, '2024_11_17_000005_create_approvers_table', 1),
(7, '2024_11_17_000006_create_lending_requests_table', 1),
(8, '2024_11_17_000007_create_records_table', 1),
(9, '2024_11_17_000008_create_system_administrators_table', 1),
(10, '2024_11_17_000009_create_penalties_table', 1),
(11, '2024_11_17_000010_add_role_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penalties`
--

CREATE TABLE `penalties` (
  `penalty_ID` bigint(20) UNSIGNED NOT NULL,
  `lendingRecord_ID` bigint(20) UNSIGNED NOT NULL,
  `penalty_type` varchar(255) NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penalties`
--

INSERT INTO `penalties` (`penalty_ID`, `lendingRecord_ID`, `penalty_type`, `amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'damage', 100.00, 'Equipment reported as lost', '2025-12-01 02:32:52', '2025-12-01 02:32:52');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `lendingRecord_ID` bigint(20) UNSIGNED NOT NULL,
  `request_ID` bigint(20) UNSIGNED NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `condition_on_return` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`lendingRecord_ID`, `request_ID`, `borrow_date`, `due_date`, `return_date`, `condition_on_return`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-12-01', '2025-11-19', '2025-12-01', 'lost', '2025-12-01 02:24:05', '2025-12-01 02:32:52'),
(2, 3, '2025-12-01', '2025-11-30', NULL, NULL, '2025-12-01 02:24:17', '2025-12-01 02:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LB6UEXzjYv9LLwj2mrkUaRWdq4ksiyAmVDKbAXx2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNzNDd1NseUJyZFFwRlJLeTRJTWFJamdhZW40SUFxbkVCM0dGSWxWNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ib3Jyb3dlcnMiO3M6NToicm91dGUiO3M6MTU6ImJvcnJvd2Vycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1764588387);

-- --------------------------------------------------------

--
-- Table structure for table `system_administrators`
--

CREATE TABLE `system_administrators` (
  `admin_ID` bigint(20) UNSIGNED NOT NULL,
  `equipment_ID` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_administrators`
--

INSERT INTO `system_administrators` (`admin_ID`, `equipment_ID`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tobi Marcos Brinas', '2025-11-17 04:15:42', '2025-11-17 04:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('borrower','approver','admin') NOT NULL DEFAULT 'borrower',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', 'borrower', '2025-11-17 03:18:14', '$2y$12$eNBKQvmLd.4BGia0/DnZh.ZS./NH6aA.4s/HwjYc9OA782/Y.9dRK', 'W5M8NJrmut', '2025-11-17 03:18:14', '2025-11-17 03:18:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approvers`
--
ALTER TABLE `approvers`
  ADD PRIMARY KEY (`approver_ID`),
  ADD UNIQUE KEY `approvers_email_unique` (`email`);

--
-- Indexes for table `borrowers`
--
ALTER TABLE `borrowers`
  ADD PRIMARY KEY (`borrower_ID`),
  ADD UNIQUE KEY `borrowers_email_unique` (`email`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `equipment_records`
--
ALTER TABLE `equipment_records`
  ADD PRIMARY KEY (`equipment_ID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lending_requests`
--
ALTER TABLE `lending_requests`
  ADD PRIMARY KEY (`request_ID`),
  ADD KEY `lending_requests_borrower_id_foreign` (`borrower_ID`),
  ADD KEY `lending_requests_equipment_id_foreign` (`equipment_ID`),
  ADD KEY `lending_requests_approver_id_foreign` (`approver_ID`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penalties`
--
ALTER TABLE `penalties`
  ADD PRIMARY KEY (`penalty_ID`),
  ADD KEY `penalties_lendingrecord_id_foreign` (`lendingRecord_ID`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`lendingRecord_ID`),
  ADD KEY `records_request_id_foreign` (`request_ID`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `system_administrators`
--
ALTER TABLE `system_administrators`
  ADD PRIMARY KEY (`admin_ID`),
  ADD KEY `system_administrators_equipment_id_foreign` (`equipment_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approvers`
--
ALTER TABLE `approvers`
  MODIFY `approver_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `borrowers`
--
ALTER TABLE `borrowers`
  MODIFY `borrower_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `equipment_records`
--
ALTER TABLE `equipment_records`
  MODIFY `equipment_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lending_requests`
--
ALTER TABLE `lending_requests`
  MODIFY `request_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `penalties`
--
ALTER TABLE `penalties`
  MODIFY `penalty_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `lendingRecord_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `system_administrators`
--
ALTER TABLE `system_administrators`
  MODIFY `admin_ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lending_requests`
--
ALTER TABLE `lending_requests`
  ADD CONSTRAINT `lending_requests_approver_id_foreign` FOREIGN KEY (`approver_ID`) REFERENCES `approvers` (`approver_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `lending_requests_borrower_id_foreign` FOREIGN KEY (`borrower_ID`) REFERENCES `borrowers` (`borrower_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `lending_requests_equipment_id_foreign` FOREIGN KEY (`equipment_ID`) REFERENCES `equipment_records` (`equipment_ID`) ON DELETE CASCADE;

--
-- Constraints for table `penalties`
--
ALTER TABLE `penalties`
  ADD CONSTRAINT `penalties_lendingrecord_id_foreign` FOREIGN KEY (`lendingRecord_ID`) REFERENCES `records` (`lendingRecord_ID`) ON DELETE CASCADE;

--
-- Constraints for table `records`
--
ALTER TABLE `records`
  ADD CONSTRAINT `records_request_id_foreign` FOREIGN KEY (`request_ID`) REFERENCES `lending_requests` (`request_ID`) ON DELETE CASCADE;

--
-- Constraints for table `system_administrators`
--
ALTER TABLE `system_administrators`
  ADD CONSTRAINT `system_administrators_equipment_id_foreign` FOREIGN KEY (`equipment_ID`) REFERENCES `equipment_records` (`equipment_ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
