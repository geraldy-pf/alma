-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: alma_gdss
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
-- Database Schema & Initial Seed for ALMA (Ready for XAMPP & InfinityFree / Shared Hosting)
-- Petunjuk Import: Pilih database Anda terlebih dahulu di phpMyAdmin, lalu klik Import -> pilih file ini.
--

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `icon_color` varchar(20) NOT NULL DEFAULT 'blue',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `period_id_created_at` (`period_id`,`created_at`),
  CONSTRAINT `activity_logs_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,3,'candidate_added','8 kandidat berhasil ditambahkan','Persiapan seleksi selesai · 23 Nov 2026, 14.20','blue','2026-11-23 14:20:00'),(2,1,1,'evaluation_submitted','Penilaian individual telah dikirim','Dr. Ahmad Rizki, M.Kom. · Hari ini, 08.30','indigo','2026-11-25 08:30:00'),(3,1,2,'evaluation_submitted','Penilaian individual telah dikirim','Sinta Wulandari, M.Kom. · Hari ini, 09.42','emerald','2026-11-25 09:42:00');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `borda_results`
--

DROP TABLE IF EXISTS `borda_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `borda_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned NOT NULL,
  `candidate_id` int(10) unsigned NOT NULL,
  `total_borda_points` decimal(10,2) NOT NULL DEFAULT 0.00,
  `borda_weight_score` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `avg_moora_score` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `rank_details_json` text DEFAULT NULL,
  `final_rank` int(10) unsigned NOT NULL DEFAULT 1,
  `decision_status` enum('terpilih','cadangan','tidak_terpilih') NOT NULL DEFAULT 'cadangan',
  `calculated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_borda_period_cand` (`period_id`,`candidate_id`),
  KEY `borda_results_candidate_id_foreign` (`candidate_id`),
  KEY `period_id_final_rank` (`period_id`,`final_rank`),
  CONSTRAINT `borda_results_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `borda_results_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borda_results`
--

LOCK TABLES `borda_results` WRITE;
/*!40000 ALTER TABLE `borda_results` DISABLE KEYS */;
/*!40000 ALTER TABLE `borda_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `candidates`
--

DROP TABLE IF EXISTS `candidates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `candidates` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned NOT NULL,
  `code` varchar(20) NOT NULL,
  `nim` varchar(30) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `study_program` varchar(100) NOT NULL DEFAULT 'Teknik Informatika',
  `semester` tinyint(2) unsigned NOT NULL DEFAULT 5,
  `ipk` decimal(3,2) NOT NULL DEFAULT 3.75,
  `email` varchar(120) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `preferred_courses` varchar(255) DEFAULT NULL,
  `experience_notes` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_candidate_period_code` (`period_id`,`code`),
  UNIQUE KEY `uq_candidate_period_nim` (`period_id`,`nim`),
  KEY `candidates_created_by_foreign` (`created_by`),
  KEY `period_id_status` (`period_id`,`status`),
  CONSTRAINT `candidates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `candidates_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `candidates`
--

LOCK TABLES `candidates` WRITE;
/*!40000 ALTER TABLE `candidates` DISABLE KEYS */;
INSERT INTO `candidates` VALUES (1,1,'K001','2210511010','Nadia Putri Rahma','Teknik Informatika',5,3.92,'nadia.rahma@student.ac.id','081234567801','Praktikum Sistem Informasi, Basis Data','Nilai A pada Basis Data & Pemrograman Web, aktif di kelompok studi riset.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(2,1,'K002','2210511011','Muhammad Fajar','Teknik Informatika',5,3.86,'m.fajar@student.ac.id','081234567802','Praktikum Pemrograman Web, Algoritma','Pengalaman tutor sebaya algoritma & penguasaan live-coding sangat kuat.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(3,1,'K003','2210511012','Alya Nur Safitri','Teknik Informatika',5,3.84,'alya.safitri@student.ac.id','081234567803','Praktikum Analisis Perancangan SI, SPK','Penyampaian materi terstruktur dan komunikatif saat sesi microteaching.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(4,1,'K004','2210511013','Rizky Aditya','Teknik Informatika',5,3.79,'rizky.aditya@student.ac.id','081234567804','Praktikum Jaringan Komputer, Basis Data','Disiplin tinggi dan teliti dalam troubleshooting perangkat laboratorium.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(5,1,'K005','2210511014','Dewi Anggraini','Teknik Informatika',5,3.76,'dewi.anggraini@student.ac.id','081234567805','Praktikum Pemrograman Berorientasi Objek','Keterampilan praktikum sangat baik dan kooperatif dalam kerja tim.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(6,1,'K006','2210511015','Bagas Saputra','Teknik Informatika',5,3.71,'bagas.saputra@student.ac.id','081234567806','Praktikum Sistem Operasi, Jaringan','Pemahaman konsep baik, aktif berdiskusi saat ujian praktik.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(7,1,'K007','2210511016','Intan Permatasari','Teknik Informatika',3,3.68,'intan.permatasari@student.ac.id','081234567807','Praktikum Algoritma & Struktur Data','Akademik konsisten, masih perlu penguatan jam terbang mengajar di kelas besar.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(8,1,'K008','2210511017','Arif Maulana','Teknik Informatika',3,3.64,'arif.maulana@student.ac.id','081234567808','Praktikum Dasar Pemrograman','Antusias belajar tinggi dan kolaboratif dalam tim.','aktif',3,'2026-11-25 18:25:48','2026-11-25 18:25:48');
/*!40000 ALTER TABLE `candidates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `criteria`
--

DROP TABLE IF EXISTS `criteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `criteria` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned NOT NULL,
  `code` varchar(15) NOT NULL,
  `name` varchar(120) NOT NULL,
  `weight` decimal(5,2) NOT NULL DEFAULT 0.00,
  `attribute` enum('benefit','cost') NOT NULL DEFAULT 'benefit',
  `description` text DEFAULT NULL,
  `rubric_scale_1` varchar(180) DEFAULT NULL,
  `rubric_scale_2` varchar(180) DEFAULT NULL,
  `rubric_scale_3` varchar(180) DEFAULT NULL,
  `rubric_scale_4` varchar(180) DEFAULT NULL,
  `rubric_scale_5` varchar(180) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_criteria_period_code` (`period_id`,`code`),
  KEY `period_id_sort_order` (`period_id`,`sort_order`),
  CONSTRAINT `criteria_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `criteria`
--

LOCK TABLES `criteria` WRITE;
/*!40000 ALTER TABLE `criteria` DISABLE KEYS */;
INSERT INTO `criteria` VALUES (1,1,'C1','Nilai Akademik',20.00,'benefit','Capaian IPK kumulatif dan nilai mata kuliah praktikum terkait.','IPK < 3.00 atau nilai mata kuliah praktikum C','IPK 3.00 - 3.25 dengan nilai praktikum B-','IPK 3.26 - 3.50 dengan nilai praktikum B/B+','IPK 3.51 - 3.79 dengan nilai praktikum A-','IPK >= 3.80 dengan nilai mata kuliah praktikum A',1,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(2,1,'C2','Pemahaman Materi',20.00,'benefit','Penguasaan konsep teoretis dan logika penyelesaian studi kasus praktikum.','Kurang memahami konsep dasar materi','Memahami dasar namun kesulitan pada studi kasus','Memahami konsep materi dengan cukup baik','Menguasai materi dan mampu menjelaskan alasan teknis','Penguasaan konsep sangat mendalam & sistematis',2,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(3,1,'C3','Keterampilan Praktikum',25.00,'benefit','Kemampuan demonstrasi teknis, live-coding, dan debugging saat ujian praktik.','Tidak dapat menyelesaikan tugas praktik dasar','Menyelesaikan sebagian kecil modul praktik','Menyelesaikan tugas praktik standar dengan lancar','Cepat, rapi, dan mampu melakukan debugging mandiri','Sangat mahir, solusi efisien, dan siap membimbing praktikan',3,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(4,1,'C4','Kedisiplinan',15.00,'benefit','Ketepatan waktu kehadiran, komitmen jadwal jaga lab, dan kepatuhan SOP.','Sering terlambat dan kurang berkomitmen','Komitmen jadwal terbatas','Hadir tepat waktu dan memenuhi SOP standar','Disiplin tinggi dan responsif terhadap penugasan','Sangat disiplin, proaktif, dan rekam jejak kehadiran sempurna',4,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(5,1,'C5','Komunikasi',10.00,'benefit','Kejelasan penyampaian materi microteaching dan kesabaran menjawab pertanyaan.','Penyampaian sulit dipahami dan pasif','Penyampaian kurang terstruktur','Komunikasi cukup jelas dan sopan','Komunikatif, runtut, dan interaktif','Sangat artikulatif, empatik, dan mudah dipahami praktikan',5,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(6,1,'C6','Kerja Sama',10.00,'benefit','Kemampuan kolaborasi dalam tim asisten laboratorium dan koordinasi dengan dosen.','Cenderung bekerja sendiri dan sulit berkoordinasi','Kurang adaptif dalam diskusi kelompok','Mampu bekerja sama secara wajar dalam tim','Kooperatif dan aktif membantu rekan tim','Sinergi tim sangat kuat dan mampu menjadi penggerak kolaborasi',6,'2026-11-25 18:25:48','2026-11-25 18:25:48');
/*!40000 ALTER TABLE `criteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `evaluation_scores`
--

DROP TABLE IF EXISTS `evaluation_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `evaluation_scores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `evaluation_id` int(10) unsigned NOT NULL,
  `candidate_id` int(10) unsigned NOT NULL,
  `criterion_id` int(10) unsigned NOT NULL,
  `score` decimal(8,2) NOT NULL DEFAULT 0.00,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_eval_cand_crit` (`evaluation_id`,`candidate_id`,`criterion_id`),
  KEY `evaluation_scores_candidate_id_foreign` (`candidate_id`),
  KEY `evaluation_scores_criterion_id_foreign` (`criterion_id`),
  CONSTRAINT `evaluation_scores_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `evaluation_scores_criterion_id_foreign` FOREIGN KEY (`criterion_id`) REFERENCES `criteria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `evaluation_scores_evaluation_id_foreign` FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evaluation_scores`
--

LOCK TABLES `evaluation_scores` WRITE;
/*!40000 ALTER TABLE `evaluation_scores` DISABLE KEYS */;
INSERT INTO `evaluation_scores` VALUES (1,1,1,1,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(2,1,1,2,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(3,1,1,3,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(4,1,1,4,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(5,1,1,5,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(6,1,1,6,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(7,1,2,1,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(8,1,2,2,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(9,1,2,3,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(10,1,2,4,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(11,1,2,5,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(12,1,2,6,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(13,1,3,1,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(14,1,3,2,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(15,1,3,3,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(16,1,3,4,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(17,1,3,5,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(18,1,3,6,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(19,1,4,1,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(20,1,4,2,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(21,1,4,3,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(22,1,4,4,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(23,1,4,5,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(24,1,4,6,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(25,1,5,1,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(26,1,5,2,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(27,1,5,3,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(28,1,5,4,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(29,1,5,5,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(30,1,5,6,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(31,1,6,1,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(32,1,6,2,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(33,1,6,3,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(34,1,6,4,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(35,1,6,5,5.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(36,1,6,6,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(37,1,7,1,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(38,1,7,2,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(39,1,7,3,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(40,1,7,4,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(41,1,7,5,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(42,1,7,6,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(43,1,8,1,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(44,1,8,2,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(45,1,8,3,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(46,1,8,4,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(47,1,8,5,3.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(48,1,8,6,4.00,NULL,'2026-11-25 08:30:00','2026-11-25 08:30:00'),(49,2,1,1,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(50,2,1,2,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(51,2,1,3,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(52,2,1,4,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(53,2,1,5,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(54,2,1,6,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(55,2,2,1,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(56,2,2,2,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(57,2,2,3,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(58,2,2,4,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(59,2,2,5,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(60,2,2,6,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(61,2,3,1,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(62,2,3,2,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(63,2,3,3,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(64,2,3,4,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(65,2,3,5,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(66,2,3,6,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(67,2,4,1,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(68,2,4,2,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(69,2,4,3,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(70,2,4,4,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(71,2,4,5,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(72,2,4,6,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(73,2,5,1,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(74,2,5,2,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(75,2,5,3,5.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(76,2,5,4,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(77,2,5,5,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(78,2,5,6,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(79,2,6,1,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(80,2,6,2,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(81,2,6,3,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(82,2,6,4,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(83,2,6,5,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(84,2,6,6,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(85,2,7,1,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(86,2,7,2,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(87,2,7,3,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(88,2,7,4,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(89,2,7,5,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(90,2,7,6,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(91,2,8,1,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(92,2,8,2,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(93,2,8,3,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(94,2,8,4,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(95,2,8,5,3.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00'),(96,2,8,6,4.00,NULL,'2026-11-25 09:42:00','2026-11-25 09:42:00');
/*!40000 ALTER TABLE `evaluation_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `evaluations`
--

DROP TABLE IF EXISTS `evaluations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `evaluations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned NOT NULL,
  `evaluator_id` int(10) unsigned NOT NULL,
  `status` enum('belum_mengisi','draft','selesai') NOT NULL DEFAULT 'belum_mengisi',
  `notes` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_eval_period_evaluator` (`period_id`,`evaluator_id`),
  KEY `evaluations_evaluator_id_foreign` (`evaluator_id`),
  CONSTRAINT `evaluations_evaluator_id_foreign` FOREIGN KEY (`evaluator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `evaluations_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evaluations`
--

LOCK TABLES `evaluations` WRITE;
/*!40000 ALTER TABLE `evaluations` DISABLE KEYS */;
INSERT INTO `evaluations` VALUES (1,1,1,'selesai','Penilaian wawancara pimpinan lab dan evaluasi portofolio akademik telah selesai.','2026-11-25 08:30:00','2026-11-25 08:30:00','2026-11-25 08:30:00'),(2,1,2,'selesai','Penilaian microteaching dan penguasaan materi praktikum telah diverifikasi.','2026-11-25 09:42:00','2026-11-25 09:42:00','2026-11-25 09:42:00'),(3,1,3,'belum_mengisi',NULL,NULL,'2026-11-25 18:25:48','2026-11-25 18:25:48');
/*!40000 ALTER TABLE `evaluations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-11-25-000001','App\\Database\\Migrations\\CreateAlmaSchema','default','App',1795605948,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `moora_results`
--

DROP TABLE IF EXISTS `moora_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `moora_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `period_id` int(10) unsigned NOT NULL,
  `evaluator_id` int(10) unsigned NOT NULL,
  `candidate_id` int(10) unsigned NOT NULL,
  `benefit_value` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `cost_value` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `optimization_value` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `rank_position` int(10) unsigned NOT NULL DEFAULT 1,
  `calculated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_moora_period_eval_cand` (`period_id`,`evaluator_id`,`candidate_id`),
  KEY `moora_results_evaluator_id_foreign` (`evaluator_id`),
  KEY `moora_results_candidate_id_foreign` (`candidate_id`),
  KEY `period_id_evaluator_id_rank_position` (`period_id`,`evaluator_id`,`rank_position`),
  CONSTRAINT `moora_results_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `moora_results_evaluator_id_foreign` FOREIGN KEY (`evaluator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `moora_results_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `moora_results`
--

LOCK TABLES `moora_results` WRITE;
/*!40000 ALTER TABLE `moora_results` DISABLE KEYS */;
INSERT INTO `moora_results` VALUES (1,1,1,1,0.406246,0.000000,0.406246,1,'2026-11-25 18:25:49'),(2,1,1,2,0.389806,0.000000,0.389806,2,'2026-11-25 18:25:49'),(3,1,1,3,0.369075,0.000000,0.369075,3,'2026-11-25 18:25:49'),(4,1,1,4,0.360774,0.000000,0.360774,4,'2026-11-25 18:25:49'),(5,1,1,5,0.343806,0.000000,0.343806,5,'2026-11-25 18:25:49'),(6,1,1,6,0.328289,0.000000,0.328289,6,'2026-11-25 18:25:49'),(7,1,1,7,0.302928,0.000000,0.302928,7,'2026-11-25 18:25:49'),(8,1,1,8,0.289973,0.000000,0.289973,8,'2026-11-25 18:25:49'),(9,1,2,1,0.395469,0.000000,0.395469,1,'2026-11-25 18:25:49'),(10,1,2,3,0.390895,0.000000,0.390895,2,'2026-11-25 18:25:49'),(11,1,2,2,0.386654,0.000000,0.386654,3,'2026-11-25 18:25:49'),(12,1,2,5,0.361329,0.000000,0.361329,4,'2026-11-25 18:25:49'),(13,1,2,4,0.353180,0.000000,0.353180,5,'2026-11-25 18:25:49'),(14,1,2,6,0.327069,0.000000,0.327069,6,'2026-11-25 18:25:49'),(15,1,2,7,0.293595,0.000000,0.293595,7,'2026-11-25 18:25:49'),(16,1,2,8,0.284780,0.000000,0.284780,8,'2026-11-25 18:25:49');
/*!40000 ALTER TABLE `moora_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `period_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','consensus','decision') NOT NULL DEFAULT 'info',
  `action_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_period_id_foreign` (`period_id`),
  KEY `user_id_is_read` (`user_id`,`is_read`),
  CONSTRAINT `notifications_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `selection_periods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,1,'Penilaian Dosen Pengampu Selesai','Sinta Wulandari, M.Kom. telah mengirimkan penilaian individual untuk 8 kandidat. Menunggu 1 penilai lagi untuk Konsensus Borda.','success','konsensus-borda',0,'2026-11-25 09:42:00'),(2,1,1,'8 Kandidat Siap Dinilai','Koordinator Asisten telah memverifikasi 8 kandidat aktif pada periode Semester Ganjil 2025/2026.','info','kandidat',1,'2026-11-23 14:20:00'),(3,2,1,'Penilaian Anda Tersimpan','Peringkat MOORA individual Anda telah dihitung otomatis. Menunggu Koordinator Asisten menyelesaikan penilaian.','success','peringkat-moora',0,'2026-11-25 09:42:00'),(4,3,1,'Menunggu Penilaian Individual Anda','Kepala Laboratorium dan Dosen Pengampu telah menyelesaikan penilaian. Segera lengkapi penilaian Anda agar Konsensus Borda dapat dijalankan.','warning','penilaian-individual',0,'2026-11-25 09:42:00');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `can_crud_criteria` tinyint(1) NOT NULL DEFAULT 0,
  `can_edit_rubric` tinyint(1) NOT NULL DEFAULT 0,
  `can_crud_candidates` tinyint(1) NOT NULL DEFAULT 0,
  `can_run_consensus` tinyint(1) NOT NULL DEFAULT 0,
  `can_publish_decision` tinyint(1) NOT NULL DEFAULT 0,
  `can_manage_settings` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'kepala_lab','Kepala Laboratorium','Otoritas tertinggi laboratorium: mengelola kriteria & bobot, kandidat, menilai kandidat, menjalankan konsensus Borda, mempublikasikan SK keputusan, serta mengelola akun & periode.',1,1,1,1,1,1,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(2,'dosen_pengampu','Dosen Pengampu Praktikum','Penilai akademik praktikum: menyusun/memperbarui deskripsi & rubrik indikator kriteria akademik, meninjau profil kandidat, dan memberikan penilaian individual independen.',0,1,0,0,0,0,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(3,'koordinator_aslab','Koordinator Asisten Laboratorium','Pengelola operasional rekrutmen asisten: mengelola pendaftaran & CRUD data kandidat asisten, memverifikasi berkas, serta memberikan penilaian individual independen.',0,0,1,0,0,0,'2026-11-25 18:25:48','2026-11-25 18:25:48');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `selection_periods`
--

DROP TABLE IF EXISTS `selection_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `selection_periods` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `academic_year` varchar(30) NOT NULL,
  `semester` enum('Ganjil','Genap') NOT NULL DEFAULT 'Ganjil',
  `laboratory_name` varchar(150) NOT NULL DEFAULT 'Laboratorium Praktikum Sistem Informasi',
  `quota` int(10) unsigned NOT NULL DEFAULT 4,
  `status` enum('persiapan','penilaian','konsensus','dipublikasikan') NOT NULL DEFAULT 'penilaian',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `consensus_calculated_at` datetime DEFAULT NULL,
  `consensus_calculated_by` int(10) unsigned DEFAULT NULL,
  `decision_published_at` datetime DEFAULT NULL,
  `decision_published_by` int(10) unsigned DEFAULT NULL,
  `decision_number` varchar(100) DEFAULT NULL,
  `decision_notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `selection_periods_consensus_calculated_by_foreign` (`consensus_calculated_by`),
  KEY `selection_periods_decision_published_by_foreign` (`decision_published_by`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `selection_periods_consensus_calculated_by_foreign` FOREIGN KEY (`consensus_calculated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `selection_periods_decision_published_by_foreign` FOREIGN KEY (`decision_published_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `selection_periods`
--

LOCK TABLES `selection_periods` WRITE;
/*!40000 ALTER TABLE `selection_periods` DISABLE KEYS */;
INSERT INTO `selection_periods` VALUES (1,'Semester Ganjil 2025/2026','2025/2026','Ganjil','Laboratorium Sistem Informasi & Pemrograman',4,'penilaian',1,NULL,NULL,NULL,NULL,'SK/LAB-SI/2025/014','Penetapan asisten praktikum terpilih berdasarkan hasil agregasi GDSS MOORA dan Konsensus Borda Voting.','2026-11-25 18:25:48','2026-11-25 18:25:48');
/*!40000 ALTER TABLE `selection_periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(10) unsigned NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `greeting_name` varchar(80) DEFAULT NULL,
  `nip_nim` varchar(40) DEFAULT NULL,
  `initials` varchar(5) NOT NULL,
  `avatar_color` varchar(30) NOT NULL DEFAULT 'blue',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'kepalalab','ahmad.rizki@alma.ac.id','$2y$10$Nge2WWBe4SwogQBHKfVBfee8k8vlLN2NXxKDkgrsEOL87yx9xD3Hu','Dr. Ahmad Rizki, M.Kom.','Pak Ahmad','198204152008121002','AR','blue',1,NULL,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(2,2,'dosen','sinta.wulandari@alma.ac.id','$2y$10$Nge2WWBe4SwogQBHKfVBfee8k8vlLN2NXxKDkgrsEOL87yx9xD3Hu','Sinta Wulandari, M.Kom.','Bu Sinta','198907212015042001','SW','amber',1,NULL,'2026-11-25 18:25:48','2026-11-25 18:25:48'),(3,3,'koordinator','dimas.pratama@alma.ac.id','$2y$10$Nge2WWBe4SwogQBHKfVBfee8k8vlLN2NXxKDkgrsEOL87yx9xD3Hu','Dimas Pratama, S.Kom.','Kak Dimas','2010511004','DP','indigo',1,NULL,'2026-11-25 18:25:48','2026-11-25 18:25:48');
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

-- Dump completed on 2026-11-25  7:25:49
