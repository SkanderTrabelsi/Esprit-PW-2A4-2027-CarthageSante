-- ============================================================
-- Carthage Santé – Module DON DE SANG (Abed El Malek TRABELSI)
-- Tables : campagnes_don, inscriptions_don
-- À importer dans la base `carthage_sante` (après la V4 des utilisateurs)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Table `campagnes_don`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `campagnes_don` (
  `id_campagne`   int(11)       NOT NULL AUTO_INCREMENT,
  `titre`         varchar(150)  NOT NULL,
  `ville`         varchar(100)  NOT NULL,
  `lieu`          varchar(255)  NOT NULL,
  `date_campagne` date          NOT NULL,
  `heure_debut`   time          NOT NULL,
  `heure_fin`     time          NOT NULL,
  `description`   text          DEFAULT NULL,
  `organisateur`  varchar(150)  NOT NULL,
  `nb_places`     int(11)       NOT NULL DEFAULT 0,
  `statut`        enum('prevue','en_cours','terminee','annulee') NOT NULL DEFAULT 'prevue',
  PRIMARY KEY (`id_campagne`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table `inscriptions_don`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inscriptions_don` (
  `id_inscription`    int(11)      NOT NULL AUTO_INCREMENT,
  `id_campagne`       int(11)      NOT NULL,
  `id_utilisateur`    int(11)      NOT NULL,
  `type_don`          varchar(50)  NOT NULL,
  `nature_don`        varchar(50)  NOT NULL,
  `date_rdv`          date         NOT NULL,
  `heure_rdv`         time         NOT NULL,
  `deja_donne`        tinyint(1)   NOT NULL DEFAULT 0,
  `date_dernier_don`  date         DEFAULT NULL,
  `lieu_dernier_don`  varchar(255) DEFAULT NULL,
  `statut`            enum('en_attente','confirmee','annulee','effectuee') NOT NULL DEFAULT 'en_attente',
  `date_inscription`  datetime     NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_inscription`),
  KEY `id_campagne` (`id_campagne`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `fk_inscription_campagne`
    FOREIGN KEY (`id_campagne`) REFERENCES `campagnes_don` (`id_campagne`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inscription_utilisateur`
    FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Données de test (facultatif)
-- --------------------------------------------------------
INSERT INTO `campagnes_don`
  (`titre`, `ville`, `lieu`, `date_campagne`, `heure_debut`, `heure_fin`, `description`, `organisateur`, `nb_places`, `statut`) VALUES
('Collecte de sang – Esprit',  'Ariana', 'Pôle Technologique, 2 Rue André Ampère', '2026-12-15', '09:00:00', '16:00:00', 'Grande collecte organisée au campus.', 'Centre National de Transfusion Sanguine', 80, 'prevue'),
('Don de sang – Centre ville', 'Tunis',  'Place du 14 Janvier',                    '2026-12-20', '08:30:00', '14:00:00', 'Collecte ouverte à tous les donneurs.',  'Croissant-Rouge Tunisien',               60, 'prevue');
