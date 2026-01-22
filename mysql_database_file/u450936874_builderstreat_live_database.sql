-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 22, 2026 at 09:58 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u450936874_builderstreat`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `country` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `address`, `city`, `state`, `zip`, `country`, `created_at`, `updated_at`) VALUES
(1, 19, '2740 Saint-Denis Street', 'Montreal', 'Quebec', 'H9R 3J4', 'Canada', '2025-08-21 10:24:22', '2025-08-21 10:24:22'),
(2, 15, '2740 Saint-Denis Street', 'Montreal', 'Quebec', 'H9R 3J4', 'Canada', '2025-08-21 11:20:54', '2025-08-21 11:20:54'),
(3, 21, 'B282 4th Floor, Dwarka Sector 7', 'NEW DELHI', 'Delhi', '110075', 'Canada', '2025-09-24 18:35:04', '2025-09-24 18:35:04'),
(4, 50, 'Uttam Nagar', 'New Delhi', 'Delhi', '11059', 'Canada', '2025-09-24 21:06:08', '2025-09-24 21:06:08');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('super_admin','moderator') DEFAULT 'moderator',
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `phone`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'superadmin@gmail.com', '$2y$10$TI47R1iO5m.3mQj3ZntmeObRk6pXFfjrdQJBXf/ojjM.YC1hcfChy', 'super_admin', '9210223982', 1, NULL, '2025-07-10 17:42:08', '2025-07-10 18:22:54');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Cement', 'cement', '../assets/frontend/images/card_4.png', '2025-07-14 09:38:35', '2025-09-24 13:08:47'),
(2, 'Bricks', 'bricks', '../assets/frontend/images/card_2.png', '2025-07-14 09:38:53', '2025-09-24 13:09:05'),
(3, 'Metals', 'metals', '../assets/frontend/images/card_3.png', '2025-07-14 09:38:53', '2025-09-24 13:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `product_id`, `buyer_id`, `seller_id`, `sender_id`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(29, 1, 43, 43, 43, 'hii pankaj', 0, '2025-08-28 07:24:35', '2025-08-28 07:24:35'),
(30, 1, 43, 15, 15, 'hii sujeet', 1, '2025-08-28 07:24:44', '2025-08-28 07:24:44'),
(31, 1, 43, 43, 43, 'hii', 0, '2025-08-28 07:25:22', '2025-08-28 07:25:22'),
(32, 1, 43, 15, 15, 'hoo', 1, '2025-08-28 07:25:35', '2025-08-28 07:25:35'),
(33, 1, 43, 15, 15, 'sfasd', 1, '2025-08-28 07:25:57', '2025-08-28 07:25:57'),
(34, 1, 43, 43, 43, 'sfasd', 0, '2025-08-28 07:26:01', '2025-08-28 07:26:01'),
(35, 1, 43, 15, 15, 'dfas', 0, '2025-08-28 18:27:07', '2025-08-28 18:27:07'),
(36, 1, 43, 15, 15, 'ff', 0, '2025-08-28 18:27:16', '2025-08-28 18:27:16'),
(37, 1, 43, 43, 43, 'asdf', 0, '2025-08-28 18:27:18', '2025-08-28 18:27:18'),
(38, 1, 43, 43, 43, 'hii sujit', 0, '2025-08-28 18:38:13', '2025-08-28 18:38:13'),
(39, 1, 43, 15, 15, 'hii pankaj', 0, '2025-08-28 18:38:24', '2025-08-28 18:38:24'),
(40, 1, 43, 43, 43, 'hii sujit', 0, '2025-08-28 18:39:31', '2025-08-28 18:39:31'),
(41, 1, 43, 15, 15, 'hii pankaj', 0, '2025-08-28 18:39:38', '2025-08-28 18:39:38'),
(42, 3, 46, 47, 47, 'Hi Dear', 0, '2025-08-28 21:43:09', '2025-08-28 21:43:09'),
(43, 3, 46, 46, 46, 'Hello', 0, '2025-08-28 21:43:27', '2025-08-28 21:43:27'),
(44, 3, 46, 47, 47, 'ji bataiye', 0, '2025-08-28 21:43:33', '2025-08-28 21:43:33'),
(45, 3, 46, 46, 46, 'ok', 0, '2025-08-28 21:43:36', '2025-08-28 21:43:36'),
(46, 3, 46, 47, 47, 'ji', 0, '2025-08-28 22:53:40', '2025-08-28 22:53:40'),
(47, 3, 46, 46, 46, 'lol', 0, '2025-08-28 22:53:45', '2025-08-28 22:53:45'),
(48, 1, 47, 20, 20, 'lu', 0, '2025-09-20 07:46:55', '2025-09-20 07:46:55'),
(49, 6, 46, 46, 46, 'hello', 0, '2025-09-24 21:00:16', '2025-09-24 21:00:16'),
(50, 6, 46, 46, 46, 'what is my order status', 0, '2025-09-24 21:00:27', '2025-09-24 21:00:27'),
(51, 5, 46, 50, 50, 'kab tak chahiye', 0, '2025-09-24 21:10:13', '2025-09-24 21:10:13'),
(52, 5, 46, 46, 46, 'kab tak milegi', 0, '2025-09-24 21:10:49', '2025-09-24 21:10:49'),
(53, 5, 46, 50, 50, 'next week', 0, '2025-09-24 21:11:00', '2025-09-24 21:11:00'),
(54, 5, 46, 46, 46, 'Ok', 0, '2025-09-24 21:11:05', '2025-09-24 21:11:05'),
(55, 5, 46, 46, 46, 'i am approving plz pay and let me know', 0, '2025-09-24 21:11:17', '2025-09-24 21:11:17'),
(56, 3, 46, 47, 47, 'hu', 0, '2025-10-11 06:15:19', '2025-10-11 06:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `buyer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0,
  `order_status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = Raised & 1 = Pending & 2 = Received',
  `approval` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `inquiry_id`, `product_id`, `seller_id`, `buyer_id`, `contact_person`, `address`, `state`, `postal_code`, `qty`, `message`, `status`, `order_status`, `approval`, `created_at`, `updated_at`) VALUES
(29, 'INQ029', 1, 20, 43, NULL, NULL, NULL, NULL, 200, 'I need 200 Caterpillar Dozers', 1, 0, 1, '2025-08-28 06:08:02', '2025-09-20 10:10:18'),
(30, 'INQ030', 1, 15, 47, NULL, NULL, NULL, NULL, 1000, 'testing', 1, 0, 1, '2025-08-28 21:27:03', '2025-09-20 10:10:23'),
(31, 'INQ031', 3, 47, 46, NULL, NULL, NULL, NULL, 100, 'need this can u please confirm', 1, 2, 1, '2025-08-28 21:41:55', '2025-10-11 06:08:40'),
(32, 'INQ032', 1, 20, 20, NULL, NULL, NULL, NULL, 2, 'ehfefe3ifefbebfebeeedcljcdcdc', 1, 0, 1, '2025-09-11 11:46:16', '2025-09-20 10:10:33'),
(33, 'INQ033', 1, 20, 43, NULL, NULL, NULL, NULL, 3, 'alksdjflas', 0, 0, 0, '2025-09-20 05:48:44', '2025-09-20 10:10:36'),
(34, 'INQ034', 3, 47, 43, 'sujit', 'canadasdfas', 'canadasssssssssss', '11005', 2, 'demo', 0, 2, 1, '2025-09-20 08:30:54', '2025-10-11 06:08:35'),
(35, 'INQ035', 1, 47, 43, 'sujit', 'dwarka sec 7, New Delhi', 'Bihar', '841287', 3, 'demo', 0, 0, 0, '2025-09-20 11:10:58', '2025-09-20 11:26:21'),
(37, 'INQ037', 3, 47, 46, 'Sujit Kumar', 'Vill-Trikalpur , Po-kashila, Ps-asaon, Dis-siwan', 'Bihar', '841287', 4, 'demo', 1, 1, 1, '2025-09-22 13:13:09', '2025-10-11 05:32:42'),
(38, 'INQ038', 3, 47, 46, 'Tariq', 'Bangalore', 'Karnataka', '560102', 10, 'Need this 10 Pcs', 1, 2, 1, '2025-09-24 20:28:09', '2025-10-11 16:25:09'),
(39, 'INQ039', 6, 50, 46, 'Tariq', 'Bangalore', 'Karnataka', '560102', 500, '500 bori cement chgahiye', 1, 0, 1, '2025-09-24 20:54:23', '2025-09-24 20:59:33'),
(40, 'INQ040', 5, 50, 46, 'Tariq', 'Bangalore', 'Karnataka', '560102', 5000, '5000 Bricks chahiye, Mil jayegi kya.', 1, 0, 1, '2025-09-24 21:09:26', '2025-09-24 21:11:25'),
(41, 'INQ041', 7, 50, 46, 'Tariq', 'Bangalore', 'Karnataka', '560102', 100, 'Need 100 KG iron rod', 1, 0, 0, '2025-09-24 21:27:22', '2025-09-24 21:27:38'),
(42, 'INQ042', 3, 47, 43, 'Sujit Kumar', 'B282 4th Floor, Dwarka Sector 7', 'Delhi', '110075', 4, 'asd', 0, 0, 1, '2025-10-11 06:21:39', '2025-10-11 06:22:00'),
(43, 'INQ043', 3, 47, 43, 'Sujit Kumar', 'B282 4th Floor, Dwarka Sector 7', 'Delhi', '110075', 4, 'asdfg', 0, 0, 0, '2025-10-11 06:22:26', '2025-10-11 06:22:26');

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
(1, '2025_07_14_065230_create_products_table', 1),
(2, '2025_08_16_162435_create_subscription_plans_table', 2),
(3, '2025_08_18_000001_create_contact_messages_table', 3),
(4, '2025_08_18_114231_add_plan_details_to_subscriptions_table', 3),
(5, '2025_08_20_120000_create_wishlists_table', 4),
(6, '2025_08_21_153724_create_addresses_table', 5),
(7, '2025_08_21_173258_create_products_table', 6),
(8, '2025_09_19_175035_create_order_payments_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `connection_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_admin_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `connection_id`, `message`, `is_read`, `is_admin_read`, `created_at`, `updated_at`) VALUES
(1, 43, 47, 'You have a new enquiry from Sujit', 0, 0, '2025-09-20 16:40:58', '2025-09-20 16:40:58'),
(2, 43, 47, 'You have a new enquiry from Sujit', 0, 0, '2025-09-20 17:38:38', '2025-09-20 17:38:38'),
(3, 46, 47, 'New enquiry from Mohd Tariq', 0, 0, '2025-09-22 13:13:09', '2025-09-22 13:13:09'),
(4, 47, 46, 'Order has been approved by Seller bhai. Order ID: BDST007', 0, 0, '2025-09-22 13:15:28', '2025-09-22 13:15:28'),
(5, 21, 1, 'Free Plan Subscriber from Lokesh subscribed to free plan. Stripe ID:  Payment Status: paid', 1, 0, '2025-09-24 18:34:47', '2025-09-24 18:34:47'),
(6, 46, 47, 'New enquiry from Mohd Tariq', 1, 0, '2025-09-24 20:28:09', '2025-10-11 11:11:54'),
(7, 1, 0, 'New Seller Registered: Sadiqa. Please verify the ID.', 1, 0, '2025-09-24 20:41:24', '2025-09-24 20:41:24'),
(8, 1, 50, 'Your ID has been Approved by admin', 0, 0, '2025-09-24 20:42:40', '2025-09-24 20:42:40'),
(9, 50, 1, 'New Plan Subscriber from Sadiqa subscribed to pro plan. Stripe ID: ch_3SAuNuDVsLXdM5P40cjZTQlT Payment Status: paid', 1, 0, '2025-09-24 20:43:35', '2025-09-24 20:43:35'),
(10, 46, 50, 'New enquiry from Mohd Tariq', 0, 0, '2025-09-24 20:54:23', '2025-09-24 20:54:23'),
(11, 50, 46, 'Order has been approved by Sadiqa. Order ID: BDST008', 0, 0, '2025-09-24 20:59:33', '2025-09-24 20:59:33'),
(12, 46, 1, 'Order Payment from Mohd Tariq for 8 plan. Stripe ID: ch_3SAufjDVsLXdM5P40ay9WymV Payment Status: paid', 1, 0, '2025-09-24 21:02:00', '2025-09-24 21:02:00'),
(13, 46, 1, 'Order Payment from Mohd Tariq for 7 plan. Stripe ID: ch_3SAug9DVsLXdM5P413E8jxyJ Payment Status: paid', 1, 0, '2025-09-24 21:02:26', '2025-09-24 21:02:26'),
(14, 46, 50, 'New enquiry from Mohd Tariq', 0, 0, '2025-09-24 21:09:26', '2025-09-24 21:09:26'),
(15, 50, 46, 'Order has been approved by Sadiqa. Order ID: BDST009', 0, 0, '2025-09-24 21:11:25', '2025-09-24 21:11:25'),
(16, 46, 50, 'New enquiry from Mohd Tariq', 0, 0, '2025-09-24 21:27:22', '2025-09-24 21:27:22'),
(17, 46, 1, 'Order Payment from Mohd Tariq for 9 plan. Stripe ID:  Payment Status: failed', 1, 0, '2025-09-24 21:30:58', '2025-09-24 21:30:58'),
(18, 47, 1, 'New Plan Subscriber from Seller bhai subscribed to basic plan. Stripe ID: ch_3SGeyFDVsLXdM5P43UO0m11q Payment Status: paid', 1, 0, '2025-10-10 17:28:52', '2025-10-10 17:28:52'),
(19, 47, 1, 'New Plan Subscriber from Seller bhai subscribed to basic plan. Stripe ID: ch_3SGurSDVsLXdM5P43Uibe0Y1 Payment Status: paid', 1, 0, '2025-10-11 10:26:55', '2025-10-11 10:26:55'),
(20, 47, 46, 'Order has been approved by Seller bhai. Order ID: BDST010', 0, 0, '2025-10-11 10:33:49', '2025-10-11 10:33:49'),
(21, 47, 46, 'Order has been approved by Seller bhai. Order ID: BDST011', 0, 0, '2025-10-11 11:00:40', '2025-10-11 11:00:40'),
(22, 47, 43, 'Order has been approved by Seller bhai. Order ID: BDST012', 0, 0, '2025-10-11 11:09:28', '2025-10-11 11:09:28'),
(23, 43, 1, 'Order Payment from Sujit for 12 plan. Stripe ID: ch_3SGvXvDVsLXdM5P437G8YnNl Payment Status: paid', 1, 0, '2025-10-11 11:10:49', '2025-10-11 11:10:49'),
(24, 43, 47, 'New enquiry from Sujit', 0, 0, '2025-10-11 11:51:39', '2025-10-11 11:51:39'),
(25, 47, 43, 'Order has been approved by Seller bhai. Order ID: BDST013', 0, 0, '2025-10-11 11:52:00', '2025-10-11 11:52:00'),
(26, 43, 47, 'New enquiry from Sujit', 0, 0, '2025-10-11 11:52:26', '2025-10-11 11:52:26');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `enquiry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` decimal(12,2) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `user_id`, `enquiry_id`, `seller_id`, `material_id`, `quantity`, `amount`, `status`, `payment_status`, `created_at`, `updated_at`) VALUES
(3, 'BDST003', 20, 32, 20, 1, 2.00, 400.00, 'approved', 'paid', '2025-09-19 12:02:34', '2025-09-20 05:20:05'),
(4, NULL, 43, 29, 20, 1, 200.00, 40000.00, 'approved', 'paid', '2025-09-19 12:15:23', '2025-09-19 12:51:39'),
(6, 'BDST006', 47, 30, 15, 1, 1000.00, 200000.00, 'pending', 'unpaid', '2025-09-20 10:06:17', '2025-09-20 10:06:17'),
(7, 'BDST007', 46, 37, 47, 3, 4.00, 4800.00, 'approved', 'paid', '2025-09-22 13:15:28', '2025-09-24 21:02:26'),
(8, 'BDST008', 46, 39, 50, 6, 500.00, 400000.00, 'approved', 'paid', '2025-09-24 20:59:33', '2025-09-24 21:02:00'),
(9, 'BDST009', 46, 40, 50, 5, 5000.00, 2500000.00, 'pending', 'unpaid', '2025-09-24 21:11:25', '2025-09-24 21:11:25'),
(10, 'BDST010', 46, 38, 47, 3, 10.00, 12000.00, 'pending', 'unpaid', '2025-10-11 10:33:49', '2025-10-11 10:33:49'),
(11, 'BDST011', 46, 31, 47, 3, 100.00, 120000.00, 'pending', 'unpaid', '2025-10-11 05:30:40', '2025-10-11 05:30:40'),
(12, 'BDST012', 43, 34, 47, 3, 2.00, 2400.00, 'approved', 'paid', '2025-10-11 05:39:28', '2025-10-11 05:40:49'),
(13, 'BDST013', 43, 42, 47, 3, 4.00, 4800.00, 'pending', 'unpaid', '2025-10-11 06:22:00', '2025-10-11 06:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `stripe_id` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'usd',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`id`, `order_id`, `user_id`, `stripe_id`, `amount`, `currency`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 43, 'ch_3S93moDVsLXdM5P41MliDv8y', 40000.00, 'usd', 'paid', '2025-09-19 12:51:39', '2025-09-19 12:51:39'),
(2, 3, 20, 'ch_3S9JDGDVsLXdM5P42vU9BnGp', 400.00, 'usd', 'paid', '2025-09-20 05:20:05', '2025-09-20 05:20:05'),
(3, 8, 46, 'ch_3SAufjDVsLXdM5P40ay9WymV', 400000.00, 'usd', 'paid', '2025-09-24 21:02:00', '2025-09-24 21:02:00'),
(4, 7, 46, 'ch_3SAug9DVsLXdM5P413E8jxyJ', 4800.00, 'usd', 'paid', '2025-09-24 21:02:26', '2025-09-24 21:02:26'),
(5, 9, 46, NULL, 2500000.00, 'usd', 'failed', '2025-09-24 21:30:58', '2025-09-24 21:30:58'),
(6, 12, 43, 'ch_3SGvXvDVsLXdM5P437G8YnNl', 2400.00, 'usd', 'paid', '2025-10-11 05:40:49', '2025-10-11 05:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `code` int(11) NOT NULL,
  `expire_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otps`
--

INSERT INTO `otps` (`id`, `user_id`, `code`, `expire_at`, `created_at`, `updated_at`) VALUES
(1, 5, 1234, NULL, '2025-07-11 09:19:07', '2025-07-11 09:19:07'),
(2, 6, 1234, NULL, '2025-07-11 10:35:06', '2025-07-11 10:42:56');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `brand_name` varchar(255) DEFAULT NULL,
  `model_number` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `condition` varchar(255) DEFAULT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `offer` varchar(255) DEFAULT NULL,
  `pickup_facility` varchar(255) DEFAULT NULL,
  `hours_of_operations` varchar(255) DEFAULT NULL,
  `availability` date DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `negotiable` tinyint(1) NOT NULL DEFAULT 0,
  `providing_transport` varchar(255) DEFAULT NULL,
  `transport_cost` decimal(12,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `status` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `product_name`, `brand_name`, `model_number`, `serial_number`, `source`, `condition`, `discount`, `offer`, `pickup_facility`, `hours_of_operations`, `availability`, `price`, `negotiable`, `providing_transport`, `transport_cost`, `image`, `description`, `seller_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Excavators', 'Caterpillar Dozers', 'Cat C15', '2EK', NULL, 'new', '2', '122', NULL, '1', '2025-08-30', 200.00, 1, 'yes', 25.00, 'assets/images/products/1755778444_1.jpg', NULL, 20, 1, '2025-08-21 12:14:04', '2025-09-24 20:53:02'),
(3, 2, 'Product for sell', 'builder streat', '111000', 'AAx12123', 'factory', 'new', '25', '10', 'yes', '10', '2025-08-28', 1200.00, 1, 'yes', 200.00, 'assets/images/products/1756396813_image9x.jpg', NULL, 47, 1, '2025-08-28 21:30:13', '2025-08-28 21:33:16'),
(4, 3, 'Morang', 'JK Morangs', 'NA', 'NA', 'factory', 'used', '30', '10', 'yes', '1', '2025-09-24', 1000.00, 1, 'no', NULL, 'assets/images/products/1758727061_Morang.webp', NULL, 50, 1, '2025-09-24 20:47:41', '2025-09-24 20:53:01'),
(5, 2, 'Bricks', 'JK Bricks', 'NA', 'NA', 'factory', 'used', '35', '15', 'yes', '1', '2025-09-24', 500.00, 1, 'yes', 1000.00, 'assets/images/products/1758727139_Bricks.jpg', NULL, 50, 1, '2025-09-24 20:48:59', '2025-09-24 20:53:03'),
(6, 1, 'Cement', 'JK Cement', 'NA', 'NA', 'factory', 'used', '30', '15', 'yes', '1', '2025-09-24', 800.00, 1, 'yes', 1000.00, 'assets/images/products/1758727234_cements.webp', NULL, 50, 1, '2025-09-24 20:50:34', '2025-09-24 20:53:04'),
(7, 1, 'Iron Rod', 'JK IronS', 'NA', 'NA', 'dealer', 'used', '30', '10', 'yes', '1', '2025-09-24', 1500.00, 0, 'yes', 1000.00, 'assets/images/products/1758727339_Iron Rod.webp', NULL, 50, 1, '2025-09-24 20:52:19', '2025-09-24 20:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `products_backup`
--

CREATE TABLE `products_backup` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_backup`
--

INSERT INTO `products_backup` (`id`, `name`, `description`, `price`, `category_id`, `seller_id`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Thin rod', 'Thin rod', 33.00, 1, 6, 23, 'assets/images/products/1752555420_thin rods.jpg', 0, '2025-07-14 04:10:31', '2025-07-30 11:35:39'),
(2, 'Product Test 1', 'Product Descriptionn', 100.00, 1, 6, 100, 'assets/images/products/1752498550_133797094072462576.jpg', 1, '2025-07-14 13:09:10', '2025-08-16 17:36:49'),
(3, 'POP design', 'POP design', 1000.00, 1, 6, 100, 'assets/images/products/1752553635_POP.jpeg', 1, '2025-07-15 04:27:15', '2025-07-16 06:53:32'),
(4, 'iron rods', 'iron rods', 10000.00, 2, 6, 1000, 'assets/images/products/1752554313_iron rod.jpg', 1, '2025-07-15 04:38:33', '2025-07-16 06:53:36'),
(5, 'Cement', 'Cement', 500.00, 1, 6, 100, 'assets/images/products/1752554382_Cement.jpeg', 1, '2025-07-15 04:39:42', '2025-07-29 16:37:38');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stripe_id` varchar(255) DEFAULT NULL,
  `plan_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `commission` varchar(255) DEFAULT NULL,
  `total_amount` varchar(255) DEFAULT NULL,
  `commission_amount` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `stripe_id`, `plan_name`, `price`, `commission`, `total_amount`, `commission_amount`, `start_date`, `end_date`, `is_active`, `payment_status`, `created_at`, `updated_at`) VALUES
(13, 37, 'ch_3S0LfVDVsLXdM5P43eNrxqXF', 'pro', 25.99, '0.12995', '26.11995', '25.86005', '2025-08-26', '2025-09-26', 1, 'paid', '2025-08-26 17:38:07', '2025-08-26 17:38:07'),
(16, 47, 'ch_3S18BlDVsLXdM5P40DD2SIsD', 'basic', 15.99, '0.119925', '16.109925', '15.870075', '2025-08-28', '2025-09-28', 1, 'paid', '2025-08-28 21:26:38', '2025-08-28 21:26:38'),
(17, 46, 'ch_3S18CnDVsLXdM5P420Mk5dQE', 'basic', 15.99, '0.119925', '16.109925', '15.870075', '2025-08-28', '2025-09-28', 1, 'paid', '2025-08-28 21:27:42', '2025-08-28 21:27:42'),
(18, 43, 'ch_3S9NstDVsLXdM5P40BB5pM1t', 'basic', 15.99, '0.119925', '16.109925', '15.870075', '2025-09-20', '2025-10-20', 1, 'paid', '2025-09-20 15:49:28', '2025-09-20 15:49:28'),
(19, 20, 'ch_3S9Ov7DVsLXdM5P41ZhVERzR', 'pro', 25.99, '0.12995', '26.11995', '25.86005', '2025-09-20', '2025-10-20', 1, 'paid', '2025-09-20 16:55:38', '2025-09-20 16:55:38'),
(20, 21, NULL, 'free', 0.00, '0', '0', '0', '2025-09-24', '2025-10-24', 1, 'paid', '2025-09-24 18:34:47', '2025-09-24 18:34:47'),
(21, 50, 'ch_3SAuNuDVsLXdM5P40cjZTQlT', 'pro', 25.99, '0.12995', '26.11995', '25.86005', '2025-09-24', '2025-10-24', 1, 'paid', '2025-09-24 20:43:35', '2025-09-24 20:43:35'),
(23, 47, 'ch_3SGurSDVsLXdM5P43Uibe0Y1', 'basic', 15.99, '0.119925', '16.109925', '15.870075', '2025-10-11', '2025-11-11', 1, 'paid', '2025-10-11 10:26:55', '2025-10-11 10:26:55');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `billing_period` varchar(255) NOT NULL DEFAULT 'monthly',
  `icon` varchar(255) DEFAULT NULL,
  `icon_color` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `name`, `description`, `price`, `billing_period`, `icon`, `icon_color`, `is_active`, `is_featured`, `sort_order`, `features`, `created_at`, `updated_at`) VALUES
(1, 'FREE', 'Individual and quick project plan', 0.00, 'monthly', 'fa fa-eye', 'success', 0, 0, 1, '[\"Trial Demo\",\"Freebies\",\"Team Management\",\"Customer Support\"]', '2025-08-16 11:29:35', '2025-09-24 21:08:05'),
(2, 'BASIC', 'For small team with advanced control', 15.99, 'monthly', 'fas fa-cog fa-3x', 'success', 1, 0, 2, '[\"Exclusive Freebies\",\"Customer Support\",\"Analytics\"]', '2025-08-16 11:40:38', '2025-08-16 17:48:41'),
(3, 'PRO', 'Perfect plan for company with extra features', 25.99, 'monthly', 'fas fa-crown fa-3x', 'success', 1, 0, 3, '[\"Premium Content\",\"Exclusive Freebies\",\"Team Management\",\"Advanced Analytics\",\"Customer Support\"]', '2025-08-16 11:42:03', '2025-08-19 22:56:49');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('pending','paid','released','refunded') DEFAULT 'pending',
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `role` tinyint(1) DEFAULT NULL COMMENT '1 = Buyer & 2 = Seller',
  `company_name` varchar(255) DEFAULT NULL,
  `document` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `account_holder_name` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `institution_number` varchar(255) DEFAULT NULL,
  `transit_number` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `routing_number` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `country_code`, `role`, `company_name`, `document`, `profile_image`, `email_verified_at`, `account_holder_name`, `bank_name`, `institution_number`, `transit_number`, `account_number`, `routing_number`, `swift_code`, `is_active`, `created_at`, `updated_at`) VALUES
(14, 'sujit', 'sujit12@gmail.com', '$2y$12$6Zbx6w4LC7h4cnq9NKfcROClvV0frt8uU0npbCDrfhO3CfcS1zxPu', '+919142921845', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-01 08:42:53', '2025-08-26 05:28:12'),
(15, 'pankaj', 'pankaj@gmail.com', '$2y$12$ZYKCBVtqkmwuKTX8GN8DeOA/lp1c3GWV4yPpMAED6lt/hG6LcMj.6', '+917494866081', '+92', 2, 'techiedom', 'assets/images/1754037853_10.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-01 08:44:13', '2025-08-27 07:26:16'),
(16, 'sujit', 'sutqw08@gmail.com', '$2y$12$UBhEbawWmaabNil3KwZJaOlznLrqJI1lsecje3U5qUNBtH73GwcMC', '+919142921849', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-05 06:25:46', '2025-08-26 11:37:24'),
(18, 'Rohin bhai', 'ots5.tariq@gmail.com', '$2y$12$KVmN5aSj4zNKL7Nbd2B5wu4NozcbkfMoeW4s6UUimYUWIUlOsJqSO', '+16476973088', '+1', 2, 'techiedom', 'assets/images/1754406041_bricks.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-05 15:00:41', '2025-08-05 15:00:41'),
(19, 'Aaryan', 'aaryan@gmail.com', '$2y$12$WVVFqLb/lXk0ci.H3VeAzuZJOrtDPWqPzAXW.aNbizXA4L3mp2OZe', '+9191421841', '+91', 1, 'techiedom', 'assets/images/1755336107_3.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-16 03:51:47', '2025-08-26 11:43:08'),
(20, 'pankaj', 'kirodiwalpankj92@gmail.com', '$2y$12$utiZU7Wu5mSjM74Wq.PQMeRBPgaCunA0vdXOwa0t3K3zdMZ0Rz3DS', '+919142921568', '+91', 2, 'techiedom', 'assets/images/1755496187_3.jpg', 'assets/images/sellers/1758719509_user-image.jpeg', NULL, 'John Smith', 'Royal Bank of Canada (RBC)', '003', '12345', '00123456789', '12345003', 'ROYCCAT2', 1, '2025-08-18 05:49:48', '2025-09-24 18:41:49'),
(21, 'Lokesh', 'web.lokesh@gmail.com', '$2y$12$nF26dc6sDW41CXmNabbPauMEahq.zJ3a6xlNQYTMg2AhuELSKNz8C', '+919210223982', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-19 22:03:01', '2025-08-19 22:03:01'),
(23, 'Lokesh', 'web.lokesh1@gmail.com', '$2y$12$AXgNd7WvQPp5zLaFTCUCOeF.ojL/T8bVchguo0YuoK.N6VmK4SBiO', '+919210223982', '+91', 2, 'ABCD', 'assets/images/1755621306_133797094072462576.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-19 22:05:07', '2025-08-19 22:05:07'),
(24, 'Rohin', 'rs@canadavs.ca', '$2y$12$RQLxgiB9q5MJ7xVM3tdXpuMNtbRbM6IdiwLWM82CDMmEve0Zw9njG', '+919914707707', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-19 22:17:01', '2025-08-19 22:17:01'),
(25, 'pankaj', 'kirodiwalpankaj92hj@gmail.com', '$2y$12$gLdGK1Zpw2ICfSTXb3EzzecttDWkwyh7gxRsS1XU8iTF0MCBtQfI2', '+917494866082', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-20 16:27:52', '2025-08-26 08:29:05'),
(41, 'sadfa', 'sujitqwccc08@gmail.com', '$2y$12$kR0vSfZZe72/t6DdUZV05.eon1.XXqnH4C4T9sO/fSBM4tFu0fvZq', '+919142921846', '+91', 2, 'techiedom', 'assets/images/1756278915_10.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-27 07:15:16', '2025-08-27 07:15:16'),
(42, 'Sujit Kumar', 'sujitqw0csdf8@gmail.com', '$2y$12$JTy2xTwuRYuvM.OFh6qPwOgT2sMYhXttaqcDGIUzNOxcsefGQaoSu', '+919142921844', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-27 07:18:45', '2025-08-27 07:18:45'),
(43, 'Sujit', 'vendor3@gmail.com', '$2y$10$mOdsiNxPx8TJyDDeDKWAs.QhPLRrEwcJioITAilN7A0zSXa80soze', '+919142921800', '+91', 1, 'web key solution', NULL, NULL, NULL, 'John Smith', 'Royal Bank of Canada (RBC)', '003', '12345', '26456456456452343', '12345003', 'ROYCCAT2', 1, '2025-08-27 09:15:59', '2025-09-20 08:48:22'),
(44, 'sdfasdf', 'sujitqw08@gmail.com', '$2y$12$TyXmWwdiST2GfA506lHsG.NV9XlbXVGcehyiR8yE1S.RPsbdxHoeC', '+919142921891', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-28 08:02:20', '2025-08-28 08:02:20'),
(45, 'Sujit Kumar', 'sujitqw0sadfa8@gmail.com', '$2y$12$XjwDn8bU3a4Lz9MCBhqyXeech9fAzdN9JzDgyBhnsSGMo./C21tHO', '+919142921852', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-28 08:05:35', '2025-08-28 08:05:35'),
(46, 'Mohd Tariq', 'buyerx2@yopmail.com', '$2y$12$vDU0SQ79uJsiyN5Jg5sDSeJYqBJarVWLz.qLlh1AfPE2a0bDLkfnm', '+919599822779', '+91', 1, 'OneTouch', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-28 21:12:49', '2025-09-24 20:33:03'),
(47, 'Seller bhai', 'sellerx2@yopmail.com', '$2y$12$.m/dKgYmP1qY/2nJwLreK.w7u2AaBvHKvD6sWSmsZLlNO3YJbOEgK', '+919142921841', '+91', 2, 'One Touch Star', 'assets/images/1756395920_Black and White Simple Professional CV Resume (1).docx', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-08-28 21:15:20', '2025-09-20 11:28:13'),
(48, 'usse x', 'user_x11@yopmail.com', '$2y$12$deByfDAQZvSii7W7.uO9HOykiiFiYrXbYKXhcYLwchvCFq7YbhHRi', '+913466822779', '+91', 2, 'OneTouch X', 'assets/images/1757382126_Screenshot 2023-07-02 at 2.30.11 PM.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-09-09 07:12:06', '2025-09-09 07:12:06'),
(49, 'User Y', 'user_y11@yopmail.com', '$2y$12$L04eKq13nw9mWHICwbaaUOK1d0OiBWJXpQ.DlapbjynQZLYxLND02', '+919988006707', '+91', 2, 'OneTouch Y', 'assets/images/1757382258_Screenshot 2023-07-02 at 2.30.11 PM.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2025-09-09 07:14:18', '2025-09-09 07:15:08'),
(50, 'Sadiqa', 'sadiqa.fzb@gmail.com', '$2y$12$JzPcvsuDZXs/F1WkdS1u7.Vsv86rUA1IqqZV1q3Wcrs5mIeYifaHq', '+919999475860', '+91', 2, 'Ham Safar', 'assets/images/1758726684_sample.pdf', NULL, NULL, 'Sadiqa', 'BOB', '12345', '12343', '321232321', '13123', '3122', 1, '2025-09-24 20:41:24', '2025-09-24 21:06:48'),
(51, 'sujit', 'sujitkr123@gmail.com', '$2y$12$ePXxJAF01sJz7Ps42ZoXDesF7NbrKTsdIFb9gKXW8iygKevPplMkm', '+919142920000', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-10 11:07:30', '2025-10-10 11:07:30'),
(52, 'demo', 'demoxyz@gmail.com', '$2y$12$SFslUv7ZpO2QUCtTuK2n0.04quz3VrhygzCX5wnZHy7.eHLefaIRC', '+917894563698', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-10 11:17:32', '2025-10-10 11:17:32'),
(53, 'Test User', 'test_u1@yopmail.com', '$2y$12$J2FYlnoRd4WndvuHhDSMGulESibS3diWn/MlYXGVPPPEzn56WMblS', '+914699822779', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-15 19:50:39', '2025-10-15 19:50:39'),
(54, 'Test User', 'test_ux1@yopmail.com', '$2y$12$MQOPLVmSQwpTS.Wa6tNWL.CFmL/vVpdxXMjEesgJSkc3YHTjLSodK', '+914799822779', '+91', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-15 19:51:39', '2025-10-15 19:51:39');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `buyer_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 19, 1, '2025-08-22 09:33:25', '2025-08-22 09:33:25'),
(4, 21, 3, '2025-09-24 18:37:27', '2025-09-24 18:37:27'),
(5, 46, 6, '2025-09-24 20:53:16', '2025-09-24 20:53:16'),
(6, 46, 4, '2025-09-24 20:53:18', '2025-09-24 20:53:18'),
(7, 46, 7, '2025-09-24 20:53:21', '2025-09-24 20:53:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_user_id_foreign` (`seller_id`);

--
-- Indexes for table `products_backup`
--
ALTER TABLE `products_backup`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_seller_id_foreign` (`seller_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiry_id` (`inquiry_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_buyer_id_product_id_unique` (`buyer_id`,`product_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products_backup`
--
ALTER TABLE `products_backup`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `chats_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_ibfk_3` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_ibfk_4` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
