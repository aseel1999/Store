-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2023 at 02:04 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coll`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `subject_id`, `causer_type`, `causer_id`, `properties`, `created_at`, `updated_at`) VALUES
(1, '1', ' إضافة تصنيف جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:21:26', '2023-03-12 07:21:26'),
(2, '2', ' إضافة تصنيف جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:22:07', '2023-03-12 07:22:07'),
(3, 'default', ' إضافة  دولة جديدة', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:23:13', '2023-03-12 07:23:13'),
(4, 'default', ' إضافة  دولة جديدة', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:25:07', '2023-03-12 07:25:07'),
(5, 'default', ' إضافة  دولة جديدة', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:26:13', '2023-03-12 07:26:13'),
(6, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:26:34', '2023-03-12 07:26:34'),
(7, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:26:49', '2023-03-12 07:26:49'),
(8, 'default', ' إضافة مدينة جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:27:16', '2023-03-12 07:27:16'),
(9, 'default', ' إضافة مدينة جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:27:40', '2023-03-12 07:27:40'),
(10, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:28:11', '2023-03-12 07:28:11'),
(11, 'blue', ' إضافة لون  جديد', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:28:44', '2023-03-12 07:28:44'),
(12, 'أحمر', ' إضافة لون  جديد', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:28:56', '2023-03-12 07:28:56'),
(13, 'green', ' إضافة لون  جديد', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:29:13', '2023-03-12 07:29:13'),
(14, 'xl', ' إضافة حجم  جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:29:36', '2023-03-12 07:29:36'),
(15, 'xxl', ' إضافة حجم  جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:29:55', '2023-03-12 07:29:55'),
(16, 'xxxl', ' إضافة حجم  جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:30:15', '2023-03-12 07:30:15'),
(17, 'hott', ' إضافة كود الخصم ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-12 07:31:18', '2023-03-12 07:31:18'),
(18, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-24 00:40:46', '2023-03-24 00:40:46'),
(19, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-24 00:41:01', '2023-03-24 00:41:01'),
(20, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-24 00:58:22', '2023-03-24 00:58:22'),
(21, 'default', ' إضافة  علامة تجارية جديد ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-24 00:58:34', '2023-03-24 00:58:34'),
(22, 'as', ' تعديل كود الخصم ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-03-24 01:19:44', '2023-03-24 01:19:44'),
(23, 'default', 'تعديل  العلامة التجارية', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:14:15', '2023-04-25 09:14:15'),
(24, 'default', 'تعديل  العلامة التجارية', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:16:47', '2023-04-25 09:16:47'),
(25, 'default', 'تعديل  العلامة التجارية', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:17:00', '2023-04-25 09:17:00'),
(26, 'default', ' تصدير ملف PDF لبيانات الطلبات ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:18:22', '2023-04-25 09:18:22'),
(27, 'default', ' تصدير ملف PDF لبيانات الطلبات ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:18:26', '2023-04-25 09:18:26'),
(28, 'default', ' تصدير ملف PDF لبيانات الطلبات ', NULL, NULL, 'App\\Models\\Admin', 1, '[]', '2023-04-25 09:18:27', '2023-04-25 09:18:27');

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `address_name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `building` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `country_id`, `city_id`, `user_id`, `address_name`, `building`, `note`, `created_at`, `updated_at`, `deleted_at`) VALUES
(7, 1, 1, 1, 'wwwwwww', 'wwwwwwwwwwwww', NULL, '2023-04-06 09:11:47', '2023-04-06 09:12:06', NULL),
(8, 3, 2, 1, 'alnusierat', 'Salah aldein', NULL, '2023-04-09 06:27:34', '2023-04-09 06:27:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `mobile`, `email_verified_at`, `password`, `remember_token`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'aseel', 'aseel@gmail.com', '05941025', NULL, '$2y$10$FKJoMlCtWN.JVLIOl/Jgke/ettY0ZPKM1Ry0rdJT15987BZYCPEWi', NULL, NULL, '', '2023-03-12 09:14:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_roles`
--

CREATE TABLE `admin_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `product_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '2023-03-12 07:26:34', '2023-03-12 07:26:34', NULL),
(2, 2, '2023-03-12 07:26:49', '2023-03-12 07:26:49', NULL),
(3, 2, '2023-03-12 07:28:11', '2023-03-12 07:28:11', '0000-00-00 00:00:00'),
(4, 2, '2023-03-24 00:40:46', '2023-03-24 00:40:46', '0000-00-00 00:00:00'),
(5, 2, '2023-03-24 00:41:01', '2023-03-24 00:41:01', '0000-00-00 00:00:00'),
(6, 1, '2023-03-24 00:58:22', '2023-03-24 00:58:22', '0000-00-00 00:00:00'),
(7, 1, '2023-03-24 00:58:34', '2023-03-24 00:58:34', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `brand_translations`
--

CREATE TABLE `brand_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brand_translations`
--

INSERT INTO `brand_translations` (`id`, `brand_id`, `brand_name`, `locale`, `created_at`, `updated_at`) VALUES
(1, 1, 'wow', 'en', '2023-03-12 07:26:34', '2023-04-25 09:17:00'),
(2, 1, 'ميرسي', 'ar', '2023-03-12 07:26:34', '2023-03-12 07:26:34'),
(3, 2, 'paris', 'en', '2023-03-12 07:26:49', '2023-03-12 07:26:49'),
(4, 2, 'باريس', 'ar', '2023-03-12 07:26:49', '2023-03-12 07:26:49'),
(5, 3, 'newww', 'en', '2023-03-12 07:28:11', '2023-03-12 07:28:11'),
(6, 3, 'جديد', 'ar', '2023-03-12 07:28:11', '2023-03-12 07:28:11'),
(7, 4, 'merci', 'en', '2023-03-24 00:40:46', '2023-03-24 00:40:46'),
(8, 4, 'ميرسي', 'ar', '2023-03-24 00:40:46', '2023-03-24 00:40:46'),
(9, 5, 'http', 'en', '2023-03-24 00:41:01', '2023-03-24 00:41:01'),
(10, 5, 'ماركة', 'ar', '2023-03-24 00:41:01', '2023-03-24 00:41:01'),
(11, 6, 'vvv', 'en', '2023-03-24 00:58:22', '2023-03-24 00:58:22'),
(12, 6, 'جديد', 'ar', '2023-03-24 00:58:22', '2023-03-24 00:58:22'),
(13, 7, 'bb', 'en', '2023-03-24 00:58:34', '2023-03-24 00:58:34'),
(14, 7, 'ماركة', 'ar', '2023-03-24 00:58:34', '2023-03-24 00:58:34');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `size_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `fcm_token` char(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `product_id`, `user_id`, `quantity`, `price`, `created_at`, `updated_at`, `deleted_at`, `size_id`, `color_id`, `fcm_token`) VALUES
(14, 2, 0, 1, 240.00, '2023-03-15 17:15:00', '2023-03-15 17:15:00', NULL, 0, 0, 'K3WxVA0AArIpSo976452651678907512_3360698'),
(15, 2, 0, 1, 240.00, '2023-03-16 06:21:44', '2023-03-16 06:21:44', NULL, 0, 0, 'pBEu8h2U3R0fE3p63139001678954904_6531429'),
(16, 2, 0, 1, 240.00, '2023-03-17 18:55:16', '2023-03-17 18:55:16', NULL, 0, 0, '6JUu4aR1BZxoMFk54139821679086515_1869953'),
(17, 2, 0, 1, 240.00, '2023-03-18 02:04:09', '2023-03-18 02:04:09', NULL, 0, 0, 'dISfDaBMH9UZCeE23049451679112249_8893050'),
(18, 2, 0, 1, 240.00, '2023-03-18 10:46:31', '2023-03-18 10:46:31', NULL, 0, 0, 'M23Dph5GU0Aos0j81627601679143591_3128909'),
(19, 2, 0, 1, 240.00, '2023-03-18 16:22:32', '2023-03-18 16:22:32', NULL, 0, 0, 'sgcuIgU0MyVAhEH35040011679163752_2756654'),
(20, 1, 0, 5, -100.00, '2023-03-19 09:54:11', '2023-03-19 10:45:46', NULL, 0, 0, 'PPldVnwsjJEGamy51269811679226850_3016841'),
(21, 2, 0, 3, 100.00, '2023-03-19 10:17:47', '2023-03-19 10:45:15', NULL, 0, 0, 'PPldVnwsjJEGamy51269811679226850_3016841'),
(22, 2, 0, 2, 100.00, '2023-03-20 20:59:18', '2023-03-20 21:00:01', NULL, 0, 0, '0W46F3ATE4i1DIS31131821679353157_4636652'),
(23, 1, 0, 2, -100.00, '2023-03-21 06:12:39', '2023-03-21 07:32:51', NULL, 0, 0, 'C7Ujz8DgJHRG2NW87798931679386359_2898319'),
(24, 2, 0, 6, 100.00, '2023-03-21 06:12:53', '2023-03-21 07:33:03', NULL, 0, 0, 'C7Ujz8DgJHRG2NW87798931679386359_2898319'),
(25, 1, 0, 8, -100.00, '2023-03-22 19:09:00', '2023-03-23 02:39:28', NULL, 0, 0, 'Zj4kP57KqXbSYBW70737041679519340_9156525'),
(29, 2, 0, 7, 100.00, '2023-03-23 02:08:57', '2023-03-23 02:39:32', NULL, 2, 1, 'Zj4kP57KqXbSYBW70737041679519340_9156525'),
(30, 1, 0, 8, -100.00, '2023-03-23 06:21:22', '2023-03-23 09:13:38', NULL, 2, 1, 'lRtChx30bO48KNH78057791679559681_2349116'),
(31, 2, 0, 6, 100.00, '2023-03-23 06:21:38', '2023-03-23 09:00:52', NULL, 2, 1, 'lRtChx30bO48KNH78057791679559681_2349116'),
(34, 1, 0, 2, -100.00, '2023-03-26 05:20:35', '2023-03-26 05:20:35', NULL, 2, 1, 'm6SheqC30bROqHP81626871679818834_4493600'),
(35, 2, 0, 1, 100.00, '2023-03-26 05:21:43', '2023-03-26 05:21:43', NULL, 2, 1, 'm6SheqC30bROqHP81626871679818834_4493600'),
(39, 1, 1, 2, 100.00, '2023-04-25 10:23:53', '2023-04-25 10:23:53', NULL, 2, 1, 'EbCWYNdEw3kDjyu78831691682428957_2279402'),
(40, 1, 0, 2, 100.00, '2023-04-28 20:53:24', '2023-04-28 20:53:24', NULL, 1, 3, 'QgijMcihiuCStrb17239591682726004_1687475');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'aLneAIyih5sMGDO76145931678612885_6574798.png', '2023-03-12 07:21:26', '2023-03-12 07:21:26', NULL),
(2, 'inQWIalLk7QB6wr76756911678612927_7036503.png', '2023-03-12 07:22:07', '2023-03-12 07:22:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `category_translations`
--

CREATE TABLE `category_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_translations`
--

INSERT INTO `category_translations` (`id`, `category_id`, `locale`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'en', 'autors', '2023-03-12 07:21:26', '2023-03-12 07:21:26', NULL),
(2, 1, 'ar', 'منتجات', '2023-03-12 07:21:26', '2023-03-12 07:21:26', NULL),
(3, 2, 'en', 'devices', '2023-03-12 07:22:07', '2023-03-12 07:22:07', NULL),
(4, 2, 'ar', 'أجهزة', '2023-03-12 07:22:07', '2023-03-12 07:22:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `country_id` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `created_at`, `updated_at`, `country_id`, `price`) VALUES
(1, '2023-03-12 07:27:16', '2023-03-18 05:31:59', 1, 2),
(2, '2023-03-12 07:27:40', '2023-03-12 07:27:40', 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `city_translations`
--

CREATE TABLE `city_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `city_id` int(11) NOT NULL,
  `city_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `city_translations`
--

INSERT INTO `city_translations` (`id`, `city_id`, `city_name`, `locale`, `created_at`, `updated_at`) VALUES
(1, 1, 'Gaza', 'en', '2023-03-12 07:27:16', '2023-03-12 07:27:16'),
(2, 1, 'غزة', 'ar', '2023-03-12 07:27:16', '2023-03-12 07:27:16'),
(3, 2, 'Salamia', 'en', '2023-03-12 07:27:40', '2023-03-12 07:27:40'),
(4, 2, 'سلاميا', 'ar', '2023-03-12 07:27:40', '2023-03-12 07:27:40');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`id`, `created_at`, `updated_at`) VALUES
(1, '2023-03-12 07:28:44', '2023-03-12 07:28:44'),
(2, '2023-03-12 07:28:56', '2023-03-12 07:28:56'),
(3, '2023-03-12 07:29:13', '2023-03-12 07:29:13');

-- --------------------------------------------------------

--
-- Table structure for table `color_translations`
--

CREATE TABLE `color_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `color_id` int(11) NOT NULL,
  `name_color` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `color_translations`
--

INSERT INTO `color_translations` (`id`, `color_id`, `name_color`, `locale`, `created_at`, `updated_at`) VALUES
(1, 1, 'blue', 'en', '2023-03-12 07:28:44', '2023-03-12 07:28:44'),
(2, 1, 'أزرق', 'ar', '2023-03-12 07:28:44', '2023-03-12 07:28:44'),
(3, 2, 'أحمر', 'en', '2023-03-12 07:28:56', '2023-03-12 07:28:56'),
(4, 2, 'red', 'ar', '2023-03-12 07:28:56', '2023-03-12 07:28:56'),
(5, 3, 'green', 'en', '2023-03-12 07:29:13', '2023-03-12 07:29:13'),
(6, 3, 'أخضر', 'ar', '2023-03-12 07:29:13', '2023-03-12 07:29:13');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `city_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `created_at`, `updated_at`, `city_id`) VALUES
(1, '2023-03-12 07:23:13', '2023-03-12 07:23:13', 0),
(2, '2023-03-12 07:25:07', '2023-03-12 07:25:07', 0),
(3, '2023-03-12 07:26:13', '2023-03-12 07:26:13', 0);

-- --------------------------------------------------------

--
-- Table structure for table `country_translations`
--

CREATE TABLE `country_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` int(11) NOT NULL,
  `country_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `country_translations`
--

INSERT INTO `country_translations` (`id`, `country_id`, `country_name`, `locale`, `created_at`, `updated_at`) VALUES
(1, 1, 'palestine', 'en', '2023-03-12 07:23:13', '2023-03-12 07:23:13'),
(2, 1, 'فلسطين', 'ar', '2023-03-12 07:23:13', '2023-03-12 07:23:13'),
(3, 2, 'alsudia', 'en', '2023-03-12 07:25:07', '2023-03-12 07:25:07'),
(4, 2, 'السعودية', 'ar', '2023-03-12 07:25:07', '2023-03-12 07:25:07'),
(5, 3, 'alkwait', 'en', '2023-03-12 07:26:13', '2023-03-12 07:26:13'),
(6, 3, 'الكويت', 'ar', '2023-03-12 07:26:13', '2023-03-12 07:26:13');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lang` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flag` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `lang`, `flag`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'en', '', NULL, NULL, NULL),
(2, 'ar', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `language_translation`
--

CREATE TABLE `language_translation` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `language_id` int(11) NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `language_translation`
--

INSERT INTO `language_translation` (`id`, `language_id`, `locale`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'en', 'English', NULL, NULL, NULL),
(2, 1, 'ar', 'إنجليزي', NULL, NULL, NULL),
(3, 2, 'en', 'Arabic', NULL, NULL, NULL),
(4, 2, 'ar', 'عربي', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2022_02_05_120430_create_setting_translations_table', 1),
(2, '2022_02_28_125336_create_category_translations_table', 1),
(3, '2022_03_06_072541_create_admin_roles_table', 1),
(4, '2022_03_06_072637_create_roles_table', 1),
(5, '2022_03_06_072708_create_permissions_table', 1),
(6, '2022_03_06_072813_create_permission_translations_table', 1),
(7, '2022_03_06_081530_create_role_translations_table', 1),
(8, '2022_03_06_081604_create_role_permissions_table', 1),
(9, '2022_03_20_132959_create_languages_table', 1),
(10, '2022_03_20_133027_create_language_translation_table', 1),
(11, '2022_05_24_063926_create_varification_codes_table', 1),
(12, '2022_07_24_073256_create_promo_codes_table', 1),
(13, '2022_08_07_080113_create_user_translations_table', 1),
(14, '2022_08_16_120915_create_promo_code_users_table', 1),
(15, '2022_08_19_000000_create_failed_jobs_table', 1),
(16, '2022_08_23_104309_create_activity_log_table', 1),
(17, '2022_10_12_000000_create_users_table', 1),
(18, '2022_10_12_100000_create_password_resets_table', 1),
(19, '2022_12_26_201822_create_pages_table', 1),
(20, '2022_12_26_201850_create_page_translations_table', 1),
(21, '2022_12_29_094216_create_admins_table', 1),
(22, '2023_01_04_234000_add_deleted_at_to_users_table', 1),
(23, '2023_01_10_182141_create_categories_table', 1),
(24, '2023_01_30_212002_create_contacts_table', 1),
(25, '2023_02_05_110716_create_settings_table', 1),
(26, '2023_02_06_153358_add_title_to_settings_table', 1),
(27, '2023_02_09_085731_create_products_table', 1),
(28, '2023_02_09_085800_create_product_translations_table', 1),
(29, '2023_02_09_085835_create_carts_table', 1),
(30, '2023_02_09_091628_create_addresses_table', 1),
(31, '2023_02_09_100341_create_address_translations_table', 1),
(32, '2023_02_09_123130_create_cities_table', 1),
(33, '2023_02_09_123257_create_city_translations_table', 1),
(34, '2023_02_09_123315_create_countries_table', 1),
(35, '2023_02_09_123333_create_country_translations_table', 1),
(36, '2023_02_12_092311_create_colors_table', 1),
(37, '2023_02_12_092711_create_sizes_table', 1),
(38, '2023_02_12_094918_create_brands_table', 1),
(39, '2023_02_12_095042_create_brand_translations_table', 1),
(40, '2023_02_12_105444_create_product_colors_table', 1),
(41, '2023_02_12_105704_create_product_sizes_table', 1),
(42, '2023_02_12_111255_create_color_translations_table', 1),
(43, '2023_02_12_111701_create_size_translations_table', 1),
(44, '2023_02_13_203925_create_product_color_sizes_table', 1),
(45, '2023_02_14_115757_add_city_id_to_countries_table', 1),
(46, '2023_02_14_121112_add_deleted_at_to_brands_table', 1),
(47, '2023_02_14_123835_create_product_images_table', 1),
(48, '2023_02_15_212332_add_country_id_to_cities_table', 1),
(49, '2023_02_19_052402_add_user_id_to_addresses_table', 1),
(50, '2023_02_20_212255_add_confirm_password_to_users_table', 1),
(51, '2023_02_22_210444_create_payments_table', 1),
(52, '2023_02_25_163939_add_notifications_to_users_table', 1),
(53, '2023_02_25_164352_create_notification_translations_table', 1),
(54, '2023_02_25_164822_create_notifications_table', 1),
(55, '2023_02_25_171906_create_order_products_table', 1),
(56, '2023_02_27_182502_add_size_id_to_carts_table', 1),
(57, '2023_02_27_182552_add_color_id_to_carts_table', 1),
(58, '2023_02_28_092315_add_price_to_cities_table', 1),
(59, '2023_03_12_084728_create_orders_table', 1),
(60, '2023_03_12_124029_add_cookie_id_to_orders_table', 2),
(61, '2023_03_13_142842_add_fcm_token_to_carts_table', 3),
(62, '2023_03_12_124029_add_fcm_token_to_orders_table', 4),
(63, '2023_03_18_062603_add_city_id_to_promo_codes_table', 4),
(64, '2023_03_19_092452_add_is_offer_to_products_table', 5),
(65, '2023_03_19_092955_create_product_offers_table', 5),
(66, '2023_04_06_101435_create_addresses_table', 6),
(67, '2023_04_06_102509_create_addresses_table', 7),
(68, '2023_04_25_130416_add_brand_id_to_products_table', 8),
(69, '2023_04_27_114531_add_num_order_to_orders_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `target_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fcm_token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_translations`
--

CREATE TABLE `notification_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notification_id` int(11) NOT NULL,
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_id` int(11) NOT NULL,
  `items` int(11) NOT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_phone` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `street` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `block` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `house_number` int(11) DEFAULT NULL,
  `accomendation_type` int(11) DEFAULT NULL COMMENT '1->House,2->house_srt,3->gfd house,4->level house',
  `delivery_mobile` int(11) DEFAULT NULL,
  `extra_directions` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promo_code_id` int(11) DEFAULT NULL,
  `promo_code_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promo_code_amount` double DEFAULT NULL,
  `promo_code_type` double DEFAULT NULL COMMENT '0->percentage , 1->amount',
  `payment_id` int(11) NOT NULL,
  `payment_status` int(11) NOT NULL DEFAULT 0 COMMENT '1 ->yes , 0->no',
  `total` double NOT NULL,
  `status` enum('1','2','3','4') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '1->in_process, 2-> on_the_way , 3->completed , 4->canceled',
  `order_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `fcm_token` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `num_order` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `items`, `user_name`, `user_email`, `user_phone`, `country_id`, `city_id`, `street`, `block`, `house_number`, `accomendation_type`, `delivery_mobile`, `extra_directions`, `promo_code_id`, `promo_code_name`, `promo_code_amount`, `promo_code_type`, `payment_id`, `payment_status`, `total`, `status`, `order_date`, `created_at`, `updated_at`, `deleted_at`, `fcm_token`, `num_order`) VALUES
(2, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '3', '2023-03-16', '2023-03-16 11:21:54', '2023-03-24 01:18:40', NULL, '', ''),
(3, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 16:53:29', '2023-03-18 16:53:29', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(4, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 16:59:59', '2023-03-18 16:59:59', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(5, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:01:51', '2023-03-18 17:01:51', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(6, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:03:25', '2023-03-18 17:03:25', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(7, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:18:25', '2023-03-18 17:18:25', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(8, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:19:52', '2023-03-18 17:19:52', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(9, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:21:31', '2023-03-18 17:21:31', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(10, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:22:37', '2023-03-18 17:22:37', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(11, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-03-18', '2023-03-18 17:51:13', '2023-03-18 17:51:13', NULL, 'sgcuIgU0MyVAhEH35040011679163752_275', ''),
(12, 1, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-04-11', '2023-04-10 21:15:08', '2023-04-10 21:15:08', NULL, 'ufcR2LrNpDvL80163673221681161546_784', ''),
(13, 1, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-04-11', '2023-04-10 21:15:11', '2023-04-10 21:15:11', NULL, 'ufcR2LrNpDvL80163673221681161546_784', ''),
(14, 1, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-04-11', '2023-04-10 21:16:47', '2023-04-10 21:16:47', NULL, 'ufcR2LrNpDvL80163673221681161546_784', ''),
(15, 1, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-04-11', '2023-04-10 21:16:47', '2023-04-10 21:16:47', NULL, 'ufcR2LrNpDvL80163673221681161546_784', ''),
(16, 1, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, '1', '2023-04-11', '2023-04-10 21:16:54', '2023-04-10 21:16:54', NULL, 'ufcR2LrNpDvL80163673221681161546_784', '');

-- --------------------------------------------------------

--
-- Table structure for table `order_products`
--

CREATE TABLE `order_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','not_active') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `image`, `views`, `slug`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'image.png', 1, 'about-us', 'active', '2023-03-12 08:48:54', NULL, NULL),
(2, 'image.png', 1, 'privacy-policy', 'active', '2023-03-12 08:48:54', NULL, NULL),
(3, 'image.png', 1, 'terms-of-use', 'active', '2023-03-12 08:48:54', NULL, NULL),
(4, 'image.png', 1, 'contact', 'active', '2023-03-12 08:48:54', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `page_translations`
--

CREATE TABLE `page_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_id` int(11) NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_translations`
--

INSERT INTO `page_translations` (`id`, `page_id`, `locale`, `title`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'en', 'about us', 'description', NULL, NULL, NULL),
(2, 1, 'ar', 'من نحن', 'description', NULL, NULL, NULL),
(3, 2, 'en', 'privacy policy', 'description', NULL, NULL, NULL),
(4, 2, 'ar', 'سياسة الخصوصية', 'description', NULL, NULL, NULL),
(5, 3, 'en', 'terms of use', 'description', NULL, NULL, NULL),
(6, 3, 'ar', 'شروط الاستخدام', 'description', NULL, NULL, NULL),
(7, 4, 'en', 'contact', 'description', NULL, NULL, NULL),
(8, 4, 'ar', 'التواصل', 'description', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_payment` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `name_payment`, `created_at`, `updated_at`) VALUES
(1, 'online', '2023-03-12 09:34:33', NULL),
(2, 'cashe on pickup', '2023-03-12 09:34:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admins-show', NULL, NULL, NULL),
(2, 'admins-create', NULL, NULL, NULL),
(3, 'admins-edit', NULL, NULL, NULL),
(4, 'admins-delete', NULL, NULL, NULL),
(5, 'videoes-show', NULL, NULL, NULL),
(6, 'videoes-create', NULL, NULL, NULL),
(7, 'videoes-edit', NULL, NULL, NULL),
(8, 'videoes-delete', NULL, NULL, NULL),
(9, 'categories-show', NULL, NULL, NULL),
(10, 'categories-create', NULL, NULL, NULL),
(11, 'categories-edit', NULL, NULL, NULL),
(12, 'categories-delete', NULL, NULL, NULL),
(13, 'news-show', NULL, NULL, NULL),
(14, 'news-create', NULL, NULL, NULL),
(15, 'news-edit', NULL, NULL, NULL),
(16, 'news-delete', NULL, NULL, NULL),
(17, 'albums-show', NULL, NULL, NULL),
(18, 'albums-create', NULL, NULL, NULL),
(19, 'albums-edit', NULL, NULL, NULL),
(20, 'albums-delete', NULL, NULL, NULL),
(21, 'roles-show', NULL, NULL, NULL),
(22, 'roles-create', NULL, NULL, NULL),
(23, 'roles-edit', NULL, NULL, NULL),
(24, 'roles-delete', NULL, NULL, NULL),
(25, 'contacts-show', NULL, NULL, NULL),
(26, 'contacts-edit', NULL, NULL, NULL),
(27, 'contacts-delete', NULL, NULL, NULL),
(28, 'pages-show', NULL, NULL, NULL),
(29, 'pages-edit', NULL, NULL, NULL),
(30, 'settings-show', NULL, NULL, NULL),
(31, 'settings-edit', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permission_translations`
--

CREATE TABLE `permission_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` int(11) NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_translations`
--

INSERT INTO `permission_translations` (`id`, `permission_id`, `locale`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'en', 'admins-show', NULL, NULL, NULL),
(2, 1, 'ar', 'عرض المدراء', NULL, NULL, NULL),
(3, 2, 'en', 'admins-create', NULL, NULL, NULL),
(4, 2, 'ar', 'إضافة المدراء', NULL, NULL, NULL),
(5, 3, 'en', 'admins-edit', NULL, NULL, NULL),
(6, 3, 'ar', 'تعديل المدراء', NULL, NULL, NULL),
(7, 4, 'en', 'admins-delete', NULL, NULL, NULL),
(8, 4, 'ar', 'حذف المدراء', NULL, NULL, NULL),
(9, 5, 'en', 'videoes-show', NULL, NULL, NULL),
(10, 5, 'ar', 'عرض الفيديوهات', NULL, NULL, NULL),
(11, 5, 'en', 'videoes-create', NULL, NULL, NULL),
(12, 5, 'ar', 'اضافة الفيديوهات', NULL, NULL, NULL),
(13, 6, 'en', 'vdeoes-edit', NULL, NULL, NULL),
(14, 6, 'ar', 'تعديل الفيديوهات', NULL, NULL, NULL),
(15, 10, 'en', 'videoes-delete', NULL, NULL, NULL),
(16, 10, 'ar', 'حذف الفيديوهات', NULL, NULL, NULL),
(17, 7, 'en', 'categories-show', NULL, NULL, NULL),
(18, 7, 'ar', 'عرض التصنيفات', NULL, NULL, NULL),
(19, 8, 'en', 'categories-create', NULL, NULL, NULL),
(20, 8, 'ar', 'إضافة التصنيفات', NULL, NULL, NULL),
(21, 9, 'en', 'categories-edit', NULL, NULL, NULL),
(22, 9, 'ar', 'تعديل التصنيفات', NULL, NULL, NULL),
(23, 10, 'en', 'categories-delete', NULL, NULL, NULL),
(24, 10, 'ar', 'حذف التصنيفات', NULL, NULL, NULL),
(25, 11, 'en', 'news-show', NULL, NULL, NULL),
(26, 7, 'ar', 'عرض الأخبار', NULL, NULL, NULL),
(27, 8, 'en', 'news-create', NULL, NULL, NULL),
(28, 8, 'ar', 'اضافة ألاخبار', NULL, NULL, NULL),
(29, 9, 'en', 'news-edit', NULL, NULL, NULL),
(30, 9, 'ar', 'تعديل  الأخبار', NULL, NULL, NULL),
(31, 10, 'en', 'news-delete', NULL, NULL, NULL),
(32, 10, 'ar', 'حذف الأخبار', NULL, NULL, NULL),
(33, 10, 'en', 'albums-show', NULL, NULL, NULL),
(34, 10, 'ar', 'عرض الألبومات ', NULL, NULL, NULL),
(35, 10, 'en', 'albums-create', NULL, NULL, NULL),
(36, 10, 'ar', 'اضافة الألبومات ', NULL, NULL, NULL),
(37, 10, 'en', 'albums-edit', NULL, NULL, NULL),
(38, 10, 'ar', 'تعديل الألبومات', NULL, NULL, NULL),
(39, 10, 'en', 'albums-delete', NULL, NULL, NULL),
(40, 10, 'ar', 'حذف الأبومات', NULL, NULL, NULL),
(41, 16, 'en', 'roles-show', NULL, NULL, NULL),
(42, 16, 'ar', 'عرض المسميات الوظيفية', NULL, NULL, NULL),
(43, 17, 'en', 'roles-create', NULL, NULL, NULL),
(44, 17, 'ar', 'إضافة المسميات الوظيفية', NULL, NULL, NULL),
(45, 18, 'en', 'roles-edit', NULL, NULL, NULL),
(46, 18, 'ar', 'تعديل المسميات الوظيفية', NULL, NULL, NULL),
(47, 19, 'en', 'roles-delete', NULL, NULL, NULL),
(48, 19, 'ar', 'حذف المسميات الوظيفية', NULL, NULL, NULL),
(49, 11, 'en', 'contacts-show', NULL, NULL, NULL),
(50, 11, 'ar', 'عرض الرسائل', NULL, NULL, NULL),
(51, 12, 'en', 'contacts-edit', NULL, NULL, NULL),
(52, 12, 'ar', 'تعديل الرسائل', NULL, NULL, NULL),
(53, 13, 'en', 'contacts-delete', NULL, NULL, NULL),
(54, 13, 'ar', 'حذف الرسائل', NULL, NULL, NULL),
(55, 14, 'en', 'pages-show', NULL, NULL, NULL),
(56, 14, 'ar', 'عرض الصفحات', NULL, NULL, NULL),
(57, 15, 'en', 'pages-edit', NULL, NULL, NULL),
(58, 15, 'ar', 'تعديل الصفحات', NULL, NULL, NULL),
(59, 20, 'en', 'settings-show', NULL, NULL, NULL),
(60, 20, 'ar', 'عرض الإعدادات', NULL, NULL, NULL),
(61, 21, 'en', 'settings-edit', NULL, NULL, NULL),
(62, 21, 'ar', 'تعديل الإعدادات', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `price` double(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `brand_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `image`, `category_id`, `price`, `created_at`, `updated_at`, `deleted_at`, `brand_id`) VALUES
(1, 'nk3jd92L7mesgNk74588761678613558_3168239.png', 1, 100.00, '2023-03-12 07:32:39', '2023-04-25 13:06:13', NULL, 1),
(2, 'XbrHx7OYr4N0qXz16492221678613625_6639715.png', 2, 400.00, '2023-03-12 07:33:45', '2023-04-25 13:06:17', NULL, 2),
(3, 'EoGK7667YH9BiY856279321682709825_6815582.png', 1, 836.00, '2023-04-28 16:23:47', '2023-04-28 16:23:47', NULL, 0),
(4, 'mIB1Plxt2OJ7gFd40503301682709881_9278842.png', 1, 836.00, '2023-04-28 16:24:41', '2023-04-28 16:24:41', NULL, 0),
(5, '3wv2NJHUTMoZpuQ71993321682709931_4628278.png', 1, 574.00, '2023-04-28 16:25:32', '2023-04-28 16:25:32', NULL, 0),
(6, 'oeBxoDYR06XfU1g36422071682710004_4669625.png', 1, 574.00, '2023-04-28 16:26:45', '2023-04-28 16:26:45', NULL, 0),
(7, 'LSBmdan7pRUtI2296163611682712176_1056063.png', 1, 373.00, '2023-04-28 17:02:57', '2023-04-28 19:56:55', NULL, 0),
(8, 'yeOKBq4UQOJxrM248329661682723085_1880793.png', 2, 248.00, '2023-04-28 20:04:45', '2023-04-28 20:04:45', NULL, 0),
(9, 'dp45Yjg7rOzhEl111782821682723129_4494429.png', 2, 99.00, '2023-04-28 20:05:29', '2023-04-28 20:05:29', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_color_sizes`
--

CREATE TABLE `product_color_sizes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_color_sizes`
--

INSERT INTO `product_color_sizes` (`id`, `product_id`, `color_id`, `size_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 2, '2023-03-09 19:21:22', NULL),
(15, 1, 3, 3, 3, '2023-03-09 19:21:18', NULL),
(16, 2, 3, 1, 4, '2023-03-09 22:00:00', NULL),
(17, 2, 1, 2, 5, '2023-03-11 19:21:05', NULL),
(19, 1, 2, 2, 3, '2023-03-12 09:49:38', NULL),
(23, 7, 3, 1, 11, NULL, NULL),
(24, 7, 3, 2, 10, NULL, NULL),
(25, 7, 3, 3, 13, NULL, NULL),
(26, 8, 2, 1, 15, NULL, NULL),
(27, 8, 2, 2, 4, NULL, NULL),
(28, 8, 2, 3, 55, NULL, NULL),
(29, 8, 3, 2, 3, NULL, NULL),
(30, 9, 2, 1, 4, NULL, NULL),
(31, 9, 3, 1, 69, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `object_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `object_id` bigint(20) UNSIGNED NOT NULL,
  `url` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `object_type`, `object_id`, `url`, `image`, `created_at`, `updated_at`) VALUES
(1, 9, 'App\\Models\\Product', 9, 'products/QVbSk2BR16827231296472105.jpg', 'QVbSk2BR16827231296472105.jpg', '2023-04-28 20:05:29', '2023-04-28 20:05:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_offers`
--

CREATE TABLE `product_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `product_id` int(11) NOT NULL,
  `discount` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_offers`
--

INSERT INTO `product_offers` (`id`, `start_date`, `end_date`, `product_id`, `discount`, `created_at`, `updated_at`) VALUES
(1, '2023-03-19', '2023-03-31', 1, 200.00, '2023-03-19 09:41:52', NULL),
(2, '2023-03-19', '2023-03-31', 2, 20.00, '2023-03-19 09:41:52', '2023-04-25 09:12:11'),
(3, '2023-04-29', '2023-06-28', 9, 20.00, '2023-04-28 20:08:14', '2023-04-28 20:08:14');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_translations`
--

CREATE TABLE `product_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_translations`
--

INSERT INTO `product_translations` (`id`, `product_id`, `name`, `description`, `locale`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'autors', '<p>sssssssssssss</p>', 'en', '2023-03-12 07:32:39', '2023-03-12 07:32:39', NULL),
(2, 1, 'عطور', '<p>سسسسسسسسسسسسسسسسسسسس</p>', 'ar', '2023-03-12 07:32:39', '2023-03-12 07:32:39', NULL),
(3, 2, 'ىثص', '<p>dddddddddddddddddddddddddddddddddd</p>', 'en', '2023-03-12 07:33:45', '2023-03-12 07:33:45', NULL),
(4, 2, 'جديد', '<p>واااااااااااااااااااااااالل</p>', 'ar', '2023-03-12 07:33:45', '2023-03-12 07:33:45', NULL),
(5, 3, 'Richard Romero', '<p>يييييي</p>', 'en', '2023-04-28 16:23:47', '2023-04-28 16:23:47', NULL),
(6, 3, 'Jenette Cooley', '<p>ررررر</p>', 'ar', '2023-04-28 16:23:47', '2023-04-28 16:23:47', NULL),
(7, 4, 'Richard Romero', '<p>يييييي</p>', 'en', '2023-04-28 16:24:41', '2023-04-28 16:24:41', NULL),
(8, 4, 'Jenette Cooley', '<p>ررررر</p>', 'ar', '2023-04-28 16:24:41', '2023-04-28 16:24:41', NULL),
(9, 5, 'Noel Kent', '<p>hhhh</p>', 'en', '2023-04-28 16:25:32', '2023-04-28 16:25:32', NULL),
(10, 5, 'Brady Obrien', '<p>bbbbb</p>', 'ar', '2023-04-28 16:25:32', '2023-04-28 16:25:32', NULL),
(11, 6, 'Noel Kent', '<p>hhhh</p>', 'en', '2023-04-28 16:26:45', '2023-04-28 16:26:45', NULL),
(12, 6, 'Brady Obrien', '<p>bbbbb</p>', 'ar', '2023-04-28 16:26:45', '2023-04-28 16:26:45', NULL),
(13, 7, 'Fay Estes', '<p>dddd</p>', 'en', '2023-04-28 17:02:57', '2023-04-28 19:56:55', NULL),
(14, 7, 'Randall Jones', '<p>vvvvv</p>', 'ar', '2023-04-28 17:02:57', '2023-04-28 19:56:55', NULL),
(15, 8, 'Reece Hudson', '<p>eeee</p>', 'en', '2023-04-28 20:04:45', '2023-04-28 20:04:45', NULL),
(16, 8, 'Mohammad Meadows', '<p>eeeee</p>', 'ar', '2023-04-28 20:04:45', '2023-04-28 20:04:45', NULL),
(17, 9, 'James Brennan', '<p>eeee</p>', 'en', '2023-04-28 20:05:29', '2023-04-28 20:05:29', NULL),
(18, 9, 'Serina Walter', '<p>dddd</p>', 'ar', '2023-04-28 20:05:29', '2023-04-28 20:05:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` double NOT NULL,
  `max_usage` int(11) DEFAULT NULL,
  `count_usage` int(11) NOT NULL DEFAULT 0,
  `end_date` date NOT NULL,
  `discount_type` int(11) NOT NULL COMMENT '0->percentage , 1->amount',
  `status` enum('active','not_active') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `name`, `amount`, `max_usage`, `count_usage`, `end_date`, `discount_type`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'hott', 120, 200, 0, '2024-07-31', 1, 'active', '2023-03-12 07:31:18', '2023-03-18 18:21:47', NULL),
(2, 'as', 100, 2, 2, '2023-04-08', 1, 'active', '2023-03-23 11:42:52', '2023-03-24 01:19:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_users`
--

CREATE TABLE `promo_code_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `promo_code_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_translations`
--

CREATE TABLE `role_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` int(11) NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paginateTotal` int(11) NOT NULL,
  `login_image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_play_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_store_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `app_logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `info_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `facebook` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `twitter` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tiktok` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `linked` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `youtube` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `play` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slider1` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slider2` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_maintenance_mode` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '0->off 1->on',
  `is_allow_register` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '0->off 1->on',
  `is_allow_login` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '0->off 1->on',
  `urls` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `title` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `paginateTotal`, `login_image`, `google_play_url`, `app_store_url`, `app_logo`, `info_email`, `mobile`, `facebook`, `twitter`, `instagram`, `tiktok`, `linked`, `youtube`, `play`, `country`, `address`, `whatsapp`, `slider1`, `slider2`, `is_maintenance_mode`, `is_allow_register`, `is_allow_login`, `urls`, `created_at`, `updated_at`, `deleted_at`, `title`) VALUES
(1, 12, '', NULL, NULL, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `setting_translations`
--

CREATE TABLE `setting_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sizes`
--

CREATE TABLE `sizes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sizes`
--

INSERT INTO `sizes` (`id`, `created_at`, `updated_at`) VALUES
(1, '2023-03-12 07:29:36', '2023-03-12 07:29:36'),
(2, '2023-03-12 07:29:55', '2023-03-12 07:29:55'),
(3, '2023-03-12 07:30:15', '2023-03-12 07:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `size_translations`
--

CREATE TABLE `size_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `size_id` int(11) NOT NULL,
  `name_size` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `size_translations`
--

INSERT INTO `size_translations` (`id`, `size_id`, `name_size`, `locale`, `created_at`, `updated_at`) VALUES
(1, 1, 'xl', 'en', '2023-03-12 07:29:36', '2023-03-12 07:29:36'),
(2, 1, 'وسط', 'ar', '2023-03-12 07:29:36', '2023-03-12 07:29:36'),
(3, 2, 'xxl', 'en', '2023-03-12 07:29:55', '2023-03-12 07:29:55'),
(4, 2, 'كبير', 'ar', '2023-03-12 07:29:55', '2023-03-12 07:29:55'),
(5, 3, 'xxxl', 'en', '2023-03-12 07:30:15', '2023-03-12 07:30:15'),
(6, 3, 'كبيرجدا', 'ar', '2023-03-12 07:30:15', '2023-03-12 07:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `confirm_password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifications` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '1->yes , 0->no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `email`, `mobile`, `email_verified_at`, `password`, `remember_token`, `image`, `created_at`, `updated_at`, `deleted_at`, `confirm_password`, `notifications`) VALUES
(1, 'mohamed', 'moh@gmail.com', '0595598547', NULL, '$2y$10$FKJoMlCtWN.JVLIOl/Jgke/ettY0ZPKM1Ry0rdJT15987BZYCPEWi', NULL, NULL, '2023-03-12 07:07:54', '2023-03-25 12:32:39', NULL, '$2y$10$7.SP.GK2SzBh10NdlBZpZ.D6h/bIxCgzy4pxWddYE4OT1HtQ7SJ.i', '1'),
(2, 'noor', 'noor@gmail.com', '0595598546', NULL, '$2y$10$jhnb8e18AVpoavwiNOdr2.7ppuxpoddu63ujuQGarIh1KIHToGtCO', NULL, NULL, '2023-03-25 14:40:36', '2023-03-25 14:40:36', NULL, '$2y$10$4Dj9iosfg5AA8xxxUh822O1.MQjnIU2HOfxqDiWdCGFpXy5JDLqzq', '1'),
(3, 'soso', 'soso@gmail.com', '0595598546', NULL, '$2y$10$8CzNqD3H1UDk2UssUneqBOdT03PSaSkS5m3wLKfos4ErLr4C/y2ZG', NULL, NULL, '2023-03-25 14:45:08', '2023-03-25 14:45:08', NULL, '$2y$10$TdfdQz2RIOW3YUSmNi1Vh.hEUI6yureFQ1I0TySRuv3GtB/34hE1e', '1');

-- --------------------------------------------------------

--
-- Table structure for table `user_translations`
--

CREATE TABLE `user_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `locale` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `varification_codes`
--

CREATE TABLE `varification_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_roles`
--
ALTER TABLE `admin_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brand_translations`
--
ALTER TABLE `brand_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_translations`
--
ALTER TABLE `category_translations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_translations_locale_index` (`locale`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city_translations`
--
ALTER TABLE `city_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `color_translations`
--
ALTER TABLE `color_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country_translations`
--
ALTER TABLE `country_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `language_translation`
--
ALTER TABLE `language_translation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_translations`
--
ALTER TABLE `notification_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_translations`
--
ALTER TABLE `page_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_translations`
--
ALTER TABLE `permission_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_color_sizes`
--
ALTER TABLE `product_color_sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_object_type_object_id_index` (`object_type`,`object_id`);

--
-- Indexes for table `product_offers`
--
ALTER TABLE `product_offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_translations`
--
ALTER TABLE `product_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_code_users`
--
ALTER TABLE `promo_code_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_translations`
--
ALTER TABLE `role_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting_translations`
--
ALTER TABLE `setting_translations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `setting_translations_locale_index` (`locale`);

--
-- Indexes for table `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `size_translations`
--
ALTER TABLE `size_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_translations`
--
ALTER TABLE `user_translations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `varification_codes`
--
ALTER TABLE `varification_codes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_roles`
--
ALTER TABLE `admin_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `brand_translations`
--
ALTER TABLE `brand_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `category_translations`
--
ALTER TABLE `category_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `city_translations`
--
ALTER TABLE `city_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `color_translations`
--
ALTER TABLE `color_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `country_translations`
--
ALTER TABLE `country_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `language_translation`
--
ALTER TABLE `language_translation`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_translations`
--
ALTER TABLE `notification_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `page_translations`
--
ALTER TABLE `page_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `permission_translations`
--
ALTER TABLE `permission_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_color_sizes`
--
ALTER TABLE `product_color_sizes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_offers`
--
ALTER TABLE `product_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_translations`
--
ALTER TABLE `product_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `promo_code_users`
--
ALTER TABLE `promo_code_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_translations`
--
ALTER TABLE `role_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `setting_translations`
--
ALTER TABLE `setting_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `size_translations`
--
ALTER TABLE `size_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_translations`
--
ALTER TABLE `user_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `varification_codes`
--
ALTER TABLE `varification_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
