-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 24 fév. 2026 à 21:54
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
-- Base de données : `courses`
--

-- --------------------------------------------------------

--
-- Structure de la table `chauffeurs`
--

DROP TABLE IF EXISTS `chauffeurs`;
CREATE TABLE IF NOT EXISTS `chauffeurs` (
  `chauffeur_id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disponible` tinyint(1) NOT NULL,
  PRIMARY KEY (`chauffeur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `chauffeurs`
--

INSERT INTO `chauffeurs` (`chauffeur_id`, `nom`, `prenom`, `telephone`, `sexe`, `disponible`) VALUES
(1, 'Toni', 'Ben', '+299 44104831', 'Féminin', 0),
(2, 'Momo', 'Baké', '+299 45888888', 'Féminin', 0);

-- --------------------------------------------------------

--
-- Structure de la table `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `courses_id` int NOT NULL AUTO_INCREMENT,
  `point_de_depart` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `point_arrive` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_heure` datetime NOT NULL,
  `chauffeur_id` int NOT NULL,
  `statut` enum('en attend','en cour','terminer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_vehicule` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`courses_id`),
  KEY `chauffeur_id` (`chauffeur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `courses`
--

INSERT INTO `courses` (`courses_id`, `point_de_depart`, `point_arrive`, `date_heure`, `chauffeur_id`, `statut`, `image_vehicule`) VALUES
(1, 'porto-novo', 'Cotnou', '2026-02-20 01:01:14', 0, '', ''),
(26, 'parakou', '18H', '2026-02-27 22:28:00', 0, 'en cour', 'images/Capture4.PNG'),
(22, 'ssd', 'ouidah', '2026-02-24 04:11:00', 0, 'terminer', 'images/acte.PNG'),
(18, 'jutr', 'hue', '2026-02-22 21:21:00', 0, '', 'image/vehicule_1771964490.PNG'),
(20, 'uhjh', 'ouidah', '2026-02-08 21:34:00', 0, 'terminer', 'image/vehicule_1771965251.PNG'),
(21, 'calavi', 'porto', '2026-02-08 21:56:00', 1, '', 'image/vehicule_1771966630.PNG');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
