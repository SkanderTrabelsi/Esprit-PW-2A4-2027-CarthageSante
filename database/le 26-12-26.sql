-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 26 déc. 2026 à 23:04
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
(1, 'Collecte de sang – Esprit', 'Ariana', 'Pôle Technologique, 2 Rue André Ampère', '2026-12-15', '09:00:00', '16:00:00', 'Grande collecte organisée au campus.', 'Centre National de Transfusion Sanguine', 80, 'prevue', 36.89920000, 10.18950000),
(2, 'Don de sang – Centre ville', 'Tunis', 'Place du 14 Janvier', '2026-12-27', '08:30:00', '14:00:00', 'Collecte ouverte à tous les donneurs.', 'Croissant-Rouge Tunisien', 60, 'prevue', 36.79960000, 10.18090000);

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
(5, 11, '2026-12-07', 'Suivi préventif', 'Aucune allergie connue', 'O+', 'Tétanos, Grippe', 70.00, 175.00, '12/8', 0.95, 72),
(6, 29, '2026-12-08', 'Aucun antécédent majeur', 'Aucune allergie connue', 'A+', 'Tétanos, Grippe', 74.00, 177.00, '12/8', 0.95, 72),
(7, 30, '2026-12-08', 'RAS', 'Aucune allergie connue', 'B+', 'Tétanos, Grippe', 79.00, 181.00, '12/8', 0.95, 72),
(8, 31, '2026-12-08', 'Asthme léger', 'Poussière', 'AB+', 'Tétanos, Grippe', 67.00, 170.00, '12/8', 0.95, 72),
(9, 32, '2026-12-08', 'diabéte type 1', 'aucube allergie connue', 'AB+', 'grippe', 80.00, 190.00, '12/9', 1.10, 80),
(10, 66, '2026-12-17', 'Aucun antécédent connu', 'Aucune allergie connue', 'O-', 'Tétanos, Grippe', 73.00, 176.00, '12/8', 0.95, 72),
(11, 5, '2026-12-25', 'Aucun antécédent majeur', 'Intolérance / allergie à l\'isotrétinoïne et aux rétinoïdes topiques', 'O+', 'Tétanos, Hépatite B', 58.00, 166.00, '11/7', 0.92, 72),
(12, 6, '2026-12-25', 'RAS', 'Pollen', 'A+', 'Tétanos, Grippe', 76.00, 178.00, '12/8', 0.95, 70),
(13, 7, '2026-12-25', 'Aucun', 'Aucune allergie connue', 'B+', 'Tétanos, COVID-19', 68.00, 172.00, '12/7', 0.88, 74),
(14, 16, '2026-12-25', 'Hypertension légère', 'Aspirine', 'A-', 'Grippe, Tétanos', 82.00, 180.00, '13/8', 1.02, 76),
(15, 17, '2026-12-25', 'Anémie ferriprive', 'Aucune allergie connue', 'O-', 'Hépatite B, Tétanos', 55.00, 163.00, '11/6', 0.86, 78),
(16, 28, '2026-12-25', 'Acné modérée suivie', 'Aucune allergie connue', 'AB-', 'Tétanos, Grippe', 61.00, 168.00, '12/7', 0.90, 73),
(17, 63, '2026-12-25', 'Aucun antécédent connu', 'Acariens', 'B-', 'Tétanos', 71.00, 175.00, '12/8', 0.94, 71),
(18, 65, '2026-12-25', 'Migraines occasionnelles', 'Sulfamides', 'O+', 'Grippe, Hépatite B', 60.00, 165.00, '11/7', 0.89, 75);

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
-- Structure de la table `historique_dossier`
--

CREATE TABLE `historique_dossier` (
  `id_historique` int(11) NOT NULL,
  `id_dossier` int(11) NOT NULL,
  `id_medecin` int(11) NOT NULL,
  `id_maladie` int(11) DEFAULT NULL,
  `type_element` enum('dossier','maladie') NOT NULL,
  `action` enum('ajout','modification','suppression') NOT NULL,
  `donnees_avant` longtext DEFAULT NULL,
  `donnees_apres` longtext DEFAULT NULL,
  `date_action` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, 1, 5, 'plasma', 'volontaire', '2026-12-15', '13:30:00', 0, NULL, NULL, 'effectuee', '61f619b27d7ad9ba5319fe198d47ccac', '2026-12-08 11:47:27', 0, '2026-12-08 11:46:00'),
(2, 2, 28, 'sang_total', 'proche', '2026-12-27', '11:00:00', 0, NULL, NULL, 'en_attente', NULL, NULL, 0, '2026-12-24 18:37:31');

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
(1, 4, 'Gynécologie-obstétrique', 'TN-ORD-2026-1001', 'Avenue Habib Bourguiba, Centre Ville', 'Tunis', 36.80650000, 10.18150000, 'Lun-Ven 08:30-17:00', 0, 1),
(2, 8, 'Médecine générale', 'TN-ORD-2026-1002', 'Avenue Hédi Nouira, Ennasr 2', 'Ariana', 36.85942000, 10.15189000, 'Lun-Sam 08:30-17:30', 1, 1),
(3, 9, 'Orthopédie-traumatologie', '010203040506070809', 'Avenue de l\'Environnement, La Soukra', 'La Soukra', 36.87670000, 10.24430000, 'Lun-Sam 08:30-17:30', 0, 1),
(25, 33, 'Médecine générale', 'TN-ORD-2026-1021', 'Avenue de l\'Environnement', 'Béja', 36.72560000, 9.18170000, 'Lun-Ven 08:00-16:00', 0, 1),
(26, 34, 'Gynécologie-obstétrique', 'TN-ORD-2026-1022', 'Avenue Hédi Chaker', 'Sousse', 35.83500000, 10.59000000, 'Lun-Ven 09:00-18:00', 0, 1),
(27, 35, 'Orthopédie-traumatologie', 'TN-ORD-2026-1023', 'Avenue Mohamed V', 'Tunis', 36.79480000, 10.16650000, 'Lun-Ven 08:00-17:00', 0, 1),
(28, 61, 'Médecine générale', '99876543', 'Avenue Habib Bourguiba, Centre Ville', 'Tunis', 36.80650000, 10.18150000, 'Lun-Ven 08:00-18:00', 1, 1),
(30, 24, 'Médecine générale', 'TN-ORD-2026-1014', 'Rue du Lac Windermere, Berges du Lac 1', 'Tunis', 36.83595000, 10.23354000, 'Lun-Ven 08:30-17:30', 1, 1),
(31, 25, 'Néphrologie', 'TN-ORD-2026-1015', 'Avenue Léopold Sédar Senghor', 'Sousse', 35.82880000, 10.64050000, 'Lun-Ven 08:00-16:00', 0, 1),
(32, 26, 'Médecine générale', 'TN-ORD-2026-1016', 'Avenue des Nations Unies', 'Hammamet', 36.40000000, 10.61670000, 'Lun-Sam 08:00-18:00', 1, 1),
(33, 27, 'Dermatologie', '98716555', 'Avenue Hédi Nouira, Ennasr 2', 'Ariana', 36.85942000, 10.15189000, 'Lun-Sam 08:30-17:00', 1, 1),
(42, 89, 'Gynécologie-obstétrique', 'TN-ORD-2026-2001', '76 Av. Hédi Nouira, Rés. Le Capitole, Ennasr', 'Ariana', 36.85942000, 10.15189000, 'Lun-Ven 08:00-16:30', 1, 1),
(43, 90, 'Médecine dentaire', 'TN-ORD-2026-2002', 'Av. Hédi Nouira, Violette Medical Center, Ennasr 2', 'Ariana', 36.86010000, 10.15280000, 'Lun-Sam 09:00-18:00', 0, 1),
(44, 91, 'Médecine physique et réadaptation', 'TN-ORD-2026-2003', 'Av. de l\'Ère Nouvelle, Ennasr', 'Ariana', 36.85810000, 10.15440000, 'Mar-Sam 08:30-16:00', 1, 1),
(45, 92, 'Urologie', 'TN-ORD-2026-2004', 'Av. Hédi Nouira, Centre Les Violettes, Ennasr 2', 'Ariana', 36.85990000, 10.15310000, 'Lun-Jeu 10:00-18:00', 1, 1),
(46, 93, 'Gynécologie-obstétrique', 'TN-ORD-2026-2005', 'Av. Hédi Nouira, Rés. La Coupole, Ennasr 1', 'Ariana', 36.85680000, 10.15620000, 'Lun-Sam 08:30-15:30', 0, 1),
(47, 94, 'Dermatologie', 'TN-ORD-2026-2006', 'Cité Ennasr 1', 'Ariana', 36.85720000, 10.15500000, 'Mer-Dim 09:00-17:00', 1, 1),
(48, 95, 'Chirurgie générale', 'TN-ORD-2026-2007', 'Cité Ennasr 2', 'Ariana', 36.86050000, 10.15090000, 'Lun-Ven 07:30-15:00', 0, 1),
(49, 96, 'Chirurgie générale', 'TN-ORD-2026-2008', 'Cité Ennasr 2', 'Ariana', 36.86110000, 10.15160000, 'Lun-Sam 11:00-19:00', 1, 1),
(50, 97, 'Dermatologie', 'TN-ORD-2026-2009', 'Jardins d\'El Menzah', 'Ariana', 36.85103100, 10.15913200, 'Lun-Ven 09:00-17:30', 1, 1),
(51, 98, 'Orthopédie-traumatologie', 'TN-ORD-2026-2010', 'Jardins d\'El Menzah', 'Ariana', 36.85140000, 10.15860000, 'Lun-Sam 08:00-14:30', 0, 1),
(52, 99, 'Psychiatrie', 'TN-ORD-2026-2011', 'Ariana Ville', 'Ariana', 36.86653600, 10.16472300, 'Mar-Dim 10:00-18:00', 1, 1),
(53, 100, 'Médecine générale', 'TN-ORD-2026-2012', 'Ariana Ville', 'Ariana', 36.86710000, 10.16540000, 'Lun-Dim 08:00-20:00', 1, 1),
(54, 101, 'Médecine générale', 'TN-ORD-2026-2013', 'Borj Louzir', 'Ariana', 36.88250000, 10.18320000, 'Lun-Sam 08:30-16:30', 0, 1),
(55, 102, 'Oto-Rhino-Laryngologie (ORL)', 'TN-ORD-2026-2014', 'La Soukra', 'Ariana', 36.87670000, 10.24430000, 'Lun-Ven 08:30-17:00', 1, 1),
(56, 103, 'Orthopédie-traumatologie', 'TN-ORD-2026-2015', 'La Soukra', 'Ariana', 36.87720000, 10.24310000, 'Lun-Sam 09:00-15:00', 0, 1),
(57, 104, 'Orthopédie-traumatologie', 'TN-ORD-2026-2016', 'La Soukra', 'Ariana', 36.87590000, 10.24550000, 'Mar-Sam 10:00-18:00', 1, 1),
(58, 105, 'Endocrinologie', 'TN-ORD-2026-2017', 'La Soukra', 'Ariana', 36.87800000, 10.24200000, 'Lun-Jeu 08:00-16:00', 1, 1),
(59, 106, 'Pédiatrie', 'TN-ORD-2026-2018', 'La Soukra', 'Ariana', 36.87640000, 10.24620000, 'Lun-Dim 09:00-19:00', 1, 1);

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
(49, 2, 'Advil 200 mg', 'Ibuprofène 200 mg, boîte de 20 comprimés enrobés. Douleurs et inflammations légères à modérées.', ''),
(50, 3, 'Amoxicilline 1 g', 'Antibiotique de la famille des pénicillines, boîte de 12 comprimés dispersibles.', 'Selon prescription médicale : généralement 1 g 2 à 3 fois par jour pendant la durée indiquée.'),
(51, 3, 'Augmentin 1 g', 'Amoxicilline et acide clavulanique, boîte de 12 sachets-doses. Antibiotique à large spectre.', 'Selon prescription médicale : généralement 1 sachet de 1 g 2 à 3 fois par jour au début des repas.'),
(52, 4, 'Spasfon', 'Phloroglucinol, boîte de 30 comprimés. Antispasmodique contre les douleurs digestives et spasmodiques.', 'Adulte : 2 comprimés au moment de la crise, à renouveler si besoin après au moins 2 h (max 6 comprimés/24 h).'),
(53, 4, 'Smecta', 'Diosmectite, boîte de 30 sachets. Traitement symptomatique de la diarrhée aiguë.', 'Adulte : 1 sachet délayé dans un peu d\'eau ou d\'aliment semi-liquide, 3 fois par jour.'),
(54, 5, 'Ventoline 100 mcg', 'Salbutamol, suspension pour inhalation en flacon pressurisé. Bronchodilatateur.', 'Selon prescription médicale : 1 à 2 inhalations pour soulager les symptômes respiratoires.'),
(55, 6, 'Vitamine C 500 mg', 'Acide ascorbique 500 mg, boîte de 30 comprimés à croquer. Soutien contre la fatigue passagère.', 'Adulte et enfant > 15 ans : 1 à 2 comprimés par jour, de préférence le matin.'),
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
(108, 17, 'Fluconazole 150 mg', 'Antifongique oral en gélule unique.', 'Adulte : 1 gélule en prise unique selon prescription médicale.'),
(109, 9, 'test med rupt stock', 'test médicament en hors stock', NULL),
(110, 1, 'Dafalgan 500 mg', 'Paracétamol 500 mg, antalgique et antipyrétique.', 'Adulte : 1 à 2 comprimés toutes les 6 h (max 6/jour).'),
(111, 1, 'Panadol Extra', 'Paracétamol 500 mg et caféine 65 mg.', 'Adulte : 1 à 2 comprimés toutes les 6 h (max 8/jour).'),
(112, 1, 'Ixprim', 'Tramadol 37,5 mg et paracétamol 325 mg.', 'Selon prescription : 1 à 2 comprimés toutes les 6 h.'),
(113, 1, 'Lamaline', 'Poudre orale antalgique associée.', 'Adulte : 1 à 2 gélules ou sachets 3 fois/jour.'),
(114, 1, 'Kétorolac 10 mg', 'Antalgique anti-inflammatoire de courte durée.', 'Selon prescription : 1 comprimé max 4 fois/jour.'),
(115, 2, 'Apranax 550 mg', 'Naproxène sodique, AINS.', 'Adulte : 1 comprimé matin et soir au cours des repas.'),
(116, 2, 'Feldène 20 mg', 'Piroxicam, anti-inflammatoire sur ordonnance.', 'Selon prescription : 1 comprimé par jour le matin.'),
(117, 2, 'Célébrex 200 mg', 'Célécoxib, inhibiteur sélectif de la COX-2.', 'Adulte : 100 à 200 mg/jour en 1 à 2 prises.'),
(118, 2, 'Mobic 15 mg', 'Méloxicam, traitement symptomatique des douleurs articulaires.', 'Adulte : 7,5 à 15 mg 1 fois/jour pendant le repas.'),
(119, 2, 'Cortancyl 20 mg', 'Prednisone, corticoïde oral.', 'Selon prescription : prise unique le matin.'),
(120, 3, 'Cefixime 200 mg', 'Céphalosporine de 3e génération.', 'Selon prescription : 1 comprimé matin et soir.'),
(121, 3, 'Clarithromycine 500 mg', 'Antibiotique macrolide.', 'Selon prescription : 1 comprimé 2 fois/jour.'),
(122, 3, 'Doxycycline 100 mg', 'Cycline à large spectre.', 'Selon prescription : 1 comprimé/jour au milieu du repas.'),
(123, 3, 'Lévofloxacine 500 mg', 'Fluoroquinolone sur ordonnance.', 'Selon prescription : 1 comprimé 1 à 2 fois/jour.'),
(124, 3, 'Pyostacine 500 mg', 'Pristinamycine pour infections ORL et cutanées.', 'Selon prescription : 2 comprimés matin et soir.'),
(125, 4, 'Esoméprazole 40 mg', 'IPP contre le reflux sévère.', 'Adulte : 1 gélule/jour le matin avant le repas.'),
(126, 4, 'Pantoprazole 20 mg', 'Protection gastrique.', 'Adulte : 1 comprimé/jour le matin.'),
(127, 4, 'Météospasmyl', 'Alvérine et siméticone contre ballonnements.', 'Adulte : 1 capsule 3 fois/jour avant les repas.'),
(128, 4, 'Ultra-Levure 200 mg', 'Saccharomyces boulardii, probiotique digestif.', 'Adulte : 1 gélule 1 à 2 fois/jour.'),
(129, 4, 'Maalox Suspension', 'Anti-acide gastrique.', 'Adulte : 1 à 2 cuillères à soupe après les repas.'),
(130, 5, 'Bécotide 100 mcg', 'Béclométasone inhalée.', 'Selon prescription : 2 à 4 inhalations/jour.'),
(131, 5, 'Flixotide 125 mcg', 'Fluticasone pour asthme.', 'Selon prescription : 1 à 2 inhalations 2 fois/jour.'),
(132, 5, 'Atrovent 20 mcg', 'Ipratropium, bronchodilatateur.', 'Selon prescription : 2 bouffées 3 fois/jour.'),
(133, 5, 'Fluimucil 600 mg', 'Acétylcystéine effervescente.', 'Adulte : 1 comprimé/jour le matin.'),
(134, 5, 'Clarix Toux Sèche', 'Sirop antitussif symptomatique.', 'Adulte : 15 ml 3 fois/jour.'),
(135, 6, 'Tardyferon B9', 'Fer et acide folique.', 'Adulte : 1 comprimé/jour pendant ou après le repas.'),
(136, 6, 'Magne B6 Forte', 'Magnésium et vitamine B6.', 'Adulte : 3 à 4 comprimés/jour en 2 ou 3 prises.'),
(137, 6, 'Uvedose 100 000 UI', 'Vitamine D3 en ampoule.', 'Selon prescription : 1 ampoule tous les 1 à 3 mois.'),
(138, 6, 'Oméga 3 1000 mg', 'Acides gras EPA/DHA.', 'Adulte : 1 à 2 capsules/jour au cours des repas.'),
(139, 6, 'Complexe B1-B6-B12', 'Soutien neurologique et énergétique.', 'Adulte : 1 comprimé/jour.'),
(140, 12, 'Bilastine 20 mg', 'Antihistaminique H1 non sédatif.', 'Adulte et enfant > 12 ans : 1 comprimé/jour à jeun.'),
(141, 12, 'Fexofenadine 180 mg', 'Antihistaminique contre urticaire chronique.', 'Adulte : 1 comprimé/jour.'),
(142, 12, 'Avamys 27,5 mcg', 'Spray nasal corticoïde.', 'Adulte : 2 pulvérisations par narine 1 fois/jour.'),
(143, 12, 'Xyzall 5 mg', 'Lévocétirizine.', 'Adulte : 1 comprimé/jour le soir.'),
(144, 13, 'Ramipril 5 mg', 'IEC contre l\'hypertension.', 'Adulte : 2,5 à 10 mg/jour en 1 prise.'),
(145, 13, 'Bisoprolol 5 mg', 'Bêtabloquant cardiosélectif.', 'Adulte : 1 comprimé/jour le matin.'),
(146, 13, 'Valsartan 80 mg', 'ARA II antihypertenseur.', 'Adulte : 80 à 160 mg/jour.'),
(147, 13, 'Crestor 10 mg', 'Rosuvastatine hypolipémiante.', 'Adulte : 5 à 20 mg/jour.'),
(148, 13, 'Plavix 75 mg', 'Clopidogrel antiagrégant plaquettaire.', 'Selon prescription : 1 comprimé/jour.'),
(149, 14, 'Stagid 700 mg', 'Metformine (antidiabétique oral).', 'Adulte : 2 à 3 comprimés/jour aux repas.'),
(150, 14, 'Galvus 50 mg', 'Vildagliptine.', 'Adulte : 1 comprimé matin et soir.'),
(151, 14, 'Jardiance 10 mg', 'Empagliflozine.', 'Adulte : 1 comprimé/jour le matin.'),
(152, 14, 'Lantus SoloStar', 'Insuline glargine basale.', 'Selon prescription : 1 injection sous-cutanée/jour.'),
(153, 15, 'Cicalfate+ Crème', 'Soin réparateur épidermique.', 'Appliquer 2 fois/jour sur peau propre.'),
(154, 15, 'Diprosone 0,05 %', 'Dermocorticoïde.', 'Selon prescription : couche mince 1 à 2 fois/jour.'),
(155, 15, 'Kétoderm 2 %', 'Gel antifongique cutané.', 'Appliquer 1 fois/jour pendant 2 à 4 semaines.'),
(156, 16, 'Tobradex Collyre', 'Antibiotique + corticoïde ophtalmique.', 'Selon prescription : 1 goutte toutes les 4 à 6 h.'),
(157, 16, 'Cébédex Collyre', 'Anti-inflammatoire oculaire.', 'Selon prescription : 1 à 2 gouttes 3 à 4 fois/jour.'),
(158, 17, 'Zentel 400 mg', 'Albendazole antiparasitaire.', 'Selon prescription : 1 comprimé en prise unique.'),
(159, 17, 'Econazole 1 %', 'Crème antifongique.', 'Appliquer 2 fois/jour pendant 2 semaines.');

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
(1, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 1, '2026-12-07 22:43:19'),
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
(1, 1, 'urgence', 'Nouvelle alerte d’urgence', 'Une nouvelle alerte a été créée : sqzzq', 'alertes', 1, '2026-12-07 22:43:19'),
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
(1, 3, 'Nour\'s', '98765432100', 'Rue Hassen Ben Thabet, El Menzah 6', 'Ariana', 36.85103100, 10.15913200, 'Lun-Sam 08:30 - 19:30', 'jour', 0),
(2, 10, 'Pharmacie des Jardins d\'El Menzah', '020508090603', 'Rue Hassen Ben Thabet, El Menzah 6', 'Ariana', 36.85103100, 10.15913200, 'Lun-Sam 08:30 - 19:00', 'jour', 0),
(3, 12, 'Pharmacie Centrale Ariana', 'AUT-2026-101', 'Avenue de l\'Indépendance', 'Ariana', 36.86653600, 10.16472300, 'Lun-Sam 08:00 - 20:00', 'jour', 1),
(4, 13, 'Pharmacie La Nuit Bleue', 'AUT-2026-102', 'Rue de la Palestine', 'Tunis', 36.81881000, 10.16579000, 'Lun-Dim 20:00 - 08:00', 'nuit', 1),
(5, 14, 'Pharmacie El Menzah Nocturne', 'AUT-2026-103', 'Avenue Habib Bourguiba, El Menzah 5', 'Ariana', 36.84612000, 10.17145000, 'Mar-Dim 21:00 - 06:30', 'nuit', 0),
(6, 15, 'Pharmacie Ennasr Santé', 'AUT-2026-104', 'Avenue Hédi Nouira, Ennasr 2', 'Ariana', 36.85942000, 10.15189000, 'Lun-Ven 08:30 - 18:00', 'jour', 0),
(7, 18, 'Pharmacie Chaouch', 'AUT-TN-201', '79 Avenue Hédi Chaker', 'Tunis', 36.81245000, 10.17832000, 'Lun-Ven 08:30 - 19:30, Sam 08:30 - 13:00', 'jour', 0),
(8, 19, 'Pharmacie de Nuit Zied Karray', 'AUT-TN-202', '24 Centre Dorra, El Manar', 'Tunis', 36.83589000, 10.14562000, 'Lun-Dim 19:30 - 08:30', 'nuit', 1),
(9, 20, 'Pharmacie de Nuit Saddem', 'AUT-TN-203', '194 Avenue Habib Bourguiba, La Goulette', 'Tunis', 36.81804000, 10.30512000, 'Lun-Dim 19:30 - 08:30', 'nuit', 0),
(10, 21, 'Pharmacie Aloulou Khedija', 'AUT-TN-204', 'Rue Cheikh Zaghouani, El Menzah 6', 'Ariana', 36.84921000, 10.15384000, 'Lun-Dim 08:00 - 20:00', 'jour', 1),
(11, 22, 'Pharmacie Kchaou Mohamed Ali', 'AUT-TN-205', '01 Avenue Hédi Nouira, Résidence Ghassen', 'Ariana', 36.86214000, 10.16045000, 'Lun-Dim 08:00 - 20:00', 'jour', 1),
(12, 23, 'Pharmacie Abid', 'AUT-TN-206', '6 Avenue de la Liberté', 'Tunis', 36.80378000, 10.17941000, 'Lun-Ven 08:30 - 19:30, Sam 08:30 - 13:00', 'jour', 0),
(13, 67, 'Pharmacie Pasteur', 'AUT-TN-207', 'Place Pasteur, Belvédère', 'Tunis', 36.82068000, 10.17822000, 'Lun-Sam 08:00 - 20:00', 'jour', 0),
(14, 68, 'Pharmacie des Berges du Lac', 'AUT-TN-208', 'Rue du Lac Windermere, Les Berges du Lac 1', 'Tunis', 36.83595000, 10.23354000, 'Lun-Sam 08:30 - 20:00', 'jour', 0),
(15, 69, 'Pharmacie La Marsa Plage', 'AUT-TN-209', 'Avenue Habib Bourguiba, La Marsa', 'La Marsa', 36.88551000, 10.33381000, 'Lun-Dim 08:00 - 20:30', 'jour', 1),
(16, 70, 'Pharmacie de Mutuelleville', 'AUT-TN-210', 'Avenue Jugurtha, Mutuelleville', 'Tunis', 36.82874000, 10.17265000, 'Lun-Ven 08:00 - 19:30', 'jour', 0),
(17, 71, 'Pharmacie Centrale du Bardo', 'AUT-TN-211', 'Avenue Habib Bourguiba, Le Bardo', 'Le Bardo', 36.80912000, 10.14083000, 'Lun-Sam 08:00 - 20:00', 'jour', 1),
(18, 72, 'Pharmacie de Nuit Lafayette', 'AUT-TN-212', 'Avenue de la Liberté, Lafayette', 'Tunis', 36.81475000, 10.18012000, 'Lun-Dim 19:30 - 08:30', 'nuit', 1),
(19, 73, 'Pharmacie de la Porte de France', 'AUT-TN-213', 'Place de la Victoire, Bab El Bhar', 'Tunis', 36.79948000, 10.17534000, 'Lun-Sam 08:00 - 19:30', 'jour', 0),
(20, 74, 'Pharmacie Montplaisir Santé', 'AUT-TN-214', 'Avenue Kheireddine Pacha, Montplaisir', 'Tunis', 36.81542000, 10.18691000, 'Lun-Ven 08:30 - 19:00', 'jour', 0),
(21, 75, 'Pharmacie de Nuit L\'Aouina', 'AUT-TN-215', 'Avenue de l\'UMA, L\'Aouina', 'Tunis', 36.85483000, 10.25467000, 'Lun-Dim 19:30 - 08:30', 'nuit', 0),
(22, 76, 'Pharmacie du Campus Manouba', 'AUT-TN-216', 'Avenue de l\'Indépendance, Manouba', 'Manouba', 36.81054000, 10.09562000, 'Lun-Sam 08:00 - 20:00', 'jour', 1),
(23, 77, 'Pharmacie Ahmed Karray', 'AUT-AR-301', '20 Av. de Carthage', 'Ariana', 36.86653600, 10.16472300, 'Lun-Sam 08:30 - 19:30', 'jour', 0),
(24, 78, 'Pharmacie Ahmed Abdelmajid Benzina', 'AUT-AR-302', 'Avenue des Martyrs', 'Ariana', 36.87120000, 10.16210000, 'Lun-Ven 08:00 - 18:30', 'jour', 0),
(25, 79, 'Pharmacie Kesraoui Souhail', 'AUT-AR-303', '48 bis Avenue Othmane Ibn Affene, Menzah 8', 'Ariana', 36.84980000, 10.14890000, 'Lun-Dim 08:00 - 20:30', 'jour', 1),
(26, 80, 'Pharmacie Nabil Kriaa', 'AUT-AR-304', '37 Avenue Aristote', 'Ariana', 36.86410000, 10.16840000, 'Lun-Sam 08:30 - 20:00', 'jour', 0),
(27, 81, 'Pharmacie Najoua Faker Kaddour', 'AUT-AR-305', '121 Avenue Hédi Nouira, Ennasr 2', 'Ariana', 36.85942000, 10.15189000, 'Lun-Sam 09:00 - 19:00', 'jour', 0),
(28, 82, 'Pharmacie Ramzi Turki', 'AUT-AR-306', 'Rue Mouawiya Ibn Abi Soufiene, El Menzah', 'Ariana', 36.84520000, 10.15730000, 'Mar-Dim 08:30 - 19:30', 'jour', 0),
(29, 83, 'Pharmacie Raouf Sahnoun', 'AUT-AR-307', '15 Avenue Taieb Mhiri', 'Ariana', 36.86890000, 10.16350000, 'Lun-Ven 08:30 - 17:30, Sam 08:30 - 13:00', 'jour', 0),
(30, 84, 'Pharmacie Hannachi Khadija', 'AUT-AR-308', '14-20 Rue Mouawiya Ibn Abi Sofiene', 'Ariana', 36.84760000, 10.15520000, 'Lun-Dim 08:30 - 21:00', 'jour', 1),
(31, 85, 'Pharmacie Gattoufi Riadh El Andalous', 'AUT-AR-309', '118 Impasse Ibn Khaldoun', 'Ariana', 36.87450000, 10.15880000, 'Lun-Sam 08:00 - 19:00', 'jour', 0),
(32, 86, 'Pharmacie de Nuit Fatma Feki Mnif', 'AUT-AR-310', 'Km 6 Route de Bizerte', 'Ariana', 36.87910000, 10.14920000, 'Lun-Dim 20:00 - 08:30', 'nuit', 1),
(33, 87, 'Pharmacie de Nuit Guiga Zoubeir', 'AUT-AR-311', '116 Avenue Fethi Zouhir, Ennkhilet', 'Ariana', 36.88940000, 10.17520000, 'Lun-Dim 19:30 - 08:30', 'nuit', 0),
(34, 88, 'Pharmacie Ben Yaghlane Nadhim', 'AUT-AR-312', '112 Avenue Taieb Mhiri', 'Ariana', 36.86980000, 10.15410000, 'Lun-Dim 00:00 - 23:59 (24/24)', 'nuit', 1);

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
(25, 32, 33, '2027-02-12 10:15:00', 'en_attente', 'cabinet', 'douleur au tete', '2', 'faible', '2026-12-08 12:04:40', 0),
(26, 32, 2, '2027-02-12 11:00:00', 'confirme', 'cabinet', 'douleur au tete', '5', 'faible', '2026-12-08 12:06:08', 0),
(27, 28, 33, '2026-12-08 13:15:00', 'termine', 'en_ligne', 'Poussée de boutons rouges et douloureux (papules et quelques microkystes) localisés principalement sur les joues et le menton. La peau présente un excès de sébum et des marques résiduelles malgré l\'utilisation d\'un nettoyant doux quotidien', '3 mois', 'moyen', '2026-12-08 12:31:15', 0),
(28, 5, 33, '2026-12-26 10:15:00', 'termine', 'cabinet', 'test pour allergie', NULL, 'faible', '2026-12-25 14:23:28', 0);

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
(2, 5, 1, 47, 1, 4.120, 'annulee', '2026-12-17 21:06:29', '2026-12-07 18:40:13'),
(3, 16, 3, 46, 2, 3.850, 'en_attente', NULL, '2026-12-07 15:10:00'),
(4, 17, 3, 48, 1, 7.400, 'annulee', '2026-12-17 21:06:29', '2026-12-07 16:00:00'),
(5, 16, 3, 52, 3, 5.250, 'retiree', NULL, '2026-12-05 11:20:00'),
(6, 17, 4, 50, 1, 11.900, 'en_attente', NULL, '2026-12-07 20:15:00'),
(7, 16, 4, 54, 1, 14.500, 'refusee', NULL, '2026-12-06 22:45:00'),
(8, 17, 5, 55, 2, 8.600, 'annulee', NULL, '2026-12-06 19:30:00'),
(10, 16, 7, 46, 2, 3.850, 'en_attente', NULL, '2026-12-07 17:10:00'),
(11, 17, 8, 54, 1, 14.500, 'annulee', '2026-12-17 21:06:29', '2026-12-07 18:20:00'),
(12, 16, 10, 48, 2, 7.400, 'retiree', NULL, '2026-12-06 14:00:00'),
(13, 17, 11, 52, 1, 5.250, 'en_attente', NULL, '2026-12-07 20:45:00'),
(17, 5, 1, 47, 2, 4.120, 'en_attente', NULL, '2026-12-17 09:10:00'),
(18, 16, 3, 46, 1, 3.850, 'annulee', '2026-12-17 21:06:29', '2026-12-17 09:45:00'),
(19, 17, 4, 50, 1, 11.900, 'refusee', NULL, '2026-12-17 10:15:00'),
(20, 5, 3, 48, 2, 7.400, 'en_attente', NULL, '2026-12-16 16:30:00'),
(21, 16, 5, 55, 1, 8.600, 'en_attente', NULL, '2026-12-17 11:05:00'),
(22, 17, 8, 54, 2, 14.500, 'en_attente', NULL, '2026-12-17 12:20:00'),
(24, 5, 1, 47, 2, 4.120, 'en_attente', NULL, '2026-12-17 09:10:00'),
(25, 16, 3, 46, 1, 3.850, 'annulee', '2026-12-17 21:06:29', '2026-12-17 09:45:00'),
(26, 17, 4, 50, 1, 11.900, 'refusee', NULL, '2026-12-17 10:15:00'),
(27, 5, 3, 48, 2, 7.400, 'en_attente', NULL, '2026-12-16 16:30:00'),
(28, 16, 5, 55, 1, 8.600, 'en_attente', NULL, '2026-12-17 11:05:00'),
(29, 17, 8, 54, 2, 14.500, 'en_attente', NULL, '2026-12-17 12:20:00'),
(31, 66, 1, 47, 1, 4.120, 'en_attente', NULL, '2026-12-17 21:32:01');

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
(11, 47, 1, 22, 4.120, 'assets/uploads/medicaments/47.jpg'),
(12, 46, 3, 47, 3.850, 'assets/uploads/medicaments/46.jpg'),
(13, 48, 3, 19, 7.400, 'assets/uploads/medicaments/48.jpg'),
(14, 52, 3, 30, 5.250, 'assets/uploads/medicaments/52.jpg'),
(15, 46, 4, 60, 4.100, 'assets/uploads/medicaments/46.jpg'),
(16, 50, 4, 15, 11.900, 'assets/uploads/medicaments/50.jpg'),
(17, 54, 4, 45, 14.500, 'assets/uploads/medicaments/54.webp'),
(18, 48, 5, 25, 7.800, 'assets/uploads/medicaments/48.jpg'),
(19, 55, 5, 40, 8.600, 'assets/uploads/medicaments/55.jpg'),
(20, 46, 6, 12, 3.900, 'assets/uploads/medicaments/46.jpg'),
(21, 46, 7, 35, 3.850, 'assets/uploads/medicaments/46.jpg'),
(22, 49, 7, 20, 6.900, 'assets/uploads/medicaments/49.jpg'),
(23, 46, 8, 50, 4.100, 'assets/uploads/medicaments/46.jpg'),
(24, 54, 8, 13, 14.500, 'assets/uploads/medicaments/54.webp'),
(25, 47, 9, 28, 4.150, 'assets/uploads/medicaments/47.jpg'),
(26, 53, 9, 16, 7.200, 'assets/uploads/medicaments/53.jpg'),
(27, 48, 10, 40, 7.400, 'assets/uploads/medicaments/48.jpg'),
(28, 55, 10, 24, 8.600, 'assets/uploads/medicaments/55.jpg'),
(29, 50, 11, 19, 11.900, 'assets/uploads/medicaments/50.jpg'),
(30, 52, 11, 32, 5.250, 'assets/uploads/medicaments/52.jpg'),
(31, 46, 12, 42, 3.800, 'assets/uploads/medicaments/46.jpg'),
(32, 51, 12, 14, 13.400, 'assets/uploads/medicaments/51.jpg'),
(33, 46, 1, 16, 13.770, 'assets/uploads/medicaments/46.jpg'),
(34, 46, 2, 19, 14.020, 'assets/uploads/medicaments/46.jpg'),
(35, 47, 4, 32, 15.890, 'assets/uploads/medicaments/47.jpg'),
(36, 47, 5, 35, 16.140, 'assets/uploads/medicaments/47.jpg'),
(37, 47, 6, 38, 16.390, 'assets/uploads/medicaments/47.jpg'),
(38, 48, 7, 48, 18.010, 'assets/uploads/medicaments/48.jpg'),
(39, 48, 8, 15, 18.260, 'assets/uploads/medicaments/48.jpg'),
(40, 48, 9, 18, 18.510, 'assets/uploads/medicaments/48.jpg'),
(41, 49, 10, 28, 20.130, 'assets/uploads/medicaments/49.jpg'),
(42, 49, 11, 31, 20.380, 'assets/uploads/medicaments/49.jpg'),
(43, 49, 12, 34, 20.630, 'assets/uploads/medicaments/49.jpg'),
(44, 50, 13, 44, 22.250, 'assets/uploads/medicaments/50.jpg'),
(45, 50, 14, 47, 4.500, 'assets/uploads/medicaments/50.jpg'),
(46, 50, 15, 50, 4.750, 'assets/uploads/medicaments/50.jpg'),
(47, 51, 16, 24, 6.370, 'assets/uploads/medicaments/51.jpg'),
(48, 51, 17, 27, 6.620, 'assets/uploads/medicaments/51.jpg'),
(49, 51, 18, 30, 6.870, 'assets/uploads/medicaments/51.jpg'),
(50, 52, 19, 40, 8.490, 'assets/uploads/medicaments/52.jpg'),
(51, 52, 20, 43, 8.740, 'assets/uploads/medicaments/52.jpg'),
(52, 52, 21, 46, 8.990, 'assets/uploads/medicaments/52.jpg'),
(53, 53, 1, 29, 5.360, 'assets/uploads/medicaments/53.jpg'),
(54, 53, 2, 32, 5.610, 'assets/uploads/medicaments/53.jpg'),
(55, 53, 22, 20, 10.610, 'assets/uploads/medicaments/53.jpg'),
(56, 54, 3, 42, 7.230, 'assets/uploads/medicaments/54.webp'),
(57, 54, 5, 48, 7.730, 'assets/uploads/medicaments/54.webp'),
(58, 55, 6, 22, 9.350, 'assets/uploads/medicaments/55.jpg'),
(59, 55, 7, 25, 9.600, 'assets/uploads/medicaments/55.jpg'),
(60, 55, 8, 28, 9.850, 'assets/uploads/medicaments/55.jpg'),
(64, 59, 12, 32, 16.330, 'assets/uploads/medicaments/59.jpg'),
(65, 59, 13, 35, 16.580, 'assets/uploads/medicaments/59.jpg'),
(66, 59, 14, 38, 16.830, 'assets/uploads/medicaments/59.jpg'),
(67, 60, 15, 48, 18.450, 'assets/uploads/medicaments/60.jpg'),
(68, 60, 16, 15, 18.700, 'assets/uploads/medicaments/60.jpg'),
(69, 60, 17, 18, 18.950, 'assets/uploads/medicaments/60.jpg'),
(70, 61, 18, 28, 20.570, 'assets/uploads/medicaments/61.jpg'),
(71, 61, 19, 31, 20.820, 'assets/uploads/medicaments/61.jpg'),
(72, 61, 20, 34, 21.070, 'assets/uploads/medicaments/61.jpg'),
(73, 62, 1, 20, 17.690, 'assets/uploads/medicaments/62.jpg'),
(74, 62, 21, 44, 4.690, 'assets/uploads/medicaments/62.jpg'),
(75, 62, 22, 47, 4.940, 'assets/uploads/medicaments/62.jpg'),
(76, 63, 2, 30, 19.310, 'assets/uploads/medicaments/63.jpg'),
(77, 63, 3, 33, 19.560, 'assets/uploads/medicaments/63.jpg'),
(78, 63, 4, 36, 19.810, 'assets/uploads/medicaments/63.jpg'),
(79, 64, 5, 46, 21.430, 'assets/uploads/medicaments/64.jpg'),
(80, 64, 6, 49, 21.680, 'assets/uploads/medicaments/64.jpg'),
(81, 64, 7, 16, 21.930, 'assets/uploads/medicaments/64.jpg'),
(82, 65, 8, 26, 5.550, 'assets/uploads/medicaments/65.png'),
(83, 65, 9, 29, 5.800, 'assets/uploads/medicaments/65.png'),
(84, 65, 10, 32, 6.050, 'assets/uploads/medicaments/65.png'),
(85, 66, 11, 42, 7.670, 'assets/uploads/medicaments/66.jpg'),
(86, 66, 12, 45, 7.920, 'assets/uploads/medicaments/66.jpg'),
(87, 66, 13, 48, 8.170, 'assets/uploads/medicaments/66.jpg'),
(88, 67, 14, 22, 9.790, 'assets/uploads/medicaments/67.jpg'),
(89, 67, 15, 25, 10.040, 'assets/uploads/medicaments/67.jpg'),
(90, 67, 16, 28, 10.290, 'assets/uploads/medicaments/67.jpg'),
(91, 68, 17, 38, 11.910, 'assets/uploads/medicaments/68.jpg'),
(92, 68, 18, 41, 12.160, 'assets/uploads/medicaments/68.jpg'),
(93, 68, 19, 44, 12.410, 'assets/uploads/medicaments/68.jpg'),
(94, 69, 20, 18, 14.030, 'assets/uploads/medicaments/69.jpg'),
(95, 69, 21, 21, 14.280, 'assets/uploads/medicaments/69.jpg'),
(96, 69, 22, 24, 14.530, 'assets/uploads/medicaments/69.jpg'),
(97, 70, 1, 40, 10.650, 'assets/uploads/medicaments/70.jpg'),
(98, 70, 2, 43, 10.900, 'assets/uploads/medicaments/70.jpg'),
(99, 70, 3, 46, 11.150, 'assets/uploads/medicaments/70.jpg'),
(100, 71, 4, 20, 12.770, 'assets/uploads/medicaments/71.jpg'),
(101, 71, 5, 23, 13.020, 'assets/uploads/medicaments/71.jpg'),
(102, 71, 6, 26, 13.270, 'assets/uploads/medicaments/71.jpg'),
(103, 72, 7, 36, 14.890, 'assets/uploads/medicaments/72.jpg'),
(104, 72, 8, 39, 15.140, 'assets/uploads/medicaments/72.jpg'),
(105, 72, 9, 42, 15.390, 'assets/uploads/medicaments/72.jpg'),
(106, 73, 10, 16, 17.010, 'assets/uploads/medicaments/73.jpg'),
(107, 73, 11, 19, 17.260, 'assets/uploads/medicaments/73.jpg'),
(108, 73, 12, 22, 17.510, 'assets/uploads/medicaments/73.jpg'),
(109, 74, 13, 32, 19.130, 'assets/uploads/medicaments/74.jpg'),
(110, 74, 14, 35, 19.380, 'assets/uploads/medicaments/74.jpg'),
(111, 74, 15, 38, 19.630, 'assets/uploads/medicaments/74.jpg'),
(112, 75, 16, 48, 21.250, 'assets/uploads/medicaments/75.jpg'),
(113, 75, 17, 15, 21.500, 'assets/uploads/medicaments/75.jpg'),
(114, 75, 18, 18, 21.750, 'assets/uploads/medicaments/75.jpg'),
(115, 76, 19, 28, 5.370, 'assets/uploads/medicaments/76.jpg'),
(116, 76, 20, 31, 5.620, 'assets/uploads/medicaments/76.jpg'),
(117, 76, 21, 34, 5.870, 'assets/uploads/medicaments/76.jpg'),
(118, 77, 1, 17, 20.240, 'assets/uploads/medicaments/77.jpg'),
(119, 77, 2, 20, 20.490, 'assets/uploads/medicaments/77.jpg'),
(120, 77, 22, 44, 7.490, 'assets/uploads/medicaments/77.jpg'),
(121, 78, 3, 30, 22.110, 'assets/uploads/medicaments/78.jpg'),
(122, 78, 4, 33, 22.360, 'assets/uploads/medicaments/78.jpg'),
(123, 78, 5, 36, 4.610, 'assets/uploads/medicaments/78.jpg'),
(124, 79, 6, 46, 6.230, 'assets/uploads/medicaments/79.jpg'),
(125, 79, 7, 49, 6.480, 'assets/uploads/medicaments/79.jpg'),
(126, 79, 8, 16, 6.730, 'assets/uploads/medicaments/79.jpg'),
(127, 80, 9, 26, 8.350, 'assets/uploads/medicaments/80.jpg'),
(128, 80, 10, 29, 8.600, 'assets/uploads/medicaments/80.jpg'),
(129, 80, 11, 32, 8.850, 'assets/uploads/medicaments/80.jpg'),
(130, 81, 12, 42, 10.470, 'assets/uploads/medicaments/81.jpg'),
(131, 81, 13, 45, 10.720, 'assets/uploads/medicaments/81.jpg'),
(132, 81, 14, 48, 10.970, 'assets/uploads/medicaments/81.jpg'),
(133, 82, 15, 22, 12.590, 'assets/uploads/medicaments/82.png'),
(134, 82, 16, 25, 12.840, 'assets/uploads/medicaments/82.png'),
(135, 82, 17, 28, 13.090, 'assets/uploads/medicaments/82.png'),
(136, 83, 18, 38, 14.710, 'assets/uploads/medicaments/83.jpg'),
(137, 83, 19, 41, 14.960, 'assets/uploads/medicaments/83.jpg'),
(138, 83, 20, 44, 15.210, 'assets/uploads/medicaments/83.jpg'),
(139, 84, 1, 30, 11.830, 'assets/uploads/medicaments/84.jpg'),
(140, 84, 21, 18, 16.830, 'assets/uploads/medicaments/84.jpg'),
(141, 84, 22, 21, 17.080, 'assets/uploads/medicaments/84.jpg'),
(142, 85, 2, 40, 13.450, 'assets/uploads/medicaments/85.png'),
(143, 85, 3, 43, 13.700, 'assets/uploads/medicaments/85.png'),
(144, 85, 4, 46, 13.950, 'assets/uploads/medicaments/85.png'),
(145, 86, 5, 20, 15.570, 'assets/uploads/medicaments/86.jpg'),
(146, 86, 6, 23, 15.820, 'assets/uploads/medicaments/86.jpg'),
(147, 86, 7, 26, 16.070, 'assets/uploads/medicaments/86.jpg'),
(148, 87, 8, 36, 17.690, 'assets/uploads/medicaments/87.png'),
(149, 87, 9, 39, 17.940, 'assets/uploads/medicaments/87.png'),
(150, 87, 10, 42, 18.190, 'assets/uploads/medicaments/87.png'),
(151, 88, 11, 16, 19.810, 'assets/uploads/medicaments/88.webp'),
(152, 88, 12, 19, 20.060, 'assets/uploads/medicaments/88.webp'),
(153, 88, 13, 22, 20.310, 'assets/uploads/medicaments/88.webp'),
(154, 89, 14, 32, 21.930, 'assets/uploads/medicaments/89.jpg'),
(155, 89, 15, 35, 22.180, 'assets/uploads/medicaments/89.jpg'),
(156, 89, 16, 38, 22.430, 'assets/uploads/medicaments/89.jpg'),
(157, 90, 17, 48, 6.050, 'assets/uploads/medicaments/90.jpg'),
(158, 90, 18, 15, 6.300, 'assets/uploads/medicaments/90.jpg'),
(159, 90, 19, 18, 6.550, 'assets/uploads/medicaments/90.jpg'),
(160, 91, 20, 28, 8.170, 'assets/uploads/medicaments/91.jpg'),
(161, 91, 21, 31, 8.420, 'assets/uploads/medicaments/91.jpg'),
(162, 91, 22, 34, 8.670, 'assets/uploads/medicaments/91.jpg'),
(163, 92, 1, 50, 4.790, 'assets/uploads/medicaments/92.jpg'),
(164, 92, 2, 17, 5.040, 'assets/uploads/medicaments/92.jpg'),
(165, 92, 3, 20, 5.290, 'assets/uploads/medicaments/92.jpg'),
(166, 93, 4, 30, 6.910, 'assets/uploads/medicaments/93.webp'),
(167, 93, 5, 33, 7.160, 'assets/uploads/medicaments/93.webp'),
(168, 93, 6, 36, 7.410, 'assets/uploads/medicaments/93.webp'),
(169, 94, 7, 46, 9.030, 'assets/uploads/medicaments/94.jpg'),
(170, 94, 8, 49, 9.280, 'assets/uploads/medicaments/94.jpg'),
(171, 94, 9, 16, 9.530, 'assets/uploads/medicaments/94.jpg'),
(172, 95, 10, 26, 11.150, 'assets/uploads/medicaments/95.jpg'),
(173, 95, 11, 29, 11.400, 'assets/uploads/medicaments/95.jpg'),
(174, 95, 12, 32, 11.650, 'assets/uploads/medicaments/95.jpg'),
(175, 96, 13, 42, 13.270, 'assets/uploads/medicaments/96.jpg'),
(176, 96, 14, 45, 13.520, 'assets/uploads/medicaments/96.jpg'),
(177, 96, 15, 48, 13.770, 'assets/uploads/medicaments/96.jpg'),
(178, 97, 16, 22, 15.390, 'assets/uploads/medicaments/97.webp'),
(179, 97, 17, 25, 15.640, 'assets/uploads/medicaments/97.webp'),
(180, 97, 18, 28, 15.890, 'assets/uploads/medicaments/97.webp'),
(181, 98, 19, 38, 17.510, 'assets/uploads/medicaments/98.jpg'),
(182, 98, 20, 41, 17.760, 'assets/uploads/medicaments/98.jpg'),
(183, 98, 21, 44, 18.010, 'assets/uploads/medicaments/98.jpg'),
(184, 99, 1, 27, 14.380, 'assets/uploads/medicaments/99.jpg'),
(185, 99, 2, 30, 14.630, 'assets/uploads/medicaments/99.jpg'),
(186, 99, 22, 18, 19.630, 'assets/uploads/medicaments/99.jpg'),
(187, 100, 3, 40, 16.250, 'assets/uploads/medicaments/100.jpg'),
(188, 100, 4, 43, 16.500, 'assets/uploads/medicaments/100.jpg'),
(189, 100, 5, 46, 16.750, 'assets/uploads/medicaments/100.jpg'),
(190, 101, 6, 20, 18.370, 'assets/uploads/medicaments/101.jpg'),
(191, 101, 7, 23, 18.620, 'assets/uploads/medicaments/101.jpg'),
(192, 101, 8, 26, 18.870, 'assets/uploads/medicaments/101.jpg'),
(193, 102, 9, 36, 20.490, 'assets/uploads/medicaments/102.jpg'),
(194, 102, 10, 39, 20.740, 'assets/uploads/medicaments/102.jpg'),
(195, 102, 11, 42, 20.990, 'assets/uploads/medicaments/102.jpg'),
(196, 103, 12, 16, 4.610, 'assets/uploads/medicaments/103.jpg'),
(197, 103, 13, 19, 4.860, 'assets/uploads/medicaments/103.jpg'),
(198, 103, 14, 22, 5.110, 'assets/uploads/medicaments/103.jpg'),
(199, 104, 15, 32, 6.730, 'assets/uploads/medicaments/104.jpg'),
(200, 104, 16, 35, 6.980, 'assets/uploads/medicaments/104.jpg'),
(201, 104, 17, 38, 7.230, 'assets/uploads/medicaments/104.jpg'),
(202, 105, 18, 48, 8.850, 'assets/uploads/medicaments/105.jpg'),
(203, 105, 19, 15, 9.100, 'assets/uploads/medicaments/105.jpg'),
(204, 105, 20, 18, 9.350, 'assets/uploads/medicaments/105.jpg'),
(205, 106, 1, 40, 5.970, 'assets/uploads/medicaments/106.png'),
(206, 106, 21, 28, 10.970, 'assets/uploads/medicaments/106.png'),
(207, 106, 22, 31, 11.220, 'assets/uploads/medicaments/106.png'),
(208, 107, 2, 50, 7.590, 'assets/uploads/medicaments/107.jpg'),
(209, 107, 3, 17, 7.840, 'assets/uploads/medicaments/107.jpg'),
(210, 107, 4, 20, 8.090, 'assets/uploads/medicaments/107.jpg'),
(211, 108, 5, 30, 9.710, 'assets/uploads/medicaments/108.jpg'),
(212, 108, 6, 33, 9.960, 'assets/uploads/medicaments/108.jpg'),
(213, 108, 7, 36, 10.210, 'assets/uploads/medicaments/108.jpg'),
(288, 109, 1, 0, 5.250, 'assets/uploads/medicaments/109.webp'),
(289, 110, 25, 50, 9.300, 'assets/uploads/medicaments/110.jpg'),
(290, 110, 28, 59, 13.100, 'assets/uploads/medicaments/110.jpg'),
(291, 110, 31, 23, 16.900, 'assets/uploads/medicaments/110.jpg'),
(292, 110, 34, 32, 20.700, 'assets/uploads/medicaments/110.jpg'),
(293, 111, 24, 54, 16.700, 'assets/uploads/medicaments/111.jpg'),
(294, 111, 27, 18, 20.500, 'assets/uploads/medicaments/111.jpg'),
(295, 111, 30, 27, 5.300, 'assets/uploads/medicaments/111.jpg'),
(296, 111, 33, 36, 9.100, 'assets/uploads/medicaments/111.jpg'),
(297, 112, 23, 58, 5.100, 'assets/uploads/medicaments/112.jpg'),
(298, 112, 26, 22, 8.900, 'assets/uploads/medicaments/112.jpg'),
(299, 112, 29, 31, 12.700, 'assets/uploads/medicaments/112.jpg'),
(300, 112, 32, 40, 16.500, 'assets/uploads/medicaments/112.jpg'),
(301, 113, 25, 26, 14.600, 'assets/uploads/medicaments/113.webp'),
(302, 113, 28, 35, 18.400, 'assets/uploads/medicaments/113.webp'),
(303, 113, 31, 44, 22.200, 'assets/uploads/medicaments/113.webp'),
(304, 113, 34, 53, 7.000, 'assets/uploads/medicaments/113.webp'),
(305, 114, 24, 30, 22.000, 'assets/uploads/medicaments/114.jpg'),
(306, 114, 27, 39, 6.800, 'assets/uploads/medicaments/114.jpg'),
(307, 114, 30, 48, 10.600, 'assets/uploads/medicaments/114.jpg'),
(308, 114, 33, 57, 14.400, 'assets/uploads/medicaments/114.jpg'),
(309, 115, 23, 34, 10.400, 'assets/uploads/medicaments/115.jpg'),
(310, 115, 26, 43, 14.200, 'assets/uploads/medicaments/115.jpg'),
(311, 115, 29, 52, 18.000, 'assets/uploads/medicaments/115.jpg'),
(312, 115, 32, 16, 21.800, 'assets/uploads/medicaments/115.jpg'),
(313, 116, 25, 47, 19.900, 'assets/uploads/medicaments/116.jpg'),
(314, 116, 28, 56, 4.700, 'assets/uploads/medicaments/116.jpg'),
(315, 116, 31, 20, 8.500, 'assets/uploads/medicaments/116.jpg'),
(316, 116, 34, 29, 12.300, 'assets/uploads/medicaments/116.jpg'),
(317, 117, 24, 51, 8.300, 'assets/uploads/medicaments/117.png'),
(318, 117, 27, 15, 12.100, 'assets/uploads/medicaments/117.png'),
(319, 117, 30, 24, 15.900, 'assets/uploads/medicaments/117.png'),
(320, 117, 33, 33, 19.700, 'assets/uploads/medicaments/117.png'),
(321, 118, 23, 55, 15.700, 'assets/uploads/medicaments/118.webp'),
(322, 118, 26, 19, 19.500, 'assets/uploads/medicaments/118.webp'),
(323, 118, 29, 28, 4.300, 'assets/uploads/medicaments/118.webp'),
(324, 118, 32, 37, 8.100, 'assets/uploads/medicaments/118.webp'),
(325, 119, 25, 23, 6.200, 'assets/uploads/medicaments/119.jpg'),
(326, 119, 28, 32, 10.000, 'assets/uploads/medicaments/119.jpg'),
(327, 119, 31, 41, 13.800, 'assets/uploads/medicaments/119.jpg'),
(328, 119, 34, 50, 17.600, 'assets/uploads/medicaments/119.jpg'),
(329, 120, 24, 27, 13.600, 'assets/uploads/medicaments/120.webp'),
(330, 120, 27, 36, 17.400, 'assets/uploads/medicaments/120.webp'),
(331, 120, 30, 45, 21.200, 'assets/uploads/medicaments/120.webp'),
(332, 120, 33, 54, 6.000, 'assets/uploads/medicaments/120.webp'),
(333, 121, 23, 31, 21.000, 'assets/uploads/medicaments/121.jpg'),
(334, 121, 26, 40, 5.800, 'assets/uploads/medicaments/121.jpg'),
(335, 121, 29, 49, 9.600, 'assets/uploads/medicaments/121.jpg'),
(336, 121, 32, 58, 13.400, 'assets/uploads/medicaments/121.jpg'),
(337, 122, 25, 44, 11.500, 'assets/uploads/medicaments/122.webp'),
(338, 122, 28, 53, 15.300, 'assets/uploads/medicaments/122.webp'),
(339, 122, 31, 17, 19.100, 'assets/uploads/medicaments/122.webp'),
(340, 122, 34, 26, 3.900, 'assets/uploads/medicaments/122.webp'),
(341, 123, 24, 48, 18.900, 'assets/uploads/medicaments/123.jpg'),
(342, 123, 27, 57, 3.700, 'assets/uploads/medicaments/123.jpg'),
(343, 123, 30, 21, 7.500, 'assets/uploads/medicaments/123.jpg'),
(344, 123, 33, 30, 11.300, 'assets/uploads/medicaments/123.jpg'),
(345, 124, 23, 52, 7.300, 'assets/uploads/medicaments/124.jpg'),
(346, 124, 26, 16, 11.100, 'assets/uploads/medicaments/124.jpg'),
(347, 124, 29, 25, 14.900, 'assets/uploads/medicaments/124.jpg'),
(348, 124, 32, 34, 18.700, 'assets/uploads/medicaments/124.jpg'),
(349, 125, 25, 20, 16.800, 'assets/uploads/medicaments/125.jpg'),
(350, 125, 28, 29, 20.600, 'assets/uploads/medicaments/125.jpg'),
(351, 125, 31, 38, 5.400, 'assets/uploads/medicaments/125.jpg'),
(352, 125, 34, 47, 9.200, 'assets/uploads/medicaments/125.jpg'),
(353, 126, 24, 24, 5.200, 'assets/uploads/medicaments/126.jpg'),
(354, 126, 27, 33, 9.000, 'assets/uploads/medicaments/126.jpg'),
(355, 126, 30, 42, 12.800, 'assets/uploads/medicaments/126.jpg'),
(356, 126, 33, 51, 16.600, 'assets/uploads/medicaments/126.jpg'),
(357, 127, 23, 28, 12.600, 'assets/uploads/medicaments/127.jpg'),
(358, 127, 26, 37, 16.400, 'assets/uploads/medicaments/127.jpg'),
(359, 127, 29, 46, 20.200, 'assets/uploads/medicaments/127.jpg'),
(360, 127, 32, 55, 5.000, 'assets/uploads/medicaments/127.jpg'),
(361, 128, 25, 41, 22.100, 'assets/uploads/medicaments/128.jpg'),
(362, 128, 28, 50, 6.900, 'assets/uploads/medicaments/128.jpg'),
(363, 128, 31, 59, 10.700, 'assets/uploads/medicaments/128.jpg'),
(364, 128, 34, 23, 14.500, 'assets/uploads/medicaments/128.jpg'),
(365, 129, 24, 45, 10.500, 'assets/uploads/medicaments/129.jpg'),
(366, 129, 27, 54, 14.300, 'assets/uploads/medicaments/129.jpg'),
(367, 129, 30, 18, 18.100, 'assets/uploads/medicaments/129.jpg'),
(368, 129, 33, 27, 21.900, 'assets/uploads/medicaments/129.jpg'),
(369, 130, 23, 49, 17.900, 'assets/uploads/medicaments/130.jpg'),
(370, 130, 26, 58, 21.700, 'assets/uploads/medicaments/130.jpg'),
(371, 130, 29, 22, 6.500, 'assets/uploads/medicaments/130.jpg'),
(372, 130, 32, 31, 10.300, 'assets/uploads/medicaments/130.jpg'),
(373, 131, 25, 17, 8.400, 'assets/uploads/medicaments/131.jpg'),
(374, 131, 28, 26, 12.200, 'assets/uploads/medicaments/131.jpg'),
(375, 131, 31, 35, 16.000, 'assets/uploads/medicaments/131.jpg'),
(376, 131, 34, 44, 19.800, 'assets/uploads/medicaments/131.jpg'),
(377, 132, 24, 21, 15.800, 'assets/uploads/medicaments/132.jpg'),
(378, 132, 27, 30, 19.600, 'assets/uploads/medicaments/132.jpg'),
(379, 132, 30, 39, 4.400, 'assets/uploads/medicaments/132.jpg'),
(380, 132, 33, 48, 8.200, 'assets/uploads/medicaments/132.jpg'),
(381, 133, 23, 25, 4.200, 'assets/uploads/medicaments/133.jpg'),
(382, 133, 26, 34, 8.000, 'assets/uploads/medicaments/133.jpg'),
(383, 133, 29, 43, 11.800, 'assets/uploads/medicaments/133.jpg'),
(384, 133, 32, 52, 15.600, 'assets/uploads/medicaments/133.jpg'),
(385, 134, 25, 38, 13.700, 'assets/uploads/medicaments/134.jpg'),
(386, 134, 28, 47, 17.500, 'assets/uploads/medicaments/134.jpg'),
(387, 134, 31, 56, 21.300, 'assets/uploads/medicaments/134.jpg'),
(388, 134, 34, 20, 6.100, 'assets/uploads/medicaments/134.jpg'),
(389, 135, 24, 42, 21.100, 'assets/uploads/medicaments/135.jpg'),
(390, 135, 27, 51, 5.900, 'assets/uploads/medicaments/135.jpg'),
(391, 135, 30, 15, 9.700, 'assets/uploads/medicaments/135.jpg'),
(392, 135, 33, 24, 13.500, 'assets/uploads/medicaments/135.jpg'),
(393, 136, 23, 46, 9.500, 'assets/uploads/medicaments/136.jpg'),
(394, 136, 26, 55, 13.300, 'assets/uploads/medicaments/136.jpg'),
(395, 136, 29, 19, 17.100, 'assets/uploads/medicaments/136.jpg'),
(396, 136, 32, 28, 20.900, 'assets/uploads/medicaments/136.jpg'),
(397, 137, 25, 59, 19.000, 'assets/uploads/medicaments/137.png'),
(398, 137, 28, 23, 3.800, 'assets/uploads/medicaments/137.png'),
(399, 137, 31, 32, 7.600, 'assets/uploads/medicaments/137.png'),
(400, 137, 34, 41, 11.400, 'assets/uploads/medicaments/137.png'),
(401, 138, 24, 18, 7.400, 'assets/uploads/medicaments/138.jpg'),
(402, 138, 27, 27, 11.200, 'assets/uploads/medicaments/138.jpg'),
(403, 138, 30, 36, 15.000, 'assets/uploads/medicaments/138.jpg'),
(404, 138, 33, 45, 18.800, 'assets/uploads/medicaments/138.jpg'),
(405, 139, 23, 22, 14.800, 'assets/uploads/medicaments/139.jpg'),
(406, 139, 26, 31, 18.600, 'assets/uploads/medicaments/139.jpg'),
(407, 139, 29, 40, 22.400, 'assets/uploads/medicaments/139.jpg'),
(408, 139, 32, 49, 7.200, 'assets/uploads/medicaments/139.jpg'),
(409, 140, 25, 35, 5.300, 'assets/uploads/medicaments/140.jpg'),
(410, 140, 28, 44, 9.100, 'assets/uploads/medicaments/140.jpg'),
(411, 140, 31, 53, 12.900, 'assets/uploads/medicaments/140.jpg'),
(412, 140, 34, 17, 16.700, 'assets/uploads/medicaments/140.jpg'),
(413, 141, 24, 39, 12.700, 'assets/uploads/medicaments/141.webp'),
(414, 141, 27, 48, 16.500, 'assets/uploads/medicaments/141.webp'),
(415, 141, 30, 57, 20.300, 'assets/uploads/medicaments/141.webp'),
(416, 141, 33, 21, 5.100, 'assets/uploads/medicaments/141.webp'),
(417, 142, 23, 43, 20.100, 'assets/uploads/medicaments/142.jpg'),
(418, 142, 26, 52, 4.900, 'assets/uploads/medicaments/142.jpg'),
(419, 142, 29, 16, 8.700, 'assets/uploads/medicaments/142.jpg'),
(420, 142, 32, 25, 12.500, 'assets/uploads/medicaments/142.jpg'),
(421, 143, 25, 56, 10.600, 'assets/uploads/medicaments/143.jpg'),
(422, 143, 28, 20, 14.400, 'assets/uploads/medicaments/143.jpg'),
(423, 143, 31, 29, 18.200, 'assets/uploads/medicaments/143.jpg'),
(424, 143, 34, 38, 22.000, 'assets/uploads/medicaments/143.jpg'),
(425, 144, 24, 15, 18.000, 'assets/uploads/medicaments/144.jpg'),
(426, 144, 27, 24, 21.800, 'assets/uploads/medicaments/144.jpg'),
(427, 144, 30, 33, 6.600, 'assets/uploads/medicaments/144.jpg'),
(428, 144, 33, 42, 10.400, 'assets/uploads/medicaments/144.jpg'),
(429, 145, 23, 19, 6.400, 'assets/uploads/medicaments/145.jpg'),
(430, 145, 26, 28, 10.200, 'assets/uploads/medicaments/145.jpg'),
(431, 145, 29, 37, 14.000, 'assets/uploads/medicaments/145.jpg'),
(432, 145, 32, 46, 17.800, 'assets/uploads/medicaments/145.jpg'),
(433, 146, 25, 32, 15.900, 'assets/uploads/medicaments/146.jpg'),
(434, 146, 28, 41, 19.700, 'assets/uploads/medicaments/146.jpg'),
(435, 146, 31, 50, 4.500, 'assets/uploads/medicaments/146.jpg'),
(436, 146, 34, 59, 8.300, 'assets/uploads/medicaments/146.jpg'),
(437, 147, 24, 36, 4.300, 'assets/uploads/medicaments/147.jpg'),
(438, 147, 27, 45, 8.100, 'assets/uploads/medicaments/147.jpg'),
(439, 147, 30, 54, 11.900, 'assets/uploads/medicaments/147.jpg'),
(440, 147, 33, 18, 15.700, 'assets/uploads/medicaments/147.jpg'),
(441, 148, 23, 40, 11.700, 'assets/uploads/medicaments/148.png'),
(442, 148, 26, 49, 15.500, 'assets/uploads/medicaments/148.png'),
(443, 148, 29, 58, 19.300, 'assets/uploads/medicaments/148.png'),
(444, 148, 32, 22, 4.100, 'assets/uploads/medicaments/148.png'),
(445, 149, 25, 53, 21.200, 'assets/uploads/medicaments/149.webp'),
(446, 149, 28, 17, 6.000, 'assets/uploads/medicaments/149.webp'),
(447, 149, 31, 26, 9.800, 'assets/uploads/medicaments/149.webp'),
(448, 149, 34, 35, 13.600, 'assets/uploads/medicaments/149.webp'),
(449, 150, 24, 57, 9.600, 'assets/uploads/medicaments/150.jpg'),
(450, 150, 27, 21, 13.400, 'assets/uploads/medicaments/150.jpg'),
(451, 150, 30, 30, 17.200, 'assets/uploads/medicaments/150.jpg'),
(452, 150, 33, 39, 21.000, 'assets/uploads/medicaments/150.jpg'),
(453, 151, 23, 16, 17.000, 'assets/uploads/medicaments/151.jpg'),
(454, 151, 26, 25, 20.800, 'assets/uploads/medicaments/151.jpg'),
(455, 151, 29, 34, 5.600, 'assets/uploads/medicaments/151.jpg'),
(456, 151, 32, 43, 9.400, 'assets/uploads/medicaments/151.jpg'),
(457, 152, 25, 29, 7.500, 'assets/uploads/medicaments/152.jpg'),
(458, 152, 28, 38, 11.300, 'assets/uploads/medicaments/152.jpg'),
(459, 152, 31, 47, 15.100, 'assets/uploads/medicaments/152.jpg'),
(460, 152, 34, 56, 18.900, 'assets/uploads/medicaments/152.jpg'),
(461, 153, 24, 33, 14.900, 'assets/uploads/medicaments/153.jpg'),
(462, 153, 27, 42, 18.700, 'assets/uploads/medicaments/153.jpg'),
(463, 153, 30, 51, 3.500, 'assets/uploads/medicaments/153.jpg'),
(464, 153, 33, 15, 7.300, 'assets/uploads/medicaments/153.jpg'),
(465, 154, 23, 37, 22.300, 'assets/uploads/medicaments/154.png'),
(466, 154, 26, 46, 7.100, 'assets/uploads/medicaments/154.png'),
(467, 154, 29, 55, 10.900, 'assets/uploads/medicaments/154.png'),
(468, 154, 32, 19, 14.700, 'assets/uploads/medicaments/154.png'),
(469, 155, 25, 50, 12.800, 'assets/uploads/medicaments/155.jpg'),
(470, 155, 28, 59, 16.600, 'assets/uploads/medicaments/155.jpg'),
(471, 155, 31, 23, 20.400, 'assets/uploads/medicaments/155.jpg'),
(472, 155, 34, 32, 5.200, 'assets/uploads/medicaments/155.jpg'),
(473, 156, 24, 54, 20.200, 'assets/uploads/medicaments/156.jpg'),
(474, 156, 27, 18, 5.000, 'assets/uploads/medicaments/156.jpg'),
(475, 156, 30, 27, 8.800, 'assets/uploads/medicaments/156.jpg'),
(476, 156, 33, 36, 12.600, 'assets/uploads/medicaments/156.jpg'),
(477, 157, 23, 58, 8.600, 'assets/uploads/medicaments/157.jpg'),
(478, 157, 26, 22, 12.400, 'assets/uploads/medicaments/157.jpg'),
(479, 157, 29, 31, 16.200, 'assets/uploads/medicaments/157.jpg'),
(480, 157, 32, 40, 20.000, 'assets/uploads/medicaments/157.jpg'),
(481, 158, 25, 26, 18.100, 'assets/uploads/medicaments/158.jpg'),
(482, 158, 28, 35, 21.900, 'assets/uploads/medicaments/158.jpg'),
(483, 158, 31, 44, 6.700, 'assets/uploads/medicaments/158.jpg'),
(484, 158, 34, 53, 10.500, 'assets/uploads/medicaments/158.jpg'),
(485, 159, 24, 30, 6.500, 'assets/uploads/medicaments/159.jpg'),
(486, 159, 27, 39, 10.300, 'assets/uploads/medicaments/159.jpg'),
(487, 159, 30, 48, 14.100, 'assets/uploads/medicaments/159.jpg'),
(488, 159, 33, 57, 17.900, 'assets/uploads/medicaments/159.jpg');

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
(1, 'Skander', 'TRABELSI', 'skander.trabelsi@esprit.tn', '$2y$10$aF1BWnPxCOSr0UDvoT5wauafcLKigMqZyJfPJgjc/gz8gEzhnTp4K', '93524523', 'assets/uploads/profils/87b6e216f4c79ef9429a3fcf46778b25.jpg', 'admin', 'actif', '2026-11-24 14:34:32', '2026-12-26 22:52:46', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(2, 'Louay', 'CHOKKI', 'louay.chokki@esprit.tn', '$2y$10$XVgMmeUQmXTW5JF3X17/3OY./CuXZqAvMOi2YsBzDFJ8JnPXtiP96', '25000111', 'assets/uploads/default-avatar.svg', 'admin', 'actif', '2026-11-24 14:35:22', '2026-12-07 15:18:26', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(3, 'Nour', 'AZZABI', 'ps4ghostps3@gmail.com', '$2y$10$8fdlejevQmZD42M5WjtBh.hqA3WE2t18.H6xUHtCyJxSBfUTfvAFi', '52111000', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-11-24 14:37:56', '2026-12-25 14:52:45', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(4, 'Khelifi', 'Abed El Malek', 'dr.khelifi.tunis@carthagesante.tn', '$2y$10$93iVOUY5MVhB49YxN52RueAHBoakhJobDsp3znAIvrmK7X2WIxEvy', '71200104', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-11-22 14:41:21', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(5, 'Rimess', 'BenROMDHANE', 'rimes.benromdhane@esprit.tn', '$2y$10$Hi9crxmqPlZyzn85KNkJwuH74Pejs7uklxJF1zm7jRdkEry18s1eS', '98010101', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-24 14:42:45', '2026-12-25 20:55:54', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(6, 'Bechir', 'BRAHMI', 'bechir.brahmi@esprit.tn', '$2y$10$KjB8AJ8hVeoPRViIBBWAdusRhjL32prvcVZ4tFyWAYqye7YTkrfgy', '92030405', 'assets/uploads/default-avatar.svg', 'patient', 'suspendu', '2026-11-24 14:44:01', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(7, 'validation1', 'validation 1', 'valid1@esprit.tn', '$2y$10$tWpJC9z2cyez7SJkjyp3L.CO2.GCL67dd7UZbEZUjDXwIjiAKx0QS', '93524523', 'assets/uploads/profils/4f50d29f5167dbf46f679e2093fe616a.jpg', 'patient', 'actif', '2026-11-24 15:39:56', '2026-12-08 14:36:00', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(8, 'Gharbi', 'Hatim', 'dr.gharbi.ennasr@carthagesante.tn', '$2y$10$jsYdajlL240L5.fyjmNP.u10o5oWw4.jT71Dn7pzV1QhCrS/mzC6C', '71200108', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-11-24 15:46:04', '2026-12-08 13:57:27', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(9, 'Skander', 'Med', 'skantrabelsi.tn@gmail.com', '$2y$10$efBfIxFUI22vNKi7kiDT/u6sroWsyGxPstjw5sfFUK.KEprZZ7.OG', '59523524', 'assets/uploads/profils/f45297445fc9a98914d3cc948fff4dac.png', 'medecin', 'actif', '2026-11-26 22:05:06', '2026-12-24 18:35:25', NULL, NULL, NULL, NULL, 1, 1, 1, 'PHP5VMC3L2BC62CJYY5IWBL7W3NNJHYE', NULL, NULL, '[\"71e45ccbf074ce1ffd01ae1cce409a8ef697b3033e40999fd719775cdd51f9c1\",\"6b18fdb283e9b72b142e6433bc87efad5009db3d0f796716860c4a629b4f7b8e\",\"4062da0ab7a736263bb299c4c604e3d7993271fcd4c1a7cf937f3a6df8e2e78c\",\"40686ff291839ed0833a1978e0bedf301bc67cb09cbd155e00f642524c91bf09\",\"eb984d258feda9f2f893ec851b12c6edeab4d8f9d95edc33824ac5a34edfc6b4\",\"3991439df9c3e20da9a0e4142108aa8b8b50b5b06ee256609cd2a94ba01de092\",\"396fc607ac43f3f96378e2bd9adc0790fd1e4009bf4663ee901be311468e4504\"]'),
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
(24, 'Ben Salah', 'Amel', 'dr.bensalah.lac@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '71200124', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(25, 'Ferchichi', 'Yassine', 'dr.ferchichi.sousse@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '73200125', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(26, 'Haddad', 'Olfa', 'dr.haddad.hammamet@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '72200126', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(27, 'ben othmen', 'lina', 'benothmenlina54@gmail.com', '$2y$10$02VP7HUsLbXKaVPp8bcF4OyJkCzKDW8RQybGVW9R2DG/EpNnWBoKm', '26548097', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-02 14:21:49', '2026-12-25 14:23:36', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(28, 'br', 'patient', 'benromdhanerimess@gmail.com', '$2y$10$47ou4TVizOw.piyeKMRFlezOxtGA7pTSqVggkPbX0BtcEVnRx6LmW', '53232987', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-01 02:03:34', '2026-12-25 20:51:02', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(29, 'ati', 'aziz', 'aziz@gmail.com', '$2y$10$Q.RGR9tY/tZNoSLuM/yohuM8WwS1GHTkPhI0/t4n.NXxflkhTigzK', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:53:17', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(30, 'ati', 'aziz', 'azizati@gmail.com', '$2y$10$G.itLK2HNwDG0HLHCZRsuOk8fm2.4CgdPZBN0crtLLzRJGdTcal1q', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:53:54', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(31, 'atiiiiii', 'azizaaaa', 'azizati15@gmail.com', '$2y$10$LrWMEv7X9Ca/ZYF1BFc/3./VKOZ5WqZ6k/72ywjaXwQgxmfGWCzQ2', '95386714', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:55:25', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(32, 'aziz', 'ati', 'azizati+1@gmail.com', '$2y$10$TeZP4c6uJTBuaiNt36iyKun8RUcpL/jIyAe.7j7TPwOZiugUj9ouO', '93524523', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-12-08 11:57:54', '2026-12-20 20:14:14', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(33, 'Kallel', 'Tarek', 'dr.kallel.beja@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '78200133', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(34, 'Ben Youssef', 'Dorra', 'dr.benyoussef.sousse@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '73200134', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(35, 'Ben Amor', 'Chokri', 'dr.benamor.tunis@carthagesante.tn', '$2y$10$kgy2cm2p1s0nDXACXoFI3OY1LlXegbIBnFpnV6DlTUoc49It5bqw2', '71200135', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-01 02:31:24', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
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
(76, 'Dridi', 'Faten', 'pharma.manouba.centre@carthagesante.tn', '$2a$12$bfjmnGQ2snzTtTCb8Y8MvuZaw8jsdfMd3W8bizB04.UnoYFaKFkPa', '71602389', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-18 13:24:02', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(77, 'Karray', 'Ahmed', 'pharma.karray.ariana2@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71714717', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(78, 'Benzina', 'Ahmed Abdelmajid', 'pharma.benzina.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71554831', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(79, 'Kesraoui', 'Souhail', 'pharma.kesraoui.menzah8@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71700595', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(80, 'Kriaa', 'Nabil', 'pharma.kriaa.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71757752', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(81, 'Faker Kaddour', 'Najoua', 'pharma.kaddour.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71818451', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(82, 'Turki', 'Ramzi', 'pharma.turki.menzah@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71230726', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(83, 'Sahnoun', 'Raouf', 'pharma.sahnoun.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71711914', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(84, 'Hannachi', 'Khadija', 'pharma.hannachi.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71230843', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(85, 'Gattoufi', 'Riadh', 'pharma.gattoufi.andalous@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '92332032', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(86, 'Feki Mnif', 'Fatma', 'pharma.feki.nuit.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '93004047', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(87, 'Guiga', 'Zoubeir', 'pharma.guiga.nuit.nkhilet@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '55480344', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(88, 'Ben Yaghlane', 'Nadhim', 'pharma.benyaghlane.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '70663644', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(89, 'Ben Abdelkrim', 'Zouhair', 'dr.benabdelkrim.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820101', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(90, 'Hanana', 'Ines', 'dr.hanana.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820102', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(91, 'Guizani', 'Rayene', 'dr.guizani.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820103', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(92, 'Barrak', 'Anas', 'dr.barrak.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820104', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(93, 'Ben Hassen Hached', 'Ines', 'dr.benhassen.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820105', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(94, 'Hicheri', 'Jihen', 'dr.hicheri.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820106', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(95, 'Mahjoub', 'Wassim', 'dr.mahjoub.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820107', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(96, 'Chamakhi', 'Ahmed Amine', 'dr.chamakhi.ennasr@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820108', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(97, 'Ben Amara', 'Imene', 'dr.benamara.menzah@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820109', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(98, 'Affes', 'Hassene', 'dr.affes.menzah@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820110', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(99, 'Taktak', 'Jamil', 'dr.taktak.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820111', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(100, 'Saadallah', 'Mariam', 'dr.saadallah.ariana@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820112', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(101, 'Sayari', 'Ali', 'dr.sayari.borjlouzir@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820113', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(102, 'Ben Amira', 'Marwa', 'dr.benamira.soukra@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820114', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(103, 'Miladi', 'Mongi', 'dr.miladi.soukra@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820115', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(104, 'Ayadi', 'Haykel', 'dr.ayadi.soukra@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820116', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(105, 'Khadraoui', 'Emna', 'dr.khadraoui.soukra@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820117', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL),
(106, 'Sdiri', 'Wafa', 'dr.sdiri.soukra@carthagesante.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '71820118', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-12-25 15:00:44', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL);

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
-- Index pour la table `historique_dossier`
--
ALTER TABLE `historique_dossier`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_dossier` (`id_dossier`),
  ADD KEY `idx_maladie` (`id_maladie`),
  ADD KEY `idx_date` (`date_action`),
  ADD KEY `fk_historique_medecin` (`id_medecin`);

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
  MODIFY `id_dossier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `historique_dossier`
--
ALTER TABLE `historique_dossier`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_inscription` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `maladie`
--
ALTER TABLE `maladie`
  MODIFY `id_maladie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT pour la table `medicaments`
--
ALTER TABLE `medicaments`
  MODIFY `id_medicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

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
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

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
  MODIFY `id_rendez_vous` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=544;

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
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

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
-- Contraintes pour la table `historique_dossier`
--
ALTER TABLE `historique_dossier`
  ADD CONSTRAINT `fk_historique_medecin` FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id_medecin`);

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
