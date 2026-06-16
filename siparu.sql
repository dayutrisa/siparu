-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2024 at 04:37 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siparu`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `kegiatan` varchar(100) NOT NULL,
  `waktu_peminjaman` datetime NOT NULL,
  `waktu_selesai` datetime NOT NULL,
  `status` varchar(20) NOT NULL,
  `surat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `user_id`, `id_ruangan`, `kegiatan`, `waktu_peminjaman`, `waktu_selesai`, `status`, `surat`) VALUES
(30, '2208561034', 1, 'Invention', '2024-06-09 23:16:00', '2024-06-11 23:16:00', 'Disetujui', 0),
(31, '2208561034', 1, 'Rapat Keungan', '2024-06-17 23:19:00', '2024-06-20 23:19:00', 'Disetujui', 0),
(32, '2208561034', 10, 'Rapat BEM', '2024-06-24 23:20:00', '2024-06-25 23:20:00', 'Disetujui', 0),
(33, '2208561034', 10, 'Invasi', '2024-07-01 23:20:00', '2024-07-02 23:20:00', 'Disetujui', 0),
(34, '2208561034', 1, 'Olimpiade', '2024-07-05 23:21:00', '2024-07-06 23:21:00', 'Sedang Diajukan', 0),
(35, '2208561034', 1, 'SNBT', '2024-07-08 23:21:00', '2024-07-11 23:21:00', 'Disetujui', 0),
(36, '2208561034', 1, 'Lomba BEM', '2024-07-07 08:00:00', '2024-07-09 08:00:00', 'Belum Disetujui', 0),
(37, '2208561034', 1, 'Invasii', '2024-07-08 10:26:00', '2024-07-11 10:26:00', 'Disetujui', 0);

-- --------------------------------------------------------

--
-- Table structure for table `regulasi`
--

CREATE TABLE `regulasi` (
  `id_regulasi` int(11) NOT NULL,
  `judul` text NOT NULL,
  `isi_regulasi` text NOT NULL,
  `user_id` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `regulasi`
--

INSERT INTO `regulasi` (`id_regulasi`, `judul`, `isi_regulasi`, `user_id`) VALUES
(2, 'Kebersihan', 'Kebersihan adalah milik bersama', '123456'),
(3, 'Peminjaman', 'Peminjaman untuk ini ya', '123456'),
(4, 'Peminjaman', 'Peminjmana hanya dilakukan oleh lembaga mahasiswa', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL,
  `nomor_ruangan` varchar(10) NOT NULL,
  `nama_gedung` varchar(50) NOT NULL,
  `alamat_gedung` text NOT NULL,
  `kapasitas` varchar(10) NOT NULL,
  `fasilitas` text NOT NULL,
  `user_id` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nomor_ruangan`, `nama_gedung`, `alamat_gedung`, `kapasitas`, `fasilitas`, `user_id`) VALUES
(1, '1.1', 'BJ', 'Jalan Informatika No.10', '500', 'AC, Kursi, Papan', '123456'),
(10, '1.2', 'BG', 'Jalan Sandi', '80', 'TV', '123456'),
(12, '1.3', 'BD', 'Jalan Infor', '90', 'Proyektor', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `surat`
--

CREATE TABLE `surat` (
  `id_surat` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surat`
--

INSERT INTO `surat` (`id_surat`, `id_pengajuan`, `nama_file`, `path_file`) VALUES
(11, 30, 'Surat_Pengajuan_30.pdf', '../surat/Surat_Pengajuan_30.pdf'),
(12, 33, 'Surat_Pengajuan_33.pdf', '../surat/Surat_Pengajuan_33.pdf'),
(13, 32, 'Surat_Pengajuan_32.pdf', '../surat/Surat_Pengajuan_32.pdf'),
(14, 31, 'Surat_Pengajuan_31.pdf', '../surat/Surat_Pengajuan_31.pdf'),
(15, 35, 'Surat_Pengajuan_35.pdf', '../surat/Surat_Pengajuan_35.pdf'),
(16, 37, 'Surat_Pengajuan_37.pdf', '../surat/Surat_Pengajuan_37.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `prodi` varchar(255) DEFAULT NULL,
  `fakultas` varchar(255) DEFAULT NULL,
  `password` char(32) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `email`, `telepon`, `prodi`, `fakultas`, `password`, `role`) VALUES
('100', 'Yaniii', 'yaniti@gmail.com', '085678901', 'Informatika', 'Kedokteran', 'd9b1d7db4cd6e70935368a1efb10e377', 'mahasiswa'),
('123456', 'Operator Univ', 'univ@example.com', '08123456789', NULL, 'Fakultas Teknik', 'f4a68b40a58dba93d7da829e2ba0b87b', 'univ'),
('123457', 'Operator Prodi', 'prodi@example.com', '08123456787', 'Teknik Informatika', 'Fakultas Teknik', '8da872bac81f1bdf9f5870212793e96e', 'prodi'),
('200', 'uni', 'uni@gmail.com', '086756', 'Informatika', 'MIPA', '81dc9bdb52d04dc20036dbd8313ed055', 'mahasiswa'),
('2208561034', 'Mahasiswa', 'mahasiswa@example.com', '08123456786', 'Informatika', 'Fakultas Teknik', 'f049081ecbb51d0d217084ee6e12009e', 'mahasiswa'),
('2208561089', 'Anisa', 'anisa@gmail.com', '085737362748', 'Informatika', 'Kedokteran', '202cb962ac59075b964b07152d234b70', 'mahasiswa'),
('678910', 'Operator Fakultas', 'fakultas@example.com', '08123456788', NULL, 'Fakultas Ekonomi', '77cabbc319f96213a2f83e37b6e3e3c8', 'fakultas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD KEY `id_ruangan` (`id_ruangan`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `regulasi`
--
ALTER TABLE `regulasi`
  ADD PRIMARY KEY (`id_regulasi`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id_surat`),
  ADD KEY `id_pengajuan` (`id_pengajuan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `regulasi`
--
ALTER TABLE `regulasi`
  MODIFY `id_regulasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `surat`
--
ALTER TABLE `surat`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD CONSTRAINT `pengajuan_ibfk_1` FOREIGN KEY (`id_ruangan`) REFERENCES `ruangan` (`id_ruangan`),
  ADD CONSTRAINT `pengajuan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `regulasi`
--
ALTER TABLE `regulasi`
  ADD CONSTRAINT `regulasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD CONSTRAINT `ruangan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `surat_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan` (`id_pengajuan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
