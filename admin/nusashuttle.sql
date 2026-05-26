-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Bulan Mei 2026 pada 13.50
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nusashuttle`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('superadmin','admin','operator') DEFAULT 'admin',
  `foto` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `phone`, `password`, `level`, `foto`, `last_login`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@nusashuttle.id', '081200000001', '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'superadmin', NULL, '2026-05-07 17:08:17', 1, '2026-05-07 16:03:34', '2026-05-07 17:08:17'),
(2, 'Admin NusaShuttle', 'admin@nusashuttle.id', '081234567890', '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'admin', NULL, '2026-05-07 16:35:49', 1, '2026-05-07 16:03:34', '2026-05-07 16:35:49'),
(3, 'Operator Jawa', 'operator@nusashuttle.id', '081200000003', '$2y$10$w5e7zLNTcg6oUFN8BGcPEexg8r4wMKc4BCU5F5QTfrRJqmpwKKPHq', 'operator', NULL, NULL, 1, '2026-05-07 16:03:34', '2026-05-07 16:03:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `armada`
--

CREATE TABLE `armada` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` enum('Reguler','Eksekutif','VIP') DEFAULT 'Eksekutif',
  `kapasitas` int(11) DEFAULT 20,
  `fasilitas` varchar(255) DEFAULT NULL COMMENT 'Dipisah koma: AC,WiFi,Reclining,Snack,Toilet',
  `plat_nomor` varchar(20) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `armada`
--

INSERT INTO `armada` (`id`, `kode`, `nama`, `kelas`, `kapasitas`, `fasilitas`, `plat_nomor`, `aktif`) VALUES
(1, 'NS-REG-01', 'Nusa Reguler 01', 'Reguler', 20, 'AC', 'W 1001 NS', 1),
(2, 'NS-REG-02', 'Nusa Reguler 02', 'Reguler', 20, 'AC', 'W 1002 NS', 1),
(3, 'NS-REG-03', 'Nusa Reguler 03', 'Reguler', 20, 'AC', 'W 1003 NS', 1),
(4, 'NS-REG-04', 'Nusa Reguler 04', 'Reguler', 20, 'AC', 'W 1004 NS', 1),
(5, 'NS-EXE-01', 'Nusa Eksekutif 01', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2001 NS', 1),
(6, 'NS-EXE-02', 'Nusa Eksekutif 02', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2002 NS', 1),
(7, 'NS-EXE-03', 'Nusa Eksekutif 03', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2003 NS', 1),
(8, 'NS-EXE-04', 'Nusa Eksekutif 04', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2004 NS', 1),
(9, 'NS-EXE-05', 'Nusa Eksekutif 05', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2005 NS', 1),
(10, 'NS-EXE-06', 'Nusa Eksekutif 06', 'Eksekutif', 20, 'AC,WiFi,Reclining', 'W 2006 NS', 1),
(11, 'NS-VIP-01', 'Nusa VIP 01', 'VIP', 16, 'AC,WiFi,Reclining,Snack', 'W 3001 NS', 1),
(12, 'NS-VIP-02', 'Nusa VIP 02', 'VIP', 16, 'AC,WiFi,Reclining,Snack', 'W 3002 NS', 1),
(13, 'NS-VIP-03', 'Nusa VIP 03', 'VIP', 16, 'AC,WiFi,Reclining,Snack,Toilet', 'W 3003 NS', 1),
(14, 'NS-VIP-04', 'Nusa VIP 04', 'VIP', 16, 'AC,WiFi,Reclining,Snack,Toilet', 'W 3004 NS', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pemesanan`
--

CREATE TABLE `detail_pemesanan` (
  `id` int(11) NOT NULL,
  `pemesanan_id` int(11) NOT NULL,
  `nomor_kursi` varchar(5) NOT NULL,
  `harga_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_pemesanan`
--

INSERT INTO `detail_pemesanan` (`id`, `pemesanan_id`, `nomor_kursi`, `harga_satuan`) VALUES
(1, 1, 'A1', 90000),
(2, 1, 'A2', 90000),
(3, 1, 'B1', 90000),
(4, 1, 'B2', 90000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `armada_id` int(11) NOT NULL,
  `kota_asal_id` int(11) NOT NULL,
  `kota_tujuan_id` int(11) NOT NULL,
  `jam_berangkat` time NOT NULL,
  `jam_tiba` time NOT NULL,
  `harga` int(11) NOT NULL COMMENT 'Harga dalam Rupiah',
  `hari_operasi` varchar(70) DEFAULT 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
  `aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `armada_id`, `kota_asal_id`, `kota_tujuan_id`, `jam_berangkat`, `jam_tiba`, `harga`, `hari_operasi`, `aktif`) VALUES
(1, 5, 1, 7, '05:00:00', '08:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(2, 6, 1, 7, '07:30:00', '10:30:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(3, 7, 1, 7, '10:00:00', '13:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(4, 8, 1, 7, '14:00:00', '17:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(5, 11, 1, 7, '19:00:00', '22:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(6, 5, 7, 1, '06:00:00', '09:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(7, 6, 7, 1, '09:00:00', '12:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(8, 7, 7, 1, '13:00:00', '16:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(9, 8, 7, 1, '16:00:00', '19:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(10, 12, 7, 1, '20:00:00', '23:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(11, 1, 31, 32, '05:30:00', '08:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(12, 2, 31, 32, '08:00:00', '10:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(13, 5, 31, 32, '11:00:00', '13:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(14, 6, 31, 32, '14:00:00', '16:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(15, 9, 31, 32, '17:00:00', '19:30:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(16, 11, 31, 32, '20:00:00', '22:30:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(17, 1, 32, 31, '06:00:00', '08:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(18, 2, 32, 31, '09:00:00', '11:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(19, 5, 32, 31, '12:00:00', '14:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(20, 6, 32, 31, '15:00:00', '17:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(21, 10, 32, 31, '18:00:00', '20:30:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(22, 3, 16, 28, '05:00:00', '07:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(23, 5, 16, 28, '08:00:00', '10:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(24, 6, 16, 28, '11:00:00', '13:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(25, 7, 16, 28, '14:00:00', '16:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(26, 9, 16, 28, '17:00:00', '19:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(27, 12, 16, 28, '20:00:00', '22:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(28, 3, 28, 16, '06:00:00', '08:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(29, 5, 28, 16, '09:00:00', '11:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(30, 6, 28, 16, '12:00:00', '14:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(31, 7, 28, 16, '15:00:00', '17:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(32, 10, 28, 16, '18:00:00', '20:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(33, 1, 17, 28, '06:00:00', '07:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(34, 2, 17, 28, '09:00:00', '10:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(35, 3, 17, 28, '12:00:00', '13:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(36, 5, 17, 28, '15:00:00', '16:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(37, 6, 17, 28, '18:00:00', '19:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(38, 1, 28, 17, '07:00:00', '08:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(39, 2, 28, 17, '10:00:00', '11:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(40, 3, 28, 17, '13:00:00', '14:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(41, 5, 28, 17, '16:00:00', '17:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(42, 6, 28, 17, '19:00:00', '20:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(43, 5, 31, 36, '05:00:00', '11:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(44, 6, 31, 36, '09:00:00', '15:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(45, 7, 31, 36, '13:00:00', '19:00:00', 155000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(46, 11, 31, 36, '19:00:00', '01:00:00', 180000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(47, 5, 36, 31, '06:00:00', '12:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(48, 6, 36, 31, '10:00:00', '16:00:00', 150000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(49, 7, 36, 31, '14:00:00', '20:00:00', 155000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(50, 12, 36, 31, '20:00:00', '02:00:00', 180000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(51, 2, 7, 9, '06:00:00', '09:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(52, 3, 7, 9, '10:00:00', '13:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(53, 5, 7, 9, '14:00:00', '17:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(54, 6, 7, 9, '18:00:00', '21:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(55, 2, 9, 7, '07:00:00', '10:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(56, 3, 9, 7, '11:00:00', '14:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(57, 5, 9, 7, '15:00:00', '18:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(58, 6, 9, 7, '19:00:00', '22:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(59, 1, 1, 8, '06:00:00', '07:30:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(60, 2, 1, 8, '09:00:00', '10:30:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(61, 3, 1, 8, '12:00:00', '13:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(62, 5, 1, 8, '15:00:00', '16:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(63, 6, 1, 8, '18:00:00', '19:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(64, 1, 8, 1, '06:30:00', '08:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(65, 2, 8, 1, '09:30:00', '11:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(66, 3, 8, 1, '12:30:00', '14:00:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(67, 5, 8, 1, '15:30:00', '17:00:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(68, 6, 8, 1, '18:30:00', '20:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(69, 6, 31, 16, '05:00:00', '10:00:00', 175000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(70, 7, 31, 16, '09:00:00', '14:00:00', 175000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(71, 8, 31, 16, '13:00:00', '18:00:00', 180000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(72, 11, 31, 16, '18:00:00', '23:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(73, 6, 16, 31, '06:00:00', '11:00:00', 175000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(74, 7, 16, 31, '10:00:00', '15:00:00', 175000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(75, 8, 16, 31, '14:00:00', '19:00:00', 180000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(76, 12, 16, 31, '19:00:00', '00:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(77, 7, 28, 7, '05:00:00', '12:00:00', 220000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(78, 8, 28, 7, '10:00:00', '17:00:00', 220000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(79, 11, 28, 7, '15:00:00', '22:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(80, 13, 28, 7, '20:00:00', '03:00:00', 280000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(81, 7, 7, 28, '06:00:00', '13:00:00', 220000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(82, 8, 7, 28, '11:00:00', '18:00:00', 220000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(83, 11, 7, 28, '16:00:00', '23:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(84, 14, 7, 28, '21:00:00', '04:00:00', 280000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(85, 7, 1, 16, '05:00:00', '12:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(86, 8, 1, 16, '10:00:00', '17:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(87, 9, 1, 16, '15:00:00', '22:00:00', 210000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(88, 12, 1, 16, '20:00:00', '03:00:00', 240000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(89, 7, 16, 1, '06:00:00', '13:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(90, 8, 16, 1, '11:00:00', '18:00:00', 200000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(91, 9, 16, 1, '16:00:00', '23:00:00', 210000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(92, 13, 16, 1, '21:00:00', '04:00:00', 240000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(93, 1, 32, 33, '07:00:00', '08:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(94, 2, 32, 33, '10:00:00', '11:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(95, 3, 32, 33, '13:00:00', '14:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(96, 5, 32, 33, '16:00:00', '17:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(97, 1, 33, 32, '08:00:00', '09:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(98, 2, 33, 32, '11:00:00', '12:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(99, 3, 33, 32, '14:00:00', '15:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(100, 5, 33, 32, '17:00:00', '18:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(101, 2, 31, 34, '06:00:00', '09:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(102, 3, 31, 34, '10:00:00', '13:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(103, 5, 31, 34, '14:00:00', '17:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(104, 6, 31, 34, '18:00:00', '21:00:00', 105000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(105, 2, 34, 31, '07:00:00', '10:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(106, 3, 34, 31, '11:00:00', '14:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(107, 5, 34, 31, '15:00:00', '18:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(108, 6, 34, 31, '19:00:00', '22:00:00', 105000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(109, 8, 1, 28, '05:00:00', '14:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(110, 9, 1, 28, '11:00:00', '20:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(111, 11, 1, 28, '17:00:00', '02:00:00', 280000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(112, 13, 1, 28, '21:00:00', '06:00:00', 300000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(113, 8, 28, 1, '06:00:00', '15:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(114, 9, 28, 1, '12:00:00', '21:00:00', 250000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(115, 11, 28, 1, '18:00:00', '03:00:00', 280000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(116, 14, 28, 1, '22:00:00', '07:00:00', 300000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(117, 2, 7, 10, '06:00:00', '09:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(118, 3, 7, 10, '10:00:00', '13:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(119, 5, 7, 10, '14:00:00', '17:00:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(120, 6, 7, 10, '18:00:00', '21:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(121, 2, 10, 7, '07:00:00', '10:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(122, 3, 10, 7, '11:00:00', '14:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(123, 5, 10, 7, '15:00:00', '18:00:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(124, 6, 10, 7, '19:00:00', '22:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(125, 3, 31, 35, '06:00:00', '10:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(126, 5, 31, 35, '11:00:00', '15:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(127, 6, 31, 35, '16:00:00', '20:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(128, 3, 35, 31, '07:00:00', '11:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(129, 5, 35, 31, '12:00:00', '16:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(130, 6, 35, 31, '17:00:00', '21:00:00', 125000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(131, 2, 17, 16, '06:00:00', '08:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(132, 3, 17, 16, '10:00:00', '12:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(133, 5, 17, 16, '14:00:00', '16:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(134, 6, 17, 16, '18:00:00', '20:00:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(135, 2, 16, 17, '07:00:00', '09:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(136, 3, 16, 17, '11:00:00', '13:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(137, 5, 16, 17, '15:00:00', '17:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(138, 6, 16, 17, '19:00:00', '21:00:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(139, 5, 1, 9, '05:00:00', '09:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(140, 6, 1, 9, '10:00:00', '14:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(141, 7, 1, 9, '15:00:00', '19:00:00', 145000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(142, 11, 1, 9, '20:00:00', '00:00:00', 170000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(143, 5, 9, 1, '06:00:00', '10:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(144, 6, 9, 1, '11:00:00', '15:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(145, 7, 9, 1, '16:00:00', '20:00:00', 145000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(146, 12, 9, 1, '21:00:00', '01:00:00', 170000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(147, 2, 31, 37, '06:00:00', '09:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(148, 3, 31, 37, '11:00:00', '14:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(149, 5, 31, 37, '16:00:00', '19:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(150, 2, 37, 31, '07:00:00', '10:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(151, 3, 37, 31, '12:00:00', '15:00:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(152, 5, 37, 31, '17:00:00', '20:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(153, 1, 7, 11, '07:00:00', '09:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(154, 2, 7, 11, '11:00:00', '13:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(155, 3, 7, 11, '15:00:00', '17:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(156, 1, 11, 7, '08:00:00', '10:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(157, 2, 11, 7, '12:00:00', '14:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(158, 3, 11, 7, '16:00:00', '18:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(159, 3, 16, 19, '06:00:00', '09:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(160, 5, 16, 19, '11:00:00', '14:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(161, 6, 16, 19, '16:00:00', '19:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(162, 3, 19, 16, '07:00:00', '10:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(163, 5, 19, 16, '12:00:00', '15:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(164, 6, 19, 16, '17:00:00', '20:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(165, 1, 31, 38, '06:00:00', '07:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(166, 2, 31, 38, '09:00:00', '10:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(167, 3, 31, 38, '12:00:00', '13:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(168, 5, 31, 38, '15:00:00', '16:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(169, 6, 31, 38, '18:00:00', '19:30:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(170, 1, 38, 31, '07:00:00', '08:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(171, 2, 38, 31, '10:00:00', '11:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(172, 3, 38, 31, '13:00:00', '14:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(173, 5, 38, 31, '16:00:00', '17:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(174, 6, 38, 31, '19:00:00', '20:30:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(175, 3, 32, 35, '06:00:00', '09:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(176, 5, 32, 35, '11:00:00', '14:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(177, 6, 32, 35, '16:00:00', '19:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(178, 3, 35, 32, '07:00:00', '10:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(179, 5, 35, 32, '12:00:00', '15:00:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(180, 6, 35, 32, '17:00:00', '20:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(181, 5, 32, 36, '05:00:00', '10:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(182, 6, 32, 36, '10:00:00', '15:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(183, 7, 32, 36, '15:00:00', '20:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(184, 5, 36, 32, '06:00:00', '11:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(185, 6, 36, 32, '11:00:00', '16:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(186, 7, 36, 32, '16:00:00', '21:00:00', 140000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(187, 1, 28, 17, '05:30:00', '06:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(188, 2, 28, 17, '08:00:00', '09:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(189, 3, 28, 17, '11:00:00', '12:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(190, 5, 28, 17, '14:00:00', '15:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(191, 6, 28, 17, '17:00:00', '18:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(192, 9, 28, 17, '20:00:00', '21:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(193, 1, 17, 28, '06:00:00', '07:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(194, 2, 17, 28, '09:00:00', '10:00:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(195, 3, 17, 28, '12:00:00', '13:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(196, 5, 17, 28, '15:00:00', '16:00:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(197, 6, 17, 28, '18:00:00', '19:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(198, 9, 17, 28, '21:00:00', '22:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(199, 3, 28, 19, '06:00:00', '09:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(200, 5, 28, 19, '11:00:00', '14:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(201, 6, 28, 19, '16:00:00', '19:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(202, 3, 19, 28, '07:00:00', '10:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(203, 5, 19, 28, '12:00:00', '15:00:00', 95000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(204, 6, 19, 28, '17:00:00', '20:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(205, 1, 16, 18, '06:00:00', '07:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(206, 2, 16, 18, '09:00:00', '10:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(207, 3, 16, 18, '12:00:00', '13:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(208, 5, 16, 18, '15:00:00', '16:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(209, 6, 16, 18, '18:00:00', '19:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(210, 1, 18, 16, '07:00:00', '08:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(211, 2, 18, 16, '10:00:00', '11:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(212, 3, 18, 16, '13:00:00', '14:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(213, 5, 18, 16, '16:00:00', '17:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(214, 6, 18, 16, '19:00:00', '20:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(215, 1, 16, 21, '06:00:00', '07:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(216, 2, 16, 21, '10:00:00', '11:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(217, 3, 16, 21, '14:00:00', '15:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(218, 1, 21, 16, '07:00:00', '08:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(219, 2, 21, 16, '11:00:00', '12:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(220, 3, 21, 16, '15:00:00', '16:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(221, 1, 1, 14, '06:00:00', '07:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(222, 2, 1, 14, '09:00:00', '10:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(223, 3, 1, 14, '12:00:00', '13:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(224, 5, 1, 14, '15:00:00', '16:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(225, 6, 1, 14, '18:00:00', '19:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(226, 1, 14, 1, '07:00:00', '08:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(227, 2, 14, 1, '10:00:00', '11:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(228, 3, 14, 1, '13:00:00', '14:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(229, 5, 14, 1, '16:00:00', '17:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(230, 6, 14, 1, '19:00:00', '20:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(231, 2, 1, 13, '06:00:00', '07:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(232, 3, 1, 13, '10:00:00', '11:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(233, 5, 1, 13, '14:00:00', '15:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(234, 2, 13, 1, '07:00:00', '08:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(235, 3, 13, 1, '11:00:00', '12:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(236, 5, 13, 1, '15:00:00', '16:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(237, 1, 7, 12, '06:00:00', '08:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(238, 2, 7, 12, '10:00:00', '12:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(239, 3, 7, 12, '14:00:00', '16:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(240, 5, 7, 12, '18:00:00', '20:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(241, 1, 12, 7, '07:00:00', '09:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(242, 2, 12, 7, '11:00:00', '13:00:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(243, 3, 12, 7, '15:00:00', '17:00:00', 70000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(244, 5, 12, 7, '19:00:00', '21:00:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(245, 1, 1, 4, '06:00:00', '07:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(246, 2, 1, 4, '09:00:00', '10:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(247, 3, 1, 4, '12:00:00', '13:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(248, 5, 1, 4, '15:00:00', '16:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(249, 6, 1, 4, '18:00:00', '19:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(250, 1, 4, 1, '07:00:00', '08:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(251, 2, 4, 1, '10:00:00', '11:00:00', 35000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(252, 3, 4, 1, '13:00:00', '14:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(253, 5, 4, 1, '16:00:00', '17:00:00', 40000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(254, 6, 4, 1, '19:00:00', '20:00:00', 45000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(255, 3, 7, 8, '06:00:00', '08:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(256, 5, 7, 8, '10:00:00', '12:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(257, 6, 7, 8, '14:00:00', '16:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(258, 7, 7, 8, '18:00:00', '20:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(259, 3, 8, 7, '07:00:00', '09:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(260, 5, 8, 7, '11:00:00', '13:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(261, 6, 8, 7, '15:00:00', '17:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(262, 7, 8, 7, '19:00:00', '21:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(263, 5, 17, 19, '06:00:00', '09:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(264, 6, 17, 19, '12:00:00', '15:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(265, 7, 17, 19, '17:00:00', '20:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(266, 5, 19, 17, '07:00:00', '10:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(267, 6, 19, 17, '13:00:00', '16:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(268, 7, 19, 17, '18:00:00', '21:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(269, 1, 28, 18, '06:00:00', '07:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(270, 2, 28, 18, '09:00:00', '10:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(271, 3, 28, 18, '12:00:00', '13:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(272, 5, 28, 18, '15:00:00', '16:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(273, 6, 28, 18, '18:00:00', '19:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(274, 1, 18, 28, '07:00:00', '08:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(275, 2, 18, 28, '10:00:00', '11:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(276, 3, 18, 28, '13:00:00', '14:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(277, 5, 18, 28, '16:00:00', '17:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(278, 6, 18, 28, '19:00:00', '20:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(279, 2, 37, 32, '06:00:00', '08:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(280, 3, 37, 32, '10:00:00', '12:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(281, 5, 37, 32, '14:00:00', '16:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(282, 2, 32, 37, '07:00:00', '09:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(283, 3, 32, 37, '11:00:00', '13:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(284, 5, 32, 37, '15:00:00', '17:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(285, 1, 39, 31, '06:00:00', '07:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(286, 2, 39, 31, '09:00:00', '10:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(287, 3, 39, 31, '12:00:00', '13:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(288, 5, 39, 31, '15:00:00', '16:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(289, 6, 39, 31, '18:00:00', '19:30:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(290, 1, 31, 39, '07:00:00', '08:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(291, 2, 31, 39, '10:00:00', '11:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(292, 3, 31, 39, '13:00:00', '14:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(293, 5, 31, 39, '16:00:00', '17:30:00', 60000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(294, 6, 31, 39, '19:00:00', '20:30:00', 65000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(295, 1, 39, 32, '06:00:00', '07:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(296, 2, 39, 32, '10:00:00', '11:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(297, 3, 39, 32, '14:00:00', '15:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(298, 1, 32, 39, '07:00:00', '08:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(299, 2, 32, 39, '11:00:00', '12:30:00', 50000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(300, 3, 32, 39, '15:00:00', '16:30:00', 55000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(301, 5, 9, 16, '06:00:00', '09:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(302, 6, 9, 16, '11:00:00', '14:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(303, 7, 9, 16, '16:00:00', '19:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(304, 5, 16, 9, '07:00:00', '10:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(305, 6, 16, 9, '12:00:00', '15:00:00', 110000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(306, 7, 16, 9, '17:00:00', '20:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(307, 2, 20, 16, '06:00:00', '08:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(308, 3, 20, 16, '10:00:00', '12:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(309, 5, 20, 16, '14:00:00', '16:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(310, 6, 20, 16, '18:00:00', '20:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(311, 2, 16, 20, '07:00:00', '09:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(312, 3, 16, 20, '11:00:00', '13:30:00', 75000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(313, 5, 16, 20, '15:00:00', '17:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(314, 6, 16, 20, '19:00:00', '21:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(315, 6, 20, 1, '05:00:00', '10:00:00', 160000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(316, 7, 20, 1, '10:00:00', '15:00:00', 160000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(317, 8, 20, 1, '15:00:00', '20:00:00', 170000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(318, 11, 20, 1, '20:00:00', '01:00:00', 190000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(319, 6, 1, 20, '06:00:00', '11:00:00', 160000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(320, 7, 1, 20, '11:00:00', '16:00:00', 160000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(321, 8, 1, 20, '16:00:00', '21:00:00', 170000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(322, 12, 1, 20, '21:00:00', '02:00:00', 190000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(323, 3, 5, 1, '05:00:00', '07:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(324, 5, 5, 1, '09:00:00', '11:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(325, 6, 5, 1, '13:00:00', '15:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(326, 7, 5, 1, '17:00:00', '19:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(327, 3, 1, 5, '06:00:00', '08:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(328, 5, 1, 5, '10:00:00', '12:30:00', 80000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(329, 6, 1, 5, '14:00:00', '16:30:00', 85000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(330, 7, 1, 5, '18:00:00', '20:30:00', 90000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(331, 5, 31, 42, '05:00:00', '09:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(332, 6, 31, 42, '11:00:00', '15:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(333, 7, 31, 42, '16:00:00', '20:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(334, 5, 42, 31, '06:00:00', '10:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(335, 6, 42, 31, '12:00:00', '16:00:00', 120000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(336, 7, 42, 31, '17:00:00', '21:00:00', 130000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(337, 3, 31, 40, '06:00:00', '09:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(338, 5, 31, 40, '12:00:00', '15:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(339, 6, 31, 40, '17:00:00', '20:00:00', 105000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(340, 3, 40, 31, '07:00:00', '10:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(341, 5, 40, 31, '13:00:00', '16:00:00', 100000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(342, 6, 40, 31, '18:00:00', '21:00:00', 105000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(343, 13, 1, 31, '06:00:00', '17:00:00', 380000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(344, 14, 1, 31, '20:00:00', '07:00:00', 400000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(345, 13, 31, 1, '07:00:00', '18:00:00', 380000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(346, 14, 31, 1, '21:00:00', '08:00:00', 400000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(347, 13, 1, 32, '07:00:00', '19:00:00', 420000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(348, 14, 1, 32, '19:00:00', '07:00:00', 450000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(349, 13, 32, 1, '08:00:00', '20:00:00', 420000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(350, 14, 32, 1, '20:00:00', '08:00:00', 450000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(351, 11, 7, 31, '06:00:00', '16:00:00', 350000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(352, 12, 7, 31, '19:00:00', '05:00:00', 380000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(353, 11, 31, 7, '07:00:00', '17:00:00', 350000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1),
(354, 12, 31, 7, '20:00:00', '06:00:00', 380000, 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kota`
--

CREATE TABLE `kota` (
  `id` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `terminal` varchar(150) DEFAULT NULL,
  `alamat_terminal` varchar(200) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kota`
--

INSERT INTO `kota` (`id`, `kode`, `nama`, `provinsi`, `terminal`, `alamat_terminal`, `aktif`) VALUES
(1, 'JKT', 'Jakarta', 'DKI Jakarta', 'Terminal Kampung Rambutan', 'Jl. Raya Kampung Rambutan, Jakarta Timur', 1),
(2, 'JKB', 'Jakarta Barat', 'DKI Jakarta', 'Terminal Kalideres', 'Jl. Daan Mogot, Jakarta Barat', 1),
(3, 'JKS', 'Jakarta Selatan', 'DKI Jakarta', 'Terminal Lebak Bulus', 'Jl. Lebak Bulus Raya, Jakarta Selatan', 1),
(4, 'TGR', 'Tangerang', 'Banten', 'Terminal Poris Plawad', 'Jl. Poris Plawad, Tangerang', 1),
(5, 'SRP', 'Serang', 'Banten', 'Terminal Pakupatan', 'Jl. Raya Serang–Pandeglang, Serang', 1),
(6, 'CLS', 'Cilegon', 'Banten', 'Terminal Cilegon', 'Jl. Raya Cilegon, Cilegon', 1),
(7, 'BDG', 'Bandung', 'Jawa Barat', 'Terminal Leuwipanjang', 'Jl. Leuwipanjang No.1, Bandung', 1),
(8, 'BGR', 'Bogor', 'Jawa Barat', 'Terminal Baranangsiang', 'Jl. Raya Pajajaran, Bogor', 1),
(9, 'CRB', 'Cirebon', 'Jawa Barat', 'Terminal Harjamukti', 'Jl. Brigjen Dharsono, Cirebon', 1),
(10, 'TSM', 'Tasikmalaya', 'Jawa Barat', 'Terminal Indihiang', 'Jl. Raya Indihiang, Tasikmalaya', 1),
(11, 'SKB', 'Sukabumi', 'Jawa Barat', 'Terminal Sudirman', 'Jl. Jend. Sudirman, Sukabumi', 1),
(12, 'GRT', 'Garut', 'Jawa Barat', 'Terminal Guntur', 'Jl. Raya Garut, Garut', 1),
(13, 'KNM', 'Karawang', 'Jawa Barat', 'Terminal Johar', 'Jl. Arif Rahman Hakim, Karawang', 1),
(14, 'BKS', 'Bekasi', 'Jawa Barat', 'Terminal Bekasi', 'Jl. Ir. H. Juanda, Bekasi', 1),
(15, 'SMG', 'Semarang', 'Jawa Tengah', 'Terminal Terboyo', 'Jl. Kaligawe Raya, Semarang', 1),
(16, 'SLO', 'Solo', 'Jawa Tengah', 'Terminal Tirtonadi', 'Jl. Ahmad Yani, Solo', 1),
(17, 'MGL', 'Magelang', 'Jawa Tengah', 'Terminal Tidar', 'Jl. Tidar, Magelang', 1),
(18, 'PWK', 'Purwokerto', 'Jawa Tengah', 'Terminal Bulupitu', 'Jl. Gerilya, Purwokerto', 1),
(19, 'TGL', 'Tegal', 'Jawa Tengah', 'Terminal Kota Tegal', 'Jl. Raya Tegal–Brebes, Tegal', 1),
(20, 'KDS', 'Kudus', 'Jawa Tengah', 'Terminal Kudus', 'Jl. Jend. Sudirman, Kudus', 1),
(21, 'PTI', 'Pati', 'Jawa Tengah', 'Terminal Pati', 'Jl. Raya Pati–Kudus, Pati', 1),
(22, 'KBM', 'Kebumen', 'Jawa Tengah', 'Terminal Kebumen', 'Jl. Pahlawan, Kebumen', 1),
(23, 'PRG', 'Purworejo', 'Jawa Tengah', 'Terminal Purworejo', 'Jl. Jend. Sudirman, Purworejo', 1),
(24, 'CLB', 'Cilacap', 'Jawa Tengah', 'Terminal Cilacap', 'Jl. Raya Cilacap, Cilacap', 1),
(25, 'YGY', 'Yogyakarta', 'DI Yogyakarta', 'Terminal Giwangan', 'Jl. Imogiri Timur, Yogyakarta', 1),
(26, 'SLM', 'Sleman', 'DI Yogyakarta', 'Terminal Jombor', 'Jl. Magelang KM 6, Sleman', 1),
(27, 'GNK', 'Gunungkidul', 'DI Yogyakarta', 'Terminal Wonosari', 'Jl. Raya Wonosari, Gunungkidul', 1),
(28, 'SBY', 'Surabaya', 'Jawa Timur', 'Terminal Bungurasih', 'Jl. Raya Waru, Sidoarjo', 1),
(29, 'MLG', 'Malang', 'Jawa Timur', 'Terminal Arjosari', 'Jl. Raya Arjosari, Malang', 1),
(30, 'BTU', 'Batu', 'Jawa Timur', 'Terminal Batu', 'Jl. Diponegoro, Batu', 1),
(31, 'PBL', 'Probolinggo', 'Jawa Timur', 'Terminal Bayuangga', 'Jl. Raya Bayuangga, Probolinggo', 1),
(32, 'JBR', 'Jember', 'Jawa Timur', 'Terminal Tawang Alun', 'Jl. Brawijaya, Jember', 1),
(33, 'BWI', 'Banyuwangi', 'Jawa Timur', 'Terminal Brawijaya', 'Jl. Brawijaya, Banyuwangi', 1),
(34, 'KDR', 'Kediri', 'Jawa Timur', 'Terminal Tamanan', 'Jl. Tamanan, Kediri', 1),
(35, 'MJK', 'Mojokerto', 'Jawa Timur', 'Terminal Kertajaya', 'Jl. Raya Kertajaya, Mojokerto', 1),
(36, 'PDG', 'Pasuruan', 'Jawa Timur', 'Terminal Pasuruan', 'Jl. Raya Pasuruan, Pasuruan', 1),
(37, 'LMJ', 'Lumajang', 'Jawa Timur', 'Terminal Minak Koncar', 'Jl. Raya Lumajang, Lumajang', 1),
(38, 'STB', 'Situbondo', 'Jawa Timur', 'Terminal Situbondo', 'Jl. Raya Situbondo, Situbondo', 1),
(39, 'BLT', 'Blitar', 'Jawa Timur', 'Terminal Patria', 'Jl. Mastrip, Blitar', 1),
(40, 'TBN', 'Tuban', 'Jawa Timur', 'Terminal Tuban', 'Jl. Raya Tuban, Tuban', 1),
(41, 'LMG', 'Lamongan', 'Jawa Timur', 'Terminal Lamongan', 'Jl. Raya Lamongan, Lamongan', 1),
(42, 'GRK', 'Gresik', 'Jawa Timur', 'Terminal Bunder', 'Jl. Raya Bunder, Gresik', 1),
(85, 'JMR', 'Jember', 'Jawa Timur', 'Terminal Tawang Alun', 'Jl. Brawijaya, Jember', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kursi_terpesan`
--

CREATE TABLE `kursi_terpesan` (
  `id` int(11) NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_kursi` varchar(5) NOT NULL,
  `booking_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kursi_terpesan`
--

INSERT INTO `kursi_terpesan` (`id`, `jadwal_id`, `tanggal`, `nomor_kursi`, `booking_id`) VALUES
(1, 22, '2026-05-07', 'A1', 1),
(2, 22, '2026-05-07', 'A2', 1),
(3, 22, '2026-05-07', 'B1', 1),
(4, 22, '2026-05-07', 'B2', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int(11) NOT NULL,
  `kode_booking` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `jadwal_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_penumpang` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` int(11) NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `kode_booking`, `user_id`, `jadwal_id`, `tanggal`, `nama_penumpang`, `telepon`, `email`, `catatan`, `total_harga`, `status`, `created_at`) VALUES
(1, 'NS-2026-634113', 2, 22, '2026-05-07', 'Sari Dewi', '1234567', 'sari@demo.com', '', 365000, 'confirmed', '2026-05-07 09:07:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `provinsi`
--

CREATE TABLE `provinsi` (
  `id` int(11) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `pulau` varchar(50) NOT NULL DEFAULT 'Jawa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `provinsi`
--

INSERT INTO `provinsi` (`id`, `kode`, `nama`, `pulau`) VALUES
(1, 'JKT', 'DKI Jakarta', 'Jawa'),
(2, 'BTN', 'Banten', 'Jawa'),
(3, 'JBR', 'Jawa Barat', 'Jawa'),
(4, 'JTG', 'Jawa Tengah', 'Jawa'),
(5, 'DIY', 'DI Yogyakarta', 'Jawa'),
(6, 'JTM', 'Jawa Timur', 'Jawa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', 'user@demo.com', '081298765432', '$2y$10$Jod.aAQWW5/hSuegwlqppuoJbMiNzgGy2ZzcYSL3RpCwD.CGsI82i', 'user', '2026-05-05 10:13:18', '2026-05-05 10:13:18'),
(2, 'Sari Dewi', 'sari@demo.com', '081312345678', '$2y$10$Jod.aAQWW5/hSuegwlqppuoJbMiNzgGy2ZzcYSL3RpCwD.CGsI82i', 'user', '2026-05-05 10:13:18', '2026-05-05 10:13:18'),
(3, 'Andi Pratama', 'andi@demo.com', '081387654321', '$2y$10$Jod.aAQWW5/hSuegwlqppuoJbMiNzgGy2ZzcYSL3RpCwD.CGsI82i', 'user', '2026-05-05 10:13:18', '2026-05-05 10:13:18'),
(4, 'nazran', 'zran@gmail.com', '087556656', '$2y$10$7e6uBWg1tXQNidlui/DSNOvaR/1PIf8T7PyT7XBWEhZ7R6rUPUmti', 'user', '2026-05-05 10:17:58', '2026-05-05 10:17:58'),
(8, 'jayyan', 'jay@gmail.com', '09876543', '$2y$10$aYedphO4qBSdzyXN5gbNJuNYxK8ThH1uh7T9Z32mTHY3NQlxZS/Xq', 'user', '2026-05-07 10:01:43', '2026-05-07 10:01:43');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `armada`
--
ALTER TABLE `armada`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemesanan_id` (`pemesanan_id`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `armada_id` (`armada_id`),
  ADD KEY `kota_asal_id` (`kota_asal_id`),
  ADD KEY `kota_tujuan_id` (`kota_tujuan_id`);

--
-- Indeks untuk tabel `kota`
--
ALTER TABLE `kota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `kursi_terpesan`
--
ALTER TABLE `kursi_terpesan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kursi` (`jadwal_id`,`tanggal`,`nomor_kursi`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `jadwal_id` (`jadwal_id`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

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
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `armada`
--
ALTER TABLE `armada`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=383;

--
-- AUTO_INCREMENT untuk tabel `kota`
--
ALTER TABLE `kota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT untuk tabel `kursi_terpesan`
--
ALTER TABLE `kursi_terpesan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pemesanan`
--
ALTER TABLE `detail_pemesanan`
  ADD CONSTRAINT `detail_pemesanan_ibfk_1` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`armada_id`) REFERENCES `armada` (`id`),
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`kota_asal_id`) REFERENCES `kota` (`id`),
  ADD CONSTRAINT `jadwal_ibfk_3` FOREIGN KEY (`kota_tujuan_id`) REFERENCES `kota` (`id`);

--
-- Ketidakleluasaan untuk tabel `kursi_terpesan`
--
ALTER TABLE `kursi_terpesan`
  ADD CONSTRAINT `kursi_terpesan_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`);

--
-- Ketidakleluasaan untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
