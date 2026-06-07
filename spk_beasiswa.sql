-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2026 at 09:18 PM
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
-- Database: `spk_beasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_saw`
--

CREATE TABLE `hasil_saw` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `nilai_saw` decimal(6,4) NOT NULL,
  `ranking` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `bobot` decimal(4,2) NOT NULL,
  `tipe` enum('benefit','cost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `bobot`, `tipe`) VALUES
(1, 'IPK', 0.35, 'benefit'),
(2, 'Penghasilan Orang Tua', 0.30, 'cost'),
(3, 'Jumlah Tanggungan', 0.20, 'benefit'),
(4, 'Prestasi', 0.15, 'benefit');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `ipk` decimal(3,2) NOT NULL,
  `penghasilan` int(11) NOT NULL,
  `tanggungan` int(11) NOT NULL,
  `prestasi` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `ipk`, `penghasilan`, `tanggungan`, `prestasi`, `created_at`) VALUES
(1, '225150607111046', 'FIKRI IS\'AD IBNU WIYASA', 3.72, 2500000, 4, 'Provinsi', '2026-06-04 20:25:37'),
(2, '235150600111001', 'FIRZA AURELLIA ISKANDAR', 3.88, 1800000, 5, 'Nasional', '2026-06-04 20:25:37'),
(3, '235150600111003', 'YESSI ZAMIRA TRIANDANI', 3.65, 3200000, 3, 'Kabupaten', '2026-06-04 20:25:37'),
(4, '235150600111004', 'NAYLAH YASMIN ARIFIN', 3.91, 1500000, 4, 'Nasional', '2026-06-04 20:25:37'),
(5, '235150600111005', 'ZAHRA KUVITA ABERLIN', 3.78, 2700000, 2, 'Provinsi', '2026-06-04 20:25:37'),
(6, '235150600111006', 'ELVIRA ROSA KHOIRUNNISA', 3.83, 2200000, 3, 'Nasional', '2026-06-04 20:25:37'),
(7, '235150600111008', 'SALWA RAHMADHANI ANGI', 3.60, 4000000, 2, 'Kabupaten', '2026-06-04 20:25:37'),
(8, '235150600111009', 'FAZA RACHMAH AKILAH', 3.86, 1700000, 5, 'Nasional', '2026-06-04 20:25:37'),
(9, '235150600111010', 'MOCHAMAD ALI DRAJAD PRIYO WIBOWO', 3.55, 3500000, 3, 'Tidak Ada', '2026-06-04 20:25:37'),
(10, '235150600111011', 'ISRI AMIRUL HAQ', 3.79, 2400000, 4, 'Provinsi', '2026-06-04 20:25:37'),
(11, '235150600111012', 'DANDY AL-FARISI NATANEGARA', 3.68, 3000000, 2, 'Kabupaten', '2026-06-04 20:25:37'),
(12, '235150600111013', 'YUVEN REKSA PRATAMA', 3.90, 1600000, 5, 'Nasional', '2026-06-04 20:25:37'),
(13, '235150600111015', 'JASMINE AULIA NOOR ABIDAH', 3.84, 2100000, 4, 'Provinsi', '2026-06-04 20:25:37'),
(14, '235150600111018', 'RAHMA AULIA PRIYONO', 3.73, 2800000, 3, 'Kabupaten', '2026-06-04 20:25:37'),
(15, '235150600111020', 'MEGA PUTRI HARDIANIK PRASEKTIYO', 3.95, 1400000, 5, 'Internasional', '2026-06-04 20:25:37'),
(16, '235150600111021', 'RISTA PUTRI NABILLA', 3.66, 3300000, 2, 'Tidak Ada', '2026-06-04 20:25:37'),
(17, '235150600111022', 'SALIZA ALEEYA', 3.87, 1900000, 4, 'Nasional', '2026-06-04 20:25:37'),
(18, '235150600111023', 'ZAYYANA TSABITA AZZAHRA', 3.92, 1500000, 5, 'Tidak Ada', '2026-06-04 20:25:37'),
(19, '235150600111024', 'Rachel Angeline Wahyu Ningsih', 3.74, 2600000, 3, 'Provinsi', '2026-06-04 20:25:37'),
(20, '235150600111025', 'LUTHFIYYA AYU NOOR CHANDRA', 3.81, 2300000, 4, 'Nasional', '2026-06-04 20:25:37'),
(21, '235150600111026', 'KAMILIA LUTHFITAH', 3.77, 2500000, 3, 'Provinsi', '2026-06-04 20:25:37'),
(22, '235150600111027', 'RENDY ARDIYANTO', 3.58, 3700000, 2, 'Tidak Ada', '2026-06-04 20:25:37'),
(23, '235150600111028', 'RISMA AULLIA ZAIRULL IKHROM', 3.89, 1800000, 5, 'Nasional', '2026-06-04 20:25:37'),
(24, '235150600111029', 'HILWA MUHTAR', 3.71, 2900000, 3, 'Kabupaten', '2026-06-04 20:25:37'),
(25, '235150600111031', 'ADINDA NAZWA DYAN MEILANI', 3.93, 1600000, 5, 'Tidak Ada', '2026-06-04 20:25:37'),
(26, '235150600111032', 'MUHAMAD GHOZI FAWWAZ T', 3.69, 3100000, 2, 'Provinsi', '2026-06-04 20:25:37'),
(27, '235150600111033', 'Anisah Khansa Zhafirah', 3.85, 2000000, 4, 'Nasional', '2026-06-04 20:25:37'),
(28, '235150600111034', 'EVIDA NUR CHURIN\'IN', 3.76, 2400000, 3, 'Provinsi', '2026-06-04 20:25:37'),
(29, '235150600111035', 'Auliyaa Zulfa', 3.88, 1700000, 5, 'Nasional', '2026-06-04 20:25:37'),
(30, '235150600111037', 'FARIS HISYAM HARDIMAN', 3.62, 3400000, 2, 'Kabupaten', '2026-06-04 20:25:37'),
(31, '235150601111001', 'IBADUN NAZRATUL LATHIFAH', 3.94, 1500000, 5, 'Tidak Ada', '2026-06-04 20:25:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_saw`
--
ALTER TABLE `hasil_saw`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mahasiswa` (`mahasiswa_id`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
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
-- AUTO_INCREMENT for table `hasil_saw`
--
ALTER TABLE `hasil_saw`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_saw`
--
ALTER TABLE `hasil_saw`
  ADD CONSTRAINT `fk_mahasiswa` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
