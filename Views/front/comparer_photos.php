<?php
$pageTitle = "Comparer des photos";
$currentPage = "rdv_medecin";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/documentC.php';

// 1) seul un medecin connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}
$idUser = (int) $_SESSION['id_utilisateur'];
$ctrl = new documentC();
$rdvCtrl = new rendez_vousC();

// 2) le rdv (comparer_photos.php?id_rdv=5) doit appartenir a ce medecin
$idRdv = (int) ($_GET['id_rdv'] ?? 0);
$rdv = $ctrl->accesRdv($idRdv, $idUser, 'medecin');
if (!$rdv) {
    header('Location: rdv_medecin.php?msg=impossible');
    exit;
}
$entete = $rdvCtrl->entetePrescription($idRdv);   // nom du patient

// 3) READ : les photos de ce patient chez ce medecin (JPG / PNG seulement)
$idMedecin = $rdvCtrl->idMedecinParUtilisateur($idUser);
$images = $ctrl->imagesPatientPourMedecin($idMedecin, (int) $rdv['id_patient']);
$parId = [];
foreach ($images as $img) {
    $parId[(int) $img['id_document']] = $img;
}

// photo A = l'avant (la plus ancienne), photo B = l'apres : par defaut, les 2 plus recentes
$idA = isset($images[1]) ? (int) $images[1]['id_document'] : 0;
$idB = isset($images[0]) ? (int) $images[0]['id_document'] : 0;
$erreurs = [];
$resultat = null;

// 4) formulaire envoye : METIER 25, comparaison par Python (OpenCV)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idA = (int) ($_POST['doc_a'] ?? 0);
    $idB = (int) ($_POST['doc_b'] ?? 0);

    if (!isset($parId[$idA]) || !isset($parId[$idB])) {
        $erreurs[] = "Choisissez deux photos dans la liste.";
    } elseif ($idA === $idB) {
        $erreurs[] = "Choisissez deux photos différentes.";
    } else {
        $python = new pythonC();
        $resultat = $python->comparerPhotos($ctrl->cheminDisque($parId[$idA]), $ctrl->cheminDisque($parId[$idB]));
        if ($resultat === null) {
            $erreurs[] = "La comparaison a échoué : " . $python->erreur();
        }
    }
}

// 5) texte du resultat
$verdict = '';
$classe = 'secondary';
if ($resultat !== null) {
    if ($resultat['similarite'] < 50) {
        $verdict = "Photos très différentes (angle, cadrage ou sujet différent) : la comparaison n'est pas fiable.";
    } elseif ($resultat['zones'] === 0 && $resultat['similarite'] >= 90) {
        $verdict = "Aucune modification marquée entre les deux photos.";
        $classe = 'success';
    } elseif ($resultat['zones'] === 0) {
        $verdict = "Différences diffuses (éclairage, flou...) mais aucune zone précise.";
        $classe = 'info';
    } else {
        $verdict = $resultat['zones'] . " zone(s) modifiée(s), entourée(s) en rouge sur la photo de droite.";
        $classe = 'warning';
    }
}
$noms = ['analyse' => 'Analyse', 'radio' => 'Radio', 'photo' => 'Photo', 'compte_rendu' => 'Compte rendu', 'autre' => 'Autre'];
$e = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <!-- Titre de la page -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Comparer des photos</h1>
                            <p class="mb-0">Patient : <?= $e(($entete['patient_prenom'] ?? '') . ' ' . ($entete['patient_nom'] ?? '')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="rdv_medecin.php">Rendez-vous</a></li>
                        <li><a href="documents.php?id_rdv=<?= $idRdv ?>">Documents</a></li>
                        <li class="current">Comparer</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <?php if (!empty($erreurs)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($erreurs as $err) { ?>
                                        <li><?= $e($err) ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <?php if (count($images) < 2) { ?>
                            <div class="alert alert-info">
                                Il faut au moins <strong>deux photos</strong> (JPG ou PNG) de ce patient, déposées sur ses rendez-vous avec vous,
                                pour pouvoir les comparer.
                                <a href="documents.php?id_rdv=<?= $idRdv ?>">Retour aux documents</a>
                            </div>
                        <?php } else { ?>

                            <!-- choix des 2 photos -->
                            <form action="" method="post" id="formComparer" novalidate>
                                <div class="row g-3 mb-3">
                                    <?php foreach (['a' => ['Photo A (avant)', $idA], 'b' => ['Photo B (après)', $idB]] as $cle => [$titre, $choisi]) { ?>
                                        <div class="col-md-6">
                                            <label for="doc_<?= $cle ?>" class="form-label"><?= $titre ?></label>
                                            <select name="doc_<?= $cle ?>" id="doc_<?= $cle ?>" class="form-select">
                                                <?php foreach ($images as $img) { ?>
                                                    <option value="<?= (int) $img['id_document'] ?>" <?= $choisi === (int) $img['id_document'] ? 'selected' : '' ?>>
                                                        <?= date('d/m/Y', strtotime($img['date_rendez_vous'])) ?> -
                                                        <?= $e($noms[$img['type_document']] ?? $img['type_document']) ?> n°<?= (int) $img['id_document'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                            <!-- apercu : le fichier passe par voir_document.php (acces protege) -->
                                            <img id="apercu_<?= $cle ?>" src="voir_document.php?id=<?= (int) $choisi ?>"
                                                alt="Aperçu" class="img-fluid rounded border mt-2" style="max-height: 220px;">
                                        </div>
                                    <?php } ?>
                                </div>
                                <button type="submit" class="btn btn-carthage">Comparer</button>
                                <a href="documents.php?id_rdv=<?= $idRdv ?>" class="btn btn-carthage-outline">Retour</a>
                            </form>

                            <!-- resultat -->
                            <?php if ($resultat !== null) { ?>
                                <hr class="my-4">
                                <h4>Résultat</h4>
                                <p class="mb-2">
                                    <span class="badge text-bg-dark fs-6"><?= $e($resultat['similarite']) ?> % de similarité</span>
                                    <span class="badge text-bg-<?= $classe ?> fs-6"><?= (int) $resultat['zones'] ?> zone(s) modifiée(s)</span>
                                </p>
                                <div class="alert alert-<?= $classe ?>"><?= $e($verdict) ?></div>
                                <?php if (!empty($resultat['avertissement'])) { ?>
                                    <div class="alert alert-light border"><?= $e($resultat['avertissement']) ?></div>
                                <?php } ?>
                                <?php if (!empty($resultat['image'])) { ?>
                                    <!-- image creee par Python (avant a gauche, apres a droite) : envoyee en base64, rien n'est garde -->
                                    <img src="data:image/jpeg;base64,<?= $resultat['image'] ?>" alt="Comparaison des deux photos"
                                        class="img-fluid rounded border">
                                <?php } ?>
                                <p class="small text-muted mt-3">
                                    Aide à la décision : ce résultat ne remplace pas l'examen clinique.
                                    Pour de meilleurs résultats, les deux photos doivent être prises sous le même angle et à la même distance.
                                </p>
                            <?php } ?>

                        <?php } ?>

                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script>
        // l'apercu change quand le medecin choisit une autre photo
        ['a', 'b'].forEach(function (cle) {
            var liste = document.getElementById('doc_' + cle);
            var apercu = document.getElementById('apercu_' + cle);
            if (liste && apercu) {
                liste.addEventListener('change', function () {
                    apercu.src = 'voir_document.php?id=' + encodeURIComponent(liste.value);
                });
            }
        });
    </script>
</body>

</html>