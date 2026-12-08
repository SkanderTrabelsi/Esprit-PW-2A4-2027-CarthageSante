-- Module Réclamations Carthage Santé
-- À importer une seule fois dans phpMyAdmin, base : carthage_sante.
-- Les tables sont créées si elles n'existent pas déjà.

CREATE TABLE IF NOT EXISTS `reclamations` (
  `id_reclamation` INT(11) NOT NULL AUTO_INCREMENT,
  `id_utilisateur` INT(11) NOT NULL,
  `sujet` VARCHAR(150) NOT NULL,
  `categorie` VARCHAR(50) NOT NULL DEFAULT 'autre',
  `description` TEXT NOT NULL,
  `statut` ENUM('nouvelle','en_cours','resolue','rejetee') NOT NULL DEFAULT 'nouvelle',
  `date_reclamation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reclamation`),
  KEY `idx_reclamations_utilisateur` (`id_utilisateur`),
  KEY `idx_reclamations_statut_date` (`statut`, `date_reclamation`),
  CONSTRAINT `fk_reclamations_utilisateur`
    FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `historique_reclamations` (
  `id_historique` INT(11) NOT NULL AUTO_INCREMENT,
  `id_reclamation` INT(11) NOT NULL,
  `statut` ENUM('nouvelle','en_cours','resolue','rejetee') NOT NULL,
  `message` VARCHAR(500) NOT NULL,
  `date_changement` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_historique`),
  KEY `idx_historique_reclamation_date` (`id_reclamation`, `date_changement`),
  CONSTRAINT `fk_historique_reclamation`
    FOREIGN KEY (`id_reclamation`) REFERENCES `reclamations` (`id_reclamation`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `reponses` (
  `id_reponse` INT(11) NOT NULL AUTO_INCREMENT,
  `id_reclamation` INT(11) NOT NULL,
  `id_utilisateur` INT(11) NOT NULL,
  `message` TEXT NOT NULL,
  `date_reponse` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reponse`),
  KEY `idx_reponses_reclamation_date` (`id_reclamation`, `date_reponse`),
  KEY `idx_reponses_utilisateur` (`id_utilisateur`),
  CONSTRAINT `fk_reponses_reclamation`
    FOREIGN KEY (`id_reclamation`) REFERENCES `reclamations` (`id_reclamation`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_reponses_utilisateur`
    FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
