-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 26 Bulan Mei 2026 pada 00.39
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `dbkanisa_pkk-spp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `IDG` int NOT NULL,
  `nama_guru` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`IDG`, `nama_guru`) VALUES
(1, 'Bambang'),
(2, 'Wati'),
(3, 'Yuni'),
(4, 'Wanli'),
(5, 'Maya'),
(6, 'Permana'),
(7, 'Mansur'),
(8, 'Aminah'),
(9, 'Herdi'),
(10, 'Siti'),
(11, 'Setian'),
(12, 'Iwan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int NOT NULL,
  `jam` time NOT NULL,
  `nama_kegiatan` varchar(200) NOT NULL,
  `status` enum('selesai','belum','berlangsung','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `idg` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `jurusan`, `idg`) VALUES
(2, 'X RPL B', 'Rekayasa Perangkat Lunak', 1),
(3, 'XI RPL A', 'Rekayasa Perangkat Lunak', 2),
(6, 'XII RPL B', 'Rekayasa Perangkat Lunak', 3),
(7, 'X TKJ A', 'Teknik Komputer Jaringan', 4),
(10, 'XI TKJ B', 'Teknik Komputer Jaringan', 5),
(11, 'XII TKJ A', 'Teknik Komputer Jaringan', 6),
(14, 'X EIND B', 'Elektronika Industri', 7),
(15, 'XI EIND A', 'Elektronika Industri', 8),
(18, 'XII EIND B', 'Elektronika Industri', 9),
(19, 'X TP A', 'Teknik Pendingin', 10),
(20, 'XI TP A', 'Teknik Pendingin', 11),
(21, 'XII TP A', 'Teknik Pendingin', 12);

-- --------------------------------------------------------

--
-- Struktur dari tabel `metode_bayar`
--

CREATE TABLE `metode_bayar` (
  `id_metode_pembayaran` int NOT NULL,
  `metode` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `metode_bayar`
--

INSERT INTO `metode_bayar` (`id_metode_pembayaran`, `metode`) VALUES
(1, 'Cash'),
(2, 'Transfer');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int NOT NULL,
  `pesan` text NOT NULL,
  `waktu` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tipe` enum('warning','success','info','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_siswa` int NOT NULL,
  `bulan` varchar(200) NOT NULL,
  `tahun` year NOT NULL,
  `metode_pembayaran` enum('cash','transfer','','') NOT NULL,
  `idp` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_bayar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_siswa`, `bulan`, `tahun`, `metode_pembayaran`, `idp`, `jumlah`, `tanggal_bayar`) VALUES
(51, 15, 'Mei', '2026', 'cash', 0, 200000, '2026-05-19'),
(52, 22, 'Mei', '2026', 'transfer', 0, 200000, '2026-05-19'),
(53, 15, 'Mei', '2026', 'cash', 0, 200000, '2026-05-19'),
(54, 15, 'Mei', '2026', 'cash', 18, 200000, '2026-05-19'),
(55, 24, 'Mei', '2026', 'cash', 19, 200000, '2026-05-19'),
(56, 24, 'Juni', '2026', 'cash', 19, 200000, '2026-05-19'),
(57, 3, 'Juni', '2026', 'cash', 18, 200000, '2026-05-19'),
(58, 1, 'Mei', '2026', 'cash', 18, 200000, '2026-05-19'),
(59, 1, 'Juni', '2026', 'cash', 18, 200000, '2026-05-19'),
(60, 19, 'Mei', '2026', 'cash', 18, 200000, '2026-05-19'),
(61, 19, 'Juni', '2026', 'cash', 18, 200000, '2026-05-19'),
(62, 21, 'Mei', '2026', 'transfer', 18, 200000, '2026-05-19'),
(63, 21, 'Juni', '2026', 'transfer', 18, 200000, '2026-05-19'),
(64, 21, 'Juli', '2026', 'transfer', 18, 200000, '2026-05-19'),
(65, 21, 'Agustus', '2026', 'transfer', 18, 200000, '2026-05-19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `ids` int NOT NULL,
  `nis` int NOT NULL,
  `nama` varchar(200) NOT NULL,
  `id_kelas` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`ids`, `nis`, `nama`, `id_kelas`) VALUES
(1, 83333333, 'Kanisa', 3),
(2, 81111111, 'Candra', 20),
(3, 82222222, 'Erlangga', 6),
(4, 55, 'A', 1),
(5, 66, 'B', 1),
(6, 89999999, 'Canila', 2),
(7, 88888888, 'Rivqi', 10),
(8, 87777777, 'Edwin', 15),
(9, 86666666, 'Faiz', 7),
(10, 110, 'G', 4),
(11, 120, 'H', 4),
(12, 130, 'I', 5),
(13, 140, 'J', 5),
(14, 85555555, 'Boca', 2),
(15, 84444444, 'Lala', 14),
(17, 80333333, 'Kaisan', 18),
(18, 81222222, 'Onil', 21),
(19, 813333333, 'Nyamuk', 11),
(20, 81444444, 'Sholeh', 21),
(21, 81555555, 'Sholehah', 3),
(22, 81666666, 'Cidik', 19),
(23, 81777777, 'Dafa', 15),
(24, 818888888, 'Sasa', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_admin`
--

CREATE TABLE `t_admin` (
  `IDA` int NOT NULL,
  `username` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL,
  `id_hak` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `t_admin`
--

INSERT INTO `t_admin` (`IDA`, `username`, `password`, `id_hak`) VALUES
(1, 'a', '1', 1),
(9, 'c', '$2y$10$RGAklxKv/HpeZNV9tMnTQegxPd2EZtz3Bvnj6t6lhC4Bi8i1Z4iDW', 1),
(13, 'kanisa', '$2y$10$osLXsGa/nSSKfZd0.6SsnOvTJHMcnBnRS5NmPbnjtN/IimnTIQ6Re', 1),
(15, 'admin2', '8', 2),
(18, 'petugas1', '$2y$10$UbKS92m05GBoxuesNg9Q9eImGpC9jtA010H2T5QX92KvF0i78Muey', 2),
(19, 'petugas2', '$2y$10$ghA7LtYNO2pZcoK5UEOaveQe1Vw0qYn1IGTHUxHrOmzmMvdPPOnV6', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_hak`
--

CREATE TABLE `t_hak` (
  `id_hak` int NOT NULL,
  `jenis_hak` enum('Petugas','Admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `t_hak`
--

INSERT INTO `t_hak` (`id_hak`, `jenis_hak`) VALUES
(1, 'Admin'),
(2, 'Petugas');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`IDG`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indeks untuk tabel `metode_bayar`
--
ALTER TABLE `metode_bayar`
  ADD PRIMARY KEY (`id_metode_pembayaran`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`ids`);

--
-- Indeks untuk tabel `t_admin`
--
ALTER TABLE `t_admin`
  ADD PRIMARY KEY (`IDA`);

--
-- Indeks untuk tabel `t_hak`
--
ALTER TABLE `t_hak`
  ADD PRIMARY KEY (`id_hak`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `IDG` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `metode_bayar`
--
ALTER TABLE `metode_bayar`
  MODIFY `id_metode_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `ids` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `t_admin`
--
ALTER TABLE `t_admin`
  MODIFY `IDA` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `t_hak`
--
ALTER TABLE `t_hak`
  MODIFY `id_hak` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
