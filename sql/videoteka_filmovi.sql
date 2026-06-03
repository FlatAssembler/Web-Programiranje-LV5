-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 02:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `videoteka_filmovi`
--
CREATE DATABASE IF NOT EXISTS `videoteka_filmovi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `videoteka_filmovi`;

-- --------------------------------------------------------

--
-- Table structure for table `aktivacija`
--

DROP TABLE IF EXISTS `aktivacija`;
CREATE TABLE IF NOT EXISTS `aktivacija` (
  `id_aktivacija` int(11) NOT NULL AUTO_INCREMENT,
  `id_korisnik` int(11) NOT NULL,
  `aktivacijski_kod` varchar(100) NOT NULL,
  `datum_kreiranja` datetime NOT NULL,
  `datum_aktivacije` datetime DEFAULT NULL,
  `iskoristen` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_aktivacija`),
  UNIQUE KEY `aktivacijski_kod` (`aktivacijski_kod`),
  KEY `fk_aktivacija_korisnik` (`id_korisnik`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aktivacija`
--

INSERT INTO `aktivacija` (`id_aktivacija`, `id_korisnik`, `aktivacijski_kod`, `datum_kreiranja`, `datum_aktivacije`, `iskoristen`) VALUES
(3, 14, '31bc52725ae1ca667fe68fb85e839a838dfad7806790a678551caa5f083ef080', '2026-06-01 14:29:12', '2026-06-01 14:30:02', 1),
(4, 15, '92921282456ea4088a4addcac377a4b7ddb8423efb54dd46acf3246e4b886be0', '2026-06-02 12:07:42', '2026-06-02 12:08:14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `filmovi`
--

DROP TABLE IF EXISTS `filmovi`;
CREATE TABLE IF NOT EXISTS `filmovi` (
  `id_film` int(11) NOT NULL AUTO_INCREMENT,
  `naslov` varchar(255) NOT NULL,
  `godina` smallint(6) NOT NULL,
  `trajanje` smallint(6) NOT NULL,
  `opis` text DEFAULT NULL,
  `slika` varchar(255) DEFAULT NULL,
  `id_zemlja` int(11) NOT NULL,
  `id_reziser` int(11) NOT NULL,
  `datum_unosa` datetime NOT NULL DEFAULT current_timestamp(),
  `aktivan` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_film`),
  KEY `fk_film_zemlja` (`id_zemlja`),
  KEY `fk_film_reziser` (`id_reziser`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `filmovi`
--

INSERT INTO `filmovi` (`id_film`, `naslov`, `godina`, `trajanje`, `opis`, `slika`, `id_zemlja`, `id_reziser`, `datum_unosa`, `aktivan`) VALUES
(1, 'The Shawshank Redemption', 1994, 142, NULL, NULL, 1, 1, '2026-05-29 15:54:49', 1),
(2, 'The Godfather', 1972, 175, NULL, NULL, 1, 2, '2026-05-29 15:54:49', 1),
(3, 'The Dark Knight', 2008, 152, NULL, NULL, 2, 3, '2026-05-29 15:54:49', 1),
(4, 'Schindler\'s List', 1993, 195, NULL, NULL, 1, 4, '2026-05-29 15:54:49', 1),
(5, '12 Angry Men', 1957, 96, NULL, NULL, 1, 5, '2026-05-29 15:54:49', 1),
(6, 'Pulp Fiction', 1994, 154, NULL, NULL, 1, 6, '2026-05-29 15:54:49', 1),
(7, 'The Lord of the Rings: The Return of the King', 2003, 201, NULL, NULL, 9, 7, '2026-05-29 15:54:49', 1),
(8, 'Il Buono, il Brutto, il Cattivo', 1966, 161, NULL, NULL, 3, 8, '2026-05-29 15:54:49', 1),
(9, 'Fight Club', 1999, 139, NULL, NULL, 1, 9, '2026-05-29 15:54:49', 1),
(10, 'Inception', 2010, 148, NULL, NULL, 1, 3, '2026-05-29 15:54:49', 1),
(11, 'The Matrix', 1999, 136, NULL, NULL, 1, 10, '2026-05-29 15:54:49', 1),
(12, 'Goodfellas', 1990, 145, NULL, NULL, 1, 11, '2026-05-29 15:54:49', 1),
(13, 'One Flew Over the Cuckoo\'s Nest', 1975, 133, NULL, NULL, 1, 12, '2026-05-29 15:54:49', 1),
(14, 'Seven Samurai', 1954, 207, NULL, NULL, 4, 13, '2026-05-29 15:54:49', 1),
(15, 'Se7en', 1995, 127, NULL, NULL, 1, 9, '2026-05-29 15:54:49', 1),
(16, 'The Silence of the Lambs', 1991, 118, NULL, NULL, 1, 14, '2026-05-29 15:54:49', 1),
(17, 'City of God', 2002, 130, NULL, NULL, 5, 15, '2026-05-29 15:54:49', 1),
(18, 'Life Is Beautiful Now', 2000, 118, 'Zanimljov!', NULL, 3, 16, '2026-05-29 15:54:49', 1),
(19, 'Interstellar', 2014, 169, NULL, NULL, 1, 3, '2026-05-29 15:54:49', 1),
(20, 'Saving Private Ryan', 1998, 169, NULL, NULL, 1, 4, '2026-05-29 15:54:49', 1),
(21, 'Parasite', 2019, 132, NULL, NULL, 8, 17, '2026-05-29 15:54:49', 1),
(22, 'The Green Mile', 1999, 189, NULL, NULL, 1, 1, '2026-05-29 15:54:49', 1),
(23, 'Star Wars: Episode IV - A New Hope', 1977, 121, NULL, NULL, 1, 18, '2026-05-29 15:54:49', 1),
(24, 'Terminator 2: Judgment Day', 1991, 137, NULL, NULL, 1, 19, '2026-05-29 15:54:49', 1),
(25, 'Back to the Future', 1985, 116, NULL, NULL, 1, 20, '2026-05-29 15:54:49', 1),
(26, 'The Pianist', 2002, 150, NULL, NULL, 6, 21, '2026-05-29 15:54:49', 1),
(27, 'Psycho', 1960, 109, NULL, NULL, 1, 22, '2026-05-29 15:54:49', 1),
(28, 'Gladiator', 2000, 155, NULL, 'gladiator.png', 1, 23, '2026-05-29 15:54:49', 1),
(29, 'The Lion King', 1994, 88, NULL, NULL, 1, 24, '2026-05-29 15:54:49', 1),
(30, 'The Departed', 2006, 151, NULL, NULL, 1, 11, '2026-05-29 15:54:49', 1),
(31, '12 Rounds', 2009, 154, 'Otkrivanje korupcije u stanici i pucnjava!', NULL, 1, 18, '2026-05-30 13:45:47', 1),
(34, 'Shelter', 2025, 147, 'Nepravedna osuda!', NULL, 2, 12, '2026-05-30 14:03:32', 1),
(35, 'True Lies', 2001, 135, 'Arnold je špijun a obitelj za to ne zna.', NULL, 10, 25, '2026-05-30 18:36:26', 1),
(36, 'The Beekiper', 2024, 142, '', NULL, 2, 26, '2026-05-30 18:38:16', 1),
(38, 'Olympust has fallen', 2013, 139, 'Pad bijele kuće.', NULL, 1, 27, '2026-06-01 12:41:36', 1),
(42, 'Greenland: Posljenje utočište', 2020, 119, 'Nestanak svijeta!', 'film_6a1d951b8f0f12.60559549.png', 1, 29, '2026-06-01 16:20:11', 1);

-- --------------------------------------------------------

--
-- Table structure for table `film_zanr`
--

DROP TABLE IF EXISTS `film_zanr`;
CREATE TABLE IF NOT EXISTS `film_zanr` (
  `id_film` int(11) NOT NULL,
  `id_zanr` int(11) NOT NULL,
  PRIMARY KEY (`id_film`,`id_zanr`),
  KEY `fk_fz_zanr` (`id_zanr`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_zanr`
--

INSERT INTO `film_zanr` (`id_film`, `id_zanr`) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 2),
(3, 3),
(4, 1),
(4, 5),
(5, 1),
(5, 2),
(6, 1),
(6, 2),
(7, 3),
(7, 4),
(8, 8),
(9, 1),
(10, 3),
(10, 4),
(11, 3),
(11, 7),
(12, 2),
(12, 5),
(13, 1),
(14, 1),
(14, 3),
(15, 1),
(15, 2),
(16, 1),
(16, 2),
(17, 1),
(17, 2),
(18, 1),
(18, 6),
(19, 1),
(19, 4),
(20, 1),
(20, 9),
(21, 1),
(21, 10),
(22, 1),
(22, 2),
(23, 3),
(23, 4),
(24, 3),
(24, 7),
(25, 4),
(25, 6),
(26, 1),
(26, 5),
(27, 12),
(27, 13),
(28, 3),
(28, 4),
(29, 4),
(29, 11),
(30, 1),
(30, 2),
(31, 2),
(31, 3),
(34, 2),
(34, 3),
(34, 4),
(35, 2),
(35, 3),
(35, 6),
(36, 3),
(38, 3),
(38, 10),
(42, 3),
(42, 7);

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

DROP TABLE IF EXISTS `korisnici`;
CREATE TABLE IF NOT EXISTS `korisnici` (
  `id_korisnik` int(11) NOT NULL AUTO_INCREMENT,
  `ime` varchar(50) NOT NULL,
  `prezime` varchar(50) NOT NULL,
  `korisnicko_ime` varchar(50) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `lozinka_hash` varchar(255) NOT NULL,
  `uloga` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `datum_registracije` datetime NOT NULL DEFAULT current_timestamp(),
  `zadnja_prijava` datetime DEFAULT NULL,
  PRIMARY KEY (`id_korisnik`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`id_korisnik`, `ime`, `prezime`, `korisnicko_ime`, `email`, `lozinka_hash`, `uloga`, `status`, `datum_registracije`, `zadnja_prijava`) VALUES
(1, 'Admin', 'Administrator', 'admin', 'admin@videoteka.hr', '$2y$10$iFB4wNS7.6XVakulULTOA.d3Di5kMp/B97wc5nsOxaPGh.WyXaKVq', 'admin', 1, '2026-05-29 16:11:14', '2026-06-02 14:30:03'),
(2, 'Marko', 'Marić', 'mmaric', 'marko@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(3, 'Ivana', 'Ivić', 'iivic', 'ivana@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(4, 'Pero', 'Perić', 'pperic', 'pero@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', '2026-06-01 15:12:15'),
(5, 'Ana', 'Anić', 'aanic', 'ana@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(6, 'Ivan', 'Horvat', 'ihorvat', 'ivan@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(7, 'Maja', 'Kovač', 'mkovac', 'maja@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', '2026-06-02 14:30:47'),
(8, 'Petra', 'Novak', 'pnovak', 'petra@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(9, 'Tomislav', 'Babić', 'tbabic', 'tomislav@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(10, 'Luka', 'Jurić', 'ljuric', 'luka@test.hr', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-05-29 16:11:14', NULL),
(11, 'Sara', 'Božić', 'sbozic', 'sara@test.hr', '$2y$10$iFB4wNS7.6XVakulULTOA.d3Di5kMp/B97wc5nsOxaPGh.WyXaKVq', 'admin', 1, '2026-05-29 16:11:14', '2026-06-02 12:19:26'),
(14, 'Boro', 'Boric', 'bboric', 'egl.seminar@gmail.com', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 0, '2026-06-01 14:29:12', '2026-06-02 12:06:23'),
(15, 'Cero', 'Cerovic', 'ccerovic', 'ceroviccero41@gmail.com', '$2y$10$HSqRn2LQ/DdgwIqNty39W..MYAIKqlvWow7lUTElXaHxlTJGa5AOK', 'user', 1, '2026-06-02 12:07:42', '2026-06-02 12:08:26');

-- --------------------------------------------------------

--
-- Table structure for table `ocjene`
--

DROP TABLE IF EXISTS `ocjene`;
CREATE TABLE IF NOT EXISTS `ocjene` (
  `id_ocjena` int(11) NOT NULL AUTO_INCREMENT,
  `id_film` int(11) NOT NULL,
  `id_korisnik` int(11) NOT NULL,
  `ocjena` decimal(3,1) NOT NULL,
  `datum_ocjene` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ocjena`),
  UNIQUE KEY `id_film` (`id_film`,`id_korisnik`),
  KEY `fk_ocjena_korisnik` (`id_korisnik`)
) ENGINE=InnoDB AUTO_INCREMENT=323 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ocjene`
--

INSERT INTO `ocjene` (`id_ocjena`, `id_film`, `id_korisnik`, `ocjena`, `datum_ocjene`) VALUES
(11, 1, 1, 9.0, '2026-05-29 16:11:25'),
(12, 1, 2, 9.5, '2026-05-29 16:11:25'),
(13, 1, 3, 9.0, '2026-05-29 16:11:25'),
(14, 1, 4, 9.5, '2026-05-29 16:11:25'),
(15, 1, 5, 9.0, '2026-05-29 16:11:25'),
(16, 1, 6, 9.5, '2026-05-29 16:11:25'),
(17, 1, 7, 9.0, '2026-05-29 16:11:25'),
(18, 1, 8, 9.5, '2026-05-29 16:11:25'),
(19, 1, 9, 9.0, '2026-05-29 16:11:25'),
(20, 1, 10, 9.5, '2026-05-29 16:11:25'),
(21, 2, 1, 9.0, '2026-05-29 16:11:46'),
(22, 2, 2, 9.0, '2026-05-29 16:11:46'),
(23, 2, 3, 9.5, '2026-05-29 16:11:46'),
(24, 2, 4, 9.0, '2026-05-29 16:11:46'),
(25, 2, 5, 9.5, '2026-05-29 16:11:46'),
(26, 2, 6, 9.0, '2026-05-29 16:11:46'),
(27, 2, 7, 9.5, '2026-05-29 16:11:46'),
(28, 2, 8, 9.0, '2026-05-29 16:11:46'),
(29, 2, 9, 9.5, '2026-05-29 16:11:46'),
(30, 2, 10, 9.0, '2026-05-29 16:11:46'),
(31, 3, 1, 9.0, '2026-05-29 16:14:11'),
(32, 3, 2, 9.0, '2026-05-29 16:14:11'),
(33, 3, 3, 9.0, '2026-05-29 16:14:11'),
(34, 3, 4, 9.5, '2026-05-29 16:14:11'),
(35, 3, 5, 9.0, '2026-05-29 16:14:11'),
(36, 3, 6, 9.0, '2026-05-29 16:14:11'),
(37, 3, 7, 9.0, '2026-05-29 16:14:11'),
(38, 3, 8, 8.5, '2026-05-29 16:14:11'),
(39, 3, 9, 9.0, '2026-05-29 16:14:11'),
(40, 3, 10, 9.0, '2026-05-29 16:14:11'),
(41, 4, 1, 9.0, '2026-05-29 16:14:20'),
(42, 4, 2, 9.5, '2026-05-29 16:14:20'),
(43, 4, 3, 9.0, '2026-05-29 16:14:20'),
(44, 4, 4, 9.0, '2026-05-29 16:14:20'),
(45, 4, 5, 9.0, '2026-05-29 16:14:20'),
(46, 4, 6, 8.5, '2026-05-29 16:14:20'),
(47, 4, 7, 9.0, '2026-05-29 16:14:20'),
(48, 4, 8, 9.0, '2026-05-29 16:14:20'),
(49, 4, 9, 9.0, '2026-05-29 16:14:20'),
(50, 4, 10, 9.0, '2026-05-29 16:14:20'),
(51, 5, 1, 9.0, '2026-05-29 16:14:29'),
(52, 5, 2, 9.0, '2026-05-29 16:14:29'),
(53, 5, 3, 9.5, '2026-05-29 16:14:29'),
(54, 5, 4, 9.0, '2026-05-29 16:14:29'),
(55, 5, 5, 8.5, '2026-05-29 16:14:29'),
(56, 5, 6, 9.0, '2026-05-29 16:14:29'),
(57, 5, 7, 9.0, '2026-05-29 16:14:29'),
(58, 5, 8, 9.0, '2026-05-29 16:14:29'),
(59, 5, 9, 9.0, '2026-05-29 16:14:29'),
(60, 5, 10, 9.0, '2026-05-29 16:14:29'),
(61, 6, 1, 9.0, '2026-05-29 16:14:38'),
(62, 6, 2, 9.0, '2026-05-29 16:14:38'),
(63, 6, 3, 8.5, '2026-05-29 16:14:38'),
(64, 6, 4, 9.0, '2026-05-29 16:14:38'),
(65, 6, 5, 9.0, '2026-05-29 16:14:38'),
(66, 6, 6, 9.0, '2026-05-29 16:14:38'),
(67, 6, 7, 8.5, '2026-05-29 16:14:38'),
(68, 6, 8, 9.0, '2026-05-29 16:14:38'),
(69, 6, 9, 9.0, '2026-05-29 16:14:38'),
(70, 6, 10, 9.0, '2026-05-29 16:14:38'),
(71, 7, 1, 9.0, '2026-05-29 16:14:47'),
(72, 7, 2, 9.5, '2026-05-29 16:14:47'),
(73, 7, 3, 9.0, '2026-05-29 16:14:47'),
(74, 7, 4, 9.0, '2026-05-29 16:14:47'),
(75, 7, 5, 9.0, '2026-05-29 16:14:47'),
(76, 7, 6, 9.0, '2026-05-29 16:14:47'),
(77, 7, 7, 9.0, '2026-05-29 16:14:47'),
(78, 7, 8, 8.5, '2026-05-29 16:14:47'),
(79, 7, 9, 9.0, '2026-05-29 16:14:47'),
(80, 7, 10, 9.0, '2026-05-29 16:14:47'),
(81, 8, 1, 9.0, '2026-05-29 16:16:08'),
(82, 8, 2, 9.0, '2026-05-29 16:16:08'),
(83, 8, 3, 8.5, '2026-05-29 16:16:08'),
(84, 8, 4, 9.0, '2026-05-29 16:16:08'),
(85, 8, 5, 8.5, '2026-05-29 16:16:08'),
(86, 8, 6, 9.0, '2026-05-29 16:16:08'),
(87, 8, 7, 9.0, '2026-05-29 16:16:08'),
(88, 8, 8, 8.5, '2026-05-29 16:16:08'),
(89, 8, 9, 9.0, '2026-05-29 16:16:08'),
(90, 8, 10, 8.5, '2026-05-29 16:16:08'),
(91, 9, 1, 9.0, '2026-05-29 16:16:08'),
(92, 9, 2, 8.5, '2026-05-29 16:16:08'),
(93, 9, 3, 9.0, '2026-05-29 16:16:08'),
(94, 9, 4, 9.0, '2026-05-29 16:16:08'),
(95, 9, 5, 8.5, '2026-05-29 16:16:08'),
(96, 9, 6, 9.0, '2026-05-29 16:16:08'),
(97, 9, 7, 9.0, '2026-05-29 16:16:08'),
(98, 9, 8, 8.5, '2026-05-29 16:16:08'),
(99, 9, 9, 9.0, '2026-05-29 16:16:08'),
(100, 9, 10, 8.5, '2026-05-29 16:16:08'),
(101, 10, 1, 9.0, '2026-05-29 16:16:08'),
(102, 10, 2, 9.0, '2026-05-29 16:16:08'),
(103, 10, 3, 8.5, '2026-05-29 16:16:08'),
(104, 10, 4, 9.0, '2026-05-29 16:16:08'),
(105, 10, 5, 8.5, '2026-05-29 16:16:08'),
(106, 10, 6, 9.0, '2026-05-29 16:16:08'),
(107, 10, 7, 9.0, '2026-05-29 16:16:08'),
(108, 10, 8, 8.5, '2026-05-29 16:16:08'),
(109, 10, 9, 9.0, '2026-05-29 16:16:08'),
(110, 10, 10, 8.5, '2026-05-29 16:16:08'),
(111, 11, 1, 9.0, '2026-05-29 16:16:08'),
(112, 11, 2, 8.5, '2026-05-29 16:16:08'),
(113, 11, 3, 9.0, '2026-05-29 16:16:08'),
(114, 11, 4, 8.5, '2026-05-29 16:16:08'),
(115, 11, 5, 9.0, '2026-05-29 16:16:08'),
(116, 11, 6, 8.5, '2026-05-29 16:16:08'),
(117, 11, 7, 9.0, '2026-05-29 16:16:08'),
(118, 11, 8, 8.5, '2026-05-29 16:16:08'),
(119, 11, 9, 9.0, '2026-05-29 16:16:08'),
(120, 11, 10, 8.5, '2026-05-29 16:16:08'),
(121, 12, 1, 9.0, '2026-05-29 16:16:08'),
(122, 12, 2, 8.5, '2026-05-29 16:16:08'),
(123, 12, 3, 9.0, '2026-05-29 16:16:08'),
(124, 12, 4, 8.5, '2026-05-29 16:16:08'),
(125, 12, 5, 9.0, '2026-05-29 16:16:08'),
(126, 12, 6, 8.5, '2026-05-29 16:16:08'),
(127, 12, 7, 9.0, '2026-05-29 16:16:08'),
(128, 12, 8, 8.5, '2026-05-29 16:16:08'),
(129, 12, 9, 9.0, '2026-05-29 16:16:08'),
(130, 12, 10, 8.5, '2026-05-29 16:16:08'),
(131, 13, 1, 9.0, '2026-05-29 16:17:33'),
(132, 13, 2, 8.5, '2026-05-29 16:17:33'),
(133, 13, 3, 9.0, '2026-05-29 16:17:33'),
(134, 13, 4, 8.5, '2026-05-29 16:17:33'),
(135, 13, 5, 9.0, '2026-05-29 16:17:33'),
(136, 13, 6, 8.5, '2026-05-29 16:17:33'),
(137, 13, 7, 5.0, '2026-06-02 14:32:05'),
(138, 13, 8, 8.5, '2026-05-29 16:17:33'),
(139, 13, 9, 9.0, '2026-05-29 16:17:33'),
(140, 13, 10, 8.5, '2026-05-29 16:17:33'),
(141, 14, 1, 8.5, '2026-05-29 16:17:33'),
(142, 14, 2, 8.5, '2026-05-29 16:17:33'),
(143, 14, 3, 9.0, '2026-05-29 16:17:33'),
(144, 14, 4, 8.5, '2026-05-29 16:17:33'),
(145, 14, 5, 8.5, '2026-05-29 16:17:33'),
(146, 14, 6, 9.0, '2026-05-29 16:17:33'),
(147, 14, 7, 8.5, '2026-05-29 16:17:33'),
(148, 14, 8, 8.5, '2026-05-29 16:17:33'),
(149, 14, 9, 9.0, '2026-05-29 16:17:33'),
(150, 14, 10, 8.5, '2026-05-29 16:17:33'),
(151, 15, 1, 8.5, '2026-05-29 16:17:33'),
(152, 15, 2, 9.0, '2026-05-29 16:17:33'),
(153, 15, 3, 8.5, '2026-05-29 16:17:33'),
(154, 15, 4, 8.5, '2026-05-29 16:17:33'),
(155, 15, 5, 9.0, '2026-05-29 16:17:33'),
(156, 15, 6, 8.5, '2026-05-29 16:17:33'),
(157, 15, 7, 8.5, '2026-05-29 16:17:33'),
(158, 15, 8, 9.0, '2026-05-29 16:17:33'),
(159, 15, 9, 8.5, '2026-05-29 16:17:33'),
(160, 15, 10, 8.5, '2026-05-29 16:17:33'),
(161, 16, 1, 8.5, '2026-05-29 16:17:33'),
(162, 16, 2, 8.5, '2026-05-29 16:17:33'),
(163, 16, 3, 9.0, '2026-05-29 16:17:33'),
(164, 16, 4, 8.5, '2026-05-29 16:17:33'),
(165, 16, 5, 8.5, '2026-05-29 16:17:33'),
(166, 16, 6, 9.0, '2026-05-29 16:17:33'),
(167, 16, 7, 8.5, '2026-05-29 16:17:33'),
(168, 16, 8, 8.5, '2026-05-29 16:17:33'),
(169, 16, 9, 9.0, '2026-05-29 16:17:33'),
(170, 16, 10, 8.5, '2026-05-29 16:17:33'),
(171, 17, 1, 8.5, '2026-05-29 16:17:33'),
(172, 17, 2, 9.0, '2026-05-29 16:17:33'),
(173, 17, 3, 8.5, '2026-05-29 16:17:33'),
(174, 17, 4, 8.5, '2026-05-29 16:17:33'),
(175, 17, 5, 9.0, '2026-05-29 16:17:33'),
(176, 17, 6, 8.5, '2026-05-29 16:17:33'),
(177, 17, 7, 8.5, '2026-05-29 16:17:33'),
(178, 17, 8, 9.0, '2026-05-29 16:17:33'),
(179, 17, 9, 8.5, '2026-05-29 16:17:33'),
(180, 17, 10, 8.5, '2026-05-29 16:17:33'),
(181, 18, 1, 8.5, '2026-05-29 16:18:38'),
(182, 18, 2, 9.0, '2026-05-29 16:18:38'),
(183, 18, 3, 8.5, '2026-05-29 16:18:38'),
(184, 18, 4, 8.5, '2026-05-29 16:18:38'),
(185, 18, 5, 9.0, '2026-05-29 16:18:38'),
(186, 18, 6, 8.5, '2026-05-29 16:18:38'),
(187, 18, 7, 8.5, '2026-05-29 16:18:38'),
(188, 18, 8, 9.0, '2026-05-29 16:18:38'),
(189, 18, 9, 8.5, '2026-05-29 16:18:38'),
(190, 18, 10, 8.5, '2026-05-29 16:18:38'),
(191, 19, 1, 9.0, '2026-05-29 16:18:38'),
(192, 19, 2, 8.5, '2026-05-29 16:18:38'),
(193, 19, 3, 9.0, '2026-05-29 16:18:38'),
(194, 19, 4, 8.5, '2026-05-29 16:18:38'),
(195, 19, 5, 9.0, '2026-05-29 16:18:38'),
(196, 19, 6, 8.5, '2026-05-29 16:18:38'),
(197, 19, 7, 9.0, '2026-05-29 16:18:38'),
(198, 19, 8, 8.5, '2026-05-29 16:18:38'),
(199, 19, 9, 9.0, '2026-05-29 16:18:38'),
(200, 19, 10, 8.5, '2026-05-29 16:18:38'),
(201, 20, 1, 8.5, '2026-05-29 16:18:38'),
(202, 20, 2, 8.5, '2026-05-29 16:18:38'),
(203, 20, 3, 9.0, '2026-05-29 16:18:38'),
(204, 20, 4, 8.5, '2026-05-29 16:18:38'),
(205, 20, 5, 8.5, '2026-05-29 16:18:38'),
(206, 20, 6, 9.0, '2026-05-29 16:18:38'),
(207, 20, 7, 8.5, '2026-05-29 16:18:38'),
(208, 20, 8, 8.5, '2026-05-29 16:18:38'),
(209, 20, 9, 9.0, '2026-05-29 16:18:38'),
(210, 20, 10, 8.5, '2026-05-29 16:18:38'),
(211, 21, 1, 8.5, '2026-05-29 16:18:38'),
(212, 21, 2, 8.5, '2026-05-29 16:18:38'),
(213, 21, 3, 8.5, '2026-05-29 16:18:38'),
(214, 21, 4, 8.5, '2026-05-29 16:18:38'),
(215, 21, 5, 8.5, '2026-05-29 16:18:38'),
(216, 21, 6, 8.5, '2026-05-29 16:18:38'),
(217, 21, 7, 8.5, '2026-05-29 16:18:38'),
(218, 21, 8, 8.5, '2026-05-29 16:18:38'),
(219, 21, 9, 8.5, '2026-05-29 16:18:38'),
(220, 21, 10, 8.5, '2026-05-29 16:18:38'),
(221, 22, 1, 8.5, '2026-05-29 16:18:38'),
(222, 22, 2, 9.0, '2026-05-29 16:18:38'),
(223, 22, 3, 8.5, '2026-05-29 16:18:38'),
(224, 22, 4, 8.5, '2026-05-29 16:18:38'),
(225, 22, 5, 9.0, '2026-05-29 16:18:38'),
(226, 22, 6, 8.5, '2026-05-29 16:18:38'),
(227, 22, 7, 8.5, '2026-05-29 16:18:38'),
(228, 22, 8, 9.0, '2026-05-29 16:18:38'),
(229, 22, 9, 8.5, '2026-05-29 16:18:38'),
(230, 22, 10, 8.5, '2026-05-29 16:18:38'),
(231, 23, 1, 8.5, '2026-05-29 16:20:38'),
(232, 23, 2, 8.5, '2026-05-29 16:20:38'),
(233, 23, 3, 9.0, '2026-05-29 16:20:38'),
(234, 23, 4, 8.5, '2026-05-29 16:20:38'),
(235, 23, 5, 8.5, '2026-05-29 16:20:38'),
(236, 23, 6, 9.0, '2026-05-29 16:20:38'),
(237, 23, 7, 8.5, '2026-05-29 16:20:38'),
(238, 23, 8, 8.5, '2026-05-29 16:20:38'),
(239, 23, 9, 9.0, '2026-05-29 16:20:38'),
(240, 23, 10, 8.5, '2026-05-29 16:20:38'),
(241, 24, 1, 8.5, '2026-05-29 16:20:38'),
(242, 24, 2, 9.0, '2026-05-29 16:20:38'),
(243, 24, 3, 8.5, '2026-05-29 16:20:38'),
(244, 24, 4, 8.5, '2026-05-29 16:20:38'),
(245, 24, 5, 9.0, '2026-05-29 16:20:38'),
(246, 24, 6, 8.5, '2026-05-29 16:20:38'),
(247, 24, 7, 8.5, '2026-05-29 16:20:38'),
(248, 24, 8, 9.0, '2026-05-29 16:20:38'),
(249, 24, 9, 8.5, '2026-05-29 16:20:38'),
(250, 24, 10, 8.5, '2026-05-29 16:20:38'),
(251, 25, 1, 8.5, '2026-05-29 16:20:38'),
(252, 25, 2, 8.5, '2026-05-29 16:20:38'),
(253, 25, 3, 8.5, '2026-05-29 16:20:38'),
(254, 25, 4, 8.5, '2026-05-29 16:20:38'),
(255, 25, 5, 8.5, '2026-05-29 16:20:38'),
(256, 25, 6, 8.5, '2026-05-29 16:20:38'),
(257, 25, 7, 8.5, '2026-05-29 16:20:38'),
(258, 25, 8, 8.5, '2026-05-29 16:20:38'),
(259, 25, 9, 8.5, '2026-05-29 16:20:38'),
(260, 25, 10, 8.5, '2026-05-29 16:20:38'),
(261, 26, 1, 8.5, '2026-05-29 16:20:38'),
(262, 26, 2, 8.5, '2026-05-29 16:20:38'),
(263, 26, 3, 8.5, '2026-05-29 16:20:38'),
(264, 26, 4, 8.5, '2026-05-29 16:20:38'),
(265, 26, 5, 8.5, '2026-05-29 16:20:38'),
(266, 26, 6, 8.5, '2026-05-29 16:20:38'),
(267, 26, 7, 8.5, '2026-05-29 16:20:38'),
(268, 26, 8, 8.5, '2026-05-29 16:20:38'),
(269, 26, 9, 8.5, '2026-05-29 16:20:38'),
(270, 26, 10, 8.5, '2026-05-29 16:20:38'),
(271, 27, 1, 8.5, '2026-05-29 16:20:38'),
(272, 27, 2, 8.5, '2026-05-29 16:20:38'),
(273, 27, 3, 8.5, '2026-05-29 16:20:38'),
(274, 27, 4, 8.5, '2026-05-29 16:20:38'),
(275, 27, 5, 8.5, '2026-05-29 16:20:38'),
(276, 27, 6, 8.5, '2026-05-29 16:20:38'),
(277, 27, 7, 8.5, '2026-05-29 16:20:38'),
(278, 27, 8, 8.5, '2026-05-29 16:20:38'),
(279, 27, 9, 8.5, '2026-05-29 16:20:38'),
(280, 27, 10, 8.5, '2026-05-29 16:20:38'),
(281, 28, 1, 8.5, '2026-05-29 16:20:38'),
(282, 28, 2, 8.5, '2026-05-29 16:20:38'),
(283, 28, 3, 8.5, '2026-05-29 16:20:38'),
(284, 28, 4, 8.5, '2026-05-29 16:20:38'),
(285, 28, 5, 8.5, '2026-05-29 16:20:38'),
(286, 28, 6, 8.5, '2026-05-29 16:20:38'),
(287, 28, 7, 8.5, '2026-05-29 16:20:38'),
(288, 28, 8, 8.5, '2026-05-29 16:20:38'),
(289, 28, 9, 8.5, '2026-05-29 16:20:38'),
(290, 28, 10, 8.5, '2026-05-29 16:20:38'),
(291, 29, 1, 8.5, '2026-05-29 16:20:38'),
(292, 29, 2, 8.5, '2026-05-29 16:20:38'),
(293, 29, 3, 8.5, '2026-05-29 16:20:38'),
(294, 29, 4, 8.5, '2026-05-29 16:20:38'),
(295, 29, 5, 8.5, '2026-05-29 16:20:38'),
(296, 29, 6, 8.5, '2026-05-29 16:20:38'),
(297, 29, 7, 8.5, '2026-05-29 16:20:38'),
(298, 29, 8, 8.5, '2026-05-29 16:20:38'),
(299, 29, 9, 8.5, '2026-05-29 16:20:38'),
(300, 29, 10, 8.5, '2026-05-29 16:20:38'),
(301, 30, 1, 8.5, '2026-05-29 16:20:38'),
(302, 30, 2, 8.5, '2026-05-29 16:20:38'),
(303, 30, 3, 8.5, '2026-05-29 16:20:38'),
(304, 30, 4, 8.5, '2026-05-29 16:20:38'),
(305, 30, 5, 8.5, '2026-05-29 16:20:38'),
(306, 30, 6, 8.5, '2026-05-29 16:20:38'),
(307, 30, 7, 8.5, '2026-05-29 16:20:38'),
(308, 30, 8, 8.5, '2026-05-29 16:20:38'),
(309, 30, 9, 8.5, '2026-05-29 16:20:38'),
(310, 30, 10, 8.5, '2026-05-29 16:20:38'),
(311, 31, 14, 4.0, '2026-06-01 15:11:27'),
(312, 31, 4, 6.0, '2026-06-01 15:23:41'),
(316, 31, 11, 6.0, '2026-06-01 15:33:10'),
(317, 28, 11, 6.0, '2026-06-01 15:36:11'),
(318, 42, 1, 8.0, '2026-06-01 16:20:27'),
(319, 17, 14, 5.0, '2026-06-02 11:17:28'),
(320, 38, 15, 5.0, '2026-06-02 12:18:57'),
(321, 38, 11, 4.0, '2026-06-02 12:19:42');

-- --------------------------------------------------------

--
-- Table structure for table `reziseri`
--

DROP TABLE IF EXISTS `reziseri`;
CREATE TABLE IF NOT EXISTS `reziseri` (
  `id_reziser` int(11) NOT NULL AUTO_INCREMENT,
  `ime_prezime` varchar(150) NOT NULL,
  PRIMARY KEY (`id_reziser`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reziseri`
--

INSERT INTO `reziseri` (`id_reziser`, `ime_prezime`) VALUES
(1, 'Frank Darabont'),
(2, 'Francis Ford Coppola'),
(3, 'Christopher Nolan'),
(4, 'Steven Spielberg'),
(5, 'Sidney Lumet'),
(6, 'Quentin Tarantino'),
(7, 'Peter Jackson'),
(8, 'Sergio Leone'),
(9, 'David Fincher'),
(10, 'Lana Wachowski'),
(11, 'Martin Scorsese'),
(12, 'Milos Forman'),
(13, 'Akira Kurosawa'),
(14, 'Jonathan Demme'),
(15, 'Fernando Meirelles'),
(16, 'Roberto Benigni'),
(17, 'Bong Joon Ho'),
(18, 'George Lucas'),
(19, 'James Cameron'),
(20, 'Robert Zemeckis'),
(21, 'Roman Polanski'),
(22, 'Alfred Hitchcock'),
(23, 'Ridley Scott'),
(24, 'Roger Allers'),
(25, 'James Cameroon'),
(26, 'David Ayer'),
(27, ' Antoine Fuqua'),
(28, ' Ric Roman Waugh'),
(29, ' Ric Roman Waugh');

-- --------------------------------------------------------

--
-- Table structure for table `zanrovi`
--

DROP TABLE IF EXISTS `zanrovi`;
CREATE TABLE IF NOT EXISTS `zanrovi` (
  `id_zanr` int(11) NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) NOT NULL,
  PRIMARY KEY (`id_zanr`),
  UNIQUE KEY `naziv` (`naziv`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zanrovi`
--

INSERT INTO `zanrovi` (`id_zanr`, `naziv`) VALUES
(3, 'Action'),
(4, 'Adventure'),
(11, 'Animation'),
(5, 'Biography'),
(6, 'Comedy'),
(2, 'Crime'),
(1, 'Drama'),
(13, 'Horror'),
(12, 'Mystery'),
(7, 'Sci-Fi'),
(10, 'Thriller'),
(9, 'War'),
(8, 'Western');

-- --------------------------------------------------------

--
-- Table structure for table `zeljeni_filmovi`
--

DROP TABLE IF EXISTS `zeljeni_filmovi`;
CREATE TABLE IF NOT EXISTS `zeljeni_filmovi` (
  `id_videoteka` int(11) NOT NULL AUTO_INCREMENT,
  `id_korisnik` int(11) NOT NULL,
  `id_film` int(11) NOT NULL,
  `datum_dodavanja` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_videoteka`),
  UNIQUE KEY `id_korisnik` (`id_korisnik`,`id_film`),
  KEY `fk_videoteka_film` (`id_film`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zeljeni_filmovi`
--

INSERT INTO `zeljeni_filmovi` (`id_videoteka`, `id_korisnik`, `id_film`, `datum_dodavanja`) VALUES
(4, 15, 19, '2026-06-02 12:08:34'),
(5, 15, 21, '2026-06-02 12:08:43'),
(14, 15, 36, '2026-06-02 14:18:39'),
(15, 7, 13, '2026-06-02 14:31:42');

-- --------------------------------------------------------

--
-- Table structure for table `zemlje`
--

DROP TABLE IF EXISTS `zemlje`;
CREATE TABLE IF NOT EXISTS `zemlje` (
  `id_zemlja` int(11) NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) NOT NULL,
  PRIMARY KEY (`id_zemlja`),
  UNIQUE KEY `naziv` (`naziv`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zemlje`
--

INSERT INTO `zemlje` (`id_zemlja`, `naziv`) VALUES
(5, 'Brazil'),
(6, 'France'),
(11, 'Germany'),
(3, 'Italy'),
(4, 'Japan'),
(10, 'Kanada'),
(9, 'New Zealand'),
(7, 'Poland'),
(8, 'South Korea'),
(2, 'UK'),
(1, 'USA');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aktivacija`
--
ALTER TABLE `aktivacija`
  ADD CONSTRAINT `fk_aktivacija_korisnik` FOREIGN KEY (`id_korisnik`) REFERENCES `korisnici` (`id_korisnik`) ON DELETE CASCADE;

--
-- Constraints for table `filmovi`
--
ALTER TABLE `filmovi`
  ADD CONSTRAINT `fk_film_reziser` FOREIGN KEY (`id_reziser`) REFERENCES `reziseri` (`id_reziser`),
  ADD CONSTRAINT `fk_film_zemlja` FOREIGN KEY (`id_zemlja`) REFERENCES `zemlje` (`id_zemlja`);

--
-- Constraints for table `film_zanr`
--
ALTER TABLE `film_zanr`
  ADD CONSTRAINT `fk_fz_film` FOREIGN KEY (`id_film`) REFERENCES `filmovi` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fz_zanr` FOREIGN KEY (`id_zanr`) REFERENCES `zanrovi` (`id_zanr`);

--
-- Constraints for table `ocjene`
--
ALTER TABLE `ocjene`
  ADD CONSTRAINT `fk_ocjena_film` FOREIGN KEY (`id_film`) REFERENCES `filmovi` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ocjena_korisnik` FOREIGN KEY (`id_korisnik`) REFERENCES `korisnici` (`id_korisnik`) ON DELETE CASCADE;

--
-- Constraints for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  ADD CONSTRAINT `fk_videoteka_film` FOREIGN KEY (`id_film`) REFERENCES `filmovi` (`id_film`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_videoteka_korisnik` FOREIGN KEY (`id_korisnik`) REFERENCES `korisnici` (`id_korisnik`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
