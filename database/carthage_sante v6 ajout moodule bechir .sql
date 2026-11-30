-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 30 nov. 2026 à 13:40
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
  `teleconsultation_active` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `derniere_connexion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe_hash`, `telephone`, `photo_profil_url`, `role`, `statut`, `date_creation`, `derniere_connexion`) VALUES
(1, 'prvv', 'le', 'bechirbrahmi00@gmail.com', '$2y$12$4Bc2ObNRdXQadmUPln4r9.WRrrK0em5u9YXmiBgIQtzJEwZxHD.vK', '26593749', NULL, 'patient', 'actif', '2026-11-24 14:28:22', NULL),
(2, 'prvv', 'le', 'bechirbrahmi0@gmail.com', '$2y$12$mjJbvPmwYFp40Mmum.gAqegNUC3NoAALdqskbiaLnCQNAiGRcKZoC', '26593749', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-30 13:35:21', '2026-11-30 13:36:47');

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
-- Index pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD PRIMARY KEY (`id_medecin`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_ordre_medecin` (`num_ordre_medecin`);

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
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `alertes_urgence`
--
ALTER TABLE `alertes_urgence`
  MODIFY `id_alerte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reclamations`
--
ALTER TABLE `reclamations`
  MODIFY `id_reclamation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reponses`
--
ALTER TABLE `reponses`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
-- Contraintes pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD CONSTRAINT `fk_medecin_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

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
