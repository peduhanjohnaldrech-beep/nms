-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: nms
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.4

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `user_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `action` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'System Administrator','login','User logged in: System Administrator (admin)','::1','2026-06-30 01:28:27'),(2,1,'System Administrator','beneficiary_create','Added beneficiary ID 1: Peduhan, Erwin','::1','2026-06-30 01:28:50'),(3,1,'System Administrator','login','User logged in: System Administrator (admin)','::1','2026-07-06 09:38:58'),(4,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-08 02:40:38'),(5,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-08 03:14:17'),(6,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-08 03:33:15'),(7,1,'System Administrator','backup','Admin downloaded a live database dump.','103.107.83.172','2026-10-08 03:34:31'),(8,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-08 03:55:11'),(9,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-08 03:55:12'),(10,1,'System Administrator','backup','Admin manually created backup: nms_backup_2026-10-08_121508.sql','103.107.83.172','2026-10-08 04:15:08'),(11,1,'System Administrator','backup','Admin downloaded a live database dump.','103.107.83.172','2026-10-08 04:15:13'),(12,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 3: Salcedo, Joe Warly','175.176.77.15','2026-10-08 04:15:31'),(13,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 3','175.176.77.15','2026-10-08 04:16:05'),(14,5,'John bern umilig','mobile_beneficiary_create','Added beneficiary ID 4: Dragneel, Natsu','122.3.103.28','2026-10-08 04:19:25'),(15,5,'John bern umilig','mobile_beneficiary_create','Added beneficiary ID 5: Unatin, Ferdinand','112.198.67.55','2026-10-08 04:36:40'),(16,5,'John bern umilig','mobile_beneficiary_update','Updated beneficiary ID 5: Unatin, Ferdinand','112.198.67.55','2026-10-08 04:37:02'),(17,1,'System Administrator','beneficiary_delete','Deleted beneficiary ID 3: Salcedo, Joe Warly','103.107.83.172','2026-10-08 04:47:52'),(18,1,'System Administrator','beneficiary_delete','Deleted beneficiary ID 1: Peduhan, Erwin','103.107.83.172','2026-10-08 04:47:54'),(19,3,'warly salcedo','mobile_sync_push','Synced 2 beneficiaries, 0 assessments','175.176.77.15','2026-10-08 04:54:20'),(20,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 6','175.176.77.15','2026-10-08 04:56:16'),(21,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 7','175.176.77.15','2026-10-08 04:56:17'),(22,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 2 for beneficiary ID 6','175.176.77.15','2026-10-08 04:57:05'),(23,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 3 for beneficiary ID 6','175.176.77.15','2026-10-08 04:58:07'),(24,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 4 for beneficiary ID 6','175.176.77.15','2026-10-08 04:58:39'),(25,5,'John bern umilig','mobile_assessment_create','Recorded assessment ID 5 for beneficiary ID 5','112.198.67.56','2026-10-08 05:26:53'),(26,6,'ana bel','logout','User logged out','103.107.83.172','2026-10-08 14:30:03'),(27,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-08 14:30:09'),(28,NULL,NULL,'logout','User logged out','103.107.83.172','2026-10-12 01:38:13'),(29,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-12 01:38:15'),(30,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 8: Sipe, Karl Kaisser','103.107.81.6','2026-10-12 02:03:38'),(31,1,'System Administrator','beneficiary_validate','Validated beneficiary ID 8','103.107.83.172','2026-10-12 02:05:13'),(32,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 9: Bern, Johb','175.176.77.87','2026-10-12 02:07:33'),(33,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 10: BANG, bang','103.107.81.6','2026-10-12 02:16:37'),(34,4,'leah sal','mobile_assessment_reject','Rejected assessment ID 4. Note: gggag','175.176.77.87','2026-10-12 03:00:54'),(35,4,'leah sal','mobile_assessment_reject','Rejected assessment ID 3. Note: hhhhha','175.176.77.87','2026-10-12 03:01:00'),(36,4,'leah sal','mobile_assessment_reject','Rejected assessment ID 2. Note: hahahah','175.176.77.87','2026-10-12 03:01:04'),(37,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 9','175.176.77.87','2026-10-12 03:01:12'),(38,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 10','175.176.77.87','2026-10-12 03:01:13'),(39,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-12 04:35:25'),(40,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-13 05:51:49'),(41,1,'System Administrator','login','User logged in: System Administrator (admin)','124.106.172.67','2026-10-13 07:25:04'),(42,3,'warly salcedo','mobile_sync_push','Synced 1 beneficiary, 0 assessments','124.106.172.67','2026-10-13 07:27:51'),(43,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 6 for beneficiary ID 10','124.106.172.67','2026-10-13 07:34:36'),(44,4,'leah sal','mobile_assessment_validate','Validated assessment ID 6','124.106.172.67','2026-10-13 07:57:15'),(45,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 12: olasa, godwin','124.106.172.67','2026-10-13 08:40:59'),(46,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 13: olasa, godwin','124.217.12.18','2026-10-13 08:52:26'),(47,3,'warly salcedo','mobile_beneficiary_update','Updated beneficiary ID 13: olasa, godwin','124.106.172.67','2026-10-13 08:52:37'),(48,3,'warly salcedo','mobile_beneficiary_delete','Deleted beneficiary ID 13','124.106.172.67','2026-10-13 08:54:53'),(49,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 7 for beneficiary ID 12','124.106.172.67','2026-10-13 08:56:39'),(50,4,'leah sal','mobile_assessment_validate','Validated assessment ID 9','124.106.172.67','2026-10-13 09:18:38'),(51,4,'leah sal','mobile_assessment_reject','Rejected assessment ID 8. Note: sala ni','124.106.172.67','2026-10-13 09:22:53'),(52,1,'System Administrator','login','User logged in: System Administrator (admin)','124.217.12.18','2026-10-13 09:30:09'),(53,1,'System Administrator','dispensing_create','Dispensed Supplementary Feeding (1 session) to beneficiary #10','124.106.172.67','2026-10-13 09:45:12'),(54,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-14 00:47:24'),(55,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-14 04:36:20'),(56,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-14 05:22:14'),(57,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 10 for beneficiary ID 10','103.107.81.6','2026-10-14 06:17:29'),(58,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-14 06:26:05'),(59,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-15 02:09:48'),(60,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-15 03:42:54'),(61,1,'System Administrator','login','User logged in: System Administrator (admin)','131.226.108.27','2026-10-15 06:28:26'),(62,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 14: Velanueva, John Vincent','124.217.12.18','2026-10-15 06:31:35'),(63,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 14','124.217.12.18','2026-10-15 06:33:45'),(64,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 11 for beneficiary ID 14','124.217.12.18','2026-10-15 06:35:20'),(65,4,'leah sal','mobile_assessment_reject','Rejected assessment ID 10. Note: wrong weight','124.217.12.18','2026-10-15 06:36:45'),(66,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 12','124.106.172.67','2026-10-15 06:53:33'),(67,4,'leah sal','mobile_dsp_monitoring_validate','Validated DSP monitoring ID 1','124.217.12.18','2026-10-15 06:53:51'),(68,3,'warly salcedo','mobile_sync_push','Synced 1 beneficiary, 0 assessments','124.217.12.18','2026-10-15 07:02:26'),(69,3,'warly salcedo','mobile_sync_push','Synced 1 beneficiary, 0 assessments','124.106.172.67','2026-10-15 07:02:26'),(70,3,'warly salcedo','mobile_sync_push','Synced 1 beneficiary, 0 assessments','124.217.12.18','2026-10-15 07:02:26'),(71,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 15','124.217.12.18','2026-10-15 07:03:03'),(72,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 17: Serdenola, Alliea','124.217.12.18','2026-10-15 07:42:39'),(73,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 17','124.106.172.67','2026-10-15 07:43:02'),(74,4,'leah sal','mobile_assessment_create','Recorded assessment ID 12 for beneficiary ID 17','124.217.12.18','2026-10-15 07:43:57'),(75,1,'System Administrator','login','User logged in: System Administrator (admin)','131.226.111.42','2026-10-15 07:46:05'),(76,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-15 13:04:26'),(77,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-15 14:04:31'),(78,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 00:11:21'),(79,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 00:37:07'),(80,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 00:37:13'),(81,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 02:43:42'),(82,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 02:43:45'),(83,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 02:43:48'),(84,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 02:44:16'),(85,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 02:48:47'),(86,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 02:48:59'),(87,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 02:53:43'),(88,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 02:56:12'),(89,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 02:56:15'),(90,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 04:06:09'),(91,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 05:49:05'),(92,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 07:11:26'),(93,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-16 07:57:15'),(94,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-16 07:59:17'),(95,1,'System Administrator','login','User logged in: System Administrator (admin)','131.226.110.245','2026-10-16 09:11:29'),(96,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 18: Yude, Luwe John','131.226.108.204','2026-10-16 09:54:15'),(97,1,'System Administrator','beneficiary_reject','Rejected beneficiary ID 18. Note: iawdiawjd','131.226.108.204','2026-10-16 09:55:12'),(98,3,'warly salcedo','mobile_beneficiary_update','Updated beneficiary ID 18: Yude, Luwe John','131.226.108.204','2026-10-16 09:56:37'),(99,1,'System Administrator','beneficiary_validate','Validated beneficiary ID 18','131.226.108.204','2026-10-16 09:57:20'),(100,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 13 for beneficiary ID 18','131.226.108.204','2026-10-16 10:04:27'),(101,4,'leah sal','mobile_assessment_validate','Validated assessment ID 13','131.226.108.204','2026-10-16 10:06:14'),(102,1,'System Administrator','login','User logged in: System Administrator (admin)','131.226.108.204','2026-10-16 10:12:25'),(103,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-17 05:48:23'),(104,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-17 23:28:44'),(105,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-18 04:05:49'),(106,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-18 04:05:51'),(107,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-18 23:18:58'),(108,1,'System Administrator','logout','User logged out','103.107.83.172','2026-10-18 23:47:02'),(109,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-18 23:47:04'),(110,7,'Gilberto Pigar','mobile_beneficiary_create','Added beneficiary ID 19: Bacunan, Krystel louise','103.107.83.172','2026-10-19 02:30:35'),(111,8,'Rya pigar','mobile_beneficiary_update','Updated beneficiary ID 19: Bacunan, Krystel louise','103.107.83.172','2026-10-19 02:33:29'),(112,8,'Rya pigar','mobile_beneficiary_reject','Rejected beneficiary ID 19. Note: wrong name','103.107.83.172','2026-10-19 02:37:12'),(113,7,'Gilberto Pigar','mobile_beneficiary_update','Updated beneficiary ID 19: Bacunan, Krystel louise','103.107.83.172','2026-10-19 02:37:59'),(114,8,'Rya pigar','mobile_beneficiary_validate','Validated beneficiary ID 19','103.107.83.172','2026-10-19 02:38:26'),(115,7,'Gilberto Pigar','mobile_assessment_create','Recorded assessment ID 14 for beneficiary ID 19','103.107.83.172','2026-10-19 03:45:46'),(116,7,'Gilberto Pigar','mobile_beneficiary_create','Added beneficiary ID 20: sandug, jaztin','103.107.83.172','2026-10-19 03:50:28'),(117,1,'System Administrator','login','User logged in: System Administrator (admin)','131.226.108.165','2026-10-19 08:34:37'),(118,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 21: Grace, Pharmacy','110.54.173.164','2026-10-19 09:51:50'),(119,4,'leah sal','mobile_beneficiary_update','Updated beneficiary ID 21: Grace, Pharmacyy','110.54.173.164','2026-10-19 09:53:06'),(120,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 21','110.54.173.164','2026-10-19 09:54:50'),(121,4,'leah sal','mobile_assessment_create','Recorded assessment ID 15 for beneficiary ID 21','112.198.87.139','2026-10-19 09:57:27'),(122,3,'warly salcedo','mobile_beneficiary_create','Added beneficiary ID 22: Tronco, Kurt','112.198.87.139','2026-10-19 10:58:56'),(123,4,'leah sal','mobile_beneficiary_validate','Validated beneficiary ID 22','112.198.87.139','2026-10-19 11:00:58'),(124,3,'warly salcedo','mobile_assessment_create','Recorded assessment ID 16 for beneficiary ID 22','112.198.87.139','2026-10-19 11:02:44'),(125,1,'System Administrator','login','User logged in: System Administrator (admin)','103.107.83.172','2026-10-21 06:58:27');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api_tokens`
--

DROP TABLE IF EXISTS `api_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `device_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `api_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_tokens`
--

LOCK TABLES `api_tokens` WRITE;
/*!40000 ALTER TABLE `api_tokens` DISABLE KEYS */;
INSERT INTO `api_tokens` VALUES (1,1,'4a19bf2dc9428d57f08294a0ca005b86579d30f6eaa252f777915be8c3f54214','Mobile','2026-07-30 15:59:44','2026-06-30 07:59:44'),(2,1,'2c18e6eed0b47f18139829da098ef5043798b980f4d81a0933279ac5449401e7','NMS Mobile','2026-07-30 16:19:58','2026-06-30 08:19:58'),(3,1,'5ea90eab0ca3381f0199ff91ccd88c76a5dfa3eb0f096b9f259d1cbd4078058d','NMS Mobile','2026-07-31 11:01:08','2026-07-01 03:01:08'),(7,1,'cafe74ff89fce5b43bf88caaa6ec266f3352a6658e45af3929f2f3ad5a37445a','NMS Mobile','2026-08-06 21:06:24','2026-07-07 13:06:24'),(11,4,'c136de506c39c08add3448b6598a49a0245020a241f4bbfa8c0d549f577ea4ae','NMS Mobile','2027-01-06 12:15:53','2026-10-08 04:15:53'),(13,5,'d6c849d55137e61d33505be9c8d71252e7cb85f94e3491970843f38c2ca1ae57','NMS Mobile','2027-01-06 12:18:28','2026-10-08 04:18:28'),(17,5,'af4f5463906a94cb7ccd3dfe63670b952b146bff21417bfe2493a5db7602af30','NMS Mobile','2027-01-06 12:35:09','2026-10-08 04:35:09'),(21,6,'83caad649d4fd803535260373bdf3b8998316cc8bdab2e8cf8de6aaa06bc8163','NMS Mobile','2027-01-06 13:27:29','2026-10-08 05:27:29'),(22,6,'a20eb9c98f9dcbafd46a5df32a92e00b5f00a4fe2526b08be3aad1fb18f21133','NMS Mobile','2027-01-06 14:30:56','2026-10-08 06:30:56'),(26,4,'e9b11dde2ecb4cf498b6d2d9b89d58820bb05f2881d4dc2e6ebb58d27fa34060','NMS Mobile','2027-01-10 10:00:03','2026-10-12 02:00:03'),(27,3,'620f72e8b452dca71c25ab4285a50b487ec903a4385e2106872bbed35d2ddcc5','NMS Mobile','2027-01-10 10:01:17','2026-10-12 02:01:17'),(30,3,'a06f7d7d9858dc8c998d7ef3b1a5edc24d7c8cf6cea653ff1ff5b721ba29a346','NMS Mobile','2027-01-10 10:05:14','2026-10-12 02:05:14'),(32,3,'6a6ace0d3cbda22d1f56a37fecd4cdcc6340b2636fb79e4dfcde9a892a6a2f68','NMS Mobile','2027-01-10 10:08:43','2026-10-12 02:08:43'),(33,3,'9769da764afa775a8d48c880b60cf7737e89d6776147ee825f63c7053bca001a','NMS Mobile','2027-01-10 10:24:25','2026-10-12 02:24:25'),(34,3,'d3a633c62e16466629e2149964eee9cc2fa8c872ed739bbaa93aad84aa1b8d9e','NMS Mobile','2027-01-10 10:25:02','2026-10-12 02:25:02'),(35,3,'5c46ad23311e0b21d2f2b0c734c345cb73dd5180b08bb5acbfdfadc80897eb1e','NMS Mobile','2027-01-10 10:30:37','2026-10-12 02:30:37'),(36,3,'f5460b84c081a0e5c458bd8ce8571bf5e218b400b1de5f60b2d267bf3e078da4','NMS Mobile','2027-01-10 10:59:20','2026-10-12 02:59:20'),(39,3,'618c6afbd8e4b99e530c66b1ce72901171fbad4d1ae2a9c6f990b6e8442b147a','NMS Mobile','2027-01-10 11:01:36','2026-10-12 03:01:36'),(40,3,'f3f7b579d43dee6b3e350f83e4f4fd653128a65df5eafd65be8ac1448403078c','NMS Mobile','2027-01-11 15:27:50','2026-10-13 07:27:50'),(41,3,'16b4b656d8c85c6bb96eabc88d9d66f7e1721463a311befe6f616217824840cd','NMS Mobile','2027-01-11 15:37:29','2026-10-13 07:37:29'),(42,3,'c7c4c3952a2a1d24bdfffb82b0ac1863d0a80f589b8f417ca5cb8fc47992f305','NMS Mobile','2027-01-11 15:47:15','2026-10-13 07:47:15'),(45,3,'c12ddf4e24011c2c37600c572d5e1aa9ed3aae67513c51e29d23ee432b9355d6','NMS Mobile','2027-01-11 15:57:39','2026-10-13 07:57:39'),(49,4,'e8de0e4e716ac5aac48b69b7dce54b156155f02fb46913e9115d0e05f7714ff2','NMS Mobile','2027-01-11 17:16:13','2026-10-13 09:16:13'),(50,3,'8fd37f6ae87a7315079d667f5ea9e06a9f0440c71a219bad97d3e5a7a1d38135','NMS Mobile','2027-01-12 14:16:35','2026-10-14 06:16:35'),(51,3,'ad2df91081fb6480e722c46224b219ce58816b0c416ae25832a7f5a926954644','NMS Mobile','2027-01-12 16:00:07','2026-10-14 08:00:07'),(54,4,'6d414e0dc6ed1d7cd5b6847d634642885e4f2d144a04fb6875eabe8ba1c3d7a6','NMS Mobile','2027-01-13 14:06:27','2026-10-15 06:06:27'),(64,4,'5ee34a8e4784fc87a29a46767b4f796bc159cb30e5bb526d010945cefe068f08','NMS Mobile','2027-01-13 15:02:47','2026-10-15 07:02:47'),(67,3,'0029aeb9de070326e9bd7821608d4658b09f7a11ee66ac022c48b20bb49a1dbb','NMS Mobile','2027-01-13 15:44:28','2026-10-15 07:44:28'),(70,3,'876f22c24e79b7c175077e202c91897389f18678eb86ec950f3a2b22df451929','NMS Mobile','2026-11-15 17:08:58','2026-10-16 09:08:58'),(71,3,'2157b1a3f949ead9895dda25c68b9c4b5173653780cc8396046e199725d22d3d','NMS Mobile','2026-11-15 17:14:06','2026-10-16 09:14:06'),(72,3,'98d0ab257be3f99cffae8df9510b9af1550f52f43479b1522abe5ea2a0938179','NMS Mobile','2026-11-15 17:25:42','2026-10-16 09:25:42'),(75,3,'c8d687edb36e46c5710d8b3eda999e9b5142b7d06ff945d649ad220fa2d5aeda','NMS Mobile','2026-11-15 18:06:29','2026-10-16 10:06:29'),(80,7,'d953014946719a0b021e0ad3b7d0c520df8e48f6f172221e4ffa3360113c9635','NMS Mobile','2026-11-18 10:54:44','2026-10-19 02:54:44'),(83,7,'d2b1d7b92d5a736620b8b20a23f2a70aa51bbf60d19241875cc7e878e98bf389','NMS Mobile','2026-11-18 11:49:43','2026-10-19 03:49:43'),(85,3,'e6f014717863b41401f746ab38b7f0f1aeb9bf5dc003e1259ed2227673685b99','NMS Mobile','2026-11-18 13:12:35','2026-10-19 05:12:35'),(86,7,'23bfea3f3c31016e70a9861b50dca5ff71685c3f63af54ad620ef7fcfec54824','NMS Mobile','2026-11-18 14:03:42','2026-10-19 06:03:42'),(87,7,'289d1450c2f3951f9db3a12daa4238c8c48488d578c45fb2fb13f77b107c3fc9','NMS Mobile','2026-11-18 16:36:23','2026-10-19 08:36:23'),(88,7,'b2bee519a90aacaba603af6405c0b23d851796a135235f9f1e6169bc8d7b50e9','NMS Mobile','2026-11-18 16:37:04','2026-10-19 08:37:04'),(91,4,'e4508839832529b8033d9264a6426778c3e3436b89ede5ae9d2149d3c96b9c4e','NMS Mobile','2026-11-18 17:52:47','2026-10-19 09:52:47'),(93,3,'6559a4d3e476848af8788e34fbdc4bc5e659f0185c073a84302a909d2dbfb144','NMS Mobile','2026-11-18 17:59:54','2026-10-19 09:59:54'),(97,3,'5af6507730e7c0765bf5fcbfadff5cd2b2b8dbf99b8ff3834d5917324f16350b','NMS Mobile','2026-11-18 19:03:56','2026-10-19 11:03:56'),(99,7,'6589e84ee63cb3a4c4407819f2b2fab625fd78008b186a5c36335bbb5e293781','NMS Mobile','2026-11-20 18:21:47','2026-10-21 10:21:47');
/*!40000 ALTER TABLE `api_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessments`
--

DROP TABLE IF EXISTS `assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assessments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `assessment_date` date NOT NULL,
  `age_in_months` int NOT NULL,
  `weight_kg` decimal(5,2) NOT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `muac_cm` decimal(5,2) DEFAULT NULL,
  `weight_for_age_zscore` decimal(6,3) DEFAULT NULL,
  `height_for_age_zscore` decimal(6,3) DEFAULT NULL,
  `hfa_status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `wflh_zscore` decimal(6,3) DEFAULT NULL,
  `wflh_status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nutritional_status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Normal',
  `period` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `assessment_year` int NOT NULL,
  `assessed_by` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `validation_status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `validated_by` int DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `rejection_note` text COLLATE utf8mb4_general_ci,
  `local_id` varchar(36) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_assess_bene` (`beneficiary_id`),
  KEY `idx_assess_year` (`assessment_year`,`period`),
  KEY `idx_assess_status` (`nutritional_status`),
  CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assessments_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessments`
--

LOCK TABLES `assessments` WRITE;
/*!40000 ALTER TABLE `assessments` DISABLE KEYS */;
INSERT INTO `assessments` VALUES (1,1,'2026-06-30',0,12.50,85.00,NULL,NULL,NULL,NULL,-0.111,'Normal','Normal','January',2026,'System Administrator',NULL,1,'2026-06-30 12:56:40','pending',NULL,NULL,NULL,NULL),(2,6,'2026-10-08',60,5.30,6.30,NULL,-14.806,-30.500,'SSt',9.667,'OB','SUW','July',2026,'warly salcedo',NULL,3,'2026-10-08 04:57:05','rejected',4,'2026-10-12 03:01:04','hahahah',NULL),(3,6,'2026-10-08',60,9.60,60.50,NULL,-7.042,-16.092,'SSt',5.000,'OB','SUW','July',2026,'warly salcedo',NULL,3,'2026-10-08 04:58:07','rejected',4,'2026-10-12 03:01:00','hhhhha',NULL),(4,6,'2026-10-08',60,10.60,80.50,NULL,-5.898,-10.775,'SSt',-1.125,'Normal','SUW','July',2026,'warly salcedo',NULL,3,'2026-10-08 04:58:39','rejected',4,'2026-10-12 03:00:54','gggag',NULL),(5,5,'2026-10-08',20,35.00,100.00,NULL,8.866,7.296,'Normal',8.040,'OB','OB','July',2026,'John bern umilig',NULL,5,'2026-10-08 05:26:53','pending',NULL,NULL,NULL,NULL),(6,10,'2026-10-13',48,5.75,52.00,NULL,-9.203,-15.877,'SSt',4.700,'OB','SUW','July',2026,'warly salcedo','[AUTO-FLAGGED: Unusual measurement — please verify]',3,'2026-10-13 07:34:36','validated',4,'2026-10-13 07:57:15',NULL,NULL),(7,12,'2026-10-13',44,12.00,56.00,13.50,-3.018,-16.127,'SSt',14.800,'OB','SUW','July',2026,'warly salcedo',NULL,3,'2026-10-13 08:56:39','validated',4,'2026-10-15 06:53:33',NULL,NULL),(8,12,'2026-10-13',44,5.50,26.00,12.50,-12.495,-25.771,'SSt',10.333,'OB','SUW','July',2026,'warly salcedo',NULL,3,'2026-10-13 09:09:45','rejected',4,'2026-10-13 09:22:53','sala ni',NULL),(9,10,'2026-10-13',48,4.00,6.00,12.50,-13.524,-30.067,'SSt',5.667,'OB','SUW','July',2026,'warly salcedo','[AUTO-FLAGGED: Unusual measurement — please verify]',3,'2026-10-13 09:11:43','validated',4,'2026-10-13 09:18:38',NULL,NULL),(10,10,'2026-10-14',48,20.00,121.00,13.50,2.057,5.408,'Normal',-2.567,'MW','OW','July',2026,'warly salcedo','[AUTO-FLAGGED: Unusual measurement — please verify] yuu',3,'2026-10-14 06:17:29','rejected',4,'2026-10-15 06:36:45','wrong weight',NULL),(11,14,'2026-10-15',39,12.50,85.00,13.50,-1.947,-5.714,'SSt',-0.111,'Normal','Normal','July',2026,'warly salcedo',NULL,3,'2026-10-15 06:35:20','validated',3,'2026-10-15 14:35:20',NULL,NULL),(12,17,'2026-10-15',24,3.00,50.00,13.50,-13.993,-14.456,'SSt',-0.800,'Normal','SUW','July',2026,'leah sal',NULL,4,'2026-10-15 07:43:57','validated',4,'2026-10-15 15:43:57',NULL,NULL),(13,18,'2026-10-16',15,4.00,66.00,12.30,-10.635,-6.516,'SSt',-4.000,'SW','SUW','July',2026,'warly salcedo','[AUTO-FLAGGED: Unusual measurement — please verify]',3,'2026-10-16 10:04:27','validated',4,'2026-10-16 10:06:14',NULL,NULL),(14,19,'2026-10-19',23,8.00,66.00,13.50,-2.997,-7.818,'SSt',0.941,'Normal','UW','July',2026,'Gilberto Pigar',NULL,7,'2026-10-19 03:45:46','validated',7,'2026-10-19 11:45:46',NULL,NULL),(15,21,'2026-10-19',13,6.50,66.00,12.50,-3.010,-4.205,'SSt',-1.273,'Normal','SUW','July',2026,'leah sal',NULL,4,'2026-10-19 09:57:27','validated',4,'2026-10-19 17:57:27',NULL,NULL),(16,22,'2026-10-19',24,6.50,66.00,12.50,-6.706,-9.453,'SSt',-1.600,'Normal','SUW','July',2026,'warly salcedo','[AUTO-FLAGGED: Unusual measurement — please verify]',3,'2026-10-19 11:02:44','pending',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `beneficiaries`
--

DROP TABLE IF EXISTS `beneficiaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `beneficiaries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `middle_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `suffix` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `sex` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `place_of_birth` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `region` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `province` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city_municipality` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `barangay` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `purok_zone` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `household_no` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `incode` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `father_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `guardian_relationship` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_number` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `income_classification` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `household_monthly_income` decimal(12,2) DEFAULT NULL,
  `income_source` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `philhealth_status` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_4ps_member` tinyint(1) NOT NULL DEFAULT '0',
  `nhts_pr_status` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_pwd_household` tinyint(1) NOT NULL DEFAULT '0',
  `is_indigenous_people` tinyint(1) NOT NULL DEFAULT '0',
  `ip_group` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `source` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `validation_status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'validated',
  `validated_by` int DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `rejection_note` text COLLATE utf8mb4_general_ci,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `submitted_by` int DEFAULT NULL,
  `local_id` varchar(36) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_bene_barangay` (`barangay`),
  KEY `idx_bene_name` (`last_name`,`first_name`),
  KEY `idx_bene_dob` (`date_of_birth`),
  KEY `idx_bene_deleted_at` (`deleted_at`),
  KEY `idx_bene_source` (`source`),
  CONSTRAINT `beneficiaries_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `beneficiaries`
--

LOCK TABLES `beneficiaries` WRITE;
/*!40000 ALTER TABLE `beneficiaries` DISABLE KEYS */;
INSERT INTO `beneficiaries` VALUES (1,'Peduhan','Erwin',NULL,NULL,'2026-06-16','Male',NULL,NULL,NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Walk-in','validated',NULL,NULL,NULL,1,'2026-06-30 01:28:50','2026-10-08 04:47:54','2026-10-08 04:47:54',NULL,NULL,NULL),(2,'Test','User','','','2023-01-01','Male',NULL,NULL,NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',NULL,NULL,NULL,1,'2026-06-30 10:53:38','2026-06-30 10:55:52','2026-06-30 18:55:52',NULL,NULL,NULL),(3,'Salcedo','Joe Warly','G.','Jr.','2021-10-08','Male','Kab City',NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-08 04:16:05',NULL,3,'2026-10-08 04:15:29','2026-10-08 04:47:52','2026-10-08 04:47:52','2026-10-08 04:30:42',3,NULL),(4,'Dragneel','Natsu','','','2025-08-01','Male',NULL,NULL,NULL,NULL,'Orong',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,5,'2026-10-08 04:19:25','2026-10-08 04:19:25',NULL,NULL,NULL,NULL),(5,'Unatin','Ferdinand','Padilla',NULL,'2025-01-24','Male',NULL,NULL,NULL,NULL,'Orong',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,5,'2026-10-08 04:36:40','2026-10-08 12:37:02',NULL,NULL,NULL,NULL),(6,'Salcedok','Kyo','H',NULL,'2021-10-08','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-08 04:56:16',NULL,3,'2026-10-08 04:54:20','2026-10-12 01:55:37',NULL,'2026-10-12 01:55:37',3,'05cf845c-5c00-474c-9184-2a05901fb7fc'),(7,'Peduha','Aldrech','O',NULL,'2020-10-08','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-08 04:56:17',NULL,3,'2026-10-08 04:54:20','2026-10-12 01:55:37',NULL,'2026-10-12 01:55:37',3,'de63558b-b68e-45c3-a289-fab0949cb685'),(8,'Sipe','Karl Kaisser','Dasilao','','2019-10-14','Male','South Cotabato',NULL,NULL,NULL,'Barangay 2','Zone 2','12345',NULL,'Gemma','Deogracias','Mindalyn','Cousin','09765258239','Low Income',5000.00,NULL,'None',1,NULL,0,0,NULL,NULL,'Mobile','validated',1,'2026-10-12 02:05:13',NULL,3,'2026-10-12 02:03:38','2026-10-12 02:09:40',NULL,'2026-10-12 02:09:40',3,NULL),(9,'Bern','Johb','K','','2021-10-15','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-12 03:01:12',NULL,3,'2026-10-12 02:07:33','2026-10-12 03:01:45',NULL,'2026-10-12 03:01:45',3,NULL),(10,'BANG','bang','bang','','2022-10-12','Female','maosnaoa',NULL,NULL,NULL,'Barangay 2','Jakaka','jakka',NULL,'aka','kaka','mama','makkaa','096554864',NULL,5000.00,NULL,'None',1,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-12 03:01:13',NULL,3,'2026-10-12 02:16:37','2026-10-12 03:01:45',NULL,'2026-10-12 03:01:45',3,NULL),(11,'ns','s','zs','s','2025-10-12','Female','ss',NULL,NULL,NULL,'Barangay 2','A','a',NULL,'a','a','a',NULL,'4616164',NULL,NULL,NULL,'Inactive',0,NULL,0,0,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,3,'2026-10-13 07:27:50','2026-10-13 07:27:50',NULL,NULL,NULL,'81c9f270-6e88-487f-a6ec-98254fdb3400'),(12,'olasa','godwin','b','','2023-02-13','Male','kabankalan',NULL,NULL,NULL,'Barangay 2','1',NULL,NULL,'haha','vsha','jsja','bsjaha','09164546464',NULL,NULL,NULL,'Active',1,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-15 06:53:33',NULL,3,'2026-10-13 08:40:59','2026-10-15 06:53:33',NULL,NULL,NULL,NULL),(13,'olasa','godwin','b',NULL,'2023-02-13','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,3,'2026-10-13 08:52:26','2026-10-13 08:54:53','2026-10-13 16:54:53',NULL,NULL,NULL),(14,'Velanueva','John Vincent','G','','2023-07-15','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-15 06:33:45',NULL,3,'2026-10-15 06:31:35','2026-10-15 06:34:30',NULL,'2026-10-15 06:34:30',3,NULL),(15,'Salcedo','Joe','G','Jr','2023-09-15','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Low Income',NULL,NULL,NULL,1,NULL,1,1,NULL,NULL,'Mobile','validated',4,'2026-10-15 07:03:03',NULL,3,'2026-10-15 07:02:26','2026-10-15 07:03:03',NULL,NULL,NULL,'48aa5beb-427c-48e6-b19e-6c404f1a4361'),(16,'Salcedo','Joe','G','Jr','2023-09-15','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Low Income',NULL,NULL,NULL,1,NULL,1,1,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,3,'2026-10-15 07:02:26','2026-10-15 07:02:26',NULL,NULL,NULL,'48aa5beb-427c-48e6-b19e-6c404f1a4361'),(17,'Serdenola','Alliea','S','','2024-10-15','Female',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-15 07:43:02',NULL,3,'2026-10-15 07:42:39','2026-10-15 07:43:02',NULL,NULL,NULL,NULL),(18,'Yude','Luwe John',NULL,NULL,'2025-07-16','Male',NULL,NULL,NULL,NULL,'Barangay 2','1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',1,'2026-10-16 09:57:20',NULL,3,'2026-10-16 09:54:15','2026-10-16 09:58:31',NULL,'2026-10-16 09:58:31',3,NULL),(19,'Bacunan','Krystel louise','Repullo',NULL,'2024-10-23','Female',NULL,NULL,NULL,NULL,'Hilamonan','Lupni',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',8,'2026-10-19 02:38:24',NULL,7,'2026-10-19 02:30:35','2026-10-19 02:38:24',NULL,NULL,NULL,NULL),(20,'sandug','jaztin','','','2023-10-17','Male',NULL,NULL,NULL,NULL,'Hilamonan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','pending',NULL,NULL,NULL,7,'2026-10-19 03:50:28','2026-10-19 03:50:28',NULL,NULL,NULL,NULL),(21,'Grace','Pharmacyy',NULL,NULL,'2025-09-19','Female',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-19 09:54:50',NULL,3,'2026-10-19 09:51:50','2026-10-19 09:54:50',NULL,NULL,NULL,NULL),(22,'Tronco','Kurt','','','2024-10-19','Male',NULL,NULL,NULL,NULL,'Barangay 2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,0,0,NULL,NULL,'Mobile','validated',4,'2026-10-19 11:00:58',NULL,3,'2026-10-19 10:58:56','2026-10-19 11:00:58',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `beneficiaries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dispensing_records`
--

DROP TABLE IF EXISTS `dispensing_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dispensing_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `enrollment_id` int DEFAULT NULL,
  `program` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `supplement_type` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT '1.00',
  `unit` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'piece(s)',
  `date_dispensed` date NOT NULL,
  `dispensed_by` int DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `enrollment_id` (`enrollment_id`),
  KEY `dispensed_by` (`dispensed_by`),
  KEY `idx_disp_bene` (`beneficiary_id`),
  KEY `idx_disp_prog` (`program`),
  KEY `idx_disp_date` (`date_dispensed`),
  KEY `idx_disp_type` (`supplement_type`),
  CONSTRAINT `dispensing_records_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dispensing_records_ibfk_2` FOREIGN KEY (`enrollment_id`) REFERENCES `program_enrollments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dispensing_records_ibfk_3` FOREIGN KEY (`dispensed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dispensing_records`
--

LOCK TABLES `dispensing_records` WRITE;
/*!40000 ALTER TABLE `dispensing_records` DISABLE KEYS */;
INSERT INTO `dispensing_records` VALUES (1,10,NULL,'DSP','Supplementary Feeding',1.00,'session','2026-10-13',1,'','2026-10-13 09:45:12'),(2,10,NULL,'MNS','200,000 IU Vitamin A (Red)',1.00,'capsule','2026-10-15',1,'Vitamin A – February 2026 round','2026-10-15 06:49:53');
/*!40000 ALTER TABLE `dispensing_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dsp_monitoring`
--

DROP TABLE IF EXISTS `dsp_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dsp_monitoring` (
  `id` int NOT NULL AUTO_INCREMENT,
  `local_id` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enrollment_id` int NOT NULL,
  `beneficiary_id` int NOT NULL,
  `monitoring_date` date NOT NULL,
  `age_in_months` int DEFAULT NULL,
  `weight_kg` decimal(5,2) NOT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `muac_cm` decimal(4,2) NOT NULL,
  `weight_for_age_zscore` decimal(6,3) DEFAULT NULL,
  `wflh_zscore` decimal(6,3) DEFAULT NULL,
  `nutritional_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wflh_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monitored_by` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `validation_status` enum('pending','validated','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `validated_by` int DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dm_enrollment` (`enrollment_id`),
  KEY `idx_dm_beneficiary` (`beneficiary_id`),
  KEY `idx_dm_date` (`monitoring_date`),
  CONSTRAINT `fk_dm_beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`),
  CONSTRAINT `fk_dm_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `program_enrollments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dsp_monitoring`
--

LOCK TABLES `dsp_monitoring` WRITE;
/*!40000 ALTER TABLE `dsp_monitoring` DISABLE KEYS */;
INSERT INTO `dsp_monitoring` VALUES (1,NULL,2,10,'2026-10-15',48,10.50,85.00,13.50,-3.147,-1.800,'SUW','Normal','warly salcedo',NULL,'validated',4,'2026-10-15 06:53:51',3,'2026-10-15 06:38:08');
/*!40000 ALTER TABLE `dsp_monitoring` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_logs`
--

DROP TABLE IF EXISTS `import_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `saved_filename` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `imported_by` int DEFAULT NULL,
  `import_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_rows` int NOT NULL DEFAULT '0',
  `success_count` int NOT NULL DEFAULT '0',
  `error_count` int NOT NULL DEFAULT '0',
  `error_details` text COLLATE utf8mb4_general_ci,
  `folder` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `imported_by` (`imported_by`),
  CONSTRAINT `import_logs_ibfk_1` FOREIGN KEY (`imported_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_logs`
--

LOCK TABLES `import_logs` WRITE;
/*!40000 ALTER TABLE `import_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `import_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lns_recoveries`
--

DROP TABLE IF EXISTS `lns_recoveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lns_recoveries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `year` int NOT NULL,
  `recovery_date` date NOT NULL,
  `recorded_by` int DEFAULT NULL,
  `notes` text,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lns_recovery` (`beneficiary_id`,`year`),
  KEY `recorded_by` (`recorded_by`),
  CONSTRAINT `lns_recoveries_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lns_recoveries_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lns_recoveries`
--

LOCK TABLES `lns_recoveries` WRITE;
/*!40000 ALTER TABLE `lns_recoveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `lns_recoveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lns_sq_records`
--

DROP TABLE IF EXISTS `lns_sq_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lns_sq_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `given_by` int DEFAULT NULL,
  `date_given` date NOT NULL,
  `year` int NOT NULL,
  `age_group` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `completed_routine` tinyint(1) NOT NULL DEFAULT '0',
  `sachets_distributed` int DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `given_by` (`given_by`),
  KEY `idx_lns_bene` (`beneficiary_id`),
  KEY `idx_lns_year` (`year`),
  CONSTRAINT `lns_sq_records_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lns_sq_records_ibfk_2` FOREIGN KEY (`given_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lns_sq_records`
--

LOCK TABLES `lns_sq_records` WRITE;
/*!40000 ALTER TABLE `lns_sq_records` DISABLE KEYS */;
INSERT INTO `lns_sq_records` VALUES (1,1,1,'2026-07-01',2026,'6-23 months',0,NULL,NULL,NULL,'2026-07-01 22:43:40');
/*!40000 ALTER TABLE `lns_sq_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mnp_records`
--

DROP TABLE IF EXISTS `mnp_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mnp_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `given_by` int DEFAULT NULL,
  `date_given` date NOT NULL,
  `year` int NOT NULL,
  `age_group` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `completed_routine` tinyint(1) NOT NULL DEFAULT '0',
  `counseling_given` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `given_by` (`given_by`),
  KEY `idx_mnp_bene` (`beneficiary_id`),
  KEY `idx_mnp_year` (`year`),
  CONSTRAINT `mnp_records_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mnp_records_ibfk_2` FOREIGN KEY (`given_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mnp_records`
--

LOCK TABLES `mnp_records` WRITE;
/*!40000 ALTER TABLE `mnp_records` DISABLE KEYS */;
INSERT INTO `mnp_records` VALUES (1,1,1,'2026-07-01',2026,'6-11 months',0,0,NULL,'2026-07-01 22:43:40'),(2,18,3,'2026-10-19',2026,'12-23 months',1,0,'','2026-10-19 10:48:35'),(3,21,3,'2026-10-19',2026,'12-23 months',0,0,'','2026-10-19 11:10:02');
/*!40000 ALTER TABLE `mnp_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mns_defaulter_reasons`
--

DROP TABLE IF EXISTS `mns_defaulter_reasons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mns_defaulter_reasons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `year` int NOT NULL,
  `supplement` enum('vita_feb','vita_aug','mnp','lns') NOT NULL,
  `reason` varchar(200) NOT NULL,
  `noted_by` int DEFAULT NULL,
  `noted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_defaulter_reason` (`beneficiary_id`,`year`,`supplement`),
  KEY `noted_by` (`noted_by`),
  CONSTRAINT `mns_defaulter_reasons_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mns_defaulter_reasons_ibfk_2` FOREIGN KEY (`noted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mns_defaulter_reasons`
--

LOCK TABLES `mns_defaulter_reasons` WRITE;
/*!40000 ALTER TABLE `mns_defaulter_reasons` DISABLE KEYS */;
/*!40000 ALTER TABLE `mns_defaulter_reasons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mns_distribution_completions`
--

DROP TABLE IF EXISTS `mns_distribution_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mns_distribution_completions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `year` int NOT NULL,
  `supplement` enum('mnp','lnssq') NOT NULL,
  `note` text,
  `completed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dist_completion` (`user_id`,`year`,`supplement`),
  CONSTRAINT `mns_distribution_completions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mns_distribution_completions`
--

LOCK TABLES `mns_distribution_completions` WRITE;
/*!40000 ALTER TABLE `mns_distribution_completions` DISABLE KEYS */;
/*!40000 ALTER TABLE `mns_distribution_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_enrollments`
--

DROP TABLE IF EXISTS `program_enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program_enrollments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `program` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `enrollment_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Active',
  `cycle_year` int DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `intervention_type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pre_weight_kg` decimal(5,2) DEFAULT NULL,
  `post_weight_kg` decimal(5,2) DEFAULT NULL,
  `enrolled_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enrolled_by` (`enrolled_by`),
  KEY `idx_enroll_bene` (`beneficiary_id`),
  KEY `idx_enroll_program` (`program`,`status`),
  KEY `idx_enroll_year` (`cycle_year`),
  CONSTRAINT `program_enrollments_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `program_enrollments_ibfk_2` FOREIGN KEY (`enrolled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_enrollments`
--

LOCK TABLES `program_enrollments` WRITE;
/*!40000 ALTER TABLE `program_enrollments` DISABLE KEYS */;
INSERT INTO `program_enrollments` VALUES (1,1,'DSP','2026-07-01','2026-10-13','Completed',2026,'',NULL,12.50,17.00,1),(2,10,'DSP','2026-10-13',NULL,'Active',2026,'Auto-enrolled from assessment #6. WFL/H: OB, WFA: SUW','RUTF',5.74,NULL,NULL),(3,17,'DSP','2026-10-15','2026-10-16','Dropped',2026,'Auto-enrolled from assessment #12. WFL/H: Normal, WFA: SUW','RUTF',3.00,NULL,NULL),(4,19,'DSP','2026-10-19',NULL,'Active',2026,'','Health Education',8.00,NULL,1),(5,12,'DSP','2026-10-19',NULL,'Active',2026,'','Health Education',12.00,NULL,1),(6,21,'DSP','2026-10-19',NULL,'Active',2026,'','Health Education',6.50,NULL,1),(7,18,'DSP','2026-10-19',NULL,'Active',2026,'','RUTF',4.00,NULL,1);
/*!40000 ALTER TABLE `program_enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `programs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `icon` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'bi-clipboard-check',
  `color` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'primary',
  `type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'generic',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_prog_active` (`is_active`),
  KEY `idx_prog_sort` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programs`
--

LOCK TABLES `programs` WRITE;
/*!40000 ALTER TABLE `programs` DISABLE KEYS */;
INSERT INTO `programs` VALUES (1,'OPT','Operation Timbang','Nutritional screening and assessment of children 0-59 months','bi-scale','success','assessment',1,1,'2026-06-30 01:26:44'),(2,'DSP','Dietary Supplementation Program','Supplementary feeding and nutrition intervention for malnourished children','bi-egg-fried','warning','supplementation',1,2,'2026-06-30 01:26:44'),(3,'MNS','Micronutrient Supplementation','Vitamin A, MNP, and LNS-SQ distribution for children','bi-capsule','primary','micronutrient',1,3,'2026-06-30 01:26:44');
/*!40000 ALTER TABLE `programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stored_files`
--

DROP TABLE IF EXISTS `stored_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stored_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `original_filename` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `saved_filename` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `folder` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_size` int NOT NULL DEFAULT '0',
  `mime_type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `uploaded_by` int DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `idx_sf_folder` (`folder`),
  CONSTRAINT `stored_files_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stored_files`
--

LOCK TABLES `stored_files` WRITE;
/*!40000 ALTER TABLE `stored_files` DISABLE KEYS */;
/*!40000 ALTER TABLE `stored_files` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'encoder',
  `barangay` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_barangay` (`barangay`),
  CONSTRAINT `users_chk_1` CHECK (json_valid(`permissions`))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$lS/ypt1lraAqatclBLxup.zZZ86EsanIYLhRqtFqlyt0MGFRSzzrS','System Administrator','admin',NULL,NULL,1,'2026-06-30 01:26:44'),(3,'warly','$2y$10$FT5XHVR9WCEP9WswoVNPJOAWWC1lqFR50YeV57NoC1MWWTZGr9yPu','warly salcedo','bns','Barangay 2','[\"beneficiaries\",\"assessments\",\"programs\",\"validation\"]',1,'2026-10-08 04:06:10'),(4,'leah','$2y$10$shFnK71rDux11XssH42Kx.cYSRmtak2.0dBam0TNxfYwFUiW4.iyi','leah sal','midwife','Barangay 2','[\"beneficiaries\",\"validation\"]',1,'2026-10-08 04:07:06'),(5,'bern','$2y$10$zbvRGphXG/UF5PGNUUzZt.4iuMTy.dYHrRoNPWK55dSX6JRp7GC5K','John bern umilig','bns','Orong','[\"beneficiaries\",\"assessments\",\"validation\"]',1,'2026-10-08 04:07:35'),(6,'ana','$2y$10$O637uRjWMlToMEFq3JsQDeNNpF4ljwbuGxb0VkwBnVUHtUdRXy1Ny','ana bel','midwife','Orong','[]',1,'2026-10-08 04:33:23'),(7,'gilbert','$2y$10$7b/G4xGPDXn7sXH6Er/DzOkZt72ntzi1L2ILGNMZY5Q1NtSPvjfTi','Gilberto Pigar','bns','Hilamonan','[\"beneficiaries\",\"assessments\",\"programs\"]',1,'2026-10-19 02:27:11'),(8,'Rya','$2y$10$DuvGJPscKe/YyUb6c9GQsOSmnnoJLBz3nZQbq3T3SE/LKgXbQLGdu','Rya pigar','midwife','Hilamonan','[\"beneficiaries\",\"assessments\",\"programs\",\"validation\"]',1,'2026-10-19 02:28:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vitamin_a_records`
--

DROP TABLE IF EXISTS `vitamin_a_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vitamin_a_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `beneficiary_id` int NOT NULL,
  `distribution_date` date NOT NULL,
  `round` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `year` int NOT NULL,
  `dosage_iu` int NOT NULL,
  `capsule_color` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `administered_by` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `delivery_mode` varchar(30) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Health Post',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_vita_bene` (`beneficiary_id`),
  KEY `idx_vita_round` (`round`,`year`),
  CONSTRAINT `vitamin_a_records_ibfk_1` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vitamin_a_records_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vitamin_a_records`
--

LOCK TABLES `vitamin_a_records` WRITE;
/*!40000 ALTER TABLE `vitamin_a_records` DISABLE KEYS */;
INSERT INTO `vitamin_a_records` VALUES (1,1,'2026-07-01','1st',2026,100000,'Blue','System Administrator','Health Post',1,'2026-07-01 22:43:40'),(2,10,'2026-10-15','February',2026,200000,'Red','System Administrator','Health Post',1,'2026-10-15 06:49:53'),(3,19,'2026-10-19','April',2026,100000,'Blue','Gilberto Pigar','Health Post',7,'2026-10-19 06:04:29'),(4,10,'2026-10-19','April',2026,200000,'Red','warly salcedo','Health Post',3,'2026-10-19 10:06:45'),(5,18,'2026-10-19','April',2026,100000,'Blue','warly salcedo','Health Post',3,'2026-10-19 11:08:15');
/*!40000 ALTER TABLE `vitamin_a_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `who_growth_standards`
--

DROP TABLE IF EXISTS `who_growth_standards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `who_growth_standards` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sex` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `age_months` int NOT NULL,
  `measurement_type` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `l_value` decimal(10,6) NOT NULL,
  `m_value` decimal(10,6) NOT NULL,
  `s_value` decimal(10,6) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_who` (`sex`,`age_months`,`measurement_type`),
  KEY `idx_who_lookup` (`sex`,`measurement_type`,`age_months`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `who_growth_standards`
--

LOCK TABLES `who_growth_standards` WRITE;
/*!40000 ALTER TABLE `who_growth_standards` DISABLE KEYS */;
/*!40000 ALTER TABLE `who_growth_standards` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-22  3:00:02
