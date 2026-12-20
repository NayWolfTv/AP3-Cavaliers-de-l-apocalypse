-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 01 déc. 2025 à 14:16
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ap3`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `IDCATEGORIE` int NOT NULL AUTO_INCREMENT,
  `LIBELCATEGORIE` text NOT NULL,
  PRIMARY KEY (`IDCATEGORIE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `club`
--

DROP TABLE IF EXISTS `club`;
CREATE TABLE IF NOT EXISTS `club` (
  `IDCLUB` int NOT NULL AUTO_INCREMENT,
  `IDLIGUE` int NOT NULL,
  `NOMCLUB` varchar(50) NOT NULL,
  PRIMARY KEY (`IDCLUB`),
  KEY `I_FK_CLUB_LIGUE` (`IDLIGUE`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligue`
--

DROP TABLE IF EXISTS `ligue`;
CREATE TABLE IF NOT EXISTS `ligue` (
  `IDLIGUE` int NOT NULL AUTO_INCREMENT,
  `NOMLIGUE` varchar(50) NOT NULL,
  PRIMARY KEY (`IDLIGUE`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

DROP TABLE IF EXISTS `membre`;
CREATE TABLE IF NOT EXISTS `membre` (
  `IDMEMBRE` int NOT NULL AUTO_INCREMENT,
  `IDCLUB` int NOT NULL,
  `IDFFEMEMBRE` char(10) DEFAULT NULL,
  `IDFIDEMEMBRE` varchar(20) DEFAULT NULL,
  `NOMMEMBRE` varchar(50) NOT NULL,
  `PRENOMEMBRE` varchar(50) NOT NULL,
  `ANAISSMEMBRE` varchar(4) DEFAULT NULL,
  `EMAILMEMBRE` varchar(255) DEFAULT NULL,
  `TELMEMBRE` varchar(10) DEFAULT NULL,
  `ELOMEMBRE` bigint DEFAULT NULL,
  `RAPIDEMEMBRE` bigint DEFAULT NULL,
  `BLITZMEMBRE` bigint DEFAULT NULL,
  `IDCATEGORIE` int NOT NULL,
  PRIMARY KEY (`IDMEMBRE`),
  KEY `I_FK_MEMBRE_CLUB` (`IDCLUB`),
  KEY `IDCATEGORIE` (`IDCATEGORIE`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
