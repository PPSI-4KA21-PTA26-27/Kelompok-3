-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Nov 2026 pada 08.16
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `kranji_auto`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id_akun` int(11) NOT NULL,
  `identitas_login` varchar(100) NOT NULL,
  `kredensial` varchar(255) NOT NULL,
  `peran` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id_akun`, `identitas_login`, `kredensial`, `peran`) VALUES
(4, 'muhammadfikrirm20@gmail.com', '$2y$10$xKExKtiOSE9W1kR5RqkvDudrZqGHNYG6vT94fT1klrrWlkGDLyNIy', 'admin'),
(5, 'fikrimandala@gmail.com', '$2y$10$fZzCWRyvepGtoaO3AhDkXOb.cCIAh5./PwG7wcFgtJKfDX5qvSqL2', 'pelanggan'),
(6, 'ucok@gmail.com', '$2y$10$gVlXmAHbzcqhw9BSwh0.LuESTD1ds3TFldcDJEQMrcE0XiZIwiZ5G', 'pelanggan'),
(7, 'silaban@gmai.com', '$2y$12$jWMFotEh2GpdhOG.F60hFOSlToOrJdZJba.bDGz4p6nAjuIyc6KJ2', 'pelanggan'),
(8, 'user@gmail.com', '$2y$12$tPkOFhqA0f71.WUWUrfPhu0lzCHf/OpVWCTu5u7pd861gbfdqp4IS', 'pelanggan'),
(9, 'admin@gmail.com', '$2y$12$Z/fe137tYytFehQ1.dEE3OZlwTrDzkZnUqbCN80tteGvc4FrsscvC', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking_servis`
--

CREATE TABLE `booking_servis` (
  `id_booking` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keluhan` text NOT NULL,
  `status` enum('Pending','Disetujui','Sedang Dikerjakan','Selesai','Dibatalkan') NOT NULL DEFAULT 'Pending',
  `waktu_pencatatan` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking_servis`
--

INSERT INTO `booking_servis` (`id_booking`, `id_pelanggan`, `id_kendaraan`, `tanggal`, `keluhan`, `status`, `waktu_pencatatan`) VALUES
(1, 1, 1, '2026-11-24', 'saya ingin tune up', 'Dibatalkan', '2026-11-14 18:29:44'),
(2, 1, 1, '2026-11-18', 'ganti oli', 'Dibatalkan', '2026-11-14 18:35:08'),
(3, 1, 1, '2026-11-18', 'ingin cek bulanan aje', 'Selesai', '2026-11-14 18:36:51'),
(4, 4, 2, '2026-11-14', 'mogok', 'Sedang Dikerjakan', '2026-11-14 19:53:00'),
(5, 1, 1, '2026-11-16', 'mogok', 'Pending', '2026-11-14 23:13:03'),
(6, 5, 1, '2026-11-19', 'mesin geter', 'Dibatalkan', '2026-11-18 14:27:59'),
(7, 6, 3, '2026-11-21', 'ingin service', 'Pending', '2026-11-20 14:14:52'),
(8, 6, 3, '2026-11-23', 'test123', 'Pending', '2026-11-21 21:44:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `nomor_polisi` varchar(15) NOT NULL,
  `tipe` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kendaraan`
--

INSERT INTO `kendaraan` (`id_kendaraan`, `id_pelanggan`, `nomor_polisi`, `tipe`) VALUES
(1, 1, 'B1208OKE', 'Honda Civic Genio'),
(2, 4, 'B3BEK', 'Honda Civic Vti'),
(3, 6, 'B9090JKT', 'Honda Civic (lainnya)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `id_akun` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `nomor_whatsapp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `id_akun`, `nama`, `nomor_whatsapp`) VALUES
(1, 4, 'Fikri Raksa Mandala', '6288210352150'),
(2, 5, 'Fikri Raksa Mandala', '6288210352150'),
(3, 6, 'ucok', '6288210352150'),
(4, NULL, 'ucok', '6288210352150'),
(5, 7, 'marpaung', '6288210352150'),
(6, 8, 'user', '6288210352150'),
(7, 9, 'admin', '6288210352150');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekap`
--

CREATE TABLE `rekap` (
  `periode` varchar(7) NOT NULL,
  `jumlah_booking` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `ringkasan_operasional` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekap`
--

INSERT INTO `rekap` (`periode`, `jumlah_booking`, `status`, `ringkasan_operasional`) VALUES
('2026-11', 4, 'Ada Selesai', 'Total: 4. Selesai: 1, Dibatalkan: 2, Ditolak: 0.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_servis`
--

CREATE TABLE `riwayat_servis` (
  `id_kendaraan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `catatan_pekerjaan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_servis`
--

INSERT INTO `riwayat_servis` (`id_kendaraan`, `tanggal`, `status`, `catatan_pekerjaan`) VALUES
(1, '2026-11-18', 'Selesai', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `slot_kapasitas`
--

CREATE TABLE `slot_kapasitas` (
  `tanggal_periode` date NOT NULL,
  `kapasitas` int(11) NOT NULL CHECK (`kapasitas` >= 0),
  `ketersediaan` int(11) NOT NULL CHECK (`ketersediaan` >= 0),
  `pengaturan_admin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `slot_kapasitas`
--

INSERT INTO `slot_kapasitas` (`tanggal_periode`, `kapasitas`, `ketersediaan`, `pengaturan_admin`) VALUES
('2026-11-01', 5, 5, NULL),
('2026-11-02', 5, 5, NULL),
('2026-11-03', 5, 5, NULL),
('2026-11-04', 5, 5, NULL),
('2026-11-05', 5, 5, NULL),
('2026-11-06', 5, 5, NULL),
('2026-11-07', 5, 5, NULL),
('2026-11-08', 5, 5, NULL),
('2026-11-09', 5, 5, NULL),
('2026-11-10', 5, 5, NULL),
('2026-11-11', 5, 5, NULL),
('2026-11-12', 5, 5, NULL),
('2026-11-13', 5, 5, NULL),
('2026-11-14', 5, 4, 'Ditutup admin'),
('2026-11-15', 5, 5, NULL),
('2026-11-16', 5, 5, NULL),
('2026-11-17', 5, 5, NULL),
('2026-11-18', 5, 4, 'Ditutup admin'),
('2026-11-19', 5, 5, NULL),
('2026-11-20', 5, 5, NULL),
('2026-11-21', 5, 5, NULL),
('2026-11-22', 5, 5, NULL),
('2026-11-23', 5, 5, NULL),
('2026-11-24', 5, 5, NULL),
('2026-11-25', 5, 5, NULL),
('2026-11-26', 5, 5, NULL),
('2026-11-27', 5, 5, NULL),
('2026-11-28', 5, 5, NULL),
('2026-11-29', 5, 5, NULL),
('2026-11-30', 5, 5, NULL),
('2026-12-01', 5, 5, NULL),
('2026-12-02', 5, 5, NULL),
('2026-12-03', 5, 5, NULL),
('2026-12-04', 5, 5, NULL),
('2026-12-05', 5, 5, NULL),
('2026-12-07', 5, 5, NULL),
('2026-12-08', 5, 5, NULL),
('2026-12-09', 5, 5, NULL),
('2026-12-10', 5, 5, NULL),
('2026-12-11', 5, 5, NULL),
('2026-12-12', 5, 5, NULL),
('2026-12-14', 5, 5, NULL),
('2026-12-15', 5, 5, NULL),
('2026-12-16', 5, 5, NULL),
('2026-12-17', 5, 5, NULL),
('2026-12-18', 5, 5, NULL),
('2026-12-19', 5, 5, NULL),
('2026-12-21', 5, 5, NULL),
('2026-12-22', 5, 5, NULL),
('2026-12-23', 5, 5, NULL),
('2026-12-24', 5, 5, NULL),
('2026-12-25', 5, 5, NULL),
('2026-12-26', 5, 5, NULL),
('2026-12-28', 5, 5, NULL),
('2026-12-29', 5, 5, NULL),
('2026-12-30', 5, 5, NULL),
('2026-12-31', 5, 5, NULL);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `identitas_login` (`identitas_login`);

--
-- Indeks untuk tabel `booking_servis`
--
ALTER TABLE `booking_servis`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_kendaraan` (`id_kendaraan`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `id_akun` (`id_akun`);

--
-- Indeks untuk tabel `rekap`
--
ALTER TABLE `rekap`
  ADD PRIMARY KEY (`periode`);

--
-- Indeks untuk tabel `riwayat_servis`
--
ALTER TABLE `riwayat_servis`
  ADD PRIMARY KEY (`id_kendaraan`,`tanggal`);

--
-- Indeks untuk tabel `slot_kapasitas`
--
ALTER TABLE `slot_kapasitas`
  ADD PRIMARY KEY (`tanggal_periode`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `booking_servis`
--
ALTER TABLE `booking_servis`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking_servis`
--
ALTER TABLE `booking_servis`
  ADD CONSTRAINT `booking_servis_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_servis_ibfk_2` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_servis_ibfk_3` FOREIGN KEY (`tanggal`) REFERENCES `slot_kapasitas` (`tanggal_periode`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `riwayat_servis`
--
ALTER TABLE `riwayat_servis`
  ADD CONSTRAINT `riwayat_servis_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
