-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2023 at 03:19 AM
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
-- Database: `anish`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_qty` int(11) NOT NULL,
  `crated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `item_id`, `item_qty`, `crated_at`) VALUES
(40, 2, 27, 1, '2023-04-09 04:59:12'),
(41, 2, 2, 1, '2023-04-09 05:10:46'),
(42, 2, 38, 1, '2023-04-09 05:11:05'),
(46, 2, 40, 1, '2023-04-11 14:44:14'),
(47, 2, 41, 2, '2023-04-11 15:52:16');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(25) NOT NULL,
  `description` mediumtext NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `popular` tinyint(4) NOT NULL DEFAULT 0,
  `image` varchar(25) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `status`, `popular`, `image`, `created_at`) VALUES
(1, 'Skin Care', 'All the products to your skin care', 0, 0, '1681003913.webp', '2023-04-04 11:27:20'),
(2, 'Health and Nutrition', 'Health and Nutritional products for your day to day life', 0, 0, '1681004081.webp', '2023-04-07 08:13:55'),
(22, 'Ayurveda', 'All types of Ayurvedic products.', 0, 0, '1681224093.webp', '2023-04-11 14:41:33'),
(23, 'Health Devices', 'All types of healthcare devices', 0, 0, '1681260214.jpg', '2023-04-12 00:43:34');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `batch_no` int(11) NOT NULL,
  `company` varchar(35) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(191) NOT NULL,
  `description` mediumtext NOT NULL,
  `exp_date` date NOT NULL,
  `status` tinyint(4) NOT NULL,
  `popular` tinyint(4) NOT NULL,
  `image` varchar(25) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `category_id`, `name`, `batch_no`, `company`, `price`, `quantity`, `description`, `exp_date`, `status`, `popular`, `image`, `created_at`) VALUES
(2, 2, 'Complan Nutrition and Health Drink ', 0, 'Complan', 339, 10, 'Complan is a nutrition & health drink for kids with clinically proven formula that supports concentration & memory & delivers 2X faster growth\"\"\"\"\"\"\"\"\"\"\"\"\"\"', '2024-01-01', 0, 0, '1681004669.jpg', '2023-04-06 15:48:18'),
(27, 2, 'Ensure Complete, Nutrition Drink', 0, 'Ensure', 1400, 50, 'Ensure Complete, Balanced Nutrition Drink For Adults 1kg, Vanilla Flavour, Now With A Special Ingredient HMB And 32 Essential Nutrients To Help Build & Protect Muscle Strength.\"\"', '2024-04-27', 0, 0, '1681005079.webp', '2023-04-07 08:26:20'),
(38, 2, 'GLUCON-D Instant Tangy Energy Drink ', 0, 'Heinz india Private limited', 335, 48, 'GLUCON-D Instant Tangy Energy Drink  (1 kg, Orange Flavored)', '2024-04-29', 0, 0, '1681004855.webp', '2023-04-09 01:47:35'),
(40, 22, 'Dabur Chyawanprash – 950gm', 0, 'DABUR', 335, 50, 'Dabur Chyawanprash – 950gm, 2X/3X Immunity, helps build Strength and for Stamina \"', '2025-04-20', 0, 0, '1681224534.jpg', '2023-04-11 14:44:01'),
(41, 22, 'Himalaya Ashvagandha - 60 Tablets', 0, 'Himalaya', 178, 30, ' Himalaya Ashvagandha - General Wellness Tablets, 60 Tablets | Stress Relief | Rejuvenates Mind & Body\"\"', '2024-12-18', 0, 0, '1681224816.webp', '2023-04-11 14:52:48'),
(42, 23, 'Accu-Chek Active Blood Glucose Glucometer Kit', 0, 'Accu-Chek', 950, 48, 'Accu-Chek Active Blood Glucose Glucometer Kit With Vial Of 10 Strips, 10 Lancets And A Lancing Device Free For Accurate Blood Sugar Testing ', '0000-00-00', 0, 0, '1681260380.jpg', '2023-04-12 00:46:20');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(35) NOT NULL,
  `email` varchar(35) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `password` varchar(25) NOT NULL,
  `role_as` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `phone`, `password`, `role_as`, `created_at`) VALUES
(1, 'anish', 'anish@gmail.com', '9632371841', 'anish123', 0, '2023-04-03 08:08:51'),
(2, 'admin', 'admin@gmail.com', '123456789', 'admin123', 1, '2023-04-03 08:10:18');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
