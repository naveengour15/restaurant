-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 25, 2026 at 11:03 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `invoicedbnew`
--

-- --------------------------------------------------------

--
-- Table structure for table `ecom_billings`
--

DROP TABLE IF EXISTS `ecom_billings`;
CREATE TABLE IF NOT EXISTS `ecom_billings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint UNSIGNED DEFAULT NULL,
  `contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_table_id` bigint UNSIGNED DEFAULT NULL,
  `plan_id` bigint UNSIGNED NOT NULL,
  `plan_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_for` enum('website','video') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_amount` decimal(10,2) NOT NULL,
  `offer_amount` decimal(10,2) NOT NULL,
  `addon_service_amount` decimal(8,2) NOT NULL DEFAULT '0.00',
  `addon_service` json DEFAULT NULL,
  `free_notification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payable_amount` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `plan_start_date` date NOT NULL,
  `plan_end_date` date NOT NULL,
  `invoice_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','paid','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `pay_to` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms` int NOT NULL DEFAULT '0',
  `sms_status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive',
  `email` int NOT NULL DEFAULT '0',
  `email_status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive',
  `whatsapp` int NOT NULL DEFAULT '0',
  `whatsapp_status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ecom_billings`
--

INSERT INTO `ecom_billings` (`id`, `tenant_id`, `contact`, `payment_table_id`, `plan_id`, `plan_name`, `plan_for`, `plan_duration`, `plan_amount`, `offer_amount`, `addon_service_amount`, `addon_service`, `free_notification`, `payable_amount`, `tax`, `plan_start_date`, `plan_end_date`, `invoice_path`, `payment_method`, `payment_status`, `pay_to`, `sms`, `sms_status`, `email`, `email_status`, `whatsapp`, `whatsapp_status`, `created_at`, `updated_at`) VALUES
(4, 3, '9874561231', 3, 0, 'Free Trail', 'website', 'days', 0.00, 0.00, 0.00, NULL, NULL, 0.00, 0.00, '2025-12-26', '2025-12-31', NULL, NULL, 'pending', NULL, 5000, 'active', 5000, 'active', 5000, 'inactive', '2025-09-30 04:55:30', '2025-09-13 04:55:30'),
(22, 60, '7097341395', 36, 1, 'GROWTH STARTER', 'website', 'monthly', 1500.00, 1500.00, 0.00, '{}', NULL, 1500.00, 0.00, '2025-12-21', '2026-02-21', NULL, 'online', 'paid', NULL, 5000, 'active', 5000, 'active', 5000, 'inactive', '2026-01-12 05:57:43', '2026-01-21 10:29:42'),
(23, 38, '7097341395', 37, 1, 'GROWTH STARTER', 'website', 'monthly', 1500.00, 1500.00, 0.00, '{}', NULL, 1500.00, 0.00, '2026-01-12', '2026-02-11', NULL, 'online', 'paid', NULL, 5000, 'active', 5000, 'active', 5000, 'inactive', '2026-01-12 11:33:13', '2026-01-12 11:33:13'),
(35, 2, '7097341395', 49, 2, 'GROWTH PRO', 'website', 'quarterly', 10500.00, 10500.00, 0.00, '{}', 'sms', 10500.00, 0.00, '2025-12-21', '2026-02-21', NULL, 'online', 'paid', NULL, 5000, 'active', 5000, 'active', 5000, 'inactive', '2026-01-14 13:05:34', '2026-01-14 13:05:34'),
(44, 60, '7097341395', 61, 1, 'GROWTH STARTER', 'website', 'monthly', 3500.00, 3500.00, 0.00, NULL, NULL, 3500.00, 0.00, '2026-02-20', '2026-03-22', NULL, 'qr', 'paid', NULL, 1000, 'active', 1000, 'active', 1000, 'active', '2026-02-20 12:13:34', '2026-02-20 12:13:34'),
(45, 73, '8962291913', 62, 1, 'GROWTH STARTER', 'website', 'monthly', 3500.00, 3500.00, 0.00, NULL, NULL, 3500.00, 0.00, '2026-03-20', '2026-04-20', NULL, 'qr', 'paid', NULL, 1000, 'active', 1000, 'active', 1000, 'active', '2026-02-20 12:16:54', '2026-03-20 13:09:34'),
(47, NULL, '7097341392', 64, 1, 'GROWTH STARTER', 'website', 'quarterly', 7500.00, 7500.00, 0.00, NULL, NULL, 7500.00, 0.00, '2026-02-20', '2026-05-21', NULL, 'qr', 'paid', NULL, 1000, 'active', 1000, 'active', 1000, 'active', '2026-02-20 13:01:41', '2026-02-20 13:01:41'),
(48, 67, '7097341390', 69, 4, '7 days free trail', 'website', 'free', 0.00, 0.00, 0.00, NULL, NULL, 0.00, 0.00, '2026-02-23', '2026-03-02', NULL, 'online', 'paid', 'dfgdf', 0, 'active', 0, 'active', 0, 'active', '2026-02-23 09:26:28', '2026-02-23 10:08:32'),
(49, 2, '7097341395', 70, 1, 'GROWTH STARTER', 'website', 'monthly', 3500.00, 3500.00, 0.00, '{}', 'email', 3500.00, 0.00, '2026-02-23', '2026-03-25', NULL, 'online', 'paid', NULL, 0, 'inactive', 999, 'active', 0, 'inactive', '2026-02-23 13:22:19', '2026-02-25 06:23:11'),
(50, 71, '7470495775', 71, 4, '7 days free trail', 'website', 'free', 0.00, 0.00, 0.00, NULL, NULL, 0.00, 0.00, '2026-02-27', '2026-03-06', NULL, 'online', 'paid', 'free', 0, 'inactive', 5000, 'active', 0, 'inactive', '2026-02-23 13:47:33', '2026-02-27 06:17:00'),
(51, 75, '9874561230', NULL, 0, 'Free Trial', 'website', '7 days', 0.00, 0.00, 0.00, NULL, '1', 0.00, 0.00, '2026-03-25', '2026-03-31', NULL, 'trial', 'paid', NULL, 0, 'inactive', 5000, 'active', 0, 'inactive', '2026-03-25 10:00:50', '2026-03-25 10:00:50'),
(53, 77, '8966087755', NULL, 0, 'Free Trial', 'website', '7 days', 0.00, 0.00, 0.00, NULL, '1', 0.00, 0.00, '2026-03-25', '2026-03-31', NULL, 'trial', 'paid', NULL, 0, 'inactive', 5000, 'active', 0, 'inactive', '2026-03-25 10:36:04', '2026-03-25 10:36:04');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
