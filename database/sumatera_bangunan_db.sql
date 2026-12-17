-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2026 pada 12.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sumatera_bangunan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_penagihan`
--

CREATE TABLE `jadwal_penagihan` (
  `id` int(11) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `tanggal_tagih` date NOT NULL,
  `keterangan` text NOT NULL,
  `gambar` varchar(255) DEFAULT '',
  `komentar_penagih` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentar_pengumuman`
--

CREATE TABLE `komentar_pengumuman` (
  `id` int(11) NOT NULL,
  `pengumuman_id` int(11) NOT NULL,
  `nama_penagih` varchar(100) NOT NULL,
  `komentar` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kwitansi`
--

CREATE TABLE `kwitansi` (
  `id` int(11) NOT NULL,
  `id_penagih` int(11) NOT NULL,
  `nomor_kwitansi` varchar(100) NOT NULL,
  `tanggal_upload` date NOT NULL,
  `tanggal_giro` date NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `file_kwitansi` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','penagih') NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nama_perusahaan` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `foto` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `role`, `nama_lengkap`, `nama_perusahaan`, `email`, `no_hp`, `status`, `foto`) VALUES
(1, 'admin', '466023e63450da838818a902ef31a5e9', 'admin', 'SALMA SALIM', 'PD. SUMATERA BANGUNAN', 'PTSUMATERABANGUNAN@gmail.com', '081111111111', 'aktif', ''),
(2, 'PT MAJU MUNDUR', '09eb5ee613e866774a494256eadfd74d', 'penagih', 'SANIA', 'PT MAJU MUNDUR', 'ptmajumundur@gmail.com', '088888888888', 'aktif', 'pp_7_1797230876.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jadwal_penagihan`
--
ALTER TABLE `jadwal_penagihan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `komentar_pengumuman`
--
ALTER TABLE `komentar_pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kwitansi`
--
ALTER TABLE `kwitansi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_penagih` (`id_penagih`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `jadwal_penagihan`
--
ALTER TABLE `jadwal_penagihan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `komentar_pengumuman`
--
ALTER TABLE `komentar_pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kwitansi`
--
ALTER TABLE `kwitansi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kwitansi`
--
ALTER TABLE `kwitansi`
  ADD CONSTRAINT `kwitansi_ibfk_1` FOREIGN KEY (`id_penagih`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
