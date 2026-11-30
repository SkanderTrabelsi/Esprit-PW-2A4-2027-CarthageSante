-- ================================================================
-- MES MODULES : URGENCES / ÉQUIPEMENTS / RÉCLAMATIONS / RÉPONSES
-- Fichier SQL dédié aux fonctionnalités développées dans ce projet.
-- ================================================================
-- Migration des modules Urgences, Équipements et Réclamations
-- À exécuter une seule fois dans la base carthage_sante après les tables utilisateurs.
-- Compatible avec la structure SQL fournie (MariaDB / MySQL).

CREATE TABLE IF NOT EXISTS alertes_urgence (
  id_alerte INT NOT NULL AUTO_INCREMENT,
  id_utilisateur INT NOT NULL,
  titre VARCHAR(150) NOT NULL,
  type_urgence ENUM('don_sang','medicale','materiel','autre') NOT NULL,
  description TEXT NOT NULL,
  localisation VARCHAR(255) NOT NULL,
  niveau_priorite ENUM('faible','moyenne','elevee','critique') DEFAULT 'moyenne',
  statut ENUM('en_attente','en_cours','traitee','annulee') DEFAULT 'en_attente',
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_alerte),
  KEY idx_alerte_user (id_utilisateur),
  KEY idx_alerte_statut (statut),
  CONSTRAINT fk_alerte_utilisateur FOREIGN KEY (id_utilisateur)
    REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS equipements_urgence (
  id_equipement INT NOT NULL AUTO_INCREMENT,
  id_alerte INT NOT NULL,
  type_besoin ENUM('sang','materiel_medical','medicament','autre') NOT NULL,
  nom_equipement VARCHAR(150) NOT NULL,
  groupe_sanguin ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') DEFAULT NULL,
  quantite INT NOT NULL DEFAULT 1,
  description TEXT DEFAULT NULL,
  statut ENUM('disponible','recherche','satisfait') DEFAULT 'recherche',
  PRIMARY KEY (id_equipement),
  KEY idx_equipement_alerte (id_alerte),
  CONSTRAINT fk_equipement_alerte FOREIGN KEY (id_alerte)
    REFERENCES alertes_urgence(id_alerte) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS reclamations (
  id_reclamation INT NOT NULL AUTO_INCREMENT,
  id_utilisateur INT NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  categorie ENUM('service','technique','medecin','pharmacie','autre') DEFAULT 'autre',
  description TEXT NOT NULL,
  statut ENUM('nouvelle','en_cours','resolue','rejetee') DEFAULT 'nouvelle',
  date_reclamation DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reclamation),
  KEY idx_reclamation_user (id_utilisateur),
  KEY idx_reclamation_statut (statut),
  CONSTRAINT fk_reclamation_utilisateur FOREIGN KEY (id_utilisateur)
    REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS reponses (
  id_reponse INT NOT NULL AUTO_INCREMENT,
  id_reclamation INT NOT NULL,
  id_utilisateur INT NOT NULL,
  message TEXT NOT NULL,
  date_reponse DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reponse),
  KEY idx_reponse_reclamation (id_reclamation),
  KEY idx_reponse_utilisateur (id_utilisateur),
  CONSTRAINT fk_reponse_reclamation FOREIGN KEY (id_reclamation)
    REFERENCES reclamations(id_reclamation) ON DELETE CASCADE,
  CONSTRAINT fk_reponse_utilisateur FOREIGN KEY (id_utilisateur)
    REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
