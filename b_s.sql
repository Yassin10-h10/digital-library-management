-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 15 juin 2026 à 16:43
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `b_s`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `email`, `username`, `password`) VALUES
(1, 'admin@example.com', 'demo_admin', 'demo123');

-- --------------------------------------------------------

--
-- Structure de la table `auteur`
--

DROP TABLE IF EXISTS `auteur`;
CREATE TABLE IF NOT EXISTS `auteur` (
  `id_auteur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `adresse` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_auteur`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `auteur`
--

INSERT INTO `auteur` (`id_auteur`, `nom`, `adresse`) VALUES
(1, 'Victor Hugo', 'France'),
(2, 'Moliere', 'France'),
(3, 'Albert Camus', 'Algerie'),
(4, 'Jules Verne', 'France'),
(5, 'Antoine de Saint-Exupery', 'France');

-- --------------------------------------------------------

--
-- Structure de la table `editeur`
--

DROP TABLE IF EXISTS `editeur`;
CREATE TABLE IF NOT EXISTS `editeur` (
  `id_editeur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `adresse` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_editeur`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `editeur`
--

INSERT INTO `editeur` (`id_editeur`, `nom`, `adresse`) VALUES
(1, 'Gallimard', 'Paris'),
(2, 'Hachette', 'Paris'),
(3, 'Flammarion', 'Paris'),
(4, 'Seuil', 'Paris'),
(5, 'Nathan', 'Paris');

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

DROP TABLE IF EXISTS `etudiant`;
CREATE TABLE IF NOT EXISTS `etudiant` (
  `id_etud` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `adresse` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_etud`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`id_etud`, `nom`, `prenom`, `adresse`, `email`, `password`) VALUES
(1, 'Demo', 'Student 1', 'Casablanca', 'student1@example.com', 'demo123'),
(2, 'Demo', 'Student 2', 'Rabat', 'student2@example.com', 'demo123'),
(3, 'Demo', 'Student 3', 'Fes', 'student3@example.com', 'demo123'),
(4, 'Demo', 'Student 4', 'Marrakech', 'student4@example.com', 'demo123'),
(5, 'Demo', 'Student 5', 'Tanger', 'student5@example.com', 'demo123'),
(7, 'Demo', 'Student 6', 'France', 'student6@example.com', 'demo123');

-- --------------------------------------------------------

--
-- Structure de la table `livre`
--

DROP TABLE IF EXISTS `livre`;
CREATE TABLE IF NOT EXISTS `livre` (
  `id_livre` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `annee` int DEFAULT NULL,
  `id_auteur` int DEFAULT NULL,
  `id_editeur` int DEFAULT NULL,
  `id_theme` int DEFAULT NULL,
  `photo` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_livre`),
  KEY `id_auteur` (`id_auteur`),
  KEY `id_editeur` (`id_editeur`),
  KEY `id_theme` (`id_theme`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livre`
--

INSERT INTO `livre` (`id_livre`, `titre`, `annee`, `id_auteur`, `id_editeur`, `id_theme`, `photo`) VALUES
(1, 'Les Miserables', 1862, 1, 1, 1, 'uploads/1781535710_misirable.png'),
(2, 'Notre-Dame de Paris', 1831, 1, 2, 1, 'uploads/1781535734_dam de paris.png'),
(3, 'L Homme qui Rit', 1869, 1, 3, 1, 'uploads/1781535754_lhomme.png'),
(4, 'Le Malade Imaginaire', 1673, 2, 1, 4, 'uploads/1781536819_Screenshot 2026-06-15 161732.png'),
(5, 'Tartuffe', 1664, 2, 2, 4, 'uploads/1781536983_Screenshot 2026-06-15 161821.png'),
(6, 'L Avare', 1668, 2, 3, 4, 'uploads/1781535773_avrara.png'),
(7, 'L Etranger', 1942, 3, 1, 3, 'uploads/1781535786_etranger.png'),
(8, 'La Peste', 1947, 3, 2, 3, 'uploads/1781535805_pest.png'),
(9, 'Le Mythe de Sisyphe', 1942, 3, 4, 3, 'uploads/1781535840_myth.png'),
(10, 'Voyage au Centre de la Terre', 1864, 4, 1, 2, 'uploads/1781537108_Screenshot 2026-06-15 162458.png'),
(11, 'Vingt Mille Lieues sous les Mers', 1870, 4, 2, 2, 'uploads/1781535858_vingmilll.png'),
(12, 'Le Tour du Monde en 80 Jours', 1872, 4, 3, 5, 'uploads/1781535881_tour du monde.png'),
(13, 'Michel Strogoff', 1876, 4, 4, 5, 'uploads/1781536150_jules.png'),
(14, 'Le Petit Prince', 1943, 5, 5, 1, 'uploads/1781535899_ptprince.png'),
(15, 'Terre des Hommes', 1939, 5, 1, 5, 'uploads/1781536800_Screenshot 2026-06-15 161759.png'),
(16, 'Vol de Nuit', 1931, 5, 2, 5, 'uploads/1781535919_vol de nuit.png'),
(17, 'Citadelle', 1948, 5, 3, 3, 'uploads/1781536185_mosse.png'),
(18, 'Les Contemplations', 1856, 1, 4, 1, 'uploads/1781535934_contem.png'),
(19, 'Ruy Blas', 1838, 1, 5, 4, 'uploads/1781535820_blys.png'),
(20, 'Les Justes', 1949, 3, 5, 4, 'uploads/1781536932_Screenshot 2026-06-15 161748.png');

-- --------------------------------------------------------

--
-- Structure de la table `pret`
--

DROP TABLE IF EXISTS `pret`;
CREATE TABLE IF NOT EXISTS `pret` (
  `id_pret` int NOT NULL AUTO_INCREMENT,
  `id_etud` int DEFAULT NULL,
  `id_livre` int DEFAULT NULL,
  `date_pret` date DEFAULT NULL,
  `date_retour` date DEFAULT NULL,
  PRIMARY KEY (`id_pret`),
  KEY `id_etud` (`id_etud`),
  KEY `id_livre` (`id_livre`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pret`
--

INSERT INTO `pret` (`id_pret`, `id_etud`, `id_livre`, `date_pret`, `date_retour`) VALUES
(1, 1, 1, '2026-06-01', '2026-06-15'),
(2, 2, 5, '2026-06-03', '2026-06-17'),
(3, 3, 10, '2026-06-05', '2026-06-19'),
(4, 4, 14, '2026-06-06', '2026-06-20'),
(5, 5, 7, '2026-06-08', '2026-06-22'),
(6, 1, 17, '2026-06-17', '2026-06-26');

-- --------------------------------------------------------

--
-- Structure de la table `theme`
--

DROP TABLE IF EXISTS `theme`;
CREATE TABLE IF NOT EXISTS `theme` (
  `id_theme` int NOT NULL AUTO_INCREMENT,
  `intitule` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_theme`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `theme`
--

INSERT INTO `theme` (`id_theme`, `intitule`) VALUES
(1, 'Roman'),
(2, 'Science-fiction'),
(3, 'Philosophie'),
(4, 'Theatre'),
(5, 'Aventure');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `livre`
--
ALTER TABLE `livre`
  ADD CONSTRAINT `livre_ibfk_1` FOREIGN KEY (`id_auteur`) REFERENCES `auteur` (`id_auteur`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `livre_ibfk_2` FOREIGN KEY (`id_editeur`) REFERENCES `editeur` (`id_editeur`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `livre_ibfk_3` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id_theme`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `pret`
--
ALTER TABLE `pret`
  ADD CONSTRAINT `pret_ibfk_1` FOREIGN KEY (`id_etud`) REFERENCES `etudiant` (`id_etud`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pret_ibfk_2` FOREIGN KEY (`id_livre`) REFERENCES `livre` (`id_livre`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

