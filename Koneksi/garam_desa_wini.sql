-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 23, 2026 at 09:17 AM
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
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama`, `email`, `created_at`) VALUES
(3, 'admin', 'admin123', 'Administrator', 'admin@garam.com', '2026-06-09 17:51:29');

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
  `nama_pemilik` varchar(100) DEFAULT NULL,
  `alamat` text NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tanggal_kerja_sama` date DEFAULT curdate(),
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_verified` tinyint(1) DEFAULT 0,
  `alasan_penolakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id_mitra`, `nama_perusahaan`, `nama_pemilik`, `alamat`, `deskripsi`, `no_hp`, `email`, `username`, `password`, `tanggal_kerja_sama`, `status`, `created_at`, `is_verified`, `alasan_penolakan`) VALUES
(3, 'pt cahaya merdeka', 'cahaya', 'Kakatua', 'jujur', '082239098786', 'cahaya@gmail.com', 'cahaya', '$2y$10$/s5pXPOzLtAxiGtracX6KuNR0mdp447jcV5.Qhm8EsdISw7I2LEt.', '2026-06-09', 'active', '2026-06-09 17:24:39', 1, NULL),
(6, 'lia', 'liaa', 'maol', '', '082098567435', 'lia@gmail.com', 'lia', '$2y$10$3p5ktivIw3Udfm.whp1fFun5t2pgzL1PjSKhbBkYmi3sps/6TpKWm', '2026-06-14', '', '2026-06-14 04:21:41', 1, NULL),
(9, 'ega', 'ega', 'maubeli', NULL, '081098890109', 'ega@gmail.com', 'ega', '$2y$10$DzwTe15BoPVig8j.5UYKZ.w3cru/nSTcWtbLMo7aeFQ2Q7wNO.Iti', '2026-06-18', '', '2026-06-17 22:45:35', 1, NULL),
(10, 'citra', 'citra', 'kakatua', NULL, '085234543218', 'citra@gmail.com', 'citra', '$2y$10$5PJ4u6jH54QJpUbq9vKzy.5J47v7nxz7vy8ye2dIcZ.8KiOLT7MHa', '2026-06-18', '', '2026-06-17 22:57:15', 1, NULL),
(11, 'sandi', 'sandi', 'maol', NULL, '08765432124', 'sandi@gmail.com', 'sandi', '$2y$10$Mf.b2.t2k/f7WGP.2.eW2..N01DacB45zdJ5zPf5ksXU8ccXVLtF2', '2026-06-20', '', '2026-06-20 13:36:42', 1, NULL),
(12, 'mentari', 'ronald', 'sion sasi', '', '08765432127', 'mentari@gmail.com', 'mentari', '$2y$10$nf7k1jNz.IZ5ulZfhpd2peW0YH.EcnjfF9bXafNNQFdS7wrXi5J4q', '2026-06-20', '', '2026-06-20 13:38:25', 1, NULL),
(13, 'zhang linghe', 'zhang jiawei', 'kakatua', NULL, '08765432126', 'linghe@gmail.com', 'linghe', '$2y$10$4H/.ZNYBHlckIwB/uDefFu/xTf9vspgu6PnqfgU3DBi22TkxbF8Ba', '2026-06-20', '', '2026-06-20 13:40:23', 1, NULL),
(14, 'JUNGKOOK', 'Jeon Jungkook', 'kakatua', NULL, '081098890100', 'jungkook@gmail.com', 'jungkook', '$2y$10$VYtKmKAYBagK.E0oIwreGOOZgo/twYD.KOdGCPxfaayWHQHdozdxG', '2026-06-20', '', '2026-06-20 13:41:54', 1, NULL),
(15, 'MINGYU', 'Kim Mingyu', 'maol', NULL, '082716293827', 'mingyu@gmail.com', 'mingyu', '$2y$10$8PxKxSVHFbKGOA.GbVq44u02Yicj8eUz1vPICPNa6MqINiYw1L39C', '2026-06-20', '', '2026-06-20 13:42:53', 1, NULL),
(16, 'XIE ZHENG', 'Yan Zheng', 'Kakatua', NULL, '087654323343', 'zheng@gmail.com', 'xie', '$2y$10$.WLJxKier3LLC5T9V4.AkOO0lRBIlifiXqnhjcOyebAbG/MXEcH0u', '2026-06-20', '', '2026-06-20 13:44:29', 1, NULL),
(17, 'iqbal', 'iqbal', 'kodim', NULL, '08128291827', 'iqbal@gmail.com', 'iqbal', '$2y$10$PCiBYj73I6bHv9Zkq.s.8OkE8aZWMtjX5azg1XAjNdGPFxwiQlVVu', '2026-06-20', '', '2026-06-20 13:47:05', 1, NULL),
(18, 'sandra', 'sandra', 'pasar lama', NULL, '082123890098', 'sandra@gmail.com', 'sandra', '$2y$10$V.Ojrd58rhBXhVr4PPp8yeTKHJulon9Uc/5FI2ZDsucMQg1DsqmuC', '2026-06-22', '', '2026-06-22 09:04:37', 1, NULL),
(19, 'yaya', 'yaya', 'pasar baru', NULL, '087678765678', 'yaya@gmail.com', 'yaya', '$2y$10$vZkkFrbfZBhWR2QM0XYUOOBEZjrZ0ehkPF0cOLDTd8cJ6Mctk6E2O', '2026-06-22', '', '2026-06-22 09:05:37', 1, NULL),
(20, 'gopal', 'gopal', 'dalahi', NULL, '081234098890', 'gopal@gmail', 'gopal', '$2y$10$zFd1qCMlvXmYfdUJ8i4FNuqIXSuUsrGEd7ExfLXnSCRP6lQ/aUi7y', '2026-06-22', '', '2026-06-22 09:07:57', 1, NULL),
(21, 'guntur', 'guntur dalung', 'taman kota', NULL, '08123800918', 'guntur@gmail.com', 'guntur', '$2y$10$fdqkMgqfTlh9vuI3/iGQoe/jK7sJAUCtl2uxjrJElc0pLcdaWpK/u', '2026-06-22', '', '2026-06-22 09:13:12', 1, NULL),
(22, 'juni', 'juni', 'sasi', NULL, '082123890876', 'juni@gmail.com', 'juni', '$2y$10$tPRMZAwLNhkJVLKpazbBd.PIb91omTpIAIzMZPgf4FWW5oSpc9Z0u', '2026-06-23', '', '2026-06-23 06:15:05', 1, NULL),
(23, 'bima', 'bima', 'maubeli', NULL, '082123098123', 'bima@gmail.com', 'bima', '$2y$10$CCCdcWMM9vvSWxwMj59XpejnAonSCZS1oXxvNlbEEYTeo.2PwNBei', '2026-06-23', '', '2026-06-23 06:16:56', 1, NULL);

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
  `id_pesanan` int(11) DEFAULT NULL,
  `jenis` varchar(50) DEFAULT 'umum',
  `id_referensi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notif`, `id_user`, `role`, `pesan`, `status_baca`, `created_at`, `id_pesanan`, `jenis`, `id_referensi`) VALUES
(5, 4, 'petani', '🆕 Pesanan baru #12 dari cahaya - Garam Krosok 50 kg (COD)', 1, '2026-06-09 16:25:57', NULL, 'pesanan_baru', 12),
(6, 3, 'mitra', '✅ Pesanan #12 berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-09 16:25:57', NULL, 'pesanan_dibuat', 12),
(7, 4, 'petani', '🆕 Pesanan baru #13 dari ega - Garam Halus 50 kg (COD)', 1, '2026-06-09 16:53:14', NULL, 'pesanan_baru', 13),
(8, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-09 16:53:14', NULL, 'pesanan_dibuat', 13),
(9, 3, 'mitra', '✅ Pesanan #13 telah disetujui oleh petani', 1, '2026-06-09 17:14:10', NULL, 'pesanan_disetujui', 13),
(10, 4, 'petani', '✅ Anda telah menyetujui pesanan #13', 1, '2026-06-09 17:14:10', NULL, 'update_status', 13),
(11, 3, 'mitra', '⚙️ Pesanan #13 sedang diproses oleh petani', 1, '2026-06-09 17:14:19', NULL, 'pesanan_diproses', 13),
(12, 4, 'petani', '⚙️ Pesanan #13 sedang diproses', 1, '2026-06-09 17:14:19', NULL, 'update_status', 13),
(13, 3, 'mitra', '🚚 Pesanan #13 sedang dalam perjalanan (dikirim)', 1, '2026-06-09 17:14:26', NULL, 'pesanan_dikirim', 13),
(14, 4, 'petani', '🚚 Pesanan #13 telah dikirim', 1, '2026-06-09 17:14:26', NULL, 'update_status', 13),
(15, 3, 'mitra', '✅ Pesanan #12 telah disetujui oleh petani', 1, '2026-06-09 17:15:11', NULL, 'pesanan_disetujui', 12),
(16, 4, 'petani', '✅ Anda telah menyetujui pesanan #12', 1, '2026-06-09 17:15:11', NULL, 'update_status', 12),
(17, 3, 'mitra', '⚙️ Pesanan #12 sedang diproses oleh petani', 1, '2026-06-09 17:15:18', NULL, 'pesanan_diproses', 12),
(18, 4, 'petani', '⚙️ Pesanan #12 sedang diproses', 1, '2026-06-09 17:15:18', NULL, 'update_status', 12),
(19, 3, 'mitra', '🚚 Pesanan #12 sedang dalam perjalanan (dikirim)', 1, '2026-06-09 17:15:23', NULL, 'pesanan_dikirim', 12),
(20, 4, 'petani', '🚚 Pesanan #12 telah dikirim', 1, '2026-06-09 17:15:23', NULL, 'update_status', 12),
(21, 3, 'mitra', '✅ Pesanan #13 telah selesai. Terima kasih!', 1, '2026-06-09 17:15:35', NULL, 'pesanan_selesai', 13),
(22, 4, 'petani', '✅ Pesanan #13 telah selesai', 1, '2026-06-09 17:15:35', NULL, 'update_status', 13),
(23, 4, 'petani', '⭐ Ulasan baru: 3/5 untuk pesanan #12', 1, '2026-06-09 19:22:15', NULL, 'ulasan', 12),
(24, 4, 'petani', '⭐ Ulasan baru: 5/5 untuk pesanan #13', 1, '2026-06-09 19:22:26', NULL, 'ulasan', 13),
(25, 4, 'petani', '🆕 Pesanan baru dari mama - Garam Kasar 60 kg (COD)', 1, '2026-06-09 19:59:15', NULL, 'pesanan_baru', 14),
(26, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-09 19:59:15', NULL, 'pesanan_dibuat', 14),
(27, 4, 'petani', '🆕 Pesanan baru dari lia - Garam Kasar 60 kg (COD)', 1, '2026-06-10 09:59:38', NULL, 'pesanan_baru', 15),
(28, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-10 09:59:38', NULL, 'pesanan_dibuat', 15),
(29, 3, 'mitra', '✅ Pesanan #15 telah disetujui oleh petani', 1, '2026-06-10 10:02:08', NULL, 'pesanan_disetujui', 15),
(30, 4, 'petani', '✅ Anda telah menyetujui pesanan #15', 1, '2026-06-10 10:02:08', NULL, 'update_status', 15),
(31, 3, 'mitra', '⚙️ Pesanan #15 sedang diproses oleh petani', 1, '2026-06-10 10:02:24', NULL, 'pesanan_diproses', 15),
(32, 4, 'petani', '⚙️ Pesanan #15 sedang diproses', 1, '2026-06-10 10:02:24', NULL, 'update_status', 15),
(33, 3, 'mitra', '🚚 Pesanan #15 sedang dalam perjalanan (dikirim)', 1, '2026-06-10 10:02:32', NULL, 'pesanan_dikirim', 15),
(34, 4, 'petani', '🚚 Pesanan #15 telah dikirim', 1, '2026-06-10 10:02:32', NULL, 'update_status', 15),
(35, 3, 'mitra', '✅ Pesanan #15 telah selesai. Terima kasih!', 1, '2026-06-10 10:03:32', NULL, 'pesanan_selesai', 15),
(36, 4, 'petani', '✅ Pesanan #15 telah selesai', 1, '2026-06-10 10:03:32', NULL, 'update_status', 15),
(37, 4, 'petani', '🆕 Pesanan baru dari Tifa - Garam Krosok 80 kg (COD)', 1, '2026-06-10 10:33:21', NULL, 'pesanan_baru', 16),
(38, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-10 10:33:21', NULL, 'pesanan_dibuat', 16),
(39, 3, 'mitra', '✅ Pesanan #16 telah disetujui oleh petani', 1, '2026-06-10 10:33:57', NULL, 'pesanan_disetujui', 16),
(40, 4, 'petani', '✅ Anda telah menyetujui pesanan #16', 1, '2026-06-10 10:33:57', NULL, 'update_status', 16),
(41, 3, 'mitra', '⚙️ Pesanan #16 sedang diproses oleh petani', 1, '2026-06-10 10:34:06', NULL, 'pesanan_diproses', 16),
(42, 4, 'petani', '⚙️ Pesanan #16 sedang diproses', 1, '2026-06-10 10:34:06', NULL, 'update_status', 16),
(43, 3, 'mitra', '🚚 Pesanan #16 sedang dalam perjalanan (dikirim)', 1, '2026-06-10 10:34:14', NULL, 'pesanan_dikirim', 16),
(44, 4, 'petani', '🚚 Pesanan #16 telah dikirim', 1, '2026-06-10 10:34:14', NULL, 'update_status', 16),
(45, 3, 'mitra', '✅ Pesanan #16 telah selesai. Terima kasih!', 1, '2026-06-10 10:35:13', NULL, 'pesanan_selesai', 16),
(46, 4, 'petani', '✅ Pesanan #16 telah selesai', 1, '2026-06-10 10:35:13', NULL, 'update_status', 16),
(47, 4, 'petani', '⭐ Ulasan baru untuk Garam Krosok: 4/5 ⭐⭐⭐⭐☆', 1, '2026-06-10 10:36:06', NULL, 'ulasan', 16),
(48, 3, 'mitra', '✅ Pesanan #14 telah disetujui oleh petani', 1, '2026-06-10 13:30:34', NULL, 'pesanan_disetujui', 14),
(49, 4, 'petani', '✅ Anda telah menyetujui pesanan #14', 1, '2026-06-10 13:30:34', NULL, 'update_status', 14),
(50, 3, 'mitra', '⚙️ Pesanan #14 sedang diproses oleh petani', 1, '2026-06-10 13:30:44', NULL, 'pesanan_diproses', 14),
(51, 4, 'petani', '⚙️ Pesanan #14 sedang diproses', 1, '2026-06-10 13:30:44', NULL, 'update_status', 14),
(52, 3, 'mitra', '🚚 Pesanan #14 sedang dalam perjalanan (dikirim)', 1, '2026-06-10 13:30:54', NULL, 'pesanan_dikirim', 14),
(53, 4, 'petani', '🚚 Pesanan #14 telah dikirim', 1, '2026-06-10 13:30:54', NULL, 'update_status', 14),
(54, 3, 'mitra', '✅ Pesanan #14 telah selesai. Terima kasih!', 1, '2026-06-10 13:31:03', NULL, 'pesanan_selesai', 14),
(55, 4, 'petani', '✅ Pesanan #14 telah selesai', 1, '2026-06-10 13:31:03', NULL, 'update_status', 14),
(56, 4, 'petani', '🆕 Pesanan baru dari ika rahma - Garam Halus 90 kg (COD)', 1, '2026-06-13 15:45:26', NULL, 'pesanan_baru', 17),
(57, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-13 15:45:26', NULL, 'pesanan_dibuat', 17),
(58, 3, 'mitra', '✅ Pesanan #17 telah disetujui oleh petani', 1, '2026-06-13 15:54:48', NULL, 'pesanan_disetujui', 17),
(59, 4, 'petani', '✅ Anda telah menyetujui pesanan #17', 1, '2026-06-13 15:54:48', NULL, 'update_status', 17),
(60, 3, 'mitra', 'Status pesanan #17 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-14 01:56:56', NULL, 'pesanan_update', 17),
(61, 3, 'mitra', '🚚 Pesanan #17 sedang dalam perjalanan (dikirim)', 1, '2026-06-14 01:57:15', NULL, 'pesanan_dikirim', 17),
(62, 4, 'petani', '🚚 Pesanan #17 telah dikirim', 1, '2026-06-14 01:57:15', NULL, 'update_status', 17),
(63, 3, 'mitra', '✅ Pesanan #17 telah selesai. Terima kasih!', 1, '2026-06-14 04:45:43', NULL, 'pesanan_selesai', 17),
(64, 4, 'petani', '✅ Pesanan #17 telah selesai', 1, '2026-06-14 04:45:43', NULL, 'update_status', 17),
(65, 4, 'petani', '⭐ Ulasan baru untuk Garam Halus: 3/5 ⭐⭐⭐☆☆', 1, '2026-06-14 04:46:55', NULL, 'ulasan', 17),
(66, 4, 'petani', '🆕 Pesanan baru dari ega - Garam Kasar 80 kg (COD)', 1, '2026-06-14 04:49:10', NULL, 'pesanan_baru', 18),
(67, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-14 04:49:10', NULL, 'pesanan_dibuat', 18),
(68, 7, 'petani', '🆕 Pesanan baru dari ega - Garam Krosok 110 kg (COD)', 1, '2026-06-14 05:43:49', NULL, 'pesanan_baru', 19),
(69, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-14 05:43:49', NULL, 'pesanan_dibuat', 19),
(70, 3, 'mitra', 'Status pesanan #19 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-14 05:44:30', NULL, 'pesanan_update', 19),
(71, 3, 'mitra', 'Status pesanan #19 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-14 05:50:19', NULL, 'pesanan_update', 19),
(72, 3, 'mitra', 'Status pesanan #19 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-14 05:50:37', NULL, 'pesanan_update', 19),
(73, 3, 'mitra', 'Status pesanan #19 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-14 05:55:17', NULL, 'pesanan_update', 19),
(74, 3, 'mitra', 'Status pesanan #19 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-14 05:58:39', NULL, 'pesanan_update', 19),
(75, 7, 'petani', '🆕 Pesanan baru dari ega - Garam Halus 60 kg (COD)', 1, '2026-06-14 06:00:22', NULL, 'pesanan_baru', 20),
(76, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-14 06:00:22', NULL, 'pesanan_dibuat', 20),
(77, 3, 'mitra', 'Status pesanan #20 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-14 06:01:16', NULL, 'pesanan_update', 20),
(78, 3, 'mitra', '⚙️ Pesanan #20 sedang diproses oleh petani', 1, '2026-06-14 06:03:06', NULL, 'pesanan_diproses', 20),
(79, 7, 'petani', '⚙️ Pesanan #20 sedang diproses', 1, '2026-06-14 06:03:06', NULL, 'update_status', 20),
(80, 3, 'mitra', 'Status pesanan #20 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-14 06:03:14', NULL, 'pesanan_update', 20),
(81, 3, 'mitra', 'Status pesanan #20 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-14 06:03:27', NULL, 'pesanan_update', 20),
(82, 3, 'mitra', '✅ Pesanan #18 telah disetujui oleh petani', 1, '2026-06-14 06:43:05', NULL, 'pesanan_disetujui', 18),
(83, 4, 'petani', '✅ Anda telah menyetujui pesanan #18', 1, '2026-06-14 06:43:05', NULL, 'update_status', 18),
(84, 3, 'mitra', 'Status pesanan #18 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-14 06:43:12', NULL, 'pesanan_update', 18),
(85, 3, 'mitra', 'Status pesanan #18 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-14 06:43:19', NULL, 'pesanan_update', 18),
(86, 3, 'mitra', 'Status pesanan #18 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-14 06:43:25', NULL, 'pesanan_update', 18),
(87, 7, 'petani', '🆕 Pesanan baru dari cahaya - Garam Krosok 80 kg (COD)', 1, '2026-06-16 01:22:17', NULL, 'pesanan_baru', 21),
(88, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-16 01:22:17', NULL, 'pesanan_dibuat', 21),
(89, 3, 'mitra', 'Status pesanan #21 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-16 01:23:15', NULL, 'pesanan_update', 21),
(90, 3, 'mitra', '⚙️ Pesanan #21 sedang diproses oleh petani', 1, '2026-06-16 01:23:44', NULL, 'pesanan_diproses', 21),
(91, 7, 'petani', '⚙️ Pesanan #21 sedang diproses', 1, '2026-06-16 01:23:44', NULL, 'update_status', 21),
(92, 3, 'mitra', 'Status pesanan #21 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-16 01:23:59', NULL, 'pesanan_update', 21),
(93, 3, 'mitra', 'Status pesanan #21 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-16 01:24:06', NULL, 'pesanan_update', 21),
(94, 4, 'petani', '⭐ Ulasan baru: 4/5 untuk pesanan #18', 1, '2026-06-16 01:32:31', NULL, 'ulasan', 18),
(95, 5, 'petani', '🆕 Pesanan baru dari cahaya - Garam Halus 40 kg (COD)', 1, '2026-06-16 04:41:09', NULL, 'pesanan_baru', 22),
(96, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-16 04:41:09', NULL, 'pesanan_dibuat', 22),
(97, 3, 'mitra', '✅ Pesanan #22 telah disetujui petani', 1, '2026-06-16 04:41:45', NULL, 'pesanan_disetujui', 22),
(98, 5, 'petani', '✅ Anda menyetujui pesanan #22', 1, '2026-06-16 04:41:45', NULL, 'pesanan_disetujui', 22),
(99, 3, 'mitra', 'Status pesanan #22 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-16 04:41:45', NULL, 'pesanan_update', 22),
(100, 3, 'mitra', '⚙️ Pesanan #22 sedang diproses', 1, '2026-06-16 04:41:52', NULL, 'pesanan_diproses', 22),
(101, 5, 'petani', '⚙️ Pesanan #22 sedang diproses', 1, '2026-06-16 04:41:52', NULL, 'pesanan_diproses', 22),
(102, 3, 'mitra', 'Status pesanan #22 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-16 04:41:52', NULL, 'pesanan_update', 22),
(103, 3, 'mitra', '🚚 Pesanan #22 telah dikirim', 1, '2026-06-16 04:42:02', NULL, 'pesanan_dikirim', 22),
(104, 5, 'petani', '🚚 Pesanan #22 telah dikirim', 1, '2026-06-16 04:42:02', NULL, 'pesanan_dikirim', 22),
(105, 3, 'mitra', '🚚 Pesanan #22 sedang dalam perjalanan (dikirim)', 1, '2026-06-16 04:42:02', NULL, 'pesanan_dikirim', 22),
(106, 5, 'petani', '🚚 Pesanan #22 telah dikirim', 1, '2026-06-16 04:42:02', NULL, 'update_status', 22),
(107, 3, 'mitra', '✅ Pesanan #22 telah selesai. Terima kasih!', 1, '2026-06-16 04:42:10', NULL, 'pesanan_selesai', 22),
(108, 5, 'petani', '✅ Pesanan #22 telah selesai', 1, '2026-06-16 04:42:10', NULL, 'pesanan_selesai', 22),
(109, 3, 'mitra', 'Status pesanan #22 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-16 04:42:10', NULL, 'pesanan_update', 22),
(110, 5, 'petani', '⭐ Ulasan baru untuk Garam Halus: 5/5 ⭐⭐⭐⭐⭐', 1, '2026-06-16 04:43:30', NULL, 'ulasan', 22),
(111, 5, 'petani', '🆕 Pesanan baru dari lia - Garam Halus 60 kg (COD)', 1, '2026-06-16 05:31:40', NULL, 'pesanan_baru', 23),
(112, 6, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-16 05:31:40', NULL, 'pesanan_dibuat', 23),
(113, 6, 'mitra', '✅ Pesanan #23 telah disetujui petani', 1, '2026-06-16 05:32:12', NULL, 'pesanan_disetujui', 23),
(114, 5, 'petani', '✅ Anda menyetujui pesanan #23', 1, '2026-06-16 05:32:12', NULL, 'pesanan_disetujui', 23),
(115, 6, 'mitra', 'Status pesanan #23 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-16 05:32:12', NULL, 'pesanan_update', 23),
(116, 6, 'mitra', '⚙️ Pesanan #23 sedang diproses', 1, '2026-06-16 05:32:28', NULL, 'pesanan_diproses', 23),
(117, 5, 'petani', '⚙️ Pesanan #23 sedang diproses', 1, '2026-06-16 05:32:28', NULL, 'pesanan_diproses', 23),
(118, 6, 'mitra', '⚙️ Pesanan #23 sedang diproses oleh petani', 1, '2026-06-16 05:32:28', NULL, 'pesanan_diproses', 23),
(119, 5, 'petani', '⚙️ Pesanan #23 sedang diproses', 1, '2026-06-16 05:32:28', NULL, 'update_status', 23),
(120, 6, 'mitra', '🚚 Pesanan #23 telah dikirim', 1, '2026-06-16 05:33:03', NULL, 'pesanan_dikirim', 23),
(121, 5, 'petani', '🚚 Pesanan #23 telah dikirim', 1, '2026-06-16 05:33:03', NULL, 'pesanan_dikirim', 23),
(122, 6, 'mitra', 'Status pesanan #23 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-16 05:33:03', NULL, 'pesanan_update', 23),
(123, 6, 'mitra', '✅ Pesanan #23 telah selesai. Terima kasih!', 1, '2026-06-16 05:34:08', NULL, 'pesanan_selesai', 23),
(124, 5, 'petani', '✅ Pesanan #23 telah selesai', 1, '2026-06-16 05:34:08', NULL, 'pesanan_selesai', 23),
(125, 6, 'mitra', '✅ Pesanan #23 telah selesai. Terima kasih!', 1, '2026-06-16 05:34:08', NULL, 'pesanan_selesai', 23),
(126, 5, 'petani', '✅ Pesanan #23 telah selesai', 1, '2026-06-16 05:34:08', NULL, 'update_status', 23),
(127, 5, 'petani', '⭐ Ulasan baru untuk Garam Halus: 3/5 ⭐⭐⭐☆☆', 1, '2026-06-16 05:35:00', NULL, 'ulasan', 23),
(128, 4, 'petani', '🆕 Pesanan baru dari lia - Garam Halus 70 kg (COD)', 1, '2026-06-16 10:14:15', NULL, 'pesanan_baru', 24),
(129, 6, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-16 10:14:15', NULL, 'pesanan_dibuat', 24),
(130, 6, 'mitra', '✅ Pesanan #24 telah disetujui petani', 1, '2026-06-16 10:15:04', NULL, 'pesanan_disetujui', 24),
(131, 4, 'petani', '✅ Anda menyetujui pesanan #24', 1, '2026-06-16 10:15:04', NULL, 'pesanan_disetujui', 24),
(132, 6, 'mitra', 'Status pesanan #24 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-16 10:15:04', NULL, 'pesanan_update', 24),
(133, 6, 'mitra', '⚙️ Pesanan #24 sedang diproses', 1, '2026-06-16 10:15:17', NULL, 'pesanan_diproses', 24),
(134, 4, 'petani', '⚙️ Pesanan #24 sedang diproses', 1, '2026-06-16 10:15:17', NULL, 'pesanan_diproses', 24),
(135, 6, 'mitra', '⚙️ Pesanan #24 sedang diproses oleh petani', 1, '2026-06-16 10:15:17', NULL, 'pesanan_diproses', 24),
(136, 4, 'petani', '⚙️ Pesanan #24 sedang diproses', 1, '2026-06-16 10:15:17', NULL, 'update_status', 24),
(137, 6, 'mitra', '🚚 Pesanan #24 telah dikirim', 1, '2026-06-16 10:15:31', NULL, 'pesanan_dikirim', 24),
(138, 4, 'petani', '🚚 Pesanan #24 telah dikirim', 1, '2026-06-16 10:15:31', NULL, 'pesanan_dikirim', 24),
(139, 6, 'mitra', '🚚 Pesanan #24 sedang dalam perjalanan (dikirim)', 1, '2026-06-16 10:15:31', NULL, 'pesanan_dikirim', 24),
(140, 4, 'petani', '🚚 Pesanan #24 telah dikirim', 1, '2026-06-16 10:15:31', NULL, 'update_status', 24),
(141, 6, 'mitra', '✅ Pesanan #24 telah selesai. Terima kasih!', 1, '2026-06-16 10:16:33', NULL, 'pesanan_selesai', 24),
(142, 4, 'petani', '✅ Pesanan #24 telah selesai', 1, '2026-06-16 10:16:33', NULL, 'pesanan_selesai', 24),
(143, 6, 'mitra', 'Status pesanan #24 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-16 10:16:33', NULL, 'pesanan_update', 24),
(144, 4, 'petani', '🆕 Pesanan baru dari cahaya - Garam Kasar 75 kg (COD)', 1, '2026-06-16 11:37:25', NULL, 'pesanan_baru', 25),
(145, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-16 11:37:25', NULL, 'pesanan_dibuat', 25),
(146, 5, 'petani', '🆕 Pesanan baru dari flavia - Garam Halus 10 kg (COD)', 1, '2026-06-17 09:55:04', NULL, 'pesanan_baru', 26),
(147, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-17 09:55:04', NULL, 'pesanan_dibuat', 26),
(148, 4, 'petani', '🆕 Pesanan baru dari citra - Garam Krosok 80 kg (COD)', 1, '2026-06-17 23:00:03', NULL, 'pesanan_baru', 27),
(149, 10, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-17 23:00:03', NULL, 'pesanan_dibuat', 27),
(150, 10, 'mitra', '✅ Pesanan #27 telah disetujui petani', 1, '2026-06-17 23:01:11', NULL, 'pesanan_disetujui', 27),
(151, 4, 'petani', '✅ Anda menyetujui pesanan #27', 1, '2026-06-17 23:01:11', NULL, 'pesanan_disetujui', 27),
(152, 10, 'mitra', 'Status pesanan #27 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-17 23:01:11', NULL, 'pesanan_update', 27),
(153, 10, 'mitra', '⚙️ Pesanan #27 sedang diproses', 1, '2026-06-17 23:01:33', NULL, 'pesanan_diproses', 27),
(154, 4, 'petani', '⚙️ Pesanan #27 sedang diproses', 1, '2026-06-17 23:01:33', NULL, 'pesanan_diproses', 27),
(155, 10, 'mitra', 'Status pesanan #27 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-17 23:01:33', NULL, 'pesanan_update', 27),
(156, 10, 'mitra', '🚚 Pesanan #27 telah dikirim', 1, '2026-06-17 23:04:41', NULL, 'pesanan_dikirim', 27),
(157, 4, 'petani', '🚚 Pesanan #27 telah dikirim', 1, '2026-06-17 23:04:41', NULL, 'pesanan_dikirim', 27),
(158, 10, 'mitra', '🚚 Pesanan #27 sedang dalam perjalanan (dikirim)', 1, '2026-06-17 23:04:41', NULL, 'pesanan_dikirim', 27),
(159, 4, 'petani', '🚚 Pesanan #27 telah dikirim', 1, '2026-06-17 23:04:41', NULL, 'update_status', 27),
(160, 10, 'mitra', '✅ Pesanan #27 telah selesai. Terima kasih!', 1, '2026-06-17 23:05:00', NULL, 'pesanan_selesai', 27),
(161, 4, 'petani', '✅ Pesanan #27 telah selesai', 1, '2026-06-17 23:05:00', NULL, 'pesanan_selesai', 27),
(162, 10, 'mitra', 'Status pesanan #27 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-17 23:05:00', NULL, 'pesanan_update', 27),
(163, 4, 'petani', '⭐ Ulasan baru: 5/5 untuk pesanan #27', 1, '2026-06-17 23:05:57', NULL, 'ulasan', 27),
(164, 3, 'mitra', '✅ Pesanan #25 telah disetujui petani', 1, '2026-06-20 13:50:04', NULL, 'pesanan_disetujui', 25),
(165, 4, 'petani', '✅ Anda menyetujui pesanan #25', 1, '2026-06-20 13:50:04', NULL, 'pesanan_disetujui', 25),
(166, 3, 'mitra', '✅ Pesanan #25 telah disetujui oleh petani', 1, '2026-06-20 13:50:04', NULL, 'pesanan_disetujui', 25),
(167, 4, 'petani', '✅ Anda telah menyetujui pesanan #25', 1, '2026-06-20 13:50:04', NULL, 'update_status', 25),
(168, 3, 'mitra', '⚙️ Pesanan #25 sedang diproses', 1, '2026-06-20 13:50:11', NULL, 'pesanan_diproses', 25),
(169, 4, 'petani', '⚙️ Pesanan #25 sedang diproses', 1, '2026-06-20 13:50:11', NULL, 'pesanan_diproses', 25),
(170, 3, 'mitra', 'Status pesanan #25 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 13:50:11', NULL, 'pesanan_update', 25),
(171, 3, 'mitra', '🚚 Pesanan #25 telah dikirim', 1, '2026-06-20 13:50:27', NULL, 'pesanan_dikirim', 25),
(172, 4, 'petani', '🚚 Pesanan #25 telah dikirim', 1, '2026-06-20 13:50:27', NULL, 'pesanan_dikirim', 25),
(173, 3, 'mitra', 'Status pesanan #25 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 13:50:27', NULL, 'pesanan_update', 25),
(174, 3, 'mitra', '✅ Pesanan #25 telah selesai. Terima kasih!', 1, '2026-06-20 13:50:32', NULL, 'pesanan_selesai', 25),
(175, 4, 'petani', '✅ Pesanan #25 telah selesai', 1, '2026-06-20 13:50:32', NULL, 'pesanan_selesai', 25),
(176, 3, 'mitra', 'Status pesanan #25 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 13:50:32', NULL, 'pesanan_update', 25),
(177, 24, 'petani', '🆕 Pesanan baru dari iqbal - Garam Krosok 75 kg (COD)', 1, '2026-06-20 14:07:12', NULL, 'pesanan_baru', 28),
(178, 17, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:07:12', NULL, 'pesanan_dibuat', 28),
(179, 5, 'petani', '🆕 Pesanan baru dari iqbal - Garam Halus 60 kg (COD)', 1, '2026-06-20 14:07:50', NULL, 'pesanan_baru', 29),
(180, 17, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:07:50', NULL, 'pesanan_dibuat', 29),
(181, 18, 'petani', '🆕 Pesanan baru dari yan zheng - Garam Krosok 65 kg (COD)', 1, '2026-06-20 14:09:23', NULL, 'pesanan_baru', 30),
(182, 16, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:09:23', NULL, 'pesanan_dibuat', 30),
(183, 4, 'petani', '🆕 Pesanan baru dari yan zheng - Garam Halus 55 kg (COD)', 1, '2026-06-20 14:10:08', NULL, 'pesanan_baru', 31),
(184, 16, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:10:08', NULL, 'pesanan_dibuat', 31),
(185, 17, 'petani', '🆕 Pesanan baru dari kim mingyu - Garam Krosok 70 kg (COD)', 1, '2026-06-20 14:10:57', NULL, 'pesanan_baru', 32),
(186, 15, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:10:57', NULL, 'pesanan_dibuat', 32),
(187, 26, 'petani', '🆕 Pesanan baru dari kim mingyu - Garam Halus 150 kg (COD)', 1, '2026-06-20 14:11:45', NULL, 'pesanan_baru', 33),
(188, 15, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:11:45', NULL, 'pesanan_dibuat', 33),
(189, 15, 'petani', '🆕 Pesanan baru dari jeon jungkook - Garam Krosok 250 kg (COD)', 1, '2026-06-20 14:12:34', NULL, 'pesanan_baru', 34),
(190, 14, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:12:34', NULL, 'pesanan_dibuat', 34),
(191, 25, 'petani', '🆕 Pesanan baru dari jeon jungkook - Garam Halus 370 kg (COD)', 1, '2026-06-20 14:13:06', NULL, 'pesanan_baru', 35),
(192, 14, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:13:06', NULL, 'pesanan_dibuat', 35),
(193, 15, 'petani', '🆕 Pesanan baru dari zhang jiawei - Garam Kasar 270 kg (COD)', 1, '2026-06-20 14:15:32', NULL, 'pesanan_baru', 36),
(194, 13, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:15:32', NULL, 'pesanan_dibuat', 36),
(195, 16, 'petani', '🆕 Pesanan baru dari sandi - Garam Kasar 50 kg (COD)', 1, '2026-06-20 14:16:31', NULL, 'pesanan_baru', 37),
(196, 11, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:16:31', NULL, 'pesanan_dibuat', 37),
(197, 19, 'petani', '🆕 Pesanan baru dari ega - Garam Kasar 45 kg (COD)', 1, '2026-06-20 14:17:48', NULL, 'pesanan_baru', 38),
(198, 9, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:17:48', NULL, 'pesanan_dibuat', 38),
(199, 20, 'petani', '🆕 Pesanan baru dari ronald - Garam Kasar 75 kg (COD)', 1, '2026-06-20 14:20:17', NULL, 'pesanan_baru', 39),
(200, 12, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 1, '2026-06-20 14:20:17', NULL, 'pesanan_dibuat', 39),
(201, 21, 'petani', '🆕 Pesanan baru dari citra - Garam Kasar 90 kg (COD)', 1, '2026-06-20 14:21:40', NULL, 'pesanan_baru', 40),
(202, 10, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:21:40', NULL, 'pesanan_dibuat', 40),
(203, 4, 'petani', '⭐ Ulasan baru untuk Garam Halus: 5/5 ⭐⭐⭐⭐⭐', 1, '2026-06-20 14:26:39', NULL, 'ulasan', 24),
(204, 22, 'petani', '🆕 Pesanan baru dari liaa - Garam Kasar 55 kg (COD)', 1, '2026-06-20 14:27:24', NULL, 'pesanan_baru', 41),
(205, 6, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:27:24', NULL, 'pesanan_dibuat', 41),
(206, 23, 'petani', '🆕 Pesanan baru dari cahaya - Garam Kasar 120 kg (COD)', 1, '2026-06-20 14:29:12', NULL, 'pesanan_baru', 42),
(207, 3, 'mitra', '✅ Pesanan berhasil dibuat (COD). Silakan cek status pesanan Anda.', 0, '2026-06-20 14:29:12', NULL, 'pesanan_dibuat', 42),
(208, 17, 'mitra', '✅ Pesanan #29 telah disetujui petani', 1, '2026-06-20 14:29:37', NULL, 'pesanan_disetujui', 29),
(209, 5, 'petani', '✅ Anda menyetujui pesanan #29', 1, '2026-06-20 14:29:37', NULL, 'pesanan_disetujui', 29),
(210, 17, 'mitra', '✅ Pesanan #29 telah disetujui oleh petani', 1, '2026-06-20 14:29:37', NULL, 'pesanan_disetujui', 29),
(211, 5, 'petani', '✅ Anda telah menyetujui pesanan #29', 1, '2026-06-20 14:29:37', NULL, 'update_status', 29),
(212, 17, 'mitra', '⚙️ Pesanan #29 sedang diproses', 1, '2026-06-20 14:29:45', NULL, 'pesanan_diproses', 29),
(213, 5, 'petani', '⚙️ Pesanan #29 sedang diproses', 1, '2026-06-20 14:29:45', NULL, 'pesanan_diproses', 29),
(214, 17, 'mitra', 'Status pesanan #29 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 14:29:45', NULL, 'pesanan_update', 29),
(215, 17, 'mitra', '🚚 Pesanan #29 telah dikirim', 1, '2026-06-20 14:29:51', NULL, 'pesanan_dikirim', 29),
(216, 5, 'petani', '🚚 Pesanan #29 telah dikirim', 1, '2026-06-20 14:29:51', NULL, 'pesanan_dikirim', 29),
(217, 17, 'mitra', 'Status pesanan #29 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 14:29:51', NULL, 'pesanan_update', 29),
(218, 17, 'mitra', '✅ Pesanan #29 telah selesai. Terima kasih!', 1, '2026-06-20 14:29:58', NULL, 'pesanan_selesai', 29),
(219, 5, 'petani', '✅ Pesanan #29 telah selesai', 1, '2026-06-20 14:29:58', NULL, 'pesanan_selesai', 29),
(220, 17, 'mitra', 'Status pesanan #29 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 14:29:58', NULL, 'pesanan_update', 29),
(221, 3, 'mitra', '✅ Pesanan #26 telah disetujui petani', 0, '2026-06-20 14:30:13', NULL, 'pesanan_disetujui', 26),
(222, 5, 'petani', '✅ Anda menyetujui pesanan #26', 1, '2026-06-20 14:30:13', NULL, 'pesanan_disetujui', 26),
(223, 3, 'mitra', '✅ Pesanan #26 telah disetujui oleh petani', 0, '2026-06-20 14:30:13', NULL, 'pesanan_disetujui', 26),
(224, 5, 'petani', '✅ Anda telah menyetujui pesanan #26', 1, '2026-06-20 14:30:13', NULL, 'update_status', 26),
(225, 3, 'mitra', '⚙️ Pesanan #26 sedang diproses', 0, '2026-06-20 14:30:21', NULL, 'pesanan_diproses', 26),
(226, 5, 'petani', '⚙️ Pesanan #26 sedang diproses', 1, '2026-06-20 14:30:21', NULL, 'pesanan_diproses', 26),
(227, 3, 'mitra', 'Status pesanan #26 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:30:21', NULL, 'pesanan_update', 26),
(228, 3, 'mitra', '🚚 Pesanan #26 telah dikirim', 0, '2026-06-20 14:30:26', NULL, 'pesanan_dikirim', 26),
(229, 5, 'petani', '🚚 Pesanan #26 telah dikirim', 1, '2026-06-20 14:30:26', NULL, 'pesanan_dikirim', 26),
(230, 3, 'mitra', 'Status pesanan #26 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:30:26', NULL, 'pesanan_update', 26),
(231, 16, 'mitra', '✅ Pesanan #31 telah disetujui petani', 1, '2026-06-20 14:31:23', NULL, 'pesanan_disetujui', 31),
(232, 4, 'petani', '✅ Anda menyetujui pesanan #31', 1, '2026-06-20 14:31:23', NULL, 'pesanan_disetujui', 31),
(233, 16, 'mitra', 'Status pesanan #31 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-20 14:31:23', NULL, 'pesanan_update', 31),
(234, 16, 'mitra', '⚙️ Pesanan #31 sedang diproses', 1, '2026-06-20 14:31:30', NULL, 'pesanan_diproses', 31),
(235, 4, 'petani', '⚙️ Pesanan #31 sedang diproses', 1, '2026-06-20 14:31:30', NULL, 'pesanan_diproses', 31),
(236, 16, 'mitra', 'Status pesanan #31 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 14:31:30', NULL, 'pesanan_update', 31),
(237, 16, 'mitra', '🚚 Pesanan #31 telah dikirim', 1, '2026-06-20 14:31:35', NULL, 'pesanan_dikirim', 31),
(238, 4, 'petani', '🚚 Pesanan #31 telah dikirim', 1, '2026-06-20 14:31:35', NULL, 'pesanan_dikirim', 31),
(239, 16, 'mitra', 'Status pesanan #31 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 14:31:35', NULL, 'pesanan_update', 31),
(240, 16, 'mitra', '✅ Pesanan #31 telah selesai. Terima kasih!', 1, '2026-06-20 14:31:41', NULL, 'pesanan_selesai', 31),
(241, 4, 'petani', '✅ Pesanan #31 telah selesai', 1, '2026-06-20 14:31:41', NULL, 'pesanan_selesai', 31),
(242, 16, 'mitra', 'Status pesanan #31 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 14:31:41', NULL, 'pesanan_update', 31),
(243, 15, 'mitra', '✅ Pesanan #33 telah disetujui petani', 0, '2026-06-20 14:32:08', NULL, 'pesanan_disetujui', 33),
(244, 26, 'petani', '✅ Anda menyetujui pesanan #33', 1, '2026-06-20 14:32:08', NULL, 'pesanan_disetujui', 33),
(245, 15, 'mitra', 'Status pesanan #33 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:32:08', NULL, 'pesanan_update', 33),
(246, 15, 'mitra', '⚙️ Pesanan #33 sedang diproses', 0, '2026-06-20 14:32:16', NULL, 'pesanan_diproses', 33),
(247, 26, 'petani', '⚙️ Pesanan #33 sedang diproses', 1, '2026-06-20 14:32:16', NULL, 'pesanan_diproses', 33),
(248, 15, 'mitra', 'Status pesanan #33 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:32:16', NULL, 'pesanan_update', 33),
(249, 15, 'mitra', '🚚 Pesanan #33 telah dikirim', 0, '2026-06-20 14:32:22', NULL, 'pesanan_dikirim', 33),
(250, 26, 'petani', '🚚 Pesanan #33 telah dikirim', 1, '2026-06-20 14:32:22', NULL, 'pesanan_dikirim', 33),
(251, 15, 'mitra', 'Status pesanan #33 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:32:22', NULL, 'pesanan_update', 33),
(252, 15, 'mitra', '✅ Pesanan #33 telah selesai. Terima kasih!', 0, '2026-06-20 14:32:27', NULL, 'pesanan_selesai', 33),
(253, 26, 'petani', '✅ Pesanan #33 telah selesai', 1, '2026-06-20 14:32:27', NULL, 'pesanan_selesai', 33),
(254, 15, 'mitra', 'Status pesanan #33 Anda telah diperbarui menjadi SELESAI', 0, '2026-06-20 14:32:27', NULL, 'pesanan_update', 33),
(255, 14, 'mitra', '✅ Pesanan #34 telah disetujui petani', 1, '2026-06-20 14:32:50', NULL, 'pesanan_disetujui', 34),
(256, 15, 'petani', '✅ Anda menyetujui pesanan #34', 1, '2026-06-20 14:32:50', NULL, 'pesanan_disetujui', 34),
(257, 14, 'mitra', 'Status pesanan #34 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-20 14:32:50', NULL, 'pesanan_update', 34),
(258, 14, 'mitra', '⚙️ Pesanan #34 sedang diproses', 1, '2026-06-20 14:32:56', NULL, 'pesanan_diproses', 34),
(259, 15, 'petani', '⚙️ Pesanan #34 sedang diproses', 1, '2026-06-20 14:32:56', NULL, 'pesanan_diproses', 34),
(260, 14, 'mitra', 'Status pesanan #34 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 14:32:56', NULL, 'pesanan_update', 34),
(261, 14, 'mitra', '🚚 Pesanan #34 telah dikirim', 1, '2026-06-20 14:33:02', NULL, 'pesanan_dikirim', 34),
(262, 15, 'petani', '🚚 Pesanan #34 telah dikirim', 1, '2026-06-20 14:33:02', NULL, 'pesanan_dikirim', 34),
(263, 14, 'mitra', 'Status pesanan #34 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 14:33:02', NULL, 'pesanan_update', 34),
(264, 14, 'mitra', '✅ Pesanan #34 telah selesai. Terima kasih!', 1, '2026-06-20 14:33:15', NULL, 'pesanan_selesai', 34),
(265, 15, 'petani', '✅ Pesanan #34 telah selesai', 1, '2026-06-20 14:33:15', NULL, 'pesanan_selesai', 34),
(266, 14, 'mitra', 'Status pesanan #34 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 14:33:15', NULL, 'pesanan_update', 34),
(267, 13, 'mitra', '✅ Pesanan #36 telah disetujui petani', 0, '2026-06-20 14:33:27', NULL, 'pesanan_disetujui', 36),
(268, 15, 'petani', '✅ Anda menyetujui pesanan #36', 1, '2026-06-20 14:33:27', NULL, 'pesanan_disetujui', 36),
(269, 13, 'mitra', 'Status pesanan #36 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:33:27', NULL, 'pesanan_update', 36),
(270, 13, 'mitra', '⚙️ Pesanan #36 sedang diproses', 0, '2026-06-20 14:33:32', NULL, 'pesanan_diproses', 36),
(271, 15, 'petani', '⚙️ Pesanan #36 sedang diproses', 1, '2026-06-20 14:33:32', NULL, 'pesanan_diproses', 36),
(272, 13, 'mitra', 'Status pesanan #36 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:33:32', NULL, 'pesanan_update', 36),
(273, 14, 'mitra', '✅ Pesanan #35 telah disetujui petani', 1, '2026-06-20 14:34:29', NULL, 'pesanan_disetujui', 35),
(274, 25, 'petani', '✅ Anda menyetujui pesanan #35', 1, '2026-06-20 14:34:29', NULL, 'pesanan_disetujui', 35),
(275, 14, 'mitra', 'Status pesanan #35 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-20 14:34:29', NULL, 'pesanan_update', 35),
(276, 14, 'mitra', '⚙️ Pesanan #35 sedang diproses', 1, '2026-06-20 14:34:36', NULL, 'pesanan_diproses', 35),
(277, 25, 'petani', '⚙️ Pesanan #35 sedang diproses', 1, '2026-06-20 14:34:36', NULL, 'pesanan_diproses', 35),
(278, 14, 'mitra', '⚙️ Pesanan #35 sedang diproses oleh petani', 1, '2026-06-20 14:34:36', NULL, 'pesanan_diproses', 35),
(279, 25, 'petani', '⚙️ Pesanan #35 sedang diproses', 1, '2026-06-20 14:34:36', NULL, 'update_status', 35),
(280, 14, 'mitra', '🚚 Pesanan #35 telah dikirim', 1, '2026-06-20 14:34:42', NULL, 'pesanan_dikirim', 35),
(281, 25, 'petani', '🚚 Pesanan #35 telah dikirim', 1, '2026-06-20 14:34:42', NULL, 'pesanan_dikirim', 35),
(282, 14, 'mitra', '🚚 Pesanan #35 sedang dalam perjalanan (dikirim)', 1, '2026-06-20 14:34:42', NULL, 'pesanan_dikirim', 35),
(283, 25, 'petani', '🚚 Pesanan #35 telah dikirim', 1, '2026-06-20 14:34:42', NULL, 'update_status', 35),
(284, 14, 'mitra', '✅ Pesanan #35 telah selesai. Terima kasih!', 1, '2026-06-20 14:34:49', NULL, 'pesanan_selesai', 35),
(285, 25, 'petani', '✅ Pesanan #35 telah selesai', 1, '2026-06-20 14:34:49', NULL, 'pesanan_selesai', 35),
(286, 14, 'mitra', '✅ Pesanan #35 telah selesai. Terima kasih!', 1, '2026-06-20 14:34:49', NULL, 'pesanan_selesai', 35),
(287, 25, 'petani', '✅ Pesanan #35 telah selesai', 1, '2026-06-20 14:34:49', NULL, 'update_status', 35),
(288, 17, 'mitra', '✅ Pesanan #28 telah disetujui petani', 1, '2026-06-20 14:35:03', NULL, 'pesanan_disetujui', 28),
(289, 24, 'petani', '✅ Anda menyetujui pesanan #28', 1, '2026-06-20 14:35:03', NULL, 'pesanan_disetujui', 28),
(290, 17, 'mitra', 'Status pesanan #28 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-20 14:35:03', NULL, 'pesanan_update', 28),
(291, 17, 'mitra', '⚙️ Pesanan #28 sedang diproses', 1, '2026-06-20 14:35:08', NULL, 'pesanan_diproses', 28),
(292, 24, 'petani', '⚙️ Pesanan #28 sedang diproses', 1, '2026-06-20 14:35:08', NULL, 'pesanan_diproses', 28),
(293, 17, 'mitra', 'Status pesanan #28 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 14:35:08', NULL, 'pesanan_update', 28),
(294, 17, 'mitra', '🚚 Pesanan #28 telah dikirim', 1, '2026-06-20 14:35:13', NULL, 'pesanan_dikirim', 28),
(295, 24, 'petani', '🚚 Pesanan #28 telah dikirim', 1, '2026-06-20 14:35:13', NULL, 'pesanan_dikirim', 28),
(296, 17, 'mitra', 'Status pesanan #28 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 14:35:13', NULL, 'pesanan_update', 28),
(297, 17, 'mitra', '✅ Pesanan #28 telah selesai. Terima kasih!', 1, '2026-06-20 14:35:18', NULL, 'pesanan_selesai', 28),
(298, 24, 'petani', '✅ Pesanan #28 telah selesai', 1, '2026-06-20 14:35:18', NULL, 'pesanan_selesai', 28),
(299, 17, 'mitra', 'Status pesanan #28 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 14:35:18', NULL, 'pesanan_update', 28),
(300, 3, 'mitra', '❌ Pesanan #42 ditolak petani', 0, '2026-06-20 14:35:34', NULL, 'pesanan_ditolak', 42),
(301, 23, 'petani', '❌ Anda menolak pesanan #42', 1, '2026-06-20 14:35:34', NULL, 'pesanan_ditolak', 42),
(302, 3, 'mitra', 'Status pesanan #42 Anda telah diperbarui menjadi DITOLAK', 0, '2026-06-20 14:35:34', NULL, 'pesanan_update', 42),
(303, 15, 'mitra', '✅ Pesanan #32 telah disetujui petani', 0, '2026-06-20 14:36:00', NULL, 'pesanan_disetujui', 32),
(304, 17, 'petani', '✅ Anda menyetujui pesanan #32', 1, '2026-06-20 14:36:00', NULL, 'pesanan_disetujui', 32),
(305, 15, 'mitra', 'Status pesanan #32 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:36:00', NULL, 'pesanan_update', 32),
(306, 15, 'mitra', '⚙️ Pesanan #32 sedang diproses', 0, '2026-06-20 14:36:05', NULL, 'pesanan_diproses', 32),
(307, 17, 'petani', '⚙️ Pesanan #32 sedang diproses', 1, '2026-06-20 14:36:05', NULL, 'pesanan_diproses', 32),
(308, 15, 'mitra', 'Status pesanan #32 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:36:05', NULL, 'pesanan_update', 32),
(309, 15, 'mitra', '🚚 Pesanan #32 telah dikirim', 0, '2026-06-20 14:36:11', NULL, 'pesanan_dikirim', 32),
(310, 17, 'petani', '🚚 Pesanan #32 telah dikirim', 1, '2026-06-20 14:36:11', NULL, 'pesanan_dikirim', 32),
(311, 15, 'mitra', 'Status pesanan #32 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:36:11', NULL, 'pesanan_update', 32),
(312, 6, 'mitra', '✅ Pesanan #41 telah disetujui petani', 0, '2026-06-20 14:36:57', NULL, 'pesanan_disetujui', 41),
(313, 22, 'petani', '✅ Anda menyetujui pesanan #41', 1, '2026-06-20 14:36:57', NULL, 'pesanan_disetujui', 41),
(314, 6, 'mitra', 'Status pesanan #41 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:36:57', NULL, 'pesanan_update', 41),
(315, 6, 'mitra', '⚙️ Pesanan #41 sedang diproses', 0, '2026-06-20 14:37:03', NULL, 'pesanan_diproses', 41),
(316, 22, 'petani', '⚙️ Pesanan #41 sedang diproses', 1, '2026-06-20 14:37:03', NULL, 'pesanan_diproses', 41),
(317, 6, 'mitra', 'Status pesanan #41 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:37:03', NULL, 'pesanan_update', 41),
(318, 6, 'mitra', '🚚 Pesanan #41 telah dikirim', 0, '2026-06-20 14:37:08', NULL, 'pesanan_dikirim', 41),
(319, 22, 'petani', '🚚 Pesanan #41 telah dikirim', 1, '2026-06-20 14:37:08', NULL, 'pesanan_dikirim', 41),
(320, 6, 'mitra', 'Status pesanan #41 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:37:08', NULL, 'pesanan_update', 41),
(321, 6, 'mitra', '✅ Pesanan #41 telah selesai. Terima kasih!', 0, '2026-06-20 14:37:13', NULL, 'pesanan_selesai', 41),
(322, 22, 'petani', '✅ Pesanan #41 telah selesai', 1, '2026-06-20 14:37:13', NULL, 'pesanan_selesai', 41),
(323, 6, 'mitra', 'Status pesanan #41 Anda telah diperbarui menjadi SELESAI', 0, '2026-06-20 14:37:13', NULL, 'pesanan_update', 41),
(324, 10, 'mitra', '✅ Pesanan #40 telah disetujui petani', 0, '2026-06-20 14:37:35', NULL, 'pesanan_disetujui', 40),
(325, 21, 'petani', '✅ Anda menyetujui pesanan #40', 1, '2026-06-20 14:37:35', NULL, 'pesanan_disetujui', 40),
(326, 10, 'mitra', 'Status pesanan #40 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:37:35', NULL, 'pesanan_update', 40),
(327, 10, 'mitra', '⚙️ Pesanan #40 sedang diproses', 0, '2026-06-20 14:37:40', NULL, 'pesanan_diproses', 40),
(328, 21, 'petani', '⚙️ Pesanan #40 sedang diproses', 1, '2026-06-20 14:37:40', NULL, 'pesanan_diproses', 40),
(329, 10, 'mitra', 'Status pesanan #40 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:37:40', NULL, 'pesanan_update', 40),
(330, 10, 'mitra', '🚚 Pesanan #40 telah dikirim', 0, '2026-06-20 14:37:45', NULL, 'pesanan_dikirim', 40),
(331, 21, 'petani', '🚚 Pesanan #40 telah dikirim', 1, '2026-06-20 14:37:45', NULL, 'pesanan_dikirim', 40),
(332, 10, 'mitra', 'Status pesanan #40 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:37:45', NULL, 'pesanan_update', 40),
(333, 10, 'mitra', '✅ Pesanan #40 telah selesai. Terima kasih!', 0, '2026-06-20 14:37:50', NULL, 'pesanan_selesai', 40),
(334, 21, 'petani', '✅ Pesanan #40 telah selesai', 1, '2026-06-20 14:37:50', NULL, 'pesanan_selesai', 40),
(335, 10, 'mitra', 'Status pesanan #40 Anda telah diperbarui menjadi SELESAI', 0, '2026-06-20 14:37:50', NULL, 'pesanan_update', 40),
(336, 11, 'mitra', '✅ Pesanan #37 telah disetujui petani', 0, '2026-06-20 14:38:08', NULL, 'pesanan_disetujui', 37),
(337, 16, 'petani', '✅ Anda menyetujui pesanan #37', 1, '2026-06-20 14:38:08', NULL, 'pesanan_disetujui', 37),
(338, 11, 'mitra', 'Status pesanan #37 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:38:08', NULL, 'pesanan_update', 37),
(339, 11, 'mitra', '⚙️ Pesanan #37 sedang diproses', 0, '2026-06-20 14:38:14', NULL, 'pesanan_diproses', 37),
(340, 16, 'petani', '⚙️ Pesanan #37 sedang diproses', 1, '2026-06-20 14:38:14', NULL, 'pesanan_diproses', 37),
(341, 11, 'mitra', 'Status pesanan #37 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:38:14', NULL, 'pesanan_update', 37),
(342, 12, 'mitra', '❌ Pesanan #39 ditolak petani', 1, '2026-06-20 14:38:48', NULL, 'pesanan_ditolak', 39),
(343, 20, 'petani', '❌ Anda menolak pesanan #39', 1, '2026-06-20 14:38:48', NULL, 'pesanan_ditolak', 39),
(344, 12, 'mitra', 'Status pesanan #39 Anda telah diperbarui menjadi DITOLAK', 1, '2026-06-20 14:38:48', NULL, 'pesanan_update', 39),
(345, 9, 'mitra', '✅ Pesanan #38 telah disetujui petani', 0, '2026-06-20 14:39:02', NULL, 'pesanan_disetujui', 38),
(346, 19, 'petani', '✅ Anda menyetujui pesanan #38', 1, '2026-06-20 14:39:02', NULL, 'pesanan_disetujui', 38),
(347, 9, 'mitra', 'Status pesanan #38 Anda telah diperbarui menjadi DISETUJUI', 0, '2026-06-20 14:39:02', NULL, 'pesanan_update', 38),
(348, 9, 'mitra', '⚙️ Pesanan #38 sedang diproses', 0, '2026-06-20 14:39:08', NULL, 'pesanan_diproses', 38),
(349, 19, 'petani', '⚙️ Pesanan #38 sedang diproses', 1, '2026-06-20 14:39:08', NULL, 'pesanan_diproses', 38),
(350, 9, 'mitra', 'Status pesanan #38 Anda telah diperbarui menjadi DIPROSES', 0, '2026-06-20 14:39:08', NULL, 'pesanan_update', 38),
(351, 9, 'mitra', '🚚 Pesanan #38 telah dikirim', 0, '2026-06-20 14:39:13', NULL, 'pesanan_dikirim', 38),
(352, 19, 'petani', '🚚 Pesanan #38 telah dikirim', 1, '2026-06-20 14:39:13', NULL, 'pesanan_dikirim', 38),
(353, 9, 'mitra', 'Status pesanan #38 Anda telah diperbarui menjadi DIKIRIM', 0, '2026-06-20 14:39:13', NULL, 'pesanan_update', 38),
(354, 9, 'mitra', '✅ Pesanan #38 telah selesai. Terima kasih!', 0, '2026-06-20 14:39:17', NULL, 'pesanan_selesai', 38),
(355, 19, 'petani', '✅ Pesanan #38 telah selesai', 1, '2026-06-20 14:39:17', NULL, 'pesanan_selesai', 38),
(356, 9, 'mitra', 'Status pesanan #38 Anda telah diperbarui menjadi SELESAI', 0, '2026-06-20 14:39:17', NULL, 'pesanan_update', 38),
(357, 16, 'mitra', '✅ Pesanan #30 telah disetujui petani', 1, '2026-06-20 14:39:33', NULL, 'pesanan_disetujui', 30),
(358, 18, 'petani', '✅ Anda menyetujui pesanan #30', 1, '2026-06-20 14:39:33', NULL, 'pesanan_disetujui', 30),
(359, 16, 'mitra', 'Status pesanan #30 Anda telah diperbarui menjadi DISETUJUI', 1, '2026-06-20 14:39:33', NULL, 'pesanan_update', 30),
(360, 16, 'mitra', '⚙️ Pesanan #30 sedang diproses', 1, '2026-06-20 14:39:39', NULL, 'pesanan_diproses', 30),
(361, 18, 'petani', '⚙️ Pesanan #30 sedang diproses', 1, '2026-06-20 14:39:39', NULL, 'pesanan_diproses', 30),
(362, 16, 'mitra', 'Status pesanan #30 Anda telah diperbarui menjadi DIPROSES', 1, '2026-06-20 14:39:39', NULL, 'pesanan_update', 30),
(363, 16, 'mitra', '🚚 Pesanan #30 telah dikirim', 1, '2026-06-20 14:39:46', NULL, 'pesanan_dikirim', 30),
(364, 18, 'petani', '🚚 Pesanan #30 telah dikirim', 1, '2026-06-20 14:39:46', NULL, 'pesanan_dikirim', 30),
(365, 16, 'mitra', 'Status pesanan #30 Anda telah diperbarui menjadi DIKIRIM', 1, '2026-06-20 14:39:46', NULL, 'pesanan_update', 30),
(366, 16, 'mitra', '✅ Pesanan #30 telah selesai. Terima kasih!', 1, '2026-06-20 14:39:51', NULL, 'pesanan_selesai', 30),
(367, 18, 'petani', '✅ Pesanan #30 telah selesai', 1, '2026-06-20 14:39:51', NULL, 'pesanan_selesai', 30),
(368, 16, 'mitra', 'Status pesanan #30 Anda telah diperbarui menjadi SELESAI', 1, '2026-06-20 14:39:51', NULL, 'pesanan_update', 30),
(369, 24, 'petani', '⭐ Ulasan baru untuk Garam Krosok: 5/5 ⭐⭐⭐⭐⭐', 0, '2026-06-20 14:41:23', NULL, 'ulasan', 28),
(370, 5, 'petani', '⭐ Ulasan baru: 5/5 untuk pesanan #29', 0, '2026-06-20 14:42:03', NULL, 'ulasan', 29),
(371, 18, 'petani', '⭐ Ulasan baru untuk Garam Krosok: 3/5 ⭐⭐⭐☆☆', 0, '2026-06-20 14:42:27', NULL, 'ulasan', 30),
(372, 25, 'petani', '⭐ Ulasan baru untuk Garam Halus: 5/5 ⭐⭐⭐⭐⭐', 0, '2026-06-20 14:42:48', NULL, 'ulasan', 35),
(373, 15, 'petani', '⭐ Ulasan baru: 5/5 untuk pesanan #34', 0, '2026-06-20 14:43:04', NULL, 'ulasan', 34);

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
(22, 3, 27, 40.00, 'cahaya', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44897011, 124.48058603, 'COD', NULL, NULL, '2026-06-16 06:41:09', NULL, 'selesai', 'lunas', 1, 'karung'),
(23, 6, 27, 60.00, 'lia', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44886200, 124.48052200, 'COD', NULL, NULL, '2026-06-16 07:31:40', NULL, 'selesai', 'lunas', 1, 'karung'),
(24, 6, 28, 70.00, 'lia', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44886200, 124.48052200, 'COD', NULL, NULL, '2026-06-16 12:14:15', NULL, 'selesai', 'lunas', 1, 'karung'),
(26, 3, 27, 10.00, 'flavia', 'Naiola, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.50717161, 124.50956598, 'COD', NULL, NULL, '2026-06-17 11:55:03', NULL, 'dikirim', 'belum_bayar', 0, 'menggunakan karung'),
(28, 17, 39, 75.00, 'iqbal', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:07:12', NULL, 'selesai', 'lunas', 1, 'karung'),
(29, 17, 27, 60.00, 'iqbal', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:07:50', NULL, 'selesai', 'lunas', 1, 'karung'),
(30, 16, 42, 65.00, 'yan zheng', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:09:23', NULL, 'selesai', 'lunas', 1, 'karung'),
(31, 16, 28, 55.00, 'yan zheng', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:10:08', NULL, 'selesai', 'lunas', 0, 'karung'),
(32, 15, 43, 70.00, 'kim mingyu', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:10:57', NULL, 'dikirim', 'belum_bayar', 0, 'karung'),
(33, 15, 34, 150.00, 'kim mingyu', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:11:45', NULL, 'selesai', 'lunas', 0, 'karung'),
(34, 14, 44, 250.00, 'jeon jungkook', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:12:34', NULL, 'selesai', 'lunas', 1, 'karung'),
(35, 14, 35, 370.00, 'jeon jungkook', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:13:06', NULL, 'selesai', 'lunas', 1, 'karung'),
(36, 13, 33, 270.00, 'zhang jiawei', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:15:32', NULL, 'diproses', 'belum_bayar', 0, 'karung'),
(37, 11, 45, 50.00, 'sandi', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:16:31', NULL, 'diproses', 'belum_bayar', 0, 'karung'),
(38, 9, 41, 45.00, 'ega', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44936850, 124.48074325, 'COD', NULL, NULL, '2026-06-20 16:17:48', NULL, 'selesai', 'lunas', 0, 'karung'),
(39, 12, 40, 75.00, 'ronald', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44936850, 124.48074325, 'COD', NULL, NULL, '2026-06-20 16:20:17', NULL, 'ditolak', 'belum_bayar', 0, 'karung'),
(40, 10, 38, 90.00, 'citra', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44936850, 124.48074325, 'COD', NULL, NULL, '2026-06-20 16:21:40', NULL, 'selesai', 'lunas', 0, 'karung'),
(41, 6, 37, 55.00, 'liaa', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44915400, 124.48053750, 'COD', NULL, NULL, '2026-06-20 16:27:24', NULL, 'selesai', 'lunas', 0, 'karung'),
(42, 3, 36, 120.00, 'cahaya', 'Kefamenanu, Timor Tengah Utara, East Nusa Tenggara, Lesser Sunda Islands, Indonesia', -9.44936850, 124.48074325, 'COD', NULL, NULL, '2026-06-20 16:29:12', NULL, 'ditolak', 'belum_bayar', 0, 'karung');

--
-- Triggers `pesanan`
--
DELIMITER $$
CREATE TRIGGER `notifikasi_perubahan_status` AFTER UPDATE ON `pesanan` FOR EACH ROW BEGIN
    DECLARE pesan_mitra VARCHAR(255);
    DECLARE pesan_petani VARCHAR(255);
    DECLARE id_petani_value INT;
    DECLARE jenis_notif VARCHAR(50);
    
    IF OLD.status != NEW.status THEN
        
        SELECT id_petani INTO id_petani_value 
        FROM stok WHERE id_stok = NEW.id_stok LIMIT 1;
        
        -- PESAN BERDASARKAN STATUS
        IF NEW.status = 'menunggu' THEN
            SET pesan_mitra = CONCAT('? Pesanan #', NEW.id_pesanan, ' telah dibuat, menunggu konfirmasi petani');
            SET pesan_petani = CONCAT('? Pesanan baru #', NEW.id_pesanan, ' dari ', NEW.nama_pemesan);
            SET jenis_notif = 'pesanan_baru';
            
        ELSEIF NEW.status = 'disetujui' THEN
            SET pesan_mitra = CONCAT('✅ Pesanan #', NEW.id_pesanan, ' telah disetujui petani');
            SET pesan_petani = CONCAT('✅ Anda menyetujui pesanan #', NEW.id_pesanan);
            SET jenis_notif = 'pesanan_disetujui';
            
        ELSEIF NEW.status = 'diproses' THEN
            SET pesan_mitra = CONCAT('⚙️ Pesanan #', NEW.id_pesanan, ' sedang diproses');
            SET pesan_petani = CONCAT('⚙️ Pesanan #', NEW.id_pesanan, ' sedang diproses');
            SET jenis_notif = 'pesanan_diproses';
            
        ELSEIF NEW.status = 'dikirim' THEN
            SET pesan_mitra = CONCAT('? Pesanan #', NEW.id_pesanan, ' telah dikirim');
            SET pesan_petani = CONCAT('? Pesanan #', NEW.id_pesanan, ' telah dikirim');
            SET jenis_notif = 'pesanan_dikirim';
            
        ELSEIF NEW.status = 'selesai' THEN
            SET pesan_mitra = CONCAT('✅ Pesanan #', NEW.id_pesanan, ' telah selesai. Terima kasih!');
            SET pesan_petani = CONCAT('✅ Pesanan #', NEW.id_pesanan, ' telah selesai');
            SET jenis_notif = 'pesanan_selesai';
            
        ELSEIF NEW.status = 'ditolak' THEN
            SET pesan_mitra = CONCAT('❌ Pesanan #', NEW.id_pesanan, ' ditolak petani');
            SET pesan_petani = CONCAT('❌ Anda menolak pesanan #', NEW.id_pesanan);
            SET jenis_notif = 'pesanan_ditolak';
        END IF;
        
        -- KIRIM NOTIFIKASI KE MITRA
        IF pesan_mitra IS NOT NULL THEN
            INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
            VALUES (NEW.id_mitra, 'mitra', pesan_mitra, jenis_notif, NEW.id_pesanan, NOW(), 0);
        END IF;
        
        -- KIRIM NOTIFIKASI KE PETANI
        IF pesan_petani IS NOT NULL AND id_petani_value IS NOT NULL THEN
            INSERT INTO notifikasi (id_user, role, pesan, jenis, id_referensi, created_at, status_baca)
            VALUES (id_petani_value, 'petani', pesan_petani, jenis_notif, NEW.id_pesanan, NOW(), 0);
        END IF;
        
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_pembayaran_lunas` BEFORE UPDATE ON `pesanan` FOR EACH ROW BEGIN
    IF NEW.status = 'selesai' AND OLD.status != 'selesai' THEN
        SET NEW.status_pembayaran = 'lunas';
    END IF;
END
$$
DELIMITER ;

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
  `lng` decimal(9,6) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_verified` tinyint(1) DEFAULT 0,
  `alasan_penolakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petani`
--

INSERT INTO `petani` (`id_petani`, `nama`, `bio`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `username`, `password`, `tanggal_daftar`, `lat`, `lng`, `status`, `created_at`, `is_verified`, `alasan_penolakan`) VALUES
(4, 'zaki', 'penjual garam berkualitas dan bagus', 'Laki-laki', '2001-09-09', 'humusu', '082235253927', 'zaki@gmail.com', 'zaki', '$2y$10$a1ESB5esiPY2/WtAy25bduaNWbeBEd3dzVzuA.xRrZwothu6Fr3Ra', '2026-06-09', 10.402100, 12.160700, 'active', '2026-06-09 17:24:39', 1, NULL),
(5, 'bao you', '', 'Laki-laki', '2005-09-10', '', '082235398217', 'hasnahida872@gmail.com', 'baoyu', '$2y$10$zZkcmOlL6EKf.i5qK/GR1uxQFxmN6Z.3HNK.IpNebhxTrB588YYYe', '2026-06-14', 0.000000, 0.000000, 'active', '2026-06-14 01:58:15', 1, NULL),
(15, 'ika', NULL, NULL, NULL, 'humusu', '081980245867', 'ika@gmail.com', 'ika', '$2y$10$KZWjjFOqc/EBqAYI.CP3MeOgD74Zd4mCri71IX.9ztN458iPEUw7G', '2026-06-18', NULL, NULL, 'active', '2026-06-17 22:41:53', 1, NULL),
(16, 'iva', NULL, NULL, NULL, 'humusu', '082098917656', 'iva@gmail.com', 'iva', '$2y$10$YNVSSONflZ8D/ZOvnjj0EeppanBHUD8UID2me.cdfOEc83HGAj.Ia', '2026-06-18', NULL, NULL, 'active', '2026-06-17 22:48:33', 1, NULL),
(17, 'fahira', NULL, NULL, NULL, 'humusu', '081890298017', 'fahira@gmail.com', 'fahira', '$2y$10$uG/GPgqOZkPmLX9JU1cCbu/XBD5ZqWlHXbNIqQ.hGesYfipMNP2Ua', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:26:01', 1, NULL),
(18, 'mina', NULL, NULL, NULL, 'humusu', '085849337374', 'mina@gmail.com', 'mina', '$2y$10$ExnWt7YySJ8pwPrmzaq7YuaGPfFLNYZu3irNE6ffWYgf4cPZAEKri', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:27:33', 1, NULL),
(19, 'rina', NULL, NULL, NULL, 'humusu', '085243334112', 'rina@gmail.com', 'rina', '$2y$10$/sCiEl5ShhYiz1AFxxQBqOeTRLewFsgZUVsOwSbsLsaLD0Bzw8u4G', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:28:17', 1, NULL),
(20, 'surya', NULL, NULL, NULL, 'humusu', '085243334113', 'surya@gmail.com', 'surya', '$2y$10$Vd2rb9Sv1KGDpMdQ/V6.p.uA8TJtEzHZoZMwqcTEN5xH81TBtmQ1q', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:29:31', 1, NULL),
(21, 'he suye', NULL, NULL, NULL, 'humusu', '085243334114', 'hesuye@gmail.com', 'he suye', '$2y$10$GSqBIAKgnARHQt9rswIzreJP53hEAaLzxgPuSo/uxf0AiJs8PFesS', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:30:24', 1, NULL),
(22, 'jira', NULL, NULL, NULL, 'humusu', '085243334115', 'jira@gmail.com', 'jira', '$2y$10$jGd2Rd/KToIddFMgRKq00uFlca8w83aVNUiL4D7FHAPkGUxewgxpq', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:31:01', 1, NULL),
(23, 'tania', NULL, NULL, NULL, 'humusu', '085243334116', 'tania@gmail.com', 'tania', '$2y$10$7y.A0EUH9Wf5dg5M9HoG6eHND0qeU1wbGsHvrBVVsfoIklusRzylK', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:31:35', 1, NULL),
(24, 'vina', NULL, NULL, NULL, 'humusu', '082281928172', 'vina@gmail.com', 'vina', '$2y$10$7nqk.uJ5Va0BjCwqeM6ZUuUAZjnRBwqkk6MAiBLxwLcLpB0FO/EkC', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:33:15', 1, NULL),
(25, 'sifa', NULL, NULL, NULL, 'humusu', '087654321234', 'sifa@gmail.com', 'sifa', '$2y$10$UbfLTVYMlJG0c/bZT4S1P./zPuKxMEqRCu55qjUtvKfT6.KjTfMGO', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:33:58', 1, NULL),
(26, 'gading', NULL, NULL, NULL, 'humusu', '087678909876', 'gading@gmail.com', 'gading', '$2y$10$M6VGqewvQHVkGeMv.ZKGPuq8z071x11PwuWLQJ6AG.KUWKf2I6LZq', '2026-06-20', NULL, NULL, 'active', '2026-06-20 13:35:36', 1, NULL),
(27, 'ana', NULL, NULL, NULL, 'humusu', '087890987890', 'ana@gmail.com', 'ana', '$2y$10$ImS/mgAnxskSy.sl64ChtOKuwyNWN7bPV28an.lZglOpOvtz0ljAa', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:51:40', 1, NULL),
(28, 'atifa', NULL, NULL, NULL, 'humusu', '081098098098', 'atifa@gmail.com', 'atifa', '$2y$10$nhVLlcovjEuNUl//JMZvquS6qgyhvQTrijYPr15Nut6d3RtObj0BC', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:52:35', 1, NULL),
(29, 'familia', NULL, NULL, NULL, 'humusu', '08223909098', 'familia@gmail.com', 'familia', '$2y$10$j.7bcG7iLFbeK70M.fbvDutUReYW1WmYTJl7L.tsSDLmlgONpM0t2', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:53:29', 1, NULL),
(30, 'saver', NULL, NULL, NULL, 'humusu', '087123098726', 'saver@gmail.com', 'saver', '$2y$10$QTmqCpEl.hLY1tH1CXkkN.kki2QIvGc5fPEUP3KavKwtaatGWYN2O', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:55:39', 1, NULL),
(31, 'bela', NULL, NULL, NULL, 'humusu', '082123876567', 'bela@gmail.com', 'bela', '$2y$10$UYHCh3bQNi7HIjt3BevDXeDALITXNr3SLQWYYxeMBHM4ZLzLhZvae', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:56:16', 1, NULL),
(32, 'retno', NULL, NULL, NULL, 'humusu', '082376543213', 'retno@gmail.com', 'retno', '$2y$10$K7Iyh0Y2zNjOjiQ1.AoMlexVcEp4H6B/0RV9sl5JNDXOiJNnk5c7e', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:57:16', 1, NULL),
(33, 'flavia', NULL, NULL, NULL, 'humusu', '081209890890', 'flavia@gmail.com', 'flavia', '$2y$10$VmnbLppWiFqzfxriL/sSy.imojJMDE51ol71Ty92nyXKlq8JgM/SW', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:58:41', 1, NULL),
(34, 'elga', NULL, NULL, NULL, 'humusu', '082123234234', 'elga@gmail.com', 'elga', '$2y$10$m0dFu3cGcgQ6u6KESLosIO3NA/hAfRDQIC/JWWz3CYIOak6EnVavy', '2026-06-22', NULL, NULL, 'active', '2026-06-22 08:59:21', 1, NULL),
(35, 'jaya', NULL, NULL, NULL, 'humusu', '082234567787', 'jaya@gmail.com', 'jaya', '$2y$10$PXtFiUtjUf1QemB7M/0bC.3uy9DCycrL/H1M7EIv4ZinqVKzJE7QO', '2026-06-22', NULL, NULL, 'active', '2026-06-22 09:00:30', 1, NULL),
(36, 'rani', NULL, NULL, NULL, 'humusu', '082379098789', 'rani@gmail.com', 'rani', '$2y$10$9Tn37jQkh8w0OQB8zfTkIOAF.8U/RLt0EqCjYIV/lc4nH6XOd4MkG', '2026-06-22', NULL, NULL, 'active', '2026-06-22 09:01:08', 1, NULL),
(37, 'marni', NULL, NULL, NULL, 'humusu', '081278098123', 'marni@gmail.com', 'marni', '$2y$10$UPtWug3b3vKA2W0Iah6z.uz//0MP5OIQ6qVKcd9/gmwUAg3qhXx2e', '2026-06-22', NULL, NULL, 'active', '2026-06-22 09:01:43', 1, NULL);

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
(27, 2, 5, 330.00, 5000.00, 'tersedia', '2026-06-03'),
(28, 2, 4, 575.00, 5000.00, 'tersedia', '2026-06-03'),
(33, 3, 15, 580.00, 7000.00, 'tersedia', '2026-06-05'),
(34, 2, 26, 350.00, 5000.00, 'tersedia', '2026-06-03'),
(35, 2, 25, 30.00, 5000.00, 'tersedia', '2026-06-03'),
(36, 3, 23, 580.00, 7000.00, 'tersedia', '2026-06-04'),
(37, 3, 22, 745.00, 7000.00, 'tersedia', '2026-06-03'),
(38, 3, 21, 260.00, 7000.00, 'tersedia', '2026-06-05'),
(39, 1, 24, 395.00, 7000.00, 'tersedia', '2026-06-07'),
(40, 3, 20, 625.00, 7000.00, 'tersedia', '2026-06-05'),
(41, 3, 19, 515.00, 7000.00, 'tersedia', '2026-06-04'),
(42, 1, 18, 725.00, 6000.00, 'tersedia', '2026-06-03'),
(43, 1, 17, 360.00, 6000.00, 'tersedia', '2026-06-05'),
(44, 1, 15, 610.00, 6000.00, 'tersedia', '2026-06-03'),
(45, 3, 16, 710.00, 7000.00, 'tersedia', '2026-06-04');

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
(11, 22, 5, 'bagus', '2026-06-16 04:43:29'),
(12, 23, 3, 'baik\r\n', '2026-06-16 05:35:00'),
(14, 24, 5, 'bagus\r\n', '2026-06-20 14:26:39'),
(15, 28, 5, 'sangat baik\r\n', '2026-06-20 14:41:23'),
(16, 29, 5, 'sangat baik', '2026-06-20 14:42:03'),
(17, 30, 3, 'pas', '2026-06-20 14:42:27'),
(18, 35, 5, 'bagus\r\n', '2026-06-20 14:42:48'),
(19, 34, 5, 'aku cinta kamu', '2026-06-20 14:43:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=374;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `petani`
--
ALTER TABLE `petani`
  MODIFY `id_petani` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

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
