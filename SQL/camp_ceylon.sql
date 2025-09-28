-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 18, 2025 at 12:45 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `camp_ceylon`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `campsite_id` int NOT NULL,
  `id_number` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `local_adults` int NOT NULL DEFAULT '0',
  `foreign_adults` int NOT NULL DEFAULT '0',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `booking_date` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bookings_email` (`email`),
  KEY `idx_bookings_check_in` (`check_in`),
  KEY `idx_bookings_check_out` (`check_out`),
  KEY `fk_bookings_campsite` (`campsite_id`)
) ENGINE=MyISAM AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `campsite_id`, `id_number`, `full_name`, `address`, `telephone`, `mobile`, `email`, `check_in`, `check_out`, `local_adults`, `foreign_adults`, `total_amount`, `payment_method`, `booking_date`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 0, '123456789V', 'John Doe', '123 Main St, Colombo', '0112345678', '0712345678', 'john@example.com', '2024-03-01', '2024-03-03', 2, 1, 8500.00, 'credit', '0000-00-00 00:00:00', 'confirmed', '2025-07-21 11:38:04', '2025-07-21 11:38:04'),
(51, NULL, 0, '123456789V', 'Chenuka', '465/4\r\nkottawa', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-26', '2025-07-27', 2, 1, 8500.00, '', '2025-07-26 11:13:58', 'confirmed', '2025-07-26 05:43:58', '2025-07-26 05:43:58'),
(49, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 23:30:34', 'confirmed', '2025-07-25 18:00:34', '2025-07-25 18:00:34'),
(47, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 21:13:08', 'confirmed', '2025-07-25 15:43:08', '2025-07-25 15:43:08'),
(48, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 21:17:20', 'confirmed', '2025-07-25 15:47:20', '2025-07-25 15:47:20'),
(42, NULL, 1, '123456789V', 'Chenuka Rupasingha', 'asiri asiri surgical', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 20:18:31', 'confirmed', '2025-07-25 14:48:31', '2025-07-25 14:48:31'),
(52, 9, 1, '123456789v', 'chenuka', 'ranala', '0719950940', '0719950940', 'chenukaraneth@gmail.com', '2025-08-23', '2025-08-24', 5, 5, 14000.00, 'pending', '2025-08-23 21:06:26', 'confirmed', '2025-08-23 15:36:26', '2025-08-23 15:36:26'),
(53, NULL, 1, '123456789v', 'chenuka', 'ranala', '0719950940', '0719950940', 'chenukaraneth@gmail.com', '2025-08-26', '2025-08-26', 5, 5, 14000.00, 'pending', '2025-08-23 21:19:08', 'confirmed', '2025-08-23 15:49:08', '2025-08-23 15:49:08'),
(54, NULL, 2, '123456789v', 'chenuka', 'maharagama', '0719950940', '0719950940', 'chenukaraneth@gmail.com', '2025-08-22', '2025-08-23', 2, 2, 11100.00, 'pending', '2025-08-23 21:20:09', 'confirmed', '2025-08-23 15:50:09', '2025-08-23 15:50:09'),
(55, 9, 1, '123456789v', 'chenuka', 'maharagama', '0719950940', '0719950940', 'chenukaraneth@gmail.com', '2025-08-14', '2025-08-15', 2, 2, 9500.00, 'cash', '2025-08-23 21:31:19', 'confirmed', '2025-08-23 16:01:19', '2025-08-23 16:01:19'),
(56, 9, 1, '123456789v', 'chenuka', 'eeaea', '0719950940', '0719950940', 'ashen123@gmail.com', '2025-08-20', '2025-08-21', 2, 2, 9500.00, 'bank_transfer', '2025-08-24 07:22:06', 'confirmed', '2025-08-24 01:52:06', '2025-08-24 01:52:06'),
(57, 9, 7, '123456789v', 'chenuka', 'sbss', '0719950940', '0719950940', 'chenukaraneth@gmail.com', '2025-08-28', '2025-08-29', 2, 2, 2000.00, 'credit_card', '2025-08-24 07:40:50', 'confirmed', '2025-08-24 02:10:50', '2025-08-24 02:10:50'),
(58, NULL, 14, '200118800130v', 'Chneuka ', 'Ranala ', '0719950940', '0719950940', 'singharupe6@gmail.com', '2025-08-29', '2025-08-30', 5, 5, 5500.00, 'cash', '2025-08-29 14:50:25', 'confirmed', '2025-08-29 09:20:25', '2025-08-29 09:20:25'),
(59, NULL, 7, '200118800130V', 'Chenuka', 'Homagama 255/B ', '01125339925', '0719950940', 'chenukaraneth@gmail.com', '2025-08-31', '2025-09-01', 2, 2, 2000.00, 'cash', '2025-08-29 16:30:36', 'confirmed', '2025-08-29 11:00:36', '2025-08-29 11:00:36'),
(60, 9, 1, '123456799v', 'chenuka', 'ranaala', '01125339925', '0719950940', 'chenukaraneth@gmail.com', '2025-08-29', '2025-08-30', 2, 1, 8500.00, 'cash', '2025-08-29 19:58:57', 'confirmed', '2025-08-29 14:28:57', '2025-08-29 14:28:57'),
(61, NULL, 1, '123456789V', 'John Doe', '123 Test Street, Colombo', '0111234567', '0712345678', 'test@example.com', '2025-01-15', '2025-01-17', 2, 1, 8500.00, 'cash', '2025-09-08 20:12:33', 'confirmed', '2025-09-08 14:42:33', '2025-09-08 14:42:33'),
(62, 9, 14, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-01', '2025-09-02', 2, 2, 2500.00, 'cash', '2025-09-08 20:13:28', 'confirmed', '2025-09-08 14:43:28', '2025-09-08 14:43:28'),
(63, NULL, 14, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-01', '2025-09-02', 2, 2, 2500.00, 'cash', '2025-09-08 20:28:28', 'confirmed', '2025-09-08 14:58:28', '2025-09-08 14:58:28'),
(64, NULL, 14, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-04', '2025-09-05', 2, 2, 2500.00, 'credit_card', '2025-09-08 20:35:22', 'confirmed', '2025-09-08 15:05:22', '2025-09-08 15:05:22'),
(65, NULL, 1, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-01', '2025-09-02', 2, 2, 9500.00, 'cash', '2025-09-08 20:45:00', 'confirmed', '2025-09-08 15:15:00', '2025-09-08 15:15:00'),
(66, NULL, 14, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-12', '2025-09-13', 2, 2, 2500.00, 'cash', '2025-09-12 12:09:20', 'confirmed', '2025-09-12 06:39:20', '2025-09-12 06:39:20'),
(67, NULL, 14, '123456789v', 'Chenuka Raneth Rupasingha', '465/A\nRanala', '0719950090', '0719950090', 'chenukaraneth@gmail.com', '2025-09-12', '2025-09-13', 2, 2, 2500.00, 'credit_card', '2025-09-12 12:09:31', 'confirmed', '2025-09-12 06:39:31', '2025-09-12 06:39:31');

-- --------------------------------------------------------

--
-- Table structure for table `campsites`
--

DROP TABLE IF EXISTS `campsites`;
CREATE TABLE IF NOT EXISTS `campsites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `owner_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text,
  `base_price` decimal(10,2) NOT NULL,
  `local_price` decimal(10,2) NOT NULL,
  `foreign_price` decimal(10,2) NOT NULL,
  `max_capacity` int NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `permission_needed` tinyint(1) NOT NULL DEFAULT '0',
  `emergency_contact` varchar(100) DEFAULT NULL,
  `checklist` text,
  `rules` text,
  `status_after_approval` enum('active','inactive') DEFAULT NULL,
  `status` enum('pending','active','inactive') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `type` enum('Government','Private') NOT NULL DEFAULT 'Government',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_campsites_status` (`status`),
  KEY `idx_campsites_coordinates` (`latitude`,`longitude`),
  KEY `idx_campsites_type` (`type`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `campsites`
--

INSERT INTO `campsites` (`id`, `owner_id`, `name`, `location`, `description`, `base_price`, `local_price`, `foreign_price`, `max_capacity`, `image_url`, `permission_needed`, `emergency_contact`, `checklist`, `rules`, `status_after_approval`, `status`, `created_at`, `updated_at`, `type`, `latitude`, `longitude`) VALUES
(1, NULL, 'Horton Plains', 'Nuwara Eliya', 'Breathtaking views and lush trails in the highlands.', 6500.00, 500.00, 1000.00, 50, 'IMG/hp.jpg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-09-10 17:58:27', 'Government', 6.80040000, 80.80200000),
(2, NULL, 'Yala National Park', 'Hambantota', 'Explore wildlife and safari experiences like no other.', 7500.00, 600.00, 1200.00, 40, 'IMG/yala.jpg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-09-10 17:59:25', 'Government', 6.47460000, 81.51280000),
(3, NULL, 'Minneriya', 'Polonnaruwa', 'Home to the iconic elephant gathering and stunning lakes.', 7000.00, 550.00, 1100.00, 45, 'IMG/mnn.jpeg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-09-10 17:59:39', 'Government', 8.01670000, 80.83330000),
(14, 8, 'Hulangala', 'Hulangala', 'The Best  nature', 500.00, 500.00, 500.00, 50, 'IMG/campsites/campsite_8_68aab1404722f6.42155114.jpg', 1, '0719950940', 'No', 'No', 'active', 'active', '2025-08-24 06:29:20', '2025-09-10 17:59:48', 'Government', 7.53330000, 80.61670000),
(7, 8, 'Wangedigala', 'Belihuloya', 'The heart of Haputale and belihuloya', 500.00, 250.00, 500.00, 5, 'IMG/campsites/campsite_8_1756001233.jpg', 1, '01125555456', 'Bring water bottles', 'no campfire', 'active', 'active', '2025-08-24 02:07:13', '2025-09-10 17:59:58', 'Government', 6.76410000, 80.84630000),
(17, 8, 'Blue beach Island', 'Blue beach Island', 'Blue Beach Island is a beach camping spot in Nilwella, near Dikwella. It is a private island giving nice views of the sunset in southern Sri Lanka. ', 1000.00, 1000.00, 2000.00, 12, 'IMG/campsites/campsite_8_68c29919824968.92352029.jpg', 1, '0719950940', 'weather', 'No outside tent allowed', 'active', 'active', '2025-09-11 09:40:41', '2025-09-12 06:42:51', 'Private', 5.96062470, 80.72022530);

-- --------------------------------------------------------

--
-- Table structure for table `campsite_guides`
--

DROP TABLE IF EXISTS `campsite_guides`;
CREATE TABLE IF NOT EXISTS `campsite_guides` (
  `id` int NOT NULL AUTO_INCREMENT,
  `campsite_id` int NOT NULL,
  `guide_name` varchar(120) NOT NULL,
  `guide_phone` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `campsite_id` (`campsite_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `campsite_guides`
--

INSERT INTO `campsite_guides` (`id`, `campsite_id`, `guide_name`, `guide_phone`, `created_at`) VALUES
(1, 4, 'wbww', '0719950940', '2025-08-13 08:23:18'),
(2, 5, 'heello', '0719950940', '2025-08-13 08:56:27');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `admin_notes` text,
  `replied_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_email` (`email`(250))
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `first_name`, `last_name`, `email`, `subject`, `message`, `status`, `created_at`, `updated_at`, `admin_notes`, `replied_at`) VALUES
(1, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'i have an complain', 'saeaeaebae', 'new', '2025-09-11 10:20:31', '2025-09-11 10:20:31', NULL, NULL),
(2, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:20:53', '2025-09-11 10:20:53', NULL, NULL),
(3, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:23:19', '2025-09-11 10:23:19', NULL, NULL),
(4, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:23:25', '2025-09-11 10:23:25', NULL, NULL),
(5, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:23:34', '2025-09-11 10:23:34', NULL, NULL),
(6, 'Test', 'User', 'test@example.com', 'Test Contact Form', 'This is a test message to verify the contact form is working with email logging.', 'new', '2025-09-11 10:29:02', '2025-09-11 10:29:02', NULL, NULL),
(7, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:29:29', '2025-09-11 10:29:29', NULL, NULL),
(8, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 10:55:01', '2025-09-11 10:55:01', NULL, NULL),
(9, 'Debug', 'Test', 'debug@test.com', 'Debug Test', 'This is a debug test message to check what\'s happening with the contact form.', 'new', '2025-09-11 11:03:16', '2025-09-11 11:03:16', NULL, NULL),
(10, 'Debug', 'Test', 'debug@test.com', 'Debug Test', 'This is a debug test message to check what\'s happening with the contact form.', 'new', '2025-09-11 11:03:19', '2025-09-11 11:03:19', NULL, NULL),
(11, 'Debug', 'Test', 'debug@test.com', 'Debug Test', 'This is a debug test message to check what\'s happening with the contact form.', 'new', '2025-09-11 11:03:22', '2025-09-11 11:03:22', NULL, NULL),
(12, 'Debug', 'Test', 'debug@test.com', 'Debug Test', 'This is a debug test message to check what\'s happening with the contact form.', 'new', '2025-09-11 11:03:22', '2025-09-11 11:03:22', NULL, NULL),
(13, 'Test', 'User', 'test@example.com', 'Test Contact Form', 'This is a test message to verify the contact form is working with email logging.', 'new', '2025-09-11 11:04:36', '2025-09-11 11:04:36', NULL, NULL),
(14, 'Debug', 'Test', 'debug@test.com', 'Debug Test', 'This is a debug test message to check what\'s happening with the contact form.', 'new', '2025-09-11 11:09:59', '2025-09-11 11:09:59', NULL, NULL),
(15, 'Test', 'User', 'test@example.com', 'Test Subject', 'This is a test message', 'new', '2025-09-11 11:10:26', '2025-09-11 11:10:26', NULL, NULL),
(16, 'Test', 'User', 'test@example.com', 'Test Contact Form', 'This is a test message to verify the contact form is working with email logging.', 'new', '2025-09-11 11:10:32', '2025-09-11 11:10:32', NULL, NULL),
(17, 'Chenuka', 'Rupasingha', 'admin@dnksuper.com', 'Test Subject', 's', 'new', '2025-09-11 11:19:46', '2025-09-11 11:19:46', NULL, NULL),
(18, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'i have an complain', 'i have an complain', 'new', '2025-09-11 11:24:07', '2025-09-11 11:24:07', NULL, NULL),
(19, 'Test', 'User', 'test@example.com', 'Test Subject', 'Test message', 'new', '2025-09-11 11:48:57', '2025-09-11 11:48:57', NULL, NULL),
(20, 'Chenuka', 'Rupasingha', 'ashen@gmail.com', 'Test Subject', 'Error: Unexpected token \'<\', \"<br /> <fo\"... is not valid JSON', 'read', '2025-09-11 11:49:40', '2025-09-11 11:50:45', 'ok', NULL),
(21, 'Chenuka', 'Rupasingha', 'ashen@gmail.com', 'Test Subject', 'Error: Unexpected token \'<\', \"<br /> <fo\"... is not valid JSON', 'new', '2025-09-11 11:49:40', '2025-09-11 11:49:40', NULL, NULL),
(22, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'hello nipuni', 'hello', 'new', '2025-09-12 06:34:33', '2025-09-12 06:34:33', NULL, NULL),
(23, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'hello nipuni', 'hello', 'new', '2025-09-12 06:34:33', '2025-09-12 06:34:33', NULL, NULL),
(24, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'Test Subject', 'hhh', 'new', '2025-09-17 14:52:26', '2025-09-17 14:52:26', NULL, NULL),
(25, 'Chenuka', 'Rupasingha', 'chenukaraneth@gmail.com', 'Test Subject', 'hhh', 'new', '2025-09-17 14:52:26', '2025-09-17 14:52:26', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','user','owner') DEFAULT 'user',
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `profile_image`, `status`, `created_at`, `updated_at`) VALUES
(9, 'chenuka', 'chenukaraneth@gmail.com', '$2y$10$yx60puGzf5k1otVmS9rWxeKlLK4smW3AVsWzP3N3Q4reEwd3YNHa.', 'Chenuka Rupasingha', 'user', 'IMG/profile/user_9_1758123997.png', 'active', '2025-08-02 07:38:11', '2025-09-17 15:46:38'),
(4, 'admin', 'admin@example.com', '$2y$10$c6PGhRp294Jwf1wPnqR8y.RyOGtzLoB8WQSvZC.yI3MNHJCK6zN7u', 'Admin User', 'admin', NULL, 'active', '2025-07-21 15:48:12', '2025-07-21 15:56:44'),
(8, 'Lahiru', 'aaaa@gmail.com', '$2y$10$DBuCEcgKKhlv6ovvETw/.ehHcpGn/WoD4uD92STOYUIFghNQgBRX2', 'Lahiru Ravihansa', 'owner', NULL, 'active', '2025-08-02 07:34:53', '2025-08-02 07:34:53');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
