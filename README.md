# Carthage Santé – Plateforme web de santé familiale

> Projet Technologies Web 2A – **Esprit School of Engineering** – Année universitaire 2026-2027
> Équipe : **NovaLAB**

## Table des matières

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
- [Contributors](#contributors)
- [Academic Context](#academic-context)
- [Acknowledgments](#acknowledgments)

## Overview

Ce projet a été réalisé dans le cadre du module **Projet Technologies Web 2A** à **Esprit School of Engineering** (année universitaire 2026-2027).

**Carthage Santé** est une plateforme web de santé qui centralise, dans un seul espace simple et sécurisé, les informations de santé et les services de proximité dont une famille tunisienne a besoin au quotidien.

### Contexte et problème

La santé numérique progresse en Tunisie (rendez-vous en ligne, applications de pharmacies de garde), mais les services restent **séparés** les uns des autres. Beaucoup de familles gèrent encore leur santé avec un carnet papier et leur mémoire : vaccins, contrôles et rendez-vous sont oubliés, les informations médicales sont dispersées, et trouver rapidement un médecin ou une pharmacie de garde reste difficile.

Les solutions existantes que nous avons étudiées ne couvrent chacune qu'une partie du besoin : pas de compte, pas de rappels, une interface peu moderne ou limitée à un chatbot, ou un service centré uniquement sur les pharmacies.

### Problématique

> Comment aider une famille tunisienne à suivre la santé de tous ses membres et à accéder rapidement aux services de santé proches (médecins, pharmacies, gardes), dans un seul espace simple et sécurisé ?

### Solution proposée

Carthage Santé est un **carnet de santé familial connecté**, avec :

- un espace personnel pour chaque utilisateur et un dossier médical,
- l'accès aux médecins et aux pharmacies partenaires (rendez-vous, médicaments, gardes),
- un **assistant IA** d'orientation (sans diagnostic) et un **scan de médicament par photo**,
- une communauté (forum) et des campagnes de **don de sang**,
- des espaces dédiés selon le rôle : client, médecin, pharmacien et administrateur.

### Objectifs

1. **Centraliser** les informations de santé de chaque utilisateur.
2. **Faciliter l'accès** aux services de santé : médecins, pharmacies, gardes, campagnes de don de sang.
3. **Guider** l'utilisateur grâce à une assistance par IA (orientation et identification de médicaments).
4. **Faire communiquer** les patients, les médecins et les pharmaciens sur une même plateforme.
5. **Réduire le gaspillage** et mieux utiliser les ressources de santé.

### Développement durable et IA

Le projet s'inscrit dans trois Objectifs de Développement Durable :

- **ODD 3** – Bonne santé et bien-être,
- **ODD 9** – Industrie, innovation et infrastructure,
- **ODD 12** – Consommation et production responsables.

L'intelligence artificielle intervient à deux endroits : un **assistant d'orientation** (pharmacies et médecins de garde, conseils généraux, sans jamais poser de diagnostic) et la **reconnaissance d'un médicament par photo**, qui affiche sa fiche et sa posologie issues de notre base de données.

### Identité visuelle

| Élément | Choix |
|---|---|
| Nom du site | Carthage Santé (référence à la culture tunisienne et à la santé et bien-être) |
| Vert profond | `#104840` (couleur principale) |
| Or sable | `#C09868` (couleur secondaire) |
| Crème ivoire | `#FDF9F0` (arrière-plan) |

## Features

### Acteurs

| Acteur | Rôle |
|---|---|
| Visiteur | Consulte le site et s'inscrit |
| Client | utilise les services de santé |
| Médecin | Gère ses rendez-vous et ses consultations |
| Pharmacien | Gère le catalogue de sa pharmacie et sa garde |
| Administrateur | Gère les comptes, les contenus et les statistiques |
| Service IA (acteur secondaire) | Assistant d'orientation et reconnaissance de médicaments |


### Fonctionnalités par module

**Tronc commun – Gestion des utilisateurs (travaillé par tout le groupe)**
- Inscription et connexion unique avec redirection selon le rôle.
- Statuts de compte.
- Gestion des profil.
- Espace administrateur.
- Authentification avancée.
- Tableau de bord administrateur avec statistiques.

**Médicaments et pharmacies**
- Catalogue de médicaments classés par catégorie, avec gestion du stock.
- Pharmacies partenaires et pharmacies de garde.
- Scan d'un médicament par photo : affichage de sa fiche et de sa posologie.
- Assistant IA : orientation, pharmacies et médecins de nuit et de garde.

**Médecins et rendez-vous**
- Prise de rendez-vous chez les médecins partenaires.
- Consultation en ligne.
- Ordonnances et documents médicaux.

**Dossier médical**
- Dossier médical de chaque utilisateur.
- Suivi des maladies.

**Forum**
- Publications et réponses entre utilisateurs pour échanger conseils et expériences.

**Don de sang**
- Campagnes de don de sang à proximité.
- Inscription des donneurs aux campagnes.

**Réclamations**
- Envoi d'une réclamation à l'administrateur en cas de problème.

## Tech Stack

### Frontend

- HTML5, CSS3, JavaScript
- Template **Front Office** : Clinic
- Template **Back Office** : AdminLTE 4
- Contrôle de saisie des formulaires en JavaScript

### Backend

- PHP 8, programmation orientée objet
- Architecture **MVC**
- **PDO** + MySQL (requêtes préparées, gestion des erreurs par exceptions)
- Sessions PHP et mots de passe hachés

## Architecture

Le projet suit le modèle **MVC** :

- **Models** : les classes qui représentent les données (une classe par table).
- **Views** : l'interface PHP (Front Office et Back Office), avec les éléments communs dans les dossiers `includes/`.
- **Controllers** : reçoivent les requêtes, appellent le modèle et choisissent la vue.

```
Esprit-PW-2A4-2027-CarthageSante/
├── Controllers/
│   ├── front/
│   └── back/
├── Models/
├── Views/
│   ├── front/        (Clinic) pages + includes/
│   ├── back/         (AdminLTE 4) pages + includes/
│   └── assets/       CSS, images, JavaScript, bibliothèques
├── database/         dumps SQL de la base carthage_sante
├── db.php            connexion PDO
└── README.md
```

### Base de données
 
La base **carthage sante** (MySQL) contient un tronc commun de gestion des utilisateurs et les tables propres à chaque module.

Règles suivies : noms de tables en français, clé primaire `id`, clés étrangères `id_<table>`, aucune utilisation de MySQLi (PDO uniquement).

## Contributors

| Membre | Module et tables |
|---|---|
| Skander TRABELSI | Catégories de médicaments, médicaments et stock ; assistant IA et scan de médicament |
| Bechir BRAHMI | Réclamations |
| Rimes BEN ROMDHANE | Rendez-vous, consultations en ligne, ordonnances, documents |
| Nour AZZABI | Forum : posts et réponses |
| Louay CHOKKI | Maladies et dossier médical |
| Abed El Malek TRABELSI | Don de sang : campagnes et inscriptions |

Le tronc commun (gestion des utilisateurs) est réalisé par l'ensemble du groupe.

## Academic Context

Développé à **Esprit School of Engineering – Tunisie**
Projet Technologies Web – 2A | 2026-2027
Équipe NovaLAB – Classe 2A4

### Travailler en équipe

- Chaque membre travaille sur **sa propre branche** `module-<prénom>`.
- Aucun envoi direct sur `main` : on passe par une **pull request**, validée par le responsable du dépôt.

## Acknowledgments

Merci à l'équipe pédagogique du module Projet Technologies Web et à nos tuteurs pour leur accompagnement tout au long du projet.

## Modules ajoutés — Urgences, équipements et réclamations

Les modules sont intégrés à l'architecture existante (Controllers / Views) et utilisent les couleurs de Carthage Santé.

### Installation locale (XAMPP)

1. Décompresser le projet dans `C:\xampp\htdocs\CarthageSante-Main`.
2. Démarrer Apache et MySQL depuis XAMPP.
3. Ouvrir phpMyAdmin et sélectionner la base `carthage_sante`.
4. Si les quatre tables n'existent pas encore, importer `database/module_urgences_reclamations.sql`.
   Cette migration doit être exécutée après la création de la table `utilisateurs`.
5. Si nécessaire, créer un fichier `.env` à la racine à partir de `.env.example` et adapter les identifiants MySQL.
   Par défaut, `db.php` utilise `127.0.0.1`, la base `carthage_sante`, l'utilisateur `root` et un mot de passe vide (configuration XAMPP habituelle).
6. Se connecter à Carthage Santé. Les utilisateurs connectés voient les liens **Urgences**, **Équipements** et **Réclamations** dans la navigation.
7. Un compte dont `utilisateurs.role = 'admin'` voit les pages **Urgences & équipements** et **Réclamations & réponses** dans le menu du backoffice.

### Pages ajoutées

- Front : `Views/front/alertes.php`, `Views/front/equipements.php`, `Views/front/reclamations.php`.
- Backoffice : `Views/back/alertes.php`, `Views/back/reclamations.php`.
- Contrôleurs : `Controllers/front/urgenceReclamationC.php`.

Les réponses sont créées depuis le backoffice et associées à l'identifiant de l'administrateur connecté. Le patient ne peut que consulter ses propres réclamations et les réponses qui leur sont associées.

### Vérification

Les nouveaux fichiers PHP et les fichiers PHP modifiés ont été vérifiés avec `php -l` (aucune erreur de syntaxe détectée).


## Installation des modifications Urgences / Notifications / Affectations

1. Importer d'abord le schéma principal V5 et `database/module_urgences_reclamations.sql` si ce n'est pas déjà fait.
2. Dans phpMyAdmin, sélectionner `carthage_sante`, puis importer une seule fois `database/migration_notifications_suivi_affectations.sql`.
3. Les médecins sont initialement **indisponibles**. L'administrateur doit ouvrir le backoffice > Disponibilité des médecins et activer manuellement les médecins disponibles.
4. Lorsqu'une alerte passe à « En cours », elle est affectée à un médecin actif et disponible. Si aucun médecin n'est disponible, l'alerte reste sans affectation; quand l'administrateur rend un médecin disponible, les alertes validées sans affectation lui sont proposées automatiquement.
5. Les médecins voient les urgences affectées dans leur espace pro. Ils ne peuvent pas modifier eux-mêmes leur disponibilité.
6. Les notifications apparaissent dans la cloche de navigation pour l'utilisateur connecté. Un clic marque la notification comme lue et ouvre le module concerné.

Les graphiques du tableau de bord utilisent les enregistrements réels des 30 derniers jours.


### Correctif notifications et rapport mensuel
- Le graphique « Rapport mensuel » existant du tableau de bord est conservé; les nouvelles courbes des modules sont ajoutées séparément.
- Les notifications du front et du backoffice sont chargées pour l'utilisateur connecté; la cloche front utilise aussi le menu déroulant mobile.
- Les erreurs de chargement/insertion des notifications sont écrites dans le journal PHP/XAMPP au lieu d'être ignorées silencieusement.
- La migration crée aussi la table `notifications` si elle manque et ajoute `medecins.disponible` uniquement si la colonne est absente.


## Contraintes d'intégrité des modules

Après avoir importé la base Carthage Santé et les tables des modules, exécuter une seule fois
`database/migration_contraintes_integrite.sql` dans phpMyAdmin. Ce script ajoute les contrôles
SQL sur les alertes, les besoins en équipements, les réclamations et les réponses. Vérifier
d'abord les requêtes de contrôle au début du script : elles doivent retourner zéro ligne.
Les formulaires vérifient aussi les champs obligatoires côté navigateur et côté PHP.
