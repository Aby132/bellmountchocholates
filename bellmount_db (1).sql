-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 24, 2026 at 06:11 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bellmount_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(6) UNSIGNED NOT NULL,
  `user_id` int(6) UNSIGNED NOT NULL,
  `product_id` int(6) UNSIGNED NOT NULL,
  `quantity` int(6) UNSIGNED DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(1, 1, 1, 1, '2026-01-21 09:39:12'),
(2, 2, 1, 1, '2026-01-21 10:30:57');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(6) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Dark Chocolate', 'dark'),
(2, 'Milk Chocolate', 'milk'),
(3, 'White Chocolate', 'white'),
(4, 'Spicy Chocolate', 'spicy'),
(5, 'Cocoa Powder', 'cocoa-powder'),
(6, 'Cocoa Butter', 'cocoa-butter');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(6) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `category_id` int(6) UNSIGNED DEFAULT NULL,
  `weight` varchar(50) DEFAULT '80g'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image_url`, `description`, `ingredients`, `category`, `category_id`, `weight`) VALUES
(1, 'Dark Chocolate (80%)', '200.00', 'assets/dark.jpeg', '85% Cocoa. Deep, earthy notes with a smooth finish.', 'Cocoa Mass, Cocoa Butter, Sugar.', 'dark', 1, '80g'),
(2, 'Milk Chocolate', '150.00', 'assets/milk.jpeg', 'Velvety smooth, rich creaminess that melts away.', 'Cocoa Mass, Cocoa Butter, Sugar.', 'milk', 2, '80g'),
(3, 'White Chocolate', '150.00', 'assets/white.jpeg', 'Delicate vanilla notes with pure cocoa butter.', 'Cocoa Mass, Cocoa Butter, Milk Powder, Sugar', 'white', 3, '80g'),
(4, 'Spicy Chocolate', '150.00', 'assets/chilli.jpeg', 'Premium dark chocolate with a warming chili kick.', 'Cocoa Mass, Cocoa Butter, Natural Spices, Sugar', 'spicy', 4, '80g'),
(5, 'Cocoa Powder', '350.00', 'assets/1769226038_Gemini_Generated_Image_l43fcil43fcil43f-Photoroom.png', 'Bell Mount 100% Pure Cocoa Powder delivers the rich, authentic taste of real cocoa in every spoon. Made from carefully selected cocoa beans and processed naturally, it contains no additives, preservatives, or artificial flavors, just pure chocolate goodness.', '100% Pure Cocoa Powder', 'cocoa-powder', 5, '200g'),
(6, 'Cocoa Butter', '400.00', 'assets/1769226181_Gemini_Generated_Image_5f6rk75f6rk75f6r-Photoroom.png', 'Bell Mount 100% Pure Cocoa Butter – Naturally extracted, rich, and smooth with no artificial flavors or preservatives. Perfect for chocolate making, baking, and skincare.', '100% Pure Cocoa Butter', 'cocoa-butter', 6, '200g'),
(7, 'Dark Chocolate (100%)', '250.00', 'assets/1769226440_Gemini_Generated_Image_kntqf4kntqf4kntq-Photoroom.png', 'Bold, intense, and made from pure cocoa with no added preservatives or artificial flavors. A rich, authentic dark chocolate experience in every bite.', 'Cocoa Mass, Cocoa Butter', 'dark', 1, '80g');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(6) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Aby Joykutty', 'abyjoy2@gmail.com', '$2y$10$yUtym3KGtnmLO8hmDKQyBOVzKRjdrC2AInvXxeJGhgu8UYKXkgkCq', 'user', 1, '2026-01-21 08:41:31', '2026-01-21 08:41:31'),
(2, 'Bellmount Admin', 'admin@bellmount.com', '$2y$10$Vfj08xAGQfiYMT7ZiDZdEu3IlgVC4uEuufJLaZdB0MbJyopsuNiTO', 'admin', 1, '2026-01-21 09:14:03', '2026-01-21 09:14:03'),
(3, 'aby joykutty', 'abyjoykutty@gmail.com', '$2y$10$TNYlRXChxF8sEMvDfR2e..WJ3JTzG40BWxFbRfu5Oc9GcAPo9E3G2', 'user', 1, '2026-01-21 10:02:46', '2026-01-21 10:02:46'),
(4, 'Aby joykutty', 'abyjoykutty24@gmail.com', '$2y$10$Tb9vWd/DtL4lVi89XMCykuylL.fO5MHc1aYFkuxtn6Dg/mf0TqRZy', 'user', 1, '2026-01-21 13:07:35', '2026-01-21 13:07:35');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(6) UNSIGNED NOT NULL,
  `user_id` int(6) UNSIGNED NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `type` varchar(20) DEFAULT 'Home',
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `recipient_name`, `phone`, `address_line1`, `address_line2`, `city`, `state`, `zip_code`, `type`, `is_default`, `created_at`) VALUES
(1, 2, 'Aby Joykutty', '6235432423', 'Mattathil H Manimala P.O vellavoor', '', 'manimala', 'Kerala', '686543', 'Home', 1, '2026-01-21 10:37:14'),
(2, 1, 'Aby Joykutty', '06235432423', 'Mattathil H Manimala', '', 'manimala', 'Kerala', '686543', 'Home', 1, '2026-01-21 10:43:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
