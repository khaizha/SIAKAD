-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 06:34 AM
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
-- Database: `siakad_unjani`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dosens`
--

CREATE TABLE `dosens` (
  `nidn` varchar(20) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `jabatan` varchar(50) NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `is_wali` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosens`
--

INSERT INTO `dosens` (`nidn`, `user_id`, `nama`, `email`, `no_hp`, `jabatan`, `program_studi`, `is_wali`, `created_at`, `updated_at`) VALUES
('0412038801', 2, 'Dr. Ahmad Fauzi, M.T.', 'ahmad.fauzi@siakad.test', '081311110001', 'Lektor Kepala', 'Informatika', 1, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('0415048502', 3, 'Siti Nurhaliza, M.Kom.', 'siti.nurhaliza@siakad.test', '081311110002', 'Lektor', 'Informatika', 1, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('0420058003', 4, 'Budi Santoso, M.Sc.', 'budi.santoso@siakad.test', '081311110003', 'Asisten Ahli', 'Informatika', 0, '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwals`
--

CREATE TABLE `jadwals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_mk` varchar(20) NOT NULL,
  `nidn` varchar(20) NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(30) NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwals`
--

INSERT INTO `jadwals` (`id`, `kode_mk`, `nidn`, `kelas_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`, `tahun_ajaran`, `created_at`, `updated_at`) VALUES
(1, 'IF201', '0412038801', 1, 'Senin', '08:00:00', '10:30:00', 'R.101', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(2, 'IF202', '0415048502', 1, 'Selasa', '08:00:00', '10:30:00', 'R.101', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(3, 'IF203', '0420058003', 1, 'Rabu', '08:00:00', '10:30:00', 'R.101', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(4, 'IF204', '0420058003', 1, 'Kamis', '08:00:00', '09:40:00', 'R.101', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(5, 'IF201', '0412038801', 2, 'Senin', '13:00:00', '15:30:00', 'R.102', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(6, 'IF202', '0415048502', 2, 'Selasa', '13:00:00', '15:30:00', 'R.102', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(7, 'IF203', '0420058003', 2, 'Rabu', '13:00:00', '15:30:00', 'R.102', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(8, 'IF204', '0420058003', 2, 'Kamis', '13:00:00', '14:40:00', 'R.102', '2025/2026', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(9, 'IF301', '0412038801', 1, 'Senin', '08:00:00', '10:30:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(10, 'IF302', '0415048502', 1, 'Senin', '10:30:00', '13:00:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(11, 'IF303', '0420058003', 1, 'Selasa', '08:00:00', '10:30:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(12, 'IF304', '0412038801', 1, 'Selasa', '10:30:00', '13:00:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(13, 'IF305', '0415048502', 1, 'Rabu', '08:00:00', '09:40:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(14, 'IF306', '0420058003', 1, 'Rabu', '09:40:00', '11:20:00', 'R.101', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(15, 'IF301', '0412038801', 2, 'Senin', '13:00:00', '15:30:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(16, 'IF302', '0415048502', 2, 'Senin', '15:30:00', '18:00:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(17, 'IF303', '0420058003', 2, 'Selasa', '13:00:00', '15:30:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(18, 'IF304', '0412038801', 2, 'Selasa', '15:30:00', '18:00:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(19, 'IF305', '0415048502', 2, 'Rabu', '13:00:00', '14:40:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(20, 'IF306', '0420058003', 2, 'Rabu', '14:40:00', '16:20:00', 'R.102', '2026/2027', '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_kelas` varchar(20) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `angkatan` int(10) UNSIGNED NOT NULL,
  `kapasitas` int(10) UNSIGNED NOT NULL DEFAULT 40,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `kode_kelas`, `nama_kelas`, `program_studi`, `angkatan`, `kapasitas`, `created_at`, `updated_at`) VALUES
(1, 'IF-25A', 'Informatika 2025 A', 'Informatika', 2025, 40, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(2, 'IF-25B', 'Informatika 2025 B', 'Informatika', 2025, 40, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(3, 'IF-24A', 'Informatika 2024 A', 'Informatika', 2024, 40, '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `krs`
--

CREATE TABLE `krs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(20) NOT NULL,
  `semester` tinyint(3) UNSIGNED NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `total_sks` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('draft','menunggu','disetujui','ditolak') NOT NULL DEFAULT 'draft',
  `catatan_wali` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `krs`
--

INSERT INTO `krs` (`id`, `nim`, `semester`, `tahun_ajaran`, `total_sks`, `status`, `catatan_wali`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, '412250001', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(2, '412250001', 3, '2026/2027', 9, 'draft', NULL, NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(3, '412250002', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(4, '412250002', 3, '2026/2027', 16, 'menunggu', NULL, NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(5, '412250003', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(6, '412250003', 3, '2026/2027', 16, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(7, '412250004', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(8, '412250004', 3, '2026/2027', 16, 'ditolak', 'Mohon ganti Kewirausahaan Digital dengan mata kuliah pilihan lain sesuai rencana studi.', '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(9, '412250005', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(10, '412250006', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(11, '412250007', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(12, '412250008', 2, '2025/2026', 11, 'disetujui', NULL, '2026-12-06 05:23:00', '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `krs_details`
--

CREATE TABLE `krs_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `krs_id` bigint(20) UNSIGNED NOT NULL,
  `jadwal_id` bigint(20) UNSIGNED NOT NULL,
  `kode_mk` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `krs_details`
--

INSERT INTO `krs_details` (`id`, `krs_id`, `jadwal_id`, `kode_mk`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(2, 1, 2, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(3, 1, 3, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(4, 1, 4, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(5, 2, 9, 'IF301', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(6, 2, 10, 'IF302', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(7, 2, 11, 'IF303', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(8, 3, 1, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(9, 3, 2, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(10, 3, 3, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(11, 3, 4, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(12, 4, 9, 'IF301', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(13, 4, 10, 'IF302', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(14, 4, 11, 'IF303', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(15, 4, 12, 'IF304', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(16, 4, 13, 'IF305', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(17, 4, 14, 'IF306', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(18, 5, 1, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(19, 5, 2, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(20, 5, 3, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(21, 5, 4, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(22, 6, 9, 'IF301', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(23, 6, 10, 'IF302', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(24, 6, 11, 'IF303', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(25, 6, 12, 'IF304', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(26, 6, 13, 'IF305', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(27, 6, 14, 'IF306', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(28, 7, 1, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(29, 7, 2, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(30, 7, 3, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(31, 7, 4, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(32, 8, 9, 'IF301', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(33, 8, 10, 'IF302', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(34, 8, 11, 'IF303', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(35, 8, 12, 'IF304', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(36, 8, 13, 'IF305', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(37, 8, 14, 'IF306', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(38, 9, 5, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(39, 9, 6, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(40, 9, 7, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(41, 9, 8, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(42, 10, 5, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(43, 10, 6, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(44, 10, 7, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(45, 10, 8, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(46, 11, 5, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(47, 11, 6, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(48, 11, 7, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(49, 11, 8, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(50, 12, 5, 'IF201', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(51, 12, 6, 'IF202', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(52, 12, 7, 'IF203', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
(53, 12, 8, 'IF204', '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `kurikulums`
--

CREATE TABLE `kurikulums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_kurikulum` varchar(20) NOT NULL,
  `nama_kurikulum` varchar(100) NOT NULL,
  `tahun_mulai` year(4) NOT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kurikulums`
--

INSERT INTO `kurikulums` (`id`, `kode_kurikulum`, `nama_kurikulum`, `tahun_mulai`, `is_aktif`, `created_at`, `updated_at`) VALUES
(1, 'KUR-IF-2022', 'Kurikulum Informatika 2022', '2022', 1, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(2, 'KUR-IF-2018', 'Kurikulum Informatika 2018', '2018', 0, '2026-12-06 05:22:59', '2026-12-06 05:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `nim` varchar(20) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `dosen_wali_nidn` varchar(20) DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kurikulum_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `program_studi` varchar(100) NOT NULL,
  `angkatan` int(10) UNSIGNED NOT NULL,
  `semester_aktif` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `jatah_sks` int(10) UNSIGNED NOT NULL DEFAULT 24,
  `status_akademik` enum('Aktif','Cuti','Nonaktif','Lulus') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswas`
--

INSERT INTO `mahasiswas` (`nim`, `user_id`, `dosen_wali_nidn`, `kelas_id`, `kurikulum_id`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_hp`, `program_studi`, `angkatan`, `semester_aktif`, `jatah_sks`, `status_akademik`, `created_at`, `updated_at`) VALUES
('412250001', 5, '0412038801', 1, 1, 'Raka Pratama', '2006-03-14', 'L', 'Jl. Gatot Subroto No. 12, Cimahi', '081200000001', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250002', 6, '0412038801', 1, 1, 'Salsabila Putri', '2006-07-21', 'P', 'Jl. Baros No. 45, Cimahi', '081200000002', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250003', 7, '0415048502', 1, 1, 'Dimas Aditya', '2006-01-09', 'L', 'Jl. Kolonel Masturi No. 8, Cimahi', '081200000003', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250004', 8, '0415048502', 1, 1, 'Nadia Rahmawati', '2006-11-30', 'P', 'Jl. Encep Kartawirya No. 3, Cimahi', '081200000004', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250005', 9, '0412038801', 2, 1, 'Fajar Nugraha', '2006-05-17', 'L', 'Jl. Pasirkaliki No. 27, Bandung', '081200000005', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250006', 10, '0412038801', 2, 1, 'Citra Maharani', '2006-09-02', 'P', 'Jl. Cihampelas No. 101, Bandung', '081200000006', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250007', 11, '0415048502', 2, 1, 'Bagas Saputra', '2005-12-25', 'L', 'Jl. Raya Batujajar No. 5, Bandung Barat', '081200000007', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('412250008', 12, '0415048502', 2, 1, 'Alya Zahra', '2006-04-08', 'P', 'Jl. Leuwigajah No. 66, Cimahi', '081200000008', 'Informatika', 2025, 3, 24, 'Aktif', '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliahs`
--

CREATE TABLE `mata_kuliahs` (
  `kode_mk` varchar(20) NOT NULL,
  `kurikulum_id` bigint(20) UNSIGNED NOT NULL,
  `nama_mk` varchar(100) NOT NULL,
  `sks` tinyint(3) UNSIGNED NOT NULL,
  `semester` tinyint(3) UNSIGNED NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `kategori` enum('Wajib','Pilihan') NOT NULL DEFAULT 'Wajib',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliahs`
--

INSERT INTO `mata_kuliahs` (`kode_mk`, `kurikulum_id`, `nama_mk`, `sks`, `semester`, `program_studi`, `kategori`, `created_at`, `updated_at`) VALUES
('IF201', 1, 'Struktur Data', 3, 2, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF202', 1, 'Basis Data', 3, 2, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF203', 1, 'Aljabar Linear', 3, 2, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF204', 1, 'Bahasa Inggris', 2, 2, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF301', 1, 'Pemrograman Berorientasi Objek', 3, 3, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF302', 1, 'Jaringan Komputer', 3, 3, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF303', 1, 'Sistem Operasi', 3, 3, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF304', 1, 'Rekayasa Perangkat Lunak', 3, 3, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF305', 1, 'Statistika', 2, 3, 'Informatika', 'Wajib', '2026-12-06 05:23:00', '2026-12-06 05:23:00'),
('IF306', 1, 'Kewirausahaan Digital', 2, 3, 'Informatika', 'Pilihan', '2026-12-06 05:23:00', '2026-12-06 05:23:00');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_01_183512_create_kurikulums_table', 1),
(5, '2026_12_01_183622_create_kelas_table', 1),
(6, '2026_12_01_183629_create_dosens_table', 1),
(7, '2026_12_01_183636_create_mahasiswas_table', 1),
(8, '2026_12_01_183643_create_mata_kuliahs_table', 1),
(9, '2026_12_01_183650_create_jadwals_table', 1),
(10, '2026_12_01_183657_create_krs_table', 1),
(11, '2026_12_01_183703_create_krs_details_table', 1),
(12, '2026_12_01_183712_create_nilais_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nilais`
--

CREATE TABLE `nilais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(20) NOT NULL,
  `kode_mk` varchar(20) NOT NULL,
  `krs_detail_id` bigint(20) UNSIGNED NOT NULL,
  `nilai_tugas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uts` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_huruf` varchar(2) DEFAULT NULL,
  `bobot` decimal(3,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilais`
--

INSERT INTO `nilais` (`id`, `nim`, `kode_mk`, `krs_detail_id`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `nilai_huruf`, `bobot`, `created_at`, `updated_at`) VALUES
(1, '412250001', 'IF201', 1, 68.00, 54.00, 63.00, 60.80, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(2, '412250001', 'IF202', 2, 83.00, 66.00, 60.00, 64.10, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(3, '412250001', 'IF203', 3, 94.00, 94.00, 91.00, 92.20, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(4, '412250001', 'IF204', 4, 60.00, 73.00, 41.00, 52.50, 'D', 1.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(5, '412250002', 'IF201', 8, 96.00, 82.00, 51.00, 64.80, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(6, '412250002', 'IF202', 9, 94.00, 84.00, 88.00, 87.40, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(7, '412250002', 'IF203', 10, 71.00, 95.00, 69.00, 77.00, 'A-', 3.75, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(8, '412250002', 'IF204', 11, 98.00, 84.00, 42.00, 60.20, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(9, '412250003', 'IF201', 18, 96.00, 66.00, 61.00, 66.00, 'B', 3.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(10, '412250003', 'IF202', 19, 82.00, 66.00, 77.00, 74.20, 'B+', 3.50, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(11, '412250003', 'IF203', 20, 69.00, 49.00, 59.00, 57.00, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(12, '412250003', 'IF204', 21, 98.00, 59.00, 72.00, 70.70, 'B+', 3.50, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(13, '412250004', 'IF201', 28, 65.00, 46.00, 81.00, 68.90, 'B', 3.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(14, '412250004', 'IF202', 29, 91.00, 93.00, 96.00, 94.60, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(15, '412250004', 'IF203', 30, 92.00, 71.00, 47.00, 58.70, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(16, '412250004', 'IF204', 31, 87.00, 69.00, 75.00, 74.40, 'B+', 3.50, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(17, '412250005', 'IF201', 38, 99.00, 49.00, 61.00, 61.20, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(18, '412250005', 'IF202', 39, 93.00, 69.00, 48.00, 58.80, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(19, '412250005', 'IF203', 40, 71.00, 78.00, 60.00, 66.50, 'B', 3.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(20, '412250005', 'IF204', 41, 69.00, 57.00, 76.00, 69.60, 'B', 3.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(21, '412250006', 'IF201', 42, 65.00, 62.00, 80.00, 73.10, 'B+', 3.50, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(22, '412250006', 'IF202', 43, 79.00, 53.00, 62.00, 61.00, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(23, '412250006', 'IF203', 44, 79.00, 59.00, 57.00, 59.80, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(24, '412250006', 'IF204', 45, 71.00, 79.00, 42.00, 56.00, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(25, '412250007', 'IF201', 46, 89.00, 66.00, 47.00, 56.90, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(26, '412250007', 'IF202', 47, 92.00, 47.00, 56.00, 56.90, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(27, '412250007', 'IF203', 48, 68.00, 85.00, 92.00, 87.50, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(28, '412250007', 'IF204', 49, 74.00, 81.00, 50.00, 61.70, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(29, '412250008', 'IF201', 50, 63.00, 49.00, 62.00, 58.20, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(30, '412250008', 'IF202', 51, 60.00, 61.00, 61.00, 60.90, 'C', 2.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(31, '412250008', 'IF203', 52, 96.00, 93.00, 75.00, 82.50, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05'),
(32, '412250008', 'IF204', 53, 100.00, 77.00, 86.00, 84.70, 'A', 4.00, '2026-12-06 05:23:05', '2026-12-06 05:23:05');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `email`, `email_verified_at`, `password`, `role`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin001', 'Administrator Akademik', 'admin@siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'admin', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(2, '0412038801', 'Dr. Ahmad Fauzi, M.T.', 'ahmad.fauzi@siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'dosen', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(3, '0415048502', 'Siti Nurhaliza, M.Kom.', 'siti.nurhaliza@siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'dosen', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(4, '0420058003', 'Budi Santoso, M.Sc.', 'budi.santoso@siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'dosen', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(5, '412250001', 'Raka Pratama', '412250001@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(6, '412250002', 'Salsabila Putri', '412250002@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(7, '412250003', 'Dimas Aditya', '412250003@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(8, '412250004', 'Nadia Rahmawati', '412250004@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(9, '412250005', 'Fajar Nugraha', '412250005@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(10, '412250006', 'Citra Maharani', '412250006@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(11, '412250007', 'Bagas Saputra', '412250007@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59'),
(12, '412250008', 'Alya Zahra', '412250008@student.siakad.test', NULL, '$2y$12$wbXiiBcHlrJMVNjaHuSDBu3WME/o5/o7.LshxEgQSaPbt9kVYQcYe', 'mahasiswa', NULL, NULL, '2026-12-06 05:22:59', '2026-12-06 05:22:59');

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
-- Indexes for table `dosens`
--
ALTER TABLE `dosens`
  ADD PRIMARY KEY (`nidn`),
  ADD UNIQUE KEY `dosens_user_id_unique` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jadwals`
--
ALTER TABLE `jadwals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwals_kode_mk_foreign` (`kode_mk`),
  ADD KEY `jadwals_nidn_foreign` (`nidn`),
  ADD KEY `jadwals_kelas_id_foreign` (`kelas_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_kode_kelas_unique` (`kode_kelas`);

--
-- Indexes for table `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `krs_nim_foreign` (`nim`);

--
-- Indexes for table `krs_details`
--
ALTER TABLE `krs_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `krs_details_krs_id_foreign` (`krs_id`),
  ADD KEY `krs_details_jadwal_id_foreign` (`jadwal_id`),
  ADD KEY `krs_details_kode_mk_foreign` (`kode_mk`);

--
-- Indexes for table `kurikulums`
--
ALTER TABLE `kurikulums`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kurikulums_kode_kurikulum_unique` (`kode_kurikulum`);

--
-- Indexes for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`nim`),
  ADD UNIQUE KEY `mahasiswas_user_id_unique` (`user_id`),
  ADD KEY `mahasiswas_dosen_wali_nidn_foreign` (`dosen_wali_nidn`),
  ADD KEY `mahasiswas_kelas_id_foreign` (`kelas_id`),
  ADD KEY `mahasiswas_kurikulum_id_foreign` (`kurikulum_id`);

--
-- Indexes for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  ADD PRIMARY KEY (`kode_mk`),
  ADD KEY `mata_kuliahs_kurikulum_id_foreign` (`kurikulum_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilais`
--
ALTER TABLE `nilais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nilais_nim_foreign` (`nim`),
  ADD KEY `nilais_kode_mk_foreign` (`kode_mk`),
  ADD KEY `nilais_krs_detail_id_foreign` (`krs_detail_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwals`
--
ALTER TABLE `jadwals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `krs`
--
ALTER TABLE `krs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `krs_details`
--
ALTER TABLE `krs_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `kurikulums`
--
ALTER TABLE `kurikulums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `nilais`
--
ALTER TABLE `nilais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dosens`
--
ALTER TABLE `dosens`
  ADD CONSTRAINT `dosens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jadwals`
--
ALTER TABLE `jadwals`
  ADD CONSTRAINT `jadwals_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwals_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliahs` (`kode_mk`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwals_nidn_foreign` FOREIGN KEY (`nidn`) REFERENCES `dosens` (`nidn`) ON DELETE CASCADE;

--
-- Constraints for table `krs`
--
ALTER TABLE `krs`
  ADD CONSTRAINT `krs_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE;

--
-- Constraints for table `krs_details`
--
ALTER TABLE `krs_details`
  ADD CONSTRAINT `krs_details_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `krs_details_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliahs` (`kode_mk`) ON DELETE CASCADE,
  ADD CONSTRAINT `krs_details_krs_id_foreign` FOREIGN KEY (`krs_id`) REFERENCES `krs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD CONSTRAINT `mahasiswas_dosen_wali_nidn_foreign` FOREIGN KEY (`dosen_wali_nidn`) REFERENCES `dosens` (`nidn`) ON DELETE SET NULL,
  ADD CONSTRAINT `mahasiswas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `mahasiswas_kurikulum_id_foreign` FOREIGN KEY (`kurikulum_id`) REFERENCES `kurikulums` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `mahasiswas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  ADD CONSTRAINT `mata_kuliahs_kurikulum_id_foreign` FOREIGN KEY (`kurikulum_id`) REFERENCES `kurikulums` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nilais`
--
ALTER TABLE `nilais`
  ADD CONSTRAINT `nilais_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliahs` (`kode_mk`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_krs_detail_id_foreign` FOREIGN KEY (`krs_detail_id`) REFERENCES `krs_details` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswas` (`nim`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
