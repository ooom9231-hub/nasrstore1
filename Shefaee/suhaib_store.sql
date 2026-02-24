-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 10:33 PM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 7.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `suhaib_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `color`, `description`, `category`, `image`) VALUES
(1, 'الضهر', '20.00', 'purple', NULL, 'back', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.38 AM (1).jpeg'),
(2, 'الركبه', '20.00', 'green', NULL, 'knee', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.37 AM (2).jpeg'),
(3, 'الركبه', '20.00', 'blue', 'يكون مريح للجسم', 'neck', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.35 AM (2).jpeg'),
(4, 'الركبه', '20.01', 'green', 'اي شي', 'knee', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.37 AM (2).jpeg'),
(5, 'الركبه', '20.01', 'purple', 'الا', 'neck', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.35 AM (2).jpeg'),
(6, 'الرقبة', '20.00', 'blue', '', 'neck', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.38 AM (3).jpeg'),
(7, 'الرقبة', '56.00', 'green', 'قفغاعتهنم', 'knee', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.38 AM (4).jpeg'),
(8, 'حزام ضهر', '20.00', 'blue', '', 'back', 'includes/images/WhatsApp Image 2026-01-19 at 12.44.37 AM (1).jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `username`, `rating`, `content`, `created_at`) VALUES
(1, 'صهيب فراص الشاوش', 5, 'الموقع جميل', '2026-01-19 14:55:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `id_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `id_number`) VALUES
(1, 'Test User', 'test1768788202@mail.com', '$2y$10$0IC2iRHj26NkS/EdEBVrhuoKLyIaW0l.LqFsy3Wg88p1Dm.RGfHty', 'admin', '111222333'),
(2, 'صهيب', 'su112233@gmail.com', '$2y$10$D7m2HiVYObflZOxf8F2ci.PVYrnTSOFDFfqvEQsr/43hdTgcwtb.q', 'user', '770881938'),
(3, 'صهيب فراص الشاوش', 's11223344@gmail.com', '$2y$10$G90UrgB/F/lixIHYOkGEverNeMfQaXHFQboYVFxg2vR0KRN20hq1i', 'admin', '779163886'),
(4, 'عبد الرحمن', 'obewt7745@gmail.com', '$2y$10$mKA0BkZGBXsXz6ASY473Ue5D.P8O1khy7GGHiOHgSqTk8NGqnBvMe', 'user', '775545795'),
(5, 'عبد الرحمن', 's115223344@gmail.com', '$2y$10$flH5YIRShfMPQHjeED6EbOgMaNKzdqcWNONsTr7RNCjKsej/qggZa', 'user', '555788888'),
(6, 'صهيب فراص يحي الشاوش', 'suhaib20211511@gmail.com', '$2y$10$HbY5Ke08ogUUYr719IO2ReV/SE0MuW5mBkDVfEvE1iPKaJnQvmAdy', 'user', '779163886'),
(7, 'Test User', 'test1768927739@mail.com', '$2y$10$MV.KbO0q6bjrNd.95l5oku8TYuqyWPSkeO5k4IvwM8PYUoLzNKqcy', 'admin', '111222333'),
(8, 'صهيب فراص يحي الشاوش', 'su7708@gmail.com', '$2y$10$IbnCuqGV9v3ButBTQcI3heEn9WKe6ZQy.QG2dFeVlVkZ894vdU7RC', 'admin', '779163558'),
(9, 'abdo', 'obe7774@gmail.com', '$2y$10$HzP7wIF4xWfF1bp/5griAOY6Otd52eXS2eJ2EvktHBWL6/FY29F.2', 'user', '7747747747');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
