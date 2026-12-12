-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 01:54 AM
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
-- Database: `mindora`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id_akun` int UNSIGNED NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','guru','siswa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `status_akun` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `nomor_induk` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_kelas` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id_akun`, `nama`, `email`, `password`, `role`, `status_akun`, `nomor_induk`, `id_kelas`, `created_at`, `updated_at`) VALUES
(1, 'Andi Kurniawan', 'admin@mindora.id', '$2y$10$wSSV2sykMgQotJv3O13zaOMlFD4eaJeN4qgOTYPlDTuUd4tdmhWBu', 'admin', 'aktif', NULL, NULL, '2026-12-10 05:21:44', '2026-12-11 10:40:44'),
(2, 'Rina Nose', 'rina@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'guru', 'aktif', '198001012005', NULL, '2026-12-10 05:21:44', '2026-12-10 05:24:37'),
(3, 'Dedi Arisandi', 'dedi@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'guru', 'aktif', NULL, NULL, '2026-12-10 05:21:44', '2026-12-11 04:55:00'),
(4, 'Budi Santoso', 'budi@mindora.id', '$2b$10$9wWt8U2oIk03iCy78tddrullb5b3F3Pk0fbHkjSDrixwbNgkOZ6gC', 'siswa', 'aktif', '2024001', 1, '2026-12-10 05:21:44', '2026-12-10 05:21:44'),
(5, 'Nazwa Dwi Ramadhani', 'duwik@gmail.com', '$2y$10$FexojVfeVCytESkY.rFj8exLEPZ.EYABgXOgnSNPzgo7HJO2SPF1.', 'siswa', 'aktif', '261402101', 1, '2026-12-10 05:31:02', '2026-12-10 05:31:02'),
(6, 'Reno Alfahri', 'reno@gmail.com', '$2y$10$QNDinYNwattYvsN7jz0Y3eCCI0oV0UK2GQ3Ur1G5E8JrVH4fQHaIS', 'siswa', 'aktif', '261401001', 1, '2026-12-10 05:39:49', '2026-12-10 05:39:49'),
(7, 'Kalef Samuel Manurung', 'kalef@mindora.id', '$2y$10$U1iJJ5sONCb55BOr5fXZOuBh0ViJM5ZWUyWBAzxYEkVEel3eorOVG', 'siswa', 'aktif', '261402006', 2, '2026-12-10 05:40:31', '2026-12-12 01:43:08');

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
(7, 3, 5, 18, 1),
(8, 4, 3, 10, 0),
(9, 4, 4, 14, 1),
(10, 4, 5, 18, 1),
(11, 5, 6, 21, 0),
(12, 5, 7, 26, 0),
(13, 5, 8, 30, 0),
(14, 5, 9, 34, 0),
(15, 5, 10, 38, 1);

-- --------------------------------------------------------

--
-- Table structure for table `kata_terlarang`
--

CREATE TABLE `kata_terlarang` (
  `id_kata` int UNSIGNED NOT NULL,
  `kata` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
(6, 'gila', 1, '2026-12-10 10:04:58'),
(7, 'kontol', 1, '2026-12-11 10:33:32');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int UNSIGNED NOT NULL,
  `nama_kelas` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(1, 'X'),
(8, 'XI'),
(2, 'XII');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `id_komentar` int UNSIGNED NOT NULL,
  `id_materi` int UNSIGNED NOT NULL,
  `id_akun` int UNSIGNED NOT NULL,
  `id_induk` int UNSIGNED DEFAULT NULL,
  `isi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('tampil','tersembunyi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tampil',
  `kata_terdeteksi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`id_komentar`, `id_materi`, `id_akun`, `id_induk`, `isi`, `status`, `kata_terdeteksi`, `created_at`) VALUES
(1, 1, 4, NULL, 'bego ya, eh maap salah', 'tampil', NULL, '2026-12-10 05:29:03'),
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
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('harian','evaluasi_materi') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'harian',
  `tanggal_kuis` date NOT NULL,
  `status` enum('draft','aktif','selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kuis`
--

INSERT INTO `kuis` (`id_kuis`, `id_guru`, `id_mapel`, `id_kelas`, `id_materi`, `judul`, `jenis`, `tanggal_kuis`, `status`, `created_at`) VALUES
(1, 2, 1, 1, 1, 'Kuis Pecahan', 'harian', '2026-12-10', 'selesai', '2026-12-10 05:21:44'),
(2, 2, 3, 1, NULL, 'Kuis materi ejaan, kata baku dan tanda baca', 'harian', '2026-12-11', 'aktif', '2026-12-11 04:16:58'),
(3, 3, 4, 2, NULL, 'Apresiasi Karya Seni Rupa Dua Dimensi', 'evaluasi_materi', '2026-12-12', 'aktif', '2026-12-12 00:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id_mapel` int UNSIGNED NOT NULL,
  `nama_mapel` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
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
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rangkuman` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tautan` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dokumen_nama` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_materi` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id_materi`, `id_guru`, `id_mapel`, `id_kelas`, `judul`, `rangkuman`, `tautan`, `dokumen_path`, `dokumen_nama`, `video_url`, `tanggal_materi`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, 'Barisan dan Deret', 'Mempelajari pertumbuhan aset dan pelunasan kredit menggunakan bunga majemuk dan sistem anuitas, serta pengaruh parameter suku bunga dan periode (semakin besar bunga atau semakin lama periode, nilai akhir makin besar).\r\n\r\nBunga Majemuk (Bunga berbunga; dihitung dari saldo berjalan periode sebelumnya)\r\n\r\nModal Akhir (Mₙ) / Nilai Masa Depan (FV): Mₙ = M(1 + p)ⁿ atau FV = PV(1 + i)ⁿ\r\n\r\nKeterangan: M atau PV = modal awal/nilai sekarang, p atau i = suku bunga per periode, n = jumlah periode.\r\n\r\nInvestasi Anuitas (Setoran atau penerimaan rutin dalam jumlah sama setiap periode)\r\n\r\nNilai Masa Depan Anuitas (FV) — Setoran Rutin: FV = A × [((1 + i)ⁿ - 1) / i]\r\n\r\nNilai Sekarang Anuitas (PV) — Penarikan/Dana Pensiun Rutin: PV = A × [(1 - (1 + i)⁻ⁿ) / i]\r\n\r\nKeterangan: A = nilai simpanan/anuitas rutin per periode.\r\n\r\nPinjaman Bunga Majemuk (Angsuran Pokok Tetap, Bunga Menurun)\r\n\r\nBunga Bulan ke-k (Bₖ): Bₖ = [Pₐ - A × (k - 1)] × (b / 12)\r\n\r\nKeterangan: Pₐ = pokok pinjaman awal, A = angsuran pokok tetap per bulan (Pₐ / n), b = persentase bunga per tahun.\r\n\r\nPinjaman dengan Anuitas (Cicilan total per periode selalu tetap: A = aₙ + Bₙ)\r\n\r\nBesar Anuitas (A): A = M × [i / (1 - (1 + i)⁻ⁿ)]\r\n\r\nPinjaman Awal (M): M = A × [(1 - (1 + i)⁻ⁿ) / i]\r\n\r\nAngsuran Pokok Pertama (a₁): a₁ = A - (M × i)\r\n\r\nAngsuran Pokok ke-n (aₙ): aₙ = a₁(1 + i)ⁿ⁻¹ = (A - M × i)(1 + i)ⁿ⁻¹\r\n\r\nTotal Angsuran Pokok Terbayar hingga ke-n (Sₙ): Sₙ = (A - M × i) × [((1 + i)ⁿ - 1) / i]\r\n\r\nSisa Pinjaman setelah periode ke-n: Sisa Pinjaman = M - Sₙ', '', 'materi_6b1c973a4b30a.pdf', 'Matematika_BS_KLS_XII_Rev.pdf', 'http://www.youtube.com/watch?v=68fXtyOCT5A', '2026-12-10', '2026-12-10 05:21:44', '2026-12-12 00:43:34'),
(2, 3, 4, 2, 'Apresiasi Karya Seni Rupa Dua Dimensi', 'Seni rupa dua dimensi (dwimatra) adalah karya seni rupa yang hanya memiliki dua ukuran atau sisi, yaitu panjang dan lebar, serta hanya dapat dinikmati dari satu arah pandang (depan).\r\n\r\nPengertian Apresiasi Seni Rupa: Kegiatan mengamati, memahami, menghayati, dan memberikan penghargaan atau penilaian terhadap nilai estetika serta makna di balik suatu karya seni rupa.\r\n\r\nRagam Karya Seni Rupa Dua Dimensi:\r\n\r\nBerdasarkan Fungsinya: Seni rupa murni (fine art) yang dibuat untuk dinikmati keindahannya (lukisan, grafis), dan seni rupa terapan (applied art) yang mengutamakan fungsi pakai namun tetap indah (poster, batik, ilustrasi, desain komunikasi visual).\r\n\r\nBerdasarkan Bahannya: Seni kriya kulit, logam, kayu, batik, dan sebagainya.\r\n\r\nBerdasarkan Tekniknya: Seni lukis, seni grafis (cetak saring/sablon, cetak tinggi, cetak dalam, cetak datar), seni ilustrasi, dan fotografi.\r\n\r\nUnsur dan Objek Karya Seni Rupa: Terdiri atas unsur fisik (titik, garis, bidang, bentuk, ruang, warna, tekstur, dan gelap terang) serta unsur nonfisik (prinsip penataan seperti kesatuan, keseimbangan, irama, penekanan, proporsi, dan keselarasan).\r\n\r\nMedium, Bahan, dan Teknik:\r\n\r\nMedium & Bahan: Bahan utama (kanvas, kertas, cat minyak, cat akrilik, cat air, tinta bak) dan bahan penunjang (kayu bingkai, pengencer).\r\n\r\nAlat: Kuas, palet, pisau palet, pensil, pena, hingga perangkat lunak digital.\r\n\r\nTeknik:', '', 'materi_6b1c93d11da92.pdf', 'Kelas XII SENBUD Sem. 1 BS press_compressed.pdf', 'https://www.youtube.com/watch?v=xTa8h2TyM4I', '2026-12-10', '2026-12-10 05:45:32', '2026-12-12 00:22:41'),
(5, 3, 4, 2, 'Apresiasi Karya Seni Rupa Tiga Dimensi', 'Seni rupa tiga dimensi (trimatra) adalah karya seni rupa yang memiliki tiga ukuran, yaitu panjang, lebar, dan tinggi (volume/ruang), sehingga dapat dilihat dan dinikmati dari berbagai arah pandang.\r\n\r\nJenis Karya Seni Rupa Tiga Dimensi:\r\n\r\nSeni Rupa Murni: Patung, monumen, dan seni instalasi yang dibuat untuk ekspresi estetis atau simbolis.\r\n\r\nSeni Rupa Terapan: Kriya keramik, kriya logam, anyaman, mebel/furnitur, dan arsitektur yang memiliki nilai guna dalam kehidupan sehari-hari.\r\n\r\nTema dan Nilai Estetis:\r\n\r\nTema: Realitas internal (perasaan, imajinasi, spiritualitas perupa) dan realitas eksternal (alam, lingkungan sosial, kemanusiaan, kritik sosial).\r\n\r\nNilai Estetis: Bersifat objektif (keindahan melekat pada wujud fisik karya melalui perpaduan unsur dan prinsip seni) dan subjektif (keindahan bergantung pada pengalaman dan selera pengamat).\r\n\r\nBahan dan Teknik Berkarya Tiga Dimensi:\r\n\r\nBahan: Bahan lunak (tanah liat, plastisin, lilin, sabun), bahan sedang (kayu sengon, kayu waru), bahan keras (kayu jati, batu pualam/marmer, logam, granit), dan bahan cor/cetak (semen, gips, resin, fiberglass).\r\n\r\nTeknik:\r\n\r\nTeknik Pahat: Mengurangi bahan keras seperti batu atau kayu menggunakan pahat dan palu.\r\n\r\nTeknik Butsir: Membentuk bahan lunak (tanah liat/plastisin) dengan cara menambah dan mengurangi menggunakan tangan atau sudip.\r\n\r\nTeknik Cor/Tuang: Menuangkan bahan cair (logam cair, gips, resin) ke dalam cetakan.\r\n\r\nTeknik Merakit (Assembling): Menyambungkan berbagai potongan bahan/komponen menjadi satu kesatuan karya utuh.\r\n\r\nTeknik Las: Menyambungkan bahan logam menggunakan panas api las.', '', 'materi_6b1c951553f85.pdf', 'Kelas XII SENBUD Sem. 1 BS press_compressed.pdf', 'https://www.youtube.com/watch?v=xXW39wWMkMc', '2026-12-12', '2026-12-12 00:28:05', '2026-12-12 00:28:05'),
(6, 3, 4, 2, 'Teknik Musik Kreasi', 'Musik kreasi adalah hasil pengolahan suara, melodi, ritme, harmoni, dan dinamika yang dilakukan secara kreatif untuk menciptakan karya musik baru yang segar, baik berupa musik vokal, instrumental, maupun campuran keduanya.\r\n\r\nKonsep dan Jenis Musik Kreasi:\r\n\r\nMusik Tradisional: Musik yang lahir dan berkembang di daerah tertentu secara turun-temurun dan menggunakan tangga nada serta instrumen khas daerah tersebut.\r\n\r\nMusik Klasik: Karya musik dengan struktur formal yang terikat aturan komposisi ketat, mengutamakan keseimbangan harmoni, serta ekspresi estetika tinggi.\r\n\r\nMusik Modern: Musik yang berkembang seiring kemajuan teknologi, bersifat dinamis, universal, dan bebas menggunakan instrumen akustik maupun elektronik.\r\n\r\nMusik Kontemporer: Musik kreasi baru yang mendobrak aturan konvensional, mengeksplorasi bunyi-bunyi non-instrumen, atau memadukan berbagai budaya musik secara eksperimental.\r\n\r\nUnsur dan Teknik Berkarya Musik Kreasi:\r\n\r\nUnsur Pokok: Melodi (rangkaian nada), ritme/irama (pola ketukan), harmoni (keselarasan akor), tempo (kecepatan lagu), dan dinamika (keras-lembutnya suara).\r\n\r\nTeknik Pengembangan: Aransemen (menggubah ulang lagu yang sudah ada tanpa menghilangkan melodi aslinya), komposisi (menciptakan karya musik baru secara utuh), dan improvisasi (menciptakan melodi/ritme secara spontan saat bermain musik).\r\n\r\nProsedur Pembuatan Musik Kreasi:\r\n\r\nMenentukan tema dan ide musikal, memilih jenis/genre musik, menyusun progresi akor dan melodi utama, melakukan aransemen instrumen, hingga proses latihan dan penyajian pertunjukan.', '', 'materi_6b1c95738ca81.pdf', 'Kelas XII SENBUD Sem. 1 BS press_compressed.pdf', 'https://www.youtube.com/watch?v=06s6E_o2K1s', '2026-12-12', '2026-12-12 00:29:39', '2026-12-12 00:29:39'),
(7, 3, 4, 2, 'Analisis Seni Musik', 'Analisis seni musik adalah kegiatan menguraikan, mengamati, dan mengevaluasi elemen-elemen pembentuk suatu karya musik untuk memahami makna, struktur, gaya, serta nilai estetika yang terkandung di dalamnya.\r\n\r\nTujuan dan Fungsi Analisis Musik:\r\n\r\nMembantu pendengar atau pemain musik memahami pesan komposer, struktur lagu, karakter bunyi, serta latar belakang sosial-budaya di balik terciptanya karya musik.\r\n\r\nAspek yang Dianalisis dalam Karya Musik:\r\n\r\nAspek Musikal (Intrinsik): Bentuk dan struktur lagu (intro, bait/verse, reff/chorus, bridge, coda), melodi, harmoni, ritme, tangga nada, tempo, dinamika, serta warna suara (timbre) instrumen yang digunakan.\r\n\r\nAspek Non-Musikal (Ekstrinsik): Lirik dan pesan moral lagu, latar belakang sejarah penciptaan, fungsi sosial musik (ritual, hiburan, pendidikan, komersial), serta gaya penyajian pertunjukan.\r\n\r\nLangkah-Langkah Menganalisis Musik:\r\n\r\nMendengarkan karya musik secara saksama dan berulang, mengidentifikasi instrumen dan vokal yang terlibat, mencatat struktur dan perubahan dinamika lagu, menafsirkan makna lirik/tema, lalu menyusun kesimpulan evaluasi estetis.', '', 'materi_6b1c95a164cf3.pdf', 'Kelas XII SENBUD Sem. 1 BS press_compressed.pdf', 'https://www.youtube.com/watch?v=9xJ6lG8c7sQ', '2026-12-12', '2026-12-12 00:30:25', '2026-12-12 00:30:25'),
(8, 3, 4, 2, 'Manajemen Pergelaran Tari', 'Manajemen pergelaran tari adalah proses perencanaan, pengorganisasian, pengarahan, dan pengawasan seluruh sumber daya (seniman, panitia, dana, dan perlengkapan) agar sebuah pertunjukan tari dapat berjalan tertib, lancar, dan sukses.\r\n\r\nFungsi Manajemen dalam Pergelaran Tari:\r\n\r\nPerencanaan (Planning): Menentukan tema pergelaran, jadwal latihan, anggaran biaya, lokasi pentas, dan target penonton.\r\n\r\nPengorganisasian (Organizing): Membentuk struktur kepanitiaan dan membagi tugas secara jelas antara tim produksi dan tim artistik.\r\n\r\nPergerakan (Actuating): Melaksanakan latihan rutin, gladi kotor, gladi bersih, hingga pelaksanaan hari-H pertunjukan.\r\n\r\nPengawasan (Controlling): Mengevaluasi jalannya persiapan dan pertunjukan agar sesuai dengan rencana awal.\r\n\r\nStruktur Kepanitiaan Pergelaran Tari:\r\n\r\nTim Produksi (Non-Artistik): Pimpinan produksi, sekretaris, bendahara, seksi publikasi dan dokumentasi, seksi pendanaan/sponsorship, seksi perlengkapan, seksi konsumsi, dan seksi keamanan.\r\n\r\nTim Artistik: Sutradara/koreografer (penata tari), penata musik/iringan, penata busana (costume), penata rias (make-up), penata panggung (stage manager), dan penata lampu (lighting).\r\n\r\nTahapan Penyelenggaraan Pergelaran:\r\n\r\nTahap pra-pergelaran (pembentukan panitia, penyusunan proposal, latihan, promosi), tahap pelaksanaan pergelaran (pementasan), dan tahap pasca-pergelaran (evaluasi dan laporan pertanggungjawaban).', '', 'materi_6b1c95d871e07.pdf', 'Kelas XII SENBUD Sem. 1 BS press_compressed.pdf', 'https://www.youtube.com/watch?v=pL6E3zB1m8w', '2026-12-12', '2026-12-12 00:31:20', '2026-12-12 00:31:20'),
(9, 2, 1, 2, 'Investasi dan Pinjaman', 'Mempelajari pola urutan bilangan (barisan) dan jumlah suku-suku bilangan (deret) beserta penerapannya pada perhitungan bunga tunggal.\r\n\r\nBarisan & Deret Aritmetika (Pola dengan selisih/beda tetap)\r\n\r\nBeda (b): b = Uₙ - Uₙ₋₁\r\n\r\nSuku ke-n (Uₙ): Uₙ = a + (n - 1)b\r\n\r\nJumlah n suku pertama (Sₙ): Sₙ = (n/2)(a + Uₙ) atau Sₙ = (n/2)(2a + (n - 1)b)\r\n\r\nKeterangan: a = U₁ (suku pertama), n = urutan/banyaknya suku, b = selisih antar suku.\r\n\r\nBarisan & Deret Geometri (Pola dengan pengali/rasio tetap)\r\n\r\nRasio (r): r = Uₙ / Uₙ₋₁\r\n\r\nSuku ke-n (Uₙ): Uₙ = a × rⁿ⁻¹\r\n\r\nJumlah n suku pertama (Sₙ): Sₙ = a(rⁿ - 1) / (r - 1) (untuk r > 1) atau Sₙ = a(1 - rⁿ) / (1 - r) (untuk r < 1, r ≠ 1)\r\n\r\nDeret Geometri Tak Hingga (S∞): S∞ = a / (1 - r) (konvergen dengan syarat -1 < r < 1).\r\n\r\nCatatan kasus bola memantul: Total lintasan = Tinggi awal + 2S∞ (dengan a = tinggi pantulan pertama).\r\n\r\nBunga Tunggal (Bunga dihitung tetap hanya dari modal awal)\r\n\r\nBesar Bunga (B): B = M × p% × n\r\n\r\nTotal/Modal Akhir: M_akhir = M + B\r\n\r\nKeterangan: M = modal awal, p% = persentase suku bunga per periode, n = lama waktu/periode.', '', 'materi_6b1c9789a8081.pdf', 'Matematika_BS_KLS_XII_Rev.pdf', 'http://www.youtube.com/watch?v=NgUNtASRfXI', '2026-12-12', '2026-12-12 00:38:33', '2026-12-12 00:41:50'),
(10, 2, 1, 2, 'Kaidah Pencacahan', 'Mempelajari cara menghitung seluruh kemungkinan susunan atau pilihan suatu kejadian tanpa mendaftarnya satu per satu.\r\n\r\nAturan Pengisian Tempat & Faktorial\r\n\r\nAturan Penjumlahan (kejadian saling lepas / pilihan terpisah): n₁ + n₂ + ... + nₖ\r\n\r\nAturan Perkalian (kejadian berurutan / saling bebas): n₁ × n₂ × ... × nₖ\r\n\r\nNotasi Faktorial (n!): n! = n × (n - 1) × (n - 2) × ... × 2 × 1 (dengan 0! = 1 dan 1! = 1).\r\n\r\nPermutasi (Memperhatikan urutan: AB ≠ BA)\r\n\r\nPermutasi r dari n objek berbeda: P(n, r) = n! / (n - r)!\r\n\r\nPermutasi n dari n objek: P(n, n) = n!\r\n\r\nPermutasi dengan Objek yang Sama: P = n! / (r₁! × r₂! × ... × rₖ!)\r\n\r\nPermutasi Siklis (susunan melingkar): P_siklis = (n - 1)!\r\n\r\nKombinasi (Tidak memperhatikan urutan: AB = BA)\r\n\r\nKombinasi r dari n objek berbeda: C(n, r) = n! / [(n - r)! × r!]\r\n\r\nKombinasi Berulang / Stars and Bars (memasukkan r benda identik ke n kotak, boleh lebih dari satu): C(n + r - 1, r) = (n + r - 1)! / [(n - 1)! × r!]\r\n\r\nPenerapan (Binomial Newton & Peluang Binomial)\r\n\r\nEkspansi Binomial Newton: (a + b)ⁿ = Σ C(n, r) × aⁿ⁻ʳ × bʳ (untuk r = 0 sampai n)\r\n\r\nPeluang Distribusi Binomial (sukses r kali dari n percobaan): P(r) = C(n, r) × pʳ × qⁿ⁻ʳ (di mana p = peluang sukses, q = 1 - p = peluang gagal).', '', 'materi_6b1c9947c87cf.pdf', 'Matematika_BS_KLS_XII_Rev.pdf', 'http://www.youtube.com/watch?v=rMEWrgzyoFo', '2026-12-12', '2026-12-12 00:43:07', '2026-12-12 00:45:59'),
(11, 2, 1, 2, 'Peluang', 'Mempelajari pengukuran tingkat kemungkinan suatu kejadian tunggal maupun gabungan beberapa kejadian (kejadian majemuk).\r\n\r\nPeluang Dasar & Komplemen\r\n\r\nPeluang Kejadian A: P(A) = n(A) / n(S) dengan kisaran nilai 0 ≤ P(A) ≤ 1 (0 = mustahil, 1 = pasti).\r\n\r\nPeluang Komplemen (Aᶜ / bukan A): P(Aᶜ) = 1 - P(A)\r\n\r\nFrekuensi Harapan (Fₕ): Fₕ = P(A) × n (n = banyaknya percobaan).\r\n\r\nPeluang Kejadian Majemuk\r\n\r\nGabungan Dua Kejadian Umum (A atau B): P(A ∪ B) = P(A) + P(B) - P(A ∩ B)\r\n\r\nKejadian Saling Lepas (tidak bisa terjadi bersamaan, irisan A ∩ B = ∅): P(A ∪ B) = P(A) + P(B)\r\n\r\nKejadian Saling Bebas (kejadian A tidak memengaruhi peluang kejadian B, contoh: lempar koin & dadu, atau pengambilan dengan pengembalian): P(A ∩ B) = P(A) × P(B)\r\n\r\nKejadian Saling Bebas Bersyarat (terjadinya B dipengaruhi oleh A yang terjadi lebih dulu, contoh: pengambilan tanpa pengembalian):\r\nP(A ∩ B) = P(A) × P(B|A)\r\nP(B|A) = P(A ∩ B) / P(A) = n(A ∩ B) / n(A)', '', 'materi_6b1c98f257b5d.pdf', 'Matematika_BS_KLS_XII_Rev.pdf', 'http://www.youtube.com/watch?v=-anMsu5zEBI', '2026-12-12', '2026-12-12 00:44:34', '2026-12-12 00:44:34'),
(12, 2, 3, 2, 'Mengomunikasikan Informasi Penting tentang Pendidikan dan/atau Pekerjaan', 'Bab ini berfokus pada keterampilan menyimak, menganalisis, dan menulis surat resmi serta media pengumuman dalam dunia pendidikan dan kerja.   Jenis & Pokok Isi Surat Resmi: Meliputi surat dinas, undangan, edaran, perintah, kuasa, permohonan, keputusan, dan penawaran. Pokok isinya harus menjawab unsur ADIK SIMBA (Apa, Di mana, Kapan, Siapa, Mengapa, Bagaimana).Makna Tersurat & Tersirat: Makna tersurat tertulis langsung dalam teks, sedangkan makna tersirat disimpulkan melalui teknik membaca intensif.Struktur Surat Resmi: Terdiri atas tiga bagian utama:Kepala Surat: Kop surat (identitas/logo instansi), nomor, lampiran, perihal, tanggal surat (kanan atas tanpa nama kota jika sudah ada di kop), dan alamat tujuan (Yth.).Tubuh Surat: Salam pembuka, paragraf pembuka (tujuan surat), isi pokok, penutup (harapan dan ucapan terima kasih), serta salam penutup.Kaki Surat: Jabatan, tanda tangan, stempel/cap, nama lengkap pengirim, dan tembusan (jika ada).Kaidah Kebahasaan & EYD Edisi V: Menggunakan bahasa formal, jelas, akurat, kata baku sesuai KBBI, serta kalimat efektif (lugas, tepat, jelas, hemat, sejajar). Penerapan aturan huruf kapital, huruf miring (istilah asing/judul buku), singkatan, dan tanda baca (titik, koma, titik dua, tanda hubung, tanda pisah).Korespondensi Digital & Poster: Tata cara membalas surat resmi melalui pos elektronik (pos-el/surel) dan mengalihwahanakan isi surat edaran menjadi poster pengumuman (poster kegiatan, niaga, atau layanan masyarakat).', '', 'materi_6b1c9aede38c8.pdf', 'Indonesia_BS_KLS_XII_Rev__compressed-compressed-compressed (1).pdf', '', '2026-12-12', '2026-12-12 00:53:01', '2026-12-12 00:53:01'),
(13, 2, 3, 2, 'Meningkatkan Produktivitas Melalui Gaya Hidup Sehat, Aktif, dan Seimbang', 'ab ini membahas teks prosedur kompleks yang dikaitkan dengan penerapan gaya hidup sehat, aktif, dan seimbang untuk mencegah fenomena kelelahan fokus (brain fog / \"jam koma\") pada remaja.   Konsep Gaya Hidup:Gaya Hidup Sehat: Kebiasaan yang menurunkan risiko penyakit dan meningkatkan kesehatan fisik, mental, serta sosial.Gaya Hidup Aktif: Partisipasi rutin dalam aktivitas fisik (lari, bersepeda, lompat tali, jalan cepat) untuk kebugaran.Gaya Hidup Seimbang: Pengelolaan harmonis antara aktivitas fisik, nutrisi bergizi, hidrasi, istirahat cukup, dan manajemen stres.Ciri Kebahasaan Teks Prosedur: Menggunakan partisipan manusia secara umum (Anda, kamu, peserta didik), verba material (tindakan fisik seperti melompat, menekuk), verba tingkah laku (memahami, melindungi), dan konjungsi temporal (setelah, kemudian, sejak).Pola Pengembangan & Refleksi: Pengembangan paragraf dapat berupa urutan kronologi, sebab-akibat, maupun pembandingan/pengontrasan. Evaluasi pemahaman dilakukan dengan Model Refleksi 4F/4P (Facts / Peristiwa, Feelings / Perasaan, Findings / Pembelajaran, Future / Penerapan).Demonstrasi & Video Tutorial: Menyajikan langkah prosedur secara runtut (contoh: pertolongan pertama pada orang pingsan dan CPR) serta memproduksi video tutorial melalui tiga tahapan: Praproduksi (ide, skenario, jadwal, lokasi, properti), Produksi (syuting), dan Pascaproduksi (penyuntingan dan reviu).', '', 'materi_6b1c9b4073349.pdf', 'Indonesia_BS_KLS_XII_Rev__compressed-compressed-compressed (1).pdf', 'https://www.youtube.com/watch?v=YJ0rpujoeTM', '2026-12-12', '2026-12-12 00:53:43', '2026-12-12 00:54:24'),
(14, 2, 3, 2, 'Menciptakan Lingkungan Sekolah Aman dan Nyaman', 'Bab ini mendalami apresiasi dan penciptaan karya sastra berbentuk novel untuk membangun empati serta mencegah perundungan (bullying) di lingkungan sekolah.   Cara Pandang & Sudut Pandang Pengarang: Sikap pengarang terhadap masalah dalam cerita. Terbagi menjadi empat: sudut pandang orang pertama (aku/saya), orang kedua (kamu/engkau), orang ketiga serba tahu (dia/ia/mereka dengan mengetahui isi hati semua tokoh), dan orang ketiga terbatas (hanya mengetahui batin satu tokoh).Tokoh dan Perwatakan (3D Tokoh): Terdiri atas tokoh utama dan tokoh pendamping. Perwatakan digambarkan melalui tiga dimensi: Dimensi Fisik (penampilan luar), Dimensi Internal/Watak (psikologis/kepribadian), dan Dimensi Eksternal/Sosiologis (latar keluarga, status sosial, budaya).Pengembangan Alur Novel: Terdiri atas lima tahap: Eksposisi (pengenalan), Konflik Meningkat (Rising Action), Klimaks (puncak ketegangan), Penurunan Konflik (Falling Action), dan Resolusi (penyelesaian).Menulis & Memublikasikan Novel: Dimulai dari perumusan premis (gagasan inti tokoh, konflik, penyelesaian), penyusunan kerangka novel, pengembangan adegan, hingga penerapan kaidah tanda baca pada kalimat langsung (menggunakan tanda petik \"...\") dan kalimat tidak langsung (menggunakan konjungsi bahwa/agar). Naskah akhir kemudian disunting dan dipublikasikan ke platform digital (Wattpad, Jotterpad, Penana, atau portofolio digital).', '', 'materi_6b1c9b36e3b21.pdf', 'Indonesia_BS_KLS_XII_Rev__compressed-compressed-compressed (1).pdf', '', '2026-12-12', '2026-12-12 00:54:14', '2026-12-12 00:54:14'),
(15, 3, 1, 1, 'Eksponen dan Logaritma', 'Mempelajari konsep bilangan berpangkat (eksponen), fungsi pertumbuhan dan peluruhan eksponensial, penyederhanaan bentuk akar, serta logaritma sebagai kebalikan (invers) dari eksponen.\r\n1. Sifat-Sifat Eksponen (untuk a > 0, b > 0)\r\n- Perkalian pangkat: aᵐ × aⁿ = aᵐ⁺ⁿ\r\n- Pembagian pangkat: aᵐ / aⁿ = aᵐ⁻ⁿ\r\n- Pangkat dipangkatkan: (aᵐ)ⁿ = aᵐˣⁿ\r\n- Pangkat pecahan (bentuk akar): aᵐ/ⁿ = ⁿ√(aᵐ)\r\n- Pangkat negatif & nol: a⁻ⁿ = 1 / aⁿ dan a⁰ = 1\r\n2. Fungsi Eksponen (Pertumbuhan dan Peluruhan)\r\n- Bentuk umum: f(x) = a × bˣ\r\n- Pertumbuhan (nilai bertambah): b > 1 (misalnya b = 1 + r, dengan r = laju pertumbuhan)\r\n- Peluruhan (nilai berkurang): 0 < b < 1 (misalnya b = 1 - r, dengan r = laju peluruhan)\r\n3. Logaritma (Invers Eksponen)\r\n- Definisi dasar: ᵃlog b = c jika dan hanya jika aᶜ = b (syarat: a > 0, a ≠ 1, b > 0)\r\n- Sifat penjumlahan: ᵃlog(b × c) = ᵃlog b + ᵃlog c\r\n- Sifat pengurangan: ᵃlog(b / c) = ᵃlog b - ᵃlog c\r\n- Sifat pangkat numerus: ᵃlog(bⁿ) = n × ᵃlog b\r\n- Sifat perubahan basis: ᵃlog b = (ᶜlog b) / (ᶜlog a)', '', 'materi_6b1ca2f9a4d28.pdf', 'mtk x.pdf', 'https://www.youtube.com/watch?v=9Q9y5i0k1eM', '2026-12-12', '2026-12-12 01:27:21', '2026-12-12 01:27:21'),
(16, 3, 1, 1, 'Barisan dan Deret', 'Mempelajari pola bilangan beraturan dengan selisih tetap (aritmetika) maupun rasio tetap (geometri), serta perhitungan jumlah suku-sukunya termasuk deret geometri tak hingga.\r\n1. Barisan dan Deret Aritmetika (Selisih / beda antar suku selalu tetap)\r\n- Beda (b): b = U₂ - U₁ = Uₙ - Uₙ₋₁\r\n- Suku ke-n (Uₙ): Uₙ = a + (n - 1)b\r\n- Jumlah n suku pertama (Sₙ): Sₙ = (n / 2) × (a + Uₙ) atau Sₙ = (n / 2) × [2a + (n - 1)b]\r\n- Keterangan: a = suku pertama (U₁), b = beda, n = banyak suku.\r\n2. Barisan dan Deret Geometri (Rasio / pembanding antar suku selalu tetap)\r\n- Rasio (r): r = U₂ / U₁ = Uₙ / Uₙ₋₁\r\n- Suku ke-n (Uₙ): Uₙ = a × rⁿ⁻¹\r\n- Jumlah n suku pertama (Sₙ) untuk r > 1: Sₙ = a × (rⁿ - 1) / (r - 1)\r\n- Jumlah n suku pertama (Sₙ) untuk r < 1: Sₙ = a × (1 - rⁿ) / (1 - r)\r\n3. Deret Geometri Tak Hingga (Konvergen, syarat -1 < r < 1)\r\n- Jumlah tak hingga (S∞): S∞ = a / (1 - r)', '', 'materi_6b1ca32d94de9.pdf', 'mtk x.pdf', 'https://www.youtube.com/watch?v=l4A0H4N4i30', '2026-12-12', '2026-12-12 01:28:13', '2026-12-12 01:28:13'),
(17, 3, 1, 1, 'PERBANDINGAN TRIGONOMETRI', 'Mempelajari hubungan perbandingan panjang sisi-sisi pada segitiga siku-siku berdasarkan sudut acuannya serta penerapannya dalam mengukur tinggi atau jarak objek secara tidak langsung.\r\n1. Perbandingan Dasar pada Segitiga Siku-Siku (terhadap sudut θ)\r\n- Sinus (sin θ): sin θ = Sisi Depan / Sisi Miring (De/Mi)\r\n- Kosinus (cos θ): cos θ = Sisi Samping / Sisi Miring (Sa/Mi)\r\n- Tangen (tan θ): tan θ = Sisi Depan / Sisi Samping (De/Sa) = sin θ / cos θ\r\n2. Nilai Perbandingan Sudut Istimewa\r\n- Sudut 0°: sin 0° = 0, cos 0° = 1, tan 0° = 0\r\n- Sudut 30°: sin 30° = 1/2, cos 30° = 1/2 √3, tan 30° = 1/3 √3\r\n- Sudut 45°: sin 45° = 1/2 √2, cos 45° = 1/2 √2, tan 45° = 1\r\n- Sudut 60°: sin 60° = 1/2 √3, cos 60° = 1/2, tan 60° = √3\r\n- Sudut 90°: sin 90° = 1, cos 90° = 0, tan 90° = tidak terdefinisi\r\n3. Penerapan Segitiga Siku-Siku\r\n- Teorema Pythagoras: c² = a² + b² (c = sisi miring/hipotenusa)\r\n- Sudut elevasi (pandangan ke atas) dan sudut depresi (pandangan ke bawah) untuk menentukan tinggi bangunan, pohon, atau jarak mendatar.', '', 'materi_6b1ca35a50956.pdf', 'mtk x.pdf', 'https://www.youtube.com/watch?v=q2dK88m7v4A', '2026-12-12', '2026-12-12 01:28:58', '2026-12-12 01:28:58'),
(18, 3, 3, 1, 'Gemar Meneroka Alam Semesta (Teks Laporan Hasil Observasi)', 'Teks laporan hasil observasi adalah teks yang berisi penjabaran umum mengenai sesuatu yang didasarkan pada hasil pengamatan objektif, bersifat global/universal, dan memuat pengelompokan (klasifikasi) berdasarkan kriteria tertentu.\r\n\r\nStruktur Teks Laporan Hasil Observasi:\r\n\r\nPernyataan Umum atau Klasifikasi: Pembuka atau pengantar mengenai hal/fenomena umum yang akan dilaporkan beserta dasar pengelompokannya.\r\n\r\nAnggota atau Aspek yang Dilaporkan: Perincian bagian-bagian, ciri fisik, perilaku, sifat, atau klasifikasi berjenjang (kelas dan subkelas) dari objek yang diamati.', '', 'materi_6b1ca5851105c.pdf', 'Bahasa Indonesia Kelas X_compressed.pdf', 'https://www.youtube.com/watch?v=eM9g_DACCA4', '2026-12-12', '2026-12-12 01:38:13', '2026-12-12 01:38:13'),
(19, 3, 3, 1, 'Proses Menjadi Warga yang Baik (Teks Prosedur Kompleks)', 'Teks prosedur kompleks adalah teks yang berisi langkah-langkah atau tahapan berjenjang yang harus ditempuh secara urut dan memenuhi syarat tertentu agar suatu tujuan dapat tercapai.   Struktur Teks Prosedur Kompleks:Tujuan: Hasil akhir yang hendak dicapai dari pelaksanaan prosedur tersebut.Langkah-Langkah: Urutan cara atau tahapan yang ditempuh untuk mencapai tujuan, yang umumnya bersifat tetap (tidak dapat diubah urutannya) serta memuat syarat atau pilihan (sublangkah), berbeda dengan protokol yang langkahnya lebih fleksibel.', '', 'materi_6b1ca5c11dd48.pdf', 'Bahasa Indonesia Kelas X_compressed.pdf', 'https://www.youtube.com/watch?v=9-xwjf6jY4A', '2026-12-12', '2026-12-12 01:39:13', '2026-12-12 01:39:13'),
(20, 3, 3, 1, 'Budaya Berpendapat di Forum Ekonomi dan Politik (Teks Eksposisi)', 'Teks eksposisi adalah teks yang digunakan untuk mengusulkan pendapat pribadi atau meyakinkan pembaca mengenai suatu permasalahan (seperti isu ekonomi dan politik) dengan didukung oleh argumentasi dan fakta yang logis.   Struktur Teks Eksposisi:Pernyataan Pendapat (Tesis): Bagian pembuka yang memuat gagasan utama, klaim, atau sudut pandang penulis terhadap isu yang dibahas.Argumentasi: Rangkaian alasan, data, fakta, dan penjelasan logis untuk memperkuat pernyataan pendapat yang diajukan (umumnya bersifat satu sisi).Penegasan Ulang Pendapat: Bagian penutup yang menyatakan kembali tesis dengan kalimat berbeda berdasarkan argumentasi yang telah dipaparkan sebelumnya.', '', 'materi_6b1ca5f9244f4.pdf', 'Bahasa Indonesia Kelas X_compressed.pdf', 'https://www.youtube.com/watch?v=ZN2atvz10Pk', '2026-12-12', '2026-12-12 01:40:09', '2026-12-12 01:40:09');

-- --------------------------------------------------------

--
-- Table structure for table `opsi_soal`
--

CREATE TABLE `opsi_soal` (
  `id_opsi` int UNSIGNED NOT NULL,
  `id_soal` int UNSIGNED NOT NULL,
  `label` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks_opsi` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
(20, 5, 'D', 'Semua Jawaban Benar', 0),
(21, 6, 'A', 'Panjang dan volume', 0),
(22, 6, 'B', 'Panjang dan lebar', 1),
(23, 6, 'C', 'Lebar dan tinggi', 0),
(24, 6, 'D', 'Ruang dan kedalaman', 0),
(25, 7, 'A', 'A. Seni rupa terapan', 0),
(26, 7, 'B', 'Seni kriya', 0),
(27, 7, 'C', 'Seni desain', 0),
(28, 7, 'D', 'Seni rupa murni', 1),
(29, 8, 'A', 'Titik', 0),
(30, 8, 'B', 'Tekstur', 0),
(31, 8, 'C', 'Bidang', 1),
(32, 8, 'D', 'Gelap terang', 0),
(33, 9, 'A', 'Plakat', 1),
(34, 9, 'B', 'Pointilis', 0),
(35, 9, 'C', 'Dussel', 0),
(36, 9, 'D', 'Aquarel', 0),
(37, 10, 'A', 'Lukisan abstrak di atas kanvas', 0),
(38, 10, 'B', 'Poster layanan masyarakat', 1),
(39, 10, 'C', 'Patung kayu', 0),
(40, 10, 'D', 'Keramik hias', 0);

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
(1, 1, 4, '2026-12-10 12:27:42', '2026-12-10 12:27:42', 1, 2, '50.00'),
(2, 1, 5, '2026-12-10 12:33:46', '2026-12-10 12:33:46', 2, 2, '100.00'),
(3, 2, 4, '2026-12-11 11:18:57', '2026-12-11 11:18:57', 2, 3, '66.67'),
(4, 2, 5, '2026-12-11 18:10:17', '2026-12-11 18:10:17', 2, 3, '66.67'),
(5, 3, 7, '2026-12-12 08:50:06', '2026-12-12 08:50:06', 1, 5, '20.00');

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id_soal` int UNSIGNED NOT NULL,
  `id_kuis` int UNSIGNED NOT NULL,
  `no_urut` tinyint UNSIGNED NOT NULL,
  `pertanyaan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id_soal`, `id_kuis`, `no_urut`, `pertanyaan`) VALUES
(1, 1, 1, 'Hasil dari 1/2 + 1/4 adalah...'),
(2, 1, 2, 'Bentuk desimal dari 3/5 adalah...'),
(3, 2, 1, 'Apa fungsi tanda titik dalam kalimat?'),
(4, 2, 2, 'Pilihlah kata baku berikut!'),
(5, 2, 3, 'Kata baku yang benar adalah…'),
(6, 3, 1, 'Karya seni rupa dua dimensi hanya dapat dinikmati dari satu arah pandang karena hanya memiliki ukuran...'),
(7, 3, 2, 'Karya seni rupa yang diciptakan semata-mata untuk memenuhi kebutuhan ekspresi batin dan keindahan tanpa mempertimbangkan fungsi pakai disebut...'),
(8, 3, 3, 'Unsur fisik seni rupa yang terbentuk dari hubungan beberapa garis dan membatasi suatu bentuk disebut...'),
(9, 3, 4, 'Teknik melukis dengan sapuan warna yang tipis sehingga menghasilkan efek tembus pandang (biasanya menggunakan cat air) disebut teknik...'),
(10, 3, 5, 'Berikut ini yang termasuk contoh karya seni rupa dua dimensi terapan adalah... Lukisan abstrak di atas kanvas');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_laporan_nilai`
-- (See below for the actual view)
--
CREATE TABLE `v_laporan_nilai` (
`id_percobaan` int unsigned
,`id_kuis` int unsigned
,`judul_kuis` varchar(150)
,`jenis` enum('harian','evaluasi_materi')
,`nama_mapel` varchar(80)
,`nama_kelas` varchar(20)
,`id_siswa` int unsigned
,`nama_siswa` varchar(100)
,`waktu_selesai` datetime
,`jumlah_benar` smallint unsigned
,`jumlah_soal` smallint unsigned
,`nilai` decimal(5,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_progres_siswa`
-- (See below for the actual view)
--
CREATE TABLE `v_progres_siswa` (
`id_siswa` int unsigned
,`nama_siswa` varchar(100)
,`nama_mapel` varchar(80)
,`jumlah_kuis_dikerjakan` bigint
,`rata_rata_nilai` decimal(6,2)
);

-- --------------------------------------------------------

--
-- Structure for view `v_laporan_nilai`
--
DROP TABLE IF EXISTS `v_laporan_nilai`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_laporan_nilai`  AS SELECT `p`.`id_percobaan` AS `id_percobaan`, `k`.`id_kuis` AS `id_kuis`, `k`.`judul` AS `judul_kuis`, `k`.`jenis` AS `jenis`, `m`.`nama_mapel` AS `nama_mapel`, `kl`.`nama_kelas` AS `nama_kelas`, `a`.`id_akun` AS `id_siswa`, `a`.`nama` AS `nama_siswa`, `p`.`waktu_selesai` AS `waktu_selesai`, `p`.`jumlah_benar` AS `jumlah_benar`, `p`.`jumlah_soal` AS `jumlah_soal`, `p`.`nilai` AS `nilai` FROM ((((`percobaan_kuis` `p` join `kuis` `k` on((`k`.`id_kuis` = `p`.`id_kuis`))) join `mapel` `m` on((`m`.`id_mapel` = `k`.`id_mapel`))) join `kelas` `kl` on((`kl`.`id_kelas` = `k`.`id_kelas`))) join `akun` `a` on((`a`.`id_akun` = `p`.`id_siswa`))) WHERE (`p`.`waktu_selesai` is not null)  ;

-- --------------------------------------------------------

--
-- Structure for view `v_progres_siswa`
--
DROP TABLE IF EXISTS `v_progres_siswa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_progres_siswa`  AS SELECT `v_laporan_nilai`.`id_siswa` AS `id_siswa`, `v_laporan_nilai`.`nama_siswa` AS `nama_siswa`, `v_laporan_nilai`.`nama_mapel` AS `nama_mapel`, count(0) AS `jumlah_kuis_dikerjakan`, round(avg(`v_laporan_nilai`.`nilai`),2) AS `rata_rata_nilai` FROM `v_laporan_nilai` GROUP BY `v_laporan_nilai`.`id_siswa`, `v_laporan_nilai`.`nama_siswa`, `v_laporan_nilai`.`nama_mapel``nama_mapel`  ;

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
  MODIFY `id_akun` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id_jawaban` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `kata_terlarang`
--
ALTER TABLE `kata_terlarang`
  MODIFY `id_kata` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `id_komentar` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kuis`
--
ALTER TABLE `kuis`
  MODIFY `id_kuis` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id_mapel` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `opsi_soal`
--
ALTER TABLE `opsi_soal`
  MODIFY `id_opsi` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `percobaan_kuis`
--
ALTER TABLE `percobaan_kuis`
  MODIFY `id_percobaan` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
