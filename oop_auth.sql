-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2026 at 10:09 PM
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
-- Database: `oop_auth`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(65,0) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`, `image`) VALUES
(1, 'Wooden Chair', 80, 'https://e7.pngegg.com/pngimages/991/13/png-clipart-brown-wooden-armless-chair-art-wooden-chair-furniture-chairs-thumbnail.png'),
(2, 'Modern Sofa', 499, 'https://e7.pngegg.com/pngimages/181/281/png-clipart-modern-sofa-single-sofa-modern-thumbnail.png'),
(3, 'Dining Table', 300, 'https://e7.pngegg.com/pngimages/117/545/png-clipart-table-dining-room-wooden-table-angle-furniture-thumbnail.png'),
(4, 'Bed Frame', 650, 'https://e7.pngegg.com/pngimages/807/228/png-clipart-gray-bed-comforter-bed-size-mattress-bed-frame-bed-furniture-couch-thumbnail.png'),
(5, 'Office Desk', 190, 'https://e7.pngegg.com/pngimages/774/387/png-clipart-black-wooden-desk-table-writing-desk-office-drawer-best-free-desk-miscellaneous-angle-thumbnail.png'),
(10, 'doritosi xruxuna', 10, 'https://storage.googleapis.com/images-prs-prd-c7e7986.prs.prd.v8.commerce.mi9cloud.com/product-images/zoom/00028400516464_1'),
(11, 'Picis Nagleji', 9000, 'https://au.gozney.com/cdn/shop/articles/Mike_s_Sicilian_Pizza_-_Large1.jpg?v=1661460794&width=1500'),
(12, 'pink chair', 550, 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcR4Qx2JE70B4IuEZ6ktNlWn4uL9qHck04IDxJRnCspJOXHsyVwN6gj-ZI-fcBQJwgbr2vZZ06-DUUksQ-UV5sk1iyhwJfZ4hoMljQ&usqp=CAc');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `tel` varchar(30) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `lastname`, `tel`, `username`, `password`) VALUES
(1, 'khatia', 'khvistani', '568898114', 'khatia', '$2y$10$.RPQo/sWcdduYLF3ix.1keIvWy/RXpkQBC1aRczLTg5.1YLCzNgYy'),
(2, 'khatia', 'khvistani', '568898114', 'army', '$2y$10$MQL20VYhbk5sZm.Yy1e17O8nLsLa/SWUV8c6b3U7j1crSAINoytf6'),
(3, 'khatia', 'sda', '111222333', 'sigma', '$2y$10$hAvvtnF3X2c2fKcz4vhYq.Uzc0Qw.Ecw/hX2r3N/qeJipLGtoqJFO'),
(4, 'khatia', 'khvistani', '568898114', '33', '$2y$10$vudMzbM5p3Ypc.2BV.bLjuk.ZMvyokwX9QNewiwBuG.FYt56qQx0m'),
(5, 'khatia', 'khvistani', '568898114', 'nn', '$2y$10$.8uq9RPVldvT..oT8Ps1/OpGT3RE3SHJJzE/C8bhZ2WjhJMmTfeXO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
