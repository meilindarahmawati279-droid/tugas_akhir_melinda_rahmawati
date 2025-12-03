-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 06:13 PM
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
-- Database: `kasir_rahayu_jaya_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`, `alamat`) VALUES
(1, 'Budi Santoso', '081234567890', 'pagar dewa'),
(2, 'Siti Aminah', '082233445566', 'sawah lebar'),
(3, 'Dedi Pratama', '081356789012', 'tanah patah'),
(4, 'Rina Marlina', '082145678901', 'simpang kandis'),
(5, 'Fajar Hidayat', '081278900345', 'hibrida 1'),
(6, 'Dewi Lestari', '085700123456', 'penurunan'),
(7, 'Andi Saputra', '081234998877', 'kepahiyang'),
(8, 'Lina Kusuma', '083123456789', 'curup'),
(9, 'Bagas Setiawan', '081221133445', 'benteng'),
(10, 'Mira Aprilia', '089512345678', 'seluma');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_produk`, `id_pelanggan`, `tanggal`, `jumlah`, `total_harga`) VALUES
(3, 3, 3, '2025-11-02', 4, 1800000),
(4, 4, 4, '2025-11-03', 1, 1300000),
(5, 5, 5, '2025-11-03', 1, 2800000),
(6, 6, 6, '2025-11-04', 1, 3200000),
(7, 7, 7, '2025-11-04', 1, 1500000),
(8, 8, 8, '2025-11-05', 3, 1800000),
(9, 9, 9, '2025-11-05', 1, 900000),
(11, 1, 2, '2025-11-06', 1, 2500000),
(12, 3, 5, '2025-11-07', 2, 900000),
(13, 9, 1, '2025-11-07', 1, 900000),
(14, 2, 4, '2025-11-08', 1, 850000),
(15, 5, 7, '2025-11-08', 1, 2800000),
(16, 6, 2, '2025-12-26', 1, 3200000),
(17, 12, 1, '2025-12-16', 2, 4000000),
(18, 6, 2, '2025-12-03', 1, 3200000),
(19, 2, 3, '2025-12-03', 1, 850000),
(20, 2, 3, '2025-12-03', 1, 850000),
(21, 2, 5, '2025-12-01', 1, 850000),
(22, 4, 10, '2025-12-02', 1, 1300000),
(23, 2, 9, '2025-12-09', 1, 850000),
(24, 1, 3, '2025-12-03', 1, 2500000),
(25, 12, 2, '2025-12-03', 10, 20000000),
(26, 9, 8, '2025-12-01', 2, 1800000),
(27, 2, 2, '2025-12-04', 1, 850000),
(28, 13, 6, '2025-12-09', 2, 40000);

-- --------------------------------------------------------

--
-- Table structure for table `produk_mebel`
--

CREATE TABLE `produk_mebel` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `bahan` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk_mebel`
--

INSERT INTO `produk_mebel` (`id_produk`, `nama_produk`, `bahan`, `harga`, `stok`) VALUES
(1, 'Lemari 2 Pintu', 'Kayu Jati', 2500000, 5),
(2, 'Meja Belajar', 'Multipleks', 850000, 8),
(3, 'Kursi Tamu', 'Kayu Mahoni', 450000, 12),
(4, 'Rak TV Minimalis', 'Kayu Jati', 1300000, 4),
(5, 'Meja Makan 4 Kursi', 'Kayu Jati', 2800000, 3),
(6, 'Tempat Tidur Queen', 'Kayu Mahoni', 3200000, 2),
(7, 'Bufet Pajangan', 'Multipleks', 1500000, 6),
(8, 'Rak Sepatu', 'Kayu Jati', 600000, 10),
(9, 'Meja Kerja', 'Kayu Mahoni', 900000, 7),
(11, 'meja cafe', NULL, 1500000, 5),
(12, 'meja kantor', NULL, 2000000, 3),
(13, 'bingkai foto', NULL, 20000, 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `penjualan_ibfk_1` (`id_produk`);

--
-- Indexes for table `produk_mebel`
--
ALTER TABLE `produk_mebel`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `produk_mebel`
--
ALTER TABLE `produk_mebel`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk_mebel` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `penjualan_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
