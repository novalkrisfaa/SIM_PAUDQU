-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 27, 2026 at 04:40 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_paudqu`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_pendaftaran`
--

CREATE TABLE `dokumen_pendaftaran` (
  `id_dokumen` int NOT NULL,
  `id_pendaftaran` int NOT NULL,
  `jenis_dokumen` enum('akta','kk','ktp','foto','imunisasi') NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokumen_pendaftaran`
--

INSERT INTO `dokumen_pendaftaran` (`id_dokumen`, `id_pendaftaran`, `jenis_dokumen`, `nama_file`, `tanggal_upload`) VALUES
(14, 8, 'akta', '8_akta_1770556433.jpg', '2026-02-08 13:13:53'),
(15, 8, 'kk', '8_kk_1770556433.jpg', '2026-02-08 13:13:53'),
(16, 8, 'ktp', '8_ktp_1770556433.jpg', '2026-02-08 13:13:53'),
(17, 8, 'foto', '8_foto_1770556433.jpg', '2026-02-08 13:13:53'),
(18, 8, 'imunisasi', '8_imunisasi_1770556433.jpg', '2026-02-08 13:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_pendaftaran` int NOT NULL,
  `nominal` int DEFAULT '100000',
  `bukti_transfer` varchar(255) NOT NULL,
  `status_pembayaran` enum('Menunggu Verifikasi','Lunas','Gagal') DEFAULT 'Menunggu Verifikasi',
  `tanggal_bayar` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pendaftaran`, `nominal`, `bukti_transfer`, `status_pembayaran`, `tanggal_bayar`) VALUES
(5, 8, 100000, 'BAYAR_8_1770556446.jpg', 'Menunggu Verifikasi', '2026-02-08 13:14:06'),
(6, 8, 100000, 'BAYAR_8_1770556446.jpg', 'Lunas', '2026-02-08 13:14:06');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `alamat` text,
  `program` enum('KB','A','B') DEFAULT NULL,
  `nama_ayah` varchar(100) DEFAULT NULL,
  `telp_ayah` varchar(15) DEFAULT NULL,
  `pekerjaan_ayah` varchar(50) DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `telp_ibu` varchar(15) DEFAULT NULL,
  `pekerjaan_ibu` varchar(50) DEFAULT NULL,
  `status_pendaftaran` enum('Pending','Diterima','Ditolak') DEFAULT 'Pending',
  `tanggal_daftar` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_pendaftaran`, `id_user`, `nama_anak`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `program`, `nama_ayah`, `telp_ayah`, `pekerjaan_ayah`, `nama_ibu`, `telp_ibu`, `pekerjaan_ibu`, `status_pendaftaran`, `tanggal_daftar`) VALUES
(8, 19, 'agil', 'Bandung', '5413-05-31', 'Perempuan', 'cimahi', 'KB', 'Akbar', '0987656251', 'CEO ', 'Umi', '0985642', 'Juru masak', 'Diterima', '2026-02-08 13:12:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `role` enum('admin','wali','kepala') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `telepon`, `password`, `role`, `created_at`) VALUES
(11, 'albani', 'kepala@gmail.com', '098765', '$2y$10$KpEzvfBavzskCIsVPI/xuew5xC/4/Oh3Jhe1BXONGbgEuF6b8.l42', 'kepala', '2026-02-04 05:11:53'),
(17, 'Noval Krisfa Albani', 'admin@gmail.com', '082111006474', '$2y$10$isYa4Z/SFP3avdoqE0QHHeNq7K8KcnpQhwmfsurjAxovxgOCUlvRy', 'admin', '2026-02-08 12:26:08'),
(19, 'akbar', 'wali@gmail.com', '08211100648876', '$2y$10$Th28tf9ddaE/UeP/LUWyqObD36R4KEmvsQGSeFs.EzvuivEijaKDO', 'wali', '2026-02-08 12:46:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokumen_pendaftaran`
--
ALTER TABLE `dokumen_pendaftaran`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `id_pendaftaran` (`id_pendaftaran`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pendaftaran` (`id_pendaftaran`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`),
  ADD KEY `fk_user_pendaftaran` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokumen_pendaftaran`
--
ALTER TABLE `dokumen_pendaftaran`
  MODIFY `id_dokumen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_pendaftaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokumen_pendaftaran`
--
ALTER TABLE `dokumen_pendaftaran`
  ADD CONSTRAINT `dokumen_pendaftaran_ibfk_1` FOREIGN KEY (`id_pendaftaran`) REFERENCES `pendaftaran` (`id_pendaftaran`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pendaftaran`) REFERENCES `pendaftaran` (`id_pendaftaran`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `fk_user_pendaftaran` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
