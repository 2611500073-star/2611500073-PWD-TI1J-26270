-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2026 at 06:00 AM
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
-- Database: `db_pwd_2611500073`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_2611500073`
--

CREATE TABLE `tbl_kontak_2611500073` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak_2611500073`
--

INSERT INTO `tbl_kontak_2611500073` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'selsen aldiansyah', 'selsenaldiansyah@gmail.com', 1, '2026-12-16', 'saran', 'HTML, CSS', 'TI', 'ugm wel wel'),
(2, 'bintangstar', 'starbintang@gmail.com', 2, '2026-12-08', 'pertanyaan', 'HTML,CSS', 'SI', 'star x ramon'),
(3, 'dafaolekk', 'olekdafaa@gmail.com', 1, '2026-12-01', 'saran', 'HTML,CSS', 'TI', 'dafawell x starwell'),
(4, 'ramondikii', 'dikiramon@gmail.com', 2, '2026-12-04', 'pertanyaan', 'HTML,CSS', 'SI', 'well comeback ramon'),
(5, 'sensen', 'sensen07002@gmail.com', 2, '2026-11-13', 'saran', 'HTML, CSS', 'SI', 'heyooww'),
(6, 'serinariestiarafka', 'rafkka0802@gmail.com', 1, '2026-07-08', 'pertanyaan', 'HTML, CSS', 'SI', 'hmchh'),
(7, 'argaa', 'argawell@gmail.com', 1, '2026-07-23', 'pertanyaan', 'HTML, CSS', 'TI', 'wel  wel'),
(8, 'olekstaramon', 'starramonolek@gmail.com', 1, '2027-12-12', 'saran', 'HTML, CSS', 'SI', 'welcome back di ugm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kontak_2611500073`
--
ALTER TABLE `tbl_kontak_2611500073`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kontak_2611500073`
--
ALTER TABLE `tbl_kontak_2611500073`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
