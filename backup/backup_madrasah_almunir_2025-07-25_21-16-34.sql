-- MariaDB dump 10.19  Distrib 10.4.27-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: madrasah_almunir
-- ------------------------------------------------------
-- Server version	10.4.27-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `asatidz`
--

DROP TABLE IF EXISTS `asatidz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asatidz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nip` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nip` (`nip`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asatidz`
--

LOCK TABLES `asatidz` WRITE;
/*!40000 ALTER TABLE `asatidz` DISABLE KEYS */;
INSERT INTO `asatidz` VALUES (20,'241001','BIRRUL WALIDAIN','Laki-laki','CIMAHI','1985-04-27','','082140555007','bw.twentyseven@gmail.com','2025-07-15 14:47:37'),(21,'241002','WAHIDAH','Perempuan','SAMPANG','1994-04-09','','081327372727','ponpesalmunir1980@gmail.com','2025-07-15 14:50:45'),(22,'25001','Fulan','Laki-laki','CIMAHI','2025-07-14','','082140555007','ponpesalmunir1980@gmail.com','2025-07-15 15:01:59'),(24,'25009','coba','Laki-laki','CIMAHI','2025-07-15','','082140555007','ponpesalmunir1980@gmail.com','2025-07-15 15:24:59'),(29,'25005','qita','Perempuan','CIMAHI','2025-07-31','','082140555007','ponpesalmunir1980@gmail.com','2025-07-16 05:32:46'),(30,'25008','munir','Perempuan','CIMAHI','2025-07-16','','082140555007','ponpesalmunir1980@gmail.com','2025-07-16 05:51:05');
/*!40000 ALTER TABLE `asatidz` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(100) NOT NULL,
  `wali_kelas` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (2,'3 TPQ','WAHIDAH','2025-07-16 06:21:11'),(9,'4 TPQ','BIRRUL WALIDAIN','2025-07-16 14:54:07'),(11,'5 TPQ','','2025-07-16 15:04:55'),(12,'1 MDS','','2025-07-16 15:05:06'),(18,'1 TPQ','','2025-07-16 15:28:26'),(19,'2 TPQ','','2025-07-16 15:28:37'),(20,'2  MDS','','2025-07-16 15:29:33'),(21,'3 MDS','','2025-07-16 15:29:42'),(22,'4 MDS','','2025-07-16 15:29:49'),(23,'5 MDS','','2025-07-16 15:29:57'),(24,'6 MDS','','2025-07-16 15:30:05');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `level` enum('admin','bendahara','kepala') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'admin','21232f297a57a5a743894a0e4a801fc3','Administrator','admin','2025-06-17 09:06:29','082140555007','ponpesalmunir1980@gmail.com','JL. H. Abdul Wahab Dusun Bangian Desa Gunung Maddah Sampang'),(2,'bendahara','$2y$10$6d5fYkJmH6QdpUeDkNHcFezEGBGoa7LsOWQL7xxT7K7KnU3S7OXvC','Bendahara','bendahara','2025-06-17 09:06:29','082140555007','ponpesalmunir1980@gmail.com','JL. H. Abdul Wahab Dusun Bangian Desa Gunung Maddah Sampang'),(3,'kepala','$2y$10$6d5fYkJmH6QdpUeDkNHcFezEGBGoa7LsOWQL7xxT7K7KnU3S7OXvC','Kepala Madrasah','kepala','2025-06-17 09:06:29','082140555007','ponpesalmunir1980@gmail.com','JL. H. Abdul Wahab Dusun Bangian Desa Gunung Maddah Sampang');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tahun_ajaran`
--

DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tahun_ajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tahun_ajaran`
--

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES (10,'2025/2026','tidak aktif','2025-07-20 12:01:57'),(12,'2024/2025','aktif','2025-07-24 10:40:09');
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-25 21:16:35
