-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 09, 2026 at 01:57 PM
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
-- Database: `garam_desa_wini`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `pesan` text NOT NULL,
  `metode` enum('antar','ambil') DEFAULT 'ambil',
  `alamat` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id_mitra` int(11) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_kerja_sama` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id_mitra`, `nama_perusahaan`, `alamat`, `no_hp`, `email`, `username`, `password`, `tanggal_kerja_sama`) VALUES
(1, 'PT Gemilang', 'Kakatua', '082235253927', 'gemilang@gmail.com', 'pt1', '$2y$10$BRtze0Y4zKpGEMJFZ3ewiuq8exScbXii.KLrbInlVQfinu9YLB6kK', '2026-06-08');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notif` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `role` enum('petani','mitra') NOT NULL,
  `pesan` text NOT NULL,
  `status_baca` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_pesanan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notif`, `id_user`, `role`, `pesan`, `status_baca`, `created_at`, `id_pesanan`) VALUES
(1, 3, 'petani', 'Pesanan baru masuk dari mitra', 0, '2026-06-09 11:11:59', 10),
(2, 1, 'mitra', 'Pesanan berhasil dibuat', 1, '2026-06-09 11:11:59', 10),
(3, 3, 'petani', 'Pesanan baru masuk dari mitra', 0, '2026-06-09 11:12:56', 11),
(4, 1, 'mitra', 'Pesanan berhasil dibuat', 1, '2026-06-09 11:12:56', 11);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_mitra` int(11) NOT NULL,
  `id_stok` int(11) NOT NULL,
  `jumlah_kg` decimal(10,2) NOT NULL,
  `nama_pemesan` varchar(100) DEFAULT NULL,
  `alamat_pemesan` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nomor_resi` varchar(100) DEFAULT NULL,
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  `waktu_kirim` datetime DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak','diproses','dikirim','selesai') DEFAULT 'menunggu',
  `status_pembayaran` enum('belum_bayar','menunggu_verifikasi','lunas') DEFAULT 'belum_bayar',
  `status_ulasan` tinyint(1) DEFAULT 0,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_mitra`, `id_stok`, `jumlah_kg`, `nama_pemesan`, `alamat_pemesan`, `latitude`, `longitude`, `metode_pembayaran`, `bukti_pembayaran`, `nomor_resi`, `tanggal_pesan`, `waktu_kirim`, `status`, `status_pembayaran`, `status_ulasan`, `catatan`) VALUES
(1, 1, 8, 50.00, 'ika', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'BRI Mobile', NULL, NULL, '2026-06-08 14:13:41', NULL, 'selesai', 'belum_bayar', 1, 'karung'),
(2, 1, 10, 60.00, 'dani', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'BRI Mobile', NULL, NULL, '2026-06-08 17:14:18', NULL, 'selesai', 'belum_bayar', 1, 'karung'),
(3, 1, 8, 70.00, 'iva', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'BRI Mobile', NULL, NULL, '2026-06-09 10:44:04', NULL, 'selesai', 'belum_bayar', 1, 'karung'),
(4, 1, 8, 40.00, 'janee', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 10:47:04', NULL, 'selesai', 'belum_bayar', 1, 'karung'),
(5, 1, 8, 90.00, 'marni', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 10:59:35', NULL, 'dikirim', 'belum_bayar', 0, 'karung'),
(6, 1, 10, 20.00, 'fani', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 11:07:17', NULL, 'disetujui', 'belum_bayar', 0, 'karung'),
(7, 1, 10, 10.00, 'juna', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 12:04:01', NULL, 'dikirim', 'belum_bayar', 0, 'karung'),
(8, 1, 10, 10.00, 'dani', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 12:56:51', NULL, 'selesai', 'belum_bayar', 0, 'karung'),
(9, 1, 8, 50.00, 'ega', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Transfer Bank', NULL, NULL, '2026-06-09 12:57:27', NULL, 'diproses', 'belum_bayar', 0, 'karung'),
(10, 1, 8, 60.00, 'mina', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Dana', NULL, NULL, '2026-06-09 13:11:59', NULL, 'menunggu', 'belum_bayar', 0, 'karung'),
(11, 1, 8, 50.00, 'oni', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'Gopay', NULL, NULL, '2026-06-09 13:12:56', NULL, 'menunggu', 'belum_bayar', 0, 'karung');

-- --------------------------------------------------------

--
-- Table structure for table `petani`
--

CREATE TABLE `petani` (
  `id_petani` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `bio` text DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_daftar` date DEFAULT curdate(),
  `lat` decimal(9,6) DEFAULT NULL,
  `lng` decimal(9,6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petani`
--

INSERT INTO `petani` (`id_petani`, `nama`, `bio`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `username`, `password`, `tanggal_daftar`, `lat`, `lng`) VALUES
(3, 'tifa', '', 'Perempuan', '2001-02-03', 'humusu', '081289980987', 'tifa@gmail.com', 'tifa', '$2y$10$xuSP84OGTE0n.Ga0OhNqVeadmXlkfTTPAF.Z5HcCrdFp/9XIX7HIO', '2026-06-08', 10.402100, 12.160700);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `jenis_garam` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `jenis_garam`, `deskripsi`, `gambar`) VALUES
(1, 'Garam Krosok', 'Garam alami kualitas terbaik', 'krosok.jpg'),
(2, 'Garam Halus', 'Garam halus kebutuhan rumah tangga', 'halus.jpg'),
(3, 'Garam Kasar', 'Garam kasar untuk industri', 'kasar.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `id_stok` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_petani` int(11) NOT NULL,
  `jumlah_kg` decimal(10,2) NOT NULL,
  `harga_per_kg` decimal(10,2) DEFAULT 0.00,
  `status` enum('tersedia','dipesan','terjual') DEFAULT 'tersedia',
  `tanggal_panen` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stok`
--

INSERT INTO `stok` (`id_stok`, `id_produk`, `id_petani`, `jumlah_kg`, `harga_per_kg`, `status`, `tanggal_panen`) VALUES
(8, 2, 3, 90.00, 5000.00, 'tersedia', '2026-02-02'),
(10, 1, 3, 0.00, 6000.00, 'dipesan', '2026-02-03');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pesanan`, `rating`, `komentar`, `created_at`) VALUES
(1, 1, 5, 'bagus', '2026-06-08 16:11:18'),
(2, 1, 5, 'bagus', '2026-06-08 17:47:10'),
(3, 2, 4, 'bagus', '2026-06-08 17:48:52'),
(4, 3, 3, 'beda yang datang', '2026-06-09 08:53:16'),
(5, 4, 5, 'sangat puas', '2026-06-09 09:09:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id_mitra`),
  ADD UNIQUE KEY `no_hp` (`no_hp`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notif`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `fk_pesanan_mitra` (`id_mitra`),
  ADD KEY `fk_pesanan_stok` (`id_stok`);

--
-- Indexes for table `petani`
--
ALTER TABLE `petani`
  ADD PRIMARY KEY (`id_petani`),
  ADD UNIQUE KEY `no_hp` (`no_hp`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_latlng` (`lat`,`lng`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`id_stok`),
  ADD KEY `fk_stok_produk` (`id_produk`),
  ADD KEY `fk_stok_petani` (`id_petani`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `fk_ulasan_pesanan` (`id_pesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `petani`
--
ALTER TABLE `petani`
  MODIFY `id_petani` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_mitra` FOREIGN KEY (`id_mitra`) REFERENCES `mitra` (`id_mitra`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_stok` FOREIGN KEY (`id_stok`) REFERENCES `stok` (`id_stok`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `stok`
--
ALTER TABLE `stok`
  ADD CONSTRAINT `fk_stok_petani` FOREIGN KEY (`id_petani`) REFERENCES `petani` (`id_petani`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stok_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `fk_ulasan_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
