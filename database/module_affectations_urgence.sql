-- Correctif du module Urgences / Affectations
-- À importer dans phpMyAdmin après avoir sélectionné la base carthage_sante.
-- Cette table est utilisée par UrgenceController.php et l'espace médecin.

CREATE TABLE IF NOT EXISTS `affectations_urgence` (
  `id_affectation` INT(11) NOT NULL AUTO_INCREMENT,
  `id_alerte` INT(11) NOT NULL,
  `id_medecin` INT(11) NOT NULL,
  `statut` ENUM('affectee','terminee') NOT NULL DEFAULT 'affectee',
  `date_affectation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_affectation`),
  UNIQUE KEY `uq_affectation_alerte` (`id_alerte`),
  KEY `idx_affectation_medecin_statut` (`id_medecin`, `statut`),
  CONSTRAINT `fk_affectation_alerte`
    FOREIGN KEY (`id_alerte`) REFERENCES `alertes_urgence` (`id_alerte`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_affectation_medecin`
    FOREIGN KEY (`id_medecin`) REFERENCES `medecins` (`id_medecin`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
