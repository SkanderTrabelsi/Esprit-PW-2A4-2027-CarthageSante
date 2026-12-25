<?php
$pageTitle = "Rapport médical";
$currentPage = "rdv_medecin";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/back/dossierC.php';
require_once '../../Controllers/back/maladieC.php';
require_once '../../Controllers/back/historiqueC.php';

if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}

$idRdv = (int) ($_GET['id_rdv'] ?? 0);

if ($idRdv <= 0) {
    exit("Rendez-vous invalide.");
}

$ctrlRdv = new rendez_vousC();

$idMedecin = $ctrlRdv->idMedecinParUtilisateur(
    (int) $_SESSION['id_utilisateur']
);

if ($idMedecin === 0) {
    exit("Médecin non autorisé.");
}

$idPatient = $ctrlRdv->patientAutorise($idRdv, $idMedecin);

if ($idPatient === 0) {
    http_response_code(403);
    exit("Accès refusé : ce rendez-vous n'est pas autorisé.");
}

// Informations du patient et du médecin
$enteteRapport = $ctrlRdv->entetePrescription($idRdv);

// Récupération du dossier médical
$ctrlDossier = new dossierC();
$dossier = $ctrlDossier->affDossier($idPatient);

if (!$dossier) {
    exit("Dossier médical introuvable.");
}

// Récupération des maladies
$ctrlMaladie = new maladieC();
$listeMaladies = $ctrlMaladie->affMaladie(
    (int) $dossier['id_dossier']
);

// Récupération de l'historique
$ctrlHistorique = new historiqueC();

$listeHistorique = $ctrlHistorique->listeHistoriqueDossier(
    (int) $dossier['id_dossier']
);

// Évolution et analyse Python
$donneesEvolution = $ctrlHistorique->donneesEvolution(
    (int) $dossier['id_dossier']
);

$analysePython = $ctrlHistorique->analyserAvecPython(
    (int) $dossier['id_dossier']
);

$analyseEvolution = $analysePython['evolution'] ?? [];
$alertesEvolution = $analysePython['alertes'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport médical</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #263238;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .rapport {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        .entete {
            text-align: center;
            border-bottom: 2px solid #1b8f86;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .entete h1 {
            color: #1b8f86;
            margin-bottom: 8px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section h2 {
            color: #1b8f86;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            font-size: 20px;
        }

        .informations {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .information {
            background: #f7f9fa;
            padding: 12px;
            border-radius: 6px;
        }

        .information strong {
            display: block;
            margin-bottom: 5px;
            color: #52616b;
        }

        .actions {
            text-align: center;
            margin: 25px;
        }

        .btn-imprimer {
            background: #1b8f86;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .rapport {
                box-shadow: none;
                max-width: 100%;
                padding: 10px;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="actions">
    <button class="btn-imprimer" onclick="window.print()">
        Imprimer / Enregistrer en PDF
    </button>
</div>

<div class="rapport">

    <div class="entete">
        <h1>CARTHAGE SANTÉ</h1>
        <h2>Rapport médical du patient</h2>
        <p>
            Date du rapport :
            <?= date('d/m/Y H:i') ?>
        </p>
    </div>

    <div class="section">
       

        <div class="informations">
            <div class="information">
                <strong>Docteur</strong>
                <?= htmlspecialchars($enteteRapport['medecin_nom'] . ' ' . $enteteRapport['medecin_prenom']) ?>
            </div>

            <div class="information">
                <strong>Spécialité</strong>
                <?= htmlspecialchars($enteteRapport['specialite'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Téléphone</strong>
                <?= htmlspecialchars($enteteRapport['medecin_tel'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Numéro d'ordre</strong>
                <?= htmlspecialchars($enteteRapport['num_ordre'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Adresse du cabinet</strong>
                <?= htmlspecialchars($enteteRapport['adresse_cabinet'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Ville</strong>
                <?= htmlspecialchars($enteteRapport['ville'] ?? '') ?>
            </div>
        </div>
    </div>

    <div class="section">
        <h2> patient </h2>

        <div class="informations">
            <div class="information">
                <strong>Nom et prénom</strong>
                <?= htmlspecialchars($enteteRapport['patient_nom'] . ' ' . $enteteRapport['patient_prenom']) ?>
            </div>

      
        </div>
    </div>

    <div class="section">
        <h2>Dossier médical</h2>

        <div class="informations">
            <div class="information">
                <strong>Date de création</strong>
                <?= htmlspecialchars($dossier['date_creation'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Groupe sanguin</strong>
                <?= htmlspecialchars($dossier['groupe_sanguin'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Poids</strong>
                <?= htmlspecialchars($dossier['poids'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Taille</strong>
                <?= htmlspecialchars($dossier['taille'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Tension artérielle</strong>
                <?= htmlspecialchars($dossier['tension_arterielle'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Glycémie</strong>
                <?= htmlspecialchars($dossier['glycelie'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Fréquence cardiaque</strong>
                <?= htmlspecialchars($dossier['frequence_cardiaque'] ?? '') ?>
            </div>

            <div class="information">
                <strong>Vaccins</strong>
                <?= nl2br(htmlspecialchars($dossier['vaccins'] ?? '')) ?>
            </div>

            <div class="information">
                <strong>Antécédents</strong>
                <?= nl2br(htmlspecialchars($dossier['antecedents'] ?? '')) ?>
            </div>

            <div class="information">
                <strong>Allergies</strong>
                <?= nl2br(htmlspecialchars($dossier['allergies'] ?? '')) ?>
            </div>
        </div>
    </div>

</div>

</body>
</html>