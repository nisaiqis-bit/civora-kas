-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 01:04 PM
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
-- Database: `kas_kelas`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `nim` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mahasiswa`, `id_user`, `nim`, `kelas`, `phone`, `created_at`, `updated_at`) VALUES
(1, 3, '10112009', 'SI C', '081234560001', '2026-12-01 05:48:31', '2026-12-01 05:48:31'),
(2, 4, '10112018', 'SI C', '081234560002', '2026-12-01 05:48:32', '2026-12-01 05:48:32'),
(3, 5, '10112030', 'SI C', '081234560003', '2026-12-01 05:48:32', '2026-12-01 05:48:32'),
(4, 6, '10112069', 'SI C', '081234560004', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(5, 7, '10112072', 'SI C', '081234560005', '2026-12-01 05:48:33', '2026-12-01 05:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_01_01_000001_create_kas_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` bigint UNSIGNED NOT NULL,
  `id_mahasiswa` bigint UNSIGNED NOT NULL,
  `id_periode` bigint UNSIGNED NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `status` enum('menunggu','lunas','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `metode_bayar` enum('tunai','transfer','qris') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tunai',
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_mahasiswa`, `id_periode`, `tanggal_bayar`, `jumlah_bayar`, `status`, `metode_bayar`, `bukti_bayar`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-11-10', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(2, 2, 1, '2026-11-10', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(3, 3, 1, '2026-11-10', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(4, 4, 1, '2026-11-10', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(5, 5, 1, '2026-11-10', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(6, 1, 2, '2026-12-01', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(8, 3, 2, '2026-12-01', '10000.00', 'lunas', 'transfer', NULL, 'Transfer via bank', '2026-12-01 05:48:33', '2026-12-01 05:54:34'),
(9, 5, 2, '2026-12-01', '10000.00', 'lunas', 'tunai', NULL, NULL, '2026-12-01 05:54:55', '2026-12-01 05:54:55');

-- --------------------------------------------------------

--
-- Table structure for table `periode_kas`
--

CREATE TABLE `periode_kas` (
  `id_periode` bigint UNSIGNED NOT NULL,
  `bulan` tinyint UNSIGNED NOT NULL,
  `tahun` year NOT NULL,
  `nominal_kas` decimal(12,2) NOT NULL,
  `status_periode` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nonaktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `periode_kas`
--

INSERT INTO `periode_kas` (`id_periode`, `bulan`, `tahun`, `nominal_kas`, `status_periode`, `created_at`, `updated_at`) VALUES
(1, 11, 2026, '10000.00', 'nonaktif', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(2, 12, 2026, '10000.00', 'aktif', '2026-12-01 05:48:33', '2026-12-01 05:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5AJcDJTMfqloe1TowzKZdp4je8fLg4c0bpdpEgdv', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36', 'eyJfdG9rZW4iOiJSOHBNcGN4OEtYbkNrNW9kdVpObFZ0QnJGOHNIY2FMMlZyVjBzWGtRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC90cmFuc2Frc2kiLCJyb3V0ZSI6InRyYW5zYWtzaS5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjUzMDU0NWZkMDJmNTMyNTc0M2EzOGQ5M2JjYjkwNTcyMGJjZmY4Njc3OTE0ZjMyZTdiNmRiYzUxZTJhZjQ2ZGIifQ==', 1796129455),
('un4VAGWgd0iaURbcEWBDkGN2d6oI4PFKZ9Al0UPr', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJaM3VNRVNlZEhYWnBLRXJMQjZMSldEWEp5b1JQcHhCMmtrUnM2RHo4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib3VudHkiLCJyb3V0ZSI6ImJvdW50eSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjUzMDU0NWZkMDJmNTMyNTc0M2EzOGQ5M2JjYjkwNTcyMGJjZmY4Njc3OTE0ZjMyZTdiNmRiYzUxZTJhZjQ2ZGIifQ==', 1796129859);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_kas`
--

CREATE TABLE `transaksi_kas` (
  `id_transaksi` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `id_pembayaran` bigint UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jenis_transaksi` enum('pemasukan','pengeluaran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_kas`
--

INSERT INTO `transaksi_kas` (`id_transaksi`, `id_user`, `id_pembayaran`, `tanggal`, `jenis_transaksi`, `keterangan`, `jumlah`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-11-10', 'pemasukan', 'Kas November 2026 - Al Dinho Akbar N', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(2, 1, 2, '2026-11-10', 'pemasukan', 'Kas November 2026 - Bilqis Khaerunisa', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(3, 1, 3, '2026-11-10', 'pemasukan', 'Kas November 2026 - Fania Aurel', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(4, 1, 4, '2026-11-10', 'pemasukan', 'Kas November 2026 - Riefky Nugraha Rosdimana', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(5, 1, 5, '2026-11-10', 'pemasukan', 'Kas November 2026 - Shahibul Fadhilah', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(6, 1, 6, '2026-12-01', 'pemasukan', 'Kas Desember 2026 - Al Dinho Akbar N', '10000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(8, 1, NULL, '2026-11-26', 'pengeluaran', 'Beli spidol dan penghapus papan tulis', '25000.00', '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(9, 1, 8, '2026-12-01', 'pemasukan', 'Kas Desember 2026 - Fania Aurel', '10000.00', '2026-12-01 05:54:34', '2026-12-01 05:54:34'),
(10, 1, 9, '2026-12-01', 'pemasukan', 'Kas Desember 2026 - Shahibul Fadhilah', '10000.00', '2026-12-01 05:54:55', '2026-12-01 05:54:55');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('bendahara','mahasiswa','dosen') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `foto`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Bendahara Kelas', 'bendahara', '$2y$12$Y/T/fCK4YrKhsVXaEjquGuu36NjYOF6M9RPrXavfyvwoOHr/eKuoC', NULL, 'bendahara', 'qMt01epVTwZSCgs7uB219B5AUil0qknw4YJpabASoo4KlPUy2qDretah7uvp', '2026-12-01 05:48:30', '2026-12-01 05:48:30'),
(2, 'Rahmat Irsyada, M.Pd', 'dosen', '$2y$12$XBRxQl6LcO5x5GxFQEGCoOW7TT12iIiuwdbqjE3wquH2U5LWgRocy', NULL, 'dosen', NULL, '2026-12-01 05:48:31', '2026-12-01 05:48:31'),
(3, 'Al Dinho Akbar N', '10112009', '$2y$12$k09ZQIdoqd87vPz1UYP92.UlS.l96vR28V6u1uVA8E7QEwtEmJmYy', NULL, 'mahasiswa', NULL, '2026-12-01 05:48:31', '2026-12-01 05:48:31'),
(4, 'Bilqis Khaerunisa', '10112018', '$2y$12$D0dlG8u19uxjl7MyBJrpLeda16X3gAPWuaq7fEIA0rYjOiDWhEAxu', NULL, 'mahasiswa', NULL, '2026-12-01 05:48:32', '2026-12-01 05:48:32'),
(5, 'Fania Aurel', '10112030', '$2y$12$h.ia1KxRE1THHsXcyEmwdOapcqBhn1xlTH2AmD7BoMPoZud7A4fkS', NULL, 'mahasiswa', NULL, '2026-12-01 05:48:32', '2026-12-01 05:48:32'),
(6, 'Riefky Nugraha Rosdimana', '10112069', '$2y$12$AlgWPnzZ70E/2cDpd14p2eq.SV6RCIqU.2T.R7cYG.yKNBVO5SXPy', NULL, 'mahasiswa', NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33'),
(7, 'Shahibul Fadhilah', '10112072', '$2y$12$uj/gP0Xgr2/OZbjq0GTjC.VPemX3s49JZjdgJAQDylzUipxkVH.de', NULL, 'mahasiswa', NULL, '2026-12-01 05:48:33', '2026-12-01 05:48:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD UNIQUE KEY `mahasiswa_id_user_unique` (`id_user`),
  ADD UNIQUE KEY `mahasiswa_nim_unique` (`nim`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `pembayaran_id_mahasiswa_id_periode_unique` (`id_mahasiswa`,`id_periode`),
  ADD KEY `pembayaran_id_periode_foreign` (`id_periode`);

--
-- Indexes for table `periode_kas`
--
ALTER TABLE `periode_kas`
  ADD PRIMARY KEY (`id_periode`),
  ADD UNIQUE KEY `periode_kas_tahun_bulan_unique` (`tahun`,`bulan`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi_kas`
--
ALTER TABLE `transaksi_kas`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `transaksi_kas_id_pembayaran_unique` (`id_pembayaran`),
  ADD KEY `transaksi_kas_id_user_foreign` (`id_user`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `user_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mahasiswa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `periode_kas`
--
ALTER TABLE `periode_kas`
  MODIFY `id_periode` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi_kas`
--
ALTER TABLE `transaksi_kas`
  MODIFY `id_transaksi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE RESTRICT;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_id_mahasiswa_foreign` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pembayaran_id_periode_foreign` FOREIGN KEY (`id_periode`) REFERENCES `periode_kas` (`id_periode`) ON DELETE RESTRICT;

--
-- Constraints for table `transaksi_kas`
--
ALTER TABLE `transaksi_kas`
  ADD CONSTRAINT `transaksi_kas_id_pembayaran_foreign` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_kas_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
