-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for toko_antik
CREATE DATABASE IF NOT EXISTS `toko_antik` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `toko_antik`;

-- Dumping structure for table toko_antik.produk
CREATE TABLE IF NOT EXISTS `produk` (
  `id_barang` int NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `harga` int NOT NULL,
  `url_gambar` varchar(260) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table toko_antik.produk: ~2 rows (approximately)
INSERT INTO `produk` (`id_barang`, `nama_barang`, `deskripsi`, `harga`, `url_gambar`) VALUES
	(1, 'Jam Dinding', 'Jam Dinding dari jaman Belanda terbuat dari kayu jati asli anti rayap, anti nuklir ', 5000000, 'https://tse3.mm.bing.net/th/id/OIP.01__KdplfDWM7Kn9XqUrdgHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'),
	(3, 'Cincin', 'Cincin dari jaman perang German', 10000000, 'https://th.bing.com/th/id/OIP.H1CgzaEAFde-pBhAMcxzwgHaHa?w=206&h=206&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
