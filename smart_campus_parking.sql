-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 23, 2026 at 08:06 AM
-- Server version: 8.4.3
-- PHP Version: 8.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_campus_parking`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint UNSIGNED DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1798012899),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1798012899;', 1798012899);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compounds`
--

CREATE TABLE `compounds` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_session_id` bigint UNSIGNED NOT NULL,
  `compound_rate_id` bigint UNSIGNED DEFAULT NULL,
  `initial_fee` decimal(10,2) NOT NULL,
  `additional_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `status` enum('PENDING','ISSUED','PAID','DISPUTED','CANCELLED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `issued_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compound_rates`
--

CREATE TABLE `compound_rates` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `initial_fee` decimal(10,2) NOT NULL,
  `additional_hourly_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `grace_period_minutes` int UNSIGNED NOT NULL DEFAULT '10',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compound_rates`
--

INSERT INTO `compound_rates` (`id`, `name`, `initial_fee`, `additional_hourly_fee`, `grace_period_minutes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Parking Overstay', 10.00, 2.00, 15, 1, '2026-12-15 03:02:03', '2026-12-15 03:02:03');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guest_profiles`
--

CREATE TABLE `guest_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ic_last4` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guest_token` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guest_profiles`
--

INSERT INTO `guest_profiles` (`id`, `name`, `phone`, `ic_last4`, `guest_token`, `created_at`, `updated_at`) VALUES
(1, 'Mohamad Syahrul', '0193142222', '4509', '907272f9-9d69-4d70-abb7-05589239bc9b', '2026-12-22 23:18:14', '2026-12-22 23:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_status_logs`
--

CREATE TABLE `lot_status_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_lot_id` bigint UNSIGNED NOT NULL,
  `changed_by` bigint UNSIGNED DEFAULT NULL,
  `old_status` enum('AVAILABLE','OCCUPIED','PENDING_CLEAR','OUT_OF_SERVICE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `new_status` enum('AVAILABLE','OCCUPIED','PENDING_CLEAR','OUT_OF_SERVICE') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `changed_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_14_170852_add_parking_fields_to_users_table', 2),
(5, '2026_12_14_171233_create_parking_zones_table', 3),
(6, '2026_12_14_171523_create_parking_lots_table', 4),
(7, '2026_12_14_171813_create_zone_rules_table', 5),
(8, '2026_12_14_172043_create_parking_sessions_table', 6),
(9, '2026_12_14_172208_create_parking_extensions_table', 7),
(10, '2026_12_14_172428_create_compound_rates_table', 8),
(11, '2026_12_14_173833_create_compounds_table', 9),
(12, '2026_12_14_174019_create_payments_table', 10),
(13, '2026_12_14_174135_create_lot_status_logs_table', 11),
(14, '2026_12_14_174251_create_reminder_notifications_table', 12),
(15, '2026_12_14_174500_create_audit_logs_table', 13),
(16, '2026_12_14_180323_remove_allowed_role_from_parking_zones_table', 14),
(17, '2026_12_14_181612_add_status_scheduled_at_index_to_reminder_notifications_table', 15),
(18, '2026_12_15_083950_add_guest_details_to_parking_sessions_table', 16),
(19, '2026_12_15_160000_add_guest_details_to_parking_sessions_table', 16),
(20, '2026_12_23_070433_create_guest_profiles_table', 17);

-- --------------------------------------------------------

--
-- Table structure for table `parking_extensions`
--

CREATE TABLE `parking_extensions` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_session_id` bigint UNSIGNED NOT NULL,
  `requested_minutes` int UNSIGNED NOT NULL,
  `approved_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `status` enum('PENDING','APPROVED','REJECTED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `requested_at` datetime NOT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parking_extensions`
--

INSERT INTO `parking_extensions` (`id`, `parking_session_id`, `requested_minutes`, `approved_minutes`, `status`, `requested_at`, `reviewed_at`, `reviewed_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 8, 30, 30, 'APPROVED', '2026-12-15 09:43:08', '2026-12-15 09:45:16', 2, NULL, '2026-12-15 01:43:08', '2026-12-15 01:45:16'),
(2, 8, 60, 0, 'REJECTED', '2026-12-15 10:08:30', '2026-12-15 10:09:02', 2, NULL, '2026-12-15 02:08:30', '2026-12-15 02:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `parking_lots`
--

CREATE TABLE `parking_lots` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_zone_id` bigint UNSIGNED NOT NULL,
  `lot_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('AVAILABLE','OCCUPIED','PENDING_CLEAR','OUT_OF_SERVICE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AVAILABLE',
  `is_reserved` tinyint(1) NOT NULL DEFAULT '0',
  `reserved_for_role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parking_lots`
--

INSERT INTO `parking_lots` (`id`, `parking_zone_id`, `lot_number`, `status`, `is_reserved`, `reserved_for_role`, `created_at`, `updated_at`) VALUES
(1, 1, 'A-001', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-15 01:41:47'),
(2, 1, 'A-002', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(3, 1, 'A-003', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(4, 1, 'A-004', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-15 03:06:11'),
(5, 1, 'A-005', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(6, 1, 'A-006', 'OUT_OF_SERVICE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(7, 2, 'B-001', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-15 02:19:32'),
(8, 2, 'B-002', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(9, 2, 'B-003', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(10, 2, 'B-004', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-15 03:06:11'),
(11, 2, 'B-005', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(12, 2, 'B-006', 'OUT_OF_SERVICE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(13, 3, 'C-001', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(14, 3, 'C-002', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(15, 3, 'C-003', 'AVAILABLE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(16, 3, 'C-004', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-15 03:06:11'),
(17, 3, 'C-005', 'PENDING_CLEAR', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(18, 3, 'C-006', 'OUT_OF_SERVICE', 0, NULL, '2026-12-14 20:38:33', '2026-12-14 20:38:33');

-- --------------------------------------------------------

--
-- Table structure for table `parking_sessions`
--

CREATE TABLE `parking_sessions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `parking_lot_id` bigint UNSIGNED NOT NULL,
  `check_in_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `check_out_at` datetime DEFAULT NULL,
  `status` enum('ACTIVE','COMPLETED','EXPIRED','CANCELLED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `total_extension_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `guest_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_ic_last4` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_token` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parking_sessions`
--

INSERT INTO `parking_sessions` (`id`, `user_id`, `parking_lot_id`, `check_in_at`, `expires_at`, `check_out_at`, `status`, `total_extension_minutes`, `created_at`, `updated_at`, `guest_name`, `guest_phone`, `guest_ic_last4`, `guest_token`) VALUES
(1, NULL, 4, '2026-12-15 02:38:33', '2026-12-15 10:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-15 03:06:11', NULL, NULL, NULL, NULL),
(2, NULL, 5, '2026-12-14 19:38:33', '2026-12-15 03:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-14 20:38:33', NULL, NULL, NULL, NULL),
(3, NULL, 10, '2026-12-15 02:38:33', '2026-12-15 10:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-15 03:06:11', NULL, NULL, NULL, NULL),
(4, NULL, 11, '2026-12-14 19:38:33', '2026-12-15 03:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-14 20:38:33', NULL, NULL, NULL, NULL),
(5, NULL, 16, '2026-12-15 02:38:33', '2026-12-15 10:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-15 03:06:11', NULL, NULL, NULL, NULL),
(6, NULL, 17, '2026-12-14 19:38:33', '2026-12-15 03:38:33', NULL, 'EXPIRED', 0, '2026-12-14 20:38:33', '2026-12-14 20:38:33', NULL, NULL, NULL, NULL),
(7, 1, 1, '2026-12-15 09:38:46', '2026-12-15 15:38:46', '2026-12-15 09:41:47', 'COMPLETED', 0, '2026-12-15 01:38:46', '2026-12-15 01:41:47', NULL, NULL, NULL, NULL),
(8, 1, 7, '2026-12-15 09:42:54', '2026-12-15 10:00:52', '2026-12-15 10:19:32', 'COMPLETED', 30, '2026-12-15 01:42:54', '2026-12-15 02:19:32', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parking_zones`
--

CREATE TABLE `parking_zones` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parking_zones`
--

INSERT INTO `parking_zones` (`id`, `name`, `code`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Block A Parking', 'ZONE-A', 'Main academic and administration parking area.', 1, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(2, 'Block B Parking', 'ZONE-B', 'Student and faculty parking area.', 1, '2026-12-14 20:38:33', '2026-12-14 20:38:33'),
(3, 'Block C Parking', 'ZONE-C', 'Additional campus parking area.', 1, '2026-12-14 20:38:33', '2026-12-14 20:38:33');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `compound_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('CASH','ONLINE_BANKING','CARD','E_WALLET') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('PENDING','SUCCESSFUL','FAILED','REFUNDED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reminder_notifications`
--

CREATE TABLE `reminder_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_session_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('EXTENSION_WINDOW_OPEN','EXPIRY_30_MINUTES','EXPIRY_10_MINUTES','SESSION_EXPIRED','EXTENSION_APPROVED','EXTENSION_REJECTED') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('PENDING','SENT','FAILED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('82NI4dwsat2Q3GOq30Rx5qu4gm0hrxOKcMTaOaPU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJmRGg5VkpWYW1Ba3g3RGN0Q05ZenFJbklIZmZiTkV6dzFTQ0xDYzJMIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifSwiZ3Vlc3RfdXNlciI6eyJuYW1lIjoiTW9oYW1hZCBTeWFocnVsIiwicGhvbmUiOiIwMTkzMTQyMjIyIiwiaWNfbGFzdDQiOiI0NTA5IiwidG9rZW4iOiI5MDcyNzJmOS05ZDY5LTRkNzAtYWJiNy0wNTU4OTIzOWJjOWIifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3VzZXJcL3Byb2ZpbGUifX0=', 1798010897),
('bkge9Ht9qYUrRvsbCgnHOKYlDflG0wDFiPwyNq7O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJtTjNYaXpTZnVKYTE5dXd5b09qNUVoQkpzcFJ6SnI4SmtJbFg0bkg1IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifSwiZ3Vlc3RfdXNlciI6eyJuYW1lIjoiTW9oYW1hZCBTeWFocnVsIiwicGhvbmUiOiIwMTkzMTQyMjIyIiwiaWNfbGFzdDQiOiI0NTA5IiwidG9rZW4iOiI5MDcyNzJmOS05ZDY5LTRkNzAtYWJiNy0wNTU4OTIzOWJjOWIifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3VzZXJcL3Byb2ZpbGUifX0=', 1798010309),
('bNp7sWuFAyiGISDqyhm8nfiW4bFDjjTtZcoVS354', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBbHYwOHRoenVsSDNENmFCQTJ5dFA2ZE9iWkdMalhNcUlZOEZIZk1YIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifX0=', 1798007907),
('BWVJTTVwTbFU0rygPlzeJbHx7f6m6jIjqmM4OSYX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJpSk1VUjdzOHQ2WENuM1FsRElrd3RQZUlQOERyRTlFbk96bWxmTVlwIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifSwiZ3Vlc3RfdXNlciI6eyJuYW1lIjoiTW9oYW1hZCBTeWF1cWkiLCJwaG9uZSI6IjAxMjM0NTY3ODkiLCJpY19sYXN0NCI6IjY2NzMiLCJ0b2tlbiI6IjkxZTdjOTQwLTJhZTQtNDNiOC1hZTU4LTE3MmIxNmVlMzc5ZCJ9LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvdXNlclwvcHJvZmlsZSJ9fQ==', 1798008271),
('FgpYsQsHeoFkdvDPmKe1gCD9RSyKTHGhzmlobXmK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJPSUV4bGNJYTZoTWxIWmpmbkRjV3RaUGpmWWpOVEloeFJsVlhHMEZMIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifX0=', 1798011734),
('jzR32FrK3m0KfY1SF5IEZP9ZrjYmbNN1yiMuHdcp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJQRnBMSUxhZFhvczVuY2lvQnAzbExOUDVIRHRoajNXcUZwNzV6YTREIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifSwiZ3Vlc3RfdXNlciI6eyJuYW1lIjoiTW9oYW1hZCBTeWFocnVsIiwicGhvbmUiOiIwMTkzMTQyMjIyIiwiaWNfbGFzdDQiOiI0NTA5IiwidG9rZW4iOiI5MDcyNzJmOS05ZDY5LTRkNzAtYWJiNy0wNTU4OTIzOWJjOWIifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3VzZXJcL3Byb2ZpbGUifX0=', 1798010336),
('PfHHvc5F1zouZZxFC3y0VSW8B5SBgi30Z4AQPgFe', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJua09tU3NLVGFJb1hsbWo1a3BFUmRCWjdkTzRQaVlFdHRxZTd1OGFrIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifX0=', 1798010242),
('TLRhNORQbk2X7il7dfHxoYDLw4UtOvr58YuIQFes', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJJQ1ZGcjc0cW5LSHdnTnZiRnFNaURHT0IwMXh1OWlCRDN0Vkh3OFRwIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2d1ZXN0Iiwicm91dGUiOiJndWVzdC5hY2Nlc3MifSwiZ3Vlc3RfdXNlciI6eyJuYW1lIjoiTW9oYW1hZCBTeWFocnVsIiwicGhvbmUiOiIwMTkzMTQyMjIyIiwiaWNfbGFzdDQiOiI0NTA5IiwidG9rZW4iOiI5MDcyNzJmOS05ZDY5LTRkNzAtYWJiNy0wNTU4OTIzOWJjOWIifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3VzZXJcL3Byb2ZpbGUifX0=', 1798011197),
('xvm4ByLPDslY5ub3OfO5XZ0obHWaP0oj4ljRalxj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDOXZUQkVZSzZ0NkhscUYxM0ZSSzBjUVV6TGs4MUZiRmtvRjVFWWtNIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJwYXNzd29yZF9yZXNldCI6eyJ1c2VyX2lkIjoxLCJ0b2tlbl9oYXNoIjoiJDJ5JDEyJGlUM2ZaUHp0TU1SaXppNlB0TzFaQU9kc2RualBFRnpcL1g3Z3c3c2V4VkRwXC80Q0lIQnBoMVMifX0=', 1798012955);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ic_last4` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `ic_last4`, `is_active`) VALUES
(1, 'Saufi Umairah', '2026137629@student.uitm.edu.my', NULL, '$2y$12$2yPC4QHicRkch.T32jlTnOdt.A51CMYDf/j55HhUejMakW7zFsPEu', NULL, '2026-12-14 16:15:29', '2026-12-22 23:56:51', 'student', '01114302222', NULL, 1),
(2, 'System Administrator', 'your-admin-email@example.com', '2026-12-14 21:45:14', '$2y$12$vwxKZncRDryMfuhh25E26OEXgBoTs4FOvWFas4KCTeVagHbpRTPKq', 'JGZdfJwBJaPkrFZRMctTJZx0f9lwoU5p1TcoD3Pmtv9tpNltRt8680mIQI1B', '2026-12-14 21:37:08', '2026-12-14 21:45:14', 'admin', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `zone_rules`
--

CREATE TABLE `zone_rules` (
  `id` bigint UNSIGNED NOT NULL,
  `parking_zone_id` bigint UNSIGNED NOT NULL,
  `allowed_role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_duration_minutes` int UNSIGNED NOT NULL,
  `grace_period_minutes` int UNSIGNED NOT NULL DEFAULT '10',
  `max_extension_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zone_rules`
--

INSERT INTO `zone_rules` (`id`, `parking_zone_id`, `allowed_role`, `max_duration_minutes`, `grace_period_minutes`, `max_extension_minutes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'student', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(2, 1, 'staff', 480, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(3, 1, 'guest', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(4, 2, 'student', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(5, 2, 'staff', 480, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(6, 2, 'guest', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(7, 3, 'student', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(8, 3, 'staff', 480, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45'),
(9, 3, 'guest', 360, 10, 120, 1, '2026-12-15 01:31:45', '2026-12-15 01:31:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `audit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  ADD KEY `audit_logs_action_index` (`action`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `compounds`
--
ALTER TABLE `compounds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compounds_compound_rate_id_foreign` (`compound_rate_id`),
  ADD KEY `compounds_parking_session_id_status_index` (`parking_session_id`,`status`);

--
-- Indexes for table `compound_rates`
--
ALTER TABLE `compound_rates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `guest_profiles`
--
ALTER TABLE `guest_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guest_profiles_guest_token_unique` (`guest_token`),
  ADD KEY `guest_profiles_phone_index` (`phone`);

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
-- Indexes for table `lot_status_logs`
--
ALTER TABLE `lot_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lot_status_logs_changed_by_foreign` (`changed_by`),
  ADD KEY `lot_status_logs_parking_lot_id_changed_at_index` (`parking_lot_id`,`changed_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parking_extensions`
--
ALTER TABLE `parking_extensions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parking_extensions_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `parking_extensions_parking_session_id_status_index` (`parking_session_id`,`status`);

--
-- Indexes for table `parking_lots`
--
ALTER TABLE `parking_lots`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parking_lots_parking_zone_id_lot_number_unique` (`parking_zone_id`,`lot_number`);

--
-- Indexes for table `parking_sessions`
--
ALTER TABLE `parking_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parking_sessions_user_id_check_in_at_index` (`user_id`,`check_in_at`),
  ADD KEY `parking_sessions_parking_lot_id_check_out_at_index` (`parking_lot_id`,`check_out_at`),
  ADD KEY `parking_sessions_expires_at_status_index` (`expires_at`,`status`),
  ADD KEY `parking_sessions_guest_token_index` (`guest_token`);

--
-- Indexes for table `parking_zones`
--
ALTER TABLE `parking_zones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parking_zones_code_unique` (`code`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_transaction_reference_unique` (`transaction_reference`),
  ADD KEY `payments_compound_id_status_index` (`compound_id`,`status`);

--
-- Indexes for table `reminder_notifications`
--
ALTER TABLE `reminder_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reminder_notifications_user_id_status_index` (`user_id`,`status`),
  ADD KEY `reminder_notifications_parking_session_id_type_index` (`parking_session_id`,`type`),
  ADD KEY `reminder_notifications_status_scheduled_at_index` (`status`,`scheduled_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `zone_rules`
--
ALTER TABLE `zone_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zone_rules_zone_role_unique` (`parking_zone_id`,`allowed_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compounds`
--
ALTER TABLE `compounds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compound_rates`
--
ALTER TABLE `compound_rates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guest_profiles`
--
ALTER TABLE `guest_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_status_logs`
--
ALTER TABLE `lot_status_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `parking_extensions`
--
ALTER TABLE `parking_extensions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `parking_lots`
--
ALTER TABLE `parking_lots`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `parking_sessions`
--
ALTER TABLE `parking_sessions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `parking_zones`
--
ALTER TABLE `parking_zones`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reminder_notifications`
--
ALTER TABLE `reminder_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `zone_rules`
--
ALTER TABLE `zone_rules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `compounds`
--
ALTER TABLE `compounds`
  ADD CONSTRAINT `compounds_compound_rate_id_foreign` FOREIGN KEY (`compound_rate_id`) REFERENCES `compound_rates` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compounds_parking_session_id_foreign` FOREIGN KEY (`parking_session_id`) REFERENCES `parking_sessions` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `lot_status_logs`
--
ALTER TABLE `lot_status_logs`
  ADD CONSTRAINT `lot_status_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `lot_status_logs_parking_lot_id_foreign` FOREIGN KEY (`parking_lot_id`) REFERENCES `parking_lots` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `parking_extensions`
--
ALTER TABLE `parking_extensions`
  ADD CONSTRAINT `parking_extensions_parking_session_id_foreign` FOREIGN KEY (`parking_session_id`) REFERENCES `parking_sessions` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `parking_extensions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `parking_lots`
--
ALTER TABLE `parking_lots`
  ADD CONSTRAINT `parking_lots_parking_zone_id_foreign` FOREIGN KEY (`parking_zone_id`) REFERENCES `parking_zones` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parking_sessions`
--
ALTER TABLE `parking_sessions`
  ADD CONSTRAINT `parking_sessions_parking_lot_id_foreign` FOREIGN KEY (`parking_lot_id`) REFERENCES `parking_lots` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `parking_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_compound_id_foreign` FOREIGN KEY (`compound_id`) REFERENCES `compounds` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `reminder_notifications`
--
ALTER TABLE `reminder_notifications`
  ADD CONSTRAINT `reminder_notifications_parking_session_id_foreign` FOREIGN KEY (`parking_session_id`) REFERENCES `parking_sessions` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `reminder_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `zone_rules`
--
ALTER TABLE `zone_rules`
  ADD CONSTRAINT `zone_rules_parking_zone_id_foreign` FOREIGN KEY (`parking_zone_id`) REFERENCES `parking_zones` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
