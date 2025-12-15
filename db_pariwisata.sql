-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 11:02 AM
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
-- Database: `db_pariwisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '123', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `galeri_foto`
--

CREATE TABLE `galeri_foto` (
  `id_foto` int(11) NOT NULL,
  `id_wisata` int(11) NOT NULL,
  `nama_file_foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi_kategori` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi_kategori`) VALUES
(1, 'Pulau', 'Pulau adalah daratan yang dikelilingi air di semua sisinya. Ukurannya beragam, dari yang kecil hingga besar seperti benua. Pulau biasanya terbentuk oleh aktivitas geologi, sedimentasi, atau proses vulkanik.'),
(2, 'Laut', 'Laut adalah kumpulan air asin yang sangat luas dan mengelilingi benua atau pulau. Laut menjadi bagian dari samudra dan memiliki peran penting dalam iklim, transportasi, serta sebagai habitat beragam biota laut.'),
(4, 'Gunung', 'Gunung adalah bentukan alam berupa tanah atau batu yang menjulang tinggi dibandingkan area sekitarnya. Gunung dapat terbentuk akibat aktivitas tektonik maupun vulkanik, dan biasanya memiliki lereng, puncak, serta ekosistem khas yang lebih dingin.'),
(5, 'pantai', 'Pantai adalah daerah peralihan antara daratan dan laut yang dipengaruhi oleh pasang surut air laut. Di pantai biasanya terdapat hamparan pasir, bebatuan, atau karang, serta menjadi tempat bertemunya ombak dengan daratan. Pantai sering dimanfaatkan untuk wisata, rekreasi, perikanan, dan sebagai habitat berbagai makhluk hidup laut.\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `tempat_wisata`
--

CREATE TABLE `tempat_wisata` (
  `id_wisata` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_wisata` varchar(150) NOT NULL,
  `deskripsi_lengkap` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `foto_utama` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempat_wisata`
--

INSERT INTO `tempat_wisata` (`id_wisata`, `id_kategori`, `nama_wisata`, `deskripsi_lengkap`, `alamat`, `foto_utama`) VALUES
(4, 2, 'Taman Laut Olele', 'Taman Laut Olele di Gorontalo adalah kawasan wisata bahari yang terkenal dengan keindahan bawah lautnya. Tempat ini menawarkan terumbu karang berwarna-warni, biota laut yang beragam, serta spot menyelam dan snorkeling yang jernih dan tenang. Olele dikenal karena “Salvador Dali Sponge”, karang unik yang menjadi daya tarik utama bagi para penyelam. Cocok untuk wisata alam, fotografi bawah laut, dan edukasi konservasi laut.', ' Desa Olele, Kecamatan Kabila Bone, Kabupaten Bone Bolango, Provinsi Gorontalo', 'wisata_691810c63df38_1763184838.jpg'),
(5, 1, 'Pulau Dionumo', 'Pulau Diyonumo di Gorontalo adalah pulau kecil yang menawarkan pemandangan alam yang tenang dan indah. Pantainya berpasir putih, air lautnya jernih berwarna biru toska, dan suasana pulau masih alami. Pengunjung dapat menikmati snorkeling, berkemah, atau sekadar bersantai sambil melihat matahari terbit dan terbenam. Pulau ini menjadi pilihan favorit untuk wisata alam yang tenang dan jauh dari keramaian.\r\n', 'Desa Deme II, Kecamatan Sumalata, Kabupaten Gorontalo Utara, Provinsi Gorontalo', 'wisata_6918112493386_1763184932.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_wisata` int(11) NOT NULL,
  `nama_pengunjung` varchar(100) NOT NULL,
  `rating` int(1) DEFAULT NULL,
  `isi_ulasan` text DEFAULT NULL,
  `tanggal_ulasan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_wisata`, `nama_pengunjung`, `rating`, `isi_ulasan`, `tanggal_ulasan`) VALUES
(2, 5, 'roys', 4, 'cukup bagus, saya suukkkaa', '2025-11-15 05:36:42'),
(3, 5, 'zhafir', 1, 'sangat buruk', '2025-11-15 05:45:37'),
(4, 5, 'Roys Suleman', 4, 'kkk', '2025-11-15 05:45:54'),
(7, 5, 'dd', 5, 'aaa', '2025-11-15 05:46:34'),
(8, 5, 'aaaa', 4, 'a', '2025-11-15 05:51:46'),
(9, 5, 'a', 5, 'a', '2025-11-15 05:52:28'),
(10, 5, 'd', 3, 'dd', '2025-11-15 05:52:34'),
(11, 5, 'ddd', 4, 'dd', '2025-11-15 05:52:41'),
(12, 5, 'dd', 4, 'd', '2025-11-15 05:52:46'),
(13, 5, 'dssd', 2, 'dss', '2025-11-15 05:52:53');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `galeri_foto`
--
ALTER TABLE `galeri_foto`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `id_wisata` (`id_wisata`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD PRIMARY KEY (`id_wisata`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_wisata` (`id_wisata`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galeri_foto`
--
ALTER TABLE `galeri_foto`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  MODIFY `id_wisata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `galeri_foto`
--
ALTER TABLE `galeri_foto`
  ADD CONSTRAINT `galeri_foto_ibfk_1` FOREIGN KEY (`id_wisata`) REFERENCES `tempat_wisata` (`id_wisata`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD CONSTRAINT `tempat_wisata_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_wisata`) REFERENCES `tempat_wisata` (`id_wisata`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
