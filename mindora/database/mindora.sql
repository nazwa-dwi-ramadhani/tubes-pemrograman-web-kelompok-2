-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 05:12 AM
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
(2, 'Rina Nose', 'rina@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'guru', 'aktif', '198001012005', NULL, '2026-12-10 05:21:44', '2026-12-10 05:24:37'),
(3, 'Dedi Arisandi', 'dedi@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'guru', 'aktif', NULL, NULL, '2026-12-10 05:21:44', '2026-12-11 04:55:00'),
(4, 'Budi Santoso', 'budi@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'siswa', 'aktif', '2024001', 1, '2026-12-10 05:21:44', '2026-12-10 05:21:44'),
(5, 'Nazwa Dwi Ramadhani', 'duwik@gmail.com', '$2y$10$FexojVfeVCytESkY.rFj8exLEPZ.EYABgXOgnSNPzgo7HJO2SPF1.', 'siswa', 'aktif', '261402101', 1, '2026-12-10 05:31:02', '2026-12-10 05:31:02'),
(6, 'Reno Alfahri', 'reno@gmail.com', '$2y$10$QNDinYNwattYvsN7jz0Y3eCCI0oV0UK2GQ3Ur1G5E8JrVH4fQHaIS', 'siswa', 'aktif', '261401001', 1, '2026-12-10 05:39:49', '2026-12-10 05:39:49'),
(7, 'Kalef Samuel Manurung', 'kalef@mindora.id', '$2y$10$/EVGQejhjl1x62q3Yt6Z8uv.p1vGBeJUUJnuH0KtAuTZ.RV1Zvxau', 'siswa', 'aktif', '261402006', 2, '2026-12-10 05:40:31', '2026-12-10 05:40:31');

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
(1, 1, 1, 3, 1),
(2, 1, 2, 8, 0),
(3, 2, 1, 3, 1),
(4, 2, 2, 6, 1),
(5, 3, 3, 11, 1),
(6, 3, 4, 15, 0),
(7, 3, 5, 18, 1);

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
(1, 'bodoh', 1, '2026-12-10 05:21:44'),
(2, 'tolol', 1, '2026-12-10 05:21:44'),
(3, 'bego', 1, '2026-12-10 05:21:44'),
(4, 'goblok', 1, '2026-12-10 05:21:44'),
(5, 'paok', 1, '2026-12-10 10:04:53'),
(6, 'gila', 1, '2026-12-10 10:04:58');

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
(1, '8A'),
(2, 'XII-3');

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

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`id_komentar`, `id_materi`, `id_akun`, `id_induk`, `isi`, `status`, `kata_terdeteksi`, `created_at`) VALUES
(1, 1, 4, NULL, 'bego ya, eh maap salah', 'tersembunyi', 'bego', '2026-12-10 05:29:03'),
(2, 1, 4, NULL, 'bu tutor kalkulus', 'tampil', NULL, '2026-12-10 05:29:23'),
(3, 1, 5, NULL, 'apa tu kalkulus', 'tampil', NULL, '2026-12-10 05:33:09'),
(4, 1, 5, NULL, 'eh budi, kita belum belajar kalkulus la', 'tampil', NULL, '2026-12-10 05:33:13'),
(5, 1, 2, 2, 'nanti di kelas peminatan dilanjut ya budi', 'tampil', NULL, '2026-12-10 05:36:03'),
(6, 1, 2, 4, 'benar nak', 'tampil', NULL, '2026-12-10 05:36:21'),
(7, 1, 2, 3, 'nta la nak, bingung ibu', 'tampil', NULL, '2026-12-10 05:36:36');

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
(1, 2, 1, 1, 1, 'Kuis Pecahan', 'harian', '2026-12-10', 'selesai', '2026-12-10 05:21:44'),
(2, 2, 3, 1, NULL, 'Kuis materi ejaan, kata baku dan tanda baca', 'harian', '2026-12-11', 'aktif', '2026-12-11 04:16:58');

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
(3, 'Bahasa Indonesia'),
(2, 'IPA'),
(1, 'Matematika'),
(4, 'Seni Budaya');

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
(1, 2, 1, 1, 'Pecahan dan Desimal', 'Pecahan menyatakan bagian dari keseluruhan. Untuk mengubah pecahan ke desimal, bagi pembilang dengan penyebut.', NULL, NULL, NULL, NULL, '2026-12-10', '2026-12-10 05:21:44', '2026-12-10 05:21:44'),
(2, 3, 4, 2, 'Garis dan Bentuk', 'Garis dibentuk dari kumpulan titik titik.', '', '', '', 'https://youtu.be/G7O7mOvmqm0?si=tq2J8YMKoW1HjDrQ', '2026-12-10', '2026-12-10 05:45:32', '2026-12-10 05:45:32'),
(3, 3, 2, 2, 'Seni memahami tumbuhan', 'avdDBKEq d fbwahfwf KWFVWBFC Mewfhkj K hjbafkewf jwkheiohe bwrkw wkrwjrwe wenrebfne mwefnbjfb jekeahbd akhfbahkfb abfnbfn aj ja', '', 'materi_6b1b830b6405b.pdf', 'Kelompok_3_Tubes.pdf', 'https://youtu.be/G7O7mOvmqm0?si=tq2J8YMKoW1HjDrQ', '2026-12-11', '2026-12-11 04:58:51', '2026-12-11 04:58:51');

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
(1, 1, 'A', '1/6', 0),
(2, 1, 'B', '2/4', 0),
(3, 1, 'C', '3/4', 1),
(4, 1, 'D', '1', 0),
(5, 2, 'A', '0,35', 0),
(6, 2, 'B', '0,6', 1),
(7, 2, 'C', '0,53', 0),
(8, 2, 'D', '1,5', 0),
(9, 3, 'A', 'Bertanya', 0),
(10, 3, 'B', 'Perintah', 0),
(11, 3, 'C', 'Berhenti', 1),
(12, 3, 'D', 'Lanjut', 0),
(13, 4, 'A', 'Aktip', 0),
(14, 4, 'B', 'Aktiv', 1),
(15, 4, 'C', 'Active', 0),
(16, 4, 'D', 'Aktief', 0),
(17, 5, 'A', 'Praktek', 0),
(18, 5, 'B', 'Praktik', 1),
(19, 5, 'C', 'Practik', 0),
(20, 5, 'D', 'Semua Jawaban Benar', 0);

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
(1, 1, 4, '2026-12-10 12:27:42', '2026-12-10 12:27:42', 1, 2, 50.00),
(2, 1, 5, '2026-12-10 12:33:46', '2026-12-10 12:33:46', 2, 2, 100.00),
(3, 2, 4, '2026-12-11 11:18:57', '2026-12-11 11:18:57', 2, 3, 66.67);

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
(1, 1, 1, 'Hasil dari 1/2 + 1/4 adalah...'),
(2, 1, 2, 'Bentuk desimal dari 3/5 adalah...'),
(3, 2, 1, 'Apa fungsi tanda titik dalam kalimat?'),
(4, 2, 2, 'Pilihlah kata baku berikut!'),
(5, 2, 3, 'Kata baku yang benar adalah…');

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
  MODIFY `id_akun` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id_jawaban` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kata_terlarang`
--
ALTER TABLE `kata_terlarang`
  MODIFY `id_kata` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kuis`
--
ALTER TABLE `kuis`
  MODIFY `id_kuis` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `opsi_soal`
--
ALTER TABLE `opsi_soal`
  MODIFY `id_opsi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `percobaan_kuis`
--
ALTER TABLE `percobaan_kuis`
  MODIFY `id_percobaan` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
