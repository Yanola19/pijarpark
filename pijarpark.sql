-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jun 2025 pada 07.50
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pijarpark`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`) VALUES
(7, 'komputer', '$2y$10$TfDcTYy3.3K7UwQQx4UiruhWYXtXmuH2vvsU3ltoFuJH2LyUwOSma', 0),
(8, 'admin', '$2y$10$IzuEUHLcjrirNyGdj60a8OyyenM11/NuBvTfmgjVKOnAX6q99RwDC', 1),
(9, 'cimory', '$2y$10$NPHUw3LE86nIUp4IrrbhN.ld/gsVNPv0rMVPr.R5pu10eaQAV59T6', 0),
(10, 'cece', '$2y$10$k7jgypihj.5CU6xCcOes8el/0ydtS5nBZTZs0KWj3sk3hQV8N0suO', 0),
(11, 'sumpit', '$2y$10$gpWBttLKi.lN0wpZzRpKwOWrxWmuK/QZfOvoG8Xc.HdWZl5KVxx0a', 0),
(12, 'bontel', '$2y$10$aLW21yxxyZJZFS/B6XprduDfBAZ/oEZAcwn5A2M7PMaqizpZ0vnBO', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cuaca`
--

CREATE TABLE `cuaca` (
  `id` int(11) NOT NULL,
  `kondisi` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cuaca`
--

INSERT INTO `cuaca` (`id`, `kondisi`, `updated_at`, `updated_by`) VALUES
(1, 'Cerah', '2025-04-25 09:34:22', NULL),
(2, 'Berawan', '2025-04-30 15:49:36', 'admin'),
(3, 'Cerah', '2025-05-02 13:07:49', 'admin'),
(4, 'Hujan', '2025-05-02 13:08:12', 'admin'),
(5, 'Berawan', '2025-05-05 14:11:45', 'admin'),
(6, 'Gerimis', '2025-05-05 14:12:13', 'admin'),
(7, 'Cerah', '2025-05-05 14:48:49', 'admin'),
(8, 'Hujan', '2025-05-10 15:42:50', 'admin'),
(9, 'Berawan', '2025-05-22 14:38:13', 'admin'),
(10, 'Berawan', '2025-05-23 05:41:08', 'admin'),
(11, 'Berawan', '2025-05-23 09:00:44', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `facility_1` varchar(100) DEFAULT NULL,
  `facility_2` varchar(100) DEFAULT NULL,
  `link` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `image`, `price`, `facility_1`, `facility_2`, `link`, `category`) VALUES
(4, 'Warung Alas Pijarr', 'TEMPAT MAKAN ESTETIK', 'img/WAP.jpg', 'Rp. 5000 - Rp. 45.000', 'Gazebo lucu', 'Lembah Lesehan', 'wap.php', 'WAP');

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_images`
--

CREATE TABLE `service_images` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `cuaca`
--
ALTER TABLE `cuaca`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `service_images`
--
ALTER TABLE `service_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `cuaca`
--
ALTER TABLE `cuaca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `service_images`
--
ALTER TABLE `service_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `service_images`
--
ALTER TABLE `service_images`
  ADD CONSTRAINT `service_images_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
