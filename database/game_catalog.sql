-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 03 juin 2026 à 18:43
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `game_catalog`
--

-- --------------------------------------------------------

--
-- Structure de la table `commente`
--

DROP TABLE IF EXISTS `commente`;
CREATE TABLE IF NOT EXISTS `commente` (
  `id_user` smallint NOT NULL,
  `id_game` smallint NOT NULL,
  `note` tinyint NOT NULL,
  `commentaire` varchar(500) NOT NULL,
  PRIMARY KEY (`id_user`,`id_game`),
  KEY `id_user` (`id_user`),
  KEY `id_game` (`id_game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `developpeur`
--

DROP TABLE IF EXISTS `developpeur`;
CREATE TABLE IF NOT EXISTS `developpeur` (
  `id_developpeur` smallint NOT NULL AUTO_INCREMENT,
  `nom_developpeur` varchar(50) NOT NULL,
  `id_pays` smallint NOT NULL,
  PRIMARY KEY (`id_developpeur`),
  KEY `id_pays` (`id_pays`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `distributeur`
--

DROP TABLE IF EXISTS `distributeur`;
CREATE TABLE IF NOT EXISTS `distributeur` (
  `id_distributeur` smallint NOT NULL AUTO_INCREMENT,
  `lib_distrib` varchar(50) NOT NULL,
  PRIMARY KEY (`id_distributeur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `editeur`
--

DROP TABLE IF EXISTS `editeur`;
CREATE TABLE IF NOT EXISTS `editeur` (
  `id_editeur` smallint NOT NULL AUTO_INCREMENT,
  `nom_editeur` varchar(50) NOT NULL,
  `id_pays` smallint NOT NULL,
  PRIMARY KEY (`id_editeur`),
  KEY `id_pays` (`id_pays`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `est_de_genre`
--

DROP TABLE IF EXISTS `est_de_genre`;
CREATE TABLE IF NOT EXISTS `est_de_genre` (
  `id_game` smallint NOT NULL,
  `id_genre` smallint NOT NULL,
  PRIMARY KEY (`id_game`, `id_genre`),
  KEY `id_genre` (`id_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `est_de_theme`
--

DROP TABLE IF EXISTS `est_de_theme`;
CREATE TABLE IF NOT EXISTS `est_de_theme` (
  `id_theme` smallint NOT NULL,
  `id_game` smallint NOT NULL,
  PRIMARY KEY (`id_theme`,`id_game`),
  KEY `id_theme` (`id_theme`),
  KEY `id_game` (`id_game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `est_dispo_sur`
--

DROP TABLE IF EXISTS `est_dispo_sur`;
CREATE TABLE IF NOT EXISTS `est_dispo_sur` (
  `id_plateforme` smallint NOT NULL,
  `id_game` smallint NOT NULL,
  PRIMARY KEY (`id_plateforme`,`id_game`),
  KEY `id_plateforme` (`id_plateforme`),
  KEY `id_game` (`id_game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `game`
--

DROP TABLE IF EXISTS `game`;
CREATE TABLE IF NOT EXISTS `game` (
  `id_game` smallint NOT NULL AUTO_INCREMENT,
  `releaseDate` date NOT NULL,
  `description` varchar(500) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `id_editeur` smallint NOT NULL,
  `id_developpeur` smallint NOT NULL,
  PRIMARY KEY (`id_game`),
  KEY `id_editeur` (`id_editeur`),
  KEY `id_developpeur` (`id_developpeur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `genre`
--

DROP TABLE IF EXISTS `genre`;
CREATE TABLE IF NOT EXISTS `genre` (
  `id_genre` smallint NOT NULL AUTO_INCREMENT,
  `lib_genre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `nationalite`
--

DROP TABLE IF EXISTS `nationalite`;
CREATE TABLE IF NOT EXISTS `nationalite` (
  `id_pays` smallint NOT NULL AUTO_INCREMENT,
  `pays` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pays`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `plateforme`
--

DROP TABLE IF EXISTS `plateforme`;
CREATE TABLE IF NOT EXISTS `plateforme` (
  `id_plateforme` smallint NOT NULL AUTO_INCREMENT,
  `lib_plateforme` varchar(50) NOT NULL,
  PRIMARY KEY (`id_plateforme`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `theme`
--

DROP TABLE IF EXISTS `theme`;
CREATE TABLE IF NOT EXISTS `theme` (
  `id_theme` smallint NOT NULL AUTO_INCREMENT,
  `lib_theme` varchar(50) NOT NULL,
  PRIMARY KEY (`id_theme`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` smallint NOT NULL AUTO_INCREMENT,
  `mail` varchar(100) NOT NULL UNIQUE,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vendu_par`
--

DROP TABLE IF EXISTS `vendu_par`;
CREATE TABLE IF NOT EXISTS `vendu_par` (
  `id_distributeur` smallint NOT NULL,
  `id_game` smallint NOT NULL,
  `prix` DECIMAL (6,2) NOT NULL,
  PRIMARY KEY (`id_distributeur`,`id_game`),
  KEY `id_distributeur` (`id_distributeur`),
  KEY `id_game` (`id_game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commente`
--
ALTER TABLE `commente`
  ADD CONSTRAINT `commente_jeu` FOREIGN KEY (`id_game`) REFERENCES `game` (`id_game`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `commente_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `developpeur`
--
ALTER TABLE `developpeur`
  ADD CONSTRAINT `nationalite_developpeur` FOREIGN KEY (`id_pays`) REFERENCES `nationalite` (`id_pays`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `editeur`
--
ALTER TABLE `editeur`
  ADD CONSTRAINT `nationalite_editeur` FOREIGN KEY (`id_pays`) REFERENCES `nationalite` (`id_pays`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `est_de_genre`
--

ALTER TABLE `est_de_genre`
  ADD CONSTRAINT `genre_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id_game`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `genre_genre` FOREIGN KEY (`id_genre`) REFERENCES `genre` (`id_genre`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `est_de_theme`
--
ALTER TABLE `est_de_theme`
  ADD CONSTRAINT `theme_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id_game`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `theme_theme` FOREIGN KEY (`id_theme`) REFERENCES `theme` (`id_theme`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `est_dispo_sur`
--
ALTER TABLE `est_dispo_sur`
  ADD CONSTRAINT `dispo_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id_game`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `dispo_plateforme` FOREIGN KEY (`id_plateforme`) REFERENCES `plateforme` (`id_plateforme`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `game`
--
ALTER TABLE `game`
  ADD CONSTRAINT `est_developpe` FOREIGN KEY (`id_developpeur`) REFERENCES `developpeur` (`id_developpeur`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `est_edite` FOREIGN KEY (`id_editeur`) REFERENCES `editeur` (`id_editeur`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `vendu_par`
--
ALTER TABLE `vendu_par`
  ADD CONSTRAINT `vendu_distrib` FOREIGN KEY (`id_distributeur`) REFERENCES `distributeur` (`id_distributeur`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `vendu_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id_game`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;


--
-- Combinaisons de SET FOREIGN_KEY_CHECKS = 1 Ci-dessous avec SET FOREIGN_KEY_CHECKS = 0 au départ.
-- Permet le réimport de la base sur une base existante.
--
SET FOREIGN_KEY_CHECKS = 1;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;