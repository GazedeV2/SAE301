-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 17 déc. 2026 à 11:39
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

-- --------------------------------------------------------

--
-- Structure de la table `favori`
--

CREATE TABLE `favori` (
  `idUtilisateur` int(11) NOT NULL,
  `idCreation` int(11) NOT NULL,
  `dateAjout` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(2, 'admin', 'admin@cubarium.test', '$2y$10$PM4nj6c6jkoExguOLXqQ.OQhKSpJjq0mG3dBCD9YH7g2pIyYSERIe', NULL, 'admin', 0, '2026-12-17 11:26:19');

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
  MODIFY `idBloc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `capture`
--
ALTER TABLE `capture`
  MODIFY `idCapture` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `idCategorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `creation`
--
ALTER TABLE `creation`
  MODIFY `idCreation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `decision`
--
ALTER TABLE `decision`
  MODIFY `idDecision` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notification`
--
ALTER TABLE `notification`
  MODIFY `idNotification` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `signalement`
--
ALTER TABLE `signalement`
  MODIFY `idSignalement` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tentative_connexion`
--
ALTER TABLE `tentative_connexion`
  MODIFY `idTentative` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `visite`
--
ALTER TABLE `visite`
  MODIFY `idVisite` int(11) NOT NULL AUTO_INCREMENT;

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
