-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2026 at 09:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `photobox_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_ons`
--

CREATE TABLE `add_ons` (
  `id` int(11) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_ons`
--

INSERT INTO `add_ons` (`id`, `nama_item`, `keterangan`, `harga`, `created_at`) VALUES
(1, 'Cetak 4R', 'Per lembar tambahan', 5000.00, '2026-05-31 07:15:48'),
(2, 'Flashdisk 8GB', 'Berisi semua foto digital', 50000.00, '2026-05-31 07:15:48'),
(3, 'Hardcopy Album', 'Album cetak 20 halaman', 150000.00, '2026-05-31 07:15:48'),
(4, 'Video Booth', 'Rekam pesan singkat', 300000.00, '2026-05-31 07:15:48');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `event_date` date NOT NULL,
  `paket_id` int(11) DEFAULT NULL,
  `add_ons_ids` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','confirmed','done','cancel') DEFAULT 'pending',
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_name`, `customer_email`, `customer_phone`, `event_date`, `paket_id`, `add_ons_ids`, `catatan`, `total_harga`, `status`, `booking_date`) VALUES
(1, 'vahril', 'vahril@gmail.com', '082647874626', '2026-07-30', 1, 'Cetak 4R', '', 255000.00, 'done', '2026-05-31 08:08:47'),
(3, 'andrey', 'andrey@gmail.com', '484582347854', '2026-07-22', 2, 'Video Booth', '', 800000.00, 'done', '2026-06-03 06:19:03');

-- --------------------------------------------------------

--
-- Table structure for table `company_profile`
--

CREATE TABLE `company_profile` (
  `id` int(11) NOT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `operational_hours` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_profile`
--

INSERT INTO `company_profile` (`id`, `company_name`, `description`, `address`, `phone`, `email`, `logo_url`, `operational_hours`, `updated_at`) VALUES
(1, 'PhotoBoxStudio', 'Penyedia jasa photo box profesional untuk berbagai acara seperti pernikahan, ulang tahun, dan corporate event. Kami menghadirkan pengalaman foto yang seru dan berkesan dengan berbagai aksesoris menarik.', 'Universitas PGRI Semarang', '081234567890', 'info@photoboxstudio.com', 'logo_1780213398_logoupgris.png', 'Senin - Minggu, 09.00 - 21.00', '2026-05-31 07:43:18');

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `cetak` varchar(50) DEFAULT NULL,
  `aksesoris` varchar(100) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id`, `nama_paket`, `deskripsi`, `durasi`, `cetak`, `aksesoris`, `harga`, `gambar`, `created_at`) VALUES
(1, 'Basic', 'Cocok untuk acara kecil bersama keluarga', '2 jam', '2 lembar foto + soft file', 'Standar', 250000.00, '1780213559_gambar1.jpg', '2026-05-31 07:15:48'),
(2, 'Family', 'Cocok untuk acara keluarga dan teman', '3 jam', '3 lembar foto + soft file', 'Lengkap', 500000.00, '1780213577_gambar2.jpg', '2026-05-31 07:15:48'),
(3, 'Premium', 'Untuk acara spesial Anda', '4 jam', '4 lembar foto + soft file', 'Lengkap + Props', 600000.00, '1780213601_gambar3.jpg', '2026-05-31 07:15:48'),
(4, 'Corporate', 'Untuk acara perusahaan besar', '5 jam', '6 lembar foto + soft file', 'Premium + Branding', 900000.00, '1780213616_gambar4.jpg', '2026-05-31 07:15:48');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `judul`, `gambar`, `event_date`, `created_at`) VALUES
(1, 'Wedding - Andi & Siti', '1780214324_gambar1.jpg', '2026-02-18', '2026-05-31 07:15:48'),
(2, 'Ulang Tahun - Sinta', '1780214343_gambar2.jpg', '2026-01-20', '2026-05-31 07:15:48'),
(3, 'Corporate Gathering - Bank Mandiri', '1780214366_gambar3.jpg', '2026-02-16', '2026-05-31 07:15:48'),
(4, 'Wisuda - Universitas PGRI Semarang', '1780214433_gambar4.jpg', '2026-05-21', '2026-05-31 08:00:33'),
(5, 'Engagement - Rina & Dian', '1780214568_gambar5.jpg', '2026-03-08', '2026-05-31 08:02:48'),
(6, 'Family Gathering - PT. Maju Jaya', '1780214660_gambar6.jpg', '2026-04-22', '2026-05-31 08:04:20'),
(7, 'Anniversary', '1780214697_gambar7.jpg', '2026-05-18', '2026-05-31 08:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2026-05-31 07:15:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_ons`
--
ALTER TABLE `add_ons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paket_id` (`paket_id`);

--
-- Indexes for table `company_profile`
--
ALTER TABLE `company_profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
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
-- AUTO_INCREMENT for table `add_ons`
--
ALTER TABLE `add_ons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `company_profile`
--
ALTER TABLE `company_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`paket_id`) REFERENCES `paket` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
