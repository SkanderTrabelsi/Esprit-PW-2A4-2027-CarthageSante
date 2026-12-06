> **Mise à jour de l’architecture :** dans la version réorganisée, les fichiers `Models/` sont des classes de données simples (attributs, constructeur, getters et setters). Les requêtes SQL et la logique métier correspondantes sont désormais dans `Controllers/front/`. Pour la structure actuelle, consulter `ARCHITECTURE_Bechir.md` ; les descriptions historiques ci-dessous peuvent mentionner l’ancienne organisation.

# Documentation des modules et modifications — Carthage Santé

Ce document présente les modules développés, les fichiers à ouvrir et la séparation des responsabilités dans l'architecture MVC.

## 1. Mes modules

| Module | Fonctionnalités | Pages principales |
|---|---|---|
| Alertes d'urgence | Création, consultation, historique, statut et affectation automatique à un médecin disponible | `Views/front/alertes.php`, `Views/back/alertes.php` |
| Équipements | Déclaration des besoins (sang, matériel, médicaments), quantité, groupe sanguin, suivi et statut | `Views/front/equipements.php`, `Views/back/alertes.php` |
| Réclamations | Dépôt, historique, suivi du statut et consultation des réponses | `Views/front/reclamations.php`, `Views/back/reclamations.php` |
| Réponses | Réponse de l'administrateur au patient et mise à jour du statut | `Views/back/reclamations.php` |
| Espace médecin | Consultation des urgences affectées et disponibilité du médecin | `Views/front/espace_medecin.php`, `Views/back/medecins.php` |
| Notifications | Notifications aux utilisateurs, administrateurs et médecins selon les événements | `Models/NotificationModel.php`, `Views/front/profile.php` |

## 2. Organisation claire des Controllers

Les contrôleurs sont séparés selon leur responsabilité. Un contrôleur ne doit pas gérer plusieurs modules indépendants.

### Alertes
- `Controllers/front/urgences/UrgenceController.php`
- Rôle : créer une alerte, afficher les alertes, consulter l'historique et modifier le statut.
- Model utilisé : `Models/UrgenceModel.php`.

### Équipements
- `Controllers/front/equipements/EquipementController.php`
- Rôle : ajouter un besoin, afficher les besoins d'un utilisateur, afficher tous les besoins et modifier leur statut.
- Model utilisé : `Models/EquipementModel.php`.

### Réclamations et réponses
- `Controllers/front/reclamations/ReclamationController.php`
- Rôle : créer et consulter les réclamations, consulter l'historique, enregistrer les réponses et modifier le statut.
- Models utilisés : `Models/ReclamationModel.php` et `Models/ReponseModel.php`.

### Médecins
- `Controllers/front/medecins/MedecinController.php`
- Rôle : afficher les urgences affectées au médecin connecté, afficher la disponibilité des médecins et modifier cette disponibilité.
- Model utilisé : `Models/UrgenceModel.php` pour les affectations automatiques et les données liées aux urgences.
- Le fichier historique `Controllers/front/medecinC.php` reste dédié aux opérations CRUD du profil médecin (liste, ajout, modification et suppression des profils).

### Compatibilité
- `Controllers/front/urgenceReclamationC.php` est conservé comme ancien chargeur de compatibilité.
- Les nouvelles pages doivent inclure directement le contrôleur de leur module.

## 3. Organisation des Models

| Model | Responsabilité |
|---|---|
| `Models/UrgenceModel.php` | Données SQL des alertes, historique et affectations automatiques |
| `Models/EquipementModel.php` | Données SQL des besoins en équipements |
| `Models/ReclamationModel.php` | Données SQL des réclamations et historique |
| `Models/ReponseModel.php` | Données SQL des réponses |
| `Models/NotificationModel.php` | Création et consultation des notifications |

Les requêtes SQL sont placées dans les Models. Les Controllers coordonnent les Models et les Views affichent les résultats.

## 4. Modifications réalisées

1. Séparation du contrôleur des alertes et du contrôleur des équipements.
2. Création de `EquipementController.php` pour que les besoins en équipements ne soient plus gérés par `UrgenceController.php`.
3. Création de `MedecinController.php` pour isoler les fonctions de l'espace médecin et de disponibilité.
4. Nettoyage de `UrgenceController.php` : il ne gère maintenant que les alertes.
5. Déplacement des appels des pages Équipements vers `EquipementController`.
6. Déplacement des appels de l'espace médecin et de la gestion de disponibilité vers `MedecinController`.
7. Conservation de l'affectation automatique des alertes aux médecins disponibles.
8. Conservation des notifications liées aux urgences et aux équipements.
9. Conservation des contrôles PHP côté serveur et des contrôles JavaScript des formulaires.
10. Conservation des vues et des modèles existants lorsque leur responsabilité reste correcte.

## 5. Arborescence des fichiers principaux

```text
Controllers/
└── front/
    ├── urgences/
    │   └── UrgenceController.php
    ├── equipements/
    │   └── EquipementController.php
    ├── reclamations/
    │   └── ReclamationController.php
    ├── medecins/
    │   └── MedecinController.php
    ├── medecinC.php
    └── urgenceReclamationC.php

Models/
├── UrgenceModel.php
├── EquipementModel.php
├── ReclamationModel.php
├── ReponseModel.php
└── NotificationModel.php

Views/
├── front/
│   ├── alertes.php
│   ├── equipements.php
│   ├── reclamations.php
│   └── espace_medecin.php
└── back/
    ├── alertes.php
    ├── reclamations.php
    └── medecins.php
```

## 6. Comment tester

1. Extraire le projet dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL.
3. Vérifier la connexion à la base dans `db.php` ou `.env`.
4. Ouvrir les pages via la navigation du site ou leurs URL sous `http://localhost/CarthageSante-Main/`.
5. Tester avec un compte utilisateur : créer une alerte, ajouter un équipement et déposer une réclamation.
6. Tester avec un compte administrateur : changer le statut d'une alerte, modifier le statut d'un équipement et répondre à une réclamation.
7. Tester avec un compte médecin : consulter les urgences affectées.
8. Dans l'administration, rendre un médecin disponible et vérifier l'affectation automatique des alertes en attente.

## 7. Base de données

Les tables principales du module sont :
- `alertes_urgence`
- `equipements_urgence`
- `historique_urgences`
- `affectations_urgence`
- `reclamations`
- `reponses`
- `notifications`

Les scripts SQL du dossier `database/` doivent être exécutés selon l'état réel de la base. Ne pas réimporter une migration sans vérifier si ses tables ou colonnes existent déjà.
