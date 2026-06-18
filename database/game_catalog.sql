-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 16 juin 2026 à 18:50
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";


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

--
-- Déchargement des données de la table `commente`
--

INSERT INTO `commente` (`id_user`, `id_game`, `note`, `commentaire`) VALUES
(2, 1, 19, 'Une référence du monde ouvert. L\'exploration donne vraiment envie de continuer.'),
(2, 3, 18, 'Narration très solide et quêtes secondaires particulièrement travaillées.'),
(2, 6, 14, 'Bon contenu et univers historique intéressant, même si la durée est importante.'),
(2, 9, 16, 'Très belle refonte visuelle et combats dynamiques.'),
(3, 1, 18, 'Très bon jeu, surtout pour la liberté laissée au joueur.'),
(3, 4, 17, 'Difficile, mais très gratifiant quand on progresse.'),
(3, 7, 20, 'Créativité totale, énorme durée de vie.'),
(3, 10, 17, 'Aventure touchante avec une direction artistique remarquable.'),
(4, 2, 16, 'Excellent en multijoueur, simple à prendre en main et très efficace.'),
(4, 5, 15, 'Très fort narrativement, mais l\'ambiance est lourde.'),
(4, 8, 17, 'Monde ouvert très vivant et missions variées.'),
(4, 12, 18, 'Excellent jeu de réflexion, drôle et intelligent.');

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `developpeur`
--

INSERT INTO `developpeur` (`id_developpeur`, `nom_developpeur`, `id_pays`) VALUES
(1, 'Nintendo EPD', 1),
(2, 'Nintendo EAD', 1),
(3, 'CD Projekt Red', 4),
(4, 'FromSoftware', 1),
(5, 'Naughty Dog', 2),
(6, 'Ubisoft Montréal', 6),
(7, 'Mojang Studios', 7),
(8, 'Rockstar North', 5),
(9, 'Square Enix', 1),
(10, 'Asobo Studio', 3),
(11, 'Bethesda Game Studios', 2),
(12, 'Valve', 2);

-- --------------------------------------------------------

--
-- Structure de la table `distributeur`
--

DROP TABLE IF EXISTS `distributeur`;
CREATE TABLE IF NOT EXISTS `distributeur` (
  `id_distributeur` smallint NOT NULL AUTO_INCREMENT,
  `lib_distrib` varchar(50) NOT NULL,
  PRIMARY KEY (`id_distributeur`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `distributeur`
--

INSERT INTO `distributeur` (`id_distributeur`, `lib_distrib`) VALUES
(1, 'Steam'),
(2, 'Epic Games Store'),
(3, 'GOG'),
(4, 'Nintendo eShop'),
(5, 'PlayStation Store'),
(6, 'Xbox Store'),
(7, 'Ubisoft Store');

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `editeur`
--

INSERT INTO `editeur` (`id_editeur`, `nom_editeur`, `id_pays`) VALUES
(1, 'Nintendo', 1),
(2, 'CD Projekt', 4),
(3, 'Bandai Namco', 1),
(4, 'Sony Interactive Entertainment', 1),
(5, 'Ubisoft', 3),
(6, 'Xbox Game Studios', 2),
(7, 'Rockstar Games', 2),
(8, 'Square Enix', 1),
(9, 'Focus Entertainment', 3),
(10, 'Bethesda Softworks', 2),
(11, 'Valve', 2);

-- --------------------------------------------------------

--
-- Structure de la table `est_de_genre`
--

DROP TABLE IF EXISTS `est_de_genre`;
CREATE TABLE IF NOT EXISTS `est_de_genre` (
  `id_game` smallint NOT NULL,
  `id_genre` smallint NOT NULL,
  PRIMARY KEY (`id_game`,`id_genre`),
  KEY `id_genre` (`id_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `est_de_genre`
--

INSERT INTO `est_de_genre` (`id_game`, `id_genre`) VALUES
(1, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(1, 2),
(3, 2),
(4, 2),
(6, 2),
(9, 2),
(11, 2),
(2, 3),
(12, 4),
(7, 5),
(7, 6),
(5, 11),
(10, 11),
(12, 11);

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

--
-- Déchargement des données de la table `est_de_theme`
--

INSERT INTO `est_de_theme` (`id_theme`, `id_game`) VALUES
(1, 1),
(1, 3),
(1, 4),
(1, 11),
(2, 9),
(2, 12),
(3, 5),
(4, 6),
(4, 10),
(5, 1),
(5, 3),
(5, 4),
(5, 6),
(5, 7),
(5, 8),
(5, 11),
(7, 12),
(8, 1),
(8, 5),
(8, 7),
(8, 10),
(9, 3),
(9, 4),
(9, 11),
(10, 9),
(11, 2),
(11, 7);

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

--
-- Déchargement des données de la table `est_dispo_sur`
--

INSERT INTO `est_dispo_sur` (`id_plateforme`, `id_game`) VALUES
(1, 3),
(1, 4),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(2, 1),
(2, 2),
(2, 3),
(2, 7),
(2, 11),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(4, 3),
(4, 4),
(4, 6),
(4, 7),
(4, 8),
(4, 9),
(4, 10),
(4, 11),
(4, 12),
(5, 3),
(5, 4),
(5, 5),
(5, 6),
(5, 7),
(5, 8),
(5, 9),
(5, 10),
(5, 11),
(5, 12),
(6, 3),
(6, 4),
(6, 6),
(6, 7),
(6, 8),
(6, 10),
(6, 11),
(6, 12),
(7, 7),
(8, 1);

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
  `image_path` varchar(255) NOT NULL DEFAULT 'assets/img/games/default-cover.png',
  PRIMARY KEY (`id_game`),
  KEY `id_editeur` (`id_editeur`),
  KEY `id_developpeur` (`id_developpeur`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `game`
--

INSERT INTO `game` (`id_game`, `releaseDate`, `description`, `titre`, `id_editeur`, `id_developpeur`, `image_path`) VALUES
(1, '2017-03-03', 'Jeu d\'aventure en monde ouvert centré sur l\'exploration, la liberté d\'approche et la survie.', 'The Legend of Zelda: Breath of the Wild', 1, 1, 'assets/img/games/default-cover.png'),
(2, '2017-04-28', 'Jeu de course arcade orienté multijoueur avec objets, circuits variés et personnages emblématiques.', 'Mario Kart 8 Deluxe', 1, 2, 'assets/img/games/default-cover.png'),
(3, '2015-05-19', 'RPG en monde ouvert dans un univers sombre, narratif et fortement inspiré de la fantasy.', 'The Witcher 3: Wild Hunt', 2, 3, 'assets/img/games/default-cover.png'),
(4, '2022-02-25', 'Action-RPG exigeant en monde ouvert, basé sur l\'exploration, le combat et la progression du personnage.', 'Elden Ring', 3, 4, 'assets/img/games/default-cover.png'),
(5, '2020-06-19', 'Aventure narrative post-apocalyptique centrée sur la survie, la vengeance et les dilemmes moraux.', 'The Last of Us Part II', 4, 5, 'assets/img/games/default-cover.png'),
(6, '2020-11-10', 'Jeu d\'action-aventure historique se déroulant durant l\'âge des Vikings.', 'Assassin\'s Creed Valhalla', 5, 6, 'assets/img/games/default-cover.png'),
(7, '2011-11-18', 'Jeu sandbox de construction, d\'exploration et de survie dans un monde généré en blocs.', 'Minecraft', 6, 7, 'assets/img/games/default-cover.png'),
(8, '2013-09-17', 'Jeu d\'action en monde ouvert centré sur le crime, la conduite et la narration à plusieurs personnages.', 'Grand Theft Auto V', 7, 8, 'assets/img/games/default-cover.png'),
(9, '2020-04-10', 'Remake d\'un RPG culte mêlant narration, combats dynamiques et univers cyberpunk.', 'Final Fantasy VII Remake', 8, 9, 'assets/img/games/default-cover.png'),
(10, '2022-10-18', 'Aventure narrative historique centrée sur la fuite, la survie et la relation entre deux personnages.', 'A Plague Tale: Requiem', 9, 10, 'assets/img/games/default-cover.png'),
(11, '2011-11-11', 'RPG en monde ouvert dans un univers fantasy nordique, axé sur l\'exploration et la progression libre.', 'The Elder Scrolls V: Skyrim', 10, 11, 'assets/img/games/default-cover.png'),
(12, '2011-04-19', 'Jeu de réflexion à la première personne basé sur des portails, la physique et l\'humour noir.', 'Portal 2', 11, 12, 'assets/img/games/default-cover.png');

-- --------------------------------------------------------

--
-- Structure de la table `genre`
--

DROP TABLE IF EXISTS `genre`;
CREATE TABLE IF NOT EXISTS `genre` (
  `id_genre` smallint NOT NULL AUTO_INCREMENT,
  `lib_genre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_genre`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `genre`
--

INSERT INTO `genre` (`id_genre`, `lib_genre`) VALUES
(1, 'Action-aventure'),
(2, 'RPG'),
(3, 'Course'),
(4, 'FPS'),
(5, 'Sandbox'),
(6, 'Survival'),
(7, 'Plateforme'),
(8, 'Stratégie'),
(9, 'Simulation'),
(10, 'Horreur'),
(11, 'Aventure narrative');

-- --------------------------------------------------------

--
-- Structure de la table `nationalite`
--

DROP TABLE IF EXISTS `nationalite`;
CREATE TABLE IF NOT EXISTS `nationalite` (
  `id_pays` smallint NOT NULL AUTO_INCREMENT,
  `pays` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pays`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `nationalite`
--

INSERT INTO `nationalite` (`id_pays`, `pays`) VALUES
(1, 'Japon'),
(2, 'États-Unis'),
(3, 'France'),
(4, 'Pologne'),
(5, 'Royaume-Uni'),
(6, 'Canada'),
(7, 'Suède');

-- --------------------------------------------------------

--
-- Structure de la table `plateforme`
--

DROP TABLE IF EXISTS `plateforme`;
CREATE TABLE IF NOT EXISTS `plateforme` (
  `id_plateforme` smallint NOT NULL AUTO_INCREMENT,
  `lib_plateforme` varchar(50) NOT NULL,
  PRIMARY KEY (`id_plateforme`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `plateforme`
--

INSERT INTO `plateforme` (`id_plateforme`, `lib_plateforme`) VALUES
(1, 'PC'),
(2, 'Nintendo Switch'),
(3, 'PlayStation 5'),
(4, 'Xbox Series X/S'),
(5, 'PlayStation 4'),
(6, 'Xbox One'),
(7, 'Mobile'),
(8, 'Nintendo Wii U');

-- --------------------------------------------------------

--
-- Structure de la table `theme`
--

DROP TABLE IF EXISTS `theme`;
CREATE TABLE IF NOT EXISTS `theme` (
  `id_theme` smallint NOT NULL AUTO_INCREMENT,
  `lib_theme` varchar(50) NOT NULL,
  PRIMARY KEY (`id_theme`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `theme`
--

INSERT INTO `theme` (`id_theme`, `lib_theme`) VALUES
(1, 'Fantasy'),
(2, 'Science-fiction'),
(3, 'Post-apocalyptique'),
(4, 'Historique'),
(5, 'Monde ouvert'),
(6, 'Guerre'),
(7, 'Enquête'),
(8, 'Survie'),
(9, 'Magie'),
(10, 'Cyberpunk'),
(11, 'Familial');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` smallint NOT NULL AUTO_INCREMENT,
  `mail` varchar(100) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `mail` (`mail`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `mail`, `nom`, `prenom`, `pass_hash`, `admin`) VALUES
(1, 'admin@gamecatalog.local', 'Admin', 'Principal', '$2y$12$Dgozqi7W7EaY9tXMEwTYGO2xzAT2D/hMZ3XvZnUrEQ75cAw0to1uy', 1),
(2, 'user1@gamecatalog.local', 'Martin', 'Lucie', '$2y$12$Dgozqi7W7EaY9tXMEwTYGO2xzAT2D/hMZ3XvZnUrEQ75cAw0to1uy', 0),
(3, 'user2@gamecatalog.local', 'Durand', 'Hugo', '$2y$12$Dgozqi7W7EaY9tXMEwTYGO2xzAT2D/hMZ3XvZnUrEQ75cAw0to1uy', 0),
(4, 'user3@gamecatalog.local', 'Bernard', 'Emma', '$2y$12$Dgozqi7W7EaY9tXMEwTYGO2xzAT2D/hMZ3XvZnUrEQ75cAw0to1uy', 0);

-- --------------------------------------------------------

--
-- Structure de la table `vendu_par`
--

DROP TABLE IF EXISTS `vendu_par`;
CREATE TABLE IF NOT EXISTS `vendu_par` (
  `id_distributeur` smallint NOT NULL,
  `id_game` smallint NOT NULL,
  `prix` decimal(6,2) NOT NULL,
  PRIMARY KEY (`id_distributeur`,`id_game`),
  KEY `id_distributeur` (`id_distributeur`),
  KEY `id_game` (`id_game`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vendu_par`
--

INSERT INTO `vendu_par` (`id_distributeur`, `id_game`, `prix`) VALUES
(1, 3, 39.99),
(1, 4, 59.99),
(1, 6, 59.99),
(1, 7, 29.99),
(1, 8, 29.99),
(1, 9, 69.99),
(1, 10, 49.99),
(1, 11, 39.99),
(1, 12, 19.99),
(2, 6, 59.99),
(2, 8, 29.99),
(3, 3, 39.99),
(4, 1, 59.99),
(4, 2, 49.99),
(4, 7, 29.99),
(5, 3, 49.99),
(5, 4, 69.99),
(5, 5, 39.99),
(5, 6, 59.99),
(5, 7, 29.99),
(5, 8, 29.99),
(5, 9, 69.99),
(5, 10, 59.99),
(5, 11, 39.99),
(6, 3, 49.99),
(6, 4, 69.99),
(6, 6, 59.99),
(6, 7, 29.99),
(6, 8, 29.99),
(6, 10, 59.99),
(6, 11, 39.99),
(6, 12, 19.99),
(7, 6, 59.99);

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
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
