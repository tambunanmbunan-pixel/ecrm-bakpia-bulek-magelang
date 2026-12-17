-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: ecrm_bakpia_bulek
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
-- Current Database: `ecrm_bakpia_bulek`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ecrm_bakpia_bulek` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `ecrm_bakpia_bulek`;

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
  PRIMARY KEY (`key`)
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
  PRIMARY KEY (`key`)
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
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_code` varchar(50) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `category` varchar(80) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `status` enum('open','pending','diproses','selesai') NOT NULL DEFAULT 'open',
  `admin_response` text DEFAULT NULL,
  `responded_by` bigint(20) unsigned DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaints_ticket_code_unique` (`ticket_code`),
  KEY `complaints_user_id_foreign` (`user_id`),
  KEY `complaints_responded_by_foreign` (`responded_by`),
  CONSTRAINT `complaints_responded_by_foreign` FOREIGN KEY (`responded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'TKT-20261208-001',4,'Stok & Pre-Order','Info jadwal panggang kloter sore untuk Ubi Ungu','Kemarin sore ingin tambah 2 boks Ubi Ungu mendadak tapi stok di etalase sudah habis, mohon info jam panggang kloter sore.','selesai','Terima kasih Bu Sari! Kloter panggang sore kami keluar pukul 15.30 WIB. Ibu dapat melakukan pre-order H-1 lewat website agar kuota boks langsung terkunci untuk Ibu.',2,'2026-12-08 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,'TKT-20261214-002',6,'Kualitas Produk','Sudut dus kemasan penyok saat diterima kurir','Salah satu sudut dus kemasan agak penyok saat diterima dari kurir lokal, untung isi bakpianya tetap utuh dan masih hangat.','open',NULL,NULL,NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(18,'TKT-20261217-813',4,'Kualitas Produk','iyaa','hemmahoihsqihs','selesai','wokey',2,'2026-12-17 15:09:21','2026-12-17 15:03:26','2026-12-17 15:09:21');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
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
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `leads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(25) NOT NULL,
  `city` varchar(100) NOT NULL DEFAULT 'Magelang',
  `interest_notes` text DEFAULT NULL,
  `status` enum('new','contacted','converted') NOT NULL DEFAULT 'new',
  `converted_user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `leads_converted_user_id_foreign` (`converted_user_id`),
  KEY `leads_email_index` (`email`),
  KEY `leads_phone_index` (`phone`),
  CONSTRAINT `leads_converted_user_id_foreign` FOREIGN KEY (`converted_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
INSERT INTO `leads` VALUES (1,'Rudi','Hartono','Panitia Pengajian Muntilan','rudi.hartono@gmail.com','081215440988','Magelang','Tanya paket 35 boks untuk pengajian minggu depan di Muntilan.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,'Nadia','Permatasari','Borobudur Heritage Tour','nadia.tour@gmail.com','085643218765','Magelang','Rombongan wisata Candi Borobudur cari 12 boks campur.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,'Bambang','Suryanto','Dinas Pertanian Kab. Magelang','bambang.s@instansi.id','081328991102','Magelang','Panitia rapat dinas Kab. Magelang, butuh penawaran rutin snack rapat.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,'Siti','Aminah','Keluarga Besar Ibu Aminah','siti.aminah@yahoo.com','081567890123','Magelang','Rencana pre-order 25 boks Kacang Hijau untuk acara khitanan.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(5,'Agus','Setiawan','Hotel Manohara Partner','agus.setiawan@gmail.com','081226778899','Magelang','Tertarik konsinyasi atau pemesanan oleh-oleh tamu VIP mingguan.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(6,'Dewi','Lestari','Komunitas Sepeda Jogja','dewi.lestari@gmail.com','081328112233','Yogyakarta','Gowes ke Borobudur akhir pekan, mau pesan 8 boks Ubi Ungu.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(7,'Fajar','Nugroho','Jogja Overland Travel','fajar.wisata@gmail.com','085611229900','Yogyakarta','Mampir minggu pagi dari Yogyakarta bersama 15 peserta tur.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(8,'Tania','Putri','Event Organizer Sekar','tania.eo@gmail.com','082134556677','Yogyakarta','Butuh 50 boks paket kombinasi untuk seminar kampus UGM.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(9,'Hendra','Wijaya','WO Wijaya Magelang','hendra@hajatan.id','081392110445','Magelang','Sudah dikonversi menjadi Member Platinum segmen Grosir Hajatan.','converted',3,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(10,'Sari','Wulandari',NULL,'sari@pelanggan.id','081227450112','Yogyakarta','Wisatawan rutin mampir kawasan Mendut, dikonversi jadi Member Gold.','converted',4,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(11,'Bagus','Prakoso','PT Sinar Mulia Semarang','bagus.prakoso@sinarmulia.co.id','081225667788','Semarang','Bingkisan akhir tahun karyawan 40 boks kombinasi.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(12,'Maya','Kusuma','Semarang Foodies','maya.kusuma@gmail.com','085740112233','Semarang','Minat paket oleh-oleh duo untuk titip jual di Semarang.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(13,'Eko','Wahyu','Koperasi Karyawan Undip','eko.wahyu@undip.id','081390887766','Semarang','Tanya harga grosir pengiriman travel Semarang–Magelang.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(14,'Lina','Marlina',NULL,'lina.marlina@gmail.com','082244556611','Semarang','Mencari bakpia tanpa pengawet untuk oleh-oleh keluarga.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(15,'Dimas','Pratama','Kantor Akuntan Publik Semarang','dimas@wisata.id','082136778901','Semarang','Dikonversi menjadi akun pelanggan setelah kunjungan toko.','converted',6,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(16,'Ratna','Dewi','Catering Sekar Solo','ratna@hajatan.id','081229004411','Solo','Pelanggan katering acara pernikahan area Solo–Magelang.','converted',7,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(17,'Andi','Wibowo','Solo Batik Tour','andi.wibowo@solotour.id','081329445566','Solo','Rombongan bus pariwisata 45 orang rencana singgah pukul 14.00.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(18,'Yuli','Astuti','Paguyuban Arisan Laweyan','yuli.astuti@gmail.com','085628334455','Solo','Tanya pengiriman 20 boks bakpia hangat ke Solo.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(19,'Rizky','Fauzan',NULL,'rizky.fauzan@gmail.com','081904556677','Solo','Tertarik promo bundling Kacang Hijau & Ubi Ungu.','new',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(20,'Endang','Sulastri','Majelis Taklim Mertoyudan','endang.mgl@gmail.com','081399887766','Magelang','Rencana 40 boks acara syukuran bulan depan.','contacted',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38');
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_15_000002_create_products_table',1),(5,'2026_12_15_000003_create_leads_table',1),(6,'2026_12_15_000004_create_orders_table',1),(7,'2026_12_15_000005_create_order_items_table',1),(8,'2026_12_15_000006_create_point_transactions_table',1),(9,'2026_12_15_000007_create_testimonials_table',1),(10,'2026_12_15_000008_create_complaints_table',1),(11,'2026_12_15_000009_create_promos_campaigns_table',1),(12,'2026_12_17_000001_add_payment_confirmation_to_orders_table',2),(13,'2026_12_17_000002_standardize_complaint_open_status',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `unit_price` bigint(20) unsigned NOT NULL,
  `subtotal` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,12,38000,456000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,1,2,8,42000,336000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,2,1,3,38000,114000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,2,2,1,42000,42000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(5,3,1,2,38000,76000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(6,4,3,1,720000,720000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(7,5,1,2,38000,76000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(8,5,2,1,42000,42000,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(55,41,1,1,38000,38000,'2026-12-15 18:45:00','2026-12-15 18:45:00'),(56,42,1,4,38000,152000,'2026-12-15 18:45:50','2026-12-15 18:45:50'),(57,42,2,1,42000,42000,'2026-12-15 18:45:50','2026-12-15 18:45:50'),(90,68,1,2,38000,76000,'2026-12-17 15:06:18','2026-12-17 15:06:18');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(50) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(25) NOT NULL,
  `order_type` enum('online_preorder','pos_kasir') NOT NULL DEFAULT 'online_preorder',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pickup_date` date DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'QRIS',
  `payment_status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `subtotal` bigint(20) unsigned NOT NULL DEFAULT 0,
  `discount_amount` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total_amount` bigint(20) unsigned NOT NULL DEFAULT 0,
  `points_earned` int(10) unsigned NOT NULL DEFAULT 0,
  `promo_code` varchar(50) DEFAULT NULL,
  `status` enum('pending','diproses','siap_diambil','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'BBM-20261202-0101',3,'Hendra Wijaya','081392110445','online_preorder','2026-12-02 17:44:38','2026-12-04','Transfer Bank','pending',NULL,792000,79200,712800,710,NULL,'selesai','Untuk hantaran lamaran, mohon stiker ucapan acara.','2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,'BBM-20261206-0102',4,'Sari Wulandari','081227450112','online_preorder','2026-12-06 17:44:38','2026-12-07','QRIS','pending',NULL,156000,3000,153000,150,'CROSSUBI3K','selesai','Diambil pukul 15.00 sepulang dari Borobudur.','2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,'BBM-20261209-0103',5,'Ani Rahmawati','085729884120','pos_kasir','2026-12-09 17:44:38','2026-12-10','Bayar di Toko','pending',NULL,76000,0,76000,70,NULL,'selesai','Pembelian langsung di etalase Karanggawang.','2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,'BBM-20261214-0104',7,'Ratna Dewi Kusuma','081229004411','online_preorder','2026-12-14 17:44:38','2026-12-18','Transfer Bank','pending',NULL,720000,50000,670000,670,'HAJATAN50K','diproses','Pre-order katering pernikahan, jadwal panggang kloter pagi.','2026-12-15 17:44:38','2026-12-15 17:44:38'),(5,'BBM-20261215-0105',6,'Dimas Pratama','082136778901','online_preorder','2026-12-15 17:44:38','2026-12-17','QRIS','pending',NULL,118000,0,118000,110,NULL,'pending','Ambil sore sebelum pulang ke Semarang.','2026-12-15 17:44:38','2026-12-15 17:44:38'),(41,'BBM-20261216-8396',28,'Muhammad Farhan Tambunan','089527602898','online_preorder','2026-12-15 18:45:00','2026-12-17','QRIS','pending',NULL,38000,0,38000,30,NULL,'pending',NULL,'2026-12-15 18:45:00','2026-12-15 18:45:00'),(42,'BBM-20261216-2582',28,'Muhammad Farhan Tambunan','089527602898','online_preorder','2026-12-15 18:45:50','2026-12-17','QRIS','pending',NULL,194000,3000,191000,190,NULL,'pending',NULL,'2026-12-15 18:45:50','2026-12-15 18:45:50'),(68,'BBM-20261217-9126',4,'Sari Wulandari','081227450112','online_preorder','2026-12-17 15:06:18','2026-12-18','QRIS','pending',NULL,76000,0,76000,70,NULL,'selesai',NULL,'2026-12-17 15:06:18','2026-12-17 15:11:41');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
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
-- Table structure for table `point_transactions`
--

DROP TABLE IF EXISTS `point_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `point_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `type` enum('earn_register','earn_order','earn_review','redeem') NOT NULL DEFAULT 'earn_order',
  `points` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `voucher_code` varchar(50) DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `point_transactions_user_id_foreign` (`user_id`),
  KEY `point_transactions_order_id_foreign` (`order_id`),
  KEY `point_transactions_voucher_code_index` (`voucher_code`),
  CONSTRAINT `point_transactions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `point_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `point_transactions`
--

LOCK TABLES `point_transactions` WRITE;
/*!40000 ALTER TABLE `point_transactions` DISABLE KEYS */;
INSERT INTO `point_transactions` VALUES (1,4,NULL,'earn_register',20,'Bonus registrasi member baru Bakpia Bulek',NULL,'2027-06-15 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,4,2,'earn_order',150,'Poin transaksi BBM-20261206-0102 (Rp153.000)',NULL,'2027-06-15 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,4,2,'earn_review',5,'Bonus ulasan & rating pesanan BBM-20261206-0102',NULL,'2027-06-15 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,4,NULL,'redeem',-100,'Penukaran Voucher Diskon Rp5.000','VCR-5K-SARI01','2027-03-15 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(5,3,1,'earn_order',710,'Poin transaksi BBM-20261202-0101 (Rp712.800)',NULL,'2027-06-15 17:44:38','2026-12-15 17:44:38','2026-12-15 17:44:38'),(70,28,NULL,'earn_register',20,'Bonus pendaftaran member baru Bakpia Tradisional Bulek (+20 Poin)',NULL,'2027-06-15 18:44:17','2026-12-15 18:44:18','2026-12-15 18:44:18'),(71,28,41,'earn_order',30,'Poin transaksi BBM-20261216-8396 (Rp38.000)',NULL,'2027-06-15 18:45:00','2026-12-15 18:45:00','2026-12-15 18:45:00'),(72,28,42,'earn_order',190,'Poin transaksi BBM-20261216-2582 (Rp191.000)',NULL,'2027-06-15 18:45:50','2026-12-15 18:45:50','2026-12-15 18:45:50'),(111,4,68,'earn_order',70,'Poin transaksi BBM-20261217-9126 selesai',NULL,'2027-06-17 15:11:41','2026-12-17 15:11:41','2026-12-17 15:11:41');
/*!40000 ALTER TABLE `point_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `variant` enum('kacang_hijau','ubi_ungu','bundling') NOT NULL DEFAULT 'kacang_hijau',
  `description` text DEFAULT NULL,
  `composition` text DEFAULT NULL,
  `pieces_per_box` int(10) unsigned NOT NULL DEFAULT 20,
  `shelf_life` varchar(120) NOT NULL DEFAULT '4 hari suhu ruang · 7 hari kulkas',
  `price` bigint(20) unsigned NOT NULL,
  `stock_daily` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Bakpia Rasa Kacang Hijau','bakpia-rasa-kacang-hijau','kacang_hijau','Resep klasik Bulek sejak 2018. Kulit bakpia panggang tipis berlapis dengan isian kacang hijau kupas lembut, manis pas, dan aroma mentega tradisional.','Kacang hijau kupas pilihan, tepung terigu protein sedang, gula pasir murni, margarin, minyak nabati, sejumput garam.',20,'4 hari suhu ruang · 7 hari kulkas',38000,39,'images/products/bakpia_kacang_hijau_1797351194069.jpg',1,'active','2026-12-15 17:44:38','2026-12-17 15:06:18'),(2,'Bakpia Rasa Ubi Ungu','bakpia-rasa-ubi-ungu','ubi_ungu','Varian favorit wisatawan berbahan ubi ungu asli petani lereng Magelang. Warna ungu alami tanpa pemanis buatan, tekstur pulen lembut dan legit.','Ubi ungu segar lokal Magelang, tepung terigu, gula pasir, susu bubuk, margarin, minyak nabati.',20,'4 hari suhu ruang · 7 hari kulkas',42000,31,'images/products/bakpia_ubi_ungu_1797351197139.jpg',1,'active','2026-12-15 17:44:38','2026-12-15 18:45:50'),(3,'Paket Kombinasi Hajatan','paket-kombinasi-hajatan','bundling','Paket khusus pernikahan, arisan, khitanan, dan acara instansi (10 boks Kacang Hijau + 10 boks Ubi Ungu, total 400 pcs). Gratis stiker ucapan nama acara.','10 Boks Bakpia Kacang Hijau + 10 Boks Bakpia Ubi Ungu + Gratis stiker ucapan & prioritas dapur panggang pagi.',400,'4 hari suhu ruang (dipanggang hari H)',720000,10,'images/products/bakpia_paket_hajatan_1797351196500.jpg',1,'active','2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,'Paket Oleh-Oleh Duo Magelang','paket-oleh-oleh-duo-magelang','bundling','Bundling praktis berisi 2 boks Bakpia Kacang Hijau + 2 boks Bakpia Ubi Ungu (total 80 pcs) dalam tas jinjing kraft eksklusif siap bawa pulang.','2 Boks Bakpia Kacang Hijau (40 pcs) + 2 Boks Bakpia Ubi Ungu (40 pcs) + Tas Jinjing Kraft Bulek.',80,'4 hari suhu ruang · 7 hari kulkas',152000,16,'images/products/hero_bakpia_magelang_1797351194363.jpg',0,'active','2026-12-15 17:44:38','2026-12-15 17:44:38');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promos_campaigns`
--

DROP TABLE IF EXISTS `promos_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promos_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('voucher','bundling','campaign') NOT NULL DEFAULT 'voucher',
  `target_segment` varchar(50) NOT NULL DEFAULT 'all',
  `discount_type` enum('nominal','percent','free_box') NOT NULL DEFAULT 'nominal',
  `discount_value` int(10) unsigned NOT NULL DEFAULT 0,
  `min_boxes` int(10) unsigned NOT NULL DEFAULT 0,
  `valid_from` date DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `delivered_count` int(10) unsigned NOT NULL DEFAULT 0,
  `opened_count` int(10) unsigned NOT NULL DEFAULT 0,
  `clicked_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promos_campaigns_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promos_campaigns`
--

LOCK TABLES `promos_campaigns` WRITE;
/*!40000 ALTER TABLE `promos_campaigns` DISABLE KEYS */;
INSERT INTO `promos_campaigns` VALUES (1,'Bundling Cross-Selling Hemat Rp3.000','CROSSUBI3K','bundling','all','nominal',3000,4,'2026-12-01','2027-03-16','active',145,112,68,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,'Diskon 10% Member Setia Gold & Platinum','BULEK10','voucher','wisatawan','percent',10,3,'2026-11-26','2027-02-16','active',98,76,41,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,'Potongan Rp50.000 Pesanan Hajatan','HAJATAN50K','campaign','grosir_hajatan','nominal',50000,15,'2026-12-06','2027-03-16','active',64,53,29,'2026-12-15 17:44:38','2026-12-15 17:44:38');
/*!40000 ALTER TABLE `promos_campaigns` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('4NH2GZds6AEg7ESFK2wQA9JspRYCTogdNKsXvvrY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGlGNHVCV1V0emtVTEJTYlBBWllwNWRDN3hJcEpjaFY0Rk82RDdIMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797518833),('5dxHSdxnOOOzeBPq4vsDDcCT3bzj9MxMMmgMaGr0',2,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSFh2OUN1VUR3bmoxaGlwczV4ejlVR3lDSWhYY0J3QUo0V2xJaGh6QSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=',1797358960),('5lPzebVzwQut9hm72Mr3I9AgDyeSz5RyTwsgAIPf',NULL,'127.0.0.1','curl/7.79.1','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjBnbUlhcFZLV3pkY01EbFl2WXF0QmZGa0pxdTJkY0hnZk1YNlZPcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797518842),('A1VjEFr1uC9rbAGQhD7yiF2tARDG3yuVq0PDkq1K',NULL,'127.0.0.1','curl/7.79.1','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ2dGUXJFNmRKV3VoY2dOaXduV0Jrdk1rTlJhcVFEa25zMDQyeThMTiI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTI6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciB1bGFzYW4sIHBlbmdhZHVhbiwgZGFuIHBvaW4gbG95YWxpdGFzIHRlcmNhdGF0IGRpIGFrdW4gQW5kYS4iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czoxMzoiYWNjZXNzX25vdGljZSI7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3Rlc3RpbW9uaSI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3Rlc3RpbW9uaSI7fX0=',1797518843),('BsJMi2VXCZX44q1r3cO2fGbXmickalJjDriPEhQD',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY1h5VjhZS2hLekNvTktqajI5Sm5NVGF1bDVTWnluMm1JalZLNGJXSiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWsvYmFrcGlhLXJhc2Eta2FjYW5nLWhpamF1Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797357285),('CVImI67klxw06iFlapi6iiTJYKGFKZJL5TlGUsr9',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiV0ZyRExGYmxWbXF4UFJrQ3VmcHlwS3EzMWdpU1lpa21rZFdndTFVeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rZXJhbmphbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1797357286),('E5ojFh0vjSfSBnlhJaTNfDMVkPfpz6aEu2GfVnqV',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiODM5NWdMQmgzMXFOaWQwTEJwSDR1Nm1wMWJQUVg1eWg3VlZ4T1FlYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797357286),('gFhrKZVWEW0BG3Mt27u3X2jO8FwiiJiViDKQ4zqr',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVUd6TzByR2JVWFdWZzZHV0xKb1NmYXlvWnI4NnhKV0huazlZQjlPeCI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTA6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciBwZXNhbmFuLCB1bGFzYW4sIGRhbiBwb2luIGxveWFsaXRhcyB0ZXJjYXRhdCBkaSBha3VuIEFuZGEuIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6MTM6ImFjY2Vzc19ub3RpY2UiO319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2NoZWNrb3V0Ijt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaGVja291dCI7fX0=',1797518834),('GJUSp7zSKPO8OmpkcK2GFRnBaMMmZY3kbktgfS6a',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZEx6VW9WTGk1aFFYdXE1OHZqbE56VzFHMlRsTEpaTElXTFF5MEpKViI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTI6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciB1bGFzYW4sIHBlbmdhZHVhbiwgZGFuIHBvaW4gbG95YWxpdGFzIHRlcmNhdGF0IGRpIGFrdW4gQW5kYS4iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czoxMzoiYWNjZXNzX25vdGljZSI7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3BlbmdhZHVhbiI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3BlbmdhZHVhbiI7fX0=',1797518835),('hw4r12iXycuEgJuDpTyyGXI3cuXedY1MZdUClQdj',NULL,'127.0.0.1','curl/7.79.1','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWTA0a1Jub0p3Tmx5eFp6a21ubFZCaXA4RUZMRjYwOE11ZFRXdXFoaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91bGFzYW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1797518842),('Ib51ptODzsm3Qr1F6dyuLEc5mBakfHjgxjPuIs3O',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTo1OntzOjY6Il90b2tlbiI7czo0MDoieTg2djhVUU9DbUdFcVozYThWbWJRdTJwdU1nNkZaUzdoN1R6eXJyTCI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTI6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciB1bGFzYW4sIHBlbmdhZHVhbiwgZGFuIHBvaW4gbG95YWxpdGFzIHRlcmNhdGF0IGRpIGFrdW4gQW5kYS4iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czoxMzoiYWNjZXNzX25vdGljZSI7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3Rlc3RpbW9uaSI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3Rlc3RpbW9uaSI7fX0=',1797518834),('iv3m6pZuvY3iCzkPx3LJIHat7uJT9YM5ncSszaoz',NULL,'127.0.0.1','curl/7.79.1','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkV1VTZrcGxFSnA4QXlBUnhoN1JzQ2MzWVptVTdiMFhJNGg3RHVGbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYXRhbG9nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797518842),('K1JrBsjS7KkILR4qW5I5lx2IYqb3HrLM5ZMRqbIb',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNnMza2pINFFRTUJaUFhwYTN4UzZTZUZ6b3F3VlJlZGJlVjM3ZVRzaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly93ZWItY3JtLnRlc3Qvb3duZXIvZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9',1797360405),('NDTlgPOGzX806JCeXx7eRCtNCg4fmN8qGU3lZacK',NULL,'127.0.0.1','curl/7.79.1','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWUtadHlPcEdCS2ZwWVFhUUVUdFJPWmd1SUZzdjduZVZ5ZFY0RHB1MCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rZXJhbmphbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1797518843),('nO78Z560iMouHn0AT9l8pjqy6wUByJgFHcIppNnP',NULL,'127.0.0.1','curl/7.79.1','YTo1OntzOjY6Il90b2tlbiI7czo0MDoibFA4SUJXajI5YVVwZWh3ejZ4Sm5aSEkyVFg1NG42c053ZjlLSGc1TyI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTI6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciB1bGFzYW4sIHBlbmdhZHVhbiwgZGFuIHBvaW4gbG95YWxpdGFzIHRlcmNhdGF0IGRpIGFrdW4gQW5kYS4iO3M6NjoiX2ZsYXNoIjthOjI6e3M6MzoibmV3IjthOjA6e31zOjM6Im9sZCI7YToxOntpOjA7czoxMzoiYWNjZXNzX25vdGljZSI7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3BlbmdhZHVhbiI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbWVtYmVyL3BlbmdhZHVhbiI7fX0=',1797518843),('RNyueuRDLjTv9APktVffZvQc94ri7Nc6VIdkVCca',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiak1rRTVWWFMwekZpZWVZYjJsY1hhRHk2VDZwVVE2cUJEVmJaMFdWMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYXRhbG9nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797357285),('t1YEokBKjTgof27l6jeHYcMhNKSMKeCdcOv76qJx',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWFNS0NINUxiS3hjUmVObURlUWdGb09VcTJIakhZV1hxQ0lWM1BETiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797357286),('TGVPsKvvnJCpyV4n4tXyrEBzg0DVOUpBk93PKWOa',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Herd/1.30.0 Chrome/120.0.6099.291 Electron/28.2.5 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ29ZODM2d0lMYUJYTXdjSmdhanhOeTdBd3ZQSTlWVWdHWks2VUtLSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly93ZWItY3JtLnRlc3QvP2hlcmQ9cHJldmlldyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797358244),('uGhxCdKzQJumbkTgA0QOvcagIDUBoYXQgFDcG8ZM',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/160.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOGpVcjg1ODJoNzBEcExPejV3bDJIN1Z5OVBNOElmcXFNQmxoM2pJYyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tZW1iZXIvZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1797520378),('vAj7MPyghq4f2e1j4iHHtfFRYya7jsUXiJmHrmpO',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWThRR0hkeWdaWDdPUmpwaVFkT0w5THpnRkZ5NUxnUUluQmtqeHNLdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797357285),('y7Oip7zUqYnyP41kWvvgRc9Hh1kCUEdFnCCbju7M',NULL,'127.0.0.1','curl/7.79.1','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ2R6elFQc0JCWUtXMUtxWlpOZGpyRFlWdVo5c2I3MGdsa2UyaU5KdyI7czoxMzoiYWNjZXNzX25vdGljZSI7czoxMTA6IlNpbGFrYW4gbG9naW4gYXRhdSBkYWZ0YXIgYWt1biB0ZXJsZWJpaCBkYWh1bHUgYWdhciBwZXNhbmFuLCB1bGFzYW4sIGRhbiBwb2luIGxveWFsaXRhcyB0ZXJjYXRhdCBkaSBha3VuIEFuZGEuIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6MTM6ImFjY2Vzc19ub3RpY2UiO319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2NoZWNrb3V0Ijt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaGVja291dCI7fX0=',1797518843),('yqlPWxWy9nMyab5lOhVwsx8FoTO9lPJSFz4EVUuQ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHRuRjR2U2xKWkRIVEtHNlJOZjhraUl0OXBmWG5yVzhKQ0hicFNWQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYXRhbG9nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797518833),('yxyhd6VMwpCxuonKS9lRj7Ya99QgILMIOD8aKE9E',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoibmFUN0VmRDNjMzNGeG94NUdjZlJROW5NdVdqWFFlZnBlbWtweUI4YSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rZXJhbmphbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1797518834),('Z65TQD2SnrMNtZOEn7qMtJk7lILpmxtxMOB0gZqY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.22000.282','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjhBZGxyUnF3cjViN0hHM21EbVFYdXhySUZhVHpMZ2tmNzJLY1pjeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91bGFzYW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1797518834);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `testimonials_user_id_foreign` (`user_id`),
  KEY `testimonials_order_id_foreign` (`order_id`),
  CONSTRAINT `testimonials_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `testimonials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,3,1,5,'Pesan 20 boks untuk acara lamaran, pagi hari sudah hangat keluar dari oven dan semua tamu memuji isian kacang hijaunya yang lembut dan tidak bikin enek.',1,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,4,2,5,'Awalnya cuma mau beli Kacang Hijau, lalu coba penawaran tambah Ubi Ungu diskon Rp3.000. Ternyata ubi ungunya pulen banget, anak-anak suka!',1,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,5,3,5,'Sudah langganan sejak 2020. Sekarang lebih enak karena stok harian bisa dicek langsung di web sebelum mampir ke Dusun Karanggawang.',1,'2026-12-15 17:44:38','2026-12-15 17:44:38');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelanggan','admin','owner') NOT NULL DEFAULT 'pelanggan',
  `segment` enum('grosir_hajatan','wisatawan','retail_lokal') NOT NULL DEFAULT 'retail_lokal',
  `level_member` enum('silver','gold','platinum') NOT NULL DEFAULT 'silver',
  `points` int(10) unsigned NOT NULL DEFAULT 0,
  `points_expired_at` timestamp NULL DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ibu Hartini (Owner / Bulek)','owner@bakpiabulek.id','081126508899',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','owner','retail_lokal','platinum',0,'2027-12-15 17:44:38','Dusun Karanggawang, Kec. Mungkid, Kabupaten Magelang, Jawa Tengah',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(2,'Rina Kusuma (Admin & Kasir)','admin@bakpiabulek.id','081126508800',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','admin','retail_lokal','platinum',0,'2027-12-15 17:44:38','Dusun Karanggawang, Kec. Mungkid, Kabupaten Magelang, Jawa Tengah',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(3,'Hendra Wijaya','hendra@hajatan.id','081392110445',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','pelanggan','grosir_hajatan','platinum',920,'2027-06-15 17:44:38','Jl. Ahmad Yani No. 48, Kota Magelang',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(4,'Sari Wulandari','sari@pelanggan.id','081227450112',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','pelanggan','wisatawan','gold',410,'2027-06-17 15:11:41','Jl. Kaliurang KM 6, Sleman, Yogyakarta',NULL,'2026-12-15 17:44:38','2026-12-17 15:11:41'),(5,'Ani Rahmawati','ani@magelang.id','085729884120',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','pelanggan','retail_lokal','silver',135,'2027-05-15 17:44:38','Perum Bumirejo Blok C-12, Mungkid, Magelang',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(6,'Dimas Pratama','dimas@wisata.id','082136778901',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','pelanggan','wisatawan','silver',85,'2027-06-15 17:44:38','Jl. Pandanaran No. 102, Semarang Tengah',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(7,'Ratna Dewi Kusuma','ratna@hajatan.id','081229004411',NULL,'$2y$12$upxouO5RVbB1g1BORji8..O/Y6aHY0kNPjVzGah4MrfzPB2t74a1a','pelanggan','grosir_hajatan','gold',450,'2027-06-15 17:44:38','Jl. Slamet Riyadi No. 215, Laweyan, Solo',NULL,'2026-12-15 17:44:38','2026-12-15 17:44:38'),(28,'Muhammad Farhan Tambunan','farhan@pelanggan.id','089527602898',NULL,'$2y$12$UMztQcVUKnij4te2k0QKUu0E0XXjBDueuYVtcRwNB2IY51ZKrkWqK','pelanggan','retail_lokal','silver',240,'2027-06-15 18:45:50',NULL,NULL,'2026-12-15 18:44:18','2026-12-15 18:45:50');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ecrm_bakpia_bulek'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 22:18:15
