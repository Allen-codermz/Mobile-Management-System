-- MySQL dump 10.13  Distrib 8.4.10, for Linux (x86_64)
--
-- Host: localhost    Database: celular
-- ------------------------------------------------------
-- Server version	8.4.10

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
-- Current Database: `celular`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `celular` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `celular`;

--
-- Table structure for table `Continente`
--

DROP TABLE IF EXISTS `Continente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Continente` (
  `codigoContinente` int NOT NULL AUTO_INCREMENT,
  `continente` varchar(40) NOT NULL,
  PRIMARY KEY (`codigoContinente`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Continente`
--

LOCK TABLES `Continente` WRITE;
/*!40000 ALTER TABLE `Continente` DISABLE KEYS */;
INSERT INTO `Continente` VALUES (1,'África'),(2,'América do Norte'),(3,'América do Sul'),(4,'Ásia'),(5,'Europa'),(6,'Oceânia');
/*!40000 ALTER TABLE `Continente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Pais`
--

DROP TABLE IF EXISTS `Pais`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Pais` (
  `codigoPais` int NOT NULL AUTO_INCREMENT,
  `pais` varchar(75) NOT NULL,
  `codigoContinente` int DEFAULT NULL,
  PRIMARY KEY (`codigoPais`),
  KEY `codigoContinente` (`codigoContinente`),
  CONSTRAINT `Pais_ibfk_1` FOREIGN KEY (`codigoContinente`) REFERENCES `Continente` (`codigoContinente`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Pais`
--

LOCK TABLES `Pais` WRITE;
/*!40000 ALTER TABLE `Pais` DISABLE KEYS */;
INSERT INTO `Pais` VALUES (1,'Moçambique',1),(2,'Angola',1),(3,'África do Sul',1),(4,'Zimbabwe',1),(5,'Tanzânia',1),(6,'Malawi',1),(7,'Zâmbia',1),(8,'Cabo Verde',1),(9,'Egipto',1),(10,'Nigéria',1),(11,'Estados Unidos',2),(12,'Canadá',2),(13,'México',2),(14,'Brasil',3),(15,'Argentina',3),(16,'Chile',3),(17,'Colômbia',3),(18,'China',4),(19,'Índia',4),(20,'Japão',4),(21,'Portugal',5),(22,'Espanha',5),(23,'França',5),(24,'Alemanha',5),(25,'Itália',5),(26,'Reino Unido',5),(28,'Nova Zelândia',6);
/*!40000 ALTER TABLE `Pais` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `celulares`
--

DROP TABLE IF EXISTS `celulares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `celulares` (
  `numeroDeSerie` int NOT NULL AUTO_INCREMENT,
  `preco` decimal(10,2) NOT NULL,
  `anoDeFabrico` year NOT NULL,
  `codigoMarca` int DEFAULT NULL,
  `codigoFabricante` int DEFAULT NULL,
  `codigoCor` int DEFAULT NULL,
  `codigoModelo` int DEFAULT NULL,
  PRIMARY KEY (`numeroDeSerie`),
  KEY `codigoCor` (`codigoCor`),
  KEY `codigoMarca` (`codigoMarca`),
  KEY `codigoModelo` (`codigoModelo`),
  KEY `codigoFabricante` (`codigoFabricante`),
  CONSTRAINT `celulares_ibfk_1` FOREIGN KEY (`codigoCor`) REFERENCES `cor` (`codigoCor`),
  CONSTRAINT `celulares_ibfk_2` FOREIGN KEY (`codigoMarca`) REFERENCES `marca` (`codigoMarca`),
  CONSTRAINT `celulares_ibfk_3` FOREIGN KEY (`codigoModelo`) REFERENCES `modelo` (`codigoModelo`),
  CONSTRAINT `celulares_ibfk_4` FOREIGN KEY (`codigoFabricante`) REFERENCES `fabricante` (`codigoFabricante`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `celulares`
--

LOCK TABLES `celulares` WRITE;
/*!40000 ALTER TABLE `celulares` DISABLE KEYS */;
INSERT INTO `celulares` VALUES (11,2000.00,2024,3,1,2,1),(12,2000.00,2023,6,2,4,3),(15,2000.00,2024,10,17,2,12);
/*!40000 ALTER TABLE `celulares` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cor`
--

DROP TABLE IF EXISTS `cor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cor` (
  `codigoCor` int NOT NULL AUTO_INCREMENT,
  `Cor` varchar(7) NOT NULL,
  `descricao` varchar(100) NOT NULL,
  PRIMARY KEY (`codigoCor`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cor`
--

LOCK TABLES `cor` WRITE;
/*!40000 ALTER TABLE `cor` DISABLE KEYS */;
INSERT INTO `cor` VALUES (2,'#f66151','Carnation'),(3,'#f6d32d','Saffron'),(4,'#c64600','Burnt Orange'),(5,'#ff7800','Heat Wave'),(8,'#57e389','Caribbean Green Pearl'),(9,'#f66151','Carnation'),(10,'#33d17a','Shamrock');
/*!40000 ALTER TABLE `cor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estado_civil`
--

DROP TABLE IF EXISTS `estado_civil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estado_civil` (
  `codigoEstadoCivil` int NOT NULL AUTO_INCREMENT,
  `estado_civil` varchar(50) NOT NULL,
  PRIMARY KEY (`codigoEstadoCivil`),
  UNIQUE KEY `estado_civil` (`estado_civil`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado_civil`
--

LOCK TABLES `estado_civil` WRITE;
/*!40000 ALTER TABLE `estado_civil` DISABLE KEYS */;
INSERT INTO `estado_civil` VALUES (2,'Casado'),(3,'Divorciado'),(1,'Solteiro'),(4,'Viúvo');
/*!40000 ALTER TABLE `estado_civil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fabricante`
--

DROP TABLE IF EXISTS `fabricante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fabricante` (
  `codigoFabricante` int NOT NULL AUTO_INCREMENT,
  `fabricante` varchar(30) NOT NULL,
  `codigoPais` int NOT NULL,
  PRIMARY KEY (`codigoFabricante`),
  KEY `codigoPais` (`codigoPais`),
  CONSTRAINT `fabricante_ibfk_1` FOREIGN KEY (`codigoPais`) REFERENCES `Pais` (`codigoPais`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fabricante`
--

LOCK TABLES `fabricante` WRITE;
/*!40000 ALTER TABLE `fabricante` DISABLE KEYS */;
INSERT INTO `fabricante` VALUES (1,'Apple',12),(2,'Samsung',18),(3,'Vivo',11),(14,'Motorola',21),(15,'OPPO',1),(16,'HUAWEI',15),(17,'ZTE',4);
/*!40000 ALTER TABLE `fabricante` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `codigoLog` int NOT NULL AUTO_INCREMENT,
  `codigoUsuario` int DEFAULT NULL,
  `acao` varchar(100) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `dataHora` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`codigoLog`),
  KEY `codigoUsuario` (`codigoUsuario`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`codigoUsuario`) REFERENCES `usuario` (`codigoUsuario`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=261 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (1,NULL,'LOGOUT','Terminou a sessão','2026-10-05 22:40:47'),(2,NULL,'LOGOUT','Terminou a sessão','2026-10-05 22:44:20'),(3,NULL,'LOGOUT','Terminou a sessão','2026-10-05 22:46:57'),(4,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-05 22:47:07'),(5,NULL,'EDITAR','Editou o fabricante: HTC Mobile, SA','2026-10-05 23:02:24'),(6,NULL,'APAGAR','Apagou o fabricante: Huawei Corp','2026-10-05 23:02:32'),(7,NULL,'EDITAR','Editou a marca: Redmi','2026-10-05 23:16:39'),(8,NULL,'LOGOUT','Terminou a sessão','2026-10-06 00:01:20'),(9,1,'LOGIN','Iniciou sessão no sistema','2026-10-06 00:01:38'),(10,1,'LOGOUT','Terminou a sessão','2026-10-06 00:02:34'),(11,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 08:04:16'),(12,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 08:04:16'),(13,2,'LOGOUT','Terminou a sessão','2026-10-06 08:14:18'),(14,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-06 08:14:38'),(15,NULL,'LOGOUT','Terminou a sessão','2026-10-06 08:18:26'),(16,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 08:20:02'),(17,2,'LOGOUT','Terminou a sessão','2026-10-06 08:41:21'),(18,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 08:41:55'),(19,2,'LOGOUT','Terminou a sessão','2026-10-06 09:43:08'),(20,1,'LOGIN','Iniciou sessão no sistema','2026-10-06 09:43:16'),(21,1,'LOGOUT','Terminou a sessão','2026-10-06 10:31:22'),(22,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 10:48:13'),(23,2,'LOGOUT','Terminou a sessão','2026-10-06 11:16:08'),(24,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-06 11:19:00'),(25,NULL,'LOGOUT','Terminou a sessão','2026-10-06 13:18:06'),(26,2,'LOGIN','Iniciou sessão no sistema','2026-10-06 13:18:32'),(27,1,'LOGIN','Iniciou sessão no sistema','2026-10-07 08:24:59'),(28,1,'LOGOUT','Terminou a sessão','2026-10-07 08:31:29'),(29,2,'LOGIN','Iniciou sessão no sistema','2026-10-07 10:39:18'),(30,2,'LOGOUT','Terminou a sessão','2026-10-07 10:56:00'),(31,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-07 10:56:23'),(32,NULL,'LOGOUT','Terminou a sessão','2026-10-07 10:59:54'),(33,2,'LOGIN','Iniciou sessão no sistema','2026-10-07 11:00:02'),(34,2,'LOGOUT','Terminou a sessão','2026-10-08 08:47:29'),(35,1,'LOGIN','Iniciou sessão no sistema','2026-10-08 08:55:36'),(36,1,'LOGOUT','Terminou a sessão','2026-10-08 08:55:58'),(37,2,'LOGIN','Iniciou sessão no sistema','2026-10-08 08:57:03'),(38,2,'APAGAR','Apagou o fabricante: Magesty','2026-10-08 12:13:24'),(39,2,'LOGOUT','Terminou a sessão','2026-10-08 13:37:40'),(40,2,'LOGIN','Iniciou sessão no sistema','2026-10-08 15:15:22'),(41,2,'LOGOUT','Terminou a sessão','2026-10-08 15:16:33'),(42,2,'LOGIN','Iniciou sessão no sistema','2026-10-08 15:16:57'),(43,2,'LOGOUT','Terminou a sessão','2026-10-08 15:17:41'),(44,1,'LOGIN','Iniciou sessão no sistema','2026-10-08 15:17:50'),(45,1,'LOGOUT','Terminou a sessão','2026-10-08 15:26:10'),(46,1,'LOGIN','Iniciou sessão no sistema','2026-10-08 15:26:47'),(47,1,'LOGOUT','Terminou a sessão','2026-10-08 15:27:06'),(48,1,'LOGIN','Iniciou sessão no sistema','2026-10-08 15:27:33'),(49,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 07:41:56'),(50,2,'LOGOUT','Terminou a sessão','2026-10-09 09:27:27'),(51,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 09:27:55'),(52,2,'LOGOUT','Terminou a sessão','2026-10-09 09:29:20'),(53,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 09:29:31'),(54,2,'LOGOUT','Terminou a sessão','2026-10-09 09:29:50'),(55,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 09:51:43'),(56,2,'LOGOUT','Terminou a sessão','2026-10-09 10:28:41'),(57,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 10:28:52'),(58,6,'LOGOUT','Terminou a sessão','2026-10-09 10:31:23'),(59,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 10:31:44'),(60,1,'LOGOUT','Terminou a sessão','2026-10-09 10:40:32'),(61,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 10:40:50'),(62,2,'LOGOUT','Terminou a sessão','2026-10-09 11:45:34'),(63,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 11:45:56'),(64,2,'LOGOUT','Terminou a sessão','2026-10-09 11:53:57'),(65,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 11:54:28'),(66,6,'LOGOUT','Terminou a sessão','2026-10-09 11:56:13'),(67,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 11:56:23'),(68,2,'LOGOUT','Terminou a sessão','2026-10-09 12:53:01'),(69,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 12:53:21'),(70,2,'LOGOUT','Terminou a sessão','2026-10-09 12:53:33'),(71,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 12:54:29'),(72,6,'LOGOUT','Terminou a sessão','2026-10-09 12:59:21'),(73,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 12:59:31'),(74,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 15:06:32'),(75,2,'LOGOUT','Terminou a sessão','2026-10-09 15:51:45'),(76,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 15:51:59'),(77,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:17:11'),(78,1,'LOGOUT','Terminou a sessão','2026-10-09 17:18:24'),(79,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:18:31'),(80,2,'LOGOUT','Terminou a sessão','2026-10-09 17:20:18'),(81,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:21:03'),(82,2,'LOGOUT','Terminou a sessão','2026-10-09 17:21:07'),(83,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:22:03'),(84,2,'LOGOUT','Terminou a sessão','2026-10-09 17:25:20'),(85,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:27:23'),(86,6,'EDITAR','Editou o fabricante: Apple','2026-10-09 17:28:54'),(87,6,'LOGOUT','Terminou a sessão','2026-10-09 17:29:01'),(88,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:29:53'),(89,2,'LOGOUT','Terminou a sessão','2026-10-09 17:30:59'),(90,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:31:17'),(91,7,'LOGOUT','Terminou a sessão','2026-10-09 17:32:11'),(92,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:32:21'),(93,7,'CRIAR','Criou o Modelo: A05','2026-10-09 17:34:56'),(94,7,'LOGOUT','Terminou a sessão','2026-10-09 17:37:37'),(95,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:39:49'),(96,2,'LOGOUT','Terminou a sessão','2026-10-09 17:40:14'),(97,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:40:22'),(98,6,'LOGOUT','Terminou a sessão','2026-10-09 17:40:57'),(99,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:41:07'),(100,6,'LOGOUT','Terminou a sessão','2026-10-09 17:41:18'),(101,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:41:31'),(102,1,'LOGOUT','Terminou a sessão','2026-10-09 17:42:43'),(103,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:42:52'),(104,6,'LOGOUT','Terminou a sessão','2026-10-09 17:43:39'),(105,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:45:04'),(106,2,'LOGOUT','Terminou a sessão','2026-10-09 17:45:22'),(107,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:45:35'),(108,7,'LOGOUT','Terminou a sessão','2026-10-09 17:46:17'),(109,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:46:27'),(110,7,'LOGOUT','Terminou a sessão','2026-10-09 17:48:03'),(111,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 17:48:18'),(112,2,'LOGOUT','Terminou a sessão','2026-10-09 17:59:58'),(113,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:00:10'),(114,7,'LOGOUT','Terminou a sessão','2026-10-09 18:00:16'),(115,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:01:46'),(116,2,'LOGOUT','Terminou a sessão','2026-10-09 18:03:25'),(117,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:05:25'),(118,2,'LOGOUT','Terminou a sessão','2026-10-09 18:05:33'),(119,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:05:42'),(120,6,'LOGOUT','Terminou a sessão','2026-10-09 18:06:57'),(121,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:07:17'),(122,6,'LOGOUT','Terminou a sessão','2026-10-09 18:07:34'),(123,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:08:01'),(124,1,'CRIAR','Criou a marca: Samsung','2026-10-09 18:09:38'),(125,1,'CRIAR','Criou o Modelo: A15','2026-10-09 18:09:52'),(126,1,'LOGOUT','Terminou a sessão','2026-10-09 18:10:23'),(127,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:11:31'),(128,2,'LOGOUT','Terminou a sessão','2026-10-09 18:11:43'),(129,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:11:54'),(130,7,'LOGOUT','Terminou a sessão','2026-10-09 18:13:43'),(131,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:13:52'),(132,7,'LOGOUT','Terminou a sessão','2026-10-09 18:14:43'),(133,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:14:54'),(134,7,'CRIAR','Criou a cor: #ff7800','2026-10-09 18:16:54'),(135,7,'CRIAR','Criou a marca: Redmi','2026-10-09 18:18:45'),(136,7,'CRIAR','Criou a marca: Redmi','2026-10-09 18:19:03'),(137,7,'CRIAR','Criou o Modelo: S 12','2026-10-09 18:19:44'),(138,7,'CRIAR','Criou o Modelo: S 21','2026-10-09 18:21:19'),(139,7,'LOGOUT','Terminou a sessão','2026-10-09 18:23:27'),(140,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:25:27'),(141,2,'LOGOUT','Terminou a sessão','2026-10-09 18:25:34'),(142,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:25:43'),(143,7,'LOGOUT','Terminou a sessão','2026-10-09 18:26:09'),(144,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:26:19'),(145,7,'LOGOUT','Terminou a sessão','2026-10-09 18:30:02'),(146,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:30:12'),(147,7,'LOGOUT','Terminou a sessão','2026-10-09 18:30:16'),(148,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:30:26'),(149,7,'LOGOUT','Terminou a sessão','2026-10-09 18:30:34'),(150,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:30:43'),(151,7,'LOGOUT','Terminou a sessão','2026-10-09 18:30:47'),(152,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:30:56'),(153,7,'LOGOUT','Terminou a sessão','2026-10-09 18:31:17'),(154,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:31:38'),(155,1,'LOGOUT','Terminou a sessão','2026-10-09 18:32:01'),(156,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:32:11'),(157,7,'LOGOUT','Terminou a sessão','2026-10-09 18:33:23'),(158,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:33:34'),(159,7,'LOGOUT','Terminou a sessão','2026-10-09 18:34:48'),(160,6,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:34:56'),(161,6,'LOGOUT','Terminou a sessão','2026-10-09 18:39:34'),(162,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 18:39:43'),(163,7,'APAGAR','Apagou o modelo: A15','2026-10-09 18:57:56'),(164,7,'APAGAR','Apagou o modelo: S 12','2026-10-09 19:02:17'),(165,7,'APAGAR','Apagou a marca: Samsung','2026-10-09 19:11:53'),(166,7,'APAGAR','Apagou o fabricante: Samsung','2026-10-09 19:12:01'),(167,7,'APAGAR','Apagou o fabricante: Samsung','2026-10-09 19:12:06'),(168,7,'EDITAR','Editou o fabricante: Apple','2026-10-09 19:14:17'),(169,7,'EDITAR','Editou o fabricante: Apple','2026-10-09 19:14:27'),(170,7,'EDITAR','Editou o fabricante: Apple','2026-10-09 19:14:38'),(171,7,'APAGAR','Apagou o fabricante: Mobilito','2026-10-09 19:14:45'),(172,7,'CRIAR','Criou o Modelo: S 21 Ultra','2026-10-09 19:15:42'),(173,7,'APAGAR','Apagou o modelo: S 21 Ultra','2026-10-09 19:15:48'),(174,7,'EDITAR','Editou  cor: #2ec27','2026-10-09 19:16:12'),(175,7,'APAGAR','Apagou a cor: #865e3c','2026-10-09 19:21:13'),(176,7,'APAGAR','Apagou a cor: #c01c28','2026-10-09 19:21:26'),(177,7,'LOGOUT','Terminou a sessão','2026-10-09 19:22:36'),(178,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 19:22:48'),(179,7,'APAGAR','Apagou o fabricante: Xiomi','2026-10-09 19:23:39'),(180,7,'EDITAR','Editou o fabricante: Xiaomi','2026-10-09 19:25:10'),(181,7,'EDITAR','Editou o fabricante: Xiaomi','2026-10-09 19:25:22'),(182,7,'APAGAR','Apagou o fabricante: Xiaomi','2026-10-09 19:26:44'),(183,7,'APAGAR','Apagou o fabricante: HTC Mobile, SA','2026-10-09 19:31:41'),(184,7,'EDITAR','Editou o fabricante: vivo','2026-10-09 19:33:32'),(185,7,'EDITAR','Editou o fabricante: Vivo','2026-10-09 19:34:31'),(186,7,'CRIAR','Criou o Modelo: Moto G54','2026-10-09 19:37:14'),(187,7,'CRIAR','Criou o Modelo: s12','2026-10-09 19:39:20'),(188,7,'EDITAR','Editou a marca: HUAWEI','2026-10-09 19:40:18'),(189,7,'EDITAR','Editou a marca: HUAWEI','2026-10-09 19:40:30'),(190,7,'CRIAR','Criou o Modelo: p40','2026-10-09 19:40:56'),(191,7,'EDITAR','Editou  cor: #f6615','2026-10-09 19:43:08'),(192,7,'EDITAR','Editou  cor: #f66151','2026-10-09 19:43:21'),(193,7,'LOGOUT','Terminou a sessão','2026-10-09 19:43:43'),(194,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 19:43:54'),(195,1,'LOGOUT','Terminou a sessão','2026-10-09 19:43:58'),(196,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 19:44:06'),(197,7,'LOGOUT','Terminou a sessão','2026-10-09 19:49:59'),(198,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 19:50:08'),(199,7,'LOGOUT','Terminou a sessão','2026-10-09 19:57:06'),(200,1,'LOGIN','Iniciou sessão no sistema','2026-10-09 19:58:36'),(201,1,'CRIAR','Criou o Modelo: 37A','2026-10-09 20:03:07'),(202,1,'CRIAR','Criou a cor: #c64600','2026-10-09 20:06:59'),(203,1,'LOGOUT','Terminou a sessão','2026-10-09 20:12:33'),(204,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 20:13:55'),(205,2,'LOGOUT','Terminou a sessão','2026-10-09 20:14:03'),(206,7,'LOGIN','Iniciou sessão no sistema','2026-10-09 20:14:37'),(207,7,'EDITAR','Editou o fabricante: Apple','2026-10-09 20:15:46'),(208,7,'EDITAR','Editou a marca: Samsung','2026-10-09 20:16:14'),(209,7,'EDITAR','Editou o modelo: S 20','2026-10-09 20:16:29'),(210,7,'LOGOUT','Terminou a sessão','2026-10-09 20:22:51'),(211,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 20:23:21'),(212,2,'LOGOUT','Terminou a sessão','2026-10-09 20:26:34'),(213,8,'LOGIN','Iniciou sessão no sistema','2026-10-09 20:26:51'),(214,8,'LOGOUT','Terminou a sessão','2026-10-09 20:27:27'),(215,2,'LOGIN','Iniciou sessão no sistema','2026-10-09 20:27:40'),(216,2,'LOGOUT','Terminou a sessão','2026-10-10 01:05:11'),(217,2,'LOGIN','Iniciou sessão no sistema','2026-10-10 01:05:30'),(218,2,'EDITAR','Editou  cor: #f66151','2026-10-10 06:19:30'),(219,2,'EDITAR','Editou o país: África do Sull','2026-10-10 07:09:50'),(220,2,'EDITAR','Editou o país: África do Sul','2026-10-10 07:09:59'),(221,2,'APAGAR','Apagou o país: Austrália','2026-10-10 07:10:10'),(222,2,'LOGOUT','Terminou a sessão','2026-10-10 09:57:00'),(223,6,'LOGIN','Iniciou sessão no sistema','2026-10-10 09:57:40'),(224,6,'EDITAR','Editou o modelo: 17 Pro Maxx','2026-10-10 10:19:01'),(225,6,'EDITAR','Editou o modelo: 17 Pro Max','2026-10-10 10:19:10'),(226,6,'APAGAR','Apagou o modelo: Moto G54','2026-10-10 10:19:24'),(227,6,'EDITAR','Editou a marca: HUAWEIi','2026-10-10 10:19:58'),(228,6,'LOGOUT','Terminou a sessão','2026-10-10 10:22:48'),(229,2,'LOGIN','Iniciou sessão no sistema','2026-10-10 10:22:59'),(230,2,'LOGIN','Iniciou sessão no sistema','2026-10-11 09:20:29'),(231,2,'LOGOUT','Terminou a sessão','2026-10-11 09:21:53'),(232,2,'LOGIN','Iniciou sessão no sistema','2026-10-11 09:22:13'),(233,2,'CRIAR','Criou o usuario: JoaoPessoa','2026-10-11 14:30:59'),(234,2,'LOGOUT','Terminou a sessão','2026-10-11 14:31:05'),(235,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-11 14:31:16'),(236,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-11 15:50:33'),(237,NULL,'CRIAR','Criou o continente: Allen','2026-10-11 15:58:01'),(238,NULL,'CRIAR','Criou o país: Dinis','2026-10-11 15:58:38'),(239,NULL,'APAGAR','Apagou o país: Dinis','2026-10-11 15:58:52'),(240,NULL,'APAGAR','Apagou o continente: Allen','2026-10-11 15:59:17'),(241,NULL,'LOGOUT','Terminou a sessão','2026-10-11 16:00:23'),(242,NULL,'LOGIN','Iniciou sessão no sistema','2026-10-11 16:00:32'),(243,2,'LOGIN','Iniciou sessão no sistema','2026-10-15 11:11:54'),(244,2,'CRIAR','Criou o fabricante: Honey','2026-10-15 11:14:09'),(245,2,'EDITAR','Editou o fabricante: Appleee','2026-10-15 11:14:24'),(246,2,'APAGAR','Apagou o fabricante: Honey','2026-10-15 11:25:57'),(247,2,'APAGAR','Apagou o fabricante: Samsung','2026-10-15 11:26:09'),(248,2,'APAGAR','Apagou o fabricante: Xiaomi','2026-10-15 11:26:11'),(249,2,'LOGIN','Iniciou sessão no sistema','2026-10-16 08:02:21'),(250,2,'CRIAR','Criou o fabricante: Huawei','2026-10-16 08:13:28'),(251,2,'APAGAR','Apagou o fabricante: Huawei','2026-10-16 08:13:34'),(252,2,'EDITAR','Editou o fabricante: Apple','2026-10-16 08:13:50'),(253,2,'LOGOUT','Terminou a sessão','2026-10-16 10:20:53'),(254,5,'LOGIN','Iniciou sessão no sistema','2026-10-16 10:21:20'),(255,5,'LOGOUT','Terminou a sessão','2026-10-16 10:33:39'),(256,2,'LOGIN','Iniciou sessão no sistema','2026-10-16 10:34:32'),(257,2,'LOGOUT','Terminou a sessão','2026-10-16 10:58:49'),(258,5,'LOGIN','Iniciou sessão no sistema','2026-10-16 10:59:11'),(259,5,'LOGOUT','Terminou a sessão','2026-10-16 10:59:32'),(260,2,'LOGIN','Iniciou sessão no sistema','2026-10-16 10:59:43');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marca`
--

DROP TABLE IF EXISTS `marca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marca` (
  `codigoMarca` int NOT NULL AUTO_INCREMENT,
  `marca` varchar(30) NOT NULL,
  `codigoFabricante` int NOT NULL,
  PRIMARY KEY (`codigoMarca`),
  KEY `codigoFabricante` (`codigoFabricante`),
  CONSTRAINT `marca_ibfk_1` FOREIGN KEY (`codigoFabricante`) REFERENCES `fabricante` (`codigoFabricante`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marca`
--

LOCK TABLES `marca` WRITE;
/*!40000 ALTER TABLE `marca` DISABLE KEYS */;
INSERT INTO `marca` VALUES (1,'Samsung',1),(3,'Redmi',3),(5,'Poco',3),(6,'Samsung',2),(7,'Motorola',14),(8,'OPPO',15),(9,'HUAWEIi',16),(10,'zTE',17);
/*!40000 ALTER TABLE `marca` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modelo`
--

DROP TABLE IF EXISTS `modelo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modelo` (
  `codigoModelo` int NOT NULL AUTO_INCREMENT,
  `modelo` varchar(30) DEFAULT NULL,
  `codigoMarca` int DEFAULT NULL,
  PRIMARY KEY (`codigoModelo`),
  KEY `codigoMarca` (`codigoMarca`),
  CONSTRAINT `modelo_ibfk_1` FOREIGN KEY (`codigoMarca`) REFERENCES `marca` (`codigoMarca`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modelo`
--

LOCK TABLES `modelo` WRITE;
/*!40000 ALTER TABLE `modelo` DISABLE KEYS */;
INSERT INTO `modelo` VALUES (1,'17 Pro Max',1),(3,'S 20',3),(7,'S 21',5),(10,'s12',8),(11,'p40',9),(12,'37A',10);
/*!40000 ALTER TABLE `modelo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfil`
--

DROP TABLE IF EXISTS `perfil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil` (
  `codigoPerfil` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`codigoPerfil`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfil`
--

LOCK TABLES `perfil` WRITE;
/*!40000 ALTER TABLE `perfil` DISABLE KEYS */;
INSERT INTO `perfil` VALUES (1,'operador'),(2,'superOperador'),(3,'administrador'),(4,'auditor');
/*!40000 ALTER TABLE `perfil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfil_permissao`
--

DROP TABLE IF EXISTS `perfil_permissao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil_permissao` (
  `codigoPerfil` int NOT NULL,
  `codigoPermissao` int NOT NULL,
  PRIMARY KEY (`codigoPerfil`,`codigoPermissao`),
  KEY `fk_perfil_permissao_permissao` (`codigoPermissao`),
  CONSTRAINT `fk_perfil_permissao_perfil` FOREIGN KEY (`codigoPerfil`) REFERENCES `perfil` (`codigoPerfil`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_perfil_permissao_permissao` FOREIGN KEY (`codigoPermissao`) REFERENCES `permissao` (`codigoPermissao`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfil_permissao`
--

LOCK TABLES `perfil_permissao` WRITE;
/*!40000 ALTER TABLE `perfil_permissao` DISABLE KEYS */;
INSERT INTO `perfil_permissao` VALUES (1,1),(2,1),(3,1),(4,1),(1,2),(2,2),(3,2),(4,2),(2,3),(3,3),(4,3),(2,4),(3,4),(4,4),(1,5),(2,5),(3,5),(4,5),(1,6),(2,6),(3,6),(4,6),(2,7),(3,7),(4,7),(2,8),(3,8),(4,8),(1,9),(2,9),(3,9),(4,9),(1,10),(2,10),(3,10),(4,10),(2,11),(3,11),(4,11),(2,12),(3,12),(4,12),(1,13),(2,13),(3,13),(4,13),(1,14),(2,14),(3,14),(4,14),(2,15),(3,15),(4,15),(2,16),(3,16),(4,16),(1,17),(2,17),(3,17),(4,17),(1,18),(2,18),(3,18),(4,18),(2,19),(3,19),(4,19),(2,20),(3,20),(4,20),(1,21),(2,21),(3,21),(4,21),(1,22),(2,22),(3,22),(4,22),(2,23),(3,23),(4,23),(2,24),(3,24),(4,24),(1,25),(2,25),(3,25),(4,25),(1,26),(2,26),(3,26),(4,26),(2,27),(3,27),(4,27),(2,28),(3,28),(4,28),(3,29),(3,30),(4,31);
/*!40000 ALTER TABLE `perfil_permissao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissao`
--

DROP TABLE IF EXISTS `permissao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissao` (
  `codigoPermissao` int NOT NULL AUTO_INCREMENT,
  `chave` varchar(100) NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  PRIMARY KEY (`codigoPermissao`),
  UNIQUE KEY `chave` (`chave`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissao`
--

LOCK TABLES `permissao` WRITE;
/*!40000 ALTER TABLE `permissao` DISABLE KEYS */;
INSERT INTO `permissao` VALUES (1,'celulares.listar','Consultar celulares','Celulares'),(2,'celulares.criar','Registar celulares','Celulares'),(3,'celulares.editar','Editar celulares','Celulares'),(4,'celulares.apagar','Apagar celulares','Celulares'),(5,'fabricantes.listar','Consultar fabricantes','Fabricantes'),(6,'fabricantes.criar','Registar fabricantes','Fabricantes'),(7,'fabricantes.editar','Editar fabricantes','Fabricantes'),(8,'fabricantes.apagar','Apagar fabricantes','Fabricantes'),(9,'marcas.listar','Consultar marcas','Marcas'),(10,'marcas.criar','Registar marcas','Marcas'),(11,'marcas.editar','Editar marcas','Marcas'),(12,'marcas.apagar','Apagar marcas','Marcas'),(13,'modelos.listar','Consultar modelos','Modelos'),(14,'modelos.criar','Registar modelos','Modelos'),(15,'modelos.editar','Editar modelos','Modelos'),(16,'modelos.apagar','Apagar modelos','Modelos'),(17,'cores.listar','Consultar cores','Cores'),(18,'cores.criar','Registar cores','Cores'),(19,'cores.editar','Editar cores','Cores'),(20,'cores.apagar','Apagar cores','Cores'),(21,'continentes.listar','Consultar continentes','Continentes'),(22,'continentes.criar','Registar continentes','Continentes'),(23,'continentes.editar','Editar continentes','Continentes'),(24,'continentes.apagar','Apagar continentes','Continentes'),(25,'paises.listar','Consultar países','Países'),(26,'paises.criar','Registar países','Países'),(27,'paises.editar','Editar países','Países'),(28,'paises.apagar','Apagar países','Países'),(29,'usuarios.gerir','Gerir utilizadores','Administração'),(30,'perfis.gerir','Gerir perfis e permissões','Administração'),(31,'logs.consultar','Consultar logs do sistema','Logs');
/*!40000 ALTER TABLE `permissao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `codigoUsuario` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(30) NOT NULL,
  `apelido` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contacto` int NOT NULL,
  `senha` varchar(255) NOT NULL,
  `codigoPerfil` int DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `genero` varchar(15) DEFAULT NULL,
  `bilhete_de_identidade` varchar(15) DEFAULT NULL,
  `codigoEstadoCivil` int DEFAULT NULL,
  `primeiro_acesso` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`codigoUsuario`),
  KEY `codigoPerfil` (`codigoPerfil`),
  KEY `fk_usuario_estado_civil` (`codigoEstadoCivil`),
  CONSTRAINT `fk_usuario_estado_civil` FOREIGN KEY (`codigoEstadoCivil`) REFERENCES `estado_civil` (`codigoEstadoCivil`),
  CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`codigoPerfil`) REFERENCES `perfil` (`codigoPerfil`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,'Allen','Dinis','allen@gmail.com',841234567,'$2y$10$gKJU8vlDzk.MSENNNqF0vewniu0/9OalepIjBkTo7ylBFwaReWge.',1,'allen','Masculino','110100123456A',1,0),(2,'Admin','Admin','Admin@gmail.com',848484848,'$2y$10$z.voeZW4z6tTU4lJjGSjnOSMWQ0mTFdYpDah.5BRn9vfVFqMRtMxi',3,'Admin','Masculino','110100123457B',2,0),(5,'Miguel','Nhane','Miguel@gmail.com',871234567,'$2y$10$267UfcnONFkjk6On8FJwg.mq9usnSPT0wtf6Nit8ObencWRMDqkFG',1,'Miguelito','Masculino','110100123460E',1,0),(6,'Aline','Rocha','Aline@gmail.com',832345678,'$2y$10$JbvnFmuUsBbsWWDG5RVdWOFCmvkMj73D12TBl4SCBFKfa.ztkwT5m',4,'AlineRocha','Feminino','110124798124B',1,1),(7,'Carlos','Mahemba','carlos@gmail.com',840000000,'$2y$10$idmFFsr1MNPIX8JzSY1fruc2SCcjMk5rj//lz5ZmJ8tHeU7MtA88K',3,'CarlosM','Masculino','123456789111B',1,0),(8,'Fernando','Langa','FLanga@gmail.com',871234567,'$2y$10$x1E63kX91U4muv2AJQ1o9uJMXqrJLR.KpI4IW77UnQL1Xep.YghPq',1,'FLanga','Masculino','110124798124B',2,1);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-16 11:25:39
