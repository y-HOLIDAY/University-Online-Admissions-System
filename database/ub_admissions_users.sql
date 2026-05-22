CREATE DATABASE  IF NOT EXISTS `ub_admissions` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `ub_admissions`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: ub_admissions
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text,
  `selected_course` varchar(100) DEFAULT NULL,
  `bgcse_points` decimal(5,2) DEFAULT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@ub.ac.bw','admin123','Administrator',NULL,NULL,NULL,NULL,NULL,'admin','2026-04-28 08:16:04'),(2,'student@test.com','password123','Test Student','+267 71 234 567','1999-04-14','Reabaone Street Thema 2','BSc Computer Science',42.00,'student','2026-04-28 08:16:04'),(3,'tobyshowstopper@gmail.com','password123','Yo Mothowamodimo','76727978','1999-04-14','Reabaone Street Thema 3','BSc Information Technology',45.00,'student','2026-04-28 08:48:56'),(4,'kkk@gmail.com','password123','Kian','77895624','1999-06-14','Thema 2','Diploma in Information Technology',34.00,'student','2026-04-29 13:41:33'),(5,'bk@gmail.com','password123','bakang','79048492',NULL,NULL,'BSc Artificial Intelligence',42.00,'student','2026-04-29 18:27:23'),(6,'mm@gmail.com','password123','Mason Mount','76554433','2006-08-09','Reabaone Street Thema 2\r\nHouse 54962',NULL,NULL,'student','2026-04-30 03:50:46'),(7,'tkabomo@gmail.com','password123','Tsaone Kabomo','+267 71 234 567',NULL,NULL,'BSc Software Engineering',43.00,'student','2026-04-30 11:38:44'),(8,'rblake@test.com','password123','Restwood Blake','78889902','2003-12-12','Reabaone Street Thema 2\r\nHouse 54962','BSc Multimedia Computing',36.00,'student','2026-05-02 07:04:58');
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

-- Dump completed on 2026-05-21 16:16:56
