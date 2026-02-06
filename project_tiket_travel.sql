-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 06, 2026 at 02:20 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_tiket_travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `id_rute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `jumlah_kursi_tersedia` int NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_rute`, `id_kendaraan`, `tanggal`, `waktu`, `jumlah_kursi_tersedia`, `total_harga`, `created_at`, `updated_at`) VALUES
(1, '2', '2', '2026-02-12', '12:22:00', 14, '100000.00', '2026-02-02 19:25:01', '2026-02-02 19:25:01'),
(4, '1', '2', '2026-02-12', '20:22:00', 14, '100000.00', '2026-02-02 19:56:14', '2026-02-02 19:56:14'),
(5, '5', '1', '2026-02-05', '05:09:00', 8, '40000.00', '2026-02-02 20:14:53', '2026-02-02 21:20:09'),
(6, '6', '3', '2026-02-05', '12:30:00', 8, '60000.00', '2026-02-04 20:33:34', '2026-02-04 20:33:34'),
(7, '7', '3', '2026-02-05', '20:20:00', 14, '60000.00', '2026-02-04 20:41:24', '2026-02-04 23:28:25'),
(8, '7', '1', '2026-02-05', '00:00:00', 12, '40000.00', '2026-02-05 01:10:12', '2026-02-05 01:10:12'),
(9, '7', '2', '2026-02-05', '03:23:00', 14, '30000.00', '2026-02-05 01:10:49', '2026-02-05 01:10:49'),
(10, '7', '3', '2026-02-05', '03:23:00', 8, '60000.00', '2026-02-05 01:11:10', '2026-02-05 01:11:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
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
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id_kendaraan` bigint UNSIGNED NOT NULL,
  `nama_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id_kendaraan`, `nama_kendaraan`, `type`, `jumlah_kursi`, `harga`, `created_at`, `updated_at`) VALUES
(1, 'Hiace Commuter', 'Ekonomi', 15, '10000.00', '2026-02-02 02:35:10', '2026-02-05 19:13:56'),
(2, 'Hiace Premio', 'Bisnis', 9, '20000.00', '2026-02-02 02:36:07', '2026-02-05 19:14:16'),
(3, 'Hiace Luxury', 'Eksekutif', 7, '35000.00', '2026-02-02 02:36:32', '2026-02-05 19:14:52');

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
(4, '2026_02_01_132216_create_rute_table', 2),
(5, '2026_02_01_134236_create_kendaraan_table', 3),
(6, '2026_02_01_134719_create_jadwal_table', 4),
(7, '2026_02_01_145543_create_titik_jemput_turun_table', 5),
(8, '2026_02_02_011902_create_pemesanan_tiket_table', 6),
(9, '2026_02_03_063135_add_alamat_to_titik_jemput_turun_table', 7),
(10, '2026_02_05_044254_add_type_to_kendaraan_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan_tiket`
--

CREATE TABLE `pemesanan_tiket` (
  `id_pemesanan_tiket` bigint UNSIGNED NOT NULL,
  `id_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_jadwal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_titik_jemput_turun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_tiket_dipesan` int NOT NULL,
  `nomor_kursi_dipilih` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_booking` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `nama_penumpang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','lunas','expired','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemesanan_tiket`
--

INSERT INTO `pemesanan_tiket` (`id_pemesanan_tiket`, `id_user`, `id_jadwal`, `id_titik_jemput_turun`, `jumlah_tiket_dipesan`, `nomor_kursi_dipilih`, `kode_booking`, `total_harga`, `nama_penumpang`, `status`, `created_at`, `updated_at`) VALUES
(1, '4', '1', '6', 1, '3', 'BK23321', '80000.00', 'Farrel', 'batal', '2026-02-03 19:42:47', '2026-02-03 20:00:07');

-- --------------------------------------------------------

--
-- Table structure for table `rute`
--

CREATE TABLE `rute` (
  `id_rute` bigint UNSIGNED NOT NULL,
  `kota_asal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota_tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rute`
--

INSERT INTO `rute` (`id_rute`, `kota_asal`, `kota_tujuan`, `harga`, `created_at`, `updated_at`) VALUES
(1, 'Kelet', 'Semarang', '80000.00', '2026-02-02 00:51:12', '2026-02-02 00:51:12'),
(2, 'Semarang', 'Kelet', '80000.00', '2026-02-02 01:01:20', '2026-02-02 01:12:42'),
(5, 'Kudus', 'Surabaya', '10000.00', '2026-02-02 01:50:54', '2026-02-02 01:50:54'),
(6, 'Surabaya', 'Kudus', '10000.00', '2026-02-02 01:51:00', '2026-02-02 01:51:00'),
(7, 'Kelet', 'Aceh', '10000.00', '2026-02-04 20:40:21', '2026-02-04 20:40:21'),
(8, 'Aceh', 'Kelet', '10000.00', '2026-02-04 20:40:29', '2026-02-04 20:40:29');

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
('HRc1rIHpP0tABczHP9wyh5C1jkEkTAgbGGM32Q3l', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibEluUENZc2U1Um1mVVdsVEY2eFpUNEJCazhyMk4wTHp4NUZqUGI4YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9kZXRhaWwtcGVzYW5hbi85P3NlYXQ9MyUyQzYiO3M6NToicm91dGUiO3M6MjI6ImN1c3RvbWVyLnRpY2tldC5kZXRhaWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1770369201);

-- --------------------------------------------------------

--
-- Table structure for table `titik_jemput_turun`
--

CREATE TABLE `titik_jemput_turun` (
  `id_titik_jemput_turun` bigint UNSIGNED NOT NULL,
  `id_rute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_titik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `titik_jemput_turun`
--

INSERT INTO `titik_jemput_turun` (`id_titik_jemput_turun`, `id_rute`, `nama_titik`, `alamat`, `created_at`, `updated_at`) VALUES
(2, '1', 'Pom Bensin Sambung Oyot', 'Jl. Raya Kelet - Bangsri, Krajan, Kelet, Kec. Keling, Kabupaten Jepara, Jawa Tengah 59454', '2026-02-03 00:12:26', '2026-02-03 00:12:26'),
(3, '5', 'Pasar Kliwon', 'Pasar Kliwon, Rendeng, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah 59344', '2026-02-03 00:15:26', '2026-02-03 00:15:26'),
(4, '5', 'Alun Alun Simpang 7 Kudus', 'Jl. Simpang Tujuh, Kudus, Demaan, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah 59313', '2026-02-03 00:16:23', '2026-02-03 00:16:23'),
(5, '1', 'Rs Rehatta', 'Jl. Raya Kelet-Jepara No.Km.37, Karang Anyar, Kelet, Kec. Keling, Kabupaten Jepara, Jawa Tengah 59454', '2026-02-03 00:18:15', '2026-02-03 00:18:15'),
(6, '2', 'Stasiun Tawang', 'Tj. Mas, Kec. Semarang Utara, Kota Semarang, Jawa Tengah 50174', '2026-02-03 00:21:24', '2026-02-03 00:21:24'),
(7, '2', 'Rs Sultan Agung', 'Jl. Kaligawe Raya No.Km.4, Terboyo Kulon, Kec. Genuk, Kota Semarang, Jawa Tengah 50112', '2026-02-03 00:24:23', '2026-02-03 00:24:23'),
(8, '2', 'Pecinan Semarang', '2CGF+2XH, Kauman, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50188', '2026-02-03 00:30:20', '2026-02-03 00:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mas Admin', 'admin@gmail.com', NULL, '$2y$12$N/u/a8SDt6kXyWZMTkfSQ.iHosUyXekaHVzNpUYp84XnskB49Qvge', 'admin', NULL, '2026-01-29 20:34:15', '2026-01-29 20:34:15'),
(2, 'Mas Customer', 'customer@gmail.com', NULL, '$2y$12$T6KIl5jQI4Kwfg2yvEkece76YTFKI2zSzNmVoLIPllAE3rxlmFYxe', 'customer', NULL, '2026-01-29 20:34:15', '2026-01-29 20:34:15'),
(4, 'Memeey', 'Melianaa01@gmail.com', NULL, '$2y$12$Mzx0jx6tGzMpMRAwi0sDterGBvStSVb4cILAqLDSCEbWI9iVn.56a', 'customer', NULL, '2026-02-01 21:20:09', '2026-02-01 21:20:09');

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
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`);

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
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemesanan_tiket`
--
ALTER TABLE `pemesanan_tiket`
  ADD PRIMARY KEY (`id_pemesanan_tiket`);

--
-- Indexes for table `rute`
--
ALTER TABLE `rute`
  ADD PRIMARY KEY (`id_rute`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `titik_jemput_turun`
--
ALTER TABLE `titik_jemput_turun`
  ADD PRIMARY KEY (`id_titik_jemput_turun`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pemesanan_tiket`
--
ALTER TABLE `pemesanan_tiket`
  MODIFY `id_pemesanan_tiket` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rute`
--
ALTER TABLE `rute`
  MODIFY `id_rute` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `titik_jemput_turun`
--
ALTER TABLE `titik_jemput_turun`
  MODIFY `id_titik_jemput_turun` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
