-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 01:11 PM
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
-- Database: `si_smp_angkasa_eltari`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` int(12) NOT NULL,
  `id_siswa` int(12) NOT NULL,
  `id_guru` int(12) NOT NULL,
  `id_kelas` int(12) NOT NULL,
  `waktu` varchar(20) NOT NULL,
  `waktu_berakhir_mengajar` varchar(50) NOT NULL,
  `tahun_ajaran` varchar(50) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id_absensi`, `id_siswa`, `id_guru`, `id_kelas`, `waktu`, `waktu_berakhir_mengajar`, `tahun_ajaran`, `keterangan`) VALUES
(224, 20, 17, 8, '2025-10-05T00:00', '2025-10-06T08:00', '2025/2026', 'Izin'),
(225, 16, 17, 8, '2025-10-05T00:00', '2025-10-06T08:00', '2025/2026', 'Izin'),
(226, 17, 17, 8, '2025-10-05T00:00', '2025-10-06T08:00', '2025/2026', 'Izin'),
(227, 18, 17, 8, '2025-10-05T00:00', '2025-10-06T08:00', '2025/2026', 'Hadir'),
(228, 20, 17, 8, '2025-10-06T00:00', '2025-10-06T20:00', '2025/2026', 'Hadir'),
(229, 16, 17, 8, '2025-10-06T00:00', '2025-10-06T20:00', '2025/2026', 'Sakit'),
(230, 17, 17, 8, '2025-10-06T00:00', '2025-10-06T20:00', '2025/2026', 'Izin'),
(231, 18, 17, 8, '2025-10-06T00:00', '2025-10-06T20:00', '2025/2026', 'Alpha'),
(232, 12, 16, 7, '2025-10-08T07:00', '2025-10-08T15:00', '2025/2026', 'Hadir'),
(233, 9, 16, 7, '2025-10-08T07:00', '2025-10-08T15:00', '2025/2026', 'Hadir'),
(234, 13, 16, 7, '2025-10-08T07:00', '2025-10-08T15:00', '2025/2026', 'Hadir'),
(235, 15, 16, 7, '2025-10-08T07:00', '2025-10-08T15:00', '2025/2026', 'Izin'),
(236, 14, 16, 7, '2025-10-08T07:00', '2025-10-08T15:00', '2025/2026', 'Hadir'),
(237, 20, 16, 8, '2025-10-09T14:20', '2025-10-09T14:20', '2025/2026', 'Hadir'),
(238, 16, 16, 8, '2025-10-09T14:20', '2025-10-09T14:20', '2025/2026', 'Izin'),
(239, 17, 16, 8, '2025-10-09T14:20', '2025-10-09T14:20', '2025/2026', 'Sakit'),
(240, 18, 16, 8, '2025-10-09T14:20', '2025-10-09T14:20', '2025/2026', 'Alpha'),
(241, 29, 17, 23, '2025-10-28T07:00', '', '2025/2026', 'Hadir'),
(242, 30, 18, 26, '2025-11-03T07:00', '2025-11-03T15:25', '2025/2026', 'Hadir'),
(247, 32, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Izin'),
(248, 43, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(249, 48, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(250, 40, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(251, 33, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(252, 45, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(253, 39, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(254, 46, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(255, 47, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(256, 31, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(257, 35, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(258, 42, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(259, 38, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(260, 49, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(261, 41, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(262, 36, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(263, 44, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(264, 37, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(265, 50, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(266, 34, 25, 7, '2025-11-11T08:30', '2025-11-11T08:30', '2025/2026', 'Hadir'),
(267, 65, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(268, 53, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(269, 58, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(270, 68, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(271, 63, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(272, 64, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(273, 60, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(274, 69, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(275, 52, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(276, 55, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(277, 72, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(278, 62, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(279, 66, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(280, 59, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(281, 538, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(282, 61, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(283, 56, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Hadir'),
(284, 54, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Izin'),
(285, 71, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Sakit'),
(286, 638, 19, 40, '2025-11-12T14:09', '2025-11-12T14:09', '2025/2026', 'Alpha'),
(287, 94, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(288, 105, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(289, 96, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(290, 111, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(291, 102, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(292, 100, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(293, 103, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(294, 104, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Izin'),
(295, 98, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(296, 110, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Sakit'),
(297, 938, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Izin'),
(298, 93, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Izin'),
(299, 108, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(300, 106, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(301, 109, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(302, 112, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(303, 101, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(304, 1038, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(305, 95, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(306, 99, 30, 44, '2025-11-12T14:56', '2025-11-12T14:56', '2025/2026', 'Hadir'),
(307, 106, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Izin'),
(308, 117, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(309, 108, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(310, 128, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Izin'),
(311, 123, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(312, 114, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(313, 112, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(314, 126, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(315, 115, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(316, 116, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(317, 110, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(318, 122, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(319, 127, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(320, 109, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(321, 105, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(322, 124, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(323, 120, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(324, 118, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(325, 121, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(326, 113, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(327, 125, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(328, 119, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(329, 107, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(330, 111, 33, 44, '2025-12-01T00:07', '2025-12-01T00:07', '2025/2026', 'Hadir'),
(331, 46, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(332, 57, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(333, 61, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(334, 64, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(335, 54, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(336, 47, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(337, 53, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(338, 62, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(339, 63, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Izin'),
(340, 45, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Sakit'),
(341, 49, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(342, 56, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(343, 52, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(344, 59, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(345, 55, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(346, 50, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(347, 58, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(348, 51, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(349, 60, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(350, 48, 26, 38, '2025-12-01T06:32', '2025-12-01T06:32', '2025/2026', 'Hadir'),
(351, 46, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(352, 61, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(353, 64, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(354, 47, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(355, 62, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(356, 63, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(357, 49, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(358, 55, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(359, 50, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(360, 60, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir'),
(361, 48, 26, 38, '2025-12-10T16:57', '2025-12-10T16:57', '2024/2025', 'Hadir');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(12) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `fp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_lengkap`, `username`, `password`, `fp`) VALUES
(1, 'ADMIN SMP ANGKASA ELTARI', 'admin', '1', '68e2cd3203f6e.png');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id_berita` int(12) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(12) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `nip` char(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `fp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nama_lengkap`, `nip`, `username`, `password`, `fp`) VALUES
(19, 'Rinantika K.D Solihin, S.pd', '19238474783', 'Guru_Rinan', 'Rinan123', '69292a2ebbef0.png'),
(20, 'Editendis Dern Bali, S.pd', '2011122001', 'Guru_Edi', 'EdiBali123', '692ce273a3a6f.png'),
(21, 'Erna Andriyani, S.pd', '198207112010012014', 'Guru_Erna', 'ErnaAndriyani03', '6923ce3917a4d.png'),
(22, 'Khatarina Sanam, S.pd', '201784783920938', 'Guru_Khatarina', 'KhatarinaSanam123', '692ce25ee7e2c.png'),
(23, 'Maria Beatris Koten, S.pd', '197463784657282', 'Guru_Maria', 'MariaBeatrisKoten05', '6923b69c46994.png'),
(24, 'Rian Fernando Soemowinoto, S.pd', '209384752728', 'Guru_Rian', 'RianFernando123', '692ce77c901af.png'),
(25, 'Setyawati.M Nomleni, Sp.d', '2739479983', 'Guru_Setyawati', 'Setyawati123', '692ce29a16873.png'),
(26, 'Orpa Selviana Ndii, S.pd', '1927364839394', 'Guru_Orpa', 'OrpaSelviana123', '692cf65b4910d.png'),
(27, 'Regina Adolfina Suri, S.pd', '19828366475883', 'Guru', 'Regina Adolfina Suri09', '691062b2c351e.png'),
(28, 'Lordovikus Lango Lengari, S.Fil', '2093847566', 'Guru', 'Lordovikus Lango Lengari10', '69106527258d7.png'),
(29, 'Lordovikus Lango Lengari, S.Fil', '1948920104144408', 'Guru_Lordvikus', 'LordvikuSLango123', '692cf62b2ee63.png'),
(30, 'Rinantika K.D Solihin, S.pd', '19238474783', 'Guru_Rinantika', 'Rinantika153', '6910695a7d8e9.png'),
(31, 'Mayor Sus Syukron, S.H.I,M.H.', '19838282382884', 'Guru', 'Mayor Sus Syukron13', '69106a24c99a2.png'),
(32, 'Natasha Priska Mascahya, S.pd', '201913373', 'Guru', 'Natasha Priska Mascahya14', '69106b6f2e92c.png'),
(33, 'Adriani Kase, S.pd', '19997324347', 'Guru', 'Adriani Kase15', '69106c348e401.png'),
(34, 'Adriani Kase, S.pd', '19997324347', 'Guru', 'Adriani Kase154', '69106cf18f292.png'),
(35, 'Markus Edu Tualaka, S.pd', '19837484337', 'Guru', 'Markus Edu Tualaka17', '69106d5ab7a4c.png'),
(36, 'Marthen Lot Bani, S.pd', '198728467939', 'Guru', 'Marthen Lot Bani18', '69106dc431b31.png'),
(37, 'Kirenius Male Here, S.sn', '198765432879', 'Guru_kiren', 'KireniusMaleHere123', '6912f6e54e304.png');

-- --------------------------------------------------------

--
-- Table structure for table `guru_kelas`
--

CREATE TABLE `guru_kelas` (
  `id_guru_kelas` int(12) NOT NULL,
  `id_guru` int(12) NOT NULL,
  `id_kelas` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru_kelas`
--

INSERT INTO `guru_kelas` (`id_guru_kelas`, `id_guru`, `id_kelas`) VALUES
(1, 0, 38),
(5, 38, 38),
(6, 38, 40),
(7, 38, 41),
(8, 19, 38),
(9, 19, 44),
(10, 24, 40),
(11, 24, 44),
(16, 20, 38),
(17, 20, 40),
(18, 20, 41),
(19, 20, 44),
(20, 20, 45),
(21, 20, 46),
(22, 37, 45);

-- --------------------------------------------------------

--
-- Table structure for table `guru_mapel`
--

CREATE TABLE `guru_mapel` (
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru_mapel`
--

INSERT INTO `guru_mapel` (`id_guru`, `id_mapel`) VALUES
(19, 19),
(20, 15),
(21, 10),
(22, 11),
(23, 7),
(24, 6),
(25, 7),
(26, 19),
(27, 17),
(28, 22),
(29, 21),
(30, 14),
(31, 5),
(32, 15),
(33, 20),
(34, 18),
(35, 23),
(36, 13),
(37, 24);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kbm`
--

CREATE TABLE `jadwal_kbm` (
  `id_jadwal_kbm` int(12) NOT NULL,
  `id_guru` int(12) NOT NULL,
  `id_kelas` int(12) NOT NULL,
  `id_mapel` int(12) NOT NULL,
  `waktu` varchar(20) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_kbm`
--

INSERT INTO `jadwal_kbm` (`id_jadwal_kbm`, `id_guru`, `id_kelas`, `id_mapel`, `waktu`, `keterangan`) VALUES
(10, 19, 38, 8, '2025-11-12T11:46', ''),
(11, 22, 41, 11, '2025-11-12T11:51', ''),
(12, 20, 38, 15, '2025-12-01T14:36', ''),
(13, 30, 38, 19, '2025-12-02T04:25', ''),
(14, 37, 45, 15, '2025-12-02T04:26', '');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(12) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(38, '7A'),
(40, '7B'),
(41, '8A'),
(44, '8B'),
(45, '9A'),
(46, '9B');

-- --------------------------------------------------------

--
-- Table structure for table `kepala_sekolah`
--

CREATE TABLE `kepala_sekolah` (
  `id_kepala_sekolah` int(12) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `fp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kepala_sekolah`
--

INSERT INTO `kepala_sekolah` (`id_kepala_sekolah`, `nip`, `nama_lengkap`, `username`, `password`, `fp`) VALUES
(9, '196205101986072002', 'Drs. Sbastianus Balidemon', 'kepsek', 'Kepsek123', '68536e738383f.png');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int(12) NOT NULL,
  `nama_mapel` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id_mapel`, `nama_mapel`) VALUES
(5, ' Pend.Agama islam'),
(6, 'PKN'),
(7, 'Bahasa Indonesia'),
(8, 'Matematika'),
(10, 'IPS Terpadu'),
(11, 'Bahasa Inggris'),
(13, 'Penjaskes'),
(14, 'Angkasa Juara'),
(15, 'IPA Terpadu'),
(17, 'Gasing'),
(18, 'Angkasa cerdas Spritual'),
(19, 'Angkasa can Speak'),
(20, 'Pend.Agama Kristen'),
(21, 'TIK'),
(22, 'Agama Katholik'),
(23, 'Pramuka'),
(24, 'Seni Budaya');

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id_nilai` int(12) NOT NULL,
  `id_siswa` int(12) NOT NULL,
  `id_mapel` int(12) NOT NULL,
  `id_semester` int(12) NOT NULL,
  `nilai_harian` char(30) NOT NULL,
  `nilai_tugas` char(30) NOT NULL,
  `nilai_uts` char(30) NOT NULL,
  `nilai_akhir` char(30) NOT NULL,
  `nilai_rata_rata` char(30) NOT NULL,
  `grade` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id_nilai`, `id_siswa`, `id_mapel`, `id_semester`, `nilai_harian`, `nilai_tugas`, `nilai_uts`, `nilai_akhir`, `nilai_rata_rata`, `grade`) VALUES
(2, 1, 2, 0, '60', '60', '60', '60', '60.00', 'D'),
(4, 1, 1, 0, '70', '70', '80', '90', '77.50', 'C'),
(5, 3, 2, 0, '83', '72', '85', '82', '80.50', 'B'),
(6, 3, 2, 0, '28', '35', '28', '42', '33.25', 'E'),
(7, 3, 2, 0, '12', '12', '12', '12', '12.00', 'E'),
(8, 6, 2, 0, '12', '12', '12', '12', '12.00', 'E'),
(9, 1, 1, 0, '70', '68', '77', '90', '76.25', 'C'),
(10, 9, 5, 0, '70', '70', '80', '80', '75.00', 'C'),
(11, 12, 6, 0, '80', '80', '70', '75', '76.25', 'C'),
(12, 20, 6, 0, '81', '70', '80', '97', '82.00', 'B'),
(13, 16, 5, 0, '83', '81', '69', '76', '77.25', 'C'),
(14, 9, 7, 0, '21', '12', '36', '25', '23.50', 'E'),
(15, 13, 7, 0, '98', '80', '93', '70', '85.25', 'B'),
(16, 29, 8, 0, '70', '75', '80', '77', '75.50', 'C'),
(17, 30, 10, 0, '100', '90', '90', '90', '92.50', 'A'),
(18, 30, 9, 0, '80', '90', '73', '90', '83.25', 'B'),
(19, 73, 11, 0, '70', '80', '80', '90', '80.00', 'B'),
(20, 41, 8, 0, '80', '80', '90', '90', '85.00', 'B'),
(21, 45, 8, 0, '75', '70', '70', '78', '73.25', 'C'),
(22, 113, 11, 0, '75', '70', '80', '83', '77.00', 'C'),
(23, 114, 11, 0, '80', '83', '81', '84', '82.00', 'B'),
(24, 115, 11, 0, '70', '72', '74', '70', '71.50', 'C'),
(25, 129, 15, 0, '80', '82', '82', '85', '82.25', 'B'),
(26, 93, 14, 0, '85', '80', '83', '88', '84.00', 'B'),
(27, 94, 14, 0, '75', '80', '70', '77', '75.50', 'C'),
(28, 95, 14, 0, '60', '70', '75', '80', '71.25', 'C'),
(29, 45, 19, 0, '90', '76', '80', '80', '81.50', 'B'),
(30, 49, 19, 0, '36', '67', '86', '68', '64.25', 'D'),
(31, 54, 19, 2, '68', '87', '77', '88', '80.00', 'B'),
(33, 65, 15, 0, '40', '60', '80', '90', '67.50', 'D'),
(34, 105, 15, 0, '78', '78', '78', '78', '78.00', 'C'),
(35, 149, 15, 0, '70', '80', '70', '90', '77.50', 'C'),
(36, 57, 10, 0, '40', '70', '60', '60', '57.50', 'E'),
(39, 45, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(40, 46, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(41, 47, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(42, 48, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(43, 49, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(44, 50, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(45, 51, 8, 0, '80', '80', '80', '80', '80.00', 'B'),
(46, 52, 8, 0, '70', '70', '70', '70', '70.00', 'C'),
(47, 53, 8, 0, '70', '70', '70', '70', '70.00', 'C'),
(48, 54, 8, 0, '70', '70', '70', '70', '70.00', 'C'),
(49, 55, 8, 0, '70', '70', '70', '70', '70.00', 'C'),
(50, 56, 8, 0, '90', '90', '90', '90', '90.00', 'A'),
(51, 57, 8, 0, '90', '90', '90', '90', '90.00', 'A'),
(52, 58, 8, 0, '90', '90', '90', '90', '90.00', 'A'),
(53, 59, 8, 0, '90', '94', '90', '90', '91.00', 'A'),
(54, 60, 8, 0, '90', '90', '90', '90', '90.00', 'A'),
(55, 61, 8, 0, '87', '90', '90', '90', '89.25', 'B'),
(56, 62, 8, 0, '90', '90', '90', '90', '90.00', 'A'),
(57, 63, 8, 0, '83', '90', '90', '90', '88.25', 'B'),
(59, 65, 8, 0, '90', '78', '67', '89', '81.00', 'B'),
(60, 66, 8, 0, '89', '89', '89', '89', '89.00', 'B'),
(61, 67, 8, 0, '89', '89', '89', '89', '89.00', 'B'),
(62, 68, 8, 0, '86', '86', '86', '64', '80.50', 'B'),
(63, 69, 8, 0, '98', '86', '86', '86', '89.00', 'B'),
(64, 70, 8, 0, '86', '86', '95', '94', '90.25', 'A'),
(65, 71, 8, 0, '74', '86', '97', '98', '88.75', 'B'),
(66, 72, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(67, 73, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(68, 74, 8, 0, '86', '86', '96', '86', '88.50', 'B'),
(69, 75, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(70, 76, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(71, 77, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(72, 78, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(73, 79, 8, 0, '86', '86', '86', '79', '84.25', 'B'),
(74, 80, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(75, 81, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(76, 82, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(77, 83, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(78, 84, 8, 0, '86', '86', '86', '86', '86.00', 'B'),
(79, 45, 15, 0, '80', '80', '70', '85', '78.75', 'C'),
(80, 46, 15, 0, '75', '80', '60', '70', '71.25', 'C'),
(81, 47, 15, 0, '50', '78', '75', '81', '71.00', 'C'),
(82, 48, 15, 0, '80', '80', '50', '90', '75.00', 'C'),
(83, 49, 15, 0, '80', '90', '70', '95', '83.75', 'B'),
(84, 50, 15, 0, '80', '95', '87', '100', '90.50', 'A'),
(85, 85, 15, 0, '80', '85', '90', '85', '85.00', 'B'),
(86, 48, 19, 0, '70', '90', '80', '45', '71.25', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(12) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `waktu` date NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `deskripsi`, `waktu`, `foto`) VALUES
(6, 'Hari pendidikan Nasional', 'lomba', '2025-06-23', '1765331445_pngtree-a-wooden-cross-candles-and-vase-of-flowers-on-rustic-table-image_17336481.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `semester`
--

CREATE TABLE `semester` (
  `id_semester` int(12) NOT NULL,
  `semester` enum('1','2') NOT NULL,
  `id_siswa` int(12) NOT NULL,
  `id_kelas` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semester`
--

INSERT INTO `semester` (`id_semester`, `semester`, `id_siswa`, `id_kelas`) VALUES
(1, '1', 49, 38),
(2, '1', 54, 38);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(12) NOT NULL,
  `nis` char(20) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `id_kelas` int(12) NOT NULL,
  `semester` enum('1','2') NOT NULL,
  `tempat_lahir` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(30) NOT NULL,
  `jenis_kelamin` enum('','Laki-laki','Perempuan') NOT NULL,
  `alamat_siswa` text NOT NULL,
  `fp` text NOT NULL,
  `tahun_ajaran` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_lengkap`, `username`, `password`, `id_kelas`, `semester`, `tempat_lahir`, `tanggal_lahir`, `agama`, `jenis_kelamin`, `alamat_siswa`, `fp`, `tahun_ajaran`) VALUES
(45, '0074218391', 'Maria Yohana Duli', 'MariaDuli', 'MariaDuli321', 40, '1', 'Kupang', '2012-02-14', 'Khatolik', 'Perempuan', 'Desa Oebelo, Kec. Kupang Tengah, Kab. Kupang', '', '2024/2025'),
(46, '0074218392', 'Agustinus', 'Agustinus', 'Agustinus321', 38, '2', 'Kampung Kambaniru', '2025-12-13', 'Islam', 'Laki-laki', 'Kampung Kambaniru, Kec. Kambera, Kab. Sumba Timur', '', '2024/2025'),
(47, '0074218393', 'Darius Niron Ledo', 'Darius', 'Darius321', 38, '1', 'Waingapu', '2012-01-05', 'Kristen', 'Laki-laki', 'Kampung Kambaniru, Kec. Kambera, Kab. Sumba Timur', '', '12321'),
(48, '0074218394', 'Yuliana Sinta Bili', 'Yuliana', 'Yuliana321', 38, '2', 'Ruteng', '2012-07-28', 'Kristen', 'Perempuan', 'Kel. Watu, Kec. Langke Rembong, Kab. Manggarai', '', '2024/2025'),
(49, '0074218395', 'Markus Lopo Lende', 'Markus', 'Markus321', 38, '2', 'Atambua', '2012-04-16', 'Kristen', 'Laki-laki', 'Desa Nain, Kec. Kakuluk Mesak, Kab. Belu', '', '2024/2025'),
(50, '0074218396', 'Siti Rahmawati', 'SitiRahmawati', 'SitiRahmawati321', 38, '2', 'Kupang', '2012-05-02', 'Islam', 'Perempuan', 'Jl. Timor Raya No.10, Kota Kupang', '', '2024'),
(51, '0074218397', 'Yosefina Liku Sani', 'Yosefina', 'Yosefina321', 40, '2', 'Maumere', '2012-08-09', 'Khatolik', 'Perempuan', 'Desa Magepanda, Kab. Sikka', '', '2024/2025'),
(52, '0074218398', 'Petrus Nandi Ledo', 'Petrus', 'Petrus321', 40, '1', 'Bajawa', '2012-06-30', 'Kristen', 'Laki-laki', 'Desa Langa, Kec. Bajawa, Kab. Ngada', '', '2024/2025'),
(53, '0074218399', 'Fransiska Rato Nena', 'Fransiska', 'Fransiska321', 40, '1', 'Larantuka', '2012-10-11', 'Khatolik', 'Perempuan', 'Desa Riang Kemie, Kab. Flores Timur', '', '2024/2025'),
(54, '0074218400', 'Damianus Bire Haki', 'Damianus', 'Damianus321', 40, '2', 'Kefamanu', '2012-12-21', 'Khatolik', 'Laki-laki', 'Kel. Sasi, Kab. TTU', '', '2024/2026'),
(55, '0074218401', 'Rofinus Tame Neno', 'Rofinus', 'Rofinus321', 38, '1', 'Soe', '2012-03-04', 'Kristen', 'Laki-laki', 'Desa Oebaki, Kec. Mollo Utara, Kab. TTS', '', '2026'),
(56, '0074218402', 'Natalia Deli Kaka', 'Natalia', 'Natalia321', 40, '2', 'Kupang', '2012-08-25', 'Kristen', 'Perempuan', 'Kel. Nunbaun Sabu, Kota Kupang', '', '2024/2026'),
(57, '0074218403', 'Ahmad Rizky Nasarudin', 'Ahmad', 'Ahmad321', 41, '2', 'Jakarta', '2012-02-12', 'Islam', 'Laki-laki', 'Jl. Merdeka No.14, Kupang', '', '2024/2025'),
(58, '0074218404', 'Yohanes Ledo Muda', 'Yohanes', 'Yohanes321', 41, '2', 'Ruteng', '2012-06-03', 'Kristen', 'Laki-laki', 'Desa Bangka Ruang, Kab. Manggarai', '', '2024/2025'),
(59, '0074218405', 'Rina Sari Mone', 'RinaSari', 'RinaSari321', 40, '2', 'Waingapu', '2012-04-18', 'Kristen', 'Perempuan', 'Desa Kambajawa, Kab. Sumba Timur', '', '2024/2025'),
(60, '0074218406', 'Yoseph Laka Bani', 'Yoseph', 'Yoseph321', 38, '1', 'Bajawa', '2012-12-05', 'Kristen', 'Laki-laki', 'Desa Watujaji, Kab. Ngada', '', NULL),
(61, '0074218407', 'Benediktus Talo Deta', 'Benediktus', 'Benediktus321', 38, '1', 'Maumere', '2012-03-07', 'Khatolik', 'Laki-laki', 'Desa Egon, Kab. Sikka', '', NULL),
(62, '0074218408', 'Made Andika Sila', 'MadeAndika', 'MadeAndika321', 38, '1', 'Denpasar', '2012-06-14', 'Hindu', 'Laki-laki', 'Banjar Ubung, Denpasar', '', NULL),
(63, '0074218409', 'Maria Selvia Afoan', 'MariaSelvia', 'MariaSelvia321', 38, '1', 'Atambua', '2012-10-19', 'Khatolik', 'Perempuan', 'Kel. Fatubenao, Kab. Belu', '', NULL),
(64, '0074218410', 'Cintya Deta Bani', 'Cintya', 'Cintya321', 38, '1', 'Waingapu', '2012-12-23', 'Kristen', 'Perempuan', 'Desa Prailiu, Kab. Sumba Timur', '', NULL),
(65, '0074218411', 'Kristina Bula Wani', 'Kristina', 'Kristina321', 40, '2', 'Kupang', '2012-01-13', 'Kristen', 'Perempuan', 'Desa Oesao, Kab. Kupang', '', NULL),
(66, '0074218412', 'Alfonsius Dewa Lusi', 'Alfonsius', 'Alfonsius321', 40, '1', 'Ende', '2012-02-27', 'Khatolik', 'Laki-laki', 'Desa Ndona, Kab. Ende', '', NULL),
(67, '0074218413', 'Yohana Nisa Bani', 'YohanaNisa', 'YohanaNisa321', 40, '1', 'Maumere', '2012-03-09', 'Khatolik', 'Perempuan', 'Desa Magepanda, Kab. Sikka', '', NULL),
(68, '0074218414', 'Maria Fani Lopo', 'MariaFani', 'MariaFani321', 40, '1', 'Atambua', '2012-04-18', 'Kristen', 'Perempuan', 'Desa Jenilu, Kab. Belu', '', NULL),
(69, '0074218415', 'Yakobus Lika Muda', 'Yakobus', 'Yakobus321', 40, '1', 'Waingapu', '2012-03-12', 'Kristen', 'Laki-laki', 'Kampung Matawai, Kab. Sumba Timur', '', NULL),
(70, '0074218416', 'Samuel Dewa Sani', 'Samuel', 'Samuel321', 40, '1', 'Kefamanu', '2012-06-04', 'Kristen', 'Laki-laki', 'Desa Oekopa, Kab. TTU', '', NULL),
(71, '0074218417', 'Anastasia Ledo Lani', 'Anastasia', 'Anastasia321', 40, '1', 'Ruteng', '2012-07-15', 'Khatolik', 'Perempuan', 'Desa Poco Likang, Kab. Manggarai', '', NULL),
(72, '0074218418', 'Rofina Deta', 'Rofina', 'Rofina321', 40, '1', 'Larantuka', '2012-08-03', 'Kristen', 'Perempuan', 'Desa Riangbao, Kab. Flores Timur', '', NULL),
(73, '0074218419', 'Jefri Ande Kaka', 'Jefri', 'Jefri321', 40, '1', 'Kupang', '2012-09-08', 'Kristen', 'Laki-laki', 'Kel. Fontein, Kota Kupang', '', NULL),
(74, '0074218420', 'Sulastri Nurhidayah', 'Sulastri', 'Sulastri321', 40, '1', 'Mataram', '2012-10-27', 'Islam', 'Perempuan', 'Jl. Timor Raya, Kupang', '', NULL),
(75, '0074218421', 'Kornelius Ratu Neno', 'Kornelius', 'Kornelius321', 40, '1', 'Maumere', '2012-11-05', 'Khatolik', 'Laki-laki', 'Desa Lela, Kab. Sikka', '', NULL),
(76, '0074218422', 'Melani Talu Haki', 'Melani', 'Melani321', 40, '1', 'Bajawa', '2012-12-29', 'Khatolik', 'Perempuan', 'Desa Wolowona, Kab. Ende', '', NULL),
(77, '0074218423', 'Yohanes Bili Bata', 'YohanesBili', 'YohanesBili321', 40, '1', 'Bajawa', '2012-01-14', 'Kristen', 'Laki-laki', 'Desa Boba, Kab. Ngada', '', NULL),
(78, '0074218424', 'Putu Aditya Manu', 'PutuAditya', 'PutuAditya321', 40, '1', 'Denpasar', '2012-02-11', 'Hindu', 'Laki-laki', 'Banjar Tegal, Denpasar', '', NULL),
(79, '0074218425', 'Dedi Niron Watu', 'DediWatu', 'DediWatu321', 40, '1', 'Kupang', '2012-04-24', 'Kristen', 'Laki-laki', 'Kel. Airnona, Kota Kupang', '', NULL),
(80, '0074218426', 'Felisita Sani Mone', 'Felisita', 'Felisita321', 40, '1', 'Larantuka', '2012-07-16', 'Khatolik', 'Perempuan', 'Desa Riangkaha, Kab. Flores Timur', '', NULL),
(81, '0074218427', 'Ahmad Fikri Ledo', 'AhmadFikri', 'AhmadFikri321', 40, '1', 'Makassar', '2012-07-07', 'Islam', 'Laki-laki', 'Jl. Sam Ratulangi, Kupang', '', NULL),
(82, '0074218428', 'Renata Bulu Hani', 'Renata', 'Renata321', 40, '1', 'Atambua', '2012-09-03', 'Khatolik', 'Perempuan', 'Desa Kabuna, Kab. Belu', '', NULL),
(83, '0074218429', 'Yosef Sani Liku', 'YosefSani', 'YosefSani321', 40, '1', 'Ruteng', '2012-11-01', 'Kristen', 'Laki-laki', 'Desa Poco, Kab. Manggarai', '', NULL),
(84, '0074218430', 'Cintya Deta Bani', 'CintyaBani', 'CintyaBani321', 40, '1', 'Waingapu', '2012-12-23', 'Kristen', 'Perempuan', 'Desa Prailiu, Kab. Sumba Timur', '', NULL),
(85, '0084218431', 'Markus Deta Ledo', 'MarkusDeta', 'MarkusDeta371', 41, '1', 'Ruteng', '2011-01-12', 'Kristen', 'Laki-laki', 'Desa Poco Ranaka, Kab. Manggarai Timur', '', NULL),
(86, '0084218432', 'Yohana Liku Neno', 'YohanaLiku', 'YohanaLiku371', 41, '1', 'Maumere', '2011-02-23', 'Khatolik', 'Perempuan', 'Desa Egon, Kab. Sikka', '', NULL),
(87, '0084218433', 'Alfons Bili Bata', 'AlfonsBili', 'AlfonsBili371', 41, '1', 'Ende', '2011-03-14', 'Khatolik', 'Laki-laki', 'Desa Onekore, Kab. Ende', '', NULL),
(88, '0084218434', 'Darius Neno Lopo', 'DariusNeno', 'DariusNeno371', 41, '1', 'Atambua', '2011-04-26', 'Kristen', 'Laki-laki', 'Kel. Fatubenao, Kab. Belu', '', NULL),
(89, '0084218435', 'Maria Sinta Talo', 'MariaSinta', 'MariaSinta371', 41, '1', 'Kupang', '2011-05-07', 'Khatolik', 'Perempuan', 'Desa Oelamasi, Kab. Kupang', '', NULL),
(90, '0084218436', 'Siti Rahmayani', 'SitiRahmayani', 'SitiRahmayani371', 41, '1', 'Kupang', '2011-06-17', 'Islam', 'Perempuan', 'Jl. Ahmad Yani No.11, Kota Kupang', '', NULL),
(91, '0084218437', 'Yohanes Lopo Ledo', 'YohanesLopo', 'YohanesLopo371', 41, '1', 'Waingapu', '2011-06-28', 'Kristen', 'Laki-laki', 'Desa Kambajawa, Kab. Sumba Timur', '', NULL),
(92, '0084218438', 'Fransiska Dewa Bani', 'FransiskaBani', 'FransiskaBani371', 41, '1', 'Larantuka', '2011-07-09', 'Khatolik', 'Perempuan', 'Desa Riangbao, Kab. Flores Timur', '', NULL),
(93, '0084218439', 'Nofita Wani Deta', 'Nofita', 'Nofita371', 41, '1', 'Bajawa', '2011-08-19', 'Kristen', 'Perempuan', 'Desa Watujaji, Kab. Ngada', '', NULL),
(94, '0084218440', 'Damianus Bata Liku', 'DamianusBata', 'DamianusBata371', 41, '1', 'Ende', '2011-09-30', 'Khatolik', 'Laki-laki', 'Desa Rendo, Kab. Ende', '', NULL),
(95, '0084218441', 'Rofinus Mone Haki', 'RofinusMone', 'RofinusMone371', 41, '1', 'Soe', '2011-10-15', 'Kristen', 'Laki-laki', 'Desa Oebaki, Kab. TTS', '', NULL),
(96, '0084218442', 'Maria Yulita Niron', 'MariaYulita', 'MariaYulita371', 41, '1', 'Maumere', '2011-11-08', 'Khatolik', 'Perempuan', 'Desa Magepanda, Kab. Sikka', '', NULL),
(97, '0084218443', 'Ahmad Nizar Rahman', 'AhmadNizar', 'AhmadNizar371', 41, '1', 'Surabaya', '2011-12-12', 'Islam', 'Laki-laki', 'Jl. Sam Ratulangi, Kota Kupang', '', NULL),
(98, '0084218444', 'Made Suryana Lede', 'MadeSuryana', 'MadeSuryana371', 41, '1', 'Denpasar', '2011-03-09', 'Hindu', 'Laki-laki', 'Banjar Ubung, Denpasar', '', NULL),
(99, '0084218445', 'Maria Bani Kaka', 'MariaBani', 'MariaBani371', 41, '1', 'Kupang', '2011-04-22', 'Khatolik', 'Perempuan', 'Kel. Naikoten I, Kota Kupang', '', NULL),
(100, '0084218446', 'Yuliana Dewa Lani', 'YulianaLani', 'YulianaLani371', 41, '1', 'Atambua', '2011-05-04', 'Kristen', 'Perempuan', 'Desa Jenilu, Kab. Belu', '', NULL),
(101, '0084218447', 'Yakobus Liku Haki', 'YakobusHaki', 'YakobusHaki371', 41, '1', 'Ruteng', '2011-06-06', 'Kristen', 'Laki-laki', 'Desa Poco, Kab. Manggarai', '', NULL),
(102, '0084218448', 'Yosefina Talu Wani', 'YosefinaTalu', 'YosefinaTalu371', 41, '1', 'Ende', '2011-07-10', 'Khatolik', 'Perempuan', 'Desa Ndona, Kab. Ende', '', NULL),
(103, '0084218449', 'Jefri Ratu Bani', 'JefriRatu', 'JefriRatu371', 41, '1', 'Soe', '2011-09-02', 'Kristen', 'Laki-laki', 'Kel. Kuanfatu, Kab. TTS', '', NULL),
(104, '0084218450', 'Rina Melda', 'RinaMelda', 'RinaMelda371', 41, '1', 'Maumere', '2011-09-14', 'Khatolik', 'Perempuan', 'Desa Nita, Kab. Sikka', '', NULL),
(105, '0084218451', 'Melani Duli Neno', 'MelaniDuli', 'MelaniDuli321', 44, '1', 'Kupang', '2011-01-03', 'Kristen', 'Perempuan', 'Desa Oebelo, Kab. Kupang', '', NULL),
(106, '0084218452', 'Agustinus Ledo Mone', 'AgustinusMone', 'AgustinusMone321', 44, '1', 'Sabu', '2011-02-22', 'Kristen', 'Laki-laki', 'Kel. Nunbaun Sabu', '', NULL),
(107, '0084218453', 'Yuliana Ratu Bata', 'YulianaRatu', 'YulianaRatu321', 44, '1', 'Ruteng', '2011-04-09', 'Khatolik', 'Perempuan', 'Desa Bangka Ruang, Kab. Manggarai', '', NULL),
(108, '0084218454', 'Alfonsa Wani Lopo', 'Alfonsa', 'Alfonsa321', 44, '1', 'Atambua', '2011-04-28', 'Khatolik', 'Perempuan', 'Kel. Fatubenao, Kab. Belu', '', NULL),
(109, '0084218455', 'Markus Dewa Bani', 'MarkusBani', 'MarkusBani321', 44, '1', 'Soe', '2011-04-16', 'Kristen', 'Laki-laki', 'Desa Oe’Ekam, Kab. TTS', '', NULL),
(110, '0084218456', 'Maria Belo', 'MariaBelo', 'MariaBelo321', 44, '1', 'Atambua', '2011-06-07', 'Khatolik', 'Perempuan', 'Desa Atapupu, Kab. Belu', '', NULL),
(111, '0084218457', 'Yusuf Alwi Rahman', 'YusufAlwi', 'YusufAlwi321', 44, '1', 'Kupang', '2011-07-01', 'Islam', 'Laki-laki', 'Jl. Timor Raya, Kota Kupang', '', NULL),
(112, '0084218458', 'Frans Lopo Lani', 'FransLani', 'FransLani321', 44, '1', 'Maumere', '2011-08-21', 'Khatolik', 'Laki-laki', 'Desa Magepanda, Kab. Sikka', '', NULL),
(113, '0084218459', 'Yohana Niron Bani', 'YohanaNiron', 'YohanaNiron321', 44, '1', 'Waingapu', '2011-09-12', 'Khatolik', 'Perempuan', 'Desa Kambaniru, Kab. Sumba Timur', '', NULL),
(114, '0084218460', 'Dedi Hali Sani', 'DediHali', 'DediHali321', 44, '1', 'Ende', '2011-10-14', 'Kristen', 'Laki-laki', 'Desa Rendo, Kab. Ende', '', NULL),
(115, '0084218461', 'Kornelia Bani Kaka', 'KorneliaKaka', 'KorneliaKaka321', 44, '1', 'Kupang', '2011-11-05', 'Khatolik', 'Perempuan', 'Kel. Naikoten II, Kota Kupang', '', NULL),
(116, '0084218462', 'Made Antara Lika', 'MadeAntara', 'MadeAntara321', 44, '1', 'Denpasar', '2011-11-22', 'Hindu', 'Laki-laki', 'Banjar Dangin Puri, Denpasar', '', NULL),
(117, '0084218463', 'Ahmad Sani Rauf', 'AhmadRauf', 'AhmadRauf321', 44, '1', 'Makassar', '2011-12-04', 'Islam', 'Laki-laki', 'Jl. El Tari, Kota Kupang', '', NULL),
(118, '0084218464', 'Rofina Deta Wani', 'RofinaWani', 'RofinaWani321', 44, '1', 'Atambua', '2011-01-08', 'Kristen', 'Perempuan', 'Desa Nain, Kab. Belu', '', NULL),
(119, '0084218465', 'Yosef Bata Ledo', 'YosefBata', 'YosefBata321', 44, '1', 'Ruteng', '2011-02-17', 'Khatolik', 'Laki-laki', 'Desa Poco Ranaka, Kab. Manggarai Timur', '', NULL),
(120, '0084218466', 'Natalia Ratu Lani', 'NataliaRatu', 'NataliaRatu321', 44, '1', 'Ende', '2011-04-09', 'Kristen', 'Perempuan', 'Desa Wolowona, Kab. Ende', '', NULL),
(121, '0084218467', 'Stefanus Niron Haki', 'Stefanus', 'Stefanus321', 44, '1', 'Maumere', '2011-05-19', 'Khatolik', 'Laki-laki', 'Desa Egon, Kab. Sikka', '', NULL),
(122, '0084218468', 'Maria Bula', 'MariaBula', 'MariaBula321', 44, '1', 'Kupang', '2011-07-02', 'Khatolik', 'Perempuan', 'Kel. Oebobo, Kota Kupang', '', NULL),
(123, '0084218469', 'Darius Mone', 'DariusMone', 'DariusMone321', 44, '1', 'Kupang', '2011-08-11', 'Kristen', 'Laki-laki', 'Desa Oebelo, Kab. Kupang', '', NULL),
(124, '0084218470', 'Melkianus Lopo Bani', 'Melkianus', 'Melkianus321', 44, '1', 'Atambua', '2011-09-12', 'Khatolik', 'Laki-laki', 'Kel. Fatubenao, Kab. Belu', '', NULL),
(125, '0084218471', 'Yohana Sinta Ledo', 'YohanaSinta', 'YohanaSinta321', 44, '1', 'Maumere', '2011-10-19', 'Khatolik', 'Perempuan', 'Desa Magepanda, Kab. Sikka', '', NULL),
(126, '0084218472', 'Fransiskus Dewa Lani', 'Fransiskus', 'Fransiskus321', 44, '1', 'Ende', '2011-11-22', 'Kristen', 'Laki-laki', 'Desa Onekore, Kab. Ende', '', NULL),
(127, '0084218473', 'Maria Ratu Kaka', 'MariaRatu', 'MariaRatu321', 44, '1', 'Kupang', '2011-12-03', 'Khatolik', 'Perempuan', 'Kel. Oesapa, Kota Kupang', '', NULL),
(128, '0084218474', 'Anton Niron Bata', 'AntonNiron', 'AntonNiron321', 44, '1', 'Soe', '2011-12-28', 'Kristen', 'Laki-laki', 'Desa Oinoni, Kab. TTS', '', NULL),
(129, '0094218471', 'Fransiskus Lopo Bani', 'siswa_fransiskus', 'Fransiskus321', 45, '1', 'Atambua', '2010-01-08', 'Khatolik', 'Laki-laki', 'Desa Jenilu, Kab. Belu', '', NULL),
(130, '0094218472', 'Yohana Ratu Talo', 'siswa_yohana', 'Yohana Talo321', 45, '1', 'kupang', '2010-02-16', 'Kristen', 'Perempuan', 'Kel. Naikoten I, Kota Kupang', '', NULL),
(131, '0094218473', 'Agustinus Liku ', 'siswa_agustinus', 'Agustinus Liku321', 45, '1', 'Ende', '2010-05-09', 'Khatolik', 'Laki-laki', 'Desa Jenilu, Kab. Belu', '', NULL),
(132, '0094218474', 'Markus Bata Lani', 'siswa_markus', 'Markus Bata321', 45, '1', 'Ruteng', '2010-04-22', 'Kristen', 'Laki-laki', 'Desa Poco, Kab. Manggarai', '', NULL),
(133, '0094218475', 'Maria Sinta Wani', 'siswa_maria', 'Maria Wani321', 45, '1', 'Larantuka', '2010-05-03', 'Khatolik', 'Perempuan', 'Desa Riangbao, Kab. Flores Timur', '', NULL),
(134, '0094218476', 'Yusuf Rizal Rahman', 'siswa_yusuf', 'Yusuf Rizal321', 45, '1', 'kupang', '2010-06-12', 'Islam', 'Laki-laki', 'Jl. Timor Raya, Kota Kupang', '', NULL),
(135, '0094218477', 'Natalia Bili Lede', 'siswa_natalia', 'Natalia Lede321', 45, '1', 'Bajawa', '2010-07-25', 'Khatolik', 'Perempuan', 'Desa Langa, Kab. Ngada', '', NULL),
(136, '0094218478', 'Darius Dewa Haki', 'siswa_darius', 'Darius Haki321', 45, '1', 'Soe', '2010-08-14', 'Kristen', 'Laki-laki', 'Desa Oe’Ekam, Kab. TTS', '', NULL),
(137, '0094218479', 'Alfons Ledo Lika', 'siswa_alfons', 'Alfons Lika321', 45, '1', 'Ruteng', '2010-09-21', 'Khatolik', 'Laki-laki', 'Desa Watu, Kab. Manggarai', '', NULL),
(138, '0094218480', 'Rina Melani Duli', 'siswa_rina', 'Rina Duli321', 45, '1', 'kupang', '2010-10-03', 'Khatolik', 'Perempuan', 'Desa Oebelo, Kab. Kupang', '', NULL),
(139, '0094218481', 'Yohanes Ratu Sani', 'siswa_yohanes', 'Yohanes Sani321', 45, '1', 'Ende', '2010-09-09', 'Kristen', 'Laki-laki', 'Desa Wolowona, Kab. Ende', '', NULL),
(140, '0094218482', 'Sulastri Indah Rahma', 'siswa_sulastri', 'Sulastri Rahma321', 45, '1', 'Mataram', '2010-09-22', 'Islam', 'Perempuan', 'Jl. Ahmad Yani, Kota Kupang', '', NULL),
(141, '0094218483', 'Made Yoga Sani', 'siswa_made', 'Made Yoga321', 45, '1', 'Bali', '2010-12-03', 'Hindu', 'Laki-laki', 'Banjar Dangin Puri, Denpasar', '', NULL),
(142, '0094218484', 'Yohanes Lika Mone', 'siswa_yohanes', 'Yohanes Mone321', 45, '1', 'Atambua', '2010-01-11', 'Kristen', 'Laki-laki', 'Desa Fatubenao, Kab. Belu', '', NULL),
(143, '0094218485', 'Felisita Hali Lani', 'siswa_felisita', 'Felisita Lani321', 45, '1', 'Maumere', '2010-02-06', 'Khatolik', 'Perempuan', 'Desa Egon, Kab. Sikka', '', NULL),
(144, '0094218486', 'Yuni Dewa Neno', 'siswa_yuni', 'Yuni Neno321', 45, '1', 'kupang', '2010-03-27', 'Kristen', 'Perempuan', 'Kel. Penfui', '', NULL),
(145, '0094218487', 'Evyta Taruklinggi', 'siswa_evyta', 'Evyta321', 45, '1', 'kupang', '2010-09-21', 'Kristen', 'Perempuan', 'Kel. Penfui', '', NULL),
(146, '0094218488', 'Ningsi Humau', 'siswa_ningsi', 'Ningsi321', 45, '1', 'kupang', '2010-07-24', 'Kristen', 'Perempuan', 'Desa. Baumata', '', NULL),
(147, '0094218489', 'Natanael Ataupah', 'siswa_natanael', 'Natanael321', 45, '1', 'Bajawa', '2010-09-18', 'Khatolik', 'Laki-laki', 'Kel. Penfui', '', NULL),
(148, '0094218490', 'Vebiana Imaculata Aziz Belo', 'siswa_vebiana', 'Vebiana321', 45, '1', 'kupang', '2010-02-28', 'Khatolik', 'Perempuan', 'Kel. Penfui', '', NULL),
(149, '0094218491', 'Yolanda Fernandes', 'siswa_yolanda', 'Yolanda371', 46, '1', 'Atambua', '2010-09-21', 'Khatolik', 'Perempuan', 'Kel.Penfui', '', NULL),
(150, '0094218492', 'Baret Boimata', 'siswa_baret', 'Baret371', 46, '1', 'kupang', '2010-02-13', 'Kristen', 'Laki-laki', 'Desa. Baun Amarasi', '', NULL),
(151, '0094218493', 'Delon Letoati', 'siswa_delon', 'Delon371', 46, '1', 'Belu', '2010-03-09', 'Khatolik', 'Laki-laki', 'Kel. Liliba', '', NULL),
(152, '0094218494', 'Nelson Batmalo', 'siswa_nelson', 'Nelson371', 46, '1', 'Alor', '2010-04-21', 'Kristen', 'Laki-laki', 'Kel.Naimata', '', NULL),
(153, '0094218495', 'Priska Yanti', 'siswa_priska', 'Priska', 46, '1', 'Malaka', '2010-05-14', 'Khatolik', 'Perempuan', 'Kel.Oebufu', '', NULL),
(154, '0094218496', 'Riski Humau', 'siswa_riski', 'Riski371', 46, '1', 'kupang', '2010-06-26', 'Kristen', 'Laki-laki', 'Desa. Baumata', '', NULL),
(155, '0094218497', 'Anisa Ramadhani', 'siswa_anisa', 'Anisa371', 46, '1', 'Makassar', '2010-10-10', 'Islam', 'Perempuan', 'Jl. El Tari, Kota Kupang', '', NULL),
(156, '0094218498', 'I Nyoman Putu Catur', 'siswa_nyoman', 'Nyoman', 46, '1', 'Bali', '2010-07-23', 'Hindu', 'Laki-laki', 'Kel.Oebobo kota Kupang', '', NULL),
(157, '0094218499', 'Cindy Goris', 'siswa_cindy', 'Cindy371', 46, '1', 'Bajawa', '2010-08-02', 'Khatolik', 'Perempuan', 'Kel.Oebufu Kota Kupang', '', NULL),
(158, '0094218500', 'Gracia Moris', 'siswa_gracia', 'Gracia371', 46, '1', 'Atambua', '2010-09-15', 'Khatolik', 'Perempuan', 'Kel. penfui Kupang Ntt', '', NULL),
(159, '0094218501', 'Fandy Modjo', 'siswa_fandy', 'Fandy371', 46, '1', 'Sabu', '2010-10-09', 'Kristen', 'Laki-laki', 'Kel. Penfui Kupang Ntt', '', NULL),
(160, '0094218502', 'Nanda Ximenes', 'siswa_nanda', 'Nanda371', 46, '1', 'Belu', '2010-09-05', 'Khatolik', 'Perempuan', 'Kec. Kelapa lima', '', NULL),
(161, '0094218503', 'Aldo Moris', 'siswa_aldo', 'Aldo', 46, '1', 'Atambua', '2010-09-18', 'Khatolik', 'Laki-laki', 'Kel. Penfui Kupang Ntt', '', NULL),
(162, '0094218504', 'Yani Neno', 'siswa_yani', 'Yani', 46, '1', 'Soe', '2010-12-24', 'Kristen', 'Perempuan', 'Kel. Naimata ', '', NULL),
(163, '0094218505', 'Bernadiana Igelah', 'siswa_bernadiana', 'Bernadiana321', 46, '1', 'Manggarai', '2010-01-03', 'Khatolik', 'Perempuan', 'Kel.Penfui', '', NULL),
(164, '0094218506', 'Theresia Kapitan', 'siswa_theresia', 'Theresia371', 46, '1', 'Kefamanu', '2010-02-19', 'Khatolik', 'Perempuan', 'Desa.Baumata', '', NULL),
(165, '0094218507', 'Vicky Hairmo', 'siswa_vicky', 'Vicky371', 46, '1', 'Alor', '2010-10-22', 'Kristen', 'Laki-laki', 'Kel. Nasipanaf', '', NULL),
(166, '0094218508', 'Khansa Aisyah', 'siswa_khansa', 'Khansa371', 46, '1', 'Surabaya', '2010-07-04', 'Islam', 'Perempuan', 'Kel. Penfui', '', NULL),
(167, '0094218509', 'Putu Made', 'siswa_putu', 'Putu', 46, '1', 'Bali', '2010-07-13', 'Hindu', 'Perempuan', 'Kel.Nasipanaf', '', NULL),
(168, '0094218510', 'Rian Pari', 'siswa_rian', 'Rian', 46, '1', 'Maumere', '2010-11-28', 'Khatolik', 'Laki-laki', 'Kec. Kelapa lima', '', NULL),
(169, '20', 'asdasd', '38', '1', 0, '1', 'asd', '2025-12-15', 'Islam', 'Laki-laki', 'sad', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `siswa_kelas`
--

CREATE TABLE `siswa_kelas` (
  `id_siswa_kelas` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `tahun_ajaran` varchar(15) NOT NULL,
  `semester` enum('1','2') NOT NULL,
  `status` enum('aktif','selesai') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_kelas`
--

INSERT INTO `siswa_kelas` (`id_siswa_kelas`, `id_siswa`, `id_kelas`, `tahun_ajaran`, `semester`, `status`, `created_at`) VALUES
(1, 45, 40, '2024/2025', '1', 'aktif', '2025-12-08 22:13:25'),
(2, 46, 38, '', '2', 'aktif', '2025-12-08 22:16:14'),
(3, 47, 38, '12321', '1', 'aktif', '2025-12-08 22:16:30'),
(4, 48, 38, '2024/2025', '2', 'aktif', '2025-12-08 22:17:31'),
(5, 49, 38, '2024/2025', '2', 'aktif', '2025-12-08 22:18:04'),
(6, 50, 38, '2024', '2', 'aktif', '2025-12-08 22:21:04'),
(7, 51, 40, '2024/2025', '2', 'aktif', '2025-12-08 23:07:24'),
(8, 52, 40, '2024/2025', '2', 'selesai', '2025-12-08 23:11:42'),
(9, 52, 40, '2024/2025', '1', 'aktif', '2025-12-08 23:14:24'),
(10, 52, 40, '2024/2025', '1', 'aktif', '2025-12-08 23:14:24'),
(11, 53, 40, '2024/2025', '1', 'aktif', '2025-12-08 23:15:20'),
(12, 53, 40, '2024/2025', '1', 'aktif', '2025-12-08 23:15:20'),
(13, 54, 40, '2024/2026', '2', 'aktif', '2025-12-09 19:55:21'),
(14, 55, 38, '2026', '1', 'aktif', '2025-12-09 19:55:38'),
(15, 56, 40, '2024/2026', '2', 'aktif', '2025-12-09 19:56:00'),
(16, 57, 41, '2024/2025', '2', 'aktif', '2025-12-09 19:56:22'),
(17, 58, 41, '2024/2025', '2', 'aktif', '2025-12-09 20:36:37'),
(18, 58, 41, '2024/2025', '2', 'aktif', '2025-12-09 20:36:37'),
(19, 59, 40, '2024/2025', '2', 'aktif', '2025-12-09 20:42:24'),
(20, 169, 38, '', '1', 'aktif', '2025-12-09 23:12:04');

-- --------------------------------------------------------

--
-- Table structure for table `wali_kelas`
--

CREATE TABLE `wali_kelas` (
  `id_wali_kelas` int(12) NOT NULL,
  `id_guru` int(12) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `nip` char(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL,
  `id_kelas` int(12) NOT NULL,
  `fp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wali_kelas`
--

INSERT INTO `wali_kelas` (`id_wali_kelas`, `id_guru`, `nama_lengkap`, `nip`, `username`, `password`, `id_kelas`, `fp`) VALUES
(12, 10, 'Elisabet Novi Sugi, S.Pd', '199311172023212036', 'hanawali', 'Walkel2b', 10, '6853bea416ddb.png'),
(18, 13, 'kevin bui', '3139213283298', 'kevin33', 'Kevin12345', 18, '6865204b19b66.png'),
(23, 18, 'Dani', '1234952', 'Walikelas8c', 'Walikelas8c', 26, '6908c65117e09.png'),
(24, 25, 'Setyawati.M Nomleni, Sp.d', '2739479983', 'WalikelasVIIA', 'Setyawati123', 33, '691299ddb6fb4.png'),
(25, 33, 'Adriani Kase, S.pd', '19997324347', 'WalikelasVIIB', 'Adriani Kase123', 34, '69129a3bac004.png'),
(34, 26, 'Orpa Selviana Ndii, S.pd', '1927364839394', 'Walikelas7A', 'OrpaNdii123', 38, '6923d0474cf44.png'),
(35, 37, 'Kirenius Male Here, S.sn', '198765432879', 'Walikelas7B', 'Kirenius321', 40, '6913e144b45ca.png'),
(36, 28, 'Lordovikus Lango Lengari, S.Fil', '2093847566', 'Walikelas8A', 'Lordovikus123', 41, '6913e17c46eb6.png'),
(37, 33, 'Adriani Kase, S.pd', '19997324347', 'Walikelas8B', 'Adriani Kase123', 44, '6913e71697a82.png'),
(38, 36, 'Marthen Lot Bani, S.pd', '198728467939', 'Walikelas9A', 'Marthen123', 45, '6913e7626db93.png'),
(39, 25, 'Setyawati.M Nomleni, Sp.d', '2739479983', 'Walikelas9B', 'Setyawati123', 46, '6913e862801a1.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`);

--
-- Indexes for table `guru_kelas`
--
ALTER TABLE `guru_kelas`
  ADD PRIMARY KEY (`id_guru_kelas`);

--
-- Indexes for table `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD PRIMARY KEY (`id_guru`,`id_mapel`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `jadwal_kbm`
--
ALTER TABLE `jadwal_kbm`
  ADD PRIMARY KEY (`id_jadwal_kbm`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  ADD PRIMARY KEY (`id_kepala_sekolah`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id_nilai`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indexes for table `semester`
--
ALTER TABLE `semester`
  ADD PRIMARY KEY (`id_semester`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`);

--
-- Indexes for table `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  ADD PRIMARY KEY (`id_siswa_kelas`);

--
-- Indexes for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD PRIMARY KEY (`id_wali_kelas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=362;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id_berita` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `guru_kelas`
--
ALTER TABLE `guru_kelas`
  MODIFY `id_guru_kelas` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `jadwal_kbm`
--
ALTER TABLE `jadwal_kbm`
  MODIFY `id_jadwal_kbm` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  MODIFY `id_kepala_sekolah` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id_nilai` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `semester`
--
ALTER TABLE `semester`
  MODIFY `id_semester` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  MODIFY `id_siswa_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  MODIFY `id_wali_kelas` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD CONSTRAINT `guru_mapel_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  ADD CONSTRAINT `guru_mapel_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
