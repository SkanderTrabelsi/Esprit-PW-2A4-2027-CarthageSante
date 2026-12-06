-- Création d'un compte administrateur de test.
-- À exécuter dans phpMyAdmin APRÈS avoir importé la base Carthage Santé.
-- Le script ne crée pas de doublon si l'adresse existe déjà.

INSERT INTO utilisateurs
(nom, prenom, email, mot_de_passe_hash, telephone, role, statut)
SELECT
    'Admin', 'Carthage', 'admin@carthage.tn',
    '$2y$12$MKcYQ0DFZXGLxriA0XTHteAFrRgc8N69gInei1ELEtH.qSX9fFKBe',
    '22123456', 'admin', 'actif'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM utilisateurs
    WHERE email = 'admin@carthage.tn'
);

INSERT INTO admin (id_utilisateur, niveau_acces)
SELECT id_utilisateur, 'super'
FROM utilisateurs
WHERE email = 'admin@carthage.tn'
  AND role = 'admin'
  AND NOT EXISTS (
      SELECT 1 FROM admin
      WHERE admin.id_utilisateur = utilisateurs.id_utilisateur
  );
