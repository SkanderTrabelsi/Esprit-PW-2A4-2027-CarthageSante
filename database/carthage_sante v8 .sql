-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 05 déc. 2026 à 12:07
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `carthage_sante`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `niveau_acces` enum('super','moderateur') DEFAULT 'moderateur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `id_utilisateur`, `niveau_acces`) VALUES
(1, 3, 'super');

-- --------------------------------------------------------

--
-- Structure de la table `affectations_urgence`
--

CREATE TABLE `affectations_urgence` (
  `id_affectation` int(11) NOT NULL,
  `id_alerte` int(11) NOT NULL,
  `id_medecin` int(11) NOT NULL,
  `statut` enum('affectee','terminee') NOT NULL DEFAULT 'affectee',
  `date_affectation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `alertes`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `alertes` (
`id_alerte` int(11)
,`id` int(11)
,`id_utilisateur` int(11)
,`titre` varchar(150)
,`type_urgence` enum('don_sang','medicale','materiel','autre')
,`description` text
,`localisation` varchar(255)
,`niveau_priorite` enum('faible','moyenne','elevee','critique')
,`statut` enum('en_attente','en_cours','traitee','annulee')
,`date_creation` datetime
);

-- --------------------------------------------------------

--
-- Structure de la table `alertes_urgence`
--

CREATE TABLE `alertes_urgence` (
  `id_alerte` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `type_urgence` enum('don_sang','medicale','materiel','autre') NOT NULL,
  `description` text NOT NULL,
  `localisation` varchar(255) NOT NULL,
  `niveau_priorite` enum('faible','moyenne','elevee','critique') DEFAULT 'moyenne',
  `statut` enum('en_attente','en_cours','traitee','annulee') DEFAULT 'en_attente',
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `alertes_urgence`
--

INSERT INTO `alertes_urgence` (`id_alerte`, `id_utilisateur`, `titre`, `type_urgence`, `description`, `localisation`, `niveau_priorite`, `statut`, `date_creation`) VALUES
(1, 2, 'jqbzd', 'don_sang', 'snnsjkksjks', 'radse', 'moyenne', 'traitee', '2026-11-30 13:45:34'),
(2, 2, 'qqq', 'medicale', 'ssss', 'rades', 'elevee', 'en_attente', '2026-12-05 10:35:07'),
(3, 2, 'aaaaaaaaaaaaaaa', 'don_sang', 'hhhhhhhhhhhh', 'raaaaaaaaaaa', 'moyenne', 'en_attente', '2026-12-05 11:50:22');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `equipements`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `equipements` (
`id` int(11)
,`id_equipement` int(11)
,`id_alerte` int(11)
,`type_besoin` enum('sang','materiel_medical','medicament','autre')
,`nom_equipement` varchar(150)
,`groupe_sanguin` enum('A+','A-','B+','B-','AB+','AB-','O+','O-')
,`quantite` int(11)
,`description` text
,`statut` enum('disponible','recherche','satisfait')
);

-- --------------------------------------------------------

--
-- Structure de la table `equipements_urgence`
--

CREATE TABLE `equipements_urgence` (
  `id_equipement` int(11) NOT NULL,
  `id_alerte` int(11) NOT NULL,
  `type_besoin` enum('sang','materiel_medical','medicament','autre') NOT NULL,
  `nom_equipement` varchar(150) NOT NULL,
  `groupe_sanguin` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `statut` enum('disponible','recherche','satisfait') DEFAULT 'recherche'
) ;

--
-- Déchargement des données de la table `equipements_urgence`
--

INSERT INTO `equipements_urgence` (`id_equipement`, `id_alerte`, `type_besoin`, `nom_equipement`, `groupe_sanguin`, `quantite`, `description`, `statut`) VALUES
(1, 1, 'materiel_medical', 'oooo', 'AB-', 1, 'kqkkq', 'satisfait'),
(2, 1, 'sang', 'kj', 'B+', 1, 'sqdzed', 'satisfait'),
(3, 1, 'sang', 'oooo', 'AB-', 1, 'qqqqqqqqq', 'disponible'),
(4, 1, 'sang', 'dges', NULL, 1, 'deg', 'recherche');

-- --------------------------------------------------------

--
-- Structure de la table `historique_reclamations`
--

CREATE TABLE `historique_reclamations` (
  `id_historique` int(11) NOT NULL,
  `id_reclamation` int(11) NOT NULL,
  `statut` enum('nouvelle','en_cours','resolue','rejetee') NOT NULL,
  `message` varchar(255) NOT NULL,
  `date_changement` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_reclamations`
--

INSERT INTO `historique_reclamations` (`id_historique`, `id_reclamation`, `statut`, `message`, `date_changement`) VALUES
(1, 1, 'resolue', 'État initial importé lors de la migration', '2026-12-05 10:30:11'),
(2, 2, 'nouvelle', 'Réclamation créée', '2026-12-05 11:45:14');

-- --------------------------------------------------------

--
-- Structure de la table `historique_urgences`
--

CREATE TABLE `historique_urgences` (
  `id_historique` int(11) NOT NULL,
  `id_alerte` int(11) NOT NULL,
  `statut` enum('en_attente','en_cours','traitee','annulee') NOT NULL,
  `message` varchar(255) NOT NULL,
  `date_changement` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_urgences`
--

INSERT INTO `historique_urgences` (`id_historique`, `id_alerte`, `statut`, `message`, `date_changement`) VALUES
(1, 1, 'traitee', 'État initial importé lors de la migration', '2026-12-05 10:30:11'),
(2, 2, 'en_attente', 'Alerte créée', '2026-12-05 10:35:07'),
(3, 3, 'en_attente', 'Alerte créée', '2026-12-05 11:50:22');

-- --------------------------------------------------------

--
-- Structure de la table `medecins`
--

CREATE TABLE `medecins` (
  `id_medecin` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `specialite` varchar(100) NOT NULL,
  `num_ordre_medecin` varchar(50) NOT NULL,
  `adresse_cabinet` varchar(255) DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `horaires_travail` varchar(255) DEFAULT NULL,
  `teleconsultation_active` tinyint(1) DEFAULT 0,
  `disponible` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `medecins`
--

INSERT INTO `medecins` (`id_medecin`, `id_utilisateur`, `specialite`, `num_ordre_medecin`, `adresse_cabinet`, `ville`, `latitude`, `longitude`, `horaires_travail`, `teleconsultation_active`, `disponible`) VALUES
(1, 4, 'Médecine générale', 'TEST-2026-001', 'Avenue Habib Bourguiba', 'Tunis', NULL, NULL, 'Lundi-Vendredi 08h-17h', 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id_notification` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_notification` enum('urgence','reclamation') NOT NULL,
  `titre` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `lien` varchar(255) NOT NULL,
  `lue` tinyint(1) NOT NULL DEFAULT 0,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id_notification`, `id_utilisateur`, `type_notification`, `titre`, `message`, `lien`, `lue`, `date_creation`) VALUES
(1, 4, 'urgence', 'Notification de test', 'Bienvenue docteur. Ceci est une notification de test.', 'espace_medecin', 0, '2026-12-05 11:42:41'),
(2, 4, 'urgence', 'Notification de test', 'Bienvenue docteur. Ceci est une notification de test.', 'espace_medecin', 0, '2026-12-05 11:43:53'),
(3, 3, 'reclamation', 'Nouvelle réclamation', 'Une nouvelle réclamation a été déposée : ssssss', 'reclamations', 1, '2026-12-05 11:45:14'),
(4, 4, 'reclamation', 'Nouvelle réclamation', 'Une nouvelle réclamation a été déposée : ssssss', 'reclamations', 0, '2026-12-05 11:45:14'),
(6, 3, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : aaaaaaaaaaaaaaa', 'alertes', 0, '2026-12-05 11:50:22'),
(7, 4, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : aaaaaaaaaaaaaaa', 'alertes', 0, '2026-12-05 11:50:22');

-- --------------------------------------------------------

--
-- Structure de la table `pharmacies`
--

CREATE TABLE `pharmacies` (
  `id_pharmacie` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `nom_officine` varchar(150) NOT NULL,
  `num_autorisation` varchar(50) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `horaires_ouverture` varchar(255) DEFAULT NULL,
  `type_ouverture` enum('jour','nuit') DEFAULT 'jour',
  `est_de_garde` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reclamations`
--

CREATE TABLE `reclamations` (
  `id_reclamation` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `sujet` varchar(150) NOT NULL,
  `categorie` enum('service','technique','medecin','pharmacie','autre') DEFAULT 'autre',
  `description` text NOT NULL,
  `statut` enum('nouvelle','en_cours','resolue','rejetee') DEFAULT 'nouvelle',
  `date_reclamation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reclamations`
--

INSERT INTO `reclamations` (`id_reclamation`, `id_utilisateur`, `sujet`, `categorie`, `description`, `statut`, `date_reclamation`) VALUES
(1, 2, 'jsjjsjsj', 'medecin', 'jeejeeieie', 'resolue', '2026-11-30 13:46:14'),
(2, 2, 'ssssss', 'medecin', 'sssssss', 'nouvelle', '2026-12-05 11:45:14');

-- --------------------------------------------------------

--
-- Structure de la table `reponses`
--

CREATE TABLE `reponses` (
  `id_reponse` int(11) NOT NULL,
  `id_reclamation` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_reponse` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reponses`
--

INSERT INTO `reponses` (`id_reponse`, `id_reclamation`, `id_utilisateur`, `message`, `date_reponse`) VALUES
(1, 1, 3, 'ok', '2026-12-03 18:43:48');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `urgences`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `urgences` (
`id` int(11)
,`id_urgence` int(11)
,`id_alerte` int(11)
,`id_utilisateur` int(11)
,`titre` varchar(150)
,`type_urgence` enum('don_sang','medicale','materiel','autre')
,`description` text
,`localisation` varchar(255)
,`niveau_priorite` enum('faible','moyenne','elevee','critique')
,`statut` enum('en_attente','en_cours','traitee','annulee')
,`date_creation` datetime
);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe_hash` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `photo_profil_url` varchar(255) DEFAULT NULL,
  `role` enum('admin','patient','medecin','pharmacie') NOT NULL,
  `statut` enum('actif','en_attente','suspendu') DEFAULT 'actif',
  `date_creation` datetime DEFAULT current_timestamp(),
  `derniere_connexion` datetime DEFAULT NULL,
  `token_souvenir` char(64) DEFAULT NULL,
  `token_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe_hash`, `telephone`, `photo_profil_url`, `role`, `statut`, `date_creation`, `derniere_connexion`, `token_souvenir`, `token_expiration`) VALUES
(1, 'prvv', 'le', 'bechirbrahmi00@gmail.com', '$2y$12$4Bc2ObNRdXQadmUPln4r9.WRrrK0em5u9YXmiBgIQtzJEwZxHD.vK', '26593749', NULL, 'patient', 'actif', '2026-11-24 14:28:22', NULL, NULL, NULL),
(2, 'prvv', 'le', 'bechirbrahmi0@gmail.com', '$2y$12$mjJbvPmwYFp40Mmum.gAqegNUC3NoAALdqskbiaLnCQNAiGRcKZoC', '26593749', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-30 13:35:21', '2026-12-05 11:59:31', NULL, NULL),
(3, 'Admin', 'Carthage', 'admin@carthage.tn', '$2y$12$MKcYQ0DFZXGLxriA0XTHteAFrRgc8N69gInei1ELEtH.qSX9fFKBe', '22123456', NULL, 'admin', 'actif', '2026-12-03 18:41:07', '2026-12-05 12:06:58', NULL, NULL),
(4, 'Test', 'Medecin', 'medecin.test@carthagesante.tn', '$2y$12$X7acy8w3p4WmkDRsmJxfbeMqQjzN/1Lfu01Ct17lSipoOO8fOwwvu', '22123456', NULL, 'medecin', 'actif', '2026-12-05 11:41:00', NULL, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `affectations_urgence`
--
ALTER TABLE `affectations_urgence`
  ADD PRIMARY KEY (`id_affectation`),
  ADD UNIQUE KEY `uq_affectation_alerte` (`id_alerte`),
  ADD KEY `idx_affectation_medecin_statut` (`id_medecin`,`statut`);

--
-- Index pour la table `alertes_urgence`
--
ALTER TABLE `alertes_urgence`
  ADD PRIMARY KEY (`id_alerte`),
  ADD KEY `idx_alerte_user` (`id_utilisateur`),
  ADD KEY `idx_alerte_statut` (`statut`);

--
-- Index pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  ADD PRIMARY KEY (`id_equipement`),
  ADD KEY `idx_equipement_alerte` (`id_alerte`);

--
-- Index pour la table `historique_reclamations`
--
ALTER TABLE `historique_reclamations`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_hist_reclamation` (`id_reclamation`);

--
-- Index pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_hist_urgence_alerte` (`id_alerte`);

--
-- Index pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD PRIMARY KEY (`id_medecin`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_ordre_medecin` (`num_ordre_medecin`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id_notification`),
  ADD KEY `idx_notification_user` (`id_utilisateur`),
  ADD KEY `idx_notification_lue` (`lue`);

--
-- Index pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`id_pharmacie`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_autorisation` (`num_autorisation`);

--
-- Index pour la table `reclamations`
--
ALTER TABLE `reclamations`
  ADD PRIMARY KEY (`id_reclamation`),
  ADD KEY `idx_reclamation_user` (`id_utilisateur`),
  ADD KEY `idx_reclamation_statut` (`statut`);

--
-- Index pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD PRIMARY KEY (`id_reponse`),
  ADD KEY `idx_reponse_reclamation` (`id_reclamation`),
  ADD KEY `idx_reponse_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `affectations_urgence`
--
ALTER TABLE `affectations_urgence`
  MODIFY `id_affectation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `alertes_urgence`
--
ALTER TABLE `alertes_urgence`
  MODIFY `id_alerte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historique_reclamations`
--
ALTER TABLE `historique_reclamations`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id_notification` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reclamations`
--
ALTER TABLE `reclamations`
  MODIFY `id_reclamation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `reponses`
--
ALTER TABLE `reponses`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure de la vue `alertes`
--
DROP TABLE IF EXISTS `alertes`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `alertes`  AS SELECT `alertes_urgence`.`id_alerte` AS `id_alerte`, `alertes_urgence`.`id_alerte` AS `id`, `alertes_urgence`.`id_utilisateur` AS `id_utilisateur`, `alertes_urgence`.`titre` AS `titre`, `alertes_urgence`.`type_urgence` AS `type_urgence`, `alertes_urgence`.`description` AS `description`, `alertes_urgence`.`localisation` AS `localisation`, `alertes_urgence`.`niveau_priorite` AS `niveau_priorite`, `alertes_urgence`.`statut` AS `statut`, `alertes_urgence`.`date_creation` AS `date_creation` FROM `alertes_urgence` ;

-- --------------------------------------------------------

--
-- Structure de la vue `equipements`
--
DROP TABLE IF EXISTS `equipements`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `equipements`  AS SELECT `equipements_urgence`.`id_equipement` AS `id`, `equipements_urgence`.`id_equipement` AS `id_equipement`, `equipements_urgence`.`id_alerte` AS `id_alerte`, `equipements_urgence`.`type_besoin` AS `type_besoin`, `equipements_urgence`.`nom_equipement` AS `nom_equipement`, `equipements_urgence`.`groupe_sanguin` AS `groupe_sanguin`, `equipements_urgence`.`quantite` AS `quantite`, `equipements_urgence`.`description` AS `description`, `equipements_urgence`.`statut` AS `statut` FROM `equipements_urgence` ;

-- --------------------------------------------------------

--
-- Structure de la vue `urgences`
--
DROP TABLE IF EXISTS `urgences`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `urgences`  AS SELECT `alertes_urgence`.`id_alerte` AS `id`, `alertes_urgence`.`id_alerte` AS `id_urgence`, `alertes_urgence`.`id_alerte` AS `id_alerte`, `alertes_urgence`.`id_utilisateur` AS `id_utilisateur`, `alertes_urgence`.`titre` AS `titre`, `alertes_urgence`.`type_urgence` AS `type_urgence`, `alertes_urgence`.`description` AS `description`, `alertes_urgence`.`localisation` AS `localisation`, `alertes_urgence`.`niveau_priorite` AS `niveau_priorite`, `alertes_urgence`.`statut` AS `statut`, `alertes_urgence`.`date_creation` AS `date_creation` FROM `alertes_urgence` ;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `affectations_urgence`
--
ALTER TABLE `affectations_urgence`
  ADD CONSTRAINT `fk_affectation_alerte` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_affectation_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id_medecin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `alertes_urgence`
--
ALTER TABLE `alertes_urgence`
  ADD CONSTRAINT `fk_alerte_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  ADD CONSTRAINT `fk_equipement_alerte` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historique_reclamations`
--
ALTER TABLE `historique_reclamations`
  ADD CONSTRAINT `fk_hist_reclamation` FOREIGN KEY (`id_reclamation`) REFERENCES `reclamations` (`id_reclamation`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD CONSTRAINT `fk_hist_urgence_alerte` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE;

--
-- Contraintes pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD CONSTRAINT `fk_medecin_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notification_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD CONSTRAINT `fk_pharmacie_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reclamations`
--
ALTER TABLE `reclamations`
  ADD CONSTRAINT `fk_reclamation_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD CONSTRAINT `fk_reponse_reclamation` FOREIGN KEY (`id_reclamation`) REFERENCES `reclamations` (`id_reclamation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reponse_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
