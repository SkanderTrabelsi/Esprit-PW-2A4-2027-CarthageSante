-- À exécuter une seule fois dans la base carthage_sante si la colonne est absente.
-- Permet d'identifier l'administrateur qui répond à une réclamation.
ALTER TABLE `reponses`
  ADD COLUMN `id_utilisateur` INT(11) NULL AFTER `id_reclamation`;

CREATE INDEX `idx_reponses_utilisateur` ON `reponses` (`id_utilisateur`);
