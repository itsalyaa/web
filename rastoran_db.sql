-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 06:58 AM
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
-- Database: `rastoran_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(4, 'Arya', 'arya@gmail.com', '$2y$10$RXCwr/hapfY80isPKLChBOa.FkL3P.q4.utuVJPYtPzCee2JrY3hm', '2025-11-23 05:41:53');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` enum('Makanan','Minuman','Dessert') NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama`, `kategori`, `harga`, `keterangan`, `gambar`, `created_at`) VALUES
(12, 'Nasi Goreng Spesial', 'Makanan', 25000.00, 'Nasi goreng dengan ayam suwir, telur, dan acar', 'makanan1.jpg', '2025-11-23 05:43:53'),
(13, 'Ayam Geprek Level 3', 'Makanan', 22000.00, 'Ayam crispy dengan sambal bawang pedas', 'makanan2.jpg', '2025-11-23 05:44:22'),
(14, 'Soto Ayam Lamongan', 'Makanan', 27000.00, 'Kuah kuning hangat dengan suwiran ayam dan koya', 'makanan3.jpg', '2025-11-23 05:44:56'),
(15, 'Bakso Urat Jumbo', 'Makanan', 28000.00, 'Bakso urat besar dengan kuah gurih', 'makanan4.jpg', '2025-11-23 05:45:18'),
(16, 'Mie Ayam Ceker', 'Makanan', 23000.00, 'Mie ayam klasik dengan tambahan ceker empuk', 'makanan5.jpg', '2025-11-23 05:45:41'),
(17, 'Rendang Daging', 'Makanan', 35000.00, 'Daging empuk dimasak bumbu rempah Minang', 'makanan6.jpg', '2025-11-23 05:46:03'),
(18, 'Pecel Lele Sambal Terasi', 'Makanan', 20000.00, 'Lele goreng dengan sambal terasi dan lalapan', 'makanan7.jpg', '2025-11-23 05:46:23'),
(19, 'Nasi Uduk Komplit', 'Makanan', 24000.00, 'Nasi gurih dengan ayam goreng, telur, dan sambal', 'makanan8.jpg', '2025-11-23 05:46:50'),
(20, 'Es Teh Manis', 'Minuman', 8000.00, 'Teh melati dingin dengan gula cair', 'minuman1.jpg', '2025-11-23 05:47:27'),
(21, 'Es Jeruk Peras', 'Minuman', 10000.00, 'Jeruk peras segar tanpa pengawet', 'minuman2.jpg', '2025-11-23 05:47:50'),
(22, 'Kopi Hitam Tubruk', 'Minuman', 12000.00, 'Kopi tubruk klasik dengan aroma kuat', 'minuman3.jpg', '2025-11-23 05:48:09'),
(23, 'Cappuccino Panas', 'Minuman', 18000.00, 'Kopi susu dengan foam lembut', 'minuman4.jpg', '2025-11-23 05:48:30'),
(24, 'Teh Tarik', 'Minuman', 15000.00, 'Teh susu ditarik dengan tekstur creamy', 'minuman5.jpg', '2025-11-23 05:48:53'),
(25, 'Es Cendol', 'Minuman', 16000.00, 'Cendol hijau dengan santan dan gula aren', 'minuman6.jpg', '2025-11-23 05:49:10'),
(26, 'Es Kuwut Bali', 'Minuman', 17000.00, 'Kelapa muda, lemon, dan selasih', 'minuman7.jpg', '2025-11-23 05:49:27'),
(27, 'Wedang Jahe', 'Minuman', 14000.00, 'Minuman hangat jahe murni', 'minuman8.jpg', '2025-11-23 05:49:47'),
(28, 'Pisang Goreng Coklat', 'Dessert', 12000.00, 'Pisang goreng renyah dengan lelehan coklat', 'dessert1.jpg', '2025-11-23 05:50:18'),
(29, 'Kolak Pisang', 'Dessert', 15000.00, 'Pisang dan ubi dalam kuah santan gula aren', 'dessert2.jpg', '2025-11-23 05:50:37'),
(30, 'Es Campur', 'Dessert', 18000.00, 'Campuran buah, cincau, sirup, dan susu', 'dessert3.jpg', '2025-11-23 05:50:59'),
(31, 'Klepon Pandan', 'Dessert', 10000.00, 'Bola ketan pandan isi gula merah, tabur kelapa', 'dessert4.jpg', '2025-11-23 05:51:19'),
(32, 'Bubur Sumsum', 'Dessert', 12000.00, 'Bubur lembut dari tepung beras dengan kuah gula aren', 'dessert5.jpg', '2025-11-23 05:51:40'),
(33, 'Lapis Legit Slice', 'Dessert', 20000.00, 'Kue lapis premium dengan aroma butter', 'dessert6.jpg', '2025-11-23 05:51:59'),
(34, 'Serabi Bandung', 'Dessert', 14000.00, 'Serabi lembut dengan topping kinca', 'dessert7.jpg', '2025-11-23 05:52:16'),
(36, 'Puding Coklat', 'Dessert', 13000.00, 'Puding cokelat dengan vla vanilla', 'dessert8.jpg', '2025-11-23 05:55:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
