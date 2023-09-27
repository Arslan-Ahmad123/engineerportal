-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 27, 2023 at 04:24 PM
-- Server version: 8.0.34-cll-lve
-- PHP Version: 8.1.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vpdwcrvu_engineerportal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment_infos`
--

CREATE TABLE `appointment_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `engrid` bigint UNSIGNED NOT NULL,
  `clientid` int NOT NULL,
  `meetingdate` date NOT NULL,
  `bookingfee` int NOT NULL,
  `consultingfee` int NOT NULL,
  `tlprice` int NOT NULL,
  `paymentmethod` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `engrstatus` int NOT NULL DEFAULT '0',
  `clientstatus` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment_infos`
--

INSERT INTO `appointment_infos` (`id`, `engrid`, `clientid`, `meetingdate`, `bookingfee`, `consultingfee`, `tlprice`, `paymentmethod`, `engrstatus`, `clientstatus`, `created_at`, `updated_at`) VALUES
(1, 7, 6, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-17 21:21:17', '2023-01-17 21:22:40'),
(2, 7, 6, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-17 21:33:16', '2023-01-17 21:39:10'),
(3, 7, 6, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-17 21:52:23', '2023-01-17 22:47:01'),
(4, 7, 6, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-17 21:57:04', '2023-01-17 22:47:19'),
(5, 7, 6, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-17 23:30:43', '2023-01-18 00:43:36'),
(6, 7, 8, '2023-01-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-18 00:21:52', '2023-01-18 00:48:41'),
(7, 7, 6, '2024-01-22', 10, 20, 30, 'cashondelivery', 1, 0, '2023-01-21 17:35:32', '2023-01-28 07:39:19'),
(8, 7, 9, '2023-01-25', 10, 20, 30, 'cashondelivery', 1, 0, '2023-01-21 19:20:26', '2023-01-21 19:35:53'),
(9, 7, 9, '2023-01-21', 10, 20, 30, 'cashondelivery', 1, 1, '2023-01-21 19:34:42', '2023-01-21 19:36:53'),
(10, 7, 9, '2023-01-24', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-24 22:31:09', '2023-01-24 22:31:09'),
(11, 7, 6, '2023-01-27', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-25 00:34:43', '2023-01-25 00:34:43'),
(12, 7, 6, '2023-01-28', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-28 07:37:16', '2023-01-28 07:37:16'),
(13, 7, 6, '2023-01-31', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-31 10:54:08', '2023-01-31 10:54:08'),
(14, 7, 6, '2023-01-31', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-31 11:02:08', '2023-01-31 11:02:08'),
(15, 7, 6, '2023-01-31', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-31 11:07:39', '2023-01-31 11:07:39'),
(16, 7, 6, '2023-01-31', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-31 11:24:35', '2023-01-31 11:24:35'),
(17, 7, 6, '2023-02-01', 10, 20, 30, 'cashondelivery', 0, 0, '2023-01-31 16:50:14', '2023-01-31 16:50:14'),
(18, 31, 6, '2023-02-01', 10, 20, 30, 'cashondelivery', 1, 0, '2023-02-01 08:54:11', '2023-02-01 10:01:52'),
(19, 31, 6, '2023-02-01', 10, 20, 30, 'cashondelivery', 0, 0, '2023-02-01 10:03:56', '2023-02-01 10:03:56'),
(20, 1, 5, '2023-02-11', 10, 20, 30, 'cashondelivery', 0, 0, '2023-02-11 09:23:01', '2023-02-11 09:23:01'),
(21, 8, 5, '2023-02-11', 10, 20, 30, 'cashondelivery', 1, 1, '2023-02-11 10:09:15', '2023-02-11 10:14:01'),
(22, 8, 5, '2023-02-11', 10, 20, 30, 'cashondelivery', 1, 1, '2023-02-11 11:02:16', '2023-02-11 11:06:16'),
(23, 8, 5, '2023-02-11', 10, 20, 30, 'cashondelivery', 2, 0, '2023-02-11 11:06:42', '2023-02-11 11:06:58'),
(24, 10, 5, '2023-02-17', 10, 20, 30, 'cashondelivery', 1, 1, '2023-02-17 06:26:07', '2023-02-17 06:28:34'),
(25, 10, 5, '2023-02-18', 10, 20, 30, 'cashondelivery', 0, 0, '2023-02-17 06:36:38', '2023-02-17 06:36:38'),
(26, 10, 13, '2023-02-20', 10, 20, 30, 'cashondelivery', 0, 0, '2023-02-20 06:42:03', '2023-02-20 06:42:03'),
(27, 1, 15, '2023-02-24', 10, 20, 30, 'cardpayment', 0, 0, '2023-02-20 07:32:29', '2023-02-20 07:32:29'),
(28, 23, 25, '2023-04-14', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-14 10:52:34', '2023-04-14 10:52:34'),
(29, 33, 34, '2023-04-19', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-19 09:37:15', '2023-04-19 09:37:15'),
(30, 33, 34, '2023-04-19', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-19 09:38:29', '2023-04-19 09:38:29'),
(31, 23, 34, '2023-04-19', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-19 09:47:44', '2023-04-19 09:47:44'),
(32, 33, 34, '2023-04-19', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-19 09:48:08', '2023-04-19 09:48:08'),
(33, 45, 25, '2023-04-27', 10, 20, 30, 'cardpayment', 0, 0, '2023-04-27 08:08:16', '2023-04-27 08:08:16'),
(34, 23, 75, '2023-04-29', 10, 20, 30, 'cashondelivery', 0, 0, '2023-04-29 04:45:33', '2023-04-29 04:45:33'),
(35, 23, 24, '2023-05-05', 10, 20, 30, 'cardpayment', 0, 0, '2023-05-04 11:58:51', '2023-05-04 11:58:51'),
(36, 23, 24, '2023-05-10', 10, 20, 30, 'cashondelivery', 0, 0, '2023-05-10 05:55:17', '2023-05-10 05:55:17'),
(37, 23, 28, '2023-05-11', 10, 20, 30, 'paypal', 0, 0, '2023-05-11 05:41:07', '2023-05-11 05:41:07');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `engr_id` int NOT NULL,
  `client_id` int NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `file` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `sender_id` int NOT NULL,
  `m_status` int NOT NULL DEFAULT '0',
  `f_status` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `order_id`, `engr_id`, `client_id`, `message`, `file`, `sender_id`, `m_status`, `f_status`, `created_at`, `updated_at`) VALUES
(1, 1, 23, 24, 'Hello', NULL, 24, 1, 0, '2023-06-13 06:40:47', '2023-06-13 06:41:03'),
(2, 1, 23, 24, 'Yes', NULL, 23, 0, 0, '2023-06-13 06:40:52', '2023-06-13 06:40:52'),
(3, 1, 23, 24, 'i want your help', NULL, 24, 0, 0, '2023-06-13 06:41:30', '2023-06-13 06:41:30'),
(4, 1, 23, 24, 'ok', NULL, 23, 0, 0, '2023-06-13 06:41:43', '2023-06-13 06:41:43'),
(5, 1, 23, 24, NULL, '202306131141581661317236.jpg', 24, 0, 0, '2023-06-13 06:41:58', '2023-06-13 06:41:58'),
(6, 1, 23, 24, NULL, '20230613114205demo.png', 23, 0, 0, '2023-06-13 06:42:05', '2023-06-13 06:42:05'),
(7, 1, 23, 24, 'is this your picture', NULL, 24, 0, 0, '2023-06-13 06:42:17', '2023-06-13 06:42:17'),
(8, 1, 23, 24, 'no', NULL, 23, 0, 0, '2023-06-13 06:42:21', '2023-06-13 06:42:21'),
(9, 7, 23, 24, NULL, '20230613131149Capture.PNG', 23, 0, 0, '2023-06-13 08:11:49', '2023-06-13 08:11:49'),
(10, 7, 23, 24, 's', '20230613131229Capture.PNG', 23, 0, 0, '2023-06-13 08:12:29', '2023-06-13 08:12:29'),
(11, 7, 23, 24, 's', '20230613131230Capture.PNG', 23, 0, 0, '2023-06-13 08:12:30', '2023-06-13 08:12:30'),
(12, 7, 23, 24, 's', NULL, 23, 0, 0, '2023-06-13 08:12:31', '2023-06-13 08:12:31'),
(13, 7, 23, 24, 'd', NULL, 23, 0, 0, '2023-06-13 08:12:33', '2023-06-13 08:12:33'),
(14, 1, 23, 24, 'aksn', NULL, 24, 2, 0, '2023-06-13 10:45:46', '2023-06-13 10:46:18'),
(15, 1, 23, 24, 'Hello', NULL, 24, 0, 0, '2023-06-13 10:46:22', '2023-06-13 10:46:22'),
(16, 7, 23, 24, 'bdwjeb', NULL, 24, 2, 0, '2023-06-13 11:23:23', '2023-06-13 11:23:25'),
(17, 1, 23, 24, 'asa', NULL, 24, 0, 0, '2023-06-15 05:14:28', '2023-06-15 05:14:28');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `clientid` int NOT NULL,
  `engrid` bigint UNSIGNED NOT NULL,
  `service` int NOT NULL,
  `response` int NOT NULL,
  `comment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `replies` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `repliesdate` date DEFAULT NULL,
  `engrstatus` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `engr_levels`
--

CREATE TABLE `engr_levels` (
  `id` int NOT NULL,
  `level` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `engr_levels`
--

INSERT INTO `engr_levels` (`id`, `level`, `rate`, `created_at`, `updated_at`) VALUES
(1, 'Level One', '300', '2023-04-11 07:38:10', '2023-04-11 08:57:30'),
(2, 'Level Two', '100', '2023-04-11 07:38:24', '2023-04-11 08:57:39'),
(3, 'Level A', '200', '2023-04-11 07:38:57', '2023-04-11 08:57:44'),
(4, 'Level B', '1000', '2023-04-11 07:39:06', '2023-04-11 08:57:50'),
(6, 'Level five', '600', '2023-04-11 09:35:07', '2023-04-11 09:35:07'),
(7, 'carl kelly', '7', '2023-05-10 07:22:43', '2023-05-10 07:22:43'),
(8, 'Project Manager', '1000', '2023-06-20 07:16:42', '2023-06-20 07:16:42'),
(9, 'Project Manager', '1000', '2023-06-20 07:23:58', '2023-06-20 07:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `engr_ratings`
--

CREATE TABLE `engr_ratings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `client_id` int NOT NULL,
  `order_id` int NOT NULL,
  `rating` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `engr_ratings`
--

INSERT INTO `engr_ratings` (`id`, `user_id`, `client_id`, `order_id`, `rating`, `created_at`, `updated_at`) VALUES
(1, 23, 25, 5, '5', '2023-01-18 00:36:15', '2023-01-18 00:36:15'),
(2, 7, 6, 5, '5', '2023-01-18 00:43:36', '2023-01-18 00:43:36'),
(3, 7, 8, 6, '5', '2023-01-18 00:48:41', '2023-01-18 00:48:41'),
(4, 7, 9, 9, '5', '2023-01-21 19:36:53', '2023-01-21 19:36:53'),
(5, 23, 30, 21, '5', '2023-02-11 10:14:01', '2023-02-11 10:14:01'),
(6, 8, 5, 22, '5', '2023-02-11 11:06:16', '2023-02-11 11:06:16'),
(7, 10, 5, 24, '5', '2023-02-17 06:28:34', '2023-02-17 06:28:34');

-- --------------------------------------------------------

--
-- Table structure for table `engr_reviews`
--

CREATE TABLE `engr_reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `client_id` int NOT NULL,
  `order_id` int NOT NULL,
  `review` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `engr_reviews`
--

INSERT INTO `engr_reviews` (`id`, `user_id`, `client_id`, `order_id`, `review`, `created_at`, `updated_at`) VALUES
(1, 23, 25, 5, 'Always completed the tasks on time. Highly recommended', '2023-01-18 00:36:16', '2023-01-18 00:36:16'),
(2, 7, 6, 5, 'ok', '2023-01-18 00:43:36', '2023-01-18 00:43:36'),
(3, 7, 8, 6, 'okkk', '2023-01-18 00:48:41', '2023-01-18 00:48:41'),
(4, 7, 9, 9, 'Good Service', '2023-01-21 19:36:53', '2023-01-21 19:36:53'),
(5, 23, 30, 21, 'Wow! This book has great tips to point you in the right direction for crafting and mastering your demos! Everything is covered from the big ideas to get you started to the little details that should not be overlooked. Furthermore, after being introduced t', '2023-02-11 10:14:01', '2023-02-11 10:14:01'),
(6, 8, 5, 22, 'd', '2023-02-11 11:06:16', '2023-02-11 11:06:16'),
(7, 10, 5, 24, 'new test rating of check', '2023-02-17 06:28:34', '2023-02-17 06:28:34');

-- --------------------------------------------------------

--
-- Table structure for table `eng_categories`
--

CREATE TABLE `eng_categories` (
  `id` int NOT NULL,
  `engrcategory` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `engrcategorylogo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rate` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eng_categories`
--

INSERT INTO `eng_categories` (`id`, `engrcategory`, `engrcategorylogo`, `rate`, `created_at`, `updated_at`) VALUES
(1, 'UHT', 'uht.jpg', '200', '2022-10-08 06:20:08', '2023-04-11 08:50:03'),
(2, 'TBA9/TBA19', 'tba9.jpg', '500', '2022-10-08 03:09:57', '2023-04-11 08:50:09'),
(3, 'TBA8', 'tba8.jpeg', '432', '2022-10-08 03:10:25', '2023-04-11 08:49:54'),
(4, 'TBA22', 'tba22.jpg', '123', '2022-10-08 03:10:45', '2023-04-11 08:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group_chats`
--

CREATE TABLE `group_chats` (
  `id` bigint UNSIGNED NOT NULL,
  `senderid` int NOT NULL,
  `groupid` bigint UNSIGNED NOT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `group_infos`
--

CREATE TABLE `group_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `groupname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `groupmember` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_07_01_094129_create_eng_categories_table', 1),
(6, '2022_07_01_110127_create_packages_table', 1),
(7, '2022_07_14_064633_create_package_infos_table', 1),
(8, '2022_07_14_065039_create_appointment_infos_table', 1),
(9, '2022_08_25_110738_create_comments_table', 1),
(10, '2022_09_02_052243_create_one_chats_table', 1),
(11, '2022_09_02_052604_create_group_chats_table', 1),
(12, '2022_09_02_052901_create_group_infos_table', 1),
(19, '2014_10_12_000000_create_users_table', 2),
(20, '2022_12_08_101456_create_video_consaltants_table', 3),
(21, '2022_12_13_125221_create_jobs_table', 4),
(22, '2023_01_03_122440_create_engr_ratings_table', 4),
(23, '2023_01_03_122833_create_engr_reviews_table', 5),
(24, '2023_01_03_160600_add_order_id_to_engr_ratings', 6),
(25, '2023_01_03_160857_add_order_id_to_engr_reviews', 7);

-- --------------------------------------------------------

--
-- Table structure for table `one_chats`
--

CREATE TABLE `one_chats` (
  `id` bigint UNSIGNED NOT NULL,
  `clientid` bigint UNSIGNED NOT NULL,
  `engrid` int NOT NULL,
  `senderid` int NOT NULL,
  `reciverid` int NOT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `engr_id` int NOT NULL,
  `client_id` int NOT NULL,
  `task_id` int NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `location` text NOT NULL,
  `status` int NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `client_confirm` int NOT NULL,
  `engr_confirm` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `engr_id`, `client_id`, `task_id`, `date`, `time`, `location`, `status`, `created_at`, `updated_at`, `client_confirm`, `engr_confirm`) VALUES
(1, 23, 24, 6, '2023-05-20', '18:30:00', 'Gujranwala, Pakistan', 1, '2023-05-16 10:08:10', '2023-05-16 10:13:06', 2, 2),
(2, 23, 24, 8, '2023-05-16', '21:30:00', 'Gujranwala, Pakistan', 1, '2023-05-16 10:40:06', '2023-05-17 10:58:15', 2, 2),
(3, 23, 24, 6, '2023-05-17', '14:30:00', 'Gujranwala, Pakistan', 1, '2023-05-17 05:55:24', '2023-05-17 07:22:56', 2, 2),
(5, 23, 24, 8, '2023-05-19', '14:00:00', 'Gujranwala, Pakistan', 1, '2023-05-18 10:42:37', '2023-05-18 10:44:35', 2, 2),
(6, 23, 24, 6, '2023-06-07', '23:15:00', 'Gujranwala, Pakistan', 1, '2023-06-07 06:15:49', '2023-06-13 07:45:24', 2, 2),
(7, 23, 24, 6, '2023-06-13', '16:00:00', 'Gujranwala', 1, '2023-06-13 05:45:42', '2023-06-13 05:50:36', 2, 2),
(8, 23, 48, 7, '2023-06-14', '13:30:00', 'Gujranwala, Pakistan', 1, '2023-06-13 13:47:27', '2023-06-13 13:50:59', 2, 2),
(9, 23, 24, 6, '2023-06-20', '14:00:00', 'Gujranwala, Pakistan', 1, '2023-06-20 06:48:28', '2023-06-20 07:36:33', 2, 2),
(10, 41, 55, 6, '2023-08-24', '15:15:00', 'Gujranwala, Pakistan', 1, '2023-08-01 10:12:38', '2023-08-01 10:12:38', 2, 1),
(11, 23, 28, 6, '2023-09-02', '10:44:00', 'Lahore, Pakistan', 1, '2023-09-01 05:44:10', '2023-09-01 05:44:10', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_logs`
--

CREATE TABLE `order_logs` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `task_id` int NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `location` text NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  `offer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_logs`
--

INSERT INTO `order_logs` (`id`, `order_id`, `task_id`, `date`, `time`, `location`, `created_at`, `updated_at`, `offer`) VALUES
(1, 1, 6, '2023-05-20', '18:00:00', 'Gujranwala, Pakistan', '2023-05-16 10:08:10', '2023-05-16 10:08:10', 'client'),
(2, 1, 6, '2023-05-20', '18:30:00', 'Gujranwala, Pakistan', '2023-05-16 10:12:57', '2023-05-16 10:12:57', 'engineer'),
(3, 2, 8, '2023-05-16', '21:00:00', 'Gujranwala, Pakistan', '2023-05-16 10:40:06', '2023-05-16 10:40:06', 'client'),
(4, 3, 6, '2023-05-17', '00:00:00', 'Gujranwala, Pakistan', '2023-05-17 05:55:24', '2023-05-17 05:55:24', 'client'),
(5, 3, 6, '2023-05-17', '13:00:00', 'Gujranwala, Pakistan', '2023-05-17 06:11:36', '2023-05-17 06:11:36', 'engineer'),
(6, 3, 6, '2023-05-17', '14:30:00', 'Gujranwala, Pakistan', '2023-05-17 07:22:35', '2023-05-17 07:22:35', 'client'),
(7, 2, 8, '2023-05-16', '21:30:00', 'Gujranwala, Pakistan', '2023-05-17 10:50:46', '2023-05-17 10:50:46', 'engineer'),
(9, 5, 8, '2023-05-19', '12:00:00', 'Gujranwala, Pakistan', '2023-05-18 10:42:37', '2023-05-18 10:42:37', 'client'),
(10, 5, 8, '2023-05-19', '14:00:00', 'Gujranwala, Pakistan', '2023-05-18 10:44:12', '2023-05-18 10:44:12', 'engineer'),
(11, 6, 6, '2023-06-07', '23:15:00', 'Gujranwala, Pakistan', '2023-06-07 06:15:49', '2023-06-07 06:15:49', 'client'),
(12, 7, 6, '2023-06-13', '10:45:00', 'Gujranwala', '2023-06-13 05:45:42', '2023-06-13 05:45:42', 'client'),
(13, 7, 6, '2023-06-13', '12:47:00', 'Gujranwala', '2023-06-13 05:48:12', '2023-06-13 05:48:12', 'engineer'),
(14, 7, 6, '2023-06-13', '14:00:00', 'Gujranwala', '2023-06-13 05:49:42', '2023-06-13 05:49:42', 'client'),
(15, 7, 6, '2023-06-13', '16:00:00', 'Gujranwala', '2023-06-13 05:50:14', '2023-06-13 05:50:14', 'engineer'),
(16, 8, 7, '2023-06-14', '13:30:00', 'Gujranwala, Pakistan', '2023-06-13 13:47:27', '2023-06-13 13:47:27', 'client'),
(17, 9, 6, '2023-06-20', '14:00:00', 'Gujranwala, Pakistan', '2023-06-20 06:48:28', '2023-06-20 06:48:28', 'client'),
(18, 10, 6, '2023-08-24', '15:15:00', 'Gujranwala, Pakistan', '2023-08-01 10:12:38', '2023-08-01 10:12:38', 'client'),
(19, 11, 6, '2023-09-02', '10:44:00', 'Lahore, Pakistan', '2023-09-01 05:44:10', '2023-09-01 05:44:10', 'client');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint UNSIGNED NOT NULL,
  `packagetype` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `package_infos`
--

CREATE TABLE `package_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `packagename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `packagetype` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `packageprice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `packagespecification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `packageduration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package_infos`
--

INSERT INTO `package_infos` (`id`, `packagename`, `packagetype`, `packageprice`, `packagespecification`, `packageduration`, `created_at`, `updated_at`) VALUES
(1, 'Test Starter Package', 'starter', '100', 'Test Desc', '10', '2023-04-20 06:01:32', '2023-04-20 06:01:32'),
(2, 'First Package', 'starter', '20,000', 'testing', '3', '2023-04-20 06:04:36', '2023-04-20 06:04:36'),
(3, 'Business Package', 'business', '150', 'demo', '6', '2023-04-20 06:05:20', '2023-04-20 06:05:20'),
(7, 'demo', 'enterprize', '150', 'testing', '6', '2023-04-20 06:31:23', '2023-04-20 06:31:23'),
(8, 'abc', 'business', '100', 'xyz', '2', '2023-06-20 07:18:50', '2023-06-20 07:18:50');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_packages`
--

CREATE TABLE `purchase_packages` (
  `id` int NOT NULL,
  `engr_id` int NOT NULL,
  `package_id` int NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int NOT NULL,
  `taskname` varchar(255) NOT NULL,
  `taskprice` int NOT NULL,
  `taskdescription` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `taskname`, `taskprice`, `taskdescription`) VALUES
(6, 'Task one', 500, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'),
(7, 'Task two', 700, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'),
(8, 'Task three', 1000, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `pic` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `engrcategoryid` varchar(255) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `workplacetype` varchar(255) DEFAULT NULL,
  `jobtype` varchar(255) DEFAULT NULL,
  `about` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci,
  `emailcode` int DEFAULT NULL,
  `emailstatus` int NOT NULL DEFAULT '0',
  `docsstatus` int NOT NULL DEFAULT '0',
  `status` int NOT NULL DEFAULT '0',
  `adminengr` int NOT NULL DEFAULT '0',
  `latitude` longtext,
  `longitude` longtext,
  `address` varchar(255) DEFAULT NULL,
  `subcity` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `short_country` varchar(255) DEFAULT NULL,
  `signupoption` int NOT NULL DEFAULT '0',
  `salary` varchar(255) DEFAULT NULL,
  `engr_certificates` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `engr_expr` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `card_number` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `card_exp_date` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `security_code` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `card_pin` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `engr_level` int DEFAULT NULL,
  `facebook_id` text,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `pic`, `fname`, `lname`, `email`, `email_verified_at`, `password`, `role`, `mobile`, `engrcategoryid`, `cv`, `workplacetype`, `jobtype`, `about`, `emailcode`, `emailstatus`, `docsstatus`, `status`, `adminengr`, `latitude`, `longitude`, `address`, `subcity`, `city`, `state`, `country`, `short_country`, `signupoption`, `salary`, `engr_certificates`, `engr_expr`, `card_number`, `card_exp_date`, `security_code`, `card_pin`, `engr_level`, `facebook_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(15, 'https://graph.facebook.com/v3.3/1620512425028414/picture?type=normal', 'Basil Saleem', NULL, 'ibasilsaleem@gmail.com', NULL, '$2y$10$Acav0r7tEW0WdEQcLPsqdO3TAnpt4CczspRhhRh/BBXnZDNBDvPC2', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 694961, 0, 0, 0, 0, NULL, NULL, 'Gujranwala, Pakistan', NULL, 'Gujranwala', NULL, ' Pakistan', NULL, 1, NULL, NULL, NULL, '1231231231231231231', '2023-06-06', '1234', '1234', NULL, NULL, NULL, '2023-04-29 11:46:40', '2023-05-10 10:56:10'),
(16, 'https://graph.facebook.com/v3.3/1942071306129530/picture?type=normal', 'Qamar Mughal', NULL, 'qamar@pms.net.pk', NULL, '$2y$10$176n09JpkzzlMjRB8GdoLOOf9J5yE/NtGIHLxWcIvTPj0p1t.wSjW', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 955427, 0, 0, 0, 0, '32.1768473', '74.1827005', 'Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', ' Pakistan', 'pk', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-04-29 11:58:43', '2023-04-29 11:58:54'),
(17, 'https://graph.facebook.com/v3.3/1942071306129530/picture?type=normal', 'Qamar Mughal', NULL, '', NULL, '$2y$10$1t1Y9iUxUkuCU2QsDrwx6..8hrhmLzgwvoSxVDgnpxeNohIZ638EG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 625162, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-04-29 11:59:01', '2023-04-29 11:59:01'),
(18, 'https://graph.facebook.com/v3.3/1942071306129530/picture?type=normal', 'Qamar Mughal', NULL, '', NULL, '$2y$10$B9s1Tdt5h7SuhTRd0eMsq.Y93IkVuFIMYnfgZjbRTrQBlmqz1BXyS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 449724, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-04-29 12:35:22', '2023-04-29 12:35:22'),
(23, '1683003402demo.png', 'Engineer', 'One', 'engineerone@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(24, '16830036201661317236.jpg', 'Client', 'One', 'clientone@gmail.com', NULL, '$2y$10$YJqnHXyu.t9EYXio37wvK.peK1TEEK7oLLiOts9HO92wQlNz7vtAS', 'user', '+923170784394', '0', NULL, NULL, NULL, NULL, 424052, 0, 0, 0, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-25', '12345678', '1234', NULL, NULL, NULL, '2023-05-02 05:00:20', '2023-05-20 05:23:41'),
(25, '1683003703arslan.png', 'Admin', 'One', 'admin@gmail.com', NULL, '$2y$10$YMTaWoHh61n0y9dvBegmlu96QchRN5pIbsiToNapdHXxBBXM9NiE2', 'admin', '03170234519', '0', NULL, NULL, NULL, NULL, 972374, 0, 0, 0, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-02 05:01:43', '2023-05-02 05:01:43'),
(27, 'https://graph.facebook.com/v3.3/1559043744615936/picture?type=normal', 'Asad Mughal', NULL, 'mughalasad943@gmail.com', NULL, '$2y$10$JUj9XjLQyz3ZmugiOn0./O..xwMY1d1SS4atfgsXCSqktrjUeXRXO', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 370829, 0, 0, 0, 0, NULL, NULL, 'Gujranwala, Pakistan', NULL, 'Gujranwala', NULL, ' Pakistan', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-04 08:59:06', '2023-05-04 08:59:18'),
(28, 'https://lh3.googleusercontent.com/a/AGNmyxZf9VG6ZKJJlb02YcJzcv439-IUVl-3HLXZH_yb=s96-c', 'Qamar', 'Hussain', 'qamarmughal064@gmail.com', NULL, '$2y$10$5fu5x9mra1ufGW.IV71z/OXxi9D8eoOgBNI94cxNMbWUtqP3DoQnm', 'user', '03207630318', NULL, NULL, NULL, NULL, NULL, 963253, 0, 0, 0, 0, '32.1751188', '74.1827005', 'Gujranwala, Pakistan', NULL, 'Gujranwala', 'Punjab', 'Pakistan', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-11 05:36:06', '2023-05-11 06:11:16'),
(29, '1684133539tp.PNG', 'tst', 'test', 'wonax31279@appxapi.com', NULL, '$2y$10$mcU9/tlNnhhvi3e4IN0mPO/Nur2/r65CEa2db5Y5PZf6EDixCcoxS', 'enge', '123123123', '1', NULL, NULL, NULL, NULL, 354959, 1, 0, 0, 0, '32.1876919', '74.1944529', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-15 06:52:19', '2023-05-15 06:52:41'),
(30, '1684406101EP1.PNG', 'test', 'test', 'zikkilirzu@gufum.com', NULL, '$2y$10$FzgjDiSI1KbhmJopw5zE/eg5yOxvSFJE35RoxeU6lYh/PBQq269cW', 'enge', '1231 23123', '1', NULL, NULL, NULL, NULL, 560549, 1, 0, 1, 0, '32.1876919', '74.1944529', '3 Allah Wala Bazar, Madina Colony Fatomand, Gujranwala, Punjab, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2023-05-18 10:35:01', '2023-06-20 07:13:12'),
(31, '1684406263EP1.PNG', 'test', 'test', 'sitpms3@gmail.com', NULL, '$2y$10$LSxybGSmn6E4MKEnIVpqA.kal/nzDmIMSf9cOERyYJXpitPRGPDTe', 'user', '123123123', '0', NULL, NULL, NULL, NULL, 351675, 0, 0, 0, 0, '32.1876919', '74.1944529', '3 Allah Wala Bazar, Madina Colony Fatomand, Gujranwala, Punjab, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-18 10:37:43', '2023-05-18 10:37:43'),
(32, '168663102120230608173314Logo-copy1-e1680083228189 (1).png', 'Test', 'eng', 'peyov23806@soremap.com', NULL, '$2y$10$MZhZMfn5lDY.KVvBOUoRruxJNSs53542HkyqTBcrm57nv6cnPqv0q', 'enge', '123123123123', '1', '1686631682.Minutes of Meeting FMS Sami Goods.pdf', 'onsite', 'full', 'jasjdaskldjakldjaskldjasklj', 148264, 1, 1, 1, 0, '32.1751188', '74.1827005', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '[\"Capture.PNG\"]', '[\"Capture.PNG\"]', '123412431234', '2023-06-13', '123123', '123123', 1, NULL, NULL, '2023-06-13 04:37:01', '2023-06-13 04:50:25'),
(38, '1683003402demo.png', 'Engineer', 'Two', 'engineertwo@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(39, '1683003402demo.png', 'Engineer', 'Three', 'engineerthree@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(40, '1683003402demo.png', 'Engineer', 'Four', 'engineerfour@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(41, '1683003402demo.png', 'Engineer', 'Five', 'engineerfive@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(42, '1683003402demo.png', 'Engineer', 'Six', 'engineersix@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'london', 'london', 'England', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-06-13 13:43:36'),
(43, '1683003402demo.png', 'Engineer', 'Seven', 'engineerseven@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(44, '1683003402demo.png', 'Engineer', 'Eight', 'engineereight@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(45, '1683003402demo.png', 'Engineer', 'Nine', 'engineernine@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(46, '1683003402demo.png', 'Engineer', 'Ten', 'engineerten@gmail.com', NULL, '$2y$10$5ytAnA6IKXYcpYDnEvO8nOde4nwYaHi0wI34YetTxWozzpAgGzTsS', 'enge', '03170234519', '1', NULL, 'onsite', 'full', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra.\r\n\r\n Donec vel egestas dolor, nec dignissim metus. Donec augue elit, rhoncus ac sodales id, porttitor vitae est. Donec laoreet rutrum libero sed pharetra. Duis a arcu convallis, gravida purus eget, mollis diam.', 938357, 1, 1, 1, 0, '32.1751188', '74.1827005', '55GM+23 Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '1111 1111 1111 1111', '2023-05-16', '12345678', '123', 1, NULL, NULL, '2023-05-02 04:56:42', '2023-05-02 05:02:28'),
(47, 'https://media.licdn.com/dms/image/C5603AQHtlYvxXjdq1g/profile-displayphoto-shrink_100_100/0/1557574456561?e=1692230400&v=beta&t=j8wS7M9nC9upayXP8CgiyV0gCA1q6LY0R6wJWvhFHFY', 'Peter Parker', NULL, 'purchase@trepak.pk', NULL, '$2y$10$jS4r8usB86G.fpvFSZceP.ZBH63NnSB6rQ3LPRfEYsak10pYSjIdC', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 803826, 0, 0, 0, 0, '32.1780448', '74.1744047', 'Gujranwala, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', ' Pakistan', 'pk', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-13 13:00:44', '2023-06-13 13:00:52'),
(48, '1686662094500ml Slim.jpeg', 'abdul', 'rehman', 'info@trepak.pk', NULL, '$2y$10$.rhQxxy38o4s5Y5Qcj8.PenpTCvwMNkyGlV7AY6Qtej/MQ4kS1TLS', 'user', '3217415373', '0', NULL, NULL, NULL, NULL, 162927, 0, 0, 0, 0, '32.1747648', '74.1823682', '55FJ+XV2, Road, Model Town, Gujranwala, Punjab, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-13 13:14:54', '2023-06-13 13:14:54'),
(49, '1686664632WhatsApp Image 2023-04-21 at 11.23.28 AM.jpeg', 'aaa', 'ggg', 'info@ty.ok', NULL, '$2y$10$LmjdN7WXT8KNsBro7NLojO/rf9xM9aS5Ul4kurNeVnbDeI61aAWqW', 'enge', '3217657657', '2', NULL, NULL, NULL, NULL, 762026, 0, 0, 0, 0, '32.1876919', '74.1944529', 'Daewoo Express, Gujranwala Bus Terminal, Fatomand, Gujranwala, Punjab, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-13 13:57:12', '2023-06-13 13:57:12'),
(50, 'engineer1.jpg', 'Muahammad', 'Zaffar', 'engineer1@gmail.com', NULL, '$2y$10$MO3j09ObGABMQTG2UxfalewJzeoNuxlCun7ivLtAr4/e6oYWaO0zi', 'enge', '030000000', NULL, NULL, NULL, NULL, NULL, 758180, 0, 0, 1, 1, '0', '0', 'Model Town Gujranwala Punjab Pakistan', 'Model Town', 'Gujranwala', 'punjab', 'Pakistan', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-20 07:08:22', '2023-06-20 07:08:22'),
(51, 'engineer1.jpg', 'Muahammad', 'Zaffar', 'engineer11@gmail.com', NULL, '$2y$10$EbDw7ML9OGJI9Aszgr4TwutwQtaieTI6oaHP7WBryFPKfMPzmhZvS', 'enge', '030000000', NULL, NULL, NULL, NULL, NULL, 860640, 0, 0, 1, 1, '0', '0', 'Model Town Gujranwala Punjab Pakistan', 'Model Town', 'Gujranwala', 'punjab', 'Pakistan', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-20 07:10:27', '2023-06-20 07:10:27'),
(52, '1687246033engineer1.jpg', 'Muahammad', 'Zaffar', 'client11@gmail.com', NULL, '$2y$10$41aQlIu4THT7e1CZs7bwO.iS/n6Z8YQRxVpNwWIIVPoi.ad1TVdvG', 'user', '300000000', '0', NULL, NULL, NULL, NULL, 612588, 0, 0, 0, 0, '26.2820307', '50.6473612', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, '123456', '2023-02-06', '1234', '1234', NULL, NULL, NULL, '2023-06-20 07:27:13', '2023-06-20 07:30:44'),
(53, 'engineer1.jpg', 'Muahammad', 'Ali', 'engineer12@gmail.com', NULL, '$2y$10$RwJtJPSbcAG56BUJs1aQQOcXUdLdxKtZPF.C1xQUqkJyBStweWoZq', 'enge', '030000000', NULL, NULL, NULL, NULL, NULL, 677867, 0, 0, 1, 1, '1000000', '1000000', 'Model Town Gujranwala Punjab Pakistan', 'Model Town', 'Gujranwala', 'punjab', 'Pakistan', NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-20 07:40:34', '2023-06-20 07:40:34'),
(54, '1687246989engineer1.jpg', 'Muahammad', 'Zaffar', 'engineer13@gmail.com', NULL, '$2y$10$we1xLBNifPc.SC5g8.owuO7ooc1MVaS6T4ELV8x2LPK7lbGjzKsdy', 'user', '0300000000', '0', NULL, NULL, NULL, NULL, 122708, 0, 0, 0, 0, '34.0836708', '74.7972825', '162, Balgarden - Nursing garh Rd, Balgarden, Srinagar, 190010', 'Srinagar', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-06-20 07:43:09', '2023-06-20 07:43:09'),
(55, '1690884547abf00e4e03ac80aca66273c2a9cff7ea.png', 'Ahmad', 'Raza', 'test@domain.com', NULL, '$2y$10$O3UOROHA3ysQ3nyiHvlzv.V1ojyok6/Dl1ko3pWtBuovUucQAnXt6', 'user', '+92658756698', '0', NULL, NULL, NULL, NULL, 119605, 0, 0, 0, 0, '32.1876919', '74.1944529', '55a Street No. 1, small industrial estate Fatomand, Gujranwala, Punjab, Pakistan', 'Gujranwala', 'Gujranwala', 'Punjab', 'Pakistan', 'pk', 0, NULL, NULL, NULL, '4242424242424242', '2023-02-09', '123', '1111', NULL, NULL, NULL, '2023-08-01 10:09:07', '2023-08-01 10:13:36'),
(56, 'https://graph.facebook.com/v3.3/26802227111413/picture?type=normal', 'Prash RosnBrickberg', NULL, 'renalyn.gallego@fantasticsupport.net', NULL, '$2y$10$7jlI3S.dxIMW0vnPvwrG.uCejHNoKjYsnHTvj6vNF32hIbOtUBidW', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 706449, 0, 0, 0, 0, '7.0963357', '125.6294086', 'Mexicali, Baja California, Mexico', 'Davao City', 'Mexicali', 'Davao Region', ' Baja California', 'ph', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-09-15 13:28:27', '2023-09-15 13:29:01'),
(57, 'https://graph.facebook.com/v3.3/31902227525310/picture?type=normal', 'Linda Viscomiman', NULL, 'fyjumfcgrv_1650597599@tfbnw.net', NULL, '$2y$10$ZAZPGFO2Ody4PhmSdS9U5umLBCLL.W9SO3L/oEpdZD1VZz.JIePFe', 'user', NULL, NULL, NULL, NULL, NULL, NULL, 238694, 0, 0, 0, 0, '36.778261', '-119.4179324', 'California, USA', 'Sanger', 'California', 'California', ' USA', 'us', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-09-15 14:08:52', '2023-09-15 14:09:09');

-- --------------------------------------------------------

--
-- Table structure for table `video_consaltants`
--

CREATE TABLE `video_consaltants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `engr_id` bigint UNSIGNED NOT NULL,
  `client_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `engr_reply` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_reply` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orderstatus` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_consaltants`
--

INSERT INTO `video_consaltants` (`id`, `user_id`, `engr_id`, `client_phone`, `client_date`, `client_time`, `engr_reply`, `client_reply`, `orderstatus`, `created_at`, `updated_at`) VALUES
(1, 6, 7, '03123456789', '2023-01-18', '17:10', '2023-01-18,17:10', NULL, 1, '2023-01-17 21:30:55', '2023-01-17 21:32:29'),
(2, 6, 7, '032078459', '2023-01-21', '16:00', 'Done', NULL, 1, '2023-01-17 21:35:27', '2023-01-17 21:36:26'),
(3, 6, 7, '01236548', '2023-01-17', '17:44', 'Done', NULL, 1, '2023-01-17 22:45:01', '2023-01-17 22:45:10'),
(4, 8, 7, '12345678', '2023-01-20', '16:00', 'Done', NULL, 1, '2023-01-17 23:59:23', '2023-01-18 00:00:08'),
(5, 8, 7, '78945623', '2023-01-18', '19:00', 'Done', NULL, 1, '2023-01-18 00:20:15', '2023-01-18 00:20:44'),
(6, 9, 7, '03127894561', '2023-01-21', '16:15', 'Done', NULL, 1, '2023-01-21 19:27:54', '2023-01-21 19:29:34'),
(7, 9, 7, '03217543242', '2023-01-24', '15:29', '2023-01-25,19:33', NULL, 0, '2023-01-24 22:28:22', '2023-01-25 00:31:38'),
(8, 9, 7, '03217543242', '2023-01-24', '15:29', NULL, NULL, 0, '2023-01-24 22:28:24', '2023-01-24 22:28:24'),
(9, 9, 7, '089798789', '2023-01-24', '18:36', NULL, NULL, 0, '2023-01-24 22:33:51', '2023-01-24 22:33:51'),
(10, 6, 7, '08798689678', '2023-01-24', '20:00', NULL, NULL, 0, '2023-01-25 00:35:35', '2023-01-25 00:35:35'),
(11, 6, 7, '0317012345', '2023-01-28', '18:00', 'Done', NULL, 1, '2023-01-28 07:42:38', '2023-01-28 07:44:40'),
(12, 3, 2, '03207896541', '2023-02-04', '18:00', 'Done', NULL, 1, '2023-02-04 05:55:36', '2023-02-04 05:59:50'),
(13, 5, 8, '03211234567', '2023-02-11', '20:00', NULL, NULL, 0, '2023-02-11 10:11:36', '2023-02-11 10:11:36'),
(14, 5, 8, 'a123123', '2023-02-11', '12:00', '2023-02-11,12:00', '2023-02-11,13:00', 1, '2023-02-11 11:07:59', '2023-02-11 11:10:41'),
(15, 12, 4, '03056041005', '2023-02-22', '11:49', NULL, NULL, 0, '2023-02-20 06:49:09', '2023-02-20 06:49:09'),
(16, 15, 1, '3036069059', '2023-02-20', '12:06', NULL, NULL, 0, '2023-02-20 07:30:25', '2023-02-20 07:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `websockets_statistics_entries`
--

CREATE TABLE `websockets_statistics_entries` (
  `id` int UNSIGNED NOT NULL,
  `app_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peak_connection_count` int NOT NULL,
  `websocket_message_count` int NOT NULL,
  `api_message_count` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment_infos`
--
ALTER TABLE `appointment_infos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_infos_engrid_foreign` (`engrid`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_engrid_foreign` (`engrid`);

--
-- Indexes for table `engr_levels`
--
ALTER TABLE `engr_levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `engr_ratings`
--
ALTER TABLE `engr_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engr_ratings_user_id_foreign` (`user_id`);

--
-- Indexes for table `engr_reviews`
--
ALTER TABLE `engr_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engr_reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `eng_categories`
--
ALTER TABLE `eng_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_chats`
--
ALTER TABLE `group_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_chats_groupid_foreign` (`groupid`);

--
-- Indexes for table `group_infos`
--
ALTER TABLE `group_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`(191));

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `one_chats`
--
ALTER TABLE `one_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `one_chats_clientid_foreign` (`clientid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_logs`
--
ALTER TABLE `order_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_infos`
--
ALTER TABLE `package_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`(191));

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`(191),`tokenable_id`);

--
-- Indexes for table `purchase_packages`
--
ALTER TABLE `purchase_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_consaltants`
--
ALTER TABLE `video_consaltants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment_infos`
--
ALTER TABLE `appointment_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `engr_levels`
--
ALTER TABLE `engr_levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `engr_ratings`
--
ALTER TABLE `engr_ratings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `engr_reviews`
--
ALTER TABLE `engr_reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `eng_categories`
--
ALTER TABLE `eng_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_logs`
--
ALTER TABLE `order_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `package_infos`
--
ALTER TABLE `package_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purchase_packages`
--
ALTER TABLE `purchase_packages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `video_consaltants`
--
ALTER TABLE `video_consaltants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
