-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2025 pada 14.59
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
-- Database: `phpdasar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nrp` varchar(9) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nrp`, `nama`, `email`, `jurusan`, `gambar`) VALUES
(2, '83838383', 'asd', 'kakaajaa110@gmail.com', 'Teknik Mesin', '68adc0c0c6d30.jpg'),
(3, '252525252', 'tanjiro', 'admin@admin.com', 'ilmu komputer', '68b067598aeeb.jpg'),
(4, '252504167', 'yorichi', 'yoci@gmail.com', 'Teknik Mesin', '68b0677a5a598.jpg'),
(5, '262718881', 'giyu', 'giyu@gmail.com', 'ilmu komputer', '68b067a9c140c.jpeg'),
(6, '273y22338', 'fauzan', 'admin@gmail.com', 'lazatto', '68c590cb26b7d.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(1, 'kaka', '$2y$10$TDaGbI6lLhvWe3wivNARneVsYwx5NaQtNqbVp68SXNm0HLvIy5v52'),
(2, 'admin', '$2y$10$BxS55VyseO.VIreSOgZfIuYmWIiDy5HwZbRsPz7pSh6BIG6EkJW9S'),
(3, 'asd', '$2y$10$WNaNIyGh2HwGyVrH00mgWe0pWR1AY6bzc/rcunN1NBD1vwW/mIqQC'),
(4, 'aloy', '$2y$10$vGTXt/sanN.hfw/XPPgpoOAIbXD04McwRBJOWPAcaqZ73HRkUAE1G'),
(5, 'kanjut', '$2y$10$Jajc2wjbBLIF5Np/dkauMOggIc58YhqoUELbfV/mLDnn1hxwe06m2');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
