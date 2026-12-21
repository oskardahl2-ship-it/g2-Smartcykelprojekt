-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Vært: 127.0.0.1:3306
-- Genereringstid: 20. 12 2026 kl. 11:43:02
-- Serverversion: 9.7.4
-- PHP-version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scs`
--
CREATE DATABASE IF NOT EXISTS `scs` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_da_0900_ai_ci;
USE `scs`;

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `dht11`
--

DROP TABLE IF EXISTS `dht11`;
CREATE TABLE IF NOT EXISTS `dht11` (
  `id` int NOT NULL AUTO_INCREMENT,
  `temperatur` int NOT NULL,
  `humidity` int NOT NULL,
  `dato_tid` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_da_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `gps`
--

DROP TABLE IF EXISTS `gps`;
CREATE TABLE IF NOT EXISTS `gps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `longitude` int NOT NULL,
  `latitude` int NOT NULL,
  `dato_tid` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fart` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_da_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `hcsr04`
--

DROP TABLE IF EXISTS `hcsr04`;
CREATE TABLE IF NOT EXISTS `hcsr04` (
  `id` int NOT NULL AUTO_INCREMENT,
  `afstand` decimal(10,0) NOT NULL,
  `dato_tid` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_da_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur-dump for tabellen `mpu6050`
--

DROP TABLE IF EXISTS `mpu6050`;
CREATE TABLE IF NOT EXISTS `mpu6050` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tilt` varchar(50) COLLATE utf8mb4_da_0900_ai_ci NOT NULL,
  `dato_tid` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_da_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
