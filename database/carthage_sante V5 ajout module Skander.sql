-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 05 déc. 2026 à 15:41
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `phpmyadmin`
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

--
-- Déchargement des données de la table `medecins`
--

INSERT INTO `medecins` (`id_medecin`, `id_utilisateur`, `specialite`, `num_ordre_medecin`, `adresse_cabinet`, `ville`, `latitude`, `longitude`, `horaires_travail`, `teleconsultation_active`) VALUES
(1, 4, 'Gencolog', '02135488415', 'nahj el madalina', 'Tunis', 20.12000000, 100.23546000, 'Lun-Mer', 0),
(2, 8, 'generaliste', '0125445', 'Ariana, Ennaser', 'Ariana', 80.12345600, 100.23546000, 'Lun-Ven', 1),
(3, 9, 'Ortho', '010203040506070809', 'dele3', 'sokra', 80.16500000, 100.25000000, 'Lun-Dim', 0);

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
-- Structure de la table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Structure de la table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Structure de la table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

--
-- Déchargement des données de la table `pma__designer_settings`
--

INSERT INTO `pma__designer_settings` (`username`, `settings_data`) VALUES
('root', '{\"relation_lines\":\"true\",\"snap_to_grid\":\"off\",\"angular_direct\":\"direct\"}');

-- --------------------------------------------------------

--
-- Structure de la table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Structure de la table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Structure de la table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Structure de la table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Déchargement des données de la table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"phpmyadmin\",\"table\":\"reactions_reponse\"},{\"db\":\"phpmyadmin\",\"table\":\"medecins\"},{\"db\":\"test\",\"table\":\"personne\"},{\"db\":\"test\",\"table\":\"voiture\"},{\"db\":\"test2\",\"table\":\"personne\"},{\"db\":\"personne\",\"table\":\"personne\"}]');

-- --------------------------------------------------------

--
-- Structure de la table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Structure de la table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

--
-- Déchargement des données de la table `pma__table_info`
--

INSERT INTO `pma__table_info` (`db_name`, `table_name`, `display_field`) VALUES
('test', 'personne', 'nom');

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Structure de la table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Déchargement des données de la table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2026-12-05 14:39:55', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"fr\"}');

-- --------------------------------------------------------

--
-- Structure de la table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Structure de la table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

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
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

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
(1, 'Skander', 'TRABELSI', 'skander.trabelsi@esprit.tn', '$2y$10$aF1BWnPxCOSr0UDvoT5wauafcLKigMqZyJfPJgjc/gz8gEzhnTp4K', '93524523', 'assets/uploads/profils/87b6e216f4c79ef9429a3fcf46778b25.jpg', 'admin', 'actif', '2026-11-24 14:34:32', '2026-11-30 23:34:12', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(2, 'Louay', 'CHOKKI', 'louay.chokki@esprit.tn', '$2y$10$XVgMmeUQmXTW5JF3X17/3OY./CuXZqAvMOi2YsBzDFJ8JnPXtiP96', '25000111', 'assets/uploads/default-avatar.svg', 'admin', 'actif', '2026-11-24 14:35:22', '2026-11-28 21:20:29', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(3, 'Nour', 'AZZABI', 'nour.azzabi@esprit.tn', '$2y$10$8fdlejevQmZD42M5WjtBh.hqA3WE2t18.H6xUHtCyJxSBfUTfvAFi', '52111000', 'assets/uploads/default-avatar.svg', 'pharmacie', 'actif', '2026-11-24 14:37:56', '2026-11-30 23:55:34', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(4, 'Abed El Malek', 'TRABELSI', 'trabelsi.malek@esprit.tn', '$2y$10$93iVOUY5MVhB49YxN52RueAHBoakhJobDsp3znAIvrmK7X2WIxEvy', '58000111', 'assets/uploads/default-avatar.svg', 'medecin', 'en_attente', '2026-11-22 14:41:21', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(5, 'Rimess', 'BenROMDHANE', 'rimes.benromdhane@esprit.tn', '$2y$10$Hi9crxmqPlZyzn85KNkJwuH74Pejs7uklxJF1zm7jRdkEry18s1eS', '98010101', 'assets/uploads/default-avatar.svg', 'patient', 'actif', '2026-11-24 14:42:45', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(6, 'Bechir', 'BRAHMI', 'bechir.brahmi@esprit.tn', '$2y$10$KjB8AJ8hVeoPRViIBBWAdusRhjL32prvcVZ4tFyWAYqye7YTkrfgy', '92030405', 'assets/uploads/default-avatar.svg', 'patient', 'suspendu', '2026-11-24 14:44:01', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(7, 'validation1', 'validation 1', 'valid1@esprit.tn', '$2y$10$tWpJC9z2cyez7SJkjyp3L.CO2.GCL67dd7UZbEZUjDXwIjiAKx0QS', '93524523', 'assets/uploads/profils/4f50d29f5167dbf46f679e2093fe616a.jpg', 'patient', 'actif', '2026-11-24 15:39:56', NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(8, 'validation', 'medecin', 'validmed@esprit.tn', '$2y$10$jsYdajlL240L5.fyjmNP.u10o5oWw4.jT71Dn7pzV1QhCrS/mzC6C', '92345678', 'assets/uploads/default-avatar.svg', 'medecin', 'actif', '2026-11-24 15:46:04', '2026-11-28 21:22:58', NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL),
(9, 'Skander', 'Med', 'skantrabelsi.tn@gmail.com', '$2y$10$efBfIxFUI22vNKi7kiDT/u6sroWsyGxPstjw5sfFUK.KEprZZ7.OG', '59523524', 'assets/uploads/profils/f45297445fc9a98914d3cc948fff4dac.png', 'medecin', 'actif', '2026-11-26 22:05:06', '2026-11-28 22:18:53', NULL, NULL, NULL, NULL, 1, 1, 1, 'PHP5VMC3L2BC62CJYY5IWBL7W3NNJHYE', NULL, NULL),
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
-- Index pour la table `categories_medicament`
--
ALTER TABLE `categories_medicament`
  ADD PRIMARY KEY (`id_categorie`),
  ADD UNIQUE KEY `uq_categorie_nom` (`nom`);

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
-- Index pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`id_pharmacie`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`),
  ADD UNIQUE KEY `num_autorisation` (`num_autorisation`);

--
-- Index pour la table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Index pour la table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Index pour la table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Index pour la table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Index pour la table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Index pour la table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Index pour la table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Index pour la table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Index pour la table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Index pour la table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Index pour la table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Index pour la table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Index pour la table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Index pour la table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- Index pour la table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id_post`),
  ADD KEY `idx_posts_utilisateur` (`id_utilisateur`);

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
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `categories_medicament`
--
ALTER TABLE `categories_medicament`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `medicaments`
--
ALTER TABLE `medicaments`
  MODIFY `id_medicament` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `posts`
--
ALTER TABLE `posts`
  MODIFY `id_post` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reactions_post`
--
ALTER TABLE `reactions_post`
  MODIFY `id_reaction_post` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reactions_reponse`
--
ALTER TABLE `reactions_reponse`
  MODIFY `id_reaction_reponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reponses_post`
--
ALTER TABLE `reponses_post`
  MODIFY `id_reponse_post` int(11) NOT NULL AUTO_INCREMENT;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
