-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 12, 2026 at 03:11 AM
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
-- Database: `db_latihan_pbo_trpl1a_dea_ameliana_saputri`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tiket`
--

CREATE TABLE `tabel_tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(100) NOT NULL,
  `jadwal_tayang` datetime NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` decimal(10,2) NOT NULL,
  `jenis_studio` enum('Reguler','IMAX','Velvet') NOT NULL,
  `tipe_audio` varchar(50) DEFAULT NULL,
  `lokasi_baris` varchar(10) DEFAULT NULL,
  `kacamata_3d_id` varchar(20) DEFAULT NULL,
  `efek_gerak_fitur` varchar(100) DEFAULT NULL,
  `bantal_selimut_pack` varchar(50) DEFAULT NULL,
  `layanan_butler` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_tiket`
--

INSERT INTO `tabel_tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(1, 'Avengers: Endgame', '2026-06-15 13:00:00', 80, '50000.00', 'Reguler', 'Dolby Digital', 'A5', NULL, NULL, NULL, NULL),
(2, 'Spider-Man: No Way Home', '2026-06-15 15:30:00', 80, '55000.00', 'Reguler', 'Dolby Atmos', 'B7', NULL, NULL, NULL, NULL),
(3, 'Frozen II', '2026-06-16 10:00:00', 100, '45000.00', 'Reguler', 'Stereo', 'C3', NULL, NULL, NULL, NULL),
(4, 'Moana', '2026-06-16 12:30:00', 90, '45000.00', 'Reguler', 'Dolby Digital', 'D4', NULL, NULL, NULL, NULL),
(5, 'Inside Out 2', '2026-06-17 14:00:00', 100, '50000.00', 'Reguler', 'Dolby Atmos', 'E2', NULL, NULL, NULL, NULL),
(6, 'Kung Fu Panda 4', '2026-06-17 16:30:00', 95, '50000.00', 'Reguler', 'Dolby Digital', 'F8', NULL, NULL, NULL, NULL),
(7, 'The Batman', '2026-06-18 19:00:00', 85, '60000.00', 'Reguler', 'Dolby Atmos', 'G6', NULL, NULL, NULL, NULL),
(8, 'Avatar: The Way of Water', '2026-06-15 18:00:00', 120, '120000.00', 'IMAX', NULL, NULL, '3D001', 'Motion Seat', NULL, NULL),
(9, 'Interstellar', '2026-06-16 20:00:00', 110, '110000.00', 'IMAX', NULL, NULL, '3D002', 'Vibration Effect', NULL, NULL),
(10, 'Dune Part Two', '2026-06-17 18:30:00', 120, '125000.00', 'IMAX', NULL, NULL, '3D003', 'Motion Seat', NULL, NULL),
(11, 'Jurassic World', '2026-06-18 15:00:00', 115, '115000.00', 'IMAX', NULL, NULL, '3D004', 'Wind Effect', NULL, NULL),
(12, 'Transformers One', '2026-06-19 19:00:00', 120, '130000.00', 'IMAX', NULL, NULL, '3D005', 'Motion Seat', NULL, NULL),
(13, 'Top Gun Maverick', '2026-06-20 20:30:00', 100, '120000.00', 'IMAX', NULL, NULL, '3D006', 'Vibration Effect', NULL, NULL),
(14, 'Mission Impossible', '2026-06-21 17:00:00', 105, '125000.00', 'IMAX', NULL, NULL, '3D007', 'Wind Effect', NULL, NULL),
(15, 'Titanic', '2026-06-15 21:00:00', 40, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium Pack', 'Personal Butler'),
(16, 'La La Land', '2026-06-16 19:00:00', 35, '145000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Luxury Pack', 'Personal Butler'),
(17, 'The Notebook', '2026-06-17 20:00:00', 30, '160000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium Pack', 'VIP Butler'),
(18, 'A Star Is Born', '2026-06-18 18:30:00', 40, '155000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Luxury Pack', 'VIP Butler'),
(19, 'Me Before You', '2026-06-19 20:30:00', 35, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium Pack', 'Personal Butler'),
(20, 'The Greatest Showman', '2026-06-20 21:00:00', 40, '165000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Luxury Pack', 'VIP Butler');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
