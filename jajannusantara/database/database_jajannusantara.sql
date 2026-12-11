-- ==========================================================
-- Database Toko Jajan Nusantara (1 toko; user: admin + pembeli B2C + pembeli bisnis B2B)
-- Cara: phpMyAdmin > pilih database kamu > tab Import > pilih file ini > Go
-- Akun: admin@jajan.id/admin123 | pembeli@jajan.id/pembeli123 | bisnis@jajan.id/bisnis123
-- (setelah online, ganti kata sandi lewat menu Profil)
-- ==========================================================
SET NAMES utf8mb4;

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
DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL DEFAULT 0,
  `qty` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `upv` (`user_id`,`product_id`,`variant_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `variant_id` int(11) NOT NULL DEFAULT 0,
  `nama` varchar(150) NOT NULL,
  `varian` varchar(80) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
DROP TABLE IF EXISTS `order_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `ket` varchar(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_log_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `order_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_log` ENABLE KEYS */;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `ongkir` int(11) NOT NULL DEFAULT 0,
  `diskon` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'Menunggu Pembayaran',
  `pay_status` varchar(20) NOT NULL DEFAULT 'Belum Dibayar',
  `kurir` varchar(30) DEFAULT NULL,
  `bayar` varchar(40) DEFAULT NULL,
  `va` varchar(40) DEFAULT NULL,
  `resi` varchar(40) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `jenis` varchar(3) NOT NULL DEFAULT 'B2C',
  `usaha` varchar(100) DEFAULT NULL,
  `penerima` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `seller_id` (`seller_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `harga` int(11) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL,
  `emoji` varchar(8) DEFAULT '?',
  `terjual` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `seller_id` (`seller_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,'Dodol Garut Rasa Durian 500g',32000,'Manis',150,'Dodol kenyal manis beraroma durian asli. Tahan 3 bulan.',NULL,'🍬',2100,'2026-12-06 11:15:41'),
(2,1,'Lapis Legit Original 20x10',55000,'Kue Basah',55,'Lapis legit 18 lapis, mentega asli dan rempah pilihan.',NULL,'🍰',530,'2026-12-06 11:15:41'),
(3,1,'Bakpia Pathok Kacang Hijau (isi 20)',38000,'Kue Basah',175,'Bakpia khas Jogja dengan isian lembut.',NULL,'🥠',1900,'2026-12-06 11:15:41'),
(4,1,'Keripik Tempe Sagu 250g',22000,'Gurih',170,'Keripik tempe tipis renyah, tanpa pengawet.',NULL,'🍘',1240,'2026-12-06 11:15:41'),
(5,1,'Keripik Singkong Balado 200g',18000,'Gurih',210,'Singkong goreng renyah dengan bumbu balado pedas manis.',NULL,'🌶️',3400,'2026-12-06 11:15:41'),
(6,1,'Apel Malang Kering 150g',28000,'Manis',65,'Camilan apel Malang kering, manis alami.',NULL,'🍎',420,'2026-12-06 11:15:41'),
(7,1,'Bika Ambon Pandan',48000,'Kue Basah',55,'Bika ambon bertekstur sarang lebah, wangi pandan.',NULL,'🥮',870,'2026-12-06 11:15:41'),
(8,1,'Nastar Premium 500g (toples)',48000,'Kue Kering',75,'Nastar selai nanas, lumer di mulut.',NULL,'🥧',760,'2026-12-06 11:15:41'),
(9,1,'Emping Melinjo Pedas Manis 250g',40000,'Gurih',125,'Emping garing dengan bumbu pedas manis khas Cirebon.',NULL,'🥜',760,'2026-12-06 11:15:41'),
(10,1,'Getuk Lindri Warna Warni',25000,'Manis',35,'Getuk lembut tiga warna dengan parutan kelapa.',NULL,'🍡',420,'2026-12-06 11:15:41'),
(11,1,'Basreng Pedas Daun Jeruk',15000,'Pedas',135,'Baso goreng renyah dengan bumbu pedas daun jeruk yang bikin nagih.',NULL,'🔥',2650,'2026-12-06 11:15:41'),
(12,1,'Seblak Kering Pedas Level',14000,'Pedas',130,'Kerupuk seblak kering bumbu cikur, pedasnya nampol.',NULL,'🌶️',1880,'2026-12-06 11:15:41'),
(13,1,'Cireng Isi Ayam Geprek',28000,'Asinan Pedas',65,'Cireng isi ayam suwir sambal geprek, frozen siap goreng.',NULL,'🥟',1420,'2026-12-06 11:15:41'),
(14,1,'Asinan Bogor Sayur Kuah Pedas',22000,'Asinan Pedas',45,'Asinan sayur segar dengan kuah cuka pedas khas Bogor.',NULL,'🥗',640,'2026-12-06 11:15:41'),
(15,1,'Kunyit Asam Segar Botol',12000,'Asam-Segar',125,'Jamu kunyit asam tanpa pengawet, asam segar menyehatkan.',NULL,'🥤',1150,'2026-12-06 11:15:41'),
(16,1,'Manisan Belimbing Wuluh',16000,'Asam-Segar',65,'Belimbing wuluh asam segar, cocok untuk camilan.',NULL,'🍋',380,'2026-12-06 11:15:41'),
(17,1,'Wedang Jahe Instan Rempah',18000,'Hangat Berempah',150,'Minuman jahe rempah hangat: jahe, serai, kayu manis, cengkeh.',NULL,'☕',1730,'2026-12-06 11:15:41'),
(18,1,'Bandrek Susu Serbuk',20000,'Hangat Berempah',80,'Bandrek khas Sunda dengan susu, hangatkan badan di malam hari.',NULL,'🫖',910,'2026-12-06 11:15:41'),
(19,1,'Rujak Buah Bumbu Kacang Pedas',18000,'Asam-Manis-Pedas',70,'Rujak buah serut dengan bumbu kacang gula merah, asam manis pedas.',NULL,'🍍',1260,'2026-12-06 11:15:41'),
(20,1,'Manisan Mangga Pedas Nano-Nano',20000,'Asam-Manis-Pedas',75,'Mangga muda dengan bumbu asam, manis, dan pedas.',NULL,'🥭',1570,'2026-12-06 11:15:41'),
(21,1,'Kerupuk Kulit Krispi Balado',17000,'Krispi/Renyah',120,'Kerupuk kulit garing dengan bumbu balado.',NULL,'🍟',2240,'2026-12-06 11:15:41'),
(22,1,'Rengginang Ketan Wijen',20000,'Krispi/Renyah',80,'Rengginang ketan renyah bertabur wijen.',NULL,'🍘',690,'2026-12-06 11:15:41'),
(23,1,'Brownies Lumer Cokelat Belgia',35000,'Lumer/Meleleh',90,'Brownies fudgy dengan cokelat yang lumer di tengah.',NULL,'🍫',2890,'2026-12-06 11:15:41'),
(24,1,'Molen Pisang Cokelat Keju',30000,'Lumer/Meleleh',65,'Molen renyah isi pisang, cokelat, dan keju yang meleleh.',NULL,'🥐',1330,'2026-12-06 11:15:41'),
(25,1,'Cilok Bumbu Kacang Kenyal',18000,'Kenyal/Aci',95,'Cilok aci kenyal dengan bumbu kacang pedas gurih.',NULL,'🍡',1980,'2026-12-06 11:15:41'),
(26,1,'Cenil Warna-Warni Gula Kelapa',14000,'Kenyal/Aci',65,'Cenil kenyal manis dengan taburan kelapa dan gula merah.',NULL,'🍬',540,'2026-12-06 11:15:41'),
(27,1,'Es Cendol Dawet Botol',13000,'Dingin/Menyegarkan',120,'Cendol santan gula aren siap minum, paling nikmat disajikan dingin.',NULL,'🥤',1640,'2026-12-06 11:15:41'),
(28,1,'Es Teler Cup Segar',15000,'Dingin/Menyegarkan',80,'Es teler alpukat, nangka, dan kelapa muda dengan susu.',NULL,'🍧',1020,'2026-12-06 11:15:41'),
(29,1,'Bakso Aci Kuah Pedas Instan',16000,'Berkuah',140,'Bakso aci kenyal dengan kuah pedas gurih, tinggal seduh.',NULL,'🍜',2310,'2026-12-06 11:15:41'),
(30,1,'Soto Ayam Bumbu Instan',15000,'Berkuah',80,'Bumbu soto ayam lengkap dengan bawang goreng dan koya.',NULL,'🍲',880,'2026-12-06 11:15:41'),
(31,1,'Bakwan Sayur Frozen Crispy',24000,'Gorengan',75,'Bakwan sayur frozen, tinggal goreng, garing di luar lembut di dalam.',NULL,'🧆',1450,'2026-12-06 11:15:41'),
(32,1,'Tahu Walik Isi Ayam',26000,'Gorengan',65,'Tahu walik isi ayam bumbu, digoreng garing.',NULL,'🍢',970,'2026-12-06 11:15:41'),
(33,1,'Bolu Kukus Mekar Pelangi',22000,'Kukus/Panggang',85,'Bolu kukus mekar lembut warna-warni, tanpa pengawet.',NULL,'🧁',1790,'2026-12-06 11:15:41'),
(34,1,'Lemper Ayam Bakar',20000,'Kukus/Panggang',70,'Lemper ketan isi ayam suwir, dibakar dengan daun pisang.',NULL,'🥟',1090,'2026-12-06 11:15:41');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(80) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `komentar` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pu` (`product_id`,`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,1,NULL,'s*i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-10 18:15:41'),
(2,1,NULL,'p***i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-03 18:15:41'),
(3,1,NULL,'h****a',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-10-26 18:15:41'),
(4,1,NULL,'p***i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-19 18:15:41'),
(5,1,NULL,'d**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-13 18:15:41'),
(6,1,NULL,'n*****i',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-25 18:15:41'),
(7,2,NULL,'p***i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-19 18:15:41'),
(8,2,NULL,'f***r',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-29 18:15:41'),
(9,2,NULL,'p***i',3,'Rasanya biasa saja, tapi packing aman.','2026-10-14 18:15:41'),
(10,3,NULL,'a**s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-08 18:15:41'),
(11,3,NULL,'h****a',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-13 18:15:41'),
(12,3,NULL,'r***y',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-25 18:15:41'),
(13,3,NULL,'a**s',3,'Rasanya biasa saja, tapi packing aman.','2026-11-23 18:15:41'),
(14,3,NULL,'b**i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-23 18:15:41'),
(15,4,NULL,'r***y',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-11 18:15:41'),
(16,4,NULL,'r***y',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-10-13 18:15:41'),
(17,4,NULL,'p***i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-10-27 18:15:41'),
(18,4,NULL,'l***s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-10 18:15:41'),
(19,4,NULL,'r**a',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-21 18:15:41'),
(20,5,NULL,'m**a',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-12 18:15:41'),
(21,5,NULL,'h****a',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-26 18:15:41'),
(22,5,NULL,'a**s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-01 18:15:41'),
(23,5,NULL,'d**i',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-19 18:15:41'),
(24,6,NULL,'l***s',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-02 18:15:41'),
(25,6,NULL,'b**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-07 18:15:41'),
(26,6,NULL,'r**a',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-29 18:15:41'),
(27,7,NULL,'d**i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-12 18:15:41'),
(28,7,NULL,'s*i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-10 18:15:41'),
(29,7,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-22 18:15:41'),
(30,7,NULL,'b**i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-10 18:15:41'),
(31,8,NULL,'d**i',3,'Rasanya biasa saja, tapi packing aman.','2026-10-10 18:15:41'),
(32,8,NULL,'l***s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-21 18:15:41'),
(33,8,NULL,'d**i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-10-26 18:15:41'),
(34,8,NULL,'d**i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-01 18:15:41'),
(35,8,NULL,'d**i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-17 18:15:41'),
(36,8,NULL,'h****a',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-12-03 18:15:41'),
(37,9,NULL,'p***i',3,'Rasanya biasa saja, tapi packing aman.','2026-11-22 18:15:41'),
(38,9,NULL,'l***s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-27 18:15:41'),
(39,9,NULL,'l***s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-26 18:15:41'),
(40,9,NULL,'b**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-14 18:15:41'),
(41,10,NULL,'m**a',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-19 18:15:41'),
(42,10,NULL,'a**s',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-21 18:15:41'),
(43,10,NULL,'r***y',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-03 18:15:41'),
(44,10,NULL,'l***s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-13 18:15:41'),
(45,10,NULL,'l***s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-15 18:15:41'),
(46,10,NULL,'a**s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-28 18:15:41'),
(47,11,NULL,'l***s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-06 18:15:41'),
(48,11,NULL,'n*****i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-07 18:15:41'),
(49,11,NULL,'l***s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-23 18:15:41'),
(50,12,NULL,'h****a',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-12-01 18:15:41'),
(51,12,NULL,'r**a',3,'Rasanya biasa saja, tapi packing aman.','2026-11-18 18:15:41'),
(52,12,NULL,'l***s',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-11 18:15:41'),
(53,12,NULL,'p***i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-16 18:15:41'),
(54,12,NULL,'f***r',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-28 18:15:41'),
(55,13,NULL,'m**a',3,'Rasanya biasa saja, tapi packing aman.','2026-11-04 18:15:41'),
(56,13,NULL,'d**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-20 18:15:41'),
(57,13,NULL,'h****a',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-22 18:15:41'),
(58,13,NULL,'r***y',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-12-04 18:15:41'),
(59,13,NULL,'r**a',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-06 18:15:41'),
(60,14,NULL,'l***s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-25 18:15:41'),
(61,14,NULL,'f***r',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-07 18:15:41'),
(62,14,NULL,'r***y',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-17 18:15:41'),
(63,14,NULL,'l***s',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-07 18:15:41'),
(64,15,NULL,'p***i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-25 18:15:41'),
(65,15,NULL,'a**i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-16 18:15:41'),
(66,15,NULL,'d**i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-10-19 18:15:41'),
(67,16,NULL,'h****a',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-26 18:15:41'),
(68,16,NULL,'r***y',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-10-22 18:15:41'),
(69,16,NULL,'r***y',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-24 18:15:41'),
(70,16,NULL,'s*i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-22 18:15:41'),
(71,16,NULL,'r**a',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-21 18:15:41'),
(72,16,NULL,'l***s',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-05 18:15:41'),
(73,17,NULL,'f***r',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-07 18:15:41'),
(74,17,NULL,'m**a',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-12-04 18:15:41'),
(75,17,NULL,'m**a',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-23 18:15:41'),
(76,18,NULL,'a**i',3,'Rasanya biasa saja, tapi packing aman.','2026-10-18 18:15:41'),
(77,18,NULL,'r***y',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-20 18:15:41'),
(78,18,NULL,'n*****i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-10-19 18:15:41'),
(79,18,NULL,'a**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-14 18:15:41'),
(80,18,NULL,'f***r',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-31 18:15:41'),
(81,18,NULL,'m**a',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-12 18:15:41'),
(82,19,NULL,'a**s',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-10-12 18:15:41'),
(83,19,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-03 18:15:41'),
(84,19,NULL,'l***s',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-12 18:15:41'),
(85,19,NULL,'a**s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-21 18:15:41'),
(86,19,NULL,'d**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-11 18:15:41'),
(87,20,NULL,'r***y',3,'Rasanya biasa saja, tapi packing aman.','2026-11-24 18:15:41'),
(88,20,NULL,'f***r',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-24 18:15:41'),
(89,20,NULL,'r**a',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-01 18:15:41'),
(90,21,NULL,'a**i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-10-18 18:15:41'),
(91,21,NULL,'a**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-26 18:15:41'),
(92,21,NULL,'f***r',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-23 18:15:41'),
(93,21,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-14 18:15:41'),
(94,21,NULL,'p***i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-27 18:15:41'),
(95,22,NULL,'l***s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-12 18:15:41'),
(96,22,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-10-11 18:15:41'),
(97,22,NULL,'l***s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-02 18:15:41'),
(98,22,NULL,'b**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-04 18:15:41'),
(99,23,NULL,'p***i',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-11 18:15:41'),
(100,23,NULL,'n*****i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-22 18:15:41'),
(101,23,NULL,'p***i',3,'Rasanya biasa saja, tapi packing aman.','2026-11-08 18:15:41'),
(102,24,NULL,'b**i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-08 18:15:41'),
(103,24,NULL,'n*****i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-10 18:15:41'),
(104,24,NULL,'a**i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-07 18:15:41'),
(105,24,NULL,'r**a',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-17 18:15:41'),
(106,24,NULL,'s*i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-12 18:15:41'),
(107,25,NULL,'p***i',3,'Rasanya biasa saja, tapi packing aman.','2026-10-18 18:15:41'),
(108,25,NULL,'m**a',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-05 18:15:41'),
(109,25,NULL,'f***r',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-26 18:15:41'),
(110,25,NULL,'a**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-16 18:15:41'),
(111,25,NULL,'h****a',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-29 18:15:41'),
(112,26,NULL,'l***s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-13 18:15:41'),
(113,26,NULL,'r**a',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-27 18:15:41'),
(114,26,NULL,'r**a',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-11-03 18:15:41'),
(115,26,NULL,'n*****i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-29 18:15:41'),
(116,27,NULL,'n*****i',5,'Rasanya mantap, tidak mengecewakan. Recommended seller!','2026-10-18 18:15:41'),
(117,27,NULL,'n*****i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-19 18:15:41'),
(118,27,NULL,'f***r',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-27 18:15:41'),
(119,28,NULL,'p***i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-30 18:15:41'),
(120,28,NULL,'h****a',3,'Rasanya biasa saja, tapi packing aman.','2026-11-06 18:15:41'),
(121,28,NULL,'n*****i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-19 18:15:41'),
(122,29,NULL,'a**s',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-29 18:15:41'),
(123,29,NULL,'r***y',3,'Rasanya biasa saja, tapi packing aman.','2026-11-26 18:15:41'),
(124,29,NULL,'s*i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-31 18:15:41'),
(125,30,NULL,'b**i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-11-08 18:15:41'),
(126,30,NULL,'r**a',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-10-30 18:15:41'),
(127,30,NULL,'s*i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-12 18:15:41'),
(128,30,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-12-03 18:15:41'),
(129,30,NULL,'d**i',4,'Enak, cuma pengirimannya agak lama. Overall puas.','2026-11-14 18:15:41'),
(130,31,NULL,'p***i',4,'Lumayan enak untuk harganya, sesuai ekspektasi.','2026-10-31 18:15:41'),
(131,31,NULL,'f***r',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-09 18:15:41'),
(132,31,NULL,'f***r',3,'Rasanya biasa saja, tapi packing aman.','2026-10-09 18:15:41'),
(133,32,NULL,'s*i',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-15 18:15:41'),
(134,32,NULL,'n*****i',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-10-21 18:15:41'),
(135,32,NULL,'r**a',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-12-03 18:15:41'),
(136,33,NULL,'a**s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-01 18:15:41'),
(137,33,NULL,'l***s',4,'Rasa oke, kemasan bagus. Lain kali coba varian lain.','2026-11-30 18:15:41'),
(138,33,NULL,'b**i',5,'Packing rapi dan aman, pengiriman cepat. Pasti repeat order.','2026-11-27 18:15:41'),
(139,34,NULL,'a**i',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-11-14 18:15:41'),
(140,34,NULL,'a**s',5,'Enak banget, rasanya otentik dan bumbunya pas!','2026-10-14 18:15:41'),
(141,34,NULL,'r***y',5,'Porsinya pas, sesuai deskripsi. Keluarga suka semua.','2026-11-10 18:15:41');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pembeli','admin') NOT NULL DEFAULT 'pembeli',
  `tipe_akun` enum('konsumen','bisnis') NOT NULL DEFAULT 'konsumen',
  `nama_usaha` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin Jajan Nusantara','admin@jajan.id','$2y$10$aZS20T7edX8oS/67IXlls.w4dK4W3Pp4CHkjfAG56nieVyPnKMeCG','admin','konsumen',NULL,NULL,NULL,'2026-12-06 11:15:41'),
(2,'Siti Pembeli','pembeli@jajan.id','$2y$10$c5G2ahSoDcH21EZf4ndQR.p9.MJITw/lkwQ4MrjCrnSX941DZv0dO','pembeli','konsumen',NULL,'Jl. Merdeka No. 10, Bandung','081234567890','2026-12-06 11:15:41'),
(3,'Bu Tini','bisnis@jajan.id','$2y$10$kXgLlVO.mSED20nmMr6JCeKyy67mOGwjq1o/UwzOxO/XS83Vw928C','pembeli','bisnis','Warung Oleh-Oleh Bu Tini','Jl. Pasar Baru No. 5, Bandung','081200001111','2026-12-06 11:15:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
DROP TABLE IF EXISTS `variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `variants` DISABLE KEYS */;
INSERT INTO `variants` VALUES
(1,1,'Rasa Durian',35000,60),
(2,1,'Rasa Original',32000,50),
(3,1,'Rasa Nangka',33000,40),
(4,2,'Ukuran 10x10',55000,20),
(5,2,'Ukuran 20x10',95000,25),
(6,2,'Ukuran 20x20',170000,10),
(7,3,'Kacang Hijau',38000,80),
(8,3,'Keju',42000,50),
(9,3,'Cokelat',42000,45),
(10,4,'Original',22000,70),
(11,4,'Pedas',23000,60),
(12,4,'Daun Jeruk',24000,40),
(13,5,'Level 1',18000,90),
(14,5,'Level 3',18000,70),
(15,5,'Level 5',19000,50),
(16,6,'Isi 150g',28000,40),
(17,6,'Isi 300g',52000,25),
(18,7,'Kecil',48000,35),
(19,7,'Besar',85000,20),
(20,8,'Toples 250g',48000,30),
(21,8,'Toples 500g',85000,30),
(22,8,'Toples 1kg',160000,15),
(23,9,'Pedas Manis',42000,55),
(24,9,'Original Asin',40000,40),
(25,9,'Balado',43000,30),
(26,10,'Isi 10',25000,20),
(27,10,'Isi 20',47000,15),
(28,11,'100g',15000,60),
(29,11,'250g',32000,45),
(30,11,'500g',58000,30),
(31,12,'Level 3 100g',14000,50),
(32,12,'Level 5 100g',14000,50),
(33,12,'Level 5 250g',32000,30),
(34,13,'Isi 10',28000,40),
(35,13,'Isi 20',52000,25),
(36,14,'Porsi 1 orang',22000,30),
(37,14,'Porsi keluarga',58000,15),
(38,15,'250ml',12000,60),
(39,15,'500ml',22000,40),
(40,15,'1 Liter',40000,25),
(41,16,'Isi 150g',16000,40),
(42,16,'Isi 300g',29000,25),
(43,17,'Box isi 5',18000,70),
(44,17,'Box isi 10',34000,50),
(45,17,'Box isi 20',64000,30),
(46,18,'Sachet isi 5',20000,50),
(47,18,'Sachet isi 10',38000,30),
(48,19,'Small 300g',18000,40),
(49,19,'Large 600g',32000,30),
(50,20,'Isi 250g',20000,45),
(51,20,'Isi 500g',36000,30),
(52,21,'Kecil 100g',17000,60),
(53,21,'Sedang 250g',38000,40),
(54,21,'Besar 500g',70000,20),
(55,22,'Isi 10',20000,50),
(56,22,'Isi 25',45000,30),
(57,23,'Small 10x10',35000,40),
(58,23,'Medium 15x15',65000,30),
(59,23,'Large 20x20',110000,20),
(60,24,'Isi 6',30000,40),
(61,24,'Isi 12',56000,25),
(62,25,'Isi 20',18000,60),
(63,25,'Isi 40',34000,35),
(64,26,'Porsi kecil',14000,40),
(65,26,'Porsi besar',26000,25),
(66,27,'250ml',13000,60),
(67,27,'500ml',24000,40),
(68,27,'1 Liter',44000,20),
(69,28,'Cup Reguler',15000,50),
(70,28,'Cup Jumbo',24000,30),
(71,29,'Original',16000,60),
(72,29,'Level Pedas',17000,50),
(73,29,'Paket 3 Pcs',46000,30),
(74,30,'Isi 2 Porsi',15000,50),
(75,30,'Isi 6 Porsi',40000,30),
(76,31,'Isi 10',24000,45),
(77,31,'Isi 20',44000,30),
(78,32,'Isi 10',26000,40),
(79,32,'Isi 20',48000,25),
(80,33,'Isi 6',22000,50),
(81,33,'Isi 12',40000,35),
(82,34,'Isi 5',20000,40),
(83,34,'Isi 10',38000,30);
/*!40000 ALTER TABLE `variants` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

