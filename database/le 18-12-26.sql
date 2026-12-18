-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 18 déc. 2026 à 13:31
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
(1, 1, 'super'),
(2, 2, 'moderateur'),
(3, 62, 'super');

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
-- Structure de la table `alertes_urgence`
--

CREATE TABLE `alertes_urgence` (
  `id_alerte` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `type_urgence` enum('don_sang','medicale','materiel','autre') NOT NULL,
  `description` text NOT NULL,
  `localisation` varchar(255) NOT NULL,
  `niveau_priorite` enum('faible','moyenne','elevee','critique') NOT NULL DEFAULT 'moyenne',
  `statut` enum('en_attente','en_cours','traitee','annulee') NOT NULL DEFAULT 'en_attente',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `alertes_urgence`
--

INSERT INTO `alertes_urgence` (`id_alerte`, `id_utilisateur`, `titre`, `type_urgence`, `description`, `localisation`, `niveau_priorite`, `statut`, `date_creation`) VALUES
(1, 11, 'sqzzq', 'don_sang', 'qqqqqqqqqq', 'qqq', 'moyenne', 'en_attente', '2026-12-07 22:43:19'),
(2, 7, 'eeeeeeeeeeeeeeee', 'don_sang', 'eeeeeeeeeeeeeeeeeeeee', 'eeeeeeeeeee', 'moyenne', 'en_attente', '2026-12-08 14:39:12');

-- --------------------------------------------------------

--
-- Structure de la table `campagnes_don`
--

CREATE TABLE `campagnes_don` (
  `id_campagne` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `lieu` varchar(255) NOT NULL,
  `date_campagne` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `description` text DEFAULT NULL,
  `organisateur` varchar(150) NOT NULL,
  `nb_places` int(11) NOT NULL DEFAULT 0,
  `statut` enum('prevue','en_cours','terminee','annulee') NOT NULL DEFAULT 'prevue',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `campagnes_don`
--

INSERT INTO `campagnes_don` (`id_campagne`, `titre`, `ville`, `lieu`, `date_campagne`, `heure_debut`, `heure_fin`, `description`, `organisateur`, `nb_places`, `statut`, `latitude`, `longitude`) VALUES
(1, 'Collecte de sang – Esprit', 'Ariana', 'Pôle Technologique, 2 Rue André Ampère', '2026-12-15', '09:00:00', '16:00:00', 'Grande collecte organisée au campus.', 'Centre National de Transfusion Sanguine', 80, 'prevue', NULL, NULL),
(2, 'Don de sang – Centre ville', 'Tunis', 'Place du 14 Janvier', '2026-12-20', '08:30:00', '14:00:00', 'Collecte ouverte à tous les donneurs.', 'Croissant-Rouge Tunisien', 60, 'prevue', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `categories_medicament`
--

CREATE TABLE `categories_medicament` (
  `id_categorie` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories_medicament`
--

INSERT INTO `categories_medicament` (`id_categorie`, `nom`, `description`) VALUES
(1, 'Antidouleurs', 'Médicaments contre la douleur et la fièvre'),
(2, 'Anti-inflammatoires', 'Médicaments qui réduisent l\'inflammation et la douleur.'),
(3, 'Antibiotiques', 'Médicaments contre les infections bactériennes, délivrés sur ordonnance.'),
(4, 'Digestion', 'Médicaments pour les troubles digestifs : brûlures d\'estomac, spasmes, diarrhée.'),
(5, 'Respiratoire', 'Médicaments pour les voies respiratoires : asthme, toux, rhume.'),
(6, 'Vitamines et compléments', 'Vitamines, minéraux et compléments alimentaires.'),
(9, 'test nouv cat', 'test'),
(11, 'ùdzdzdd', 'dz,dkz,dz'),
(12, 'Allergologie', 'Antihistaminiques et traitements contre les allergies saisonnières et cutanées.'),
(13, 'Cardiologie', 'Médicaments pour l\'hypertension artérielle, le cholestérol et la circulation.'),
(14, 'Diabétologie', 'Traitements pour la régulation de la glycémie et le diabète.'),
(15, 'Dermatologie', 'Crèmes, pommades et solutions pour les affections cutanées.'),
(16, 'Ophtalmologie et ORL', 'Collyres, gouttes nasales et auriculaires.'),
(17, 'Antiparasitaires et antifongiques', 'Médicaments contre les mycoses et les infections parasitaires.');

-- --------------------------------------------------------

--
-- Structure de la table `consultations_en_ligne`
--

CREATE TABLE `consultations_en_ligne` (
  `id_consultation` int(11) NOT NULL,
  `id_rendez_vous` int(11) NOT NULL,
  `plateforme` varchar(50) DEFAULT NULL,
  `lien_reunion` varchar(255) DEFAULT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `statut_consultation` enum('planifiee','en_cours','terminee') DEFAULT 'planifiee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `consultations_en_ligne`
--

INSERT INTO `consultations_en_ligne` (`id_consultation`, `id_rendez_vous`, `plateforme`, `lien_reunion`, `heure_debut`, `heure_fin`, `statut_consultation`) VALUES
(2, 16, 'Jitsi Meet', 'https://meet.jit.si/CarthageSante-16-zvve8nmv4t', '13:15:00', '14:00:00', 'planifiee'),
(3, 27, 'Jitsi Meet', 'https://meet.jit.si/CarthageSante-27-52c3bekqyp', '13:15:00', '14:00:00', 'planifiee');

-- --------------------------------------------------------

--
-- Structure de la table `conversations`
--

CREATE TABLE `conversations` (
  `id_conversation` int(11) NOT NULL,
  `id_patient` int(11) NOT NULL,
  `id_medecin` int(11) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `conversations`
--

INSERT INTO `conversations` (`id_conversation`, `id_patient`, `id_medecin`, `date_creation`) VALUES
(1, 4, 1, '2026-12-05 21:08:39'),
(2, 5, 3, '2026-12-06 17:35:02'),
(3, 5, 2, '2026-12-06 23:47:44'),
(4, 28, 32, '2026-12-07 00:56:13'),
(5, 32, 2, '2026-12-08 12:07:31'),
(6, 28, 33, '2026-12-16 12:16:06');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id_document` int(11) NOT NULL,
  `id_rendez_vous` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_document` varchar(50) DEFAULT NULL,
  `url_fichier` varchar(255) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `documents`
--

INSERT INTO `documents` (`id_document`, `id_rendez_vous`, `id_utilisateur`, `type_document`, `url_fichier`, `date_creation`) VALUES
(1, 8, 11, 'photo', 'uploads/documents/doc_974f315c551a87c7.png', '2026-12-02 14:39:46'),
(2, 9, 5, 'photo', 'Views/assets/uploads/documentsdoc_03ea0775fbb1d0ed.png', '2026-12-06 17:28:53'),
(3, 9, 5, 'photo', '../Views/assets/uploads/documentsdoc_a5edfb5648c8a289.png', '2026-12-06 18:01:06'),
(4, 9, 5, 'photo', '../../Views/assets/uploads/documentsdoc_e9d444b1d2d9fbb4.png', '2026-12-06 18:02:04'),
(5, 9, 5, 'photo', '../../../Views/assets/uploads/documentsdoc_82cf2be51207a1c3.png', '2026-12-06 18:03:10'),
(6, 9, 5, 'photo', '../../Views/assets/uploads/documents/doc_2cb48e949d217c7d.png', '2026-12-06 18:06:57'),
(7, 0, 0, 'photo', 'uploads/documents/doc_974f315c551a87c7.png', '2026-12-02 14:39:46'),
(8, 0, 0, 'photo', 'uploads/documents/doc_9a8ed0cc4d70cac1.jpg', '2026-12-06 10:57:41'),
(9, 17, 28, 'photo', 'uploads/documents/doc_974f315c551a87c7.png', '2026-12-02 14:39:46'),
(10, 22, 28, 'photo', 'uploads/documents/doc_9a8ed0cc4d70cac1.jpg', '2026-12-06 10:57:41'),
(11, 27, 28, 'photo', '../../Views/assets/uploads/documents/doc_12c484ff90610947.jpg', '2026-12-08 12:31:36'),
(12, 27, 27, 'compte_rendu', '../../Views/assets/uploads/documents/doc_4ebcf2feeb5fd7ba.jpg', '2026-12-08 12:32:49');

-- --------------------------------------------------------

--
-- Structure de la table `dossier`
--

CREATE TABLE `dossier` (
  `id_dossier` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `date_creation` date NOT NULL,
  `antecedent_medicaux` text DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `groupe_sanguin` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
  `vaccins` text DEFAULT NULL,
  `poids` decimal(5,2) DEFAULT NULL,
  `taille` decimal(5,2) DEFAULT NULL,
  `tension_arterielle` varchar(20) DEFAULT NULL,
  `glycelie` decimal(5,2) DEFAULT NULL,
  `frequence_cardiaque` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `dossier`
--

INSERT INTO `dossier` (`id_dossier`, `id_utilisateur`, `date_creation`, `antecedent_medicaux`, `allergies`, `groupe_sanguin`, `vaccins`, `poids`, `taille`, `tension_arterielle`, `glycelie`, `frequence_cardiaque`) VALUES
(2, 3, '2026-11-28', 'Asthme', 'Pénicilline', 'O+', 'Vaccin tétanos, hépatite B', 40.00, 170.00, '12/8', 0.90, 75),
(3, 4, '2026-11-28', 'diabéte type 1', 'Aucune allergie connue', 'AB+', 'Grippe, tétanos, hépatite B', 85.00, 190.00, '11/22', 1.10, 84),
(5, 11, '2026-12-07', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 29, '2026-12-08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 30, '2026-12-08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 31, '2026-12-08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 32, '2026-12-08', 'diabéte type 1', 'aucube allergie connue', 'AB+', 'grippe', 80.00, 190.00, '12/9', 1.10, 80),
(10, 66, '2026-12-17', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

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
  `description` text NOT NULL,
  `statut` enum('disponible','recherche','satisfait') NOT NULL DEFAULT 'recherche',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `equipements_urgence`
--

INSERT INTO `equipements_urgence` (`id_equipement`, `id_alerte`, `type_besoin`, `nom_equipement`, `groupe_sanguin`, `quantite`, `description`, `statut`, `date_creation`) VALUES
(1, 1, 'materiel_medical', 'qqq', NULL, 1, 'qqqqqq', 'recherche', '2026-12-07 22:43:19'),
(2, 2, 'sang', 'ee', 'A-', 1, 'eeeeeeeeeeeeeeeeeee', 'recherche', '2026-12-08 14:39:12'),
(3, 2, 'sang', 'ddddddddddddddd', 'AB+', 1, 'rrrrrrrrrrrrrrrrrrrrrrrrr', 'recherche', '2026-12-08 14:39:35');

-- --------------------------------------------------------

--
-- Structure de la table `historique_reclamations`
--

CREATE TABLE `historique_reclamations` (
  `id_historique` int(11) NOT NULL,
  `id_reclamation` int(11) NOT NULL,
  `statut` enum('nouvelle','en_cours','resolue','rejetee') NOT NULL,
  `message` varchar(500) NOT NULL,
  `date_changement` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historique_urgences`
--

CREATE TABLE `historique_urgences` (
  `id_historique` int(11) NOT NULL,
  `id_alerte` int(11) NOT NULL,
  `statut` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `date_changement` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_urgences`
--

INSERT INTO `historique_urgences` (`id_historique`, `id_alerte`, `statut`, `message`, `date_changement`) VALUES
(1, 1, 'en_attente', 'Alerte créée', '2026-12-07 22:43:19'),
(2, 2, 'en_attente', 'Alerte créée', '2026-12-08 14:39:12');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions_don`
--

CREATE TABLE `inscriptions_don` (
  `id_inscription` int(11) NOT NULL,
  `id_campagne` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_don` varchar(50) NOT NULL,
  `nature_don` varchar(50) NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `deja_donne` tinyint(1) NOT NULL DEFAULT 0,
  `date_dernier_don` date DEFAULT NULL,
  `lieu_dernier_don` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','confirmee','annulee','effectuee') NOT NULL DEFAULT 'en_attente',
  `token_qr` char(32) DEFAULT NULL,
  `date_confirmation` datetime DEFAULT NULL,
  `rappel_envoye` tinyint(1) NOT NULL DEFAULT 0,
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscriptions_don`
--

INSERT INTO `inscriptions_don` (`id_inscription`, `id_campagne`, `id_utilisateur`, `type_don`, `nature_don`, `date_rdv`, `heure_rdv`, `deja_donne`, `date_dernier_don`, `lieu_dernier_don`, `statut`, `token_qr`, `date_confirmation`, `rappel_envoye`, `date_inscription`) VALUES
(1, 1, 5, 'plasma', 'volontaire', '2026-12-15', '13:30:00', 0, NULL, NULL, 'effectuee', '61f619b27d7ad9ba5319fe198d47ccac', '2026-12-08 11:47:27', 0, '2026-12-08 11:46:00');

-- --------------------------------------------------------

--
-- Structure de la table `maladie`
--

CREATE TABLE `maladie` (
  `id_maladie` int(11) NOT NULL,
  `id_dossier` int(11) NOT NULL,
  `nom_maladie` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `date_diagnostic` date DEFAULT NULL,
  `statut` enum('en cours','guérie','chronique') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `maladie`
--

INSERT INTO `maladie` (`id_maladie`, `id_dossier`, `nom_maladie`, `description`, `date_diagnostic`, `statut`) VALUES
(4, 3, 'Migraine', 'Maux de tête intenses et répétitifs.', '2026-01-02', 'chronique'),
(13, 3, 'Grippe saisonnière', 'mal au gorge', '2026-12-10', 'chronique'),
(15, 9, 'migraine', 'maux de tete intenses et répetitifs', '2026-01-12', 'chronique');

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
  `disponible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `medecins`
--

INSERT INTO `medecins` (`id_medecin`, `id_utilisateur`, `specialite`, `num_ordre_medecin`, `adresse_cabinet`, `ville`, `latitude`, `longitude`, `horaires_travail`, `teleconsultation_active`, `disponible`) VALUES
(1, 4, 'Gencolog', '02135488415', 'nahj el madalina', 'Tunis', 20.12000000, 100.23546000, 'Lun-Mer', 0, 1),
(2, 8, 'generaliste', '0125445', 'Ariana, Ennaser', 'Ariana', 80.12345600, 100.23546000, 'Lun-Ven', 1, 1),
(3, 9, 'Ortho', '010203040506070809', 'dele3', 'sokra', 80.16500000, 100.25000000, 'Lun-Dim', 0, 1),
(5, 13, 'Cardiologie', 'TN-ORD-2026-0002', 'Rue de Marseille, Bab Souika', 'Tunis', 36.81900000, 10.16580000, 'Lun-Sam 09:00-18:00', 0, 1),
(6, 14, 'Dermatologie', 'TN-ORD-2026-0003', 'Avenue Habib Bourguiba, La Marsa', 'La Marsa', 36.87820000, 10.32470000, 'Lun-Ven 09:00-17:00', 1, 1),
(7, 15, 'Pédiatrie', 'TN-ORD-2026-0004', 'Rue Ennasr, Ariana Ville', 'Ariana', 36.86650000, 10.16470000, 'Lun-Sam 08:00-16:00', 1, 1),
(8, 16, 'Gynécologie-obstétrique', 'TN-ORD-2026-0005', 'Avenue de la République, Ben Arous', 'Ben Arous', 36.75310000, 10.21890000, 'Lun-Ven 09:00-18:00', 0, 1),
(9, 17, 'Ophtalmologie', 'TN-ORD-2026-0006', 'Rue Ibn Khaldoun, Manouba', 'Manouba', 36.81010000, 10.08630000, 'Lun-Jeu 08:30-16:30', 0, 1),
(10, 18, 'ORL', 'TN-ORD-2026-0007', 'Boulevard du 14 Janvier, Sousse', 'Sousse', 35.82560000, 10.60840000, 'Lun-Ven 08:00-17:00', 1, 1),
(11, 19, 'Orthopédie-traumatologie', 'TN-ORD-2026-0008', 'Route de Tunis, Sfax', 'Sfax', 34.74060000, 10.76030000, 'Lun-Sam 09:00-17:00', 0, 1),
(12, 20, 'Neurologie', 'TN-ORD-2026-0009', 'Avenue de la Corniche, Monastir', 'Monastir', 35.76430000, 10.81130000, 'Lun-Ven 09:00-16:00', 1, 1),
(13, 21, 'Psychiatrie', 'TN-ORD-2026-0010', 'Rue d\'Alger, Lafayette', 'Tunis', 36.83320000, 10.15200000, 'Lun-Ven 10:00-18:00', 1, 1),
(14, 22, 'Endocrinologie-diabétologie', 'TN-ORD-2026-0011', 'Avenue Habib Thameur, Nabeul', 'Nabeul', 36.45130000, 10.73570000, 'Lun-Ven 08:30-17:00', 1, 1),
(15, 23, 'Gastro-entérologie', 'TN-ORD-2026-0012', 'Rue de Palestine, Bizerte', 'Bizerte', 37.27440000, 9.87390000, 'Lun-Ven 09:00-17:00', 0, 1),
(21, 29, 'Radiologie', 'TN-ORD-2026-0018', 'Avenue de Carthage, Tunis', 'Tunis', 36.80080000, 10.18000000, 'Lun-Ven 08:00-16:00', 0, 1),
(22, 30, 'Pédiatrie', 'TN-ORD-2026-0019', 'Avenue Taieb Mehiri, Mahdia', 'Mahdia', 35.50470000, 11.06220000, 'Lun-Ven 08:30-16:30', 1, 1),
(23, 31, 'Cardiologie', 'TN-ORD-2026-0020', 'Avenue Habib Bourguiba, Gafsa', 'Gafsa', 34.42500000, 8.78420000, 'Lun-Ven 09:00-17:00', 0, 1),
(24, 32, 'Dermatologie', 'TN-ORD-2026-0021', 'Rue Habib Bourguiba, Houmt Souk', 'Djerba - Houmt Souk', 33.87600000, 10.85750000, 'Lun-Sam 09:00-17:00', 1, 1),
(25, 33, 'Médecine générale', 'TN-ORD-2026-0022', 'Avenue de l\'Environnement, Béja', 'Béja', 36.72560000, 9.18170000, 'Lun-Ven 08:00-16:00', 0, 1),
(26, 34, 'Gynécologie-obstétrique', 'TN-ORD-2026-0023', 'Rue Hedi Chaker, Sousse', 'Sousse', 35.83500000, 10.59000000, 'Lun-Ven 09:00-18:00', 0, 1),
(27, 35, 'Orthopédie-traumatologie', 'TN-ORD-2026-0024', 'Avenue Mohamed V, Tunis', 'Tunis', 36.79480000, 10.16650000, 'Lun-Ven 08:00-17:00', 0, 1),
(28, 61, 'Generaliste', '99876543', '2025', 'Tunis', 36.09800000, 10.98700000, 'lun_ven,8 h_18h', 1, 1),
(30, 24, 'Médecine générale', 'TN-ORD-2026-0001', 'Avenue Habib Bourguiba, Centre Ville', 'Tunis', 36.80650000, 10.18150000, 'Lun-Ven 08:00-17:00', 1, 1),
(31, 25, 'Néphrologie', 'TN-ORD-2026-0016', 'Avenue Léopold Sédar Senghor, Sousse', 'Sousse', 35.82880000, 10.64050000, 'Lun-Ven 08:00-16:00', 0, 1),
(32, 26, 'Médecine générale', 'TN-ORD-2026-0017', 'Avenue des Nations Unies, Hammamet', 'Hammamet', 36.40000000, 10.61670000, 'Lun-Sam 08:00-18:00', 1, 1),
(33, 27, 'dermatologue', '98716555', 'ariana', 'ennaser2', 86.87766500, 13.99876500, 'LUN-samedi', 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `medicaments`
--

CREATE TABLE `medicaments` (
  `id_medicament` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `posologie` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `medicaments`
--

INSERT INTO `medicaments` (`id_medicament`, `id_categorie`, `nom`, `description`, `posologie`) VALUES
(46, 1, 'Doliprane 500 mg', 'Paracétamol 500 mg, boîte de 16 comprimés. Antalgique et antipyrétique.', 'Adulte et enfant > 50 kg : 1 comprimé de 500 mg toutes les 6 h si besoin (max 6 comprimés/24 h).'),
(47, 1, 'Efferalgan 500 mg', 'Paracétamol 500 mg, boîte de 16 comprimés effervescents contre la douleur et la fièvre.', 'Adulte et enfant > 50 kg : 1 comprimé effervescent dans un grand verre d\'eau toutes les 6 h (max 6/jour).'),
(48, 2, 'Nurofen 400 mg', 'Ibuprofène 400 mg, boîte de 12 comprimés. Anti-inflammatoire non stéroïdien.', 'Adulte et enfant > 30 kg : 1 comprimé de 400 mg toutes les 6 h au cours d\'un repas (max 3 comprimés/24 h).'),
(49, 2, 'Advil 200 mg', 'Ibuprofène 200 mg, boîte de 20 comprimés enrobés. Douleurs et inflammations légères à modérées.', 'Adulte et enfant > 20 kg : 1 comprimé de 200 mg toutes les 6 h pendant les repas (max 6 comprimés/24 h).'),
(50, 3, 'Amoxicilline 1 g', 'Antibiotique de la famille des pénicillines, boîte de 12 comprimés dispersibles.', 'Selon prescription médicale : généralement 1 g 2 à 3 fois par jour pendant la durée indiquée.'),
(51, 3, 'Augmentin 1 g', 'Amoxicilline et acide clavulanique, boîte de 12 sachets-doses. Antibiotique à large spectre.', 'Selon prescription médicale : généralement 1 sachet de 1 g 2 à 3 fois par jour au début des repas.'),
(52, 4, 'Spasfon', 'Phloroglucinol, boîte de 30 comprimés. Antispasmodique contre les douleurs digestives et spasmodiques.', 'Adulte : 2 comprimés au moment de la crise, à renouveler si besoin après au moins 2 h (max 6 comprimés/24 h).'),
(53, 4, 'Smecta', 'Diosmectite, boîte de 30 sachets. Traitement symptomatique de la diarrhée aiguë.', 'Adulte : 1 sachet délayé dans un peu d\'eau ou d\'aliment semi-liquide, 3 fois par jour.'),
(54, 5, 'Ventoline 100 mcg', 'Salbutamol, suspension pour inhalation en flacon pressurisé. Bronchodilatateur.', 'Selon prescription médicale : 1 à 2 inhalations pour soulager les symptômes respiratoires.'),
(55, 6, 'Vitamine C 500 mg', 'Acide ascorbique 500 mg, boîte de 30 comprimés à croquer. Soutien contre la fatigue passagère.', 'Adulte et enfant > 15 ans : 1 à 2 comprimés par jour, de préférence le matin.'),
(58, 11, 'degdtegetdte', 'edededed', ''),
(59, 1, 'Doliprane 1000 mg', 'Paracétamol 1000 mg, boîte de 8 comprimés. Antalgique et antipyrétique.', 'Adulte et enfant > 50 kg : 1 comprimé toutes les 6 heures (max 4 g/24 h).'),
(60, 1, 'Dafalgan 1000 mg', 'Paracétamol 1000 mg, boîte de 8 gélules contre douleurs et fièvre.', 'Adulte > 50 kg : 1 gélule toutes les 6 heures sans dépasser 4 gélules/jour.'),
(61, 1, 'Aspegic 500 mg', 'Acétylsalicylate de lysine, sachets pour solution buvable.', 'Adulte : 1 à 2 sachets toutes les 6 heures (max 6 sachets/jour).'),
(62, 1, 'Tramadol 50 mg', 'Antalgique de palier 2 sur ordonnance pour douleurs modérées à sévères.', 'Selon prescription : 1 à 2 gélules toutes les 4 à 6 heures (max 8/jour).'),
(63, 1, 'Codoliprane', 'Association paracétamol 400 mg et codéine 20 mg.', 'Adulte : 1 comprimé toutes les 6 heures si douleur persistante (max 6/jour).'),
(64, 2, 'Voltarène 50 mg', 'Diclofénac sodique 50 mg, anti-inflammatoire non stéroïdien.', 'Adulte : 1 comprimé 2 à 3 fois par jour au cours des repas.'),
(65, 2, 'Bi-Profenid 100 mg', 'Kétoprofène à libération prolongée, boîte de 20 comprimés.', 'Adulte : 1 comprimé matin et soir pendant un repas.'),
(66, 2, 'Solupred 20 mg', 'Prednisolone, corticoïde orodispersible sur ordonnance.', 'Selon prescription médicale : généralement le matin au cours du petit-déjeuner.'),
(67, 2, 'Celestene 2 mg', 'Bétaméthasone, comprimés dispersibles anti-inflammatoires stéroïdiens.', 'Selon prescription : dose journalière en 1 ou 2 prises.'),
(68, 2, 'Flurbiprofène 100 mg', 'Anti-inflammatoire utilisé notamment en rhumatologie et douleurs dentaires.', 'Adulte : 1 comprimé 2 à 3 fois par jour pendant les repas.'),
(69, 3, 'Azithromycine 500 mg', 'Antibiotique macrolide en boîte de 3 comprimés.', 'Selon prescription : 1 comprimé par jour pendant 3 jours.'),
(70, 3, 'Ciprofloxacine 500 mg', 'Antibiotique de la famille des fluoroquinolones.', 'Selon prescription : 1 comprimé matin et soir pendant 5 à 7 jours.'),
(71, 3, 'Clamoxyl 500 mg', 'Amoxicilline 500 mg, gélules pour infections bactériennes.', 'Selon prescription : 1 à 2 gélules 2 à 3 fois par jour.'),
(72, 3, 'Orelox 100 mg', 'Cefpodoxime, céphalosporine orale sur ordonnance.', 'Adulte : 1 comprimé matin et soir pendant les repas.'),
(73, 3, 'Flagyl 500 mg', 'Métronidazole, antibiotique et antiparasitaire.', 'Adulte : 1 comprimé 2 à 3 fois par jour au cours des repas.'),
(74, 4, 'Gaviscon Menthe', 'Suspension buvable contre le reflux gastro-œsophagien.', 'Adulte : 1 sachet après les 3 principaux repas et au coucher.'),
(75, 4, 'Oméprazole 20 mg', 'Inhibiteur de la pompe à protons contre les brûlures d\'estomac.', 'Adulte : 1 gélule par jour le matin avant le petit-déjeuner.'),
(76, 4, 'Imodium 2 mg', 'Lopéramide, traitement de courte durée des diarrhées aiguës.', 'Adulte : 2 gélules d\'emblée puis 1 après chaque selle liquide (max 8/jour).'),
(77, 4, 'Debridat 100 mg', 'Trimébutine, régulateur de la motricité intestinale.', 'Adulte : 1 comprimé 3 fois par jour avant les repas.'),
(78, 4, 'Duphalac 10 g', 'Lactulose en sachets pour le traitement de la constipation.', 'Adulte : 1 à 3 sachets par jour en une prise le matin.'),
(79, 5, 'Humex Rhume', 'Soulagement de la congestion nasale, fièvre et maux de tête.', 'Adulte : 1 comprimé jour matin/midi/soir et 1 gélule nuit au coucher.'),
(80, 5, 'Mucomyst 200 mg', 'Acétylcystéine, fluidifiant des sécrétions bronchiques.', 'Adulte : 1 sachet 3 fois par jour dilué dans un verre d\'eau.'),
(81, 5, 'Toplexil Sirop', 'Oxomémazine, sirop antitussif pour toux sèche d\'irritation.', 'Adulte : 10 ml par prise, 4 fois par jour si besoin (max 40 ml/jour).'),
(82, 5, 'Symbicort Turbuhaler', 'Budésonide et formotérol pour le traitement de fond de l\'asthme.', 'Selon prescription : 1 à 2 inhalations matin et soir.'),
(83, 5, 'Montelukast 10 mg', 'Antileucotriène pour la prévention de l\'asthme chronique.', 'Adulte : 1 comprimé par jour le soir.'),
(84, 6, 'Magnésium B6', 'Association lactate de magnésium et vitamine B6 contre la fatigue.', 'Adulte : 2 à 4 comprimés par jour répartis aux repas.'),
(85, 6, 'Vitamine D3 1000 UI', 'Cholécaciférol pour le soutien osseux et immunitaire.', 'Adulte : 1 capsule ou comprimé par jour au cours d\'un repas.'),
(86, 6, 'Ferograd Vitamine C', 'Sulfate ferreux et acide ascorbique contre la carence en fer.', 'Adulte : 1 comprimé par jour avant ou pendant le repas.'),
(87, 6, 'Zinc 15 mg', 'Oligo-élément contribuant au fonctionnement immunitaire.', 'Adulte : 1 comprimé par jour à distance des repas.'),
(88, 6, 'Bion 3 Énergie', 'Complexe multivitamines, minéraux et probiotiques.', 'Adulte : 1 comprimé par jour avec un verre d\'eau le matin.'),
(89, 12, 'Zyrtec 10 mg', 'Cétirizine, antihistaminique contre rhinite et urticaire.', 'Adulte et enfant > 12 ans : 1 comprimé par jour.'),
(90, 12, 'Aerius 5 mg', 'Desloratadine, antihistaminique non sédatif.', 'Adulte et enfant > 12 ans : 1 comprimé par jour.'),
(91, 12, 'Clarityne 10 mg', 'Loratadine, soulagement des symptômes allergiques.', 'Adulte : 1 comprimé par jour.'),
(92, 12, 'Nasonex 50 mcg', 'Furoate de mométasone, pulvérisation nasale corticoïde.', 'Adulte : 2 pulvérisations dans chaque narine 1 fois par jour.'),
(93, 13, 'Amlodipine 5 mg', 'Inhibiteur calcique contre l\'hypertension artérielle.', 'Adulte : 1 comprimé par jour à heure fixe.'),
(94, 13, 'Tahor 20 mg', 'Atorvastatine, traitement de l\'hypercholestérolémie.', 'Adulte : 1 comprimé par jour à tout moment de la journée.'),
(95, 13, 'Kardégic 75 mg', 'Acide acétylsalicylique à faible dose, antiagrégant plaquettaire.', 'Adulte : 1 sachet par jour dilué dans un verre d\'eau.'),
(96, 13, 'CoAprovel 150/12.5 mg', 'Irbésartan et hydrochlorothiazide pour l\'hypertension.', 'Adulte : 1 comprimé par jour le matin.'),
(97, 14, 'Glucophage 850 mg', 'Metformine, antidiabétique oral de première intention.', 'Adulte : 1 comprimé 2 à 3 fois par jour pendant ou après les repas.'),
(98, 14, 'Diamicron 60 mg', 'Gliclazide à libération modifiée pour le diabète de type 2.', 'Adulte : 1 à 2 comprimés en une seule prise au petit-déjeuner.'),
(99, 14, 'Januvia 100 mg', 'Sitagliptine, inhibiteur de la DPP-4.', 'Adulte : 1 comprimé par jour.'),
(100, 15, 'Bepanthen Pommade', 'Dexpanthénol 5 %, soin réparateur pour peaux irritées.', '1 à plusieurs applications par jour sur la zone concernée.'),
(101, 15, 'Biafine Émulsion', 'Trolamine, traitement des brûlures superficielles et coups de soleil.', 'Appliquer en couche épaisse 2 à 4 fois par jour jusqu\'à pénétration.'),
(102, 15, 'Fucidine 2 % Crème', 'Acide fusidique, antibiotique local pour infections cutanées.', 'Appliquer 1 à 2 fois par jour sur les lésions nettoyées.'),
(103, 16, 'Dacryosérum', 'Solution de lavage oculaire antiseptique douce.', '1 à 4 lavages oculaires par jour selon besoin.'),
(104, 16, 'Otipax', 'Gouttes auriculaires antalgiques et anesthésiques locaux.', '4 gouttes dans le conduit auditif 2 à 3 fois par jour.'),
(105, 16, 'Physiomer Normal', 'Spray nasal d\'eau de mer isotonique.', '1 à 2 pulvérisations dans chaque narine 2 à 6 fois par jour.'),
(106, 17, 'Mycostatine Suspension', 'Nystatine, traitement des mycoses buccales et digestives.', 'Adulte : 4 à 6 cuillères-mesures par jour en dehors des repas.'),
(107, 17, 'Lamisil 1 % Crème', 'Terbinafine, antifongique local pour mycoses cutanées.', '1 application par jour pendant 1 à 2 semaines.'),
(108, 17, 'Fluconazole 150 mg', 'Antifongique oral en gélule unique.', 'Adulte : 1 gélule en prise unique selon prescription médicale.');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_message` int(11) NOT NULL,
  `id_conversation` int(11) NOT NULL,
  `id_expediteur` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_envoi` datetime DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_message`, `id_conversation`, `id_expediteur`, `contenu`, `date_envoi`, `lu`) VALUES
(1, 1, 4, 'salut', '2026-12-05 21:24:46', 1),
(2, 1, 5, 'comment cv', '2026-12-05 21:25:10', 1),
(3, 1, 5, 'cv bien et toi', '2026-12-05 21:25:57', 1),
(4, 1, 4, 'asma3 docteur n7es b douleur fi rasi', '2026-12-05 21:26:34', 1),
(5, 1, 4, 'aaa', '2026-12-05 21:49:03', 1),
(6, 1, 5, 'aaaa', '2026-12-06 15:24:39', 1),
(7, 2, 5, 'salut', '2026-12-06 17:35:07', 1),
(8, 2, 9, 'ok waw', '2026-12-06 17:35:35', 1),
(9, 2, 5, 'oki', '2026-12-06 23:34:00', 0),
(10, 3, 8, 'alo', '2026-12-06 23:47:48', 1),
(11, 4, 28, 'alo', '2026-12-07 23:58:53', 0),
(12, 5, 8, 'salut', '2026-12-08 12:07:35', 1),
(13, 5, 32, 'yooo', '2026-12-08 12:08:07', 1),
(14, 3, 8, 'aaaaaa', '2026-12-08 12:37:10', 0),
(15, 5, 32, 'medecin comment cv', '2026-12-08 12:37:51', 1);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id_notification` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_notification` enum('urgence','reclamation') NOT NULL,
  `titre` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `lien` varchar(100) NOT NULL,
  `lue` tinyint(1) NOT NULL DEFAULT 0,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id_notification`, `id_utilisateur`, `type_notification`, `titre`, `message`, `lien`, `lue`, `date_creation`) VALUES
(1, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(2, 2, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(3, 8, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(4, 9, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(5, 12, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(6, 13, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(0, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 2, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 8, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 9, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 24, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 25, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 26, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 27, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 1, '2026-12-08 14:39:12'),
(1, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(2, 2, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(3, 8, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(4, 9, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(5, 12, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(6, 13, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 0, '2026-12-07 22:43:19'),
(0, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 2, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 8, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 9, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 24, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 25, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 26, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 0, '2026-12-08 14:39:12'),
(0, 27, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : eeeeeeeeeeeeeeee', 'alertes', 1, '2026-12-08 14:39:12');

-- --------------------------------------------------------

--
-- Structure de la table `ordonnances`
--

CREATE TABLE `ordonnances` (
  `id_ordonnance` int(11) NOT NULL,
  `id_rendez_vous` int(11) NOT NULL,
  `date_emission` date NOT NULL,
  `diagnostic` text DEFAULT NULL,
  `contenu` text NOT NULL,
  `bilan_demande` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ordonnances`
--

INSERT INTO `ordonnances` (`id_ordonnance`, `id_rendez_vous`, `date_emission`, `diagnostic`, `contenu`, `bilan_demande`) VALUES
(1, 2, '2026-12-01', 'Angine aiguë d\'allure bactérienne avec fièvre modérée (38,5 °C) et odynophagie', 'Amoxicilline 1 g : 1 comprimé matin et soir pendant 6 jours.\r\n\r\nParacétamol 1000 mg : 1 comprimé toutes les 6 heures en cas de douleur ou de fièvre (maximum 4 g par jour).\r\n\r\nCollutoire antiseptique / anesthésique local : 2 pulvérisations au fond de la gorge 3 fois par jour pendant 5 jours.', 'Bilan demandé (facultatif) : Numération Formule Sanguine (NFS) et dosage de la CRP si persistance de la fièvre au-delà de 72 heures.'),
(2, 20, '2026-12-06', 'L70.3 - Acne tropica', 'Doxycycline 100 mg (comprimés ou gélules) — ex. Doxy® ou Vibramycine®   Posologie : 1 comprimé par jour au milieu du repas du midi avec un grand verre d\'eau (ne pas s\'allonger dans l\'heure qui suit).Durée : 3 mois.Adapalène 0,1 % + Peroxyde de benzoyle 2,5 % (gel topique) — ex. Epiduo®Posologie : 1 application le soir en couche fine sur l\'ensemble des zones atteintes (visage, dos, thorax) sur peau propre et parfaitement sèche.   Durée : 3 mois.   Gel moussant purifiant sans savon — ex. Effaclar Gel® ou Sébium Gel Moussant®   Posologie : Nettoyer les zones atteintes matin et soir à l\'eau tiède, rincer abondamment et sécher en tamponnant.Durée : En continu.   Fluide hydratant matifiant non comédogène avec photoprotection SPF 50+Posologie : Appliquer chaque matin (et renouveler toutes les 2 heures en cas d\'exposition solaire).   Durée : Pendant toute la durée du traitement.   Conseils et mesures associées :Éviter impérativement l\'exposition solaire directe (risque de photosensibilisation lié à la doxycycline et aux topiques).Privilégier des vêtements amples en coton respirant et éviter la macération (douche rapide après la transpiration).Ne pas manipuler ni percer les nodules ou kystes afin de limiter les risques de cicatrices et de surinfection.Contrôle dermatologique prévu à 3 mois pour évaluer la réponse clinique (envisager l\'isotrétinoïne orale en cas de résistance ou de forme nodulo-kystique sévère).', 'Aucun bilan biologique systématique requis en première intention sous doxycycline (bilan hépatique et lipidique + test β-hCG à prévoir uniquement si passage ultérieur à l\'isotrétinoïne).'),
(3, 11, '2026-12-06', 'L70.3 - Acne tropica', 'Doxycycline 100 mg (comprimés ou gélules) — ex. Doxy® ou Vibramycine®   Posologie : 1 comprimé par jour au milieu du repas du midi avec un grand verre d\'eau (ne pas s\'allonger dans l\'heure qui suit).Durée : 3 mois.Adapalène 0,1 % + Peroxyde de benzoyle 2,5 % (gel topique) — ex. Epiduo®Posologie : 1 application le soir en couche fine sur l\'ensemble des zones atteintes (visage, dos, thorax) sur peau propre et parfaitement sèche.   Durée : 3 mois.   Gel moussant purifiant sans savon — ex. Effaclar Gel® ou Sébium Gel Moussant®   Posologie : Nettoyer les zones atteintes matin et soir à l\'eau tiède, rincer abondamment et sécher en tamponnant.Durée : En continu.   Fluide hydratant matifiant non comédogène avec photoprotection SPF 50+Posologie : Appliquer chaque matin (et renouveler toutes les 2 heures en cas d\'exposition solaire).   Durée : Pendant toute la durée du traitement.   Conseils et mesures associées :Éviter impérativement l\'exposition solaire directe (risque de photosensibilisation lié à la doxycycline et aux topiques).Privilégier des vêtements amples en coton respirant et éviter la macération (douche rapide après la transpiration).Ne pas manipuler ni percer les nodules ou kystes afin de limiter les risques de cicatrices et de surinfection.Contrôle dermatologique prévu à 3 mois pour évaluer la réponse clinique (envisager l\'isotrétinoïne orale en cas de résistance ou de forme nodulo-kystique sévère).', 'Aucun bilan biologique systématique requis en première intention sous doxycycline (bilan hépatique et lipidique + test β-hCG à prévoir uniquement si passage ultérieur à l\'isotrétinoïne).');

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

--
-- Déchargement des données de la table `pharmacies`
--

INSERT INTO `pharmacies` (`id_pharmacie`, `id_utilisateur`, `nom_officine`, `num_autorisation`, `adresse`, `ville`, `latitude`, `longitude`, `horaires_ouverture`, `type_ouverture`, `est_de_garde`) VALUES
(1, 3, 'Nour\'s', '98765432100', 'nahj el banane', 'Ariana', 36.86990000, 10.16830000, 'Lun-Ven', 'jour', 0),
(2, 10, 'testtest', '020508090603', 'Rue Hassen Ben Thabet, El Menzah 6', 'Gouvernorat Ariana', 36.85103100, 10.15913200, '(Lun / Jeu , 08:00 / 18:30)', 'jour', 0),
(3, 12, 'Pharmacie Centrale Ariana', 'AUT-2026-101', 'Avenue de l\'Indépendance', 'Ariana', 36.86653600, 10.16472300, 'Lun-Sam 08:00 - 20:00', 'jour', 1),
(4, 13, 'Pharmacie La Nuit Bleue', 'AUT-2026-102', 'Rue de la Palestine', 'Tunis', 36.81881000, 10.16579000, 'Tous les jours 20:00 - 08:00', 'nuit', 1),
(5, 14, 'Pharmacie El Menzah Nocturne', 'AUT-2026-103', 'Avenue Habib Bourguiba, El Menzah 5', 'Ariana', 36.84612000, 10.17145000, 'Mar-Dim 21:00 - 06:30', 'nuit', 0),
(6, 15, 'Pharmacie Ennasr Santé', 'AUT-2026-104', 'Avenue Hédi Nouira, Ennasr 2', 'Ariana', 36.85942000, 10.15189000, 'Lun-Ven 08:30 - 18:00', 'jour', 0),
(7, 18, 'Pharmacie Chaouch', 'AUT-TN-201', '79 Avenue Hédi Chaker', 'Tunis', 36.81245000, 10.17832000, 'Lun-Ven 08:30 - 19:30, Sam 08:30 - 13:00', 'jour', 0),
(8, 19, 'Pharmacie de Nuit Zied Karray', 'AUT-TN-202', '24 Centre Dorra, El Manar', 'Tunis', 36.83589000, 10.14562000, 'Tous les jours 19:30 - 08:30', 'nuit', 1),
(9, 20, 'Pharmacie de Nuit Saddem', 'AUT-TN-203', '194 Avenue Habib Bourguiba, La Goulette', 'Tunis', 36.81804000, 10.30512000, 'Tous les jours 19:30 - 08:30', 'nuit', 0),
(10, 21, 'Pharmacie Aloulou Khedija', 'AUT-TN-204', 'Rue Cheikh Zaghouani, El Menzah 6', 'Ariana', 36.84921000, 10.15384000, 'Garde 08:00 - 20:00', 'jour', 1),
(11, 22, 'Pharmacie Kchaou Mohamed Ali', 'AUT-TN-205', '01 Avenue Hédi Nouira, Résidence Ghassen', 'Ariana', 36.86214000, 10.16045000, 'Garde 08:00 - 20:00', 'jour', 1),
(12, 23, 'Pharmacie Abid', 'AUT-TN-206', '6 Avenue de la Liberté', 'Tunis', 36.80378000, 10.17941000, 'Lun-Ven 08:30 - 19:30, Sam 08:30 - 13:00', 'jour', 0),
(13, 67, 'Pharmacie Pasteur', 'AUT-TN-207', 'Place Pasteur, Belvédère', 'Tunis', 36.82068000, 10.17822000, 'Lun-Sam 08:00 - 20:00', 'jour', 0),
(14, 68, 'Pharmacie des Berges du Lac', 'AUT-TN-208', 'Rue du Lac Windermere, Les Berges du Lac 1', 'Tunis', 36.83595000, 10.23354000, 'Lun-Sam 08:30 - 20:00', 'jour', 0),
(15, 69, 'Pharmacie La Marsa Plage', 'AUT-TN-209', 'Avenue Habib Bourguiba, La Marsa', 'La Marsa', 36.88551000, 10.33381000, 'Lun-Dim 08:00 - 20:30', 'jour', 1),
(16, 70, 'Pharmacie de Mutuelleville', 'AUT-TN-210', 'Avenue Jugurtha, Mutuelleville', 'Tunis', 36.82874000, 10.17265000, 'Lun-Ven 08:00 - 19:30', 'jour', 0),
(17, 71, 'Pharmacie Centrale du Bardo', 'AUT-TN-211', 'Avenue Habib Bourguiba, Le Bardo', 'Le Bardo', 36.80912000, 10.14083000, 'Lun-Sam 08:00 - 20:00', 'jour', 1),
(18, 72, 'Pharmacie de Nuit Lafayette', 'AUT-TN-212', 'Avenue de la Liberté, Lafayette', 'Tunis', 36.81475000, 10.18012000, 'Tous les jours 19:30 - 08:30', 'nuit', 1),
(19, 73, 'Pharmacie de la Porte de France', 'AUT-TN-213', 'Place de la Victoire, Bab El Bhar', 'Tunis', 36.79948000, 10.17534000, 'Lun-Sam 08:00 - 19:30', 'jour', 0),
(20, 74, 'Pharmacie Montplaisir Santé', 'AUT-TN-214', 'Avenue Kheireddine Pacha, Montplaisir', 'Tunis', 36.81542000, 10.18691000, 'Lun-Ven 08:30 - 19:00', 'jour', 0),
(21, 75, 'Pharmacie de Nuit L\'Aouina', 'AUT-TN-215', 'Avenue de l\'UMA, L\'Aouina', 'Tunis', 36.85483000, 10.25467000, 'Tous les jours 19:30 - 08:30', 'nuit', 0),
(22, 76, 'Pharmacie du Campus Manouba', 'AUT-TN-216', 'Avenue de l\'Indépendance, Manouba', 'Manouba', 36.81054000, 10.09562000, 'Lun-Sam 08:00 - 20:00', 'jour', 1);

-- --------------------------------------------------------

--
-- Structure de la table `posts`
--

CREATE TABLE `posts` (
  `id_post` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `type` enum('question','information') NOT NULL,
  `date_publication` datetime NOT NULL DEFAULT current_timestamp(),
  `statut` enum('public','modere') NOT NULL DEFAULT 'public'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `posts`
--

INSERT INTO `posts` (`id_post`, `id_utilisateur`, `contenu`, `type`, `date_publication`, `statut`) VALUES
(1, 5, 'test de quest', 'question', '2026-12-07 21:01:41', 'public'),
(2, 28, 'Bonjour à tous, comment fonctionne la prise de rendez-vous sur la plateforme et comment bien préparer son carnet de santé avant une consultation ?', 'question', '2026-12-07 21:05:03', 'public'),
(3, 28, 'Bonjour, est-il possible de vérifier la disponibilité d\'un médicament ou de trouver une pharmacie de garde à proximité via le site ?', 'question', '2026-12-07 21:05:17', 'public'),
(4, 28, 'Information utile : la liste des pharmacies de garde et des pharmacies de nuit (ouvertes de 19h30 à 8h30) pour le Grand Tunis et Ariana a été actualisée dans la rubrique Pharmacies. Pensez à appeler l\'officine avant de vous déplacer en soirée.', 'information', '2026-12-07 21:05:54', 'public'),
(5, 11, 'Bonjour à tous, comment fonctionne la prise de rendez-vous sur la plateforme et comment bien préparer son carnet de santé avant une consultation ?', 'question', '2026-12-07 21:05:03', 'public'),
(6, 11, 'Bonjour, est-il possible de vérifier la disponibilité d\'un médicament ou de trouver une pharmacie de garde à proximité via le site ?', 'question', '2026-12-07 21:05:17', 'public'),
(7, 11, 'Information utile : la liste des pharmacies de garde et des pharmacies de nuit (ouvertes de 19h30 à 8h30) pour le Grand Tunis et Ariana a été actualisée dans la rubrique Pharmacies. Pensez à appeler l\'officine avant de vous déplacer en soirée.', 'information', '2026-12-07 21:05:54', 'public'),
(8, 11, 'Bonjour à tous, comment fonctionne la prise de rendez-vous sur la plateforme et comment bien préparer son carnet de santé avant une consultation ?', 'question', '2026-12-07 21:05:03', 'public'),
(9, 11, 'Bonjour, est-il possible de vérifier la disponibilité d\'un médicament ou de trouver une pharmacie de garde à proximité via le site ?', 'question', '2026-12-07 21:05:17', 'public'),
(10, 11, 'Information utile : la liste des pharmacies de garde et des pharmacies de nuit (ouvertes de 19h30 à 8h30) pour le Grand Tunis et Ariana a été actualisée dans la rubrique Pharmacies. Pensez à appeler l\'officine avant de vous déplacer en soirée.', 'information', '2026-12-07 21:05:54', 'public'),
(11, 11, 'Bonjour à tous, comment fonctionne la prise de rendez-vous sur la plateforme et comment bien préparer son carnet de santé avant une consultation ?', 'question', '2026-12-07 21:05:03', 'public'),
(12, 11, 'Bonjour, est-il possible de vérifier la disponibilité d\'un médicament ou de trouver une pharmacie de garde à proximité via le site ?', 'question', '2026-12-07 21:05:17', 'public'),
(13, 11, 'Information utile : la liste des pharmacies de garde et des pharmacies de nuit (ouvertes de 19h30 à 8h30) pour le Grand Tunis et Ariana a été actualisée dans la rubrique Pharmacies. Pensez à appeler l\'officine avant de vous déplacer en soirée.', 'information', '2026-12-07 21:05:54', 'public');

-- --------------------------------------------------------

--
-- Structure de la table `rdv_historique`
--

CREATE TABLE `rdv_historique` (
  `id_historique` int(11) NOT NULL,
  `id_rendez_vous` int(11) NOT NULL,
  `id_patient` int(11) NOT NULL,
  `id_medecin` int(11) NOT NULL,
  `date_rdv` datetime DEFAULT NULL,
  `ancien_statut` varchar(20) DEFAULT NULL,
  `nouveau_statut` varchar(20) NOT NULL,
  `acteur` varchar(20) NOT NULL DEFAULT 'systeme',
  `details` varchar(500) DEFAULT NULL,
  `date_action` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rdv_historique`
--

INSERT INTO `rdv_historique` (`id_historique`, `id_rendez_vous`, `id_patient`, `id_medecin`, `date_rdv`, `ancien_statut`, `nouveau_statut`, `acteur`, `details`, `date_action`) VALUES
(0, 21, 28, 33, '2026-12-07 08:00:00', 'en_attente', 'manque', 'systeme', NULL, '2026-12-14 13:21:35'),
(1, 6, 11, 28, '2026-12-24 08:45:00', 'en_attente', 'annule', 'patient', NULL, '2026-12-13 00:42:36'),
(2, 14, 11, 19, '2026-12-15 08:45:00', NULL, 'modification', 'patient', 'Date : 15/12/2026 08:00 → 15/12/2026 08:45', '2026-12-13 01:17:26'),
(3, 17, 11, 29, '2026-12-15 08:45:00', NULL, 'creation', 'patient', NULL, '2026-12-13 01:23:13'),
(4, 14, 11, 19, '2026-12-15 08:45:00', NULL, 'modification', 'patient', 'Urgence : Élevé → Moyen', '2026-12-13 01:23:24'),
(5, 18, 11, 29, '2026-12-14 08:45:00', NULL, 'creation', 'patient', NULL, '2026-12-13 14:34:09'),
(6, 18, 11, 29, '2026-12-14 08:45:00', 'en_attente', 'confirme', 'medecin', NULL, '2026-12-13 14:38:00'),
(7, 19, 11, 29, '2026-12-16 08:45:00', NULL, 'creation', 'patient', NULL, '2026-12-13 15:05:21'),
(8, 19, 11, 29, '2026-12-16 08:45:00', 'en_attente', 'confirme', 'medecin', NULL, '2026-12-13 15:05:41'),
(9, 19, 11, 29, '2026-12-17 08:45:00', 'confirme', 'report', 'patient', 'Date : 16/12/2026 08:45 → 17/12/2026 08:45 ; repasse en attente', '2026-12-13 15:06:59'),
(10, 19, 11, 29, '2026-12-17 08:45:00', 'en_attente', 'confirme', 'medecin', NULL, '2026-12-13 15:14:18');

-- --------------------------------------------------------

--
-- Structure de la table `reactions_post`
--

CREATE TABLE `reactions_post` (
  `id_reaction_post` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type` enum('like','dislike') NOT NULL,
  `date_reaction` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reactions_post`
--

INSERT INTO `reactions_post` (`id_reaction_post`, `id_post`, `id_utilisateur`, `type`, `date_reaction`) VALUES
(1, 2, 5, 'like', '2026-12-08 10:11:47'),
(2, 4, 5, 'like', '2026-12-08 13:32:29'),
(3, 3, 5, 'dislike', '2026-12-08 13:32:37');

-- --------------------------------------------------------

--
-- Structure de la table `reactions_reponse`
--

CREATE TABLE `reactions_reponse` (
  `id_reaction_reponse` int(11) NOT NULL,
  `id_reponse_post` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type` enum('like','dislike') NOT NULL,
  `date_reaction` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reclamations`
--

CREATE TABLE `reclamations` (
  `id_reclamation` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `sujet` varchar(150) NOT NULL,
  `categorie` varchar(50) NOT NULL DEFAULT 'autre',
  `description` text NOT NULL,
  `statut` enum('nouvelle','en_cours','resolue','rejetee') NOT NULL DEFAULT 'nouvelle',
  `date_reclamation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `id_rendez_vous` int(11) NOT NULL,
  `id_patient` int(11) NOT NULL,
  `id_medecin` int(11) NOT NULL,
  `date_rendez_vous` datetime NOT NULL,
  `statut` enum('en_attente','confirme','annule','termine') DEFAULT 'en_attente',
  `type_rendez_vous` enum('cabinet','en_ligne') NOT NULL,
  `description_symptomes` text DEFAULT NULL,
  `duree_symptomes` varchar(50) DEFAULT NULL,
  `niveau_urgence` enum('faible','moyen','eleve') DEFAULT 'faible',
  `date_creation` datetime DEFAULT current_timestamp(),
  `rappel_envoye` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id_rendez_vous`, `id_patient`, `id_medecin`, `date_rendez_vous`, `statut`, `type_rendez_vous`, `description_symptomes`, `duree_symptomes`, `niveau_urgence`, `date_creation`, `rappel_envoye`) VALUES
(1, 11, 4, '2026-12-02 12:41:00', 'annule', 'cabinet', 'fatigue et fievre', NULL, 'moyen', '2026-12-01 12:42:04', 0),
(2, 11, 28, '2026-12-03 13:50:00', 'termine', 'cabinet', 'douleur , fièvre , fatigue', '1 JOUR', 'faible', '2026-12-01 13:51:20', 0),
(3, 11, 28, '2026-12-01 15:49:00', 'annule', 'cabinet', 'douleur fatigue fiévre', '3 jrs', 'eleve', '2026-12-01 14:50:00', 0),
(5, 11, 28, '2026-12-10 18:34:00', 'en_attente', 'en_ligne', 'fatigue , douleur , allergie', '3 jours', 'eleve', '2026-12-01 18:34:59', 0),
(6, 11, 28, '2026-12-26 18:36:00', 'en_attente', 'en_ligne', 'douleur fièvre hypotension', '3 jrs', 'moyen', '2026-12-01 18:37:46', 0),
(7, 11, 28, '2026-12-11 19:09:00', 'termine', 'en_ligne', 'douleurrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', '2 JRS', 'moyen', '2026-12-01 19:09:31', 0),
(8, 11, 29, '2026-12-03 14:26:00', 'en_attente', 'cabinet', 'Rougeurs (érythème) : Des plaques rouges vives, étendues et bien délimitées sur le bas du visage (joues, pourtour de la bouche, menton et ailes du nez).\r\n\r\nDesquamation et croûtes : La surface des plaques est sèche, squameuse (petites peaux qui pèlent) et présente par endroits de fines croûtes légèrement jaunâtres, notamment près des plis du nez et sur le menton.\r\n\r\nTexture irrégulière : La peau paraît irritée, rugueuse et légèrement gonflée au niveau des zones touchées, contrastant avec la peau saine autour.', '3 mois', 'eleve', '2026-12-02 14:39:21', 0),
(9, 5, 3, '2026-12-10 08:00:00', 'termine', 'cabinet', 'test de rendv', NULL, 'faible', '2026-12-06 17:17:43', 0),
(10, 5, 2, '2026-12-10 11:00:00', 'termine', 'en_ligne', 'jiojnjknunuhnuniununununuunuu', '2', 'eleve', '2026-12-06 23:37:31', 0),
(11, 28, 30, '2026-12-02 12:41:00', 'annule', 'cabinet', 'fatigue et fievre', NULL, 'moyen', '2026-12-01 12:42:04', 0),
(12, 28, 32, '2026-12-03 13:50:00', 'termine', 'cabinet', 'douleur , fièvre , fatigue', '1 JOUR', 'faible', '2026-12-01 13:51:20', 0),
(13, 28, 32, '2026-12-01 15:49:00', 'annule', 'cabinet', 'douleur fatigue fiévre', '3 jrs', 'eleve', '2026-12-01 14:50:00', 0),
(14, 28, 32, '2026-12-10 18:34:00', 'termine', 'en_ligne', 'fatigue , douleur , allergie', '3 jours', 'eleve', '2026-12-01 18:34:59', 0),
(15, 28, 32, '2026-12-26 18:36:00', 'en_attente', 'en_ligne', 'douleur fièvre hypotension', '3 jrs', 'moyen', '2026-12-01 18:37:46', 0),
(16, 28, 32, '2026-12-11 19:09:00', 'termine', 'en_ligne', 'douleurrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', '2 JRS', 'moyen', '2026-12-01 19:09:31', 0),
(17, 28, 33, '2026-12-03 14:26:00', 'en_attente', 'cabinet', 'Rougeurs (érythème) : Des plaques rouges vives, étendues et bien délimitées sur le bas du visage (joues, pourtour de la bouche, menton et ailes du nez).\r\n\r\nDesquamation et croûtes : La surface des plaques est sèche, squameuse (petites peaux qui pèlent) et présente par endroits de fines croûtes légèrement jaunâtres, notamment près des plis du nez et sur le menton.\r\n\r\nTexture irrégulière : La peau paraît irritée, rugueuse et légèrement gonflée au niveau des zones touchées, contrastant avec la peau saine autour.', '3 mois', 'eleve', '2026-12-02 14:39:21', 0),
(18, 28, 33, '2026-12-05 18:03:00', 'annule', 'cabinet', 'douleur fatigue fiévre', '1 jrs', 'faible', '2026-12-05 17:05:10', 0),
(19, 28, 33, '2026-12-17 17:05:00', 'termine', 'cabinet', 'douleuuuuuuuuuuuuuuuuuuuuuuuuuuuuuuuuur', '2 jrs', 'moyen', '2026-12-05 17:05:40', 0),
(20, 28, 33, '2026-12-07 08:00:00', 'termine', 'cabinet', 'chute enormeeeeeeee', '1 ans', 'eleve', '2026-12-05 20:51:52', 0),
(22, 28, 33, '2026-12-08 14:00:00', 'termine', 'en_ligne', 'picotements, tiraillements, sensation d\'échauffement ou de brûlure légère, et parfois des démangeaisons modérées.', '2 mois', 'moyen', '2026-12-06 10:57:10', 1),
(23, 28, 31, '2026-12-15 08:00:00', 'en_attente', 'cabinet', 'Douleurs et gêne urinaire :\r\n\r\n« Douleurs persistantes dans le bas du dos (côté droit) accompagnées de brûlures légères lors de la miction et d\'une envie fréquente d\'uriner. »', '3 mois', 'faible', '2026-12-06 23:53:46', 0),
(24, 5, 3, '2026-12-15 12:30:00', 'en_attente', 'cabinet', 'test de res et email', NULL, 'eleve', '2026-12-08 00:23:33', 0),
(25, 32, 33, '2027-02-12 10:15:00', 'en_attente', 'cabinet', 'douleur au tete', '2', 'faible', '2026-12-08 12:04:40', 0),
(26, 32, 2, '2027-02-12 11:00:00', 'confirme', 'cabinet', 'douleur au tete', '5', 'faible', '2026-12-08 12:06:08', 0),
(27, 28, 33, '2026-12-08 13:15:00', 'termine', 'en_ligne', 'Poussée de boutons rouges et douloureux (papules et quelques microkystes) localisés principalement sur les joues et le menton. La peau présente un excès de sébum et des marques résiduelles malgré l\'utilisation d\'un nettoyant doux quotidien', '3 mois', 'moyen', '2026-12-08 12:31:15', 0);

-- --------------------------------------------------------

--
-- Structure de la table `reponses`
--

CREATE TABLE `reponses` (
  `id_reponse` int(11) NOT NULL,
  `id_reclamation` int(11) NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `date_reponse` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reponses_post`
--

CREATE TABLE `reponses_post` (
  `id_reponse_post` int(11) NOT NULL,
  `id_post` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_reponse` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id_reservation` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_pharmacie` int(11) NOT NULL,
  `id_medicament` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,3) NOT NULL,
  `statut` enum('en_attente','confirmee','refusee','retiree','annulee') NOT NULL DEFAULT 'en_attente',
  `date_confirmation` datetime DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id_reservation`, `id_utilisateur`, `id_pharmacie`, `id_medicament`, `quantite`, `prix_unitaire`, `statut`, `date_confirmation`, `date_creation`) VALUES
(1, 5, 1, 47, 1, 4.120, 'refusee', NULL, '2026-12-07 18:32:20'),
(2, 5, 1, 47, 1, 4.120, 'confirmee', '2026-12-17 21:06:29', '2026-12-07 18:40:13'),
(3, 16, 3, 46, 2, 3.850, 'en_attente', NULL, '2026-12-07 15:10:00'),
(4, 17, 3, 48, 1, 7.400, 'confirmee', '2026-12-17 21:06:29', '2026-12-07 16:00:00'),
(5, 16, 3, 52, 3, 5.250, 'retiree', NULL, '2026-12-05 11:20:00'),
(6, 17, 4, 50, 1, 11.900, 'en_attente', NULL, '2026-12-07 20:15:00'),
(7, 16, 4, 54, 1, 14.500, 'refusee', NULL, '2026-12-06 22:45:00'),
(8, 17, 5, 55, 2, 8.600, 'annulee', NULL, '2026-12-06 19:30:00'),
(9, 16, 1, 58, 1, 2.000, 'en_attente', NULL, '2026-12-07 21:05:00'),
(10, 16, 7, 46, 2, 3.850, 'en_attente', NULL, '2026-12-07 17:10:00'),
(11, 17, 8, 54, 1, 14.500, 'confirmee', '2026-12-17 21:06:29', '2026-12-07 18:20:00'),
(12, 16, 10, 48, 2, 7.400, 'retiree', NULL, '2026-12-06 14:00:00'),
(13, 17, 11, 52, 1, 5.250, 'en_attente', NULL, '2026-12-07 20:45:00'),
(14, 5, 1, 58, 4, 2.000, 'refusee', NULL, '2026-12-08 00:41:08'),
(15, 5, 1, 58, 1, 2.000, 'annulee', NULL, '2026-12-08 00:43:39'),
(16, 5, 1, 58, 4, 2.000, 'retiree', '2026-12-17 21:06:29', '2026-12-08 00:44:46'),
(17, 5, 1, 47, 2, 4.120, 'en_attente', NULL, '2026-12-17 09:10:00'),
(18, 16, 3, 46, 1, 3.850, 'confirmee', '2026-12-17 21:06:29', '2026-12-17 09:45:00'),
(19, 17, 4, 50, 1, 11.900, 'refusee', NULL, '2026-12-17 10:15:00'),
(20, 5, 3, 48, 2, 7.400, 'en_attente', NULL, '2026-12-16 16:30:00'),
(21, 16, 5, 55, 1, 8.600, 'en_attente', NULL, '2026-12-17 11:05:00'),
(22, 17, 8, 54, 2, 14.500, 'en_attente', NULL, '2026-12-17 12:20:00'),
(23, 28, 1, 58, 1, 2.000, 'confirmee', '2026-12-17 21:06:29', '2026-12-17 13:00:00'),
(24, 5, 1, 47, 2, 4.120, 'en_attente', NULL, '2026-12-17 09:10:00'),
(25, 16, 3, 46, 1, 3.850, 'confirmee', '2026-12-17 21:06:29', '2026-12-17 09:45:00'),
(26, 17, 4, 50, 1, 11.900, 'refusee', NULL, '2026-12-17 10:15:00'),
(27, 5, 3, 48, 2, 7.400, 'en_attente', NULL, '2026-12-16 16:30:00'),
(28, 16, 5, 55, 1, 8.600, 'en_attente', NULL, '2026-12-17 11:05:00'),
(29, 17, 8, 54, 2, 14.500, 'en_attente', NULL, '2026-12-17 12:20:00'),
(30, 28, 1, 58, 1, 2.000, 'confirmee', '2026-12-17 21:06:29', '2026-12-17 13:00:00'),
(31, 66, 1, 47, 1, 4.120, 'en_attente', NULL, '2026-12-17 21:32:01'),
(32, 66, 1, 58, 1, 2.000, 'annulee', '2026-12-16 21:34:14', '2026-12-17 21:33:42');

-- --------------------------------------------------------

--
-- Structure de la table `stocks`
--

CREATE TABLE `stocks` (
  `id_stock` int(11) NOT NULL,
  `id_medicament` int(11) NOT NULL,
  `id_pharmacie` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 0,
  `prix` decimal(10,3) NOT NULL DEFAULT 0.000,
  `image` varchar(255) NOT NULL DEFAULT 'assets/uploads/default-medicament.svg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stocks`
--

INSERT INTO `stocks` (`id_stock`, `id_medicament`, `id_pharmacie`, `quantite`, `prix`, `image`) VALUES
(10, 58, 1, 1, 2.000, 'assets/uploads/default-medicament.svg'),
(11, 47, 1, 21, 4.120, 'assets/uploads/medicaments/4e6a1778e262153cc5de11ea059c1327.png'),
(12, 46, 3, 45, 3.850, 'assets/uploads/default-medicament.svg'),
(13, 48, 3, 18, 7.400, 'assets/uploads/default-medicament.svg'),
(14, 52, 3, 30, 5.250, 'assets/uploads/default-medicament.svg'),
(15, 46, 4, 60, 4.100, 'assets/uploads/default-medicament.svg'),
(16, 50, 4, 15, 11.900, 'assets/uploads/default-medicament.svg'),
(17, 54, 4, 45, 14.500, 'assets/uploads/default-medicament.svg'),
(18, 48, 5, 25, 7.800, 'assets/uploads/default-medicament.svg'),
(19, 55, 5, 40, 8.600, 'assets/uploads/default-medicament.svg'),
(20, 46, 6, 12, 3.900, 'assets/uploads/default-medicament.svg'),
(21, 46, 7, 35, 3.850, 'assets/uploads/default-medicament.svg'),
(22, 49, 7, 20, 6.900, 'assets/uploads/default-medicament.svg'),
(23, 46, 8, 50, 4.100, 'assets/uploads/default-medicament.svg'),
(24, 54, 8, 12, 14.500, 'assets/uploads/default-medicament.svg'),
(25, 47, 9, 28, 4.150, 'assets/uploads/default-medicament.svg'),
(26, 53, 9, 16, 7.200, 'assets/uploads/default-medicament.svg'),
(27, 48, 10, 40, 7.400, 'assets/uploads/default-medicament.svg'),
(28, 55, 10, 24, 8.600, 'assets/uploads/default-medicament.svg'),
(29, 50, 11, 19, 11.900, 'assets/uploads/default-medicament.svg'),
(30, 52, 11, 32, 5.250, 'assets/uploads/default-medicament.svg'),
(31, 46, 12, 42, 3.800, 'assets/uploads/default-medicament.svg'),
(32, 51, 12, 14, 13.400, 'assets/uploads/default-medicament.svg'),
(33, 46, 1, 16, 13.770, 'assets/uploads/default-medicament.svg'),
(34, 46, 2, 19, 14.020, 'assets/uploads/default-medicament.svg'),
(35, 47, 4, 32, 15.890, 'assets/uploads/default-medicament.svg'),
(36, 47, 5, 35, 16.140, 'assets/uploads/default-medicament.svg'),
(37, 47, 6, 38, 16.390, 'assets/uploads/default-medicament.svg'),
(38, 48, 7, 48, 18.010, 'assets/uploads/default-medicament.svg'),
(39, 48, 8, 15, 18.260, 'assets/uploads/default-medicament.svg'),
(40, 48, 9, 18, 18.510, 'assets/uploads/default-medicament.svg'),
(41, 49, 10, 28, 20.130, 'assets/uploads/default-medicament.svg'),
(42, 49, 11, 31, 20.380, 'assets/uploads/default-medicament.svg'),
(43, 49, 12, 34, 20.630, 'assets/uploads/default-medicament.svg'),
(44, 50, 13, 44, 22.250, 'assets/uploads/default-medicament.svg'),
(45, 50, 14, 47, 4.500, 'assets/uploads/default-medicament.svg'),
(46, 50, 15, 50, 4.750, 'assets/uploads/default-medicament.svg'),
(47, 51, 16, 24, 6.370, 'assets/uploads/default-medicament.svg'),
(48, 51, 17, 27, 6.620, 'assets/uploads/default-medicament.svg'),
(49, 51, 18, 30, 6.870, 'assets/uploads/default-medicament.svg'),
(50, 52, 19, 40, 8.490, 'assets/uploads/default-medicament.svg'),
(51, 52, 20, 43, 8.740, 'assets/uploads/default-medicament.svg'),
(52, 52, 21, 46, 8.990, 'assets/uploads/default-medicament.svg'),
(53, 53, 1, 29, 5.360, 'assets/uploads/default-medicament.svg'),
(54, 53, 2, 32, 5.610, 'assets/uploads/default-medicament.svg'),
(55, 53, 22, 20, 10.610, 'assets/uploads/default-medicament.svg'),
(56, 54, 3, 42, 7.230, 'assets/uploads/default-medicament.svg'),
(57, 54, 5, 48, 7.730, 'assets/uploads/default-medicament.svg'),
(58, 55, 6, 22, 9.350, 'assets/uploads/default-medicament.svg'),
(59, 55, 7, 25, 9.600, 'assets/uploads/default-medicament.svg'),
(60, 55, 8, 28, 9.850, 'assets/uploads/default-medicament.svg'),
(61, 58, 9, 16, 14.210, 'assets/uploads/default-medicament.svg'),
(62, 58, 10, 19, 14.460, 'assets/uploads/default-medicament.svg'),
(63, 58, 11, 22, 14.710, 'assets/uploads/default-medicament.svg'),
(64, 59, 12, 32, 16.330, 'assets/uploads/default-medicament.svg'),
(65, 59, 13, 35, 16.580, 'assets/uploads/default-medicament.svg'),
(66, 59, 14, 38, 16.830, 'assets/uploads/default-medicament.svg'),
(67, 60, 15, 48, 18.450, 'assets/uploads/default-medicament.svg'),
(68, 60, 16, 15, 18.700, 'assets/uploads/default-medicament.svg'),
(69, 60, 17, 18, 18.950, 'assets/uploads/default-medicament.svg'),
(70, 61, 18, 28, 20.570, 'assets/uploads/default-medicament.svg'),
(71, 61, 19, 31, 20.820, 'assets/uploads/default-medicament.svg'),
(72, 61, 20, 34, 21.070, 'assets/uploads/default-medicament.svg'),
(73, 62, 1, 20, 17.690, 'assets/uploads/default-medicament.svg'),
(74, 62, 21, 44, 4.690, 'assets/uploads/default-medicament.svg'),
(75, 62, 22, 47, 4.940, 'assets/uploads/default-medicament.svg'),
(76, 63, 2, 30, 19.310, 'assets/uploads/default-medicament.svg'),
(77, 63, 3, 33, 19.560, 'assets/uploads/default-medicament.svg'),
(78, 63, 4, 36, 19.810, 'assets/uploads/default-medicament.svg'),
(79, 64, 5, 46, 21.430, 'assets/uploads/default-medicament.svg'),
(80, 64, 6, 49, 21.680, 'assets/uploads/default-medicament.svg'),
(81, 64, 7, 16, 21.930, 'assets/uploads/default-medicament.svg'),
(82, 65, 8, 26, 5.550, 'assets/uploads/default-medicament.svg'),
(83, 65, 9, 29, 5.800, 'assets/uploads/default-medicament.svg'),
(84, 65, 10, 32, 6.050, 'assets/uploads/default-medicament.svg'),
(85, 66, 11, 42, 7.670, 'assets/uploads/default-medicament.svg'),
(86, 66, 12, 45, 7.920, 'assets/uploads/default-medicament.svg'),
(87, 66, 13, 48, 8.170, 'assets/uploads/default-medicament.svg'),
(88, 67, 14, 22, 9.790, 'assets/uploads/default-medicament.svg'),
(89, 67, 15, 25, 10.040, 'assets/uploads/default-medicament.svg'),
(90, 67, 16, 28, 10.290, 'assets/uploads/default-medicament.svg'),
(91, 68, 17, 38, 11.910, 'assets/uploads/default-medicament.svg'),
(92, 68, 18, 41, 12.160, 'assets/uploads/default-medicament.svg'),
(93, 68, 19, 44, 12.410, 'assets/uploads/default-medicament.svg'),
(94, 69, 20, 18, 14.030, 'assets/uploads/default-medicament.svg'),
(95, 69, 21, 21, 14.280, 'assets/uploads/default-medicament.svg'),
(96, 69, 22, 24, 14.530, 'assets/uploads/default-medicament.svg'),
(97, 70, 1, 40, 10.650, 'assets/uploads/default-medicament.svg'),
(98, 70, 2, 43, 10.900, 'assets/uploads/default-medicament.svg'),
(99, 70, 3, 46, 11.150, 'assets/uploads/default-medicament.svg'),
(100, 71, 4, 20, 12.770, 'assets/uploads/default-medicament.svg'),
(101, 71, 5, 23, 13.020, 'assets/uploads/default-medicament.svg'),
(102, 71, 6, 26, 13.270, 'assets/uploads/default-medicament.svg'),
(103, 72, 7, 36, 14.890, 'assets/uploads/default-medicament.svg'),
(104, 72, 8, 39, 15.140, 'assets/uploads/default-medicament.svg'),
(105, 72, 9, 42, 15.390, 'assets/uploads/default-medicament.svg'),
(106, 73, 10, 16, 17.010, 'assets/uploads/default-medicament.svg'),
(107, 73, 11, 19, 17.260, 'assets/uploads/default-medicament.svg'),
(108, 73, 12, 22, 17.510, 'assets/uploads/default-medicament.svg'),
(109, 74, 13, 32, 19.130, 'assets/uploads/default-medicament.svg'),
(110, 74, 14, 35, 19.380, 'assets/uploads/default-medicament.svg'),
(111, 74, 15, 38, 19.630, 'assets/uploads/default-medicament.svg'),
(112, 75, 16, 48, 21.250, 'assets/uploads/default-medicament.svg'),
(113, 75, 17, 15, 21.500, 'assets/uploads/default-medicament.svg'),
(114, 75, 18, 18, 21.750, 'assets/uploads/default-medicament.svg'),
(115, 76, 19, 28, 5.370, 'assets/uploads/default-medicament.svg'),
(116, 76, 20, 31, 5.620, 'assets/uploads/default-medicament.svg'),
(117, 76, 21, 34, 5.870, 'assets/uploads/default-medicament.svg'),
(118, 77, 1, 17, 20.240, 'assets/uploads/default-medicament.svg'),
(119, 77, 2, 20, 20.490, 'assets/uploads/default-medicament.svg'),
(120, 77, 22, 44, 7.490, 'assets/uploads/default-medicament.svg'),
(121, 78, 3, 30, 22.110, 'assets/uploads/default-medicament.svg'),
(122, 78, 4, 33, 22.360, 'assets/uploads/default-medicament.svg'),
(123, 78, 5, 36, 4.610, 'assets/uploads/default-medicament.svg'),
(124, 79, 6, 46, 6.230, 'assets/uploads/default-medicament.svg'),
(125, 79, 7, 49, 6.480, 'assets/uploads/default-medicament.svg'),
(126, 79, 8, 16, 6.730, 'assets/uploads/default-medicament.svg'),
(127, 80, 9, 26, 8.350, 'assets/uploads/default-medicament.svg'),
(128, 80, 10, 29, 8.600, 'assets/uploads/default-medicament.svg'),
(129, 80, 11, 32, 8.850, 'assets/uploads/default-medicament.svg'),
(130, 81, 12, 42, 10.470, 'assets/uploads/default-medicament.svg'),
(131, 81, 13, 45, 10.720, 'assets/uploads/default-medicament.svg'),
(132, 81, 14, 48, 10.970, 'assets/uploads/default-medicament.svg'),
(133, 82, 15, 22, 12.590, 'assets/uploads/default-medicament.svg'),
(134, 82, 16, 25, 12.840, 'assets/uploads/default-medicament.svg'),
(135, 82, 17, 28, 13.090, 'assets/uploads/default-medicament.svg'),
(136, 83, 18, 38, 14.710, 'assets/uploads/default-medicament.svg'),
(137, 83, 19, 41, 14.960, 'assets/uploads/default-medicament.svg'),
(138, 83, 20, 44, 15.210, 'assets/uploads/default-medicament.svg'),
(139, 84, 1, 30, 11.830, 'assets/uploads/default-medicament.svg'),
(140, 84, 21, 18, 16.830, 'assets/uploads/default-medicament.svg'),
(141, 84, 22, 21, 17.080, 'assets/uploads/default-medicament.svg'),
(142, 85, 2, 40, 13.450, 'assets/uploads/default-medicament.svg'),
(143, 85, 3, 43, 13.700, 'assets/uploads/default-medicament.svg'),
(144, 85, 4, 46, 13.950, 'assets/uploads/default-medicament.svg'),
(145, 86, 5, 20, 15.570, 'assets/uploads/default-medicament.svg'),
(146, 86, 6, 23, 15.820, 'assets/uploads/default-medicament.svg'),
(147, 86, 7, 26, 16.070, 'assets/uploads/default-medicament.svg'),
(148, 87, 8, 36, 17.690, 'assets/uploads/default-medicament.svg'),
(149, 87, 9, 39, 17.940, 'assets/uploads/default-medicament.svg'),
(150, 87, 10, 42, 18.190, 'assets/uploads/default-medicament.svg'),
(151, 88, 11, 16, 19.810, 'assets/uploads/default-medicament.svg'),
(152, 88, 12, 19, 20.060, 'assets/uploads/default-medicament.svg'),
(153, 88, 13, 22, 20.310, 'assets/uploads/default-medicament.svg'),
(154, 89, 14, 32, 21.930, 'assets/uploads/default-medicament.svg'),
(155, 89, 15, 35, 22.180, 'assets/uploads/default-medicament.svg'),
(156, 89, 16, 38, 22.430, 'assets/uploads/default-medicament.svg'),
(157, 90, 17, 48, 6.050, 'assets/uploads/default-medicament.svg'),
(158, 90, 18, 15, 6.300, 'assets/uploads/default-medicament.svg'),
(159, 90, 19, 18, 6.550, 'assets/uploads/default-medicament.svg'),
(160, 91, 20, 28, 8.170, 'assets/uploads/default-medicament.svg'),
(161, 91, 21, 31, 8.420, 'assets/uploads/default-medicament.svg'),
(162, 91, 22, 34, 8.670, 'assets/uploads/default-medicament.svg'),
(163, 92, 1, 50, 4.790, 'assets/uploads/default-medicament.svg'),
(164, 92, 2, 17, 5.040, 'assets/uploads/default-medicament.svg'),
(165, 92, 3, 20, 5.290, 'assets/uploads/default-medicament.svg'),
(166, 93, 4, 30, 6.910, 'assets/uploads/default-medicament.svg'),
(167, 93, 5, 33, 7.160, 'assets/uploads/default-medicament.svg'),
(168, 93, 6, 36, 7.410, 'assets/uploads/default-medicament.svg'),
(169, 94, 7, 46, 9.030, 'assets/uploads/default-medicament.svg'),
(170, 94, 8, 49, 9.280, 'assets/uploads/default-medicament.svg'),
(171, 94, 9, 16, 9.530, 'assets/uploads/default-medicament.svg'),
(172, 95, 10, 26, 11.150, 'assets/uploads/default-medicament.svg'),
(173, 95, 11, 29, 11.400, 'assets/uploads/default-medicament.svg'),
(174, 95, 12, 32, 11.650, 'assets/uploads/default-medicament.svg'),
(175, 96, 13, 42, 13.270, 'assets/uploads/default-medicament.svg'),
(176, 96, 14, 45, 13.520, 'assets/uploads/default-medicament.svg'),
(177, 96, 15, 48, 13.770, 'assets/uploads/default-medicament.svg'),
(178, 97, 16, 22, 15.390, 'assets/uploads/default-medicament.svg'),
(179, 97, 17, 25, 15.640, 'assets/uploads/default-medicament.svg'),
(180, 97, 18, 28, 15.890, 'assets/uploads/default-medicament.svg'),
(181, 98, 19, 38, 17.510, 'assets/uploads/default-medicament.svg'),
(182, 98, 20, 41, 17.760, 'assets/uploads/default-medicament.svg'),
(183, 98, 21, 44, 18.010, 'assets/uploads/default-medicament.svg'),
(184, 99, 1, 27, 14.380, 'assets/uploads/default-medicament.svg'),
(185, 99, 2, 30, 14.630, 'assets/uploads/default-medicament.svg'),
(186, 99, 22, 18, 19.630, 'assets/uploads/default-medicament.svg'),
(187, 100, 3, 40, 16.250, 'assets/uploads/default-medicament.svg'),
(188, 100, 4, 43, 16.500, 'assets/uploads/default-medicament.svg'),
(189, 100, 5, 46, 16.750, 'assets/uploads/default-medicament.svg'),
(190, 101, 6, 20, 18.370, 'assets/uploads/default-medicament.svg'),
(191, 101, 7, 23, 18.620, 'assets/uploads/default-medicament.svg'),
(192, 101, 8, 26, 18.870, 'assets/uploads/default-medicament.svg'),
(193, 102, 9, 36, 20.490, 'assets/uploads/default-medicament.svg'),
(194, 102, 10, 39, 20.740, 'assets/uploads/default-medicament.svg'),
(195, 102, 11, 42, 20.990, 'assets/uploads/default-medicament.svg'),
(196, 103, 12, 16, 4.610, 'assets/uploads/default-medicament.svg'),
(197, 103, 13, 19, 4.860, 'assets/uploads/default-medicament.svg'),
(198, 103, 14, 22, 5.110, 'assets/uploads/default-medicament.svg'),
(199, 104, 15, 32, 6.730, 'assets/uploads/default-medicament.svg'),
(200, 104, 16, 35, 6.980, 'assets/uploads/default-medicament.svg'),
(201, 104, 17, 38, 7.230, 'assets/uploads/default-medicament.svg'),
(202, 105, 18, 48, 8.850, 'assets/uploads/default-medicament.svg'),
(203, 105, 19, 15, 9.100, 'assets/uploads/default-medicament.svg'),
(204, 105, 20, 18, 9.350, 'assets/uploads/default-medicament.svg'),
(205, 106, 1, 40, 5.970, 'assets/uploads/default-medicament.svg'),
(206, 106, 21, 28, 10.970, 'assets/uploads/default-medicament.svg'),
(207, 106, 22, 31, 11.220, 'assets/uploads/default-medicament.svg'),
(208, 107, 2, 50, 7.590, 'assets/uploads/default-medicament.svg'),
(209, 107, 3, 17, 7.840, 'assets/uploads/default-medicament.svg'),
(210, 107, 4, 20, 8.090, 'assets/uploads/default-medicament.svg'),
(211, 108, 5, 30, 9.710, 'assets/uploads/default-medicament.svg'),
(212, 108, 6, 33, 9.960, 'assets/uploads/default-medicament.svg'),
(213, 108, 7, 36, 10.210, 'assets/uploads/default-medicament.svg');

-- --------------------------------------------------------

--
-- Structure de la table `tickets_contact`
--

CREATE TABLE `tickets_contact` (
  `id_ticket` int(11) NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `sujet` varchar(100) NOT NULL,
  `statut` enum('nouvelle','en_cours','resolue') NOT NULL DEFAULT 'nouvelle',
  `token` char(32) NOT NULL,
  `id_admin_assigne` int(11) DEFAULT NULL,
  `non_lu_client` tinyint(1) NOT NULL DEFAULT 0,
  `non_lu_admin` tinyint(1) NOT NULL DEFAULT 1,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `date_activite` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tickets_contact`
--

INSERT INTO `tickets_contact` (`id_ticket`, `id_utilisateur`, `nom`, `email`, `telephone`, `sujet`, `statut`, `token`, `id_admin_assigne`, `non_lu_client`, `non_lu_admin`, `date_creation`, `date_activite`) VALUES
(1, NULL, 'skander test', 'skantrabelsi+1@gmail.com', NULL, 'test contact', 'en_cours', '3c4e7fa07919365964d3781462d46f85', 1, 1, 0, '2026-12-16 11:36:13', '2026-12-16 13:40:31'),
(2, 3, 'AZZABI Nour', 'ps4ghostps3@gmail.com', '52111000', 'test contct connecter', 'en_cours', '38f783a25038feada5828399acfa1fba', NULL, 1, 0, '2026-12-16 11:38:16', '2026-12-16 14:42:31'),
(3, NULL, 'testtst', 'ghost.hub.tn@gmail.com', NULL, 'teeeest avec email shih', 'en_cours', '3aeef887c431ad4d7e515cebec7db570', NULL, 1, 0, '2026-12-16 11:41:07', '2026-12-16 14:00:06'),
(4, 27, 'lina ben othmen', 'benothmenlina54@gmail.com', '26548097', 'test sujet', 'en_cours', 'd19ca4e2d37953eb18b09012d370e43d', 1, 0, 0, '2026-12-16 16:51:02', '2026-12-16 23:45:38'),
(5, NULL, 'skander', 'ps4ghostps3@gmail.com', NULL, 'test avec email qui a un compte', 'en_cours', '6b32de89641c5c57fa5bd74ff53cadf1', 1, 0, 0, '2026-12-17 12:34:34', '2026-12-17 12:49:23');

-- --------------------------------------------------------

--
-- Structure de la table `tickets_messages`
--

CREATE TABLE `tickets_messages` (
  `id_message` int(11) NOT NULL,
  `id_ticket` int(11) NOT NULL,
  `auteur` enum('client','admin') NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tickets_messages`
--

INSERT INTO `tickets_messages` (`id_message`, `id_ticket`, `auteur`, `id_admin`, `message`, `date_envoi`) VALUES
(1, 1, 'client', NULL, 'test de la page contact', '2026-12-16 11:36:13'),
(2, 2, 'client', NULL, 'test du form de contact connecter', '2026-12-16 11:38:16'),
(3, 3, 'client', NULL, 'test raw email shih mara hedhi', '2026-12-16 11:41:07'),
(4, 3, 'client', NULL, 'hello', '2026-12-16 12:13:24'),
(5, 3, 'client', NULL, 'dzdzddd', '2026-12-16 12:35:40'),
(6, 3, 'admin', 1, 'Bonjour', '2026-12-16 13:30:28'),
(7, 1, 'admin', 1, 'ok ok', '2026-12-16 13:40:31'),
(8, 3, 'admin', 1, 'alodzddzdz', '2026-12-16 14:00:01'),
(9, 3, 'admin', 1, 'alodzddzdz', '2026-12-16 14:00:03'),
(10, 3, 'admin', 1, 'alodzddzdz', '2026-12-16 14:00:04'),
(11, 3, 'admin', 1, 'alodzddzdz', '2026-12-16 14:00:06'),
(12, 2, 'admin', 1, 'test de', '2026-12-16 14:42:31'),
(13, 4, 'client', NULL, 'test en principe yethat admin al ticket hedha des que ijeweb', '2026-12-16 16:51:02'),
(15, 4, 'admin', 1, 'hello', '2026-12-16 16:52:36'),
(16, 4, 'client', NULL, 'hiiiiiii', '2026-12-16 23:45:38'),
(17, 5, 'client', NULL, 'alo salut cv oui et toi', '2026-12-17 12:34:34'),
(18, 5, 'admin', 1, 'yooooooo', '2026-12-17 12:35:25'),
(19, 5, 'client', NULL, 'cv? lebes alik?', '2026-12-17 12:36:02'),
(20, 5, 'client', NULL, 'alllloooo', '2026-12-17 12:48:34'),
(21, 5, 'client', NULL, 'yoooo', '2026-12-17 12:49:05'),
(22, 5, 'client', NULL, 'alllloooo', '2026-12-17 12:49:12'),
(23, 5, 'admin', 1, 'cvvvvvv', '2026-12-17 12:49:19'),
(24, 5, 'admin', 1, 'cvvvvvv', '2026-12-17 12:49:21'),
(25, 5, 'admin', 1, 'cvvvvvv', '2026-12-17 12:49:23');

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
  `token_expiration` datetime DEFAULT NULL,
  `token_reset` char(64) DEFAULT NULL,
  `reset_expiration` datetime DEFAULT NULL,
  `a2f_actif` tinyint(1) NOT NULL DEFAULT 0,
  `a2f_email` tinyint(1) NOT NULL DEFAULT 0,
  `a2f_totp` tinyint(1) NOT NULL DEFAULT 0,
  `a2f_secret` varchar(64) DEFAULT NULL,
  `a2f_code_hash` char(64) DEFAULT NULL,
  `a2f_code_expiration` datetime DEFAULT NULL,
  `a2f_codes_secours` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe_hash`, `telephone`, `photo_profil_url`, `role`, `statut`, `date_creation`, `derniere_connexion`, `token_souvenir`, `token_expiration`, `token_reset`, `reset_expiration`, `a2f_actif`, `a2f_email`, `a2f_totp`, `a2f_secret`, `a2f_code_hash`, `a2f_code_expiration`, `a2f_codes_secours`) VALUES
(1, 'Skander', 'TRABELSI', 'skander.trabelsi@esprit.tn', '$2y$10$aF1BWnPxCOSr0UDvoT5wauafcLKigMqZyJfPJgjc/gz8gEzhnTp4K', '93524523', 'assets/uploads/profils/87b6e216f4c79ef9429a3fcf46778b25.jpg', 'admin', 'actif', '2026-11-24 14:34:32', '2026-12-18 13:20:52', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(2, 'Louay', 'CHOKKI', 'louay.chokki@esprit.tn', '$2y$10$XVgMmeUQmXTW5JF3X17/3OY./CuXZqAvMOi2YsBzDFJ8JnPXtiP96', '25000111', 'assets/uploads/default-avatar.svg', 'admin', 'actif', '2026-11-24 14:35:22', '2026-12-07 15:18:26', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(3, 'Nour', 'AZZABI', 'ps4ghostps3@gmail.com', '$2y$10$8fdlejevQmZD42M5WjtBh.hqA3WE2t18.H6xUHtCyJxSBfUTfvAFi', '52111000', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-11-24 14:37:56', '2026-12-18 03:44:09', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(4, 'Abed El Malek', 'TRABELSI', 'trabelsi.malek@esprit.tn', '$2y$10$93iVOUY5MVhB49YxN52RueAHBoakhJobDsp3znAIvrmK7X2WIxEvy', '58000111', 'assets/uploads/default-avatar.svg', 'medecin', 'en_attente', '2026-11-22 14:41:21', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(5, 'Rimess', 'BenROMDHANE', 'rimes.benromdhane@esprit.tn', '$2y$10$Hi9crxmqPlZyzn85KNkJwuH74Pejs7uklxJF1zm7jRdkEry18s1eS', '98010101', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-24 14:42:45', '2026-12-08 13:27:17', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(6, 'Bechir', 'BRAHMI', 'bechir.brahmi@esprit.tn', '$2y$10$KjB8AJ8hVeoPRViIBBWAdusRhjL32prvcVZ4tFyWAYqye7YTkrfgy', '92030405', 'assets/uploads/default-avatar.svg', 'patient', 'suspendu', '2026-11-24 14:44:01', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(7, 'validation1', 'validation 1', 'valid1@esprit.tn', '$2y$10$tWpJC9z2cyez7SJkjyp3L.CO2.GCL67dd7UZbEZUjDXwIjiAKx0QS', '93524523', 'assets/uploads/profils/4f50d29f5167dbf46f679e2093fe616a.jpg', 'patient', 'actif', '2026-11-24 15:39:56', '2026-12-08 14:36:00', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(8, 'validation', 'medecin', 'validmed@esprit.tn', '$2y$10$jsYdajlL240L5.fyjmNP.u10o5oWw4.jT71Dn7pzV1QhCrS/mzC6C', '92345678', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-11-24 15:46:04', '2026-12-08 13:57:27', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(9, 'Skander', 'Med', 'skantrabelsi.tn@gmail.com', '$2y$10$efBfIxFUI22vNKi7kiDT/u6sroWsyGxPstjw5sfFUK.KEprZZ7.OG', '59523524', 'assets/uploads/profils/f45297445fc9a98914d3cc948fff4dac.png', 'medecin', 'actif', '2026-11-26 22:05:06', '2026-12-15 12:43:56', NULL, NULL, NULL, NULL, 1, 1, 1, 'PHP5VMC3L2BC62CJYY5IWBL7W3NNJHYE', NULL, NULL, '[\"71e45ccbf074ce1ffd01ae1cce409a8ef697b3033e40999fd719775cdd51f9c1\",\"6b18fdb283e9b72b142e6433bc87efad5009db3d0f796716860c4a629b4f7b8e\",\"4062da0ab7a736263bb299c4c604e3d7993271fcd4c1a7cf937f3a6df8e2e78c\",\"40686ff291839ed0833a1978e0bedf301bc67cb09cbd155e00f642524c91bf09\",\"eb984d258feda9f2f893ec851b12c6edeab4d8f9d95edc33824ac5a34edfc6b4\",\"3991439df9c3e20da9a0e4142108aa8b8b50b5b06ee256609cd2a94ba01de092\",\"396fc607ac43f3f96378e2bd9adc0790fd1e4009bf4663ee901be311468e4504\"]'),
(10, 'test', 'horaire', 'testhor@gmail.com', '$2y$10$Jh9hk3HcEl8w6YJOndaJKe/bMZOska.8IbEaRFWpTcg39qBiKkS7m', '52365564', 'assets/uploads/default-avatar.svg', 'pharmacie', 'en_attente', '2026-11-28 14:53:13', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(11, 'Santé', 'Carthage', 'carthage.sante.esprit@gmail.com', '$2y$10$kBYvBHP.gfF3ZwnAW56Pj.wNz9CKtXaLcBioLNcYvPdPzX25lR9Pi', '52000111', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-07 00:45:18', '2026-12-07 00:45:19', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(12, 'Ben Ali', 'Youssef', 'pharma.garde.jour@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '54111222', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-01 09:00:00', '2026-12-07 22:42:09', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(13, 'Mansouri', 'Salma', 'pharma.garde.nuit@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '22333444', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-02 10:30:00', '2026-12-07 21:00:00', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(14, 'Gharbi', 'Karim', 'pharma.nuit.normal@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '98555666', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-03 14:15:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(15, 'Khelifi', 'Ines', 'pharma.attente@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '50777888', 'assets/uploads/default-avatar.svg', 'pharmacie', 'en_attente', '2026-12-05 16:00:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(16, 'Mejri', 'Amine', 'patient.test1@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '94102030', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-04 11:00:00', '2026-12-07 19:00:00', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(17, 'Trabelsi', 'Yasmine', 'patient.test2@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '55405060', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-04 12:00:00', '2026-12-07 20:00:00', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(18, 'Chaouch', 'Taher', 'pharma.chaouch.tunis@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '56104315', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 09:00:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(19, 'Karray', 'Zied', 'pharma.karray.manar@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71887635', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 09:15:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(20, 'Saddem', 'Abderrazak', 'pharma.saddem.goulette@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71720222', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 09:30:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(21, 'Aloulou', 'Khedija', 'pharma.aloulou.menzah6@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71754731', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 09:45:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(22, 'Kchaou', 'Mohamed Ali', 'pharma.kchaou.ariana@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '52374095', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 10:00:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(23, 'Abid', 'Pharmacie', 'pharma.abid.liberte@esprit.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71240480', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-06 10:15:00', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(24, 'Ben Salah', 'Amel', 'amel.ben.salah@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '71200101', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(25, 'Ferchichi', 'Yassine', 'yassine.ferchichi@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '73200116', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(26, 'Haddad', 'Olfa', 'olfa.haddad@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '72200117', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(27, 'ben othmen', 'lina', 'benothmenlina54@gmail.com', '$2y$10$02VP7HUsLbXKaVPp8bcF4OyJkCzKDW8RQybGVW9R2DG/EpNnWBoKm', '26548097', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-02 14:21:49', '2026-12-16 23:38:01', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(28, 'br', 'patient', 'benromdhanerimess@gmail.com', '$2y$10$47ou4TVizOw.piyeKMRFlezOxtGA7pTSqVggkPbX0BtcEVnRx6LmW', '53232987', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-01 02:03:34', '2026-12-08 13:39:01', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(29, 'ati', 'aziz', 'aziz@gmail.com', '$2y$10$Q.RGR9tY/tZNoSLuM/yohuM8WwS1GHTkPhI0/t4n.NXxflkhTigzK', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:53:17', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(30, 'ati', 'aziz', 'azizati@gmail.com', '$2y$10$G.itLK2HNwDG0HLHCZRsuOk8fm2.4CgdPZBN0crtLLzRJGdTcal1q', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:53:54', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(31, 'atiiiiii', 'azizaaaa', 'azizati15@gmail.com', '$2y$10$LrWMEv7X9Ca/ZYF1BFc/3./VKOZ5WqZ6k/72ywjaXwQgxmfGWCzQ2', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:55:25', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(32, 'aziz', 'ati', 'azizati+1@gmail.com', '$2y$10$TeZP4c6uJTBuaiNt36iyKun8RUcpL/jIyAe.7j7TPwOZiugUj9ouO', '93524523', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:57:54', '2026-12-08 12:37:19', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(33, 'Kallel', 'Tarek', 'tarek.kallel@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '78200122', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(34, 'Ben Youssef', 'Dorra', 'dorra.ben.youssef@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '73200123', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(35, 'Ben Amor', 'Chokri', 'chokri.ben.amor@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '71200124', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(61, 'br', 'rimess', 'br.rimess@gmail.com', '$2y$10$LwAPqSaYmSvUojjwqPslZudK4KOMtGuBk0JmFlIC03poJ4/kB3UR.', '23456789', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 13:36:50', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(62, 'Admin', 'Test', 'admin.test@esprit.tn', '$2y$10$WhmhN4ylBDZT36NEkCtMWuZbNGBog4Vw3wodFW2FF4fgXFqM6GJQ6', '20000000', 'assets/uploads/default-avatar.svg', 'admin', 'actif', '2026-12-01 13:45:16', '2026-12-13 01:23:35', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(63, 'patient', 'deuxième', 'projetesprit5@gmail.com', '$2y$10$dyUFv.Hfppcy6kVNoQnXSehX0FSOyeCdy8V3ebvBxy7GB4QopYN4O', '55666777', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-02 14:04:11', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(65, 'asma', 'ben gamra', 'asmabengamra@gmail.com', '$2y$10$HDR0YIQyxf/dRr2EobekMuEX148mjkggwjhcY3TmneCeBKJv7FHHy', '23456789', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-07 23:50:55', '2026-12-13 00:32:59', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(66, 'skander', 'client', '18ghost17@gmail.com', '$2y$10$eDt0boEaOS257vBgSgA4menH8Q5Ifqc.hWY.acibs5PTc5k/6igeO', '54020304', 'assets/uploads/profils/30bb92501cf2961d7ba4c87f665f9abb.png', 'patient', 'actif', '2026-12-17 21:31:02', '2026-12-17 21:34:35', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(67, 'Ben Othman', 'Sami', 'pharma.pasteur.tunis@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71890123', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(68, 'Trabelsi', 'Meriem', 'pharma.lac1.tunis@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71962345', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(69, 'Jaziri', 'Karim', 'pharma.marsa.plage@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71742890', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(70, 'Bouslama', 'Henda', 'pharma.mutuelleville@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71841256', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(71, 'Masmoudi', 'Walid', 'pharma.bardo.centre@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71508912', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(72, 'Khemiri', 'Nadia', 'pharma.lafayette.nuit@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71832478', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(73, 'Sassi', 'Riadh', 'pharma.bab.bhar@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71245678', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(74, 'Gargouri', 'Sonia', 'pharma.montplaisir@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71904512', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(75, 'Zouari', 'Anis', 'pharma.aouina.nuit@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71761234', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(76, 'Dridi', 'Faten', 'pharma.manouba.centre@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71602389', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL);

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
  ADD KEY `idx_alerte_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_alerte_statut_priorite` (`statut`,`niveau_priorite`);

--
-- Index pour la table `campagnes_don`
--
ALTER TABLE `campagnes_don`
  ADD PRIMARY KEY (`id_campagne`);

--
-- Index pour la table `categories_medicament`
--
ALTER TABLE `categories_medicament`
  ADD PRIMARY KEY (`id_categorie`),
  ADD UNIQUE KEY `uq_categorie_nom` (`nom`);

--
-- Index pour la table `consultations_en_ligne`
--
ALTER TABLE `consultations_en_ligne`
  ADD PRIMARY KEY (`id_consultation`),
  ADD UNIQUE KEY `id_rendez_vous` (`id_rendez_vous`);

--
-- Index pour la table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id_conversation`),
  ADD UNIQUE KEY `unique_conversation` (`id_patient`,`id_medecin`),
  ADD KEY `fk_conversation_medecin` (`id_medecin`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id_document`),
  ADD KEY `fk_doc_rdv` (`id_rendez_vous`),
  ADD KEY `fk_doc_user` (`id_utilisateur`);

--
-- Index pour la table `dossier`
--
ALTER TABLE `dossier`
  ADD PRIMARY KEY (`id_dossier`),
  ADD UNIQUE KEY `unique_dossier_utilisateur` (`id_utilisateur`);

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
  ADD KEY `idx_historique_reclamation_date` (`id_reclamation`,`date_changement`);

--
-- Index pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_historique_urgence` (`id_alerte`);

--
-- Index pour la table `inscriptions_don`
--
ALTER TABLE `inscriptions_don`
  ADD PRIMARY KEY (`id_inscription`),
  ADD UNIQUE KEY `uq_token_qr` (`token_qr`),
  ADD KEY `id_campagne` (`id_campagne`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `maladie`
--
ALTER TABLE `maladie`
  ADD PRIMARY KEY (`id_maladie`),
  ADD KEY `id_dossier` (`id_dossier`);

--
-- Index pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD PRIMARY KEY (`id_medecin`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_ordre_medecin` (`num_ordre_medecin`);

--
-- Index pour la table `medicaments`
--
ALTER TABLE `medicaments`
  ADD PRIMARY KEY (`id_medicament`),
  ADD UNIQUE KEY `uq_medicament_nom` (`nom`),
  ADD KEY `fk_id_cat` (`id_categorie`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_message`),
  ADD KEY `fk_message_conversation` (`id_conversation`),
  ADD KEY `fk_message_expediteur` (`id_expediteur`);

--
-- Index pour la table `ordonnances`
--
ALTER TABLE `ordonnances`
  ADD PRIMARY KEY (`id_ordonnance`),
  ADD KEY `fk_ord_rdv` (`id_rendez_vous`);

--
-- Index pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`id_pharmacie`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_autorisation` (`num_autorisation`);

--
-- Index pour la table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id_post`),
  ADD KEY `idx_posts_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `rdv_historique`
--
ALTER TABLE `rdv_historique`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_rdv` (`id_rendez_vous`),
  ADD KEY `idx_patient` (`id_patient`);

--
-- Index pour la table `reactions_post`
--
ALTER TABLE `reactions_post`
  ADD PRIMARY KEY (`id_reaction_post`),
  ADD UNIQUE KEY `uq_reaction_post_utilisateur` (`id_post`,`id_utilisateur`),
  ADD KEY `idx_reaction_post_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `reactions_reponse`
--
ALTER TABLE `reactions_reponse`
  ADD PRIMARY KEY (`id_reaction_reponse`),
  ADD UNIQUE KEY `uq_reaction_reponse_utilisateur` (`id_reponse_post`,`id_utilisateur`),
  ADD KEY `idx_reaction_reponse_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `reclamations`
--
ALTER TABLE `reclamations`
  ADD PRIMARY KEY (`id_reclamation`),
  ADD KEY `idx_reclamations_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_reclamations_statut_date` (`statut`,`date_reclamation`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id_rendez_vous`),
  ADD KEY `idx_date` (`date_rendez_vous`),
  ADD KEY `fk_rdv_patient` (`id_patient`),
  ADD KEY `fk_rdv_medecin` (`id_medecin`);

--
-- Index pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD PRIMARY KEY (`id_reponse`),
  ADD KEY `idx_reponses_utilisateur` (`id_utilisateur`),
  ADD KEY `idx_id_reponse` (`id_reponse`);

--
-- Index pour la table `reponses_post`
--
ALTER TABLE `reponses_post`
  ADD PRIMARY KEY (`id_reponse_post`),
  ADD KEY `idx_reponses_post` (`id_post`),
  ADD KEY `idx_reponses_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `idx_res_pharmacie` (`id_pharmacie`,`statut`),
  ADD KEY `idx_res_patient` (`id_utilisateur`),
  ADD KEY `idx_res_medicament` (`id_medicament`);

--
-- Index pour la table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id_stock`),
  ADD UNIQUE KEY `uq_stock_med_pharma` (`id_medicament`,`id_pharmacie`),
  ADD KEY `fk_id_pharma` (`id_pharmacie`);

--
-- Index pour la table `tickets_contact`
--
ALTER TABLE `tickets_contact`
  ADD PRIMARY KEY (`id_ticket`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `fk_ticket_user` (`id_utilisateur`),
  ADD KEY `fk_ticket_admin` (`id_admin_assigne`);

--
-- Index pour la table `tickets_messages`
--
ALTER TABLE `tickets_messages`
  ADD PRIMARY KEY (`id_message`),
  ADD KEY `fk_msg_ticket` (`id_ticket`),
  ADD KEY `fk_msg_admin` (`id_admin`);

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
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `alertes_urgence`
--
ALTER TABLE `alertes_urgence`
  MODIFY `id_alerte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `campagnes_don`
--
ALTER TABLE `campagnes_don`
  MODIFY `id_campagne` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `categories_medicament`
--
ALTER TABLE `categories_medicament`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `consultations_en_ligne`
--
ALTER TABLE `consultations_en_ligne`
  MODIFY `id_consultation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id_conversation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id_document` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `dossier`
--
ALTER TABLE `dossier`
  MODIFY `id_dossier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `historique_reclamations`
--
ALTER TABLE `historique_reclamations`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `inscriptions_don`
--
ALTER TABLE `inscriptions_don`
  MODIFY `id_inscription` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `maladie`
--
ALTER TABLE `maladie`
  MODIFY `id_maladie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `medicaments`
--
ALTER TABLE `medicaments`
  MODIFY `id_medicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `ordonnances`
--
ALTER TABLE `ordonnances`
  MODIFY `id_ordonnance` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `posts`
--
ALTER TABLE `posts`
  MODIFY `id_post` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `reactions_post`
--
ALTER TABLE `reactions_post`
  MODIFY `id_reaction_post` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `reactions_reponse`
--
ALTER TABLE `reactions_reponse`
  MODIFY `id_reaction_reponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reclamations`
--
ALTER TABLE `reclamations`
  MODIFY `id_reclamation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id_rendez_vous` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `reponses`
--
ALTER TABLE `reponses`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reponses_post`
--
ALTER TABLE `reponses_post`
  MODIFY `id_reponse_post` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=288;

--
-- AUTO_INCREMENT pour la table `tickets_contact`
--
ALTER TABLE `tickets_contact`
  MODIFY `id_ticket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `tickets_messages`
--
ALTER TABLE `tickets_messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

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
  ADD CONSTRAINT `fk_alerte_utilisateur_migration` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `consultations_en_ligne`
--
ALTER TABLE `consultations_en_ligne`
  ADD CONSTRAINT `fk_cons_rdv` FOREIGN KEY (`id_rendez_vous`) REFERENCES `rendez_vous` (`id_rendez_vous`);

--
-- Contraintes pour la table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `fk_conversation_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id_medecin`),
  ADD CONSTRAINT `fk_conversation_patient` FOREIGN KEY (`id_patient`) REFERENCES `utilisateurs` (`id_utilisateur`);

--
-- Contraintes pour la table `dossier`
--
ALTER TABLE `dossier`
  ADD CONSTRAINT `fk_dossier_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  ADD CONSTRAINT `fk_equipement_alerte_migration` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historique_reclamations`
--
ALTER TABLE `historique_reclamations`
  ADD CONSTRAINT `fk_historique_reclamation` FOREIGN KEY (`id_reclamation`) REFERENCES `reclamations` (`id_reclamation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD CONSTRAINT `fk_historique_urgence_alerte_migration` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE;

--
-- Contraintes pour la table `inscriptions_don`
--
ALTER TABLE `inscriptions_don`
  ADD CONSTRAINT `fk_inscription_campagne` FOREIGN KEY (`id_campagne`) REFERENCES `campagnes_don` (`id_campagne`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inscription_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `maladie`
--
ALTER TABLE `maladie`
  ADD CONSTRAINT `maladie_ibfk_1` FOREIGN KEY (`id_dossier`) REFERENCES `dossier` (`id_dossier`);

--
-- Contraintes pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD CONSTRAINT `fk_medecin_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `medicaments`
--
ALTER TABLE `medicaments`
  ADD CONSTRAINT `fk_id_cat` FOREIGN KEY (`id_categorie`) REFERENCES `categories_medicament` (`id_categorie`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_message_conversation` FOREIGN KEY (`id_conversation`) REFERENCES `conversations` (`id_conversation`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_message_expediteur` FOREIGN KEY (`id_expediteur`) REFERENCES `utilisateurs` (`id_utilisateur`);

--
-- Contraintes pour la table `ordonnances`
--
ALTER TABLE `ordonnances`
  ADD CONSTRAINT `fk_ord_rdv` FOREIGN KEY (`id_rendez_vous`) REFERENCES `rendez_vous` (`id_rendez_vous`);

--
-- Contraintes pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD CONSTRAINT `fk_pharmacie_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_posts_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reactions_post`
--
ALTER TABLE `reactions_post`
  ADD CONSTRAINT `fk_reaction_post_post` FOREIGN KEY (`id_post`) REFERENCES `posts` (`id_post`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reaction_post_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reactions_reponse`
--
ALTER TABLE `reactions_reponse`
  ADD CONSTRAINT `fk_reaction_reponse_reponse` FOREIGN KEY (`id_reponse_post`) REFERENCES `reponses_post` (`id_reponse_post`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reaction_reponse_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reclamations`
--
ALTER TABLE `reclamations`
  ADD CONSTRAINT `fk_reclamations_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reponses_post`
--
ALTER TABLE `reponses_post`
  ADD CONSTRAINT `fk_reponses_post` FOREIGN KEY (`id_post`) REFERENCES `posts` (`id_post`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reponses_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_medicament` FOREIGN KEY (`id_medicament`) REFERENCES `medicaments` (`id_medicament`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_res_patient` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_res_pharmacie` FOREIGN KEY (`id_pharmacie`) REFERENCES `pharmacies` (`id_pharmacie`) ON DELETE CASCADE;

--
-- Contraintes pour la table `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `fk_id_pharma` FOREIGN KEY (`id_pharmacie`) REFERENCES `pharmacies` (`id_pharmacie`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_idmed` FOREIGN KEY (`id_medicament`) REFERENCES `medicaments` (`id_medicament`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tickets_contact`
--
ALTER TABLE `tickets_contact`
  ADD CONSTRAINT `fk_ticket_admin` FOREIGN KEY (`id_admin_assigne`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ticket_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE SET NULL;

--
-- Contraintes pour la table `tickets_messages`
--
ALTER TABLE `tickets_messages`
  ADD CONSTRAINT `fk_msg_admin` FOREIGN KEY (`id_admin`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_msg_ticket` FOREIGN KEY (`id_ticket`) REFERENCES `tickets_contact` (`id_ticket`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
