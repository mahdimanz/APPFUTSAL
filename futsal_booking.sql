-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 15.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `futsal_booking`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_user` varchar(50) NOT NULL,
  `lapangan_id` int(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status_booking` enum('approve','belum approve','selesai') DEFAULT NULL,
  `status_bayar` enum('sudah bayar','belum bayar') NOT NULL,
  `total_harga` decimal(50,0) DEFAULT NULL,
  `metode_bayar` varchar(30) DEFAULT NULL,
  `bukti_bayar` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id`, `user_id`, `nama_user`, `lapangan_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `status_booking`, `status_bayar`, `total_harga`, `metode_bayar`, `bukti_bayar`) VALUES
(1, NULL, '', NULL, '2025-12-16', '11:00:00', '13:00:00', '', '', 0, 'Transfer', NULL),
(18, 2, 'HAFIDZ ABDUL RAFIF', 10, '2025-12-30', '08:00:00', '10:00:00', 'approve', 'sudah bayar', 40000, NULL, NULL),
(19, 9, 'ABRAHAM ALBARA WIGUNA', 11, '2025-12-30', '12:00:00', '17:00:00', 'approve', 'sudah bayar', 100000, NULL, 'BUKTI-19-1767112053.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id` int(11) NOT NULL,
  `nama_lapangan` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `harga_per_jam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id`, `nama_lapangan`, `harga`, `foto`, `harga_per_jam`) VALUES
(10, 'LAPANGAN A', 20000, '1765814507_LAPANGAN A.jpeg', 0),
(11, 'LAPANGAN B', 10000, '1765814523_LAPANGAN B.jpeg', 0),
(12, 'LAPANGAN C', 10000, '1765814540_LAPANGAN C.jpeg', 0),
(13, 'LAPANGAN D', 10000, '1765814584_LAPANGAN D.jpeg', 0),
(14, 'LAPANGAN E', 10000, 'LAPANGAN E.jfif', 0),
(15, 'LAPANGAN F', 10000, 'LAPANGAN F.jpeg', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'LUKMAN MAHDI', 'adminfutsaloke@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'admin'),
(2, 'HAFIDZ ABDUL RAFIF', 'hafidzabdul@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'user'),
(9, 'ABRAHAM ALBARA WIGUNA', 'abraham123@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_lapangan` (`lapangan_id`);

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_lapangan` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
