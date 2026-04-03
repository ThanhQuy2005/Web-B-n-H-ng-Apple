-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2024 at 05:21 AM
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
-- Database: `db_applemall`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `capacities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`capacities`)),
  `description` text DEFAULT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `name`, `brand`, `category`, `price`, `stock`, `colors`, `capacities`, `description`, `image`) VALUES
(10, 'Iphone 12 mini', 'apple', 'Smartphone', 19000.00, 2, '[\"Black\",\"White\",\"Blue\"]', '[\"128GB\",\"256GB\"]', 'Apple A14 bionic', 'https://res.cloudinary.com/dbvrvmsmo/image/upload/v1730695759/12mini-black_viagjg.png'),
(11, 'Iphone 15', 'apple', 'Smartphone', 50000.00, 2, '[\"Black\",\"White\",\"Green\"]', '[\"256GB\",\"512GB\"]', 'Apple A16 bionic', 'https://res.cloudinary.com/dbvrvmsmo/image/upload/v1731924786/600_ava_ip15_green_4_jdmzdh.png'),
(13, 'Iphone 15 pro max', 'apple', 'Smartphone', 50000.00, 2, '[\"Gold\",\"Black\"]', '[\"1TB\"]', 'Apple A17', 'https://res.cloudinary.com/dbvrvmsmo/image/upload/v1731925063/iphone-16-pro-natural-titanium-pdp-image-position-1a-natural-titanium-color-vn-vi_umv10u.webp'),
(14, 'Iphone xs max', 'apple', 'Smartphone', 5000.00, 3, '[\"Gold\",\"Grey\"]', '[\"64GB\",\"128GB\"]', 'Apple a10 bionic', 'https://res.cloudinary.com/dbvrvmsmo/image/upload/v1731929604/iphone_xs_max_gold_13_sj6gkk.webp'),
(15, 'Ipad pro 11inch m2 2022', 'Apple', 'Tablet', 12000.00, 1, '[\"Black\",\"Grey\"]', '[\"256GB\",\"512GB\"]', 'Apple m2 silicon', 'https://res.cloudinary.com/dbvrvmsmo/image/upload/v1732011098/kz8crc7qsuyr0mscqqqe.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
