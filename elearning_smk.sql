-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 03, 2026 at 06:19 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elearning_smk`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_meetings`
--

CREATE TABLE `absensi_meetings` (
  `id` bigint UNSIGNED NOT NULL,
  `meeting_id` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `waktu_masuk` timestamp NULL DEFAULT NULL,
  `waktu_keluar` timestamp NULL DEFAULT NULL,
  `durasi` int DEFAULT NULL,
  `status` enum('hadir','terlambat','tidak_hadir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hadir',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_admin`
--

CREATE TABLE `aktivitas_admin` (
  `id` bigint UNSIGNED NOT NULL,
  `aksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aktivitas_admin`
--

INSERT INTO `aktivitas_admin` (`id`, `aksi`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Update', 'Mengubah data DataPendidik', '2026-04-03 23:13:37', '2026-04-03 23:13:37'),
(2, 'Hapus', 'Menghapus data DataPendidik', '2026-04-03 23:13:46', '2026-04-03 23:13:46'),
(3, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-03 23:14:32', '2026-04-03 23:14:32'),
(4, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-03 23:27:53', '2026-04-03 23:27:53'),
(5, 'Tambah', 'Menambahkan data MataPelajaran', '2026-04-03 23:28:18', '2026-04-03 23:28:18'),
(6, 'Hapus', 'Menghapus data Kelas', '2026-04-03 23:28:30', '2026-04-03 23:28:30'),
(7, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-03 23:58:41', '2026-04-03 23:58:41'),
(8, 'Update', 'Mengubah data DataPendidik', '2026-04-03 23:58:52', '2026-04-03 23:58:52'),
(9, 'Hapus', 'Menghapus data DataPendidik', '2026-04-03 23:59:00', '2026-04-03 23:59:00'),
(10, 'Tambah', 'Menambahkan data MataPelajaran', '2026-04-03 23:59:50', '2026-04-03 23:59:50'),
(11, 'Update', 'Mengubah data MataPelajaran', '2026-04-03 23:59:59', '2026-04-03 23:59:59'),
(12, 'Hapus', 'Menghapus data MataPelajaran', '2026-04-04 00:00:03', '2026-04-04 00:00:03'),
(13, 'Tambah', 'Menambahkan data Kelas', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(14, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(15, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(16, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(17, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(18, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(19, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(20, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(21, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(22, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(23, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(24, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(25, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(26, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(27, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(28, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(29, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(30, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(31, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(32, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(33, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(34, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(35, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(36, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(37, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(38, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(39, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(40, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(41, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(42, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(43, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 00:00:44', '2026-04-04 00:00:44'),
(44, 'Update', 'Mengubah data Kelas', '2026-04-04 00:00:58', '2026-04-04 00:00:58'),
(45, 'Hapus', 'Menghapus data Kelas', '2026-04-04 00:01:04', '2026-04-04 00:01:04'),
(46, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-04 00:01:35', '2026-04-04 00:01:35'),
(47, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-04 00:01:47', '2026-04-04 00:01:47'),
(48, 'Hapus', 'Menghapus data DataPendidik', '2026-04-04 00:02:36', '2026-04-04 00:02:36'),
(49, 'Update', 'Mengubah data DataPendidik', '2026-04-04 06:17:08', '2026-04-04 06:17:08'),
(50, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-04 06:40:50', '2026-04-04 06:40:50'),
(51, 'Update', 'Mengubah data DataPendidik', '2026-04-04 06:40:59', '2026-04-04 06:40:59'),
(52, 'Hapus', 'Menghapus data DataPendidik', '2026-04-04 06:41:03', '2026-04-04 06:41:03'),
(53, 'Update', 'Mengubah data MataPelajaran', '2026-04-04 06:41:21', '2026-04-04 06:41:21'),
(54, 'Tambah', 'Menambahkan data MataPelajaran', '2026-04-04 06:41:40', '2026-04-04 06:41:40'),
(55, 'Hapus', 'Menghapus data MataPelajaran', '2026-04-04 06:41:44', '2026-04-04 06:41:44'),
(56, 'Tambah', 'Menambahkan data Kelas', '2026-04-04 06:42:18', '2026-04-04 06:42:18'),
(57, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(58, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(59, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(60, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(61, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(62, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(63, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(64, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(65, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(66, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(67, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(68, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(69, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(70, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(71, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(72, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(73, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:23', '2026-04-04 06:42:23'),
(74, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(75, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(76, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(77, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(78, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(79, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(80, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(81, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(82, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(83, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(84, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(85, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(86, 'Tambah', 'Menambahkan data Siswa', '2026-04-04 06:42:24', '2026-04-04 06:42:24'),
(87, 'Update', 'Mengubah data Kelas', '2026-04-04 06:42:35', '2026-04-04 06:42:35'),
(88, 'Hapus', 'Menghapus data Kelas', '2026-04-04 06:42:40', '2026-04-04 06:42:40'),
(89, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-04 06:44:21', '2026-04-04 06:44:21'),
(90, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-04 06:46:27', '2026-04-04 06:46:27'),
(91, 'Hapus', 'Menghapus data DataPendidik', '2026-04-05 07:31:42', '2026-04-05 07:31:42'),
(92, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-05 07:32:11', '2026-04-05 07:32:11'),
(93, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:33:57', '2026-04-05 07:33:57'),
(94, 'Tambah', 'Menambahkan data Kelas', '2026-04-05 07:34:24', '2026-04-05 07:34:24'),
(95, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:30', '2026-04-05 07:34:30'),
(96, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:30', '2026-04-05 07:34:30'),
(97, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:31', '2026-04-05 07:34:31'),
(98, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:31', '2026-04-05 07:34:31'),
(99, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:31', '2026-04-05 07:34:31'),
(100, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:32', '2026-04-05 07:34:32'),
(101, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:32', '2026-04-05 07:34:32'),
(102, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:33', '2026-04-05 07:34:33'),
(103, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:33', '2026-04-05 07:34:33'),
(104, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:34', '2026-04-05 07:34:34'),
(105, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:34', '2026-04-05 07:34:34'),
(106, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:35', '2026-04-05 07:34:35'),
(107, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:35', '2026-04-05 07:34:35'),
(108, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:36', '2026-04-05 07:34:36'),
(109, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:36', '2026-04-05 07:34:36'),
(110, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:37', '2026-04-05 07:34:37'),
(111, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:37', '2026-04-05 07:34:37'),
(112, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:38', '2026-04-05 07:34:38'),
(113, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:38', '2026-04-05 07:34:38'),
(114, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:39', '2026-04-05 07:34:39'),
(115, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:39', '2026-04-05 07:34:39'),
(116, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:40', '2026-04-05 07:34:40'),
(117, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:40', '2026-04-05 07:34:40'),
(118, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:41', '2026-04-05 07:34:41'),
(119, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:41', '2026-04-05 07:34:41'),
(120, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:42', '2026-04-05 07:34:42'),
(121, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:42', '2026-04-05 07:34:42'),
(122, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:43', '2026-04-05 07:34:43'),
(123, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:44', '2026-04-05 07:34:44'),
(124, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:34:44', '2026-04-05 07:34:44'),
(125, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:38:58', '2026-04-05 07:38:58'),
(126, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:39:01', '2026-04-05 07:39:01'),
(127, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:39:04', '2026-04-05 07:39:04'),
(128, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:39:07', '2026-04-05 07:39:07'),
(129, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:39:10', '2026-04-05 07:39:10'),
(130, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:39:13', '2026-04-05 07:39:13'),
(131, 'Tambah', 'Menambahkan data Kelas', '2026-04-05 07:39:52', '2026-04-05 07:39:52'),
(132, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:53', '2026-04-05 07:39:53'),
(133, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:53', '2026-04-05 07:39:53'),
(134, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:54', '2026-04-05 07:39:54'),
(135, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:55', '2026-04-05 07:39:55'),
(136, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:55', '2026-04-05 07:39:55'),
(137, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:56', '2026-04-05 07:39:56'),
(138, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:56', '2026-04-05 07:39:56'),
(139, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:57', '2026-04-05 07:39:57'),
(140, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:57', '2026-04-05 07:39:57'),
(141, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:58', '2026-04-05 07:39:58'),
(142, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:58', '2026-04-05 07:39:58'),
(143, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:59', '2026-04-05 07:39:59'),
(144, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:39:59', '2026-04-05 07:39:59'),
(145, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:00', '2026-04-05 07:40:00'),
(146, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:00', '2026-04-05 07:40:00'),
(147, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:01', '2026-04-05 07:40:01'),
(148, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:01', '2026-04-05 07:40:01'),
(149, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:02', '2026-04-05 07:40:02'),
(150, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:02', '2026-04-05 07:40:02'),
(151, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:03', '2026-04-05 07:40:03'),
(152, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:03', '2026-04-05 07:40:03'),
(153, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:03', '2026-04-05 07:40:03'),
(154, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:04', '2026-04-05 07:40:04'),
(155, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:04', '2026-04-05 07:40:04'),
(156, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:05', '2026-04-05 07:40:05'),
(157, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:05', '2026-04-05 07:40:05'),
(158, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:06', '2026-04-05 07:40:06'),
(159, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:06', '2026-04-05 07:40:06'),
(160, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:07', '2026-04-05 07:40:07'),
(161, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:40:07', '2026-04-05 07:40:07'),
(162, 'Hapus', 'Menghapus data Kelas', '2026-04-05 07:46:46', '2026-04-05 07:46:46'),
(163, 'Tambah', 'Menambahkan data Kelas', '2026-04-05 07:47:02', '2026-04-05 07:47:02'),
(164, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:06', '2026-04-05 07:47:06'),
(165, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:06', '2026-04-05 07:47:06'),
(166, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:07', '2026-04-05 07:47:07'),
(167, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:07', '2026-04-05 07:47:07'),
(168, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:08', '2026-04-05 07:47:08'),
(169, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:08', '2026-04-05 07:47:08'),
(170, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:09', '2026-04-05 07:47:09'),
(171, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:09', '2026-04-05 07:47:09'),
(172, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:10', '2026-04-05 07:47:10'),
(173, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:10', '2026-04-05 07:47:10'),
(174, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:11', '2026-04-05 07:47:11'),
(175, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:11', '2026-04-05 07:47:11'),
(176, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:12', '2026-04-05 07:47:12'),
(177, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:12', '2026-04-05 07:47:12'),
(178, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:13', '2026-04-05 07:47:13'),
(179, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:13', '2026-04-05 07:47:13'),
(180, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:14', '2026-04-05 07:47:14'),
(181, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:14', '2026-04-05 07:47:14'),
(182, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:15', '2026-04-05 07:47:15'),
(183, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:15', '2026-04-05 07:47:15'),
(184, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:16', '2026-04-05 07:47:16'),
(185, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:16', '2026-04-05 07:47:16'),
(186, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:17', '2026-04-05 07:47:17'),
(187, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:17', '2026-04-05 07:47:17'),
(188, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:18', '2026-04-05 07:47:18'),
(189, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:18', '2026-04-05 07:47:18'),
(190, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:19', '2026-04-05 07:47:19'),
(191, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:19', '2026-04-05 07:47:19'),
(192, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:20', '2026-04-05 07:47:20'),
(193, 'Tambah', 'Menambahkan data Siswa', '2026-04-05 07:47:20', '2026-04-05 07:47:20'),
(194, 'Update', 'Mengubah data DataPendidik', '2026-04-05 07:48:44', '2026-04-05 07:48:44'),
(195, 'Hapus', 'Menghapus data DataPendidik', '2026-04-05 07:49:02', '2026-04-05 07:49:02'),
(196, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-05 07:49:27', '2026-04-05 07:49:27'),
(197, 'Update', 'Mengubah data DataPendidik', '2026-04-05 07:54:15', '2026-04-05 07:54:15'),
(198, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-05 07:56:25', '2026-04-05 07:56:25'),
(199, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-05 07:56:35', '2026-04-05 07:56:35'),
(200, 'Update', 'Mengubah data DataPendidik', '2026-04-06 06:38:43', '2026-04-06 06:38:43'),
(201, 'Tambah', 'Menambahkan data Kelas', '2026-04-07 20:18:02', '2026-04-07 20:18:02'),
(202, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:08', '2026-04-07 20:18:08'),
(203, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:08', '2026-04-07 20:18:08'),
(204, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:09', '2026-04-07 20:18:09'),
(205, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:09', '2026-04-07 20:18:09'),
(206, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:10', '2026-04-07 20:18:10'),
(207, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:10', '2026-04-07 20:18:10'),
(208, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:11', '2026-04-07 20:18:11'),
(209, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:11', '2026-04-07 20:18:11'),
(210, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:11', '2026-04-07 20:18:11'),
(211, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:12', '2026-04-07 20:18:12'),
(212, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:12', '2026-04-07 20:18:12'),
(213, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:13', '2026-04-07 20:18:13'),
(214, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:14', '2026-04-07 20:18:14'),
(215, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:14', '2026-04-07 20:18:14'),
(216, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:15', '2026-04-07 20:18:15'),
(217, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:15', '2026-04-07 20:18:15'),
(218, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:16', '2026-04-07 20:18:16'),
(219, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:16', '2026-04-07 20:18:16'),
(220, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:17', '2026-04-07 20:18:17'),
(221, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:17', '2026-04-07 20:18:17'),
(222, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:18', '2026-04-07 20:18:18'),
(223, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:18', '2026-04-07 20:18:18'),
(224, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:19', '2026-04-07 20:18:19'),
(225, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:19', '2026-04-07 20:18:19'),
(226, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:20', '2026-04-07 20:18:20'),
(227, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:20', '2026-04-07 20:18:20'),
(228, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:21', '2026-04-07 20:18:21'),
(229, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:21', '2026-04-07 20:18:21'),
(230, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:22', '2026-04-07 20:18:22'),
(231, 'Tambah', 'Menambahkan data Siswa', '2026-04-07 20:18:22', '2026-04-07 20:18:22'),
(232, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-07 20:18:59', '2026-04-07 20:18:59'),
(233, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-09 20:42:24', '2026-04-09 20:42:24'),
(234, 'Hapus', 'Menghapus data DataPendidik', '2026-04-09 20:48:14', '2026-04-09 20:48:14'),
(235, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-10 11:35:40', '2026-04-10 11:35:40'),
(236, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-10 11:37:28', '2026-04-10 11:37:28'),
(237, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-13 02:19:40', '2026-04-13 02:19:40'),
(238, 'Update', 'Mengubah data MataPelajaran', '2026-04-13 02:28:07', '2026-04-13 02:28:07'),
(239, 'Update', 'Mengubah data MataPelajaran', '2026-04-13 02:28:17', '2026-04-13 02:28:17'),
(240, 'Update', 'Mengubah data MataPelajaran', '2026-04-13 02:28:26', '2026-04-13 02:28:26'),
(241, 'Update', 'Mengubah data MataPelajaran', '2026-04-13 02:28:33', '2026-04-13 02:28:33'),
(242, 'Update', 'Mengubah data MataPelajaran', '2026-04-13 02:28:39', '2026-04-13 02:28:39'),
(243, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-13 08:44:54', '2026-04-13 08:44:54'),
(244, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-13 12:30:13', '2026-04-13 12:30:13'),
(245, 'Hapus', 'Menghapus data DataPendidik', '2026-04-14 09:30:55', '2026-04-14 09:30:55'),
(246, 'Hapus', 'Menghapus data DataPendidik', '2026-04-14 09:31:00', '2026-04-14 09:31:00'),
(247, 'Hapus', 'Menghapus data DataPendidik', '2026-04-14 09:31:03', '2026-04-14 09:31:03'),
(248, 'Update', 'Mengubah data Kelas', '2026-04-14 09:31:24', '2026-04-14 09:31:24'),
(249, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-23 04:07:29', '2026-04-23 04:07:29'),
(250, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-23 04:07:42', '2026-04-23 04:07:42'),
(251, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-24 03:13:37', '2026-04-24 03:13:37'),
(252, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-24 03:14:47', '2026-04-24 03:14:47'),
(253, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-24 03:56:21', '2026-04-24 03:56:21'),
(254, 'Tambah', 'Menambahkan data Kelas', '2026-04-24 12:24:58', '2026-04-24 12:24:58'),
(255, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:04', '2026-04-24 12:25:04'),
(256, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:05', '2026-04-24 12:25:05'),
(257, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:05', '2026-04-24 12:25:05'),
(258, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:06', '2026-04-24 12:25:06'),
(259, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:06', '2026-04-24 12:25:06'),
(260, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:07', '2026-04-24 12:25:07'),
(261, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:07', '2026-04-24 12:25:07'),
(262, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:08', '2026-04-24 12:25:08'),
(263, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:08', '2026-04-24 12:25:08'),
(264, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:09', '2026-04-24 12:25:09'),
(265, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:09', '2026-04-24 12:25:09'),
(266, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:10', '2026-04-24 12:25:10'),
(267, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:10', '2026-04-24 12:25:10'),
(268, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:11', '2026-04-24 12:25:11'),
(269, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:11', '2026-04-24 12:25:11'),
(270, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:12', '2026-04-24 12:25:12'),
(271, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:12', '2026-04-24 12:25:12'),
(272, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:13', '2026-04-24 12:25:13'),
(273, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:13', '2026-04-24 12:25:13'),
(274, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:14', '2026-04-24 12:25:14'),
(275, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:14', '2026-04-24 12:25:14'),
(276, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:15', '2026-04-24 12:25:15'),
(277, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:15', '2026-04-24 12:25:15'),
(278, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:16', '2026-04-24 12:25:16'),
(279, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:16', '2026-04-24 12:25:16'),
(280, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:17', '2026-04-24 12:25:17'),
(281, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:17', '2026-04-24 12:25:17'),
(282, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:18', '2026-04-24 12:25:18'),
(283, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:18', '2026-04-24 12:25:18'),
(284, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:19', '2026-04-24 12:25:19'),
(285, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:19', '2026-04-24 12:25:19'),
(286, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:19', '2026-04-24 12:25:19'),
(287, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:20', '2026-04-24 12:25:20'),
(288, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:20', '2026-04-24 12:25:20'),
(289, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:25:21', '2026-04-24 12:25:21'),
(290, 'Hapus', 'Menghapus data Kelas', '2026-04-24 12:27:26', '2026-04-24 12:27:26'),
(291, 'Tambah', 'Menambahkan data Kelas', '2026-04-24 12:35:58', '2026-04-24 12:35:58'),
(292, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:35:59', '2026-04-24 12:35:59'),
(293, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:35:59', '2026-04-24 12:35:59'),
(294, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:00', '2026-04-24 12:36:00'),
(295, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:00', '2026-04-24 12:36:00'),
(296, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:01', '2026-04-24 12:36:01'),
(297, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:01', '2026-04-24 12:36:01'),
(298, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:02', '2026-04-24 12:36:02'),
(299, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:02', '2026-04-24 12:36:02'),
(300, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:03', '2026-04-24 12:36:03'),
(301, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:03', '2026-04-24 12:36:03'),
(302, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:04', '2026-04-24 12:36:04'),
(303, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:04', '2026-04-24 12:36:04'),
(304, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:05', '2026-04-24 12:36:05'),
(305, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:05', '2026-04-24 12:36:05'),
(306, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:06', '2026-04-24 12:36:06'),
(307, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:06', '2026-04-24 12:36:06'),
(308, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:07', '2026-04-24 12:36:07'),
(309, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:07', '2026-04-24 12:36:07'),
(310, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:08', '2026-04-24 12:36:08'),
(311, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:08', '2026-04-24 12:36:08'),
(312, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:09', '2026-04-24 12:36:09'),
(313, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:09', '2026-04-24 12:36:09'),
(314, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:10', '2026-04-24 12:36:10'),
(315, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:10', '2026-04-24 12:36:10'),
(316, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:11', '2026-04-24 12:36:11'),
(317, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:11', '2026-04-24 12:36:11'),
(318, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:12', '2026-04-24 12:36:12'),
(319, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:12', '2026-04-24 12:36:12'),
(320, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:13', '2026-04-24 12:36:13'),
(321, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:13', '2026-04-24 12:36:13'),
(322, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:14', '2026-04-24 12:36:14'),
(323, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:14', '2026-04-24 12:36:14'),
(324, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:15', '2026-04-24 12:36:15'),
(325, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:15', '2026-04-24 12:36:15'),
(326, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:36:16', '2026-04-24 12:36:16'),
(327, 'Hapus', 'Menghapus data Kelas', '2026-04-24 12:37:41', '2026-04-24 12:37:41'),
(328, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:53', '2026-04-24 12:37:53'),
(329, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:53', '2026-04-24 12:37:53'),
(330, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:54', '2026-04-24 12:37:54'),
(331, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:54', '2026-04-24 12:37:54'),
(332, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:55', '2026-04-24 12:37:55'),
(333, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:55', '2026-04-24 12:37:55'),
(334, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:56', '2026-04-24 12:37:56'),
(335, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:56', '2026-04-24 12:37:56'),
(336, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:57', '2026-04-24 12:37:57'),
(337, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:57', '2026-04-24 12:37:57'),
(338, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:58', '2026-04-24 12:37:58'),
(339, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:58', '2026-04-24 12:37:58'),
(340, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:59', '2026-04-24 12:37:59'),
(341, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:37:59', '2026-04-24 12:37:59'),
(342, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:00', '2026-04-24 12:38:00'),
(343, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:01', '2026-04-24 12:38:01'),
(344, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:01', '2026-04-24 12:38:01'),
(345, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:02', '2026-04-24 12:38:02'),
(346, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:02', '2026-04-24 12:38:02'),
(347, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:03', '2026-04-24 12:38:03'),
(348, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:03', '2026-04-24 12:38:03'),
(349, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:04', '2026-04-24 12:38:04'),
(350, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:04', '2026-04-24 12:38:04'),
(351, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:05', '2026-04-24 12:38:05'),
(352, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:05', '2026-04-24 12:38:05'),
(353, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:06', '2026-04-24 12:38:06'),
(354, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:06', '2026-04-24 12:38:06'),
(355, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:07', '2026-04-24 12:38:07'),
(356, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:07', '2026-04-24 12:38:07'),
(357, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:08', '2026-04-24 12:38:08'),
(358, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:08', '2026-04-24 12:38:08'),
(359, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:09', '2026-04-24 12:38:09'),
(360, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:09', '2026-04-24 12:38:09'),
(361, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:10', '2026-04-24 12:38:10'),
(362, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 12:38:10', '2026-04-24 12:38:10'),
(363, 'Hapus', 'Menghapus data Kelas', '2026-04-24 12:59:49', '2026-04-24 12:59:49'),
(364, 'Tambah', 'Menambahkan data Kelas', '2026-04-24 13:03:50', '2026-04-24 13:03:50'),
(365, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:51', '2026-04-24 13:03:51'),
(366, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:52', '2026-04-24 13:03:52'),
(367, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:52', '2026-04-24 13:03:52'),
(368, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:53', '2026-04-24 13:03:53'),
(369, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:53', '2026-04-24 13:03:53'),
(370, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:54', '2026-04-24 13:03:54'),
(371, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:54', '2026-04-24 13:03:54'),
(372, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:55', '2026-04-24 13:03:55'),
(373, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:55', '2026-04-24 13:03:55'),
(374, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:56', '2026-04-24 13:03:56'),
(375, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:56', '2026-04-24 13:03:56'),
(376, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:57', '2026-04-24 13:03:57'),
(377, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:57', '2026-04-24 13:03:57'),
(378, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:58', '2026-04-24 13:03:58'),
(379, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:58', '2026-04-24 13:03:58'),
(380, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:59', '2026-04-24 13:03:59'),
(381, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:03:59', '2026-04-24 13:03:59'),
(382, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:00', '2026-04-24 13:04:00'),
(383, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:00', '2026-04-24 13:04:00'),
(384, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:01', '2026-04-24 13:04:01'),
(385, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:01', '2026-04-24 13:04:01'),
(386, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:02', '2026-04-24 13:04:02'),
(387, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:02', '2026-04-24 13:04:02'),
(388, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:03', '2026-04-24 13:04:03'),
(389, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:03', '2026-04-24 13:04:03'),
(390, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:04', '2026-04-24 13:04:04'),
(391, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:04', '2026-04-24 13:04:04'),
(392, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:05', '2026-04-24 13:04:05'),
(393, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:05', '2026-04-24 13:04:05'),
(394, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:06', '2026-04-24 13:04:06'),
(395, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:06', '2026-04-24 13:04:06'),
(396, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:07', '2026-04-24 13:04:07'),
(397, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:07', '2026-04-24 13:04:07'),
(398, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:08', '2026-04-24 13:04:08'),
(399, 'Tambah', 'Menambahkan data Siswa', '2026-04-24 13:04:08', '2026-04-24 13:04:08'),
(400, 'Update', 'Mengubah data DataPendidik', '2026-04-24 13:31:34', '2026-04-24 13:31:34'),
(401, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-24 13:32:24', '2026-04-24 13:32:24'),
(402, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-24 13:47:14', '2026-04-24 13:47:14'),
(403, 'Update', 'Mengubah data Siswa', '2026-04-25 02:42:47', '2026-04-25 02:42:47'),
(404, 'Update', 'Mengubah data Siswa', '2026-04-25 02:57:32', '2026-04-25 02:57:32'),
(405, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-25 13:38:22', '2026-04-25 13:38:22'),
(406, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-27 02:55:01', '2026-04-27 02:55:01'),
(407, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-27 02:55:11', '2026-04-27 02:55:11'),
(408, 'Hapus', 'Menghapus data DataPendidik', '2026-04-27 03:20:39', '2026-04-27 03:20:39'),
(409, 'Hapus', 'Menghapus data DataPendidik', '2026-04-27 03:25:04', '2026-04-27 03:25:04'),
(410, 'Hapus', 'Menghapus data Kelas', '2026-04-27 03:26:31', '2026-04-27 03:26:31'),
(411, 'Hapus', 'Menghapus data Kelas', '2026-04-27 03:26:34', '2026-04-27 03:26:34'),
(412, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-27 03:30:38', '2026-04-27 03:30:38'),
(413, 'Tambah', 'Menambahkan data Kelas', '2026-04-27 03:32:09', '2026-04-27 03:32:09'),
(414, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:14', '2026-04-27 03:32:14'),
(415, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:15', '2026-04-27 03:32:15'),
(416, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:15', '2026-04-27 03:32:15'),
(417, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:16', '2026-04-27 03:32:16'),
(418, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:16', '2026-04-27 03:32:16'),
(419, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:17', '2026-04-27 03:32:17'),
(420, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:17', '2026-04-27 03:32:17'),
(421, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:18', '2026-04-27 03:32:18'),
(422, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:18', '2026-04-27 03:32:18'),
(423, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:19', '2026-04-27 03:32:19'),
(424, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:19', '2026-04-27 03:32:19'),
(425, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:20', '2026-04-27 03:32:20'),
(426, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:20', '2026-04-27 03:32:20'),
(427, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:21', '2026-04-27 03:32:21'),
(428, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:21', '2026-04-27 03:32:21'),
(429, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:22', '2026-04-27 03:32:22'),
(430, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:22', '2026-04-27 03:32:22'),
(431, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:23', '2026-04-27 03:32:23'),
(432, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:23', '2026-04-27 03:32:23'),
(433, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:24', '2026-04-27 03:32:24'),
(434, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:24', '2026-04-27 03:32:24'),
(435, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:25', '2026-04-27 03:32:25'),
(436, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:25', '2026-04-27 03:32:25'),
(437, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:26', '2026-04-27 03:32:26'),
(438, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:26', '2026-04-27 03:32:26'),
(439, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:27', '2026-04-27 03:32:27'),
(440, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:27', '2026-04-27 03:32:27'),
(441, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:28', '2026-04-27 03:32:28'),
(442, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:28', '2026-04-27 03:32:28'),
(443, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:28', '2026-04-27 03:32:28'),
(444, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:29', '2026-04-27 03:32:29'),
(445, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:29', '2026-04-27 03:32:29'),
(446, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:30', '2026-04-27 03:32:30'),
(447, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:30', '2026-04-27 03:32:30'),
(448, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:32:31', '2026-04-27 03:32:31'),
(449, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 03:33:54', '2026-04-27 03:33:54'),
(450, 'Hapus', 'Menghapus data Kelas', '2026-04-27 03:46:26', '2026-04-27 03:46:26'),
(451, 'Tambah', 'Menambahkan data Kelas', '2026-04-27 03:49:05', '2026-04-27 03:49:05'),
(452, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:05', '2026-04-27 03:49:05'),
(453, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:06', '2026-04-27 03:49:06'),
(454, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:06', '2026-04-27 03:49:06'),
(455, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:07', '2026-04-27 03:49:07'),
(456, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:07', '2026-04-27 03:49:07'),
(457, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:08', '2026-04-27 03:49:08'),
(458, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:08', '2026-04-27 03:49:08'),
(459, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:09', '2026-04-27 03:49:09'),
(460, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:09', '2026-04-27 03:49:09'),
(461, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:10', '2026-04-27 03:49:10'),
(462, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:10', '2026-04-27 03:49:10'),
(463, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:11', '2026-04-27 03:49:11'),
(464, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:11', '2026-04-27 03:49:11'),
(465, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:12', '2026-04-27 03:49:12'),
(466, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:12', '2026-04-27 03:49:12'),
(467, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:13', '2026-04-27 03:49:13'),
(468, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:13', '2026-04-27 03:49:13'),
(469, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:14', '2026-04-27 03:49:14'),
(470, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:14', '2026-04-27 03:49:14'),
(471, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:15', '2026-04-27 03:49:15'),
(472, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:15', '2026-04-27 03:49:15'),
(473, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:15', '2026-04-27 03:49:15'),
(474, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:16', '2026-04-27 03:49:16'),
(475, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:16', '2026-04-27 03:49:16'),
(476, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:17', '2026-04-27 03:49:17'),
(477, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:17', '2026-04-27 03:49:17'),
(478, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:18', '2026-04-27 03:49:18'),
(479, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:18', '2026-04-27 03:49:18'),
(480, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:19', '2026-04-27 03:49:19'),
(481, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:19', '2026-04-27 03:49:19'),
(482, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:20', '2026-04-27 03:49:20'),
(483, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:20', '2026-04-27 03:49:20'),
(484, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:21', '2026-04-27 03:49:21'),
(485, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:21', '2026-04-27 03:49:21'),
(486, 'Tambah', 'Menambahkan data Siswa', '2026-04-27 03:49:22', '2026-04-27 03:49:22'),
(487, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-27 03:53:38', '2026-04-27 03:53:38'),
(488, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 03:54:04', '2026-04-27 03:54:04'),
(489, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 03:54:47', '2026-04-27 03:54:47'),
(490, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 04:53:38', '2026-04-27 04:53:38'),
(491, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 04:56:07', '2026-04-27 04:56:07'),
(492, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-27 04:58:56', '2026-04-27 04:58:56'),
(493, 'Tambah', 'Menambahkan data ManajemenAkademik', '2026-04-27 05:18:24', '2026-04-27 05:18:24'),
(494, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-27 05:18:59', '2026-04-27 05:18:59'),
(495, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-28 08:45:47', '2026-04-28 08:45:47'),
(496, 'Tambah', 'Menambahkan data MataPelajaran', '2026-04-28 08:46:19', '2026-04-28 08:46:19'),
(497, 'Hapus', 'Menghapus data MataPelajaran', '2026-04-28 08:46:28', '2026-04-28 08:46:28'),
(498, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-28 09:41:31', '2026-04-28 09:41:31'),
(499, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-28 09:42:16', '2026-04-28 09:42:16'),
(500, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-28 09:43:28', '2026-04-28 09:43:28'),
(501, 'Hapus', 'Menghapus data DataPendidik', '2026-04-28 12:23:17', '2026-04-28 12:23:17'),
(502, 'Hapus', 'Menghapus data MataPelajaran', '2026-04-28 12:24:07', '2026-04-28 12:24:07'),
(503, 'Update', 'Mengubah data MataPelajaran', '2026-04-28 12:24:28', '2026-04-28 12:24:28'),
(504, 'Tambah', 'Menambahkan data DataPendidik', '2026-04-29 03:38:56', '2026-04-29 03:38:56'),
(505, 'Update', 'Mengubah data ManajemenAkademik', '2026-04-29 03:42:04', '2026-04-29 03:42:04'),
(506, 'Hapus', 'Menghapus data DataPendidik', '2026-05-03 05:19:50', '2026-05-03 05:19:50'),
(507, 'Hapus', 'Menghapus data DataPendidik', '2026-05-03 05:19:53', '2026-05-03 05:19:53'),
(508, 'Hapus', 'Menghapus data MataPelajaran', '2026-05-03 05:21:09', '2026-05-03 05:21:09'),
(509, 'Update', 'Mengubah data ManajemenAkademik', '2026-05-03 05:22:50', '2026-05-03 05:22:50');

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
-- Table structure for table `data_pendidiks`
--

CREATE TABLE `data_pendidiks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_guru` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_pendidiks`
--

INSERT INTO `data_pendidiks` (`id`, `user_id`, `nip`, `nama_guru`, `jenis_kelamin`, `email`, `no_telp`, `created_at`, `updated_at`, `foto`) VALUES
(29, 180, '198909292024211030', 'Suheri', 'Laki-laki', 'suheri@gmail.com', '0879796332', '2026-04-29 03:38:56', '2026-04-29 03:38:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_jawaban`
--

CREATE TABLE `detail_jawaban` (
  `id` bigint UNSIGNED NOT NULL,
  `id_jawaban` bigint UNSIGNED NOT NULL,
  `id_soal` bigint UNSIGNED NOT NULL,
  `id_pilihan` bigint UNSIGNED DEFAULT NULL,
  `jawaban_siswa` text COLLATE utf8mb4_unicode_ci,
  `is_benar` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_jawaban`
--

INSERT INTO `detail_jawaban` (`id`, `id_jawaban`, `id_soal`, `id_pilihan`, `jawaban_siswa`, `is_benar`, `created_at`, `updated_at`) VALUES
(29, 14, 93, NULL, '<p>oke</p>', NULL, '2026-05-01 13:01:30', '2026-05-01 13:01:30'),
(30, 14, 94, NULL, '<p>iya</p>', NULL, '2026-05-01 13:01:30', '2026-05-01 13:01:30');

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
-- Table structure for table `forums`
--

CREATE TABLE `forums` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `type` enum('guru','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guru',
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED DEFAULT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forums`
--

INSERT INTO `forums` (`id`, `judul`, `deskripsi`, `type`, `id_kelas`, `id_pendidik`, `id_siswa`, `id_mapel`, `created_at`, `updated_at`) VALUES
(18, 'PENGUMUMAN ULANGAN HARIAN', 'Persiapan', 'guru', 25, 29, NULL, 7, '2026-04-29 04:07:57', '2026-04-29 04:07:57'),
(19, 'diskusi praktikum', 'praktikum matematika', 'siswa', 25, 29, 669, 7, '2026-04-29 04:13:33', '2026-04-29 04:13:33');

-- --------------------------------------------------------

--
-- Table structure for table `forum_likes`
--

CREATE TABLE `forum_likes` (
  `id` bigint UNSIGNED NOT NULL,
  `forum_id` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_messages`
--

CREATE TABLE `forum_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `forum_id` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED DEFAULT NULL,
  `id_siswa` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reply_to` bigint UNSIGNED DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `forum_messages`
--

INSERT INTO `forum_messages` (`id`, `forum_id`, `id_pendidik`, `id_siswa`, `message`, `reply_to`, `file`, `image`, `created_at`, `updated_at`) VALUES
(45, 19, 29, NULL, 'apa yang ditanyakan', NULL, NULL, NULL, '2026-05-03 05:54:46', '2026-05-03 05:54:46'),
(46, 18, 29, NULL, 'anak anak kelas x tkj 2 diperhatikan', NULL, NULL, NULL, '2026-05-03 05:55:07', '2026-05-03 05:55:07'),
(47, 19, NULL, 700, 'bagian materi 2 pak', NULL, NULL, NULL, '2026-05-03 05:55:50', '2026-05-03 05:55:50'),
(48, 18, NULL, 700, 'baik pak', NULL, NULL, NULL, '2026-05-03 05:56:04', '2026-05-03 05:56:04'),
(49, 19, NULL, 669, 'tentang bilangan bulat', NULL, NULL, NULL, '2026-05-03 05:56:32', '2026-05-03 05:56:32'),
(50, 18, NULL, 669, 'siap pak', 46, NULL, NULL, '2026-05-03 05:56:46', '2026-05-03 05:56:46');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id_jawaban` bigint UNSIGNED NOT NULL,
  `id_siswa` bigint UNSIGNED NOT NULL,
  `id_tugas` bigint UNSIGNED NOT NULL,
  `nilai` int DEFAULT NULL,
  `status` enum('belum','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `waktu_submit` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id_jawaban`, `id_siswa`, `id_tugas`, `nilai`, `status`, `waktu_submit`, `created_at`, `updated_at`) VALUES
(14, 669, 51, 0, 'selesai', '2026-05-01 20:01:30', '2026-05-01 13:01:30', '2026-05-01 13:01:30');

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
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` bigint UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_siswa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `jurusan`, `tingkat`, `file_siswa`, `created_at`, `updated_at`) VALUES
(25, 'X TKJ 2', 'Teknik Komputer dan Jaringan', 'X', NULL, '2026-04-27 03:49:05', '2026-04-27 03:49:05');

-- --------------------------------------------------------

--
-- Table structure for table `manajemen_akademik`
--

CREATE TABLE `manajemen_akademik` (
  `id_manajemen` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED NOT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `jadwal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_ajaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manajemen_akademik`
--

INSERT INTO `manajemen_akademik` (`id_manajemen`, `id_pendidik`, `id_mapel`, `id_kelas`, `jadwal`, `tahun_ajaran`, `semester`, `created_at`, `updated_at`) VALUES
(30, 29, 7, 25, 'Jumat - 12:30 - 14:50', '2026', 'Genap', '2026-04-27 05:18:24', '2026-05-03 05:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id_mapel` bigint UNSIGNED NOT NULL,
  `kode_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id_mapel`, `kode_mapel`, `nama_mapel`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, '813BIND', 'BAHASA INDONESIA', 'MAPEL UMUM', '2026-03-29 19:39:48', '2026-04-28 12:24:28'),
(2, '000IPA', 'IPA', 'MAPEL UMUM', '2026-03-29 19:52:33', '2026-04-13 02:28:33'),
(6, 'SK009', 'SISTEM KOMPUTER', 'MAPEL PRODUKTIF', '2026-04-03 06:43:05', '2026-04-03 06:43:05'),
(7, '119MTK', 'MATEMATIKA', 'MAPEL UMUM', '2026-04-03 06:43:47', '2026-04-13 02:28:17');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id_materi` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_upload` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id_materi`, `id_pendidik`, `id_kelas`, `id_mapel`, `judul`, `deskripsi`, `file`, `tanggal_upload`, `created_at`, `updated_at`, `nama_file`) VALUES
(14, 29, 25, 7, 'aritmatika sosial', '<p>kerjakan</p><p><br></p>', 'materi/wtcNPfWFyXADUo4JktzbxvLJuvmGzotseZMdZJVQ.docx', '2026-04-29', '2026-04-29 12:51:39', '2026-04-29 12:51:39', 'MAT X APHPi 1.docx');

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `id` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `room_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('scheduled','ongoing','finished') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meetings`
--

INSERT INTO `meetings` (`id`, `id_pendidik`, `id_kelas`, `id_mapel`, `judul`, `deskripsi`, `start_time`, `end_time`, `room_name`, `status`, `created_at`, `updated_at`) VALUES
(24, 29, 25, 7, 'testing', 'selamat sore', '2026-04-30 16:06:00', '2026-04-30 16:12:00', 'testing-1777540023', 'finished', '2026-04-30 09:07:03', '2026-05-03 05:43:04');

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
(4, '2026_03_08_042724_create_data_pendidiks_table', 2),
(5, '2026_03_30_021247_create_mata_pelajaran_table', 3),
(6, '2026_03_30_084526_create_kelas_table', 4),
(7, '2026_04_02_041052_create_kelas_table', 5),
(8, '2026_04_02_041212_create_siswa_table', 5),
(9, '2026_04_03_084047_create_manajemen_akademik_table', 6),
(10, '2026_04_03_143839_create_aktivitas_admin_table', 7),
(11, '2026_04_05_125819_add_user_id_to_data_pendidiks_table', 8),
(12, '2026_04_05_133419_add_user_id_to_siswa_table', 9),
(13, '2026_04_13_105813_create_materi_table', 10),
(14, '2026_04_13_165630_add_nama_file_to_materi_table', 11),
(15, '2026_04_15_141326_create_tugas_table', 12),
(16, '2026_04_15_141327_create_soal_table', 12),
(17, '2026_04_15_141328_create_pilihan_jawaban_table', 12),
(18, '2026_04_15_141329_create_jawaban_siswa_table', 12),
(19, '2026_04_15_141343_create_detail_jawaban_table', 12),
(20, '2026_04_16_153351_add_urutan_to_soal', 13),
(21, '2026_04_18_110618_add_id_pilihan_to_detail_jawaban', 14),
(22, '2026_04_18_111530_add_waktu_submit_to_jawaban_siswa', 15),
(23, '2026_04_20_145755_create_meetings_table', 16),
(24, '2026_04_21_195022_create_absensi_meetings_table', 17),
(25, '2026_04_22_113456_create_forums_table', 18),
(26, '2026_04_22_113743_create_forum_messages_table', 19),
(27, '2026_04_22_145541_add_type_and_siswa_to_forums', 20),
(28, '2026_04_24_192912_add_nisn_to_siswa_table', 21),
(29, '2026_04_25_093502_add_foto_to_siswa_table', 22),
(30, '2026_04_25_103524_add_foto_to_data_pendidiks_table', 23),
(31, '2026_04_25_130320_create_forum_likes_table', 24),
(32, '2026_04_25_153147_add_id_pendidik_to_forum_likes', 25);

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
-- Table structure for table `pilihan_jawaban`
--

CREATE TABLE `pilihan_jawaban` (
  `id` bigint UNSIGNED NOT NULL,
  `id_soal` bigint UNSIGNED NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_benar` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('BidQkPeHVLLjAWOtBaNA7oPFZKJ9a5Z4OUxDcstJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWktyeGsxWkk0OUtETmFLZ0lCaGtWU0hzcTVOclF3YjdBNHJvNDJRQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777787823);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nisn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `user_id`, `id_kelas`, `nis`, `nisn`, `nama`, `jenis_kelamin`, `created_at`, `updated_at`, `foto`) VALUES
(666, 143, 25, '1756/222.421', '0092615706', 'ADI SAPUTRA', 'LAKI-LAKI', '2026-04-27 03:49:05', '2026-04-27 03:49:05', NULL),
(667, 144, 25, '1757/223.421', '0109607368', 'AFIZAH YUNITA VIRDYANI', 'PEREMPUAN', '2026-04-27 03:49:06', '2026-04-27 03:49:06', NULL),
(668, 145, 25, '1758/224.421', '0109392804', 'AFRIZA LAILATUL MUNAWAROH', 'PEREMPUAN', '2026-04-27 03:49:06', '2026-04-27 03:49:06', NULL),
(669, 146, 25, '1759/225.421', '0105130940', 'AHMAD DAFFA SAPUTRA', 'LAKI-LAKI', '2026-04-27 03:49:07', '2026-04-27 03:49:07', NULL),
(670, 147, 25, '1760/226.421', '0097072422', 'AKBAR BAJAWI', 'LAKI-LAKI', '2026-04-27 03:49:07', '2026-04-27 03:49:07', NULL),
(671, 148, 25, '1761/227.421', '0101599294', 'ALVISTA ZIYAN AULIA', 'PEREMPUAN', '2026-04-27 03:49:08', '2026-04-27 03:49:08', NULL),
(672, 149, 25, '1762/228.421', '0096313455', 'ANDINI TEMI NUR HUDA', 'PEREMPUAN', '2026-04-27 03:49:08', '2026-04-27 03:49:08', NULL),
(673, 150, 25, '1763/229.421', '0096740246', 'ARDHIK JULI FRESINDO', 'LAKI-LAKI', '2026-04-27 03:49:09', '2026-04-27 03:49:09', NULL),
(674, 151, 25, '1764/230.421', '0091160385', 'Ariva Dista Prasetyani', 'PEREMPUAN', '2026-04-27 03:49:09', '2026-04-27 03:49:09', NULL),
(675, 152, 25, '1765/231.421', '0102174137', 'ARSHAVIN NUAN SAPUTRA', 'LAKI-LAKI', '2026-04-27 03:49:10', '2026-04-27 03:49:10', NULL),
(676, 153, 25, '1766/232.421', '0092251410', 'ASYI FATUL KHOIRUNNISA', 'PEREMPUAN', '2026-04-27 03:49:10', '2026-04-27 03:49:10', NULL),
(677, 154, 25, '1767/233.421', '0102899744', 'AZHARATUS SHITA', 'PEREMPUAN', '2026-04-27 03:49:11', '2026-04-27 03:49:11', NULL),
(678, 155, 25, '1768/234.421', '0105735023', 'BAGAS MAYLANO PUTRA', 'LAKI-LAKI', '2026-04-27 03:49:11', '2026-04-27 03:49:11', NULL),
(679, 156, 25, '1769/235.421', '0101027792', 'CHELSEA NETA LAVISTA', 'PEREMPUAN', '2026-04-27 03:49:12', '2026-04-27 03:49:12', NULL),
(680, 157, 25, '1770/236.421', '0091850740', 'DENNISTA LINGGA PUTRI ALENSA', 'PEREMPUAN', '2026-04-27 03:49:12', '2026-04-27 03:49:12', NULL),
(681, 158, 25, '1771/237.421', '0095251463', 'Efani Aditia Putra', 'LAKI-LAKI', '2026-04-27 03:49:13', '2026-04-27 03:49:13', NULL),
(682, 159, 25, '1772/238.421', '0101676688', 'EMELDA SETIA CINTA', 'PEREMPUAN', '2026-04-27 03:49:13', '2026-04-27 03:49:13', NULL),
(683, 160, 25, '1773/239.421', '0096486002', 'GITA AVINATA', 'PEREMPUAN', '2026-04-27 03:49:14', '2026-04-27 03:49:14', NULL),
(684, 161, 25, '1774/240.421', '0096226880', 'HEIDY AZ ZAHRA', 'PEREMPUAN', '2026-04-27 03:49:14', '2026-04-27 03:49:14', NULL),
(685, 162, 25, '1775/241.421', '0093895856', 'Hesa Yufian Pratama', 'LAKI-LAKI', '2026-04-27 03:49:15', '2026-04-27 03:49:15', NULL),
(686, 163, 25, '1776/242.421', '0102672222', 'IRFAN ISMAIL', 'LAKI-LAKI', '2026-04-27 03:49:15', '2026-04-27 03:49:15', NULL),
(687, 164, 25, '1777/243.421', '0103020835', 'JIHAN YULIANA RAFIKA SARI', 'PEREMPUAN', '2026-04-27 03:49:15', '2026-04-27 03:49:15', NULL),
(688, 165, 25, '1778/244.421', '0096356548', 'JULIA DUWI ARISKA', 'PEREMPUAN', '2026-04-27 03:49:16', '2026-04-27 03:49:16', NULL),
(689, 166, 25, '1779/245.421', '0093120129', 'LUIS WINDIANI', 'PEREMPUAN', '2026-04-27 03:49:16', '2026-04-27 03:49:16', NULL),
(690, 167, 25, '1780/246.421', '0114272932', 'MUCHAMMAD SYAFIUDDIN KHANIF', 'LAKI-LAKI', '2026-04-27 03:49:17', '2026-04-27 03:49:17', NULL),
(691, 168, 25, '1781/247.421', '0101763993', 'MUHAMAD MARCELLO', 'LAKI-LAKI', '2026-04-27 03:49:17', '2026-04-27 03:49:17', NULL),
(692, 169, 25, '1782/248.421', '0093283307', 'MUHAMMAD HILMI KURNIAWAN', 'LAKI-LAKI', '2026-04-27 03:49:18', '2026-04-27 03:49:18', NULL),
(693, 170, 25, '1783/249.421', '0091683558', 'NASHYA EKA FITRIANI', 'PEREMPUAN', '2026-04-27 03:49:18', '2026-04-27 03:49:18', NULL),
(694, 171, 25, '1784/250.421', '0095578870', 'Rohman', 'LAKI-LAKI', '2026-04-27 03:49:19', '2026-04-27 03:49:19', NULL),
(695, 172, 25, '1785/251.421', '0092515762', 'SISKA ULANDARI', 'PEREMPUAN', '2026-04-27 03:49:19', '2026-04-27 03:49:19', NULL),
(696, 173, 25, '1786/252.421', '0092763535', 'WADYA ARDHA SAPUTRA', 'LAKI-LAKI', '2026-04-27 03:49:20', '2026-04-27 03:49:20', NULL),
(697, 174, 25, '1787/253.421', '0082041952', 'WINDI LIANA PUTRI', 'PEREMPUAN', '2026-04-27 03:49:20', '2026-04-27 03:49:20', NULL),
(698, 175, 25, '1788/254.421', '0096090621', 'YOFAN ESMA AL HUDA', 'LAKI-LAKI', '2026-04-27 03:49:21', '2026-04-27 03:49:21', NULL),
(699, 176, 25, '1789/255.421', '0091113353', 'YUDA OKI SAPUTRA', 'LAKI-LAKI', '2026-04-27 03:49:21', '2026-04-27 03:49:21', NULL),
(700, 177, 25, '1790/256.421', '0102234508', 'ZAHRA RAMADANI PUTRI ROKHIMAH', 'PEREMPUAN', '2026-04-27 03:49:22', '2026-04-27 03:49:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id_soal` bigint UNSIGNED NOT NULL,
  `id_tugas` bigint UNSIGNED NOT NULL,
  `urutan` int DEFAULT NULL,
  `pertanyaan` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_soal` enum('pg','essay') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id_soal`, `id_tugas`, `urutan`, `pertanyaan`, `gambar`, `tipe_soal`, `created_at`, `updated_at`) VALUES
(93, 51, 0, '<p>blacbox adalah</p>', NULL, 'essay', '2026-05-01 12:57:31', '2026-05-01 12:57:31'),
(94, 51, 1, '<p>testing bagaimana</p>', NULL, 'essay', '2026-05-01 12:57:31', '2026-05-01 12:57:31');

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` bigint UNSIGNED NOT NULL,
  `id_pendidik` bigint UNSIGNED NOT NULL,
  `id_kelas` bigint UNSIGNED NOT NULL,
  `id_mapel` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `jenis_soal` enum('pg','essay') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_soal` int NOT NULL DEFAULT '0',
  `jumlah_pilihan` int DEFAULT NULL,
  `nilai_per_soal` int DEFAULT NULL,
  `tanggal_upload` date NOT NULL,
  `deadline` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id_tugas`, `id_pendidik`, `id_kelas`, `id_mapel`, `judul`, `deskripsi`, `jenis_soal`, `jumlah_soal`, `jumlah_pilihan`, `nilai_per_soal`, `tanggal_upload`, `deadline`, `created_at`, `updated_at`, `status`) VALUES
(50, 29, 25, 7, 'kegiatan pramuka smp pgri bakung', 'liuyfdxfghjk', 'pg', 1, 3, 100, '2026-04-29', '2026-04-29 20:16:00', '2026-04-29 13:13:08', '2026-04-29 13:13:08', 'draft'),
(51, 29, 25, 7, 'testing blackbox', 'kerjakan', 'essay', 2, NULL, 50, '2026-05-02', '2026-05-03 21:00:00', '2026-05-01 12:57:12', '2026-05-01 12:57:31', 'publish');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(34, 'admin', '$2y$12$jY2wH43tq7SqIb3fRkW2luTKFqCnQj5r6kofvSXAhO5AZ2vJKf6YC', 'admin', NULL, NULL, NULL),
(143, '1756/222.421', '$2y$12$KGzA7Rg7pjgOJEYW/VbzbeoAc88wrHfskCdVzQs16.o6gHq684mSa', 'siswa', NULL, '2026-04-27 03:49:05', '2026-04-27 03:49:05'),
(144, '1757/223.421', '$2y$12$MP8p9xqMWlfl1WIeRJ9mj.ANGjxzbglDWlLSf9SgpO.9gcvZcsC2W', 'siswa', NULL, '2026-04-27 03:49:06', '2026-04-27 03:49:06'),
(145, '1758/224.421', '$2y$12$m6rpIjpnF93vZnZh6yBjsugRaLWLi4xPYfit7uOcjvDMRe8HHMCK2', 'siswa', NULL, '2026-04-27 03:49:06', '2026-04-27 03:49:06'),
(146, '1759/225.421', '$2y$12$hH0j8S0fjQIYtHGwCU/veewREnECZsFGHVvyaYFoB2MxK1xVk/5X2', 'siswa', NULL, '2026-04-27 03:49:07', '2026-04-27 03:49:07'),
(147, '1760/226.421', '$2y$12$iK/lUrh5Ic59ZD0PV7Fgfey4rmwSr0I4v/R04opw2Zm07FiTfSh7e', 'siswa', NULL, '2026-04-27 03:49:07', '2026-04-27 03:49:07'),
(148, '1761/227.421', '$2y$12$34TOGpI.9fBTmyrTlU/2Oe3svRu8g659l/f849s2IBgB2yndOouNa', 'siswa', NULL, '2026-04-27 03:49:08', '2026-04-27 03:49:08'),
(149, '1762/228.421', '$2y$12$f01tmu9I/en3UKNRP1yI1OMzQSznNulHLNMqKxnlJai5/sCFiiyLu', 'siswa', NULL, '2026-04-27 03:49:08', '2026-04-27 03:49:08'),
(150, '1763/229.421', '$2y$12$bDnAZdSftrwlUID0rTn4hOG4iJKjQ0Efqbh4MQb2oXViJA4dA8cMK', 'siswa', NULL, '2026-04-27 03:49:09', '2026-04-27 03:49:09'),
(151, '1764/230.421', '$2y$12$hk3zD4qga5TMIOcHHUmqBuXb2CWUJbAJq4rZo9imJhYXcHduqGIFO', 'siswa', NULL, '2026-04-27 03:49:09', '2026-04-27 03:49:09'),
(152, '1765/231.421', '$2y$12$S5Ol1hNcrYw6nF1OCSdG/uyVXgWQlN9fh3sqNFDDXpK6x9B1Yn22y', 'siswa', NULL, '2026-04-27 03:49:10', '2026-04-27 03:49:10'),
(153, '1766/232.421', '$2y$12$VoP/GfvEmIWxdbjbed3CSu7e3k10onuOTYFEwSaeL2flXWSICzwQS', 'siswa', NULL, '2026-04-27 03:49:10', '2026-04-27 03:49:10'),
(154, '1767/233.421', '$2y$12$CUhpBP81RHqg3bW7qhCkaeNOqcG0gL3/AMNWilqSzJ6/rvxbf7A2m', 'siswa', NULL, '2026-04-27 03:49:11', '2026-04-27 03:49:11'),
(155, '1768/234.421', '$2y$12$eRGRXTJE9u6mSAg7EeS0Wu0FOjlR0EHcWePKW2yVbNBDdewpvpuWm', 'siswa', NULL, '2026-04-27 03:49:11', '2026-04-27 03:49:11'),
(156, '1769/235.421', '$2y$12$1iJH4rz/qxs/Kys5dDRz..7r9ixz.iQS48u2/dWOE4b/vRPysXi3u', 'siswa', NULL, '2026-04-27 03:49:12', '2026-04-27 03:49:12'),
(157, '1770/236.421', '$2y$12$E2ghvDsOCEPKmFNeCLA8fOye8MtqFQTjohjO0GzqW7j8LPNi2pBAi', 'siswa', NULL, '2026-04-27 03:49:12', '2026-04-27 03:49:12'),
(158, '1771/237.421', '$2y$12$I0b52MNk1egQYMDz./I53.0tNzkGPDy57117PbeL46bcr7fWdbJJS', 'siswa', NULL, '2026-04-27 03:49:13', '2026-04-27 03:49:13'),
(159, '1772/238.421', '$2y$12$00tp.uLbCHtdC0wgM8nRJuR5fhIiQpN/4V9LmAqFbBoMCOR/y9Tvm', 'siswa', NULL, '2026-04-27 03:49:13', '2026-04-27 03:49:13'),
(160, '1773/239.421', '$2y$12$f4IPoSkzuksLe7qUPj2OXOuXdLFX/K0zSqtHsaPJQ0mmNIfGu0kO6', 'siswa', NULL, '2026-04-27 03:49:14', '2026-04-27 03:49:14'),
(161, '1774/240.421', '$2y$12$WlZqogNwsHrSt0v5uWcenO9dUpLsCWOmRIz/ySf1iTQr7LDmcrSn6', 'siswa', NULL, '2026-04-27 03:49:14', '2026-04-27 03:49:14'),
(162, '1775/241.421', '$2y$12$QUDLOqfCU/QY2PjknzGRVeC5lXqLprJUxAzsbViQjvl0suVwlIfEi', 'siswa', NULL, '2026-04-27 03:49:14', '2026-04-27 03:49:14'),
(163, '1776/242.421', '$2y$12$D1hui4mxho/Ryudu0VKdIuKXa4ONZ2Qh/P6wl/zFImUCS8JJQD4Oa', 'siswa', NULL, '2026-04-27 03:49:15', '2026-04-27 03:49:15'),
(164, '1777/243.421', '$2y$12$P85PLAqGEPjB5md76sm4nuSTMNevje6OHElnpKz1ENb0oYIM.PD96', 'siswa', NULL, '2026-04-27 03:49:15', '2026-04-27 03:49:15'),
(165, '1778/244.421', '$2y$12$1.8aOqOq1OehMANCXEFCbuH/0F/GtXgZGF8SQ3/gHmU3azLgculRe', 'siswa', NULL, '2026-04-27 03:49:16', '2026-04-27 03:49:16'),
(166, '1779/245.421', '$2y$12$S5qojt2pHGNbeQOyxFfe7Ovhab7xDXvJAbRg6BswuUs0Bl9GZRc9W', 'siswa', NULL, '2026-04-27 03:49:16', '2026-04-27 03:49:16'),
(167, '1780/246.421', '$2y$12$nYKb8v1aYP0DtkHLwNiipOX8RVpectcFe6Net1/Yu3iNH2l8fUJBu', 'siswa', NULL, '2026-04-27 03:49:17', '2026-04-27 03:49:17'),
(168, '1781/247.421', '$2y$12$UiM1e4QcLHYInUV0BuzQ3e9hQJfQ7MBVCl6Bg7NGz9YalOwODOT92', 'siswa', NULL, '2026-04-27 03:49:17', '2026-04-27 03:49:17'),
(169, '1782/248.421', '$2y$12$BdUuu6Gie6jDz84Oa7Ts7eLVkouW0IWs.2uPnwkbiwGU6/Sbfy7Nu', 'siswa', NULL, '2026-04-27 03:49:18', '2026-04-27 03:49:18'),
(170, '1783/249.421', '$2y$12$GLOT5K1DyLdKygKvEbgLQ.MPp5SpEsZqiTTwCk/wSOxUltp8vr41y', 'siswa', NULL, '2026-04-27 03:49:18', '2026-04-27 03:49:18'),
(171, '1784/250.421', '$2y$12$qLf6SWvXr4/HlXUql48rNON/AtKdafGU7KEyrLQOMJzJhq1OMz8PK', 'siswa', NULL, '2026-04-27 03:49:19', '2026-04-27 03:49:19'),
(172, '1785/251.421', '$2y$12$DwFMCPWqyzJmOgkuejm9Gu8Yn5cHHfCfBqPxDSzcbOXlpZ5iIJeL2', 'siswa', NULL, '2026-04-27 03:49:19', '2026-04-27 03:49:19'),
(173, '1786/252.421', '$2y$12$gaPadCZ4GDjv1LeqGsR1rOEfj0Twxfh6bzBaOIZ8qARTwPyWu2Pkq', 'siswa', NULL, '2026-04-27 03:49:20', '2026-04-27 03:49:20'),
(174, '1787/253.421', '$2y$12$PKqPQxS0POTkQWtIskrfH.4Yr2o4.Ozl7Kq4IZ.w8ot8cXnh.dkUS', 'siswa', NULL, '2026-04-27 03:49:20', '2026-04-27 03:49:20'),
(175, '1788/254.421', '$2y$12$lyFebzmB0lhjhAux1UAxdu.0AT.h8KR8R7UCtyCi.tDVJPOwoK0dO', 'siswa', NULL, '2026-04-27 03:49:21', '2026-04-27 03:49:21'),
(176, '1789/255.421', '$2y$12$et0RZ2JRodzOpVAzGkxVv.HZJLZkcmGDCU9kxWVwPHdTPLW8Adcwy', 'siswa', NULL, '2026-04-27 03:49:21', '2026-04-27 03:49:21'),
(177, '1790/256.421', '$2y$12$MUuXIgKBV0rSqEnC5zX94eSe9Ws5kqbNo8t9VsgkSecUwnzDZxrpi', 'siswa', NULL, '2026-04-27 03:49:22', '2026-04-27 03:49:22'),
(180, '198909292024211030', '$2y$12$QvQUWCnsSTFhfexDz422f.alkv.l3lbiAaAhF0q9KhewDLCUzISWa', 'guru', NULL, '2026-04-29 03:38:56', '2026-04-29 03:38:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_meetings`
--
ALTER TABLE `absensi_meetings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `absensi_meetings_meeting_id_id_siswa_unique` (`meeting_id`,`id_siswa`),
  ADD KEY `absensi_meetings_id_siswa_foreign` (`id_siswa`);

--
-- Indexes for table `aktivitas_admin`
--
ALTER TABLE `aktivitas_admin`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `data_pendidiks`
--
ALTER TABLE `data_pendidiks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_pendidiks_user_id_foreign` (`user_id`);

--
-- Indexes for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_jawaban_id_jawaban_foreign` (`id_jawaban`),
  ADD KEY `detail_jawaban_id_soal_foreign` (`id_soal`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `forums`
--
ALTER TABLE `forums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forums_id_kelas_foreign` (`id_kelas`),
  ADD KEY `forums_id_pendidik_foreign` (`id_pendidik`),
  ADD KEY `forums_id_mapel_foreign` (`id_mapel`),
  ADD KEY `forums_id_siswa_foreign` (`id_siswa`);

--
-- Indexes for table `forum_likes`
--
ALTER TABLE `forum_likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forum_likes_forum_id_foreign` (`forum_id`),
  ADD KEY `forum_likes_id_siswa_foreign` (`id_siswa`);

--
-- Indexes for table `forum_messages`
--
ALTER TABLE `forum_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forum_messages_forum_id_foreign` (`forum_id`),
  ADD KEY `forum_messages_id_pendidik_foreign` (`id_pendidik`),
  ADD KEY `forum_messages_id_siswa_foreign` (`id_siswa`),
  ADD KEY `forum_messages_reply_to_foreign` (`reply_to`);

--
-- Indexes for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD KEY `jawaban_siswa_id_siswa_foreign` (`id_siswa`),
  ADD KEY `jawaban_siswa_id_tugas_foreign` (`id_tugas`);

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
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `manajemen_akademik`
--
ALTER TABLE `manajemen_akademik`
  ADD PRIMARY KEY (`id_manajemen`),
  ADD KEY `manajemen_akademik_id_pendidik_foreign` (`id_pendidik`),
  ADD KEY `manajemen_akademik_id_mapel_foreign` (`id_mapel`),
  ADD KEY `manajemen_akademik_id_kelas_foreign` (`id_kelas`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meetings_room_name_unique` (`room_name`),
  ADD KEY `meetings_id_pendidik_foreign` (`id_pendidik`),
  ADD KEY `meetings_id_kelas_foreign` (`id_kelas`),
  ADD KEY `meetings_id_mapel_foreign` (`id_mapel`);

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
-- Indexes for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pilihan_jawaban_id_soal_foreign` (`id_soal`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id_kelas_foreign` (`id_kelas`),
  ADD KEY `siswa_user_id_foreign` (`user_id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD KEY `soal_id_tugas_foreign` (`id_tugas`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`),
  ADD KEY `tugas_id_pendidik_foreign` (`id_pendidik`),
  ADD KEY `tugas_id_kelas_foreign` (`id_kelas`),
  ADD KEY `tugas_id_mapel_foreign` (`id_mapel`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_meetings`
--
ALTER TABLE `absensi_meetings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `aktivitas_admin`
--
ALTER TABLE `aktivitas_admin`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=510;

--
-- AUTO_INCREMENT for table `data_pendidiks`
--
ALTER TABLE `data_pendidiks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forums`
--
ALTER TABLE `forums`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `forum_likes`
--
ALTER TABLE `forum_likes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `forum_messages`
--
ALTER TABLE `forum_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id_jawaban` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `manajemen_akademik`
--
ALTER TABLE `manajemen_akademik`
  MODIFY `id_manajemen` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id_mapel` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=701;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_meetings`
--
ALTER TABLE `absensi_meetings`
  ADD CONSTRAINT `absensi_meetings_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_meetings_meeting_id_foreign` FOREIGN KEY (`meeting_id`) REFERENCES `meetings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `data_pendidiks`
--
ALTER TABLE `data_pendidiks`
  ADD CONSTRAINT `data_pendidiks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD CONSTRAINT `detail_jawaban_id_jawaban_foreign` FOREIGN KEY (`id_jawaban`) REFERENCES `jawaban_siswa` (`id_jawaban`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_jawaban_id_soal_foreign` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE;

--
-- Constraints for table `forums`
--
ALTER TABLE `forums`
  ADD CONSTRAINT `forums_id_kelas_foreign` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  ADD CONSTRAINT `forums_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  ADD CONSTRAINT `forums_id_pendidik_foreign` FOREIGN KEY (`id_pendidik`) REFERENCES `data_pendidiks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forums_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_likes`
--
ALTER TABLE `forum_likes`
  ADD CONSTRAINT `forum_likes_forum_id_foreign` FOREIGN KEY (`forum_id`) REFERENCES `forums` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_likes_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `forum_messages`
--
ALTER TABLE `forum_messages`
  ADD CONSTRAINT `forum_messages_forum_id_foreign` FOREIGN KEY (`forum_id`) REFERENCES `forums` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_messages_id_pendidik_foreign` FOREIGN KEY (`id_pendidik`) REFERENCES `data_pendidiks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_messages_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_messages_reply_to_foreign` FOREIGN KEY (`reply_to`) REFERENCES `forum_messages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD CONSTRAINT `jawaban_siswa_id_siswa_foreign` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_siswa_id_tugas_foreign` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE;

--
-- Constraints for table `manajemen_akademik`
--
ALTER TABLE `manajemen_akademik`
  ADD CONSTRAINT `manajemen_akademik_id_kelas_foreign` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  ADD CONSTRAINT `manajemen_akademik_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  ADD CONSTRAINT `manajemen_akademik_id_pendidik_foreign` FOREIGN KEY (`id_pendidik`) REFERENCES `data_pendidiks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meetings`
--
ALTER TABLE `meetings`
  ADD CONSTRAINT `meetings_id_kelas_foreign` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  ADD CONSTRAINT `meetings_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  ADD CONSTRAINT `meetings_id_pendidik_foreign` FOREIGN KEY (`id_pendidik`) REFERENCES `data_pendidiks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD CONSTRAINT `pilihan_jawaban_id_soal_foreign` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_id_kelas_foreign` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_id_tugas_foreign` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_id_kelas_foreign` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_id_pendidik_foreign` FOREIGN KEY (`id_pendidik`) REFERENCES `data_pendidiks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
