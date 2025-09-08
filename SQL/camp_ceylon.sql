-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 22, 2025 at 07:42 AM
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
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `campsite_id`, `id_number`, `full_name`, `address`, `telephone`, `mobile`, `email`, `check_in`, `check_out`, `local_adults`, `foreign_adults`, `total_amount`, `payment_method`, `booking_date`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 0, '123456789V', 'John Doe', '123 Main St, Colombo', '0112345678', '0712345678', 'john@example.com', '2024-03-01', '2024-03-03', 2, 1, 8500.00, 'credit', '0000-00-00 00:00:00', 'confirmed', '2025-07-21 11:38:04', '2025-07-21 11:38:04'),
(51, NULL, 0, '123456789V', 'Chenuka', '465/4\r\nkottawa', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-26', '2025-07-27', 2, 1, 8500.00, '', '2025-07-26 11:13:58', 'confirmed', '2025-07-26 05:43:58', '2025-07-26 05:43:58'),
(49, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 23:30:34', 'confirmed', '2025-07-25 18:00:34', '2025-07-25 18:00:34'),
(47, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 21:13:08', 'confirmed', '2025-07-25 15:43:08', '2025-07-25 15:43:08'),
(48, NULL, 0, '123456789V', 'Chenuka', 'ranala', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 21:17:20', 'confirmed', '2025-07-25 15:47:20', '2025-07-25 15:47:20'),
(42, NULL, 1, '123456789V', 'Chenuka Rupasingha', 'asiri asiri surgical', '0719950940', '0775339925', 'chenukawork@gmail.com', '2025-07-25', '2025-07-26', 2, 1, 8500.00, '', '2025-07-25 20:18:31', 'confirmed', '2025-07-25 14:48:31', '2025-07-25 14:48:31');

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
  PRIMARY KEY (`id`),
  KEY `idx_campsites_status` (`status`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `campsites`
--

INSERT INTO `campsites` (`id`, `owner_id`, `name`, `location`, `description`, `base_price`, `local_price`, `foreign_price`, `max_capacity`, `image_url`, `permission_needed`, `emergency_contact`, `checklist`, `rules`, `status_after_approval`, `status`, `created_at`, `updated_at`, `type`) VALUES
(1, NULL, 'Horton Plains', 'Nuwara Eliya', 'Breathtaking views and lush trails in the highlands.', 6500.00, 500.00, 1000.00, 50, 'IMG/hp.jpg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-07-21 11:38:04', 'Government'),
(2, NULL, 'Yala National Park', 'Hambantota', 'Explore wildlife and safari experiences like no other.', 7500.00, 600.00, 1200.00, 40, 'IMG/yala.jpg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-07-21 11:38:04', 'Government'),
(3, NULL, 'Minneriya', 'Polonnaruwa', 'Home to the iconic elephant gathering and stunning lakes.', 7000.00, 550.00, 1100.00, 45, 'IMG/mnn.jpeg', 0, NULL, NULL, NULL, NULL, 'active', '2025-07-21 11:38:04', '2025-07-21 11:38:04', 'Government'),
(4, 8, 'Gommoliya', 'Kalupahana', 'The Best View from Haputhale ', 300.00, 250.00, 500.00, 5, 'IMG/campsites/campsite_8_1755073398.jpeg', 1, '719950940', 'aaevaebae', 'bewwewbew', 'active', 'active', '2025-08-13 08:23:18', '2025-08-14 09:45:10', 'Government');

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
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `profile_image`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Chenuka', 'chenukaraneth@gmail.com', '$2y$10$yx60puGzf5k1otVmS9rWxeKlLK4smW3AVsWzP3N3Q4reEwd3YNHa.', 'Chenuka Rupasingha', 'user', 'IMG/profile/user_9_1754121900.jpg', 'active', '2025-08-02 07:38:11', '2025-08-02 08:05:00'),
(4, 'admin', 'admin@example.com', '$2y$10$c6PGhRp294Jwf1wPnqR8y.RyOGtzLoB8WQSvZC.yI3MNHJCK6zN7u', 'Admin User', 'admin', NULL, 'active', '2025-07-21 15:48:12', '2025-07-21 15:56:44'),
(8, 'Lahiru', 'aaaa@gmail.com', '$2y$10$DBuCEcgKKhlv6ovvETw/.ehHcpGn/WoD4uD92STOYUIFghNQgBRX2', 'Lahiru Ravihansa', 'owner', NULL, 'active', '2025-08-02 07:34:53', '2025-08-02 07:34:53');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
