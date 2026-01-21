-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Jan 2026 pada 13.15
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bengkel_profile`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `deskripsi`, `harga`, `stok`, `foto`, `status`, `created_at`) VALUES
(5, 'Oli Mesin Mobil 10W-40', 'Oli mesin 10W-40 berkualitas tinggi untuk menjaga performa mesin dan mengurangi gesekan.', 350000.00, 30, '1768625720_cbbd3b1664c7d3578d30.jpeg', 'aktif', '2026-01-17 12:49:09'),
(6, 'Filter Oli Mobil', 'Filter oli mobil untuk menjaga kebersihan sirkulasi oli dan memperpanjang umur mesin.', 75000.00, 40, '1768625739_ac72d0a049ebae234dfb.jpeg', 'aktif', '2026-01-17 12:49:09'),
(7, 'Busi Mobil Iridium', 'Busi iridium dengan pembakaran lebih sempurna dan usia pakai lebih lama.', 120000.00, 50, '1768625763_83a773407834e064054f.jpeg', 'aktif', '2026-01-17 12:49:09'),
(8, 'Aki Mobil 12V 45Ah', 'Aki mobil 12V 45Ah dengan daya starter kuat dan stabil.', 850000.00, 12, '1768625770_426fd4cc6c22a76f895a.jpeg', 'aktif', '2026-01-17 12:49:09'),
(9, 'Kampas Rem Depan', 'Kampas rem depan berkualitas tinggi untuk pengereman lebih pakem dan aman.', 280000.00, 20, '1768625780_09f030d4bd058461ce59.jpeg', 'aktif', '2026-01-17 12:49:09'),
(10, 'Lampu BiLED Projector 3 Inch', 'Lampu BiLED projector dengan cahaya terang, fokus, dan aman untuk malam hari.', 1250000.00, 8, '1768625790_3524ce4593c9ccb17857.jpeg', 'aktif', '2026-01-17 12:49:09'),
(11, 'Lampu LED Headlamp H4', 'Lampu LED headlamp soket H4, hemat daya dan pemasangan mudah.', 350000.00, 25, '1768625799_74e2460a0d991bc6dfa7.jpeg', 'aktif', '2026-01-17 12:49:09'),
(12, 'Relay Lampu Mobil Set', 'Relay lampu lengkap untuk menstabilkan arus dan melindungi kelistrikan mobil.', 150000.00, 30, '1768625811_4551065395a914d7dd40.jpeg', 'aktif', '2026-01-17 12:49:09'),
(13, 'DRL LED Mobil Universal', 'Lampu DRL LED universal untuk meningkatkan tampilan dan keamanan berkendara.', 250000.00, 15, '1768625819_c40a620f3e5c2c115190.jpeg', 'aktif', '2026-01-17 12:49:09'),
(14, 'Saklar Lampu Tambahan', 'Saklar tambahan untuk kontrol lampu LED, DRL, dan aksesoris kelistrikan.', 35000.00, 50, '1768625830_09c87748483ce02bd3d3.jpeg', 'aktif', '2026-01-17 12:49:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jasa`
--

CREATE TABLE `jasa` (
  `id_jasa` int(11) NOT NULL,
  `nama_jasa` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `estimasi_waktu` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jasa`
--

INSERT INTO `jasa` (`id_jasa`, `nama_jasa`, `deskripsi`, `harga`, `estimasi_waktu`, `foto`, `status`, `created_at`) VALUES
(4, 'Diagnosa Kelistrikan Kendaraan', 'Pengecekan dan perbaikan sistem kelistrikan kendaraan seperti lampu, starter, aki, sekring, kabel putus hingga ECU ringan. Menggunakan alat diagnosa modern dengan hasil analisa cepat dan akurat tanpa merusak kabel standar.', 150000.00, '30 - 60 menit', '1768619248_372680d7c9f3be97fcd0.jpeg', 'aktif', '2026-01-17 11:00:47'),
(5, 'Instalasi LED & BiLED', 'Pemasangan lampu LED, BiLED, projector, DRL, hazard dan foglamp dengan hasil rapi, fokus cahaya optimal serta sesuai standar keamanan. Dilengkapi garansi pemasangan.', 350000.00, '60 - 120 menit', '1768619258_14a7e6123949580b01da.jpg', 'aktif', '2026-01-17 11:00:47'),
(6, 'Servis & Perbaikan Umum', 'Layanan servis ringan hingga perbaikan komponen kendaraan untuk menjaga performa, keamanan dan kenyamanan berkendara. Ditangani oleh teknisi berpengalaman dengan sparepart berkualitas.', 250000.00, '60 - 180 menit', '1768619266_15bd2f0a10a2c26a02be.jpeg', 'aktif', '2026-01-17 11:00:47'),
(7, 'Modifikasi & Aksesoris Kendaraan', 'Modifikasi pencahayaan, penambahan kelistrikan dan pemasangan aksesoris kendaraan untuk tampilan lebih modern, elegan dan fungsional dengan instalasi aman dan rapi.', 500000.00, '120 - 240 menit', '1768619277_2a6c5c95ab308727b104.jpeg', 'aktif', '2026-01-17 11:00:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_bengkel`
--

CREATE TABLE `profil_bengkel` (
  `id_profil` int(11) NOT NULL,
  `nama_bengkel` varchar(150) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project`
--

CREATE TABLE `project` (
  `id_project` int(11) NOT NULL,
  `judul_project` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('publish','draft') DEFAULT 'publish',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `project`
--

INSERT INTO `project` (`id_project`, `judul_project`, `deskripsi`, `foto`, `tanggal`, `status`, `created_at`) VALUES
(3, 'Retrofit Lampu BiLED Honda Brio', 'Project upgrade pencahayaan dengan pemasangan projector BiLED pada Honda Brio. \r\n     Menghasilkan cahaya lebih terang, fokus, dan cutoff rapi sehingga meningkatkan \r\n     visibilitas malam hari tanpa menyilaukan pengendara lain.', '1768620804_45926b2c3794b2692730.jpeg', '2025-01-10', 'publish', '2026-01-17 11:32:06'),
(4, 'Instalasi BiLED Projector Toyota Avanza', 'Pemasangan lampu BiLED projector pada Toyota Avanza dengan setting fokus presisi. \r\n     Dilengkapi DRL dan auto high-low beam untuk kenyamanan dan keamanan berkendara.', '1768620901_15a676f07fdb8597dd8f.jpeg', '2025-01-12', 'publish', '2026-01-17 11:32:06'),
(5, 'Upgrade Lampu BiLED Mitsubishi Xpander', 'Upgrade sistem pencahayaan kendaraan menggunakan BiLED premium. \r\n     Cahaya lebih terang, merata, dan hemat daya dengan pemasangan rapi tanpa merusak kabel standar.', '1768620940_6a2b8007c70027d592f5.jpeg', '2025-01-14', 'publish', '2026-01-17 11:32:06'),
(6, 'Project BiLED Grand Max', 'Retrofit lampu BiLED custom pada mobil grand max untuk meningkatkan jarak pandang malam hari. \r\n     Desain lampu disesuaikan agar tetap estetis dan aman digunakan harian.', '1768621025_74f0e8da21c27ee3de92.jpeg', '2025-01-16', 'publish', '2026-01-17 11:32:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$sXOehMa3mAkAKGcJf0w4EOcJefbUEsaEDN.d3pjgyzs9TFed2rsh2', 'admin', 'aktif', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indeks untuk tabel `jasa`
--
ALTER TABLE `jasa`
  ADD PRIMARY KEY (`id_jasa`);

--
-- Indeks untuk tabel `profil_bengkel`
--
ALTER TABLE `profil_bengkel`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indeks untuk tabel `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id_project`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `jasa`
--
ALTER TABLE `jasa`
  MODIFY `id_jasa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `profil_bengkel`
--
ALTER TABLE `profil_bengkel`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `project`
--
ALTER TABLE `project`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
