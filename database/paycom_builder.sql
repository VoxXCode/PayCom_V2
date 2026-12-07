-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: paycom_builder
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `paycom_builder`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `paycom_builder` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `paycom_builder`;

--
-- Table structure for table `build_items`
--

DROP TABLE IF EXISTS `build_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `build_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `build_id` bigint(20) unsigned NOT NULL,
  `component_id` bigint(20) unsigned NOT NULL,
  `category` varchar(30) NOT NULL,
  `custom_price` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_build_category` (`build_id`,`category`),
  KEY `build_items_component_id_foreign` (`component_id`),
  CONSTRAINT `build_items_build_id_foreign` FOREIGN KEY (`build_id`) REFERENCES `pc_builds` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `build_items_component_id_foreign` FOREIGN KEY (`component_id`) REFERENCES `components` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `build_items`
--

LOCK TABLES `build_items` WRITE;
/*!40000 ALTER TABLE `build_items` DISABLE KEYS */;
INSERT INTO `build_items` VALUES (1,1,1,'cpu',NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(2,1,9,'motherboard',NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(3,1,18,'ram',NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(4,1,23,'gpu',NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(5,1,28,'storage',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(6,1,32,'psu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(7,1,37,'case',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(8,2,2,'cpu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(9,2,10,'motherboard',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(10,2,19,'ram',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(11,2,25,'gpu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(12,2,29,'storage',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(13,2,33,'psu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(14,2,38,'case',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(15,3,8,'cpu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(16,3,16,'motherboard',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(17,3,21,'ram',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(18,3,26,'gpu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(19,3,30,'storage',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(20,3,35,'psu',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(21,3,39,'case',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21');
/*!40000 ALTER TABLE `build_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `components`
--

DROP TABLE IF EXISTS `components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `components` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `type` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `base_price` bigint(20) unsigned NOT NULL DEFAULT 0,
  `socket` varchar(30) DEFAULT NULL,
  `tdp` smallint(5) unsigned NOT NULL DEFAULT 0,
  `has_igpu` tinyint(1) NOT NULL DEFAULT 0,
  `form_factor` varchar(20) DEFAULT NULL,
  `ram_type` varchar(20) DEFAULT NULL,
  `capacity_gb` smallint(5) unsigned DEFAULT NULL,
  `speed_mhz` smallint(5) unsigned DEFAULT NULL,
  `wattage` smallint(5) unsigned DEFAULT NULL,
  `supported_form_factors` varchar(100) DEFAULT NULL,
  `specs_summary` varchar(255) NOT NULL DEFAULT '',
  `is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `components_slug_unique` (`slug`),
  KEY `components_type_index` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `components`
--

LOCK TABLES `components` WRITE;
/*!40000 ALTER TABLE `components` DISABLE KEYS */;
INSERT INTO `components` VALUES (1,'cpu-intel-i3-12100f','cpu','Intel Core i3-12100F (Tray + Cooler)',1350000,'LGA1700',58,0,NULL,NULL,NULL,NULL,NULL,NULL,'4 Core / 8 Thread, 3.3 GHz - 4.3 GHz, TDP 58W, No iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(2,'cpu-intel-i5-12400f','cpu','Intel Core i5-12400F Box',1950000,'LGA1700',65,0,NULL,NULL,NULL,NULL,NULL,NULL,'6 Core / 12 Thread, 2.5 GHz - 4.4 GHz, TDP 65W, No iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(3,'cpu-intel-i5-13400','cpu','Intel Core i5-13400 Box (with UHD 730)',3450000,'LGA1700',65,1,NULL,NULL,NULL,NULL,NULL,NULL,'10 Core / 16 Thread, 2.5 GHz - 4.6 GHz, TDP 65W, Intel UHD 730',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(4,'cpu-intel-i7-14700kf','cpu','Intel Core i7-14700KF Box',6450000,'LGA1700',125,0,NULL,NULL,NULL,NULL,NULL,NULL,'20 Core / 28 Thread, Up to 5.6 GHz, TDP 125W, No iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(5,'cpu-amd-r5-5600','cpu','AMD Ryzen 5 5600 Box (with Wraith Stealth)',1750000,'AM4',65,0,NULL,NULL,NULL,NULL,NULL,NULL,'6 Core / 12 Thread, 3.5 GHz - 4.4 GHz, TDP 65W, No iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(6,'cpu-amd-r5-5600g','cpu','AMD Ryzen 5 5600G Box (with Radeon Graphics)',1900000,'AM4',65,1,NULL,NULL,NULL,NULL,NULL,NULL,'6 Core / 12 Thread, 3.9 GHz - 4.4 GHz, TDP 65W, Vega 7 iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(7,'cpu-amd-r5-7600','cpu','AMD Ryzen 5 7600 Box (with Radeon Graphics)',3250000,'AM5',65,1,NULL,NULL,NULL,NULL,NULL,NULL,'6 Core / 12 Thread, 3.8 GHz - 5.1 GHz, TDP 65W, Radeon RDNA2 iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(8,'cpu-amd-r7-7800x3d','cpu','AMD Ryzen 7 7800X3D Box',6800000,'AM5',120,1,NULL,NULL,NULL,NULL,NULL,NULL,'8 Core / 16 Thread, 3D V-Cache, 4.2 GHz - 5.0 GHz, TDP 120W, Radeon iGPU',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(9,'mobo-asrock-h610m-hdv','motherboard','ASRock H610M-HDV/M.2',1100000,'LGA1700',0,0,'mATX','DDR4',NULL,NULL,NULL,NULL,'Socket LGA1700, mATX, 2x DDR4 Slot, PCIe 4.0, M.2 NVMe',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(10,'mobo-msi-pro-b760m-p-ddr4','motherboard','MSI PRO B760M-P DDR4',1650000,'LGA1700',0,0,'mATX','DDR4',NULL,NULL,NULL,NULL,'Socket LGA1700, mATX, 4x DDR4 Slot, 2x M.2 PCIe 4.0',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(11,'mobo-asus-prime-b760-plus-ddr5','motherboard','ASUS Prime B760-PLUS DDR5',2600000,'LGA1700',0,0,'ATX','DDR5',NULL,NULL,NULL,NULL,'Socket LGA1700, ATX, 4x DDR5 Slot, 3x M.2 PCIe 4.0, USB Type-C',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(12,'mobo-asrock-b760i-lightning-wifi','motherboard','ASRock B760I Lightning WiFi Mini-ITX',2950000,'LGA1700',0,0,'ITX','DDR5',NULL,NULL,NULL,NULL,'Socket LGA1700, Mini-ITX, 2x DDR5 Slot, Wi-Fi 6E, Ultra Compact',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(13,'mobo-asrock-b450m-hdv','motherboard','ASRock B450M-HDV R4.0',850000,'AM4',0,0,'mATX','DDR4',NULL,NULL,NULL,NULL,'Socket AM4, mATX, 2x DDR4 Slot, 1x Ultra M.2, Hemat Budget',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(14,'mobo-msi-b550m-pro-vdh-wifi','motherboard','MSI B550M PRO-VDH WiFi',1600000,'AM4',0,0,'mATX','DDR4',NULL,NULL,NULL,NULL,'Socket AM4, mATX, 4x DDR4 Slot, PCIe 4.0, Wi-Fi AC onboard',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(15,'mobo-asrock-b650m-hdv-m2','motherboard','ASRock B650M-HDV/M.2',2050000,'AM5',0,0,'mATX','DDR5',NULL,NULL,NULL,NULL,'Socket AM5, mATX, 2x DDR5 Slot, Blazing M.2 Gen5, VRM 8+2+1',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(16,'mobo-gigabyte-b650-aorus-elite-ax','motherboard','Gigabyte B650 AORUS ELITE AX',3850000,'AM5',0,0,'ATX','DDR5',NULL,NULL,NULL,NULL,'Socket AM5, ATX, 4x DDR5 Slot, Wi-Fi 6E, PCIe 5.0 M.2, Heavy Heatsink',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(17,'mobo-asus-rog-strix-b650i-gaming-wifi','motherboard','ASUS ROG STRIX B650E-I GAMING WIFI Mini-ITX',4950000,'AM5',0,0,'ITX','DDR5',NULL,NULL,NULL,NULL,'Socket AM5, Mini-ITX, 2x DDR5 Slot, PCIe 5.0 Ready, Wi-Fi 6E',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(18,'ram-team-elite-plus-16gb-ddr4','ram','Team Elite Plus Black 16GB (2x8GB) DDR4 3200MHz',520000,NULL,0,0,NULL,'DDR4',16,3200,NULL,NULL,'16GB Kit (2x8GB), DDR4 3200MHz, CL22, Heatspreader',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(19,'ram-corsair-vengeance-lpx-32gb-ddr4','ram','Corsair Vengeance LPX 32GB (2x16GB) DDR4 3200MHz',1120000,NULL,0,0,NULL,'DDR4',32,3200,NULL,NULL,'32GB Kit (2x16GB), DDR4 3200MHz, Low Profile Heatsink',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(20,'ram-kingston-fury-beast-16gb-ddr5','ram','Kingston FURY Beast 16GB (2x8GB) DDR5 5600MHz',980000,NULL,0,0,NULL,'DDR5',16,5600,NULL,NULL,'16GB Kit (2x8GB), DDR5 5600MHz, Intel XMP 3.0 & AMD EXPO',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(21,'ram-corsair-vengeance-32gb-ddr5-6000','ram','Corsair Vengeance 32GB (2x16GB) DDR5 6000MHz CL36',1750000,NULL,0,0,NULL,'DDR5',32,6000,NULL,NULL,'32GB Kit (2x16GB), DDR5 6000MHz, Optimal untuk AM5 / Intel 13th-14th',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(22,'gpu-none','gpu','Tanpa VGA Card Tambahan (Gunakan Grafis Internal CPU)',0,NULL,0,0,NULL,NULL,NULL,NULL,NULL,NULL,'Mengandalkan iGPU bawaan prosesor (Pastikan prosesor memiliki iGPU)',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(23,'gpu-amd-rx-6600-8gb','gpu','Sapphire Pulse AMD Radeon RX 6600 8GB GDDR6',3250000,NULL,132,0,NULL,NULL,NULL,NULL,NULL,NULL,'8GB GDDR6, 128-bit, TDP 132W, Rekomendasi Gaming 1080p Hemat Daya',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(24,'gpu-nvidia-rtx-3050-6gb','gpu','ZOTAC GAMING GeForce RTX 3050 6GB GDDR6',2650000,NULL,70,0,NULL,NULL,NULL,NULL,NULL,NULL,'6GB GDDR6, TDP 70W, Tanpa kabel power tambahan PCIe',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(25,'gpu-nvidia-rtx-4060-8gb','gpu','Colorful GeForce RTX 4060 NB DUO 8GB GDDR6',4850000,NULL,115,0,NULL,NULL,NULL,NULL,NULL,NULL,'8GB GDDR6, TDP 115W, DLSS 3 Frame Generation, Sangat Efisien',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(26,'gpu-nvidia-rtx-4070-super-12gb','gpu','ZOTAC GAMING GeForce RTX 4070 SUPER Twin Edge 12GB',10250000,NULL,220,0,NULL,NULL,NULL,NULL,NULL,NULL,'12GB GDDR6X, TDP 220W, Performa 1440p Ultra & Ray Tracing',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(27,'gpu-amd-rx-7800-xt-16gb','gpu','PowerColor Hellhound Radeon RX 7800 XT 16GB',8950000,NULL,263,0,NULL,NULL,NULL,NULL,NULL,NULL,'16GB GDDR6, 256-bit, TDP 263W, VRAM Besar untuk Rendering & 1440p',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(28,'storage-kioxia-exceria-g2-500gb','storage','Kioxia Exceria G2 500GB NVMe M.2 SSD',540000,NULL,5,0,NULL,NULL,NULL,NULL,NULL,NULL,'500GB M.2 2280 PCIe 3.0, Read up to 2,100 MB/s with DRAM',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(29,'storage-adata-legend-850-1tb','storage','ADATA Legend 850 LITE 1TB PCIe Gen4 x4 NVMe M.2',1050000,NULL,6,0,NULL,NULL,NULL,NULL,NULL,NULL,'1TB M.2 NVMe Gen4, Read up to 5,000 MB/s, Dilengkapi Heatsink Tipis',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(30,'storage-samsung-980-pro-1tb','storage','Samsung 980 PRO 1TB PCIe 4.0 NVMe M.2 SSD',1650000,NULL,7,0,NULL,NULL,NULL,NULL,NULL,NULL,'1TB M.2 NVMe Gen4 Flagship, Read up to 7,000 MB/s, DRAM Cache',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(31,'storage-lexar-ns100-512gb-sata','storage','Lexar NS100 512GB 2.5 inch SATA III SSD',430000,NULL,4,0,NULL,NULL,NULL,NULL,NULL,NULL,'512GB 2.5\" SATA III, Kecepatan hingga 550 MB/s',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(32,'psu-fsp-hv-pro-550w','psu','FSP HV PRO 550W 80+ Bronze',630000,NULL,0,0,NULL,NULL,NULL,NULL,550,NULL,'550 Watt, 80 Plus Bronze Certified, Flat Black Cable',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(33,'psu-deepcool-pk650d-650w','psu','DeepCool PK650D 650W 80+ Bronze',770000,NULL,0,0,NULL,NULL,NULL,NULL,650,NULL,'650 Watt, 80 Plus Bronze, ErP Lot 3 2014, Proteksi Lengkap OVP/SCP/OPP',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(34,'psu-corsair-cx750-750w','psu','Corsair CX750 750W 80+ Bronze',1050000,NULL,0,0,NULL,NULL,NULL,NULL,750,NULL,'750 Watt, 80 Plus Bronze, Single +12V Rail, Kipas 120mm Hening',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(35,'psu-seasonic-focus-gx750-gold','psu','Seasonic FOCUS GX-750 750W 80+ Gold Fully Modular',1850000,NULL,0,0,NULL,NULL,NULL,NULL,750,NULL,'750 Watt, 80 Plus Gold, Full Modular, Garansi Resmi 10 Tahun',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(36,'psu-msi-mag-a850gl-850w-pcie5','psu','MSI MAG A850GL PCIE5 850W 80+ Gold ATX 3.0',1890000,NULL,0,0,NULL,NULL,NULL,NULL,850,NULL,'850 Watt, 80 Plus Gold, Native 16-pin 12V-2x6 PCIe 5.0, Full Modular',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(37,'case-paradox-gaming-trinity-matx','case','Paradox Gaming Trinity (mATX / Mini-ITX)',360000,NULL,0,0,NULL,NULL,NULL,NULL,NULL,'mATX,ITX','Mendukung Motherboard mATX dan Mini-ITX, Tempered Glass samping, 2x USB 2.0 + 1x USB 3.0',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(38,'case-cube-gaming-byron-atx','case','Cube Gaming Byron Mesh Black (ATX / mATX / ITX)',450000,NULL,0,0,NULL,NULL,NULL,NULL,NULL,'ATX,mATX,ITX','Mendukung ATX, mATX, ITX, Front Mesh High Airflow, Free 3 Fan 120mm',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(39,'case-montech-air-903-base-atx','case','Montech AIR 903 BASE Black (E-ATX / ATX / mATX / ITX)',880000,NULL,0,0,NULL,NULL,NULL,NULL,NULL,'ATX,mATX,ITX','Support ATX & mATX, Clearance GPU hingga 400mm, USB Type-C Depan',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(40,'case-jonsbo-t8-plus-itx','case','Jonsbo T8 Plus Aluminium Mini-ITX Portable',990000,NULL,0,0,NULL,NULL,NULL,NULL,NULL,'ITX','Hanya mendukung Motherboard Mini-ITX (Khusus rakitan mini kompak)',0,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20');
/*!40000 ALTER TABLE `components` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_07_000001_create_components_table',1),(5,'2026_12_07_000002_create_pc_builds_table',1),(6,'2026_12_07_000003_create_build_items_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pc_builds`
--

DROP TABLE IF EXISTS `pc_builds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pc_builds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `build_name` varchar(120) NOT NULL,
  `builder_name` varchar(80) NOT NULL,
  `purpose` varchar(40) NOT NULL DEFAULT 'Gaming',
  `notes` text DEFAULT NULL,
  `total_price` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total_wattage` int(10) unsigned NOT NULL DEFAULT 0,
  `recommended_psu` int(10) unsigned NOT NULL DEFAULT 0,
  `compatibility_status` varchar(60) NOT NULL DEFAULT 'Konfigurasi Belum Lengkap',
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pc_builds_user_id_foreign` (`user_id`),
  KEY `pc_builds_purpose_index` (`purpose`),
  CONSTRAINT `pc_builds_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pc_builds`
--

LOCK TABLES `pc_builds` WRITE;
/*!40000 ALTER TABLE `pc_builds` DISABLE KEYS */;
INSERT INTO `pc_builds` VALUES (1,1,'PC-1 Esports & Casual 1080p','Dicky_208','Gaming','Rakitan efisien dan hemat daya untuk game kompetitif 1080p (Valorant, CS2, Dota 2) dengan budget ramah mahasiswa.',7750000,240,400,'100% Kompatibel',NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(2,1,'PC-2 Sweet Spot Gaming 1440p','Devano_211','Gaming','Kombinasi Intel Core i5-12400F, RTX 4060 DLSS 3, dan RAM 32GB untuk gaming 1440p ultra serta editing video.',11840000,230,350,'100% Kompatibel',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21'),(3,2,'PC-3 Flagship 4K & Creator Station','Himam_179','Editing & 3D','Konfigurasi performa tinggi Ryzen 7 7800X3D + RTX 4070 SUPER + DDR5 6000MHz untuk rendering 3D & 4K.',27030000,390,600,'100% Kompatibel',NULL,'2026-12-06 22:35:21','2026-12-06 22:35:21');
/*!40000 ALTER TABLE `pc_builds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `avatar_path` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin PayCom','admin@paycom.id',NULL,'$2y$12$zVfTvFw4djp2VAmqv/7ijeIVg9VDv1RoSHlUkBTR8f/xjbR/qh6CC','admin',NULL,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20'),(2,'Himam Perakit','user@paycom.id',NULL,'$2y$12$7LfB6VIsjo8IYnFh8X55Zup8MBGmBnIVuDORR3iHIJBSOa8Lluftu','user',NULL,NULL,'2026-12-06 22:35:20','2026-12-06 22:35:20');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'paycom_builder'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 12:54:51
