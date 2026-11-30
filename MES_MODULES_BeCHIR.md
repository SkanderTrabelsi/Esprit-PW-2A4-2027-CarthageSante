# Carthage Santé — Modules Urgences, Équipements et Réclamations

## Architecture MVC

### Models (accès aux données SQL)
- `Models/UrgenceModel.php` : création, lecture et mise à jour des alertes d'urgence.
- `Models/EquipementModel.php` : besoins en sang, matériel médical et médicaments.
- `Models/ReclamationModel.php` : création, consultation et statut des réclamations.
- `Models/ReponseModel.php` : enregistrement et consultation des réponses administratives.

### Controllers (traitement et coordination)
- `Controllers/front/urgences/UrgenceController.php`
- `Controllers/front/reclamations/ReclamationController.php`

Les contrôleurs appellent les Models. Les requêtes SQL ne sont donc plus écrites dans les contrôleurs.

### Views (interface utilisateur)
- `Views/front/alertes.php` : dépôt et suivi des alertes.
- `Views/front/equipements.php` : déclaration et suivi des besoins.
- `Views/front/reclamations.php` : dépôt des réclamations et lecture des réponses.
- `Views/back/alertes.php` : administration des alertes et équipements.
- `Views/back/reclamations.php` : traitement des réclamations et réponse par les administrateurs.

## Base de données
Importer/exécuter `database/module_urgences_reclamations.sql` dans la base `carthage_sante` après la création de la table `utilisateurs`.
Tables utilisées : `alertes_urgence`, `equipements_urgence`, `reclamations`, `reponses`.

## Installation et test avec XAMPP
1. Extraire le dossier `CarthageSante-Main` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL depuis XAMPP.
3. Vérifier les paramètres de connexion dans `db.php` ou `.env`.
4. Importer le SQL du module dans phpMyAdmin.
5. Ouvrir `http://localhost/CarthageSante-Main/`.
6. Se connecter comme utilisateur pour tester alertes, équipements et réclamations.
7. Se connecter avec un compte dont `role` vaut `admin` pour tester la gestion des alertes, des équipements et les réponses aux réclamations.

## Compatibilité
Le fichier `Controllers/front/urgenceReclamationC.php` est conservé comme chargeur de compatibilité. Les pages du module chargent désormais directement leur contrôleur dédié.

## Important
Le script SQL utilise une clé étrangère vers `utilisateurs(id_utilisateur)`. Vérifier que cette table et cette colonne existent avant d'exécuter la migration.
