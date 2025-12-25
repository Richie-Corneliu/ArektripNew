-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2025 at 02:44 PM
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
-- Database: `arektrip`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `kode_reservasi` varchar(30) NOT NULL,
  `wisata_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('pending','paid','canceled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `kunjungan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `kode_reservasi`, `wisata_id`, `nama`, `email`, `telepon`, `total`, `status`, `created_at`, `kunjungan`) VALUES
(1, 'ARK-20251218-4652', 1, 'liu', 'liu@gmail.com', '092171223', 25000, 'pending', '2025-12-18 12:09:27', NULL),
(2, 'ARK-20251223-8537', 1, 'liu', 'liu123@gmail.com', '021348712321', 15000, 'paid', '2025-12-23 09:37:46', NULL),
(3, 'ARK-20251223-9080', 7, 'liu2', 'liu123@gmail.com', '2412312312', 30000, 'paid', '2025-12-23 09:43:14', NULL),
(4, 'ARK-20251223-6063', 1, 'liu', 'liu1234@gmail.com', '132131321', 15000, 'paid', '2025-12-23 09:56:53', NULL),
(5, 'ARK-20251224-9276', 3, 'iqbal', 'iqbal@gmail.com', '0851721321332', 10000, 'pending', '2025-12-24 11:50:34', NULL),
(6, 'ARK-20251224-5850', 2, 'iqbal', 'iqbal1@gmail.com', '085231285231', 5000, 'pending', '2025-12-24 12:18:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'adam', 'adamnirvana18@gmail.com', '$2y$12$uKt9OTEkOf6hz7OJyznd4O/a4ABnJKrXXXXXXXXXXXXXXX', 'user', '2025-12-11 13:20:39'),
(2, 'admin', 'admin@example.com', '$2y$12$GG/S0EafVa8LWUfW0M2MB08oPdOXXXXXXXXXXXXXXX', 'admin', '2025-12-11 15:19:58'),
(3, 'adminNew', 'admin@gmail.com', '$2y$10$a/Ye/ZOQcIuybPvLmbaSzehUQTaIVkRTKRpvf334WYLmopOFNfiFm', 'admin', '2025-12-18 12:12:41'),
(4, 'liu', 'liu@gmail.com', '$2y$10$xrI5lZrrtAmFKEEl8D8hTe8niL5.4Yuaer0BwW3MlrbX4uBWt1mdC', 'user', '2025-12-23 09:12:22'),
(5, 'Iqbal', 'Iqbal@gmail.com', '$2y$10$TcuDwlvHCly2d3.Hj.e1iedCMuJXj4Btfca9PFDpCwWZov9cottk2', 'user', '2025-12-24 11:42:02'),
(6, 'Richie', 'richie@gmail.com', '$2y$10$KiVPaBDc9XPGR3l5xcMin.H6ROqx0ziJPFplJyICc/aQgna4YmqBG', 'user', '2025-12-24 12:21:44');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` varchar(128) NOT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `session_id`, `last_activity`) VALUES
(2, 4, 'p2e3b7ojlfdfs38qvvcmlnd553', '2025-12-23 09:12:27'),
(7, 4, '87adqggni17u6rg1def6ki61ib', '2025-12-23 09:58:47'),
(12, 3, 'uao1gsamg94t12jbgteja388hv', '2025-12-24 12:22:22');

-- --------------------------------------------------------

--
-- Table structure for table `wisata`
--

CREATE TABLE `wisata` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi_singkat` text NOT NULL,
  `deskripsi_lengkap` text DEFAULT NULL,
  `gambar_card` varchar(255) NOT NULL,
  `gambar_banner` varchar(255) NOT NULL,
  `lokasi` text NOT NULL,
  `kategori` enum('wisata','kuliner') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wisata`
--

INSERT INTO `wisata` (`id`, `nama`, `deskripsi_singkat`, `deskripsi_lengkap`, `gambar_card`, `gambar_banner`, `lokasi`, `kategori`, `created_at`, `harga`) VALUES
(1, 'Tugu Pahlawan', 'Monumen ikonik kota Surabaya untuk mengenang perjuangan pahlawan', NULL, 'Asset/tugupahlawan.jpeg', 'Asset/tugupahlawan.jpeg', 'https://www.google.com/maps?q=Tugu+Pahlawan+Surabaya', 'wisata', '2025-12-18 11:57:50', 15000),
(2, 'Jembatan Suramadu', 'Jembatan penghubung Surabaya–Madura terpanjang di Indonesia', NULL, 'Asset/suramadu.jpg', 'Asset/suramadu.jpg', 'https://www.google.com/maps?q=Jembatan+Suramadu', 'wisata', '2025-12-18 11:57:50', 5000),
(3, 'Jalan Tunjungan', 'Koridor heritage yang fotogenik dengan bangunan bersejarah', NULL, 'Asset/tunjungan.jpg', 'Asset/tunjungan.jpg', 'https://www.google.com/maps?q=Jalan+Tunjungan+Surabaya', 'wisata', '2025-12-18 11:57:50', 10000),
(4, 'Kebun Binatang Surabaya', 'Kebun binatang legendaris dengan koleksi satwa lengkap', NULL, 'Asset/kbs.jpeg', 'Asset/kbs.jpeg', 'https://www.google.com/maps?q=Kebun+Binatang+Surabaya', 'wisata', '2025-12-18 11:57:50', 25000),
(5, 'Ekowisata Mangrove Wonorejo', 'Ruang hijau pesisir dengan jalur papan kayu dan hutan mangrove', NULL, 'Asset/mangrove.jpeg', 'Asset/mangrove.jpeg', 'https://www.google.com/maps?q=Ekowisata+Mangrove+Wonorejo', 'wisata', '2025-12-18 11:57:50', 15000),
(6, 'Kota Tua', 'Kawasan bersejarah di sekitar Jembatan Merah Surabaya', NULL, 'Asset/kotatua.webp', 'Asset/kotatua.webp', 'https://www.google.com/maps?q=Kota+Tua+Surabaya', 'wisata', '2025-12-18 11:57:50', 10000),
(7, 'Rawon Setan (Embong Malang)', 'Legenda rawon dengan kuah hitam kluwek dan daging empuk', NULL, 'Asset/rawin.jpg', 'Asset/rawin.jpg', 'https://www.google.com/maps?q=Rawon+Setan+Embong+Malang', 'kuliner', '2025-12-18 11:57:50', 30000),
(8, 'Soto Ambengan Pak Sadi', 'Soto ayam khas Surabaya dengan koya gurih', NULL, 'Asset/soto.jpg', 'Asset/soto.jpg', 'https://www.google.com/maps?q=Soto+Ambengan+Pak+Sadi', 'kuliner', '2025-12-18 11:57:50', 25000),
(9, 'Lontong Balap', 'Kuliner legendaris berisi lontong, taoge, tahu, dan lentho', NULL, 'Asset/lontongbalap.jpeg', 'Asset/lontongbalap.jpeg', 'https://www.google.com/maps?q=Lontong+Balap+Surabaya', 'kuliner', '2025-12-18 11:57:50', 20000),
(10, 'Rujak Cingur', 'Ikon kuliner Surabaya dengan bumbu petis khas', NULL, 'Asset/rujakcingur.jpg', 'Asset/rujakcingur.jpg', 'https://www.google.com/maps?q=Rujak+Cingur+Surabaya', 'kuliner', '2025-12-18 11:57:50', 25000),
(11, 'Tahu Tek', 'Potongan tahu dan telur goreng dengan lontong dan petis', NULL, 'Asset/tahutek.webp', 'Asset/tahutek.webp', 'https://www.google.com/maps?q=Tahu+Tek+Surabaya', 'kuliner', '2025-12-18 11:57:50', 15000),
(12, 'Test1', 'Desa Surabaya', NULL, 'Asset/Desa map.png', 'Asset/Kota map.png', 'https://maps.app.goo.gl/dnXX5nwfMYXHHySR7', 'wisata', '2025-12-24 11:48:23', 20000),
(13, 'test2', 'tes222', NULL, 'Asset/Kota map.png', 'Asset/Desa map.png', 'https://maps.app.goo.gl/dnXX5nwfMYXHHySR7', 'kuliner', '2025-12-24 12:23:58', 35000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_reservasi` (`kode_reservasi`),
  ADD KEY `fk_reservasi_wisata` (`wisata_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`),
  ADD KEY `fk_user_sessions_user` (`user_id`);

--
-- Indexes for table `wisata`
--
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `wisata`
--
ALTER TABLE `wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_wisata` FOREIGN KEY (`wisata_id`) REFERENCES `wisata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `fk_user_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
