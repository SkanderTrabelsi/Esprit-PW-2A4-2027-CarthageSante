-- ============================================================
-- Module Don de sang : QR code + emails (confirmation / rappel)
-- A importer dans la base `carthage_sante` (table inscriptions_don deja creee)
-- ============================================================

ALTER TABLE `inscriptions_don`
  ADD COLUMN `token_qr` CHAR(32) NULL DEFAULT NULL AFTER `statut`,
  ADD COLUMN `date_confirmation` DATETIME NULL DEFAULT NULL AFTER `token_qr`,
  ADD COLUMN `rappel_envoye` TINYINT(1) NOT NULL DEFAULT 0 AFTER `date_confirmation`,
  ADD UNIQUE KEY `uq_token_qr` (`token_qr`);

-- inscriptions deja confirmees / effectuees avant cette migration : on leur donne un jeton
UPDATE `inscriptions_don`
SET `token_qr` = MD5(CONCAT(id_inscription, UUID(), RAND())),
    `date_confirmation` = `date_inscription`
WHERE `statut` IN ('confirmee', 'effectuee') AND `token_qr` IS NULL;
