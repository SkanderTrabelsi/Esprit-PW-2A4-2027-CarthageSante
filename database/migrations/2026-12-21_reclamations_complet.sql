-- Carthage Santé — schéma complet du module Réclamations
-- À exécuter sur la base sélectionnée dans .env (après import du schéma principal).
-- CREATE TABLE IF NOT EXISTS évite de remplacer les tables déjà présentes.

CREATE TABLE IF NOT EXISTS historique_reclamations (
    id_historique INT NOT NULL AUTO_INCREMENT,
    id_reclamation INT NOT NULL,
    statut ENUM('nouvelle','en_cours','resolue','rejetee') NOT NULL,
    message VARCHAR(500) NOT NULL,
    date_changement DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_historique),
    KEY idx_historique_reclamation_date (id_reclamation, date_changement),
    CONSTRAINT fk_historique_reclamation_module
        FOREIGN KEY (id_reclamation) REFERENCES reclamations(id_reclamation)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reponses (
    id_reponse INT NOT NULL AUTO_INCREMENT,
    id_reclamation INT NOT NULL,
    id_utilisateur INT DEFAULT NULL COMMENT 'Identifiant utilisateur de l administrateur auteur',
    id_admin INT DEFAULT NULL COMMENT 'Champ historique conservé pour compatibilité',
    message TEXT NOT NULL,
    date_reponse DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_reponse),
    KEY idx_reponses_reclamation_date (id_reclamation, date_reponse),
    KEY idx_reponses_utilisateur (id_utilisateur),
    CONSTRAINT fk_reponses_reclamation_module
        FOREIGN KEY (id_reclamation) REFERENCES reclamations(id_reclamation)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reponses_utilisateur_module
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
