-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2025 pada 20.54
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karang_taruna`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT 'Administrator'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Admin Utama');

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT 'L',
  `no_hp` varchar(50) DEFAULT NULL,
  `keahlian` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id`, `nama`, `tanggal_lahir`, `alamat`, `jenis_kelamin`, `no_hp`, `keahlian`, `foto`, `created_at`) VALUES
(1, 'GUGUN GUNAWAN', NULL, '', 'L', '', 'Anggota MPKT', '', '2025-11-30 17:54:41'),
(2, 'YANTI DANIATI', NULL, '', 'P', '', 'Anggota MPKT', '', '2025-11-30 17:54:41'),
(3, 'WAWAN SAEFULLOH', NULL, '', 'L', '', 'Anggota MPKT', '', '2025-11-30 17:54:41'),
(4, 'RIKA OKTAVIANI HENDRA', NULL, '', 'P', '', 'Anggota MPKT', '', '2025-11-30 17:54:41'),
(5, 'ALFI NURIZKY A', NULL, '', 'L', '', 'Anggota Bidang Organisasi dan Kelembagaan', '', '2025-11-30 17:54:41'),
(6, 'AGUS AMALIAH', NULL, '', 'P', '', 'Anggota Bidang Organisasi dan Kelembagaan', '', '2025-11-30 17:54:41'),
(7, 'ARI INDRA', NULL, '', 'L', '', 'Anggota Bidang Organisasi dan Kelembagaan', '', '2025-11-30 17:54:41'),
(8, 'CRYTHINA', NULL, '', 'P', '', 'Anggota Bidang Pendidikan, Penelitian, dan Pengembangan', '', '2025-11-30 17:54:41'),
(9, 'RAFA ARBUSTA', NULL, '', 'L', '', 'Anggota Bidang Pendidikan, Penelitian, dan Pengembangan', '', '2025-11-30 17:54:41'),
(10, 'MUHAMAD JAMIL', NULL, '', 'L', '', 'Anggota Bidang Olahraga dan Kesenian', '', '2025-11-30 17:54:41'),
(11, 'YARI ARDIANSYAH', NULL, '', 'L', '', 'Anggota Bidang Olahraga dan Kesenian', '', '2025-11-30 17:54:41'),
(12, 'AHMAD ROSIDIN', NULL, '', 'L', '', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '2025-11-30 17:54:41'),
(13, 'MUHAMAD QIFGI RIFALDY', NULL, '', 'L', '', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '2025-11-30 17:54:41'),
(14, 'LISTA AMALIA', NULL, '', 'P', '', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '2025-11-30 17:54:41'),
(15, 'SANI NUR\'ABSIYYAH', NULL, '', 'P', '', 'Anggota Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '2025-11-30 17:54:41'),
(16, 'ASEF MUHIDIN', NULL, '', 'L', '', 'Anggota Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '2025-11-30 17:54:41'),
(17, 'CECEP DIKDIK T', NULL, '', 'L', '', 'Anggota Bidang Usaha Ekonomi Produktif', '', '2025-11-30 17:54:41'),
(18, 'AYI SAEFUDIN', NULL, '', 'L', '', 'Anggota Bidang Usaha Ekonomi Produktif', '', '2025-11-30 17:54:41'),
(19, 'BAJURI', NULL, '', 'L', '', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '2025-11-30 17:54:41'),
(20, 'YUDA MAULANA', NULL, '', 'L', '', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '2025-11-30 17:54:41'),
(21, 'SITI NUROHMAH', NULL, '', 'P', '', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '2025-11-30 17:54:41'),
(22, 'NURIL AKBAR H', NULL, '', 'L', '', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '2025-11-30 17:54:41'),
(23, 'UJANG SAEFULOH', NULL, '', 'L', '', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '2025-11-30 17:54:41'),
(24, 'AGUNG RIKARDO', NULL, '', 'L', '', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '2025-11-30 17:54:41'),
(25, 'GIAN PERMANA PUTRA', NULL, '', 'L', '', 'Anggota Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '2025-11-30 17:54:41'),
(26, 'POPO SAFRUDIN', NULL, '', 'L', '', 'Anggota Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '2025-11-30 17:54:41'),
(27, 'MISBAHUL MUNIR', NULL, '', 'L', '', 'Anggota Bidang Kerohanian dan Pembinaan Mental', '', '2025-11-30 17:54:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(200) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `dokumentasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `judul`, `deskripsi`, `lokasi`, `tanggal`, `dokumentasi`, `created_at`) VALUES
(4, 'Peningkatan Kapasitas Karang Taruna Kecamatan cikancung', 'Karang Taruna Kecamatan Cikancung melaksanakan kegiatan Peningkatan Kapasitas Pemuda sebagai upaya memperkuat peran dan kemampuan organisasi dalam menghadapi tantangan sosial di masyarakat. Melalui pelatihan singkat ini, para peserta dibekali pengetahuan kepemimpinan, pengelolaan program, hingga pengembangan kreativitas pemuda. Kegiatan ini diharapkan mampu mencetak pemuda yang lebih aktif, inovatif, dan siap berkontribusi dalam pembangunan sosial di Kecamatan Cikancung.', 'Pangandaran ', '2025-11-22', '1764530378.jpeg', '2025-11-30 19:19:38'),
(5, 'penanaman Pohon', 'Karang Taruna Kecamatan Cikancung bersama Karang Taruna Srirahayu melaksanakan kegiatan penanaman pohon di kawasan Cijapati sebagai upaya menjaga kelestarian lingkungan.', 'Cijapati', '2025-11-30', '1764530658.jpg', '2025-11-30 19:24:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text DEFAULT NULL,
  `tanggal` date DEFAULT curdate(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `tanggal`, `created_at`) VALUES
(1, 'Rapat Persiapan Kegiatan', 'Rapat akan dilaksanakan pada hari Minggu, 10:00 WIB di kantor Karang Taruna', '2025-06-01', '2025-11-29 16:52:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengurus`
--

CREATE TABLE `pengurus` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengurus`
--

INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `kontak`, `foto`, `periode`, `created_at`) VALUES
(1, 'Ridwan Nur Rohman', 'Ketua', '0812xxxx', '1764526232.png', '2025-2030', '2025-11-29 16:52:12'),
(2, 'M Yakub', 'Wakil Ketua', '0812xxxx', '1764526277.png', '2025-2030', '2025-11-29 16:52:12'),
(5, 'MUHAMAD NUR', 'Pengurus Harian Wakil Ketua I', '', '', '2024-2026', '2025-11-30 18:05:10'),
(6, 'MUHAMAD RIDWAN', 'Pengurus Harian Wakil Ketua II', '', '', '2024-2026', '2025-11-30 18:05:10'),
(7, 'RIZWAN MAZIAH', 'Pengurus Harian Wakil Ketua III', '', '', '2024-2026', '2025-11-30 18:05:10'),
(8, 'MUHAMAD ZAMZAM TAUFIK', 'Pengurus Harian Wakil Ketua IV', '', '', '2024-2026', '2025-11-30 18:05:10'),
(9, 'FELIPE ARMANDO SIBORO', 'Sekretaris', '', '', '2024-2026', '2025-11-30 18:05:10'),
(10, 'YANU RAMDAN', 'Pengurus Harian Wakil Sekretaris', '', '', '2024-2026', '2025-11-30 18:05:10'),
(11, 'AGIL MULYANA', 'Bendahara', '', '1764531862.png', '2025-2030', '2025-11-30 18:05:10'),
(12, 'LUSI LUSILAWATI', 'Pengurus Harian Wakil Bendahara', '', '', '2024-2026', '2025-11-30 18:05:10'),
(13, 'AGUS SOFWAN', 'Ketua MPKT', '', '', '2024-2026', '2025-11-30 18:05:10'),
(14, 'INDRA', 'Wakil Ketua MPKT', '', '', '2024-2026', '2025-11-30 18:05:10'),
(15, 'A. GUSTIRA', 'Sekretaris MPKT', '', '', '2024-2026', '2025-11-30 18:05:10'),
(16, 'JAJANG NURJAMAN', 'Ketua Bidang Organisasi dan Kelembagaan', '', '', '2024-2026', '2025-11-30 18:05:10'),
(17, 'BUDI MULYADI', 'Ketua Bidang Pendidikan, Penelitian, dan Pengembangan', '', '', '2024-2026', '2025-11-30 18:05:10'),
(18, 'BADAN DANDY', 'Ketua Bidang Olahraga dan Kesenian', '', '', '2024-2026', '2025-11-30 18:05:10'),
(19, 'TAUFIK RAHMAN', 'Ketua Bidang Humas, Publikasi, dan Media Informasi', '0812xxxx', '1764531634.jpg', '2025-2030', '2025-11-30 18:05:10'),
(20, 'HERI SAEFUDIN', 'Ketua Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '', '2024-2026', '2025-11-30 18:05:10'),
(21, 'LUKMAN HAKIM', 'Ketua Bidang Usaha Ekonomi Produktif', '', '', '2024-2026', '2025-11-30 18:05:10'),
(22, 'BUDI BURHANUDIN', 'Ketua Bidang Lingkungan Hidup dan Kepariwisataan', '', '1764526196.png', '2025-2030', '2025-11-30 18:05:10'),
(23, 'IWAN SETIAWAN', 'Ketua Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '', '2024-2026', '2025-11-30 18:05:10'),
(24, 'IRWANDI HADIANSYAH', 'Ketua Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '', '2024-2026', '2025-11-30 18:05:10'),
(25, 'ERI SONJAYA', 'Ketua Bidang Kerohanian dan Pembinaan Mental', '', '', '2024-2026', '2025-11-30 18:05:10');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
