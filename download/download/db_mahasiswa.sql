-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 11:05 AM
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
-- Database: `db_mahasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL,
  `nama_jurusan` varchar(50) NOT NULL,
  `fakultas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id`, `nama_jurusan`, `fakultas`) VALUES
(1, 'Teknik Informatika', 'Fakultas Teknik'),
(2, 'Sistem Informasi', 'Fakultas Ilmu Komputer'),
(3, 'Manajemen', 'Fakultas Ekonomi dan Bisnis');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `ipk` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `jurusan_id`, `ipk`) VALUES
(1, '1122001', 'Yoga Pratama', 1, 3.5),
(2, '1122002', 'Wayan Juliana', 1, 3.7),
(3, '1222003', 'Rizqi Agus Salim', 2, 3.8),
(4, '1222004', 'Atilla Akbar', 2, 3.4),
(5, '1322005', 'Riswan Mufid', 3, 3.9),
(6, '1122006', 'Damar arif', 1, 3.2),
(7, '1222007', 'Krishna Abrori', 2, 3.6),
(8, '1322008', 'Naufal Hanif', 3, 3.1),
(9, '1122009', 'Zidane Andrean', 1, 3.8),
(10, '1222010', 'Ari Julianto', 2, 3.5);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id` int(11) NOT NULL,
  `mahasiswa_id` int(11) DEFAULT NULL,
  `mata_kuliah` varchar(50) NOT NULL,
  `nilai` char(2) NOT NULL,
  `semester` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id`, `mahasiswa_id`, `mata_kuliah`, `nilai`, `semester`) VALUES
(1, 1, 'Algoritma', 'A', '1'),
(2, 1, 'Kalkulus', 'B', '1'),
(3, 2, 'Struktur Data', 'A', '2'),
(4, 2, 'Basis Data', 'A', '2'),
(5, 3, 'Pemrograman Web', 'A', '3'),
(6, 3, 'Jaringan Komputer', 'B', '3'),
(7, 4, 'Analisis Sistem', 'B', '2'),
(8, 4, 'Desain UI/UX', 'A', '2'),
(9, 5, 'Manajemen Pemasaran', 'A', '1'),
(10, 5, 'Akuntansi', 'B', '1'),
(11, 6, 'Logika Informatika', 'C', '1'),
(12, 6, 'Fisika Dasar', 'B', '1'),
(13, 7, 'E-Business', 'A', '4'),
(14, 7, 'Keamanan Informasi', 'B', '4'),
(15, 8, 'Manajemen SDM', 'B', '2'),
(16, 8, 'Statistika', 'A', '2'),
(17, 9, 'Kecerdasan Buatan', 'A', '5'),
(18, 9, 'Grafika Komputer', 'B', '5'),
(19, 10, 'Sistem Operasi', 'B', '3'),
(20, 10, 'Manajemen Proyek TI', 'A', '3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `jurusan_id` (`jurusan_id`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`);

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
