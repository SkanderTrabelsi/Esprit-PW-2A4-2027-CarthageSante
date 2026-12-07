-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 07 déc. 2026 à 21:30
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
-- Base de données : `carthage_santee`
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
(2, 2, 'moderateur');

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
(11, 'ùdzdzdd', 'dz,dkz,dz');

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
(2, 5, 3, '2026-12-06 17:35:02');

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
(2, 9, 5, 'photo', 'Views/assets/uploads/documentsdoc_03ea0775fbb1d0ed.png', '2026-12-06 17:28:53');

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
(3, 4, '2026-11-28', 'diabéte type 1', 'Aucune allergie connue', 'AB+', 'Grippe, tétanos, hépatite B', 85.00, 190.00, '11/22', 1.10, 84);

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
(13, 3, 'Grippe saisonnière', 'mal au gorge', '2026-12-10', 'chronique');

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
(3, 9, 'Ortho', '010203040506070809', 'dele3', 'sokra', 80.16500000, 100.25000000, 'Lun-Dim', 0, 1);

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
(58, 11, 'degdtegetdte', 'edededed', 'efefefefef');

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
(8, 2, 9, 'ok waw', '2026-12-06 17:35:35', 0);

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
(1, 2, '2026-12-01', 'Angine aiguë d\'allure bactérienne avec fièvre modérée (38,5 °C) et odynophagie', 'Amoxicilline 1 g : 1 comprimé matin et soir pendant 6 jours.\r\n\r\nParacétamol 1000 mg : 1 comprimé toutes les 6 heures en cas de douleur ou de fièvre (maximum 4 g par jour).\r\n\r\nCollutoire antiseptique / anesthésique local : 2 pulvérisations au fond de la gorge 3 fois par jour pendant 5 jours.', 'Bilan demandé (facultatif) : Numération Formule Sanguine (NFS) et dosage de la CRP si persistance de la fièvre au-delà de 72 heures.');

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
(1, 3, 'Nour\'s', '98765432100', 'nahj el banane', 'Ariana', 80.12345600, 150.15148000, 'Lun-Ven', 'jour', 1),
(2, 10, 'testtest', '020508090603', 'Rue Hassen Ben Thabet, El Menzah 6', 'Gouvernorat Ariana', 36.85103100, 10.15913200, '(Lun / Jeu , 08:00 / 18:30)', 'jour', 0);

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
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id_rendez_vous`, `id_patient`, `id_medecin`, `date_rendez_vous`, `statut`, `type_rendez_vous`, `description_symptomes`, `duree_symptomes`, `niveau_urgence`, `date_creation`) VALUES
(1, 11, 4, '2026-12-02 12:41:00', 'annule', 'cabinet', 'fatigue et fievre', NULL, 'moyen', '2026-12-01 12:42:04'),
(2, 11, 28, '2026-12-03 13:50:00', 'termine', 'cabinet', 'douleur , fièvre , fatigue', '1 JOUR', 'faible', '2026-12-01 13:51:20'),
(3, 11, 28, '2026-12-01 15:49:00', 'annule', 'cabinet', 'douleur fatigue fiévre', '3 jrs', 'eleve', '2026-12-01 14:50:00'),
(5, 11, 28, '2026-12-10 18:34:00', 'en_attente', 'en_ligne', 'fatigue , douleur , allergie', '3 jours', 'eleve', '2026-12-01 18:34:59'),
(6, 11, 28, '2026-12-26 18:36:00', 'en_attente', 'en_ligne', 'douleur fièvre hypotension', '3 jrs', 'moyen', '2026-12-01 18:37:46'),
(7, 11, 28, '2026-12-11 19:09:00', 'confirme', 'en_ligne', 'douleurrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', '2 JRS', 'moyen', '2026-12-01 19:09:31'),
(8, 11, 29, '2026-12-03 14:26:00', 'en_attente', 'cabinet', 'Rougeurs (érythème) : Des plaques rouges vives, étendues et bien délimitées sur le bas du visage (joues, pourtour de la bouche, menton et ailes du nez).\r\n\r\nDesquamation et croûtes : La surface des plaques est sèche, squameuse (petites peaux qui pèlent) et présente par endroits de fines croûtes légèrement jaunâtres, notamment près des plis du nez et sur le menton.\r\n\r\nTexture irrégulière : La peau paraît irritée, rugueuse et légèrement gonflée au niveau des zones touchées, contrastant avec la peau saine autour.', '3 mois', 'eleve', '2026-12-02 14:39:21'),
(9, 5, 3, '2026-12-10 08:00:00', 'confirme', 'cabinet', 'test de rendv', NULL, 'faible', '2026-12-06 17:17:43');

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
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(11, 47, 1, 22, 4.120, 'assets/uploads/medicaments/4e6a1778e262153cc5de11ea059c1327.png');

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
  `a2f_code_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe_hash`, `telephone`, `photo_profil_url`, `role`, `statut`, `date_creation`, `derniere_connexion`, `token_souvenir`, `token_expiration`, `token_reset`, `reset_expiration`, `a2f_actif`, `a2f_email`, `a2f_totp`, `a2f_secret`, `a2f_code_hash`, `a2f_code_expiration`) VALUES
(1, 'Skander', 'TRABELSI', 'skander.trabelsi@esprit.tn', '$2y$10$aF1BWnPxCOSr0UDvoT5wauafcLKigMqZyJfPJgjc/gz8gEzhnTp4K', '93524523', 'assets/uploads/profils/87b6e216f4c79ef9429a3fcf46778b25.jpg', 'admin', 'actif', '2026-11-24 14:34:32', '2026-12-06 16:50:52', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(2, 'Louay', 'CHOKKI', 'louay.chokki@esprit.tn', '$2y$10$XVgMmeUQmXTW5JF3X17/3OY./CuXZqAvMOi2YsBzDFJ8JnPXtiP96', '25000111', 'assets/uploads/default-avatar.svg', 'admin', 'actif', '2026-11-24 14:35:22', '2026-12-06 17:10:01', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(3, 'Nour', 'AZZABI', 'nour.azzabi@esprit.tn', '$2y$10$8fdlejevQmZD42M5WjtBh.hqA3WE2t18.H6xUHtCyJxSBfUTfvAFi', '52111000', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-11-24 14:37:56', '2026-12-06 17:10:18', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(4, 'Abed El Malek', 'TRABELSI', 'trabelsi.malek@esprit.tn', '$2y$10$93iVOUY5MVhB49YxN52RueAHBoakhJobDsp3znAIvrmK7X2WIxEvy', '58000111', 'assets/uploads/default-avatar.svg', 'medecin', 'en_attente', '2026-11-22 14:41:21', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(5, 'Rimess', 'BenROMDHANE', 'rimes.benromdhane@esprit.tn', '$2y$10$Hi9crxmqPlZyzn85KNkJwuH74Pejs7uklxJF1zm7jRdkEry18s1eS', '98010101', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-24 14:42:45', '2026-12-06 17:23:22', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(6, 'Bechir', 'BRAHMI', 'bechir.brahmi@esprit.tn', '$2y$10$KjB8AJ8hVeoPRViIBBWAdusRhjL32prvcVZ4tFyWAYqye7YTkrfgy', '92030405', 'assets/uploads/default-avatar.svg', 'patient', 'suspendu', '2026-11-24 14:44:01', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(7, 'validation1', 'validation 1', 'valid1@esprit.tn', '$2y$10$tWpJC9z2cyez7SJkjyp3L.CO2.GCL67dd7UZbEZUjDXwIjiAKx0QS', '93524523', 'assets/uploads/profils/4f50d29f5167dbf46f679e2093fe616a.jpg', 'patient', 'actif', '2026-11-24 15:39:56', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(8, 'validation', 'medecin', 'validmed@esprit.tn', '$2y$10$jsYdajlL240L5.fyjmNP.u10o5oWw4.jT71Dn7pzV1QhCrS/mzC6C', '92345678', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-11-24 15:46:04', '2026-11-28 21:22:58', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(9, 'Skander', 'Med', 'skantrabelsi.tn@gmail.com', '$2y$10$efBfIxFUI22vNKi7kiDT/u6sroWsyGxPstjw5sfFUK.KEprZZ7.OG', '59523524', 'assets/uploads/profils/f45297445fc9a98914d3cc948fff4dac.png', 'medecin', 'actif', '2026-11-26 22:05:06', '2026-12-06 17:35:26', NULL, NULL, NULL, NULL, 1, 1, 1, 'PHP5VMC3L2BC62CJYY5IWBL7W3NNJHYE', NULL, NULL),
(10, 'test', 'horaire', 'testhor@gmail.com', '$2y$10$Jh9hk3HcEl8w6YJOndaJKe/bMZOska.8IbEaRFWpTcg39qBiKkS7m', '52365564', 'assets/uploads/default-avatar.svg', 'pharmacie', 'en_attente', '2026-11-28 14:53:13', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL);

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
-- Index pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD PRIMARY KEY (`id_historique`),
  ADD KEY `idx_historique_urgence` (`id_alerte`);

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
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id_rendez_vous`),
  ADD KEY `idx_date` (`date_rendez_vous`),
  ADD KEY `fk_rdv_patient` (`id_patient`),
  ADD KEY `fk_rdv_medecin` (`id_medecin`);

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
  MODIFY `id_alerte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categories_medicament`
--
ALTER TABLE `categories_medicament`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `consultations_en_ligne`
--
ALTER TABLE `consultations_en_ligne`
  MODIFY `id_consultation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id_conversation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id_document` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `dossier`
--
ALTER TABLE `dossier`
  MODIFY `id_dossier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `equipements_urgence`
--
ALTER TABLE `equipements_urgence`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `maladie`
--
ALTER TABLE `maladie`
  MODIFY `id_maladie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `medicaments`
--
ALTER TABLE `medicaments`
  MODIFY `id_medicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `ordonnances`
--
ALTER TABLE `ordonnances`
  MODIFY `id_ordonnance` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id_rendez_vous` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
-- Contraintes pour la table `historique_urgences`
--
ALTER TABLE `historique_urgences`
  ADD CONSTRAINT `fk_historique_urgence_alerte_migration` FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`) ON DELETE CASCADE;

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
-- Contraintes pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD CONSTRAINT `fk_pharmacie_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
