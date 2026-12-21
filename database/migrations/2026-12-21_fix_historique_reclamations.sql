-- Migration Carthage Santé : correction de l'identifiant de l'historique des réclamations
-- À exécuter UNE SEULE FOIS dans phpMyAdmin sur la base carthagesante.
-- La colonne est déjà clé primaire dans le schéma du projet.
ALTER TABLE historique_reclamations
  MODIFY id_historique INT(11) NOT NULL AUTO_INCREMENT;
