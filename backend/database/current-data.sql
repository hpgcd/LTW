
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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$Qi5Y8S14QbL7an77bSQJVu6hQLbiGYmii2SOd1k5HArKmjqqT3t9e','Quản trị hệ thống','admin',1),(2,'quanly','$2y$10$uLCEi.8poWEppIII1nC0YuOAaGJhzRMJd4e3QT0t4G/62CGu6uTni','Ban quản lý hồ sơ','admin',1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vehicles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `license_plate` varchar(20) NOT NULL,
  `vehicle_type` enum('car','motorcycle','other') NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `license_plate` (`license_plate`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,'30A12345','car','Toyota','Trắng'),(2,'59B167890','motorcycle','Honda','Đen'),(3,'51H67890','car','Ford','Xanh'),(4,'29C34567','car','Hyundai','Bạc'),(5,'43A45678','car','Mazda','Đỏ'),(6,'29B123456','motorcycle','Yamaha','Trắng'),(7,'60A56789','car','Kia','Xám'),(8,'36B198765','motorcycle','Honda','Đỏ'),(9,'15A23456','car','VinFast','Trắng'),(10,'92A34567','car','Suzuki','Xanh'),(11,'65B145678','motorcycle','SYM','Đen'),(12,'88M112345','other','Xe điện','Trắng');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `violation_evidence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `violation_evidence` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `violation_id` int(10) unsigned NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_evidence_violation` (`violation_id`),
  CONSTRAINT `fk_evidence_violation` FOREIGN KEY (`violation_id`) REFERENCES `violations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `violation_evidence` WRITE;
/*!40000 ALTER TABLE `violation_evidence` DISABLE KEYS */;
INSERT INTO `violation_evidence` VALUES (1,1,'demo-evidence-1.svg','2026-10-30 10:59:10'),(2,2,'demo-evidence-2.svg','2026-10-30 10:59:10'),(3,3,'demo-evidence-3.svg','2026-10-30 10:59:10'),(4,4,'demo-evidence-4.svg','2026-10-30 10:59:10'),(5,5,'demo-evidence-5.svg','2026-10-30 10:59:10'),(6,6,'demo-evidence-6.svg','2026-10-30 10:59:10'),(7,7,'demo-evidence-7.svg','2026-10-30 10:59:10'),(8,8,'demo-evidence-8.svg','2026-10-30 10:59:10');
/*!40000 ALTER TABLE `violation_evidence` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `violation_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `violation_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `reference_fine` decimal(12,0) NOT NULL CHECK (`reference_fine` >= 0),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `violation_types` WRITE;
/*!40000 ALTER TABLE `violation_types` DISABLE KEYS */;
INSERT INTO `violation_types` VALUES (1,'VP001','Không chấp hành tín hiệu đèn giao thông','Tình huống minh họa: phương tiện đi qua giao lộ khi tín hiệu không cho phép.',800000),(2,'VP002','Dừng, đỗ không đúng vị trí','Tình huống minh họa: phương tiện dừng hoặc đỗ tại vị trí có biển cấm.',400000),(3,'VP003','Đi không đúng làn đường','Tình huống minh họa: phương tiện di chuyển sai làn đường quy định.',600000),(4,'VP004','Vượt quá tốc độ quy định','Tình huống minh họa về vi phạm tốc độ. Mức tiền chỉ là dữ liệu mẫu.',1000000),(5,'VP005','Không đội mũ bảo hiểm','Tình huống minh họa với phương tiện xe máy, xe điện.',300000),(6,'VP006','Đi ngược chiều','Tình huống minh họa: phương tiện di chuyển ngược chiều tuyến đường.',1200000);
/*!40000 ALTER TABLE `violation_types` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `violations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `violations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(10) unsigned NOT NULL,
  `violation_type_id` int(10) unsigned NOT NULL,
  `created_by` int(10) unsigned NOT NULL,
  `occurred_at` datetime NOT NULL,
  `location` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `fine_amount` decimal(12,0) NOT NULL CHECK (`fine_amount` >= 0),
  `status` enum('pending','processed') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_occurred` (`occurred_at`),
  KEY `idx_status_date` (`status`,`occurred_at`),
  KEY `fk_violation_vehicle` (`vehicle_id`),
  KEY `fk_violation_type` (`violation_type_id`),
  KEY `fk_violation_creator` (`created_by`),
  CONSTRAINT `fk_violation_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_violation_type` FOREIGN KEY (`violation_type_id`) REFERENCES `violation_types` (`id`),
  CONSTRAINT `fk_violation_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`latitude` is null and `longitude` is null or `latitude` is not null and `longitude` is not null and `latitude` between -90 and 90 and `longitude` between -180 and 180)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `violations` WRITE;
/*!40000 ALTER TABLE `violations` DISABLE KEYS */;
INSERT INTO `violations` VALUES (1,1,1,1,'2026-10-29 08:00:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-10-29 10:00:00'),(2,2,2,2,'2026-10-25 09:07:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-10-25 11:07:00'),(3,3,3,1,'2026-10-21 10:14:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-10-21 12:14:00'),(4,4,4,2,'2026-10-17 11:21:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-10-17 13:21:00'),(5,5,2,1,'2026-10-13 12:28:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-10-13 14:28:00'),(6,6,6,2,'2026-10-09 13:35:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-10-09 15:35:00'),(7,7,1,1,'2026-10-05 14:42:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-10-05 16:42:00'),(8,8,2,2,'2026-10-01 15:49:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-10-01 17:49:00'),(9,9,3,1,'2026-09-27 16:56:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-09-27 18:56:00'),(10,10,4,2,'2026-09-23 08:03:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-09-23 10:03:00'),(11,1,2,1,'2026-09-19 09:10:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-09-19 11:10:00'),(12,2,6,2,'2026-09-15 10:17:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-09-15 12:17:00'),(13,3,1,1,'2026-09-11 11:24:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-09-11 13:24:00'),(14,4,2,2,'2026-09-07 12:31:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-09-07 14:31:00'),(15,5,3,1,'2026-09-03 13:38:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-09-03 15:38:00'),(16,6,4,2,'2026-08-30 14:45:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-08-30 16:45:00'),(17,7,2,1,'2026-08-26 15:52:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-08-26 17:52:00'),(18,8,6,2,'2026-08-22 16:59:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-08-22 18:59:00'),(19,9,1,1,'2026-08-18 08:06:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-08-18 10:06:00'),(20,10,2,2,'2026-08-14 09:13:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-08-14 11:13:00'),(21,1,3,1,'2026-08-10 10:20:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-08-10 12:20:00'),(22,2,4,2,'2026-08-06 11:27:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-08-06 13:27:00'),(23,3,2,1,'2026-08-02 12:34:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-08-02 14:34:00'),(24,4,6,2,'2026-07-29 13:41:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-07-29 15:41:00'),(25,5,1,1,'2026-07-25 14:48:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-07-25 16:48:00'),(26,6,2,2,'2026-07-21 15:55:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-07-21 17:55:00'),(27,7,3,1,'2026-07-17 16:02:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-07-17 18:02:00'),(28,8,4,2,'2026-07-13 08:09:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-07-13 10:09:00'),(29,9,2,1,'2026-07-09 09:16:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-07-09 11:16:00'),(30,10,6,2,'2026-07-05 10:23:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-07-05 12:23:00'),(31,1,1,1,'2026-07-01 11:30:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-07-01 13:30:00'),(32,2,2,2,'2026-06-27 12:37:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-06-27 14:37:00'),(33,3,3,1,'2026-06-23 13:44:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-06-23 15:44:00'),(34,4,4,2,'2026-06-19 14:51:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-06-19 16:51:00'),(35,5,2,1,'2026-06-15 15:58:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-06-15 17:58:00'),(36,6,6,2,'2026-06-11 16:05:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-06-11 18:05:00'),(37,7,1,1,'2026-06-07 08:12:00','Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội',NULL,NULL,800000,'processed','2026-06-07 10:12:00'),(38,8,2,2,'2026-06-03 09:19:00','Đường Điện Biên Phủ, TP. Hồ Chí Minh',NULL,NULL,400000,'pending','2026-06-03 11:19:00'),(39,9,3,1,'2026-05-30 10:26:00','Đường Võ Nguyên Giáp, Đà Nẵng',NULL,NULL,600000,'pending','2026-05-30 12:26:00'),(40,10,4,2,'2026-05-26 11:33:00','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh',NULL,NULL,1000000,'processed','2026-05-26 13:33:00'),(41,1,2,1,'2026-05-22 12:40:00','Ngã tư Kim Mã – Liễu Giai, Hà Nội',NULL,NULL,400000,'pending','2026-05-22 14:40:00'),(42,2,6,2,'2026-05-18 13:47:00','Đường Lê Duẩn, Đà Nẵng',NULL,NULL,1200000,'pending','2026-05-18 15:47:00');
/*!40000 ALTER TABLE `violations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
