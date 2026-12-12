-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 04:51 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mindora`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id_akun` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','guru','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `status_akun` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `nomor_induk` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kelas` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id_akun`, `nama`, `email`, `password`, `role`, `status_akun`, `nomor_induk`, `id_kelas`, `created_at`, `updated_at`) VALUES
(1, 'Andi Kurniawan', 'admin@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'admin', 'aktif', NULL, NULL, '2026-12-10 05:21:44', '2026-12-10 05:23:35'),
(8, 'Budi Susanto, S.Pd.', 'budi@mindora.id', '$2y$10$JkTB4LqeYAre0jjjFupXi.KjKQBeGcCeqb.10S3qpTAI2ogcKqVI6', 'guru', 'aktif', '000222333336273', NULL, '2026-12-12 03:38:15', '2026-12-12 03:56:05'),
(9, 'Rina Nose', 'rinanose@mindora.id', '$2y$10$8FHNg9YHzCy/OUl0Wc80l.W55ssbHJ5w/rRmxlPIvuZw0tWgwRm0C', 'guru', 'aktif', '1271006655631234', NULL, '2026-12-12 03:43:36', '2026-12-12 03:43:36'),
(10, 'Ratna Sari, M.Pd.', 'ratna@mindora.id', '$2y$10$6AAhjOqJ1Y2w1sNfq59uy.bjNAu40cxYy0ZBKILJQ57Mx1vQF5cV.', 'guru', 'aktif', '1234567812345678', NULL, '2026-12-12 03:53:55', '2026-12-12 03:53:55'),
(11, 'Hendra Wijaya, S.Si.', 'hendra@mindora.id', '$2y$10$TPkN2BPKH3YbElKLMVhs/um1PQ00O3yx5r01TMCLj.ZOhayYii2xK', 'guru', 'aktif', '2345678901234567', NULL, '2026-12-12 03:54:57', '2026-12-12 03:55:57'),
(12, 'Ayu Lestari, S.Pd.', 'ayu@mindora.id', '$2y$10$mLt.Qlnc.6uToyW/RI/9lOzA4xMmQo8g7J47ru5ojIyJeEMPLuBCS', 'guru', 'aktif', '3456789012345678', NULL, '2026-12-12 03:55:36', '2026-12-12 03:55:53'),
(13, 'Aksa Sakha Muktafi', 'aksa@mindora.id', '$2y$10$wGySB.uOffOxLHVYBgjP7OZupafsWH.xFBbn7MDu1NUFY3Afx3anO', 'siswa', 'aktif', '26053', 2, '2026-12-12 03:56:53', '2026-12-12 04:02:52'),
(14, 'Dewi Asih Amelia Putri', 'dewi@mindora.id', '$2y$10$Jlbe6mGvhdKPgqXdRaAPfO8KbZsBvhVdkq5vHeZVnB.3xaxaIqMu6', 'siswa', 'aktif', '24026', 5, '2026-12-12 04:00:24', '2026-12-12 04:02:45'),
(15, 'Hafiz Maulana Akbar', 'hafiz@mindora.id', '$2y$10$1y9F.T75KlEMgKWf.D4jYetiAMdT0UdpdKfqDVdS/JzYyvTYPSl/a', 'siswa', 'aktif', '25002', 3, '2026-12-12 04:02:38', '2026-12-12 04:02:38'),
(16, 'Farel Ardiansyah Putra', 'farel@mindora.id', '$2y$10$ri6dIQ.JubZut7HW7FXMsOsprRa8CjprTMLdJDyt1MUNvdDE6bNO2', 'siswa', 'aktif', '26018', 1, '2026-12-12 04:03:33', '2026-12-12 04:03:33'),
(17, 'Keisha Zahra Salsabila', 'ica@mindora.id', '$2y$10$gRA0JMyeaECgp576.3GlvORtxmj3jRCaHriGWYB9HfDGVMRuFVH3m', 'siswa', 'aktif', '26034', 2, '2026-12-12 04:04:27', '2026-12-12 04:04:34'),
(18, 'Intan Permata Sari', 'intan@mindora.id', '$2y$10$fcBRjXvL85tIaXhtlOgTbeyLV/exhohVAIJV1LYtqP7g6H5DEBf8C', 'siswa', 'aktif', '25015', 3, '2026-12-12 04:05:19', '2026-12-12 04:05:19'),
(19, 'Azmi Ramadhan', 'azmi@mindora.id', '$2y$10$AeqV.MYVCMgE/vh7nTLwZO8aSgN/OuQdQ98sbDGhqD5Lpb1a/Ztsi', 'siswa', 'aktif', '24043', 6, '2026-12-12 04:49:02', '2026-12-12 04:49:02');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id_jawaban` int UNSIGNED NOT NULL,
  `id_percobaan` int UNSIGNED NOT NULL,
  `id_soal` int UNSIGNED NOT NULL,
  `id_opsi` int UNSIGNED DEFAULT NULL,
  `is_benar` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id_jawaban`, `id_percobaan`, `id_soal`, `id_opsi`, `is_benar`) VALUES
(1, 1, 4, 15, 1),
(2, 1, 5, 17, 0),
(3, 1, 6, 24, 1),
(4, 2, 1, 3, 0),
(5, 2, 2, 6, 1),
(6, 2, 3, 10, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kata_terlarang`
--

CREATE TABLE `kata_terlarang` (
  `id_kata` int UNSIGNED NOT NULL,
  `kata` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_admin` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kata_terlarang`
--

INSERT INTO `kata_terlarang` (`id_kata`, `kata`, `id_admin`, `created_at`) VALUES
(1, 'bodoh', 1, '2026-12-12 03:40:25'),
(2, 'bodo', 1, '2026-12-12 03:40:29'),
(3, 'bego', 1, '2026-12-12 03:40:43'),
(4, 'tolol', 1, '2026-12-12 03:40:51'),
(5, 'sinting', 1, '2026-12-12 03:41:52'),
(6, 'paok', 1, '2026-12-12 03:41:58');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int UNSIGNED NOT NULL,
  `nama_kelas` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(1, 'X-1'),
(2, 'X-2'),
(3, 'XI-1'),
(4, 'XI-2'),
(5, 'XII-1'),
(6, 'XII-2');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int UNSIGNED NOT NULL,
  `id_materi` int UNSIGNED NOT NULL,
  `id_akun` int UNSIGNED NOT NULL,
  `id_induk` int UNSIGNED DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('tampil','tersembunyi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tampil',
  `kata_terdeteksi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kuis`
--

CREATE TABLE `kuis` (
  `id_kuis` int UNSIGNED NOT NULL,
  `id_guru` int UNSIGNED NOT NULL,
  `id_mapel` int UNSIGNED NOT NULL,
  `id_kelas` int UNSIGNED NOT NULL,
  `id_materi` int UNSIGNED DEFAULT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('harian','evaluasi_materi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'harian',
  `tanggal_kuis` date NOT NULL,
  `status` enum('draft','aktif','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kuis`
--

INSERT INTO `kuis` (`id_kuis`, `id_guru`, `id_mapel`, `id_kelas`, `id_materi`, `judul`, `jenis`, `tanggal_kuis`, `status`, `created_at`) VALUES
(1, 12, 4, 6, NULL, 'Teks LHO, Proposal, dan Surat Lamaran', 'evaluasi_materi', '2026-12-12', 'aktif', '2026-12-12 04:39:59'),
(2, 11, 1, 3, NULL, 'Pengukuran, Fluida Statis, dan Listrik Dinamis', 'harian', '2026-12-12', 'aktif', '2026-12-12 04:43:40');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int UNSIGNED NOT NULL,
  `nama_mapel` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id_mapel`, `nama_mapel`) VALUES
(4, 'Bahasa Indonesia'),
(10, 'Bahasa Inggris'),
(3, 'Biologi'),
(9, 'Ekonomi'),
(1, 'Fisika'),
(7, 'Kewirausahaan'),
(5, 'Kimia'),
(2, 'Matematika'),
(8, 'Pendidikan Agama'),
(6, 'Seni Budaya');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id_materi` int UNSIGNED NOT NULL,
  `id_guru` int UNSIGNED NOT NULL,
  `id_mapel` int UNSIGNED NOT NULL,
  `id_kelas` int UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rangkuman` text COLLATE utf8mb4_unicode_ci,
  `tautan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen_nama` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_materi` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id_materi`, `id_guru`, `id_mapel`, `id_kelas`, `judul`, `rangkuman`, `tautan`, `dokumen_path`, `dokumen_nama`, `video_url`, `tanggal_materi`, `created_at`, `updated_at`) VALUES
(1, 9, 2, 1, 'Sistem Persamaan Linear Dua Variabel (SPLDV)', 'SPLDV adalah dua persamaan linear yang memiliki dua variabel berpangkat satu (biasanya \\(x\\) dan \\(y\\)). Nilai variabel dapat dicari menggunakan metode eliminasi, substitusi, grafik, atau gabungan.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:10:59', '2026-12-12 04:10:59'),
(2, 9, 2, 2, 'Sistem Persamaan Linear Dua Variabel (SPLDV)', 'SPLDV adalah dua persamaan linear yang memiliki dua variabel berpangkat satu (biasanya \\(x\\) dan \\(y\\)). Nilai variabel dapat dicari menggunakan metode eliminasi, substitusi, grafik, atau gabungan.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:12:04', '2026-12-12 04:12:04'),
(3, 9, 2, 3, 'Operasi Aljabar, Determinan, dan Invers', 'Matriks adalah susunan bilangan berbentuk persegi panjang dalam baris dan kolom. Materi ini mencakup penjumlahan, perkalian matriks, pencarian determinan ordo 2x2 dan 3x3, serta invers matriks.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:13:46', '2026-12-12 04:13:46'),
(4, 9, 2, 4, 'Operasi Aljabar, Determinan, dan Invers', 'Matriks adalah susunan bilangan berbentuk persegi panjang dalam baris dan kolom. Materi ini mencakup penjumlahan, perkalian matriks, pencarian determinan ordo 2x2 dan 3x3, serta invers matriks.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:14:00', '2026-12-12 04:14:00'),
(5, 9, 2, 5, 'Limit Fungsi Aljabar dan Turunan Pertama', 'Limit menjelaskan nilai yang didekati suatu fungsi saat variabelnya mendekati titik tertentu. Konsep limit menjadi dasar dalam menentukan turunan (diferensial) untuk mencari gradien garis singgung dan nilai stasioner.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:17:26', '2026-12-12 04:17:26'),
(6, 9, 2, 6, 'Limit Fungsi Aljabar dan Turunan Pertama', 'Limit menjelaskan nilai yang didekati suatu fungsi saat variabelnya mendekati titik tertentu. Konsep limit menjadi dasar dalam menentukan turunan (diferensial) untuk mencari gradien garis singgung dan nilai stasioner.', 'https://kemdikbud.go.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:17:41', '2026-12-12 04:17:41'),
(7, 11, 1, 1, 'Besaran, Satuan, dan Pengukuran dalam Kerja Ilmiah', 'Pengukuran membandingkan besaran dengan satuan standar (SI). Materi ini membahas penggunaan jangka sorong, mikrometer sekrup, aturan angka penting, serta ketidakpastian pengukuran.', '', '', '', '', '2026-12-12', '2026-12-12 04:21:13', '2026-12-12 04:22:11'),
(8, 11, 1, 2, 'Besaran, Satuan, dan Pengukuran dalam Kerja Ilmiah', 'Pengukuran membandingkan besaran dengan satuan standar (SI). Materi ini membahas penggunaan jangka sorong, mikrometer sekrup, aturan angka penting, serta ketidakpastian pengukuran.', '', '', '', '', '2026-12-12', '2026-12-12 04:21:59', '2026-12-12 04:22:19'),
(9, 11, 1, 3, 'Fluida Statis: Tekanan Hidrostatis dan Hukum Archimedes', 'Fluida statis mempelajari zat alir yang diam. Konsep utamanya meliputi tekanan hidrostatis (\\(P = \\rho \\cdot g \\cdot h\\)), Hukum Pascal pada dongkrak hidrolik, serta gaya apung Hukum Archimedes.', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:22:47', '2026-12-12 04:22:47'),
(10, 11, 1, 4, 'Fluida Statis: Tekanan Hidrostatis dan Hukum Archimedes', 'Fluida statis mempelajari zat alir yang diam. Konsep utamanya meliputi tekanan hidrostatis (\\(P = \\rho \\cdot g \\cdot h\\)), Hukum Pascal pada dongkrak hidrolik, serta gaya apung Hukum Archimedes.', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:23:14', '2026-12-12 04:23:14'),
(11, 11, 1, 5, 'Listrik Dinamis: Hukum Ohm dan Rangkaian Hambatan', 'Arus listrik mengalir akibat beda potensial (\\(V = I \\cdot R\\)). Hambatan dapat disusun secara seri untuk membagi tegangan atau paralel untuk membagi arus listrik sesuai Hukum Kirchhoff.', 'https://kemdikbud.go.id', '', '', '', '2026-12-12', '2026-12-12 04:23:47', '2026-12-12 04:23:47'),
(12, 11, 1, 6, 'Listrik Dinamis: Hukum Ohm dan Rangkaian Hambatan', 'Arus listrik mengalir akibat beda potensial (\\(V = I \\cdot R\\)). Hambatan dapat disusun secara seri untuk membagi tegangan atau paralel untuk membagi arus listrik sesuai Hukum Kirchhoff.', 'https://kemdikbud.go.id', '', '', '', '2026-12-12', '2026-12-12 04:24:09', '2026-12-12 04:24:09'),
(13, 12, 4, 1, 'Mengungkap Fakta Alam secara Objektif dalam Teks Laporan Hasil Observasi', 'Teks Laporan Hasil Observasi (LHO) menyajikan informasi faktual hasil pengamatan langsung. Strukturnya terdiri dari pernyataan umum (klasifikasi), deskripsi bagian, dan deskripsi manfaat.', 'https://rumahbelajar.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:25:46', '2026-12-12 04:25:46'),
(14, 12, 4, 2, 'Mengungkap Fakta Alam secara Objektif dalam Teks Laporan Hasil Observasi', 'Teks Laporan Hasil Observasi (LHO) menyajikan informasi faktual hasil pengamatan langsung. Strukturnya terdiri dari pernyataan umum (klasifikasi), deskripsi bagian, dan deskripsi manfaat.', 'https://rumahbelajar.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:26:10', '2026-12-12 04:26:10'),
(15, 12, 4, 3, 'Menyusun Proposal Kegiatan dan Karya Ilmiah', 'Proposal adalah rencana kerja yang disusun secara sistematis dan formal untuk mendapatkan persetujuan atau bantuan dana. Bagian utamanya meliputi latar belakang, tujuan, ruang lingkup, metode, dan anggaran.', 'https://rumahbelajar.id', '', '', '', '2026-12-12', '2026-12-12 04:26:37', '2026-12-12 04:26:37'),
(16, 12, 4, 4, 'Menyusun Proposal Kegiatan dan Karya Ilmiah', 'Proposal adalah rencana kerja yang disusun secara sistematis dan formal untuk mendapatkan persetujuan atau bantuan dana. Bagian utamanya meliputi latar belakang, tujuan, ruang lingkup, metode, dan anggaran.', 'https://rumahbelajar.id', '', '', '', '2026-12-12', '2026-12-12 04:26:50', '2026-12-12 04:26:50'),
(17, 12, 4, 5, 'Sistematika dan Kebahasaan Surat Lamaran Pekerjaan', 'Surat lamaran pekerjaan adalah surat resmi dari pribadi kepada instansi untuk melamar posisi tertentu. Penulisannya harus menggunakan bahasa baku, kalimat efektif, serta memuat lampiran kualifikasi pelamar.', 'https://rumahbelajar.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:27:14', '2026-12-12 04:27:14'),
(18, 12, 4, 6, 'Sistematika dan Kebahasaan Surat Lamaran Pekerjaan', 'Surat lamaran pekerjaan adalah surat resmi dari pribadi kepada instansi untuk melamar posisi tertentu. Penulisannya harus menggunakan bahasa baku, kalimat efektif, serta memuat lampiran kualifikasi pelamar.', 'https://rumahbelajar.id', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:27:26', '2026-12-12 04:27:26'),
(19, 10, 10, 1, 'Descriptive Text: Describing Places and Historical Buildings', 'Descriptive text bertujuan menggambarkan objek secara spesifik. Teks ini menggunakan struktur Identification dan Description dengan dominasi Simple Present Tense serta kata sifat (adjectives).', '', '', '', '', '2026-12-12', '2026-12-12 04:29:42', '2026-12-12 04:29:42'),
(20, 10, 10, 2, 'Descriptive Text: Describing Places and Historical Buildings', 'Descriptive text bertujuan menggambarkan objek secara spesifik. Teks ini menggunakan struktur Identification dan Description dengan dominasi Simple Present Tense serta kata sifat (adjectives).', '', '', '', '', '2026-12-12', '2026-12-12 04:29:51', '2026-12-12 04:29:51'),
(21, 10, 10, 3, 'Analytical Exposition Text: Expressing Opinions Persuasively', 'Analytical exposition memaparkan argumen logis untuk meyakinkan pembaca bahwa suatu topik penting. Strukturnya terdiri atas Thesis, Arguments, dan Reiteration.', 'https://britishcouncil.org', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:30:20', '2026-12-12 04:30:20'),
(22, 10, 10, 4, 'Analytical Exposition Text: Expressing Opinions Persuasively', 'Analytical exposition memaparkan argumen logis untuk meyakinkan pembaca bahwa suatu topik penting. Strukturnya terdiri atas Thesis, Arguments, dan Reiteration.', 'https://britishcouncil.org', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:30:39', '2026-12-12 04:30:39'),
(23, 10, 10, 5, 'News Item Text: Understanding Journalistic Information', 'News item text menyampaikan peristiwa aktual yang layak diberitakan (newsworthy). Strukturnya mencakup Main Event, Elaboration (latar belakang kejadian), dan Resource of Information (kutipan narasumber).', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:30:59', '2026-12-12 04:30:59'),
(24, 10, 10, 6, 'News Item Text: Understanding Journalistic Information', 'News item text menyampaikan peristiwa aktual yang layak diberitakan (newsworthy). Strukturnya mencakup Main Event, Elaboration (latar belakang kejadian), dan Resource of Information (kutipan narasumber).', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:31:09', '2026-12-12 04:31:09'),
(25, 8, 9, 1, 'Konsep Dasar Ilmu Ekonomi dan Kelangkaan Sumber Daya', 'Masalah pokok ekonomi muncul akibat kebutuhan manusia yang tidak terbatas berhadapan dengan alat pemuas yang terbatas (kelangkaan), sehingga manusia harus menentukan skala prioritas dan biaya peluang (opportunity cost).', 'https://investopedia.com', '', '', '', '2026-12-12', '2026-12-12 04:32:09', '2026-12-12 04:32:09'),
(26, 8, 9, 2, 'Konsep Dasar Ilmu Ekonomi dan Kelangkaan Sumber Daya', 'Masalah pokok ekonomi muncul akibat kebutuhan manusia yang tidak terbatas berhadapan dengan alat pemuas yang terbatas (kelangkaan), sehingga manusia harus menentukan skala prioritas dan biaya peluang (opportunity cost).', 'https://investopedia.com', '', '', '', '2026-12-12', '2026-12-12 04:32:21', '2026-12-12 04:32:21'),
(27, 8, 9, 3, 'Pendapatan Nasional dan Pertumbuhan Ekonomi', 'Pendapatan nasional (PDB/PNB) mengukur total nilai barang dan jasa yang dihasilkan suatu negara dalam satu tahun. Perhitungannya dilakukan melalui pendekatan produksi, pendapatan, dan pengeluaran.', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:32:58', '2026-12-12 04:32:58'),
(28, 8, 9, 4, 'Pendapatan Nasional dan Pertumbuhan Ekonomi', 'Pendapatan nasional (PDB/PNB) mengukur total nilai barang dan jasa yang dihasilkan suatu negara dalam satu tahun. Perhitungannya dilakukan melalui pendekatan produksi, pendapatan, dan pengeluaran.', '', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:33:06', '2026-12-12 04:33:06'),
(29, 8, 9, 5, 'Siklus Akuntansi Perusahaan Jasa', 'Siklus akuntansi dimulai dari pencatatan bukti transaksi ke jurnal umum, pemindahbukuan ke buku besar, penyusunan neraca saldo, jurnal penyesuaian, hingga penyusunan laporan keuangan (laba rugi, perubahan modal, neraca).', 'https://investopedia.com', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:33:37', '2026-12-12 04:33:37'),
(30, 8, 9, 6, 'Siklus Akuntansi Perusahaan Jasa', 'Siklus akuntansi dimulai dari pencatatan bukti transaksi ke jurnal umum, pemindahbukuan ke buku besar, penyusunan neraca saldo, jurnal penyesuaian, hingga penyusunan laporan keuangan (laba rugi, perubahan modal, neraca).', 'https://investopedia.com', '', '', 'https://youtube.com', '2026-12-12', '2026-12-12 04:33:59', '2026-12-12 04:33:59');

-- --------------------------------------------------------

--
-- Table structure for table `opsi_soal`
--

CREATE TABLE `opsi_soal` (
  `id_opsi` int UNSIGNED NOT NULL,
  `id_soal` int UNSIGNED NOT NULL,
  `label` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks_opsi` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_benar` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opsi_soal`
--

INSERT INTO `opsi_soal` (`id_opsi`, `id_soal`, `label`, `teks_opsi`, `is_benar`) VALUES
(1, 1, 'A', 'Pernyataan umum', 1),
(2, 1, 'B', 'Deskripsi bagian', 0),
(3, 1, 'C', 'Deskripsi manfaat', 0),
(4, 1, 'D', 'Kesimpulan', 0),
(5, 2, 'A', 'Tujuan kegiatan', 0),
(6, 2, 'B', 'Latar belakang', 1),
(7, 2, 'C', 'Susunan panitia', 0),
(8, 2, 'D', 'Rencana anggaran', 0),
(9, 3, 'A', 'Atas perhatiannya, saya ucapkan terima kasih banyak.', 0),
(10, 3, 'B', 'Demikian surat ini, terima kasih atas perhatian Bapak/Ibu.', 0),
(11, 3, 'C', 'Atas perhatian Bapak/Ibu, saya mengucapkan terima kasih.', 1),
(12, 3, 'D', 'Sekian dan terima kasih atas kerjasamanya.', 0),
(13, 4, 'A', 'Mistar', 0),
(14, 4, 'B', 'Jangka sorong', 0),
(15, 4, 'C', 'Mikrometer sekrup', 1),
(16, 4, 'D', 'Meteran gulung', 0),
(17, 5, 'A', 'Luas permukaan wadah', 0),
(18, 5, 'B', 'Kedalaman titik dari permukaan zat cair', 1),
(19, 5, 'C', 'Bentuk wadah zat cair', 0),
(20, 5, 'D', 'Volume total wadah', 0),
(21, 6, 'A', '8 Volt', 0),
(22, 6, 'B', '5 Volt', 0),
(23, 6, 'C', '12 Volt', 0),
(24, 6, 'D', '20 Volt', 1);

-- --------------------------------------------------------

--
-- Table structure for table `percobaan_kuis`
--

CREATE TABLE `percobaan_kuis` (
  `id_percobaan` int UNSIGNED NOT NULL,
  `id_kuis` int UNSIGNED NOT NULL,
  `id_siswa` int UNSIGNED NOT NULL,
  `waktu_mulai` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `waktu_selesai` datetime DEFAULT NULL,
  `jumlah_benar` smallint UNSIGNED NOT NULL DEFAULT '0',
  `jumlah_soal` smallint UNSIGNED NOT NULL DEFAULT '0',
  `nilai` decimal(5,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `percobaan_kuis`
--

INSERT INTO `percobaan_kuis` (`id_percobaan`, `id_kuis`, `id_siswa`, `waktu_mulai`, `waktu_selesai`, `jumlah_benar`, `jumlah_soal`, `nilai`) VALUES
(1, 2, 18, '2026-12-12 11:46:04', '2026-12-12 11:46:04', 2, 3, 66.67),
(2, 1, 19, '2026-12-12 11:49:22', '2026-12-12 11:49:22', 1, 3, 33.33);

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id_soal` int UNSIGNED NOT NULL,
  `id_kuis` int UNSIGNED NOT NULL,
  `no_urut` tinyint UNSIGNED NOT NULL,
  `pertanyaan` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id_soal`, `id_kuis`, `no_urut`, `pertanyaan`) VALUES
(1, 1, 1, 'Bagian struktur Teks Laporan Hasil Observasi yang berisi pengelompokan objek berdasarkan ciri umum disebut...'),
(2, 1, 2, 'Unsur dalam proposal kegiatan yang menjelaskan alasan pentingnya suatu acara dilaksanakan terdapat pada bagian...'),
(3, 1, 3, 'Penulisan salam penutup yang paling tepat dan baku pada surat lamaran pekerjaan adalah...'),
(4, 2, 1, 'Alat ukur panjang yang memiliki tingkat ketelitian paling tinggi hingga \\(0,01\\text{ mm}\\) adalah..'),
(5, 2, 2, 'Faktor yang memengaruhi besarnya tekanan hidrostatis pada suatu titik di dalam zat cair diam adalah..'),
(6, 2, 3, 'Sebuah hambatan sebesar \\(10\\ \\Omega\\) dialiri arus listrik sebesar \\(2\\text{ A}\\). Beda potensial (tegangan) pada ujung-ujung hambatan tersebut adalah...');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_laporan_nilai`
-- (See below for the actual view)
--
CREATE TABLE `v_laporan_nilai` (
`id_kuis` int unsigned
,`id_percobaan` int unsigned
,`id_siswa` int unsigned
,`jenis` enum('harian','evaluasi_materi')
,`judul_kuis` varchar(150)
,`jumlah_benar` smallint unsigned
,`jumlah_soal` smallint unsigned
,`nama_kelas` varchar(20)
,`nama_mapel` varchar(80)
,`nama_siswa` varchar(100)
,`nilai` decimal(5,2)
,`waktu_selesai` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_progres_siswa`
-- (See below for the actual view)
--
CREATE TABLE `v_progres_siswa` (
`id_siswa` int unsigned
,`jumlah_kuis_dikerjakan` bigint
,`nama_mapel` varchar(80)
,`nama_siswa` varchar(100)
,`rata_rata_nilai` decimal(6,2)
);

-- --------------------------------------------------------

--
-- Structure for view `v_laporan_nilai`
--
DROP TABLE IF EXISTS `v_laporan_nilai`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_laporan_nilai`  AS SELECT `p`.`id_percobaan` AS `id_percobaan`, `k`.`id_kuis` AS `id_kuis`, `k`.`judul` AS `judul_kuis`, `k`.`jenis` AS `jenis`, `m`.`nama_mapel` AS `nama_mapel`, `kl`.`nama_kelas` AS `nama_kelas`, `a`.`id_akun` AS `id_siswa`, `a`.`nama` AS `nama_siswa`, `p`.`waktu_selesai` AS `waktu_selesai`, `p`.`jumlah_benar` AS `jumlah_benar`, `p`.`jumlah_soal` AS `jumlah_soal`, `p`.`nilai` AS `nilai` FROM ((((`percobaan_kuis` `p` join `kuis` `k` on((`k`.`id_kuis` = `p`.`id_kuis`))) join `mapel` `m` on((`m`.`id_mapel` = `k`.`id_mapel`))) join `kelas` `kl` on((`kl`.`id_kelas` = `k`.`id_kelas`))) join `akun` `a` on((`a`.`id_akun` = `p`.`id_siswa`))) WHERE (`p`.`waktu_selesai` is not null) ;

-- --------------------------------------------------------

--
-- Structure for view `v_progres_siswa`
--
DROP TABLE IF EXISTS `v_progres_siswa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_progres_siswa`  AS SELECT `v_laporan_nilai`.`id_siswa` AS `id_siswa`, `v_laporan_nilai`.`nama_siswa` AS `nama_siswa`, `v_laporan_nilai`.`nama_mapel` AS `nama_mapel`, count(0) AS `jumlah_kuis_dikerjakan`, round(avg(`v_laporan_nilai`.`nilai`),2) AS `rata_rata_nilai` FROM `v_laporan_nilai` GROUP BY `v_laporan_nilai`.`id_siswa`, `v_laporan_nilai`.`nama_siswa`, `v_laporan_nilai`.`nama_mapel` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `uq_akun_email` (`email`),
  ADD KEY `fk_akun_kelas` (`id_kelas`);

--
-- Indexes for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD UNIQUE KEY `uq_jawaban` (`id_percobaan`,`id_soal`),
  ADD KEY `fk_jw_soal` (`id_soal`),
  ADD KEY `fk_jw_opsi` (`id_opsi`);

--
-- Indexes for table `kata_terlarang`
--
ALTER TABLE `kata_terlarang`
  ADD PRIMARY KEY (`id_kata`),
  ADD UNIQUE KEY `uq_kata` (`kata`),
  ADD KEY `fk_kata_admin` (`id_admin`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD UNIQUE KEY `uq_kelas_nama` (`nama_kelas`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `ix_komentar_materi` (`id_materi`,`status`),
  ADD KEY `ix_komentar_induk` (`id_induk`),
  ADD KEY `fk_kom_akun` (`id_akun`);

--
-- Indexes for table `kuis`
--
ALTER TABLE `kuis`
  ADD PRIMARY KEY (`id_kuis`),
  ADD KEY `ix_kuis_kelas_mapel` (`id_kelas`,`id_mapel`),
  ADD KEY `fk_kuis_guru` (`id_guru`),
  ADD KEY `fk_kuis_mapel` (`id_mapel`),
  ADD KEY `fk_kuis_materi` (`id_materi`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id_mapel`),
  ADD UNIQUE KEY `uq_mapel_nama` (`nama_mapel`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`),
  ADD KEY `ix_materi_kelas_mapel` (`id_kelas`,`id_mapel`),
  ADD KEY `ix_materi_guru` (`id_guru`),
  ADD KEY `fk_materi_mapel` (`id_mapel`);

--
-- Indexes for table `opsi_soal`
--
ALTER TABLE `opsi_soal`
  ADD PRIMARY KEY (`id_opsi`),
  ADD UNIQUE KEY `uq_opsi_label` (`id_soal`,`label`);

--
-- Indexes for table `percobaan_kuis`
--
ALTER TABLE `percobaan_kuis`
  ADD PRIMARY KEY (`id_percobaan`),
  ADD UNIQUE KEY `uq_pk_kuis_siswa` (`id_kuis`,`id_siswa`),
  ADD KEY `ix_pk_siswa` (`id_siswa`,`waktu_selesai`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD UNIQUE KEY `uq_soal_urut` (`id_kuis`,`no_urut`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id_jawaban` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kata_terlarang`
--
ALTER TABLE `kata_terlarang`
  MODIFY `id_kata` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kuis`
--
ALTER TABLE `kuis`
  MODIFY `id_kuis` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `opsi_soal`
--
ALTER TABLE `opsi_soal`
  MODIFY `id_opsi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `percobaan_kuis`
--
ALTER TABLE `percobaan_kuis`
  MODIFY `id_percobaan` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `akun`
--
ALTER TABLE `akun`
  ADD CONSTRAINT `fk_akun_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD CONSTRAINT `fk_jw_opsi` FOREIGN KEY (`id_opsi`) REFERENCES `opsi_soal` (`id_opsi`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jw_percobaan` FOREIGN KEY (`id_percobaan`) REFERENCES `percobaan_kuis` (`id_percobaan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jw_soal` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kata_terlarang`
--
ALTER TABLE `kata_terlarang`
  ADD CONSTRAINT `fk_kata_admin` FOREIGN KEY (`id_admin`) REFERENCES `akun` (`id_akun`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `komentar`
--
ALTER TABLE `komentar`
  ADD CONSTRAINT `fk_kom_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kom_induk` FOREIGN KEY (`id_induk`) REFERENCES `komentar` (`id_komentar`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kom_materi` FOREIGN KEY (`id_materi`) REFERENCES `materi` (`id_materi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kuis`
--
ALTER TABLE `kuis`
  ADD CONSTRAINT `fk_kuis_guru` FOREIGN KEY (`id_guru`) REFERENCES `akun` (`id_akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuis_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuis_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kuis_materi` FOREIGN KEY (`id_materi`) REFERENCES `materi` (`id_materi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `fk_materi_guru` FOREIGN KEY (`id_guru`) REFERENCES `akun` (`id_akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_materi_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_materi_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mapel` (`id_mapel`) ON UPDATE CASCADE;

--
-- Constraints for table `opsi_soal`
--
ALTER TABLE `opsi_soal`
  ADD CONSTRAINT `fk_opsi_soal` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id_soal`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `percobaan_kuis`
--
ALTER TABLE `percobaan_kuis`
  ADD CONSTRAINT `fk_pk_kuis` FOREIGN KEY (`id_kuis`) REFERENCES `kuis` (`id_kuis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pk_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `akun` (`id_akun`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `fk_soal_kuis` FOREIGN KEY (`id_kuis`) REFERENCES `kuis` (`id_kuis`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
