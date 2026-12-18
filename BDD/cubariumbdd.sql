-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 18 déc. 2026 à 12:08
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cubariumbdd`
--

-- --------------------------------------------------------

--
-- Structure de la table `aime`
--

CREATE TABLE `aime` (
  `idUtilisateur` int(11) NOT NULL,
  `idCreation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `aime`
--

INSERT INTO `aime` (`idUtilisateur`, `idCreation`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `bloc`
--

CREATE TABLE `bloc` (
  `idBloc` int(11) NOT NULL,
  `nom` varchar(120) NOT NULL,
  `texture` varchar(500) DEFAULT NULL,
  `tailleStack` int(11) NOT NULL DEFAULT 64
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `bloc`
--

INSERT INTO `bloc` (`idBloc`, `nom`, `texture`, `tailleStack`) VALUES
(1, 'minecraft:polished_blackstone', NULL, 64),
(2, 'minecraft:end_rod', NULL, 64),
(3, 'minecraft:black_concrete', NULL, 64),
(4, 'minecraft:polished_andesite', NULL, 64),
(5, 'minecraft:polished_diorite', NULL, 64),
(6, 'minecraft:smooth_stone', NULL, 64),
(7, 'minecraft:azalea_leaves', NULL, 64),
(8, 'minecraft:polished_blackstone_bricks', NULL, 64),
(9, 'minecraft:cracked_polished_blackstone_bricks', NULL, 64),
(10, 'minecraft:budding_amethyst', NULL, 64),
(11, 'minecraft:pearlescent_froglight', NULL, 64),
(12, 'minecraft:obsidian', NULL, 64),
(13, 'minecraft:polished_deepslate', NULL, 64),
(14, 'minecraft:dark_oak_leaves', NULL, 64),
(15, 'minecraft:polished_blackstone_wall', NULL, 64),
(16, 'minecraft:lantern', NULL, 64),
(17, 'minecraft:stone_brick_stairs', NULL, 64),
(18, 'minecraft:polished_andesite_stairs', NULL, 64),
(19, 'minecraft:andesite_wall', NULL, 64),
(20, 'minecraft:netherrack', NULL, 64),
(21, 'minecraft:stone_bricks', NULL, 64),
(23, 'minecraft:lava', NULL, 64),
(24, 'minecraft:stone_brick_slab', NULL, 64),
(25, 'minecraft:chest', NULL, 64),
(26, 'minecraft:sand', NULL, 64),
(27, 'minecraft:magma_block', NULL, 64),
(28, 'minecraft:polished_granite', NULL, 64),
(29, 'minecraft:cut_sandstone', NULL, 64),
(30, 'minecraft:chiseled_sandstone', NULL, 64),
(31, 'minecraft:sea_lantern', NULL, 64),
(33, 'minecraft:purpur_pillar', NULL, 64),
(34, 'minecraft:purpur_block', NULL, 64),
(36, 'minecraft:end_stone_bricks', NULL, 64),
(37, 'minecraft:magenta_stained_glass', NULL, 64),
(38, 'minecraft:purpur_stairs', NULL, 64),
(40, 'minecraft:ladder', NULL, 64),
(41, 'minecraft:purpur_slab', NULL, 64),
(43, 'minecraft:brewing_stand', NULL, 64),
(44, 'minecraft:dragon_wall_head', NULL, 64),
(45, 'minecraft:snow_block', NULL, 64),
(46, 'minecraft:ice', NULL, 64),
(47, 'minecraft:crafting_table', NULL, 64),
(48, 'minecraft:oak_trapdoor', NULL, 64),
(49, 'minecraft:redstone_torch', NULL, 64),
(50, 'minecraft:white_carpet', NULL, 64),
(51, 'minecraft:light_gray_carpet', NULL, 64),
(52, 'minecraft:red_bed', NULL, 1),
(53, 'minecraft:furnace', NULL, 64),
(54, 'minecraft:dark_oak_log', NULL, 64),
(55, 'minecraft:cobblestone', NULL, 64),
(56, 'minecraft:birch_planks', NULL, 64),
(57, 'minecraft:dark_oak_planks', NULL, 64),
(58, 'minecraft:dark_oak_slab', NULL, 64),
(59, 'minecraft:cobblestone_stairs', NULL, 64),
(60, 'minecraft:dark_oak_fence', NULL, 64),
(61, 'minecraft:dark_oak_stairs', NULL, 64),
(62, 'minecraft:cobblestone_slab', NULL, 64),
(63, 'minecraft:cobblestone_wall', NULL, 64),
(64, 'minecraft:torch', NULL, 64),
(65, 'minecraft:white_wall_banner', NULL, 64);

-- --------------------------------------------------------

--
-- Structure de la table `capture`
--

CREATE TABLE `capture` (
  `idCapture` int(11) NOT NULL,
  `url` varchar(500) NOT NULL,
  `texteAlt` varchar(255) DEFAULT NULL,
  `vue` varchar(50) DEFAULT NULL,
  `idCreation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `capture`
--

INSERT INTO `capture` (`idCapture`, `url`, `texteAlt`, `vue`, `idCreation`) VALUES
(12, 'uploads/captures/b62d1c4dd67cef842beca99d151146d7.webp', 'Navire de l\'End – vue d\'ensemble', 'miniature', 4),
(13, 'uploads/captures/b6e814ce56fe586d8b1919aa80df67cb.webp', 'Navire de l\'End – capture 1', NULL, 4),
(14, 'uploads/captures/6f74417e9ebd439a0f0fdbc4a6c8fb3a.webp', 'Avant-poste de pillards – vue d\'ensemble', 'miniature', 6),
(15, 'uploads/captures/8ac9c1119596a86d56085d5b4bdc8d24.jpg', 'Avant-poste de pillards – capture 1', NULL, 6),
(16, 'uploads/captures/9279d64cb1843f385cda24cb4c8a61a7.webp', 'Igloo – vue d\'ensemble', 'miniature', 5),
(17, 'uploads/captures/5c50ec3232fb3e7c92c27ab9d670fd18.webp', 'Igloo – capture 1', NULL, 5),
(19, 'uploads/captures/52d9a548ee12b45cb11f5cad179726cc.png', 'Ruines des océans géante en sandstone – vue d\'ensemble', 'miniature', 3),
(20, 'uploads/captures/1750db23894a0cb3a169e00dac74c8be.png', 'Portail en ruine – vue d\'ensemble', 'miniature', 2),
(21, 'uploads/captures/db32a114837049af9bac0037058dab92.webp', 'Portail en ruine – capture 1', NULL, 2),
(22, 'uploads/captures/f9ced62f08de932df4578fea185f5f67.png', 'Crâne de squelette pirate – vue d\'ensemble', 'miniature', 1);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `idCategorie` int(11) NOT NULL,
  `nom` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`idCategorie`, `nom`) VALUES
(9, 'Autre'),
(2, 'Château'),
(6, 'Décoration'),
(4, 'Ferme'),
(1, 'Maison'),
(8, 'Monument'),
(7, 'Pixel art'),
(5, 'Redstone'),
(3, 'Village');

-- --------------------------------------------------------

--
-- Structure de la table `contient`
--

CREATE TABLE `contient` (
  `idCreation` int(11) NOT NULL,
  `idBloc` int(11) NOT NULL,
  `quantite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contient`
--

INSERT INTO `contient` (`idCreation`, `idBloc`, `quantite`) VALUES
(1, 1, 1521),
(1, 2, 51),
(1, 3, 4314),
(1, 4, 1659),
(1, 5, 956),
(1, 6, 2333),
(1, 7, 94),
(1, 8, 692),
(1, 9, 180),
(1, 10, 18),
(1, 11, 74),
(1, 12, 60),
(1, 13, 32),
(1, 14, 22),
(1, 15, 10),
(1, 16, 10),
(1, 17, 16),
(1, 18, 18),
(1, 19, 4),
(2, 12, 11),
(2, 20, 132),
(2, 21, 36),
(2, 23, 2),
(2, 24, 16),
(2, 25, 1),
(3, 25, 1),
(3, 26, 220),
(3, 27, 3),
(3, 28, 24),
(3, 29, 152),
(3, 30, 18),
(3, 31, 4),
(4, 2, 6),
(4, 12, 26),
(4, 25, 2),
(4, 33, 97),
(4, 34, 557),
(4, 36, 36),
(4, 37, 7),
(4, 38, 175),
(4, 40, 14),
(4, 41, 7),
(4, 43, 1),
(4, 44, 1),
(5, 45, 94),
(5, 46, 2),
(5, 47, 1),
(5, 48, 1),
(5, 49, 1),
(5, 50, 9),
(5, 51, 3),
(5, 52, 2),
(5, 53, 1),
(6, 25, 1),
(6, 54, 144),
(6, 55, 207),
(6, 56, 290),
(6, 57, 347),
(6, 58, 45),
(6, 59, 33),
(6, 60, 48),
(6, 61, 16),
(6, 62, 4),
(6, 63, 8),
(6, 64, 4),
(6, 65, 8);

-- --------------------------------------------------------

--
-- Structure de la table `creation`
--

CREATE TABLE `creation` (
  `idCreation` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `fichierNbt` varchar(500) NOT NULL,
  `categorie` varchar(80) DEFAULT NULL,
  `dimension` varchar(50) DEFAULT NULL,
  `difficulte` varchar(50) DEFAULT NULL,
  `taille` varchar(20) DEFAULT NULL,
  `tempsEstime` int(11) DEFAULT NULL,
  `lienVideo` varchar(500) DEFAULT NULL,
  `estPreset` tinyint(1) NOT NULL DEFAULT 0,
  `statut` varchar(20) NOT NULL DEFAULT 'brouillon',
  `dateCreation` datetime NOT NULL DEFAULT current_timestamp(),
  `idUtilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `creation`
--

INSERT INTO `creation` (`idCreation`, `titre`, `description`, `fichierNbt`, `categorie`, `dimension`, `difficulte`, `taille`, `tempsEstime`, `lienVideo`, `estPreset`, `statut`, `dateCreation`, `idUtilisateur`) VALUES
(1, 'Crâne de squelette pirate', 'Build d\'un crâne dans l\'univers des pirates', 'uploads/nbt/d0e224ae2e53397372eb894f14e13e88.nbt', 'Autre', 'Overworld', 'Difficile', 'Grande', 180, NULL, 0, 'publie', '2026-12-17 14:29:39', 3),
(2, 'Portail en ruine', 'Des portails en ruine se génèrent dans tous les biomes du Nether et de la Surface, sauf les abîmes. Ils peuvent se générer sous terre, sous l\'eau ou exposés à l\'air. S\'ils se génèrent sous terre, ils auront des poches d\'air autour d\'eux. Le terrain naturel autour des portails en ruine est fait en netherrack. Ils généreront également une couche de netherrack en dessous d\'eux.', 'uploads/nbt/77d0de018616de24237f16aa28643bf9.nbt', 'Autre', 'Overworld', 'Facile', 'Petite', 15, 'https://www.youtube.com/watch?reload=9&v=b72iKhiOjfo', 1, 'publie', '2026-12-18 08:53:47', 2),
(3, 'Ruines des océans géante en sandstone', 'Les “ruines océaniques” chaudes sont les structures générées dans les océans chauds, tièdes et profonds tièdes, composées principalement de grès (sandstone) et de pierre, et qui peuvent atteindre la taille d’un village en ruine', 'uploads/nbt/8c9f6ae99161f51f1ac505cefc3db52e.nbt', 'Monument', 'Overworld', 'Moyen', 'Petite', 30, NULL, 1, 'publie', '2026-12-18 10:15:07', 2),
(4, 'Navire de l\'End', 'Le navire de l\'End est une structure flottante générée dans les airs face aux quais de certaines cités de l\'End, composée principalement de blocs de purpur et de pierre taillée de l\'End, qui abrite des coffres de butin, une tête de dragon à sa proue et une paire d\'élytres gardée par un Shulker dans sa cale.', 'uploads/nbt/a9c390b6abe2db97fc6cffbce1bb131e.nbt', 'Autre', 'End', 'Expert', 'Petite', 60, 'https://youtu.be/AFRGoqy6jaY?si=JKBMsZNmGNDUZ4gf', 1, 'publie', '2026-12-18 10:49:34', 2),
(5, 'Igloo', 'L\'igloo est une petite structure en forme de dôme générée dans les biomes enneigés comme les plaines, les taïgas et les pentes enneigées, composée principalement de blocs de neige et de glace, qui abrite un espace de vie basique et cache parfois un sous-sol secret en pierre taillée renfermant un coffre, un alambic ainsi qu\'un villageois et un zombie-villageois.', 'uploads/nbt/8cdf38a9597c3cedce6dca4a25056e4c.nbt', 'Maison', 'Overworld', 'Facile', 'Petite', 15, 'https://youtu.be/RrFmljVg8bQ?si=XVPKtFx13tCnB65J', 1, 'publie', '2026-12-18 11:09:07', 2),
(6, 'Avant-poste de pillards', 'L\'avant-poste de pillards est une tour de guet générée dans de nombreux biomes comme les plaines, les déserts, les savanes, les taïgas ou les sommets montagneux, composée principalement de bois de chêne noir et de pierres taillées, qui est gardée par des pillards et abrite un coffre de butin au sommet ainsi que des structures annexes comme des tentes, des cibles et des cages enfermant parfois un golem de fer ou des allays.', 'uploads/nbt/a7c6eb53c3d05c7685a56800142c5ed6.nbt', 'Autre', 'Overworld', 'Difficile', 'Petite', 60, 'https://youtu.be/uq6kRPpLYC4?si=wgiaiB1tj4SW_zCL', 1, 'publie', '2026-12-18 11:24:49', 2);

-- --------------------------------------------------------

--
-- Structure de la table `decision`
--

CREATE TABLE `decision` (
  `idDecision` int(11) NOT NULL,
  `action` varchar(30) NOT NULL,
  `typeCible` varchar(20) NOT NULL,
  `cible` varchar(255) NOT NULL,
  `nbSignalements` int(11) NOT NULL,
  `motifs` text DEFAULT NULL,
  `dateDecision` datetime NOT NULL DEFAULT current_timestamp(),
  `idAdmin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `decision`
--

INSERT INTO `decision` (`idDecision`, `action`, `typeCible`, `cible`, `nbSignalements`, `motifs`, `dateDecision`, `idAdmin`) VALUES
(1, 'ignorer', 'creation', 'Crâne de squelette pirate · par BriocheCompote', 1, 'Contenu inapproprié ou choquant', '2026-12-18 11:39:04', 2);

-- --------------------------------------------------------

--
-- Structure de la table `favori`
--

CREATE TABLE `favori` (
  `idUtilisateur` int(11) NOT NULL,
  `idCreation` int(11) NOT NULL,
  `dateAjout` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `favori`
--

INSERT INTO `favori` (`idUtilisateur`, `idCreation`, `dateAjout`) VALUES
(1, 1, '2026-12-17 17:06:10'),
(3, 1, '2026-12-17 14:46:54');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

CREATE TABLE `notification` (
  `idNotification` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `estLue` tinyint(1) NOT NULL DEFAULT 0,
  `dateNotification` datetime NOT NULL DEFAULT current_timestamp(),
  `idUtilisateur` int(11) NOT NULL,
  `idCreation` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `preference`
--

CREATE TABLE `preference` (
  `idUtilisateur` int(11) NOT NULL,
  `niveau` varchar(50) DEFAULT NULL,
  `reduireAnimations` tinyint(1) NOT NULL DEFAULT 0,
  `tailleTexte` varchar(30) NOT NULL DEFAULT 'normale',
  `contrasteEleve` tinyint(1) NOT NULL DEFAULT 0,
  `policeDyslexie` tinyint(1) NOT NULL DEFAULT 0,
  `modeNuit` tinyint(1) NOT NULL DEFAULT 0,
  `langue` varchar(10) NOT NULL DEFAULT 'fr',
  `economieDonnees` tinyint(1) NOT NULL DEFAULT 0,
  `notificationsActives` tinyint(1) NOT NULL DEFAULT 1,
  `cookies` varchar(50) NOT NULL DEFAULT 'essentiels',
  `profilVisible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `preference`
--

INSERT INTO `preference` (`idUtilisateur`, `niveau`, `reduireAnimations`, `tailleTexte`, `contrasteEleve`, `policeDyslexie`, `modeNuit`, `langue`, `economieDonnees`, `notificationsActives`, `cookies`, `profilVisible`) VALUES
(1, NULL, 0, 'normale', 0, 0, 0, 'fr', 0, 1, 'essentiels', 1),
(2, NULL, 0, 'normale', 0, 0, 0, 'fr', 0, 1, 'essentiels', 1);

-- --------------------------------------------------------

--
-- Structure de la table `signalement`
--

CREATE TABLE `signalement` (
  `idSignalement` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `motif` text NOT NULL,
  `etat` varchar(30) NOT NULL DEFAULT 'en_attente',
  `dateSignalement` datetime NOT NULL DEFAULT current_timestamp(),
  `idUtilisateur` int(11) NOT NULL,
  `idCreation` int(11) DEFAULT NULL,
  `idUtilisateurSignale` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tentative_connexion`
--

CREATE TABLE `tentative_connexion` (
  `idTentative` int(11) NOT NULL,
  `cle` char(64) NOT NULL,
  `dateTentative` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tentative_connexion`
--

INSERT INTO `tentative_connexion` (`idTentative`, `cle`, `dateTentative`) VALUES
(2, '227a139b2d0f158050b5542327a01af02caf27028d0e765c5c3b769a71257468', '2026-12-17 14:26:59'),
(4, '227a139b2d0f158050b5542327a01af02caf27028d0e765c5c3b769a71257468', '2026-12-17 14:27:06');

-- --------------------------------------------------------

--
-- Structure de la table `themefavori`
--

CREATE TABLE `themefavori` (
  `idUtilisateur` int(11) NOT NULL,
  `theme` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idUtilisateur` int(11) NOT NULL,
  `pseudo` varchar(80) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `photoProfil` varchar(500) DEFAULT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'membre',
  `estSuspendu` tinyint(1) NOT NULL DEFAULT 0,
  `dateInscription` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtilisateur`, `pseudo`, `email`, `mdp`, `photoProfil`, `role`, `estSuspendu`, `dateInscription`) VALUES
(1, 'Gazede', 'matheo.lapierre07@gmail.com', '$2y$10$5ik778XwuQac5vFmc8yxbOdarGZ6un1sk3G1byzQOEeqWtQl.3362', NULL, 'membre', 0, '2026-12-17 09:57:56'),
(2, 'admin', 'admin@cubarium.test', '$2y$10$PM4nj6c6jkoExguOLXqQ.OQhKSpJjq0mG3dBCD9YH7g2pIyYSERIe', NULL, 'admin', 0, '2026-12-17 11:26:19'),
(3, 'BriocheCompote', 'lennybaremond@gmail.com', '$2y$10$odYhF/m2AfVyXB9/AXPTyOHIVJcyw2nkdUcv9oVZx59B4J2tfAad2', NULL, 'membre', 0, '2026-12-17 14:27:35');

-- --------------------------------------------------------

--
-- Structure de la table `visite`
--

CREATE TABLE `visite` (
  `idVisite` int(11) NOT NULL,
  `idSession` varchar(255) NOT NULL,
  `dateVisite` datetime NOT NULL DEFAULT current_timestamp(),
  `idUtilisateur` int(11) DEFAULT NULL,
  `idCreation` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `visite`
--

INSERT INTO `visite` (`idVisite`, `idSession`, `dateVisite`, `idUtilisateur`, `idCreation`) VALUES
(1, 'fai8boham7qst66ts3osjh34ar', '2026-12-17 14:31:11', NULL, 1),
(2, 'qv7mrj8d68846a8p16s6gij5di', '2026-12-17 14:31:30', NULL, 1),
(3, '2kgt72duj9ldea1lvpe6mlujo5', '2026-12-17 14:33:33', NULL, 1),
(4, '99tg3konpuoq9sjudvbckah867', '2026-12-17 14:33:51', NULL, 1),
(6, '8o5ub3j8k6gn0drfkfnk92vqri', '2026-12-17 15:50:49', 1, 1),
(11, 'nkbanlvm7b7pf469iikj1fqc9l', '2026-12-17 17:50:08', 2, 1),
(12, 'p52n60sk240b6373rn853rgrsg', '2026-12-17 18:00:53', 2, 1),
(15, 'k70k56v484cdv1uk2scn2ajgds', '2026-12-17 18:26:23', 2, 1),
(16, 'idekeiro22lgc7pr166gg9f7k2', '2026-12-18 08:32:20', NULL, 1),
(17, 'eaigecb8hvciig32flifcaiqlc', '2026-12-18 08:32:53', 2, 1),
(19, 'm8du39c2teuj0m69mg3i2mo485', '2026-12-18 09:40:31', NULL, 2),
(25, 'a2u7pdao3mosg4f9vcccetnv22', '2026-12-18 11:36:46', 2, 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `aime`
--
ALTER TABLE `aime`
  ADD PRIMARY KEY (`idUtilisateur`,`idCreation`),
  ADD KEY `idx_aime_creation` (`idCreation`);

--
-- Index pour la table `bloc`
--
ALTER TABLE `bloc`
  ADD PRIMARY KEY (`idBloc`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `capture`
--
ALTER TABLE `capture`
  ADD PRIMARY KEY (`idCapture`),
  ADD KEY `fk_capture_creation` (`idCreation`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`idCategorie`),
  ADD UNIQUE KEY `uq_categorie_nom` (`nom`);

--
-- Index pour la table `contient`
--
ALTER TABLE `contient`
  ADD PRIMARY KEY (`idCreation`,`idBloc`),
  ADD KEY `fk_contient_bloc` (`idBloc`);

--
-- Index pour la table `creation`
--
ALTER TABLE `creation`
  ADD PRIMARY KEY (`idCreation`),
  ADD KEY `fk_creation_utilisateur` (`idUtilisateur`),
  ADD KEY `idx_creation_statut` (`statut`);

--
-- Index pour la table `decision`
--
ALTER TABLE `decision`
  ADD PRIMARY KEY (`idDecision`),
  ADD KEY `fk_decision_admin` (`idAdmin`);

--
-- Index pour la table `favori`
--
ALTER TABLE `favori`
  ADD PRIMARY KEY (`idUtilisateur`,`idCreation`),
  ADD KEY `idx_favori_creation` (`idCreation`);

--
-- Index pour la table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`idNotification`),
  ADD KEY `fk_notification_utilisateur` (`idUtilisateur`),
  ADD KEY `fk_notification_creation` (`idCreation`);

--
-- Index pour la table `preference`
--
ALTER TABLE `preference`
  ADD PRIMARY KEY (`idUtilisateur`);

--
-- Index pour la table `signalement`
--
ALTER TABLE `signalement`
  ADD PRIMARY KEY (`idSignalement`),
  ADD UNIQUE KEY `uq_signalement_auteur_creation` (`idUtilisateur`,`idCreation`),
  ADD UNIQUE KEY `uq_signalement_auteur_utilisateur` (`idUtilisateur`,`idUtilisateurSignale`),
  ADD KEY `fk_signalement_creation` (`idCreation`),
  ADD KEY `fk_signalement_utilisateur_signale` (`idUtilisateurSignale`);

--
-- Index pour la table `tentative_connexion`
--
ALTER TABLE `tentative_connexion`
  ADD PRIMARY KEY (`idTentative`),
  ADD KEY `idx_tentative_cle_date` (`cle`,`dateTentative`);

--
-- Index pour la table `themefavori`
--
ALTER TABLE `themefavori`
  ADD PRIMARY KEY (`idUtilisateur`,`theme`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUtilisateur`),
  ADD UNIQUE KEY `pseudo` (`pseudo`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `visite`
--
ALTER TABLE `visite`
  ADD PRIMARY KEY (`idVisite`),
  ADD UNIQUE KEY `uq_visite_session_creation` (`idSession`,`idCreation`),
  ADD KEY `fk_visite_utilisateur` (`idUtilisateur`),
  ADD KEY `idx_visite_creation` (`idCreation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `bloc`
--
ALTER TABLE `bloc`
  MODIFY `idBloc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT pour la table `capture`
--
ALTER TABLE `capture`
  MODIFY `idCapture` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `idCategorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `creation`
--
ALTER TABLE `creation`
  MODIFY `idCreation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `decision`
--
ALTER TABLE `decision`
  MODIFY `idDecision` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `notification`
--
ALTER TABLE `notification`
  MODIFY `idNotification` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `signalement`
--
ALTER TABLE `signalement`
  MODIFY `idSignalement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `tentative_connexion`
--
ALTER TABLE `tentative_connexion`
  MODIFY `idTentative` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `visite`
--
ALTER TABLE `visite`
  MODIFY `idVisite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `aime`
--
ALTER TABLE `aime`
  ADD CONSTRAINT `fk_aime_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_aime_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `capture`
--
ALTER TABLE `capture`
  ADD CONSTRAINT `fk_capture_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE;

--
-- Contraintes pour la table `contient`
--
ALTER TABLE `contient`
  ADD CONSTRAINT `fk_contient_bloc` FOREIGN KEY (`idBloc`) REFERENCES `bloc` (`idBloc`),
  ADD CONSTRAINT `fk_contient_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE;

--
-- Contraintes pour la table `creation`
--
ALTER TABLE `creation`
  ADD CONSTRAINT `fk_creation_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `decision`
--
ALTER TABLE `decision`
  ADD CONSTRAINT `fk_decision_admin` FOREIGN KEY (`idAdmin`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE SET NULL;

--
-- Contraintes pour la table `favori`
--
ALTER TABLE `favori`
  ADD CONSTRAINT `fk_favori_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favori_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `fk_notification_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_notification_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `preference`
--
ALTER TABLE `preference`
  ADD CONSTRAINT `fk_preference_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `signalement`
--
ALTER TABLE `signalement`
  ADD CONSTRAINT `fk_signalement_auteur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_signalement_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_signalement_utilisateur_signale` FOREIGN KEY (`idUtilisateurSignale`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `themefavori`
--
ALTER TABLE `themefavori`
  ADD CONSTRAINT `fk_themefavori_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `visite`
--
ALTER TABLE `visite`
  ADD CONSTRAINT `fk_visite_creation` FOREIGN KEY (`idCreation`) REFERENCES `creation` (`idCreation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_visite_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
