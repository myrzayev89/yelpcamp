-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: yelpcamp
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
-- Table structure for table `amenities`
--

DROP TABLE IF EXISTS `amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `amenities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_title` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `amenities`
--

LOCK TABLES `amenities` WRITE;
/*!40000 ALTER TABLE `amenities` DISABLE KEYS */;
INSERT INTO `amenities` VALUES (1,'Wi-Fi','bi-wifi'),(2,'Tonqal yeri','bi-fire'),(3,'Su təchizatı','bi-droplet');
/*!40000 ALTER TABLE `amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `amenity_campground`
--

DROP TABLE IF EXISTS `amenity_campground`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `amenity_campground` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `amenity_id` int(10) unsigned NOT NULL,
  `campground_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pair` (`amenity_id`,`campground_id`),
  KEY `idx_campground` (`campground_id`),
  CONSTRAINT `fk_ac_amenity` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ac_campground` FOREIGN KEY (`campground_id`) REFERENCES `campgrounds` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `amenity_campground`
--

LOCK TABLES `amenity_campground` WRITE;
/*!40000 ALTER TABLE `amenity_campground` DISABLE KEYS */;
INSERT INTO `amenity_campground` VALUES (1,1,1),(2,2,1),(4,2,2),(5,2,3),(3,3,1),(6,3,3);
/*!40000 ALTER TABLE `amenity_campground` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campgrounds`
--

DROP TABLE IF EXISTS `campgrounds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campgrounds` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `season_from` tinyint(3) unsigned DEFAULT NULL,
  `season_to` tinyint(3) unsigned DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`),
  KEY `idx_user` (`user_id`),
  KEY `idx_price` (`price`),
  CONSTRAINT `fk_campground_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campgrounds`
--

LOCK TABLES `campgrounds` WRITE;
/*!40000 ALTER TABLE `campgrounds` DISABLE KEYS */;
INSERT INTO `campgrounds` VALUES (1,1,'Göytəpə Meşəsi','goytepe-mesesi','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',123.00,'Möhtəşəm dağ mənzərəsi, təmiz hava və rahat çadır qurmaq üçün ideal şərait.','Göytəpə Milli Parkı, Azərbaycan',41.2777768,48.0010892,2,7,'+994 50 123 45 67','2026-12-14 00:09:29','2026-12-14 09:34:53'),(2,1,'Şahdağ Düşərgəsi','sahdag-dusergesi','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',90.00,'Dağların ətəyində, təbiətlə iç-içə sakit və rahat düşərgə ərazisi.','Qusar, Azərbaycan',41.2300000,48.0500000,5,9,'+994 50 000 00 00','2026-12-14 00:09:29','2026-12-14 09:34:53'),(3,2,'Quba Meşə Evi','quba-mese-evi','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',35.00,'Meşənin içində kiçik ev, tonqal yeri və bulaq suyu.','Quba, Azərbaycan',41.3600000,48.5100000,4,10,NULL,'2026-12-14 00:09:29','2026-12-14 09:34:53');
/*!40000 ALTER TABLE `campgrounds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `campground_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `body` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_campground` (`user_id`,`campground_id`),
  KEY `idx_campground` (`campground_id`),
  KEY `idx_user` (`user_id`),
  CONSTRAINT `fk_review_campground` FOREIGN KEY (`campground_id`) REFERENCES `campgrounds` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_rating` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,2,5,'Çox gözəl yerdir, mənzərəsi hər şeyə dəyər. Tövsiyə edirəm!','2026-12-14 00:09:29'),(2,1,3,4,'Əla təcrübə oldu, hər şey çox səliqəli və təmiz idi.','2026-12-14 00:09:29'),(3,2,3,3,'Mənzərəsi çox gözəl idi, amma gecələr bir az soyuq olur.','2026-12-14 00:09:29');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'johndoe','john@example.com','$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK','admin','2026-12-14 00:09:29'),(2,'catluvr','cat@example.com','$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK','user','2026-12-14 00:09:29'),(3,'bob','bob@example.com','$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK','user','2026-12-14 00:09:29');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-14 23:35:49
