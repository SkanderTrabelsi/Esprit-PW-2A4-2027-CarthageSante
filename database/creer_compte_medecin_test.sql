-- Compte médecin de test Carthage Santé
-- À exécuter dans phpMyAdmin sur la base carthage_sante.
-- Prérequis : importer les tables du projet et la migration_notifications_suivi_affectations.sql.

START TRANSACTION;

-- Création du compte ou réinitialisation du compte de test s'il existe déjà.
INSERT INTO utilisateurs
    (nom, prenom, email, mot_de_passe_hash, telephone, photo_profil_url, role, statut)
VALUES
    (
        'Test',
        'Medecin',
        'medecin.test@carthagesante.tn',
        '$2y$12$vV.Gafzs8Yh0Tr4.U2VMWudvf35MTGfKdErxp5Ma9ZQGqSLb41Q.G',
        '20123456',
        'assets/uploads/default-avatar.svg',
        'medecin',
        'actif'
    )
ON DUPLICATE KEY UPDATE
    id_utilisateur = LAST_INSERT_ID(id_utilisateur),
    nom = VALUES(nom),
    prenom = VALUES(prenom),
    mot_de_passe_hash = VALUES(mot_de_passe_hash),
    telephone = VALUES(telephone),
    role = 'medecin',
    statut = 'actif';

SET @id_medecin_user = LAST_INSERT_ID();

-- Création du profil médecin s'il n'existe pas encore.
INSERT INTO medecins
    (id_utilisateur, specialite, num_ordre_medecin, adresse_cabinet,
     ville, latitude, longitude, horaires_travail, teleconsultation_active, disponible)
SELECT
    @id_medecin_user,
    'generaliste',
    'TEST20261205',
    'Cabinet de test Carthage Santé',
    'Tunis',
    NULL,
    NULL,
    'Lundi - Vendredi, 08:00 - 17:00',
    0,
    1
WHERE NOT EXISTS (
    SELECT 1 FROM medecins WHERE id_utilisateur = @id_medecin_user
);

-- Le médecin est actif et disponible pour recevoir des urgences de test.
UPDATE medecins
SET disponible = 1
WHERE id_utilisateur = @id_medecin_user;

COMMIT;

-- Vérification du compte créé.
SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.role, u.statut,
       m.id_medecin, m.specialite, m.num_ordre_medecin, m.disponible
FROM utilisateurs u
JOIN medecins m ON m.id_utilisateur = u.id_utilisateur
WHERE u.email = 'medecin.test@carthagesante.tn';
