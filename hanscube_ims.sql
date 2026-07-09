-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2026 at 12:18 AM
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
-- Database: `hanscube_ims`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES
(1, 18, 'halipha', 'DELETE', 'Users', 'Deleted user \'ikramu\' (ID: 10, Role: user).', '::1', '2026-06-28 08:04:27'),
(2, 1, 'admin', 'LOGOUT', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-28 08:19:45'),
(3, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-06-28 08:20:00'),
(4, 1, 'admin', 'DELETE', 'Users', 'Deleted user \'halima\' (ID: 21, Role: admin).', '::1', '2026-06-28 08:23:03'),
(5, 1, 'admin', 'DELETE', 'Users', 'Deleted user \'muzembe\' (ID: 20, Role: admin).', '::1', '2026-06-28 08:23:16'),
(6, 1, 'admin', 'LOGOUT', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-28 08:23:28'),
(7, 18, 'halipha', 'LOGIN', 'Auth', 'User \'halipha\' logged in.', '::1', '2026-06-28 08:23:58'),
(8, 18, 'halipha', 'DELETE', 'Categories', 'Deleted category \'Girls accessories\', 1 product(s) unlinked.', '::1', '2026-06-28 08:30:30'),
(9, 18, 'halipha', 'CREATE', 'Categories', 'Added new category \'Girls accessories\'.', '::1', '2026-06-28 08:31:15'),
(10, 18, 'halipha', 'DELETE', 'Categories', 'Deleted category \'Girls accessories\' (ID: 8).', '::1', '2026-06-28 08:31:32'),
(11, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-06-28 19:50:40'),
(12, 18, 'halipha', 'LOGIN', 'Auth', 'User \'halipha\' logged in.', '::1', '2026-06-28 21:18:14'),
(13, 18, 'halipha', 'DELETE', 'Products', 'Deleted product \'Girls accessories\' (SKU: Lma-0023, ID: 10).', '::1', '2026-06-28 21:27:09'),
(14, 18, 'halipha', 'LOGOUT', 'Auth', 'User \'halipha\' logged out.', '::1', '2026-06-28 21:31:14'),
(15, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-06-28 21:31:27'),
(16, 1, 'admin', 'DELETE', 'Users', 'Deleted user \'zena\' (ID: 17, Role: admin).', '::1', '2026-06-28 21:33:12'),
(17, 1, 'admin', 'DELETE', 'Users', 'Deleted user \'mzembe\' (ID: 19, Role: admin).', '::1', '2026-06-28 21:33:26'),
(18, 1, 'admin', 'LOGOUT', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-28 21:35:27'),
(19, 2, 'hassani', 'LOGIN', 'Auth', 'User \'hassani\' logged in.', '::1', '2026-06-28 21:36:11'),
(20, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-06-29 07:13:45'),
(21, 1, 'admin', 'LOGOUT', 'Auth', 'User \'admin\' logged out.', '::1', '2026-06-29 07:21:08'),
(22, 2, 'hassani', 'LOGIN', 'Auth', 'User \'hassani\' logged in.', '::1', '2026-06-29 07:21:51'),
(23, 2, 'hassani', 'LOGOUT', 'Auth', 'User \'hassani\' logged out.', '::1', '2026-06-29 07:24:05'),
(24, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-06-29 14:52:52'),
(25, 1, 'admin', 'CREATE', 'Categories', 'Added new category \'Furniture\'.', '::1', '2026-06-29 14:55:00'),
(26, 1, 'admin', 'LOGIN', 'Auth', 'User \'admin\' logged in.', '::1', '2026-07-02 21:10:52'),
(27, 1, 'admin', 'CREATE', 'Products', 'Added new product \'rice cooker\' (SKU: Lmf-7876, Qty: 0, Price: TZS 65000).', '::1', '2026-07-02 21:20:38'),
(28, 1, 'admin', 'UPDATE', 'Products', 'Updated product \'rice cooker\' (ID: 11) → Name: \'rice cooker\', SKU: Lmf-7876, Qty: 10, Price: TZS 65000.', '::1', '2026-07-02 21:21:34'),
(29, 1, 'admin', 'LOGOUT', 'Auth', 'User \'admin\' logged out.', '::1', '2026-07-02 21:32:33'),
(30, 2, 'hassani', 'LOGIN', 'Auth', 'User \'hassani\' logged in.', '::1', '2026-07-02 21:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','completed','expired','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `product_id`, `quantity`, `customer_name`, `customer_phone`, `notes`, `status`, `created_at`, `expires_at`) VALUES
(2, 2, 2, 2, 'eadHEtBDreY7gkP1/fZboxC5h/XYg5ZjRkfCqpykmShakhwxCQDnx0NXrmhTrGZW', 'pRfjNHy/xNX6DcAHE18O', 'naomba iwe na ubora wa hali ya juu isiyokua na kipengele', 'expired', '2026-06-24 21:43:09', '2026-06-28 00:43:09'),
(3, 16, 2, 2, 'jxsSwG/EM7i2/pqDoBZ1vUc7CLENO8Y6SA3vz0KaPIc=', 'cr87jtrsmpNjXhWH8mlE', 'good and safe', 'expired', '2026-06-27 08:46:30', '2026-06-30 11:46:30');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Electronics', 'Phones, laptops, gadgets', '2026-06-23 07:00:24'),
(4, 'Stationery', 'Pens, books, office supplies', '2026-06-23 07:00:24'),
(5, 'Hardware', 'Tools and building materials', '2026-06-23 07:00:24'),
(9, 'Furniture', 'Table, bed, showcase, bedside.', '2026-06-29 14:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(60) NOT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `buying_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `supplier_name` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `description`, `specifications`, `category_id`, `quantity`, `buying_price`, `selling_price`, `supplier_name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Samsung Galaxy A15', 'ELC-001', '6.5-inch Android smartphone 128GB', NULL, 1, 24, 380000.00, 450000.00, NULL, NULL, '2026-06-23 07:00:24', '2026-06-23 20:48:54'),
(2, 'HP Laptop 15s', 'ELC-002', 'Intel Core i3, 8GB RAM, 256GB SSD', NULL, 1, 7, 850000.00, 1050000.00, NULL, NULL, '2026-06-23 07:00:24', '2026-07-02 21:15:41'),
(7, 'A4 Ream Paper', 'STA-001', '500 sheets, 80gsm', NULL, 4, 0, 10000.00, 14000.00, '', NULL, '2026-06-23 07:00:24', '2026-06-23 10:50:37'),
(8, 'Ball-peen Hammer', 'HDW-001', '500g steel hammer', NULL, 5, 49, 8000.00, 15000.00, NULL, NULL, '2026-06-23 07:00:24', '2026-06-23 07:15:56'),
(9, 'word setup', 'lme-00021', 'microsoft product special for preparing document', NULL, 4, 18, 5000.00, 8000.00, 'pxGQkiiJ05ljfHs7fJ1HR1G1iQ72mmrUB4B3Uz6YEcY=', 'product_6a3a412340343_1782202659.png', '2026-06-23 08:17:39', '2026-06-23 08:36:02'),
(11, 'rice cooker', 'Lmf-7876', 'for cooking rice, ugali and beans', 'fast and easy for cooking', 1, 10, 40000.00, 65000.00, 'XMG475cEmXPPU84YtfWZKJEFnRyiZgfFbazo0/7080k=', 'product_6a46d626a473c_1783027238.png', '2026-07-02 21:20:38', '2026-07-02 21:21:34');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `customer_name` text DEFAULT NULL,
  `customer_phone` text DEFAULT NULL,
  `total_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','mobile_money','bank_transfer','card') NOT NULL DEFAULT 'cash',
  `notes` text DEFAULT NULL,
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `customer_name`, `customer_phone`, `total_amount`, `payment_method`, `notes`, `sale_date`) VALUES
(1, 1, 'Szwu4frvEW23PB/nOzLTjr3hxLM8LUenqOyxFUqJHTU=', 'TelseOGKpIXgkHZ7UM8z1X4TEuUqfye2lpf/GtqHyPk=', 15000.00, 'cash', 'debbuging', '2026-06-23 07:15:56'),
(2, 2, 'FKsM7UgpLE90NxSV2pYSnDuFiXZTZpR0C0LPRII6NyM=', 'EaLElrUnS8JMybC9fIRPlYdaX1DSTLltphICvQKV9bg=', 8000.00, 'mobile_money', '', '2026-06-23 08:36:02'),
(6, 11, 'ND9DXypE8Ja1iOavbIgtYB9sTWBBLPYZFIrld8C6aB8=', 'lydJ/jtUiynLhe93hhqVqCxgOOI2G9JWbnvYYI2Rx+s=', 1050000.00, 'card', '', '2026-06-25 09:17:18');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `sale_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 8, 1, 15000.00, 15000.00),
(2, 2, 9, 1, 8000.00, 8000.00),
(6, 6, 2, 1, 1050000.00, 1050000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` text DEFAULT NULL,
  `phone` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` text DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` timestamp NULL DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `is_super_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `security_question`, `security_answer`, `reset_token`, `reset_expires`, `role`, `is_super_admin`, `created_at`) VALUES
(1, 'admin', 'admin@hanscube.co.tz', '$2y$10$vP14fsGmRth8lICu4cxdge0Nr28T44Qeut4rDpLo09NiknkTZYyLa', 'System Administrator', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', 1, '2026-06-23 07:02:44'),
(2, 'hassani', 'hassani04@gmail.com', '$2y$10$KAa465j/KBgokgWHFQ3VM.N6GrmYigzGniuImRgEvhqUQQqZcFQyK', 'JUVTftA5F2nKLUCj8hnPMqQVbhgOAj+B/JAzCfjdSdWkgThfHI3NfkFTGJ5s8Jpm', 'a9qd6ZkM2NkPyXGanwoJ2Ov7YOIsAnLuENXXZtm3E4U=', 'XHsPOU0wWRpgLR9Dc0MeSmKcxpo4aM6KAZMjUnuUnFsGDZHS0iT1Pq9LJsNAGreM', NULL, NULL, NULL, NULL, 'user', 0, '2026-06-23 07:28:02'),
(11, 'kisutu', 'machembahassani76@gmail.com', '$2y$10$j4x8/CzfFZkZ5vUqOdby4.rJns.8kOb4amXD464xWrpsE.j2bMFGO', '0nEcJJhheWC/LGu6SUGcOaOYKudrY4ScSFcnmD0PsJU=', 'e7HkXE+FqjLKd6SFuSrCCnrY3RRxh8h2tzD1+a1UVzI=', 'fRfNZ0mvKLyRkXk3kRGUfdDyOb6kdUmTAgdRz0TtMiWDnBMWFbjnJPNwImp65zrs', 'What street did you grow up on?', '$2y$10$fS0gPwJXlcLzDgNjOLP5NOZ5p7nJGTvurTnPzGehwkswK/AbXjTI2', NULL, NULL, 'user', 0, '2026-06-25 09:14:12'),
(16, 'macho', 'yassin12@gmail.com', '$2y$10$u4VlAr/PV2qZihlwfAd7FenLKNrZ78T2yE/sHZ2Q4y4Ltq9qA85Ue', 'XNrG/xaZfKd4YiGX9Ig+9DBHgZqk4U1r0pC4UjgQzQQ=', 'H015hXV3ru9xu6lNHlgU99h6XqK/+vp/ioXicgMpL8E=', 'ZvLZQI2JYJTampnPhbHX/3Z41pM7wxq0zNCqKxK4GP8=', 'What is the name of your first pet?', '$2y$10$RU8Dv49KCuwU9XlY26pjGeJDKip3iIxYe9sKaJp7b6K31ukeVvF0q', NULL, NULL, 'user', 0, '2026-06-27 08:43:56'),
(18, 'halipha', 'haliphamachemba12@gmail.com', '$2y$10$nRq18HbzO5NlOJD9N2Lg2eXlEe99G5fv5v/lifHi8p61nqWdyJxji', 'OHjYZxyfaz6cUvU93bmbfV92PqjGv7bnkXSSarFN8tBt2PCXC7zTEhJ5y5u0j/X5', '5hQtTdrMh25pZIAQk+7ILoxiz8rkTQETOTwLe5VGmPY=', '2jvn/hwW1CdOrY0YBVPn5TwlFIwLtbcs/cRRpNcUwZ8=', 'What city were you born in?', '$2y$10$12xwnVRjxRM7eXNPSqIVJO36L9jB0hm4HVNYpraFthCADOnBLX5j2', NULL, NULL, 'admin', 0, '2026-06-27 09:12:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sale_user` (`user_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_si_sale` (`sale_id`),
  ADD KEY `fk_si_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_booking_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sale_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `fk_si_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_si_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
