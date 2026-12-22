<?php
$pageTitle = "Reporter mon rendez-vous";
$currentPage = "liste_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul un patient connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: ./login.php');
    exit;
}

$ctrl = new rendez_vousC();

// 2) le rdv a reporter (report_rdv.php?id=5)
$id = (int) ($_GET['id'] ?? 0);
$rdv = $ctrl->affRdv($id);

// 3) securite : le rdv doit exister, appartenir a ce patient et etre reportable (METIER 6)
if (!$rdv || (int) $rdv['id_patient'] !== (int) $_SESSION['id_utilisateur'] || !$ctrl->peutReporter($rdv)) {
    header('Location: liste_rdv.php?msg=impossible');
    exit;
}

// 4) infos du medecin (pour l'affichage, le medecin ne change pas)
$medecin = null;
foreach ($ctrl->listeMedecins() as $m) {
    if ((int) $m['id_medecin'] === (int) $rdv['id_medecin']) {
        $medecin = $m;
    }
}

$erreurs = [];

// 5) quand le formulaire est envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouvelle = trim($_POST['date_rendez_vous'] ?? '');
    $erreurs = $ctrl->controleReport($rdv, $nouvelle);   // METIER 3, 4 et 6

    if (empty($erreurs)) {
        $ctrl->reporterRdv($id, $nouvelle);              // UPDATE : nouvelle date, retour "en attente"
        header('Location: liste_rdv.php?msg=reporte');
        exit;
    }
}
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
                            <h1 class="heading-title">Reporter mon rendez-vous</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="liste_rdv.php">Mes rendez-vous</a></li>
                        <li class="current">Reporter</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <!-- erreurs du controle (METIER 3, 4, 6) -->
                        <?php if (!empty($erreurs)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($erreurs as $err) { ?>
                                        <li><?= $e($err) ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <!-- rappel du rendez-vous actuel -->
                        <div class="alert alert-light border">
                            <strong>Rendez-vous actuel :</strong>
                            <?= date('d/m/Y H:i', strtotime($rdv['date_rendez_vous'])) ?>
                            avec Dr <?= $e(($medecin['prenom'] ?? '') . ' ' . ($medecin['nom'] ?? '')) ?>
                            (<?= $rdv['type_rendez_vous'] === 'en_ligne' ? 'en ligne' : 'au cabinet' ?>)
                            <br>
                            <small class="text-muted">
                                Un rendez-vous ne peut être reporté qu'une seule fois, au moins 24 h à l'avance.
                                Après le report, le médecin doit le confirmer à nouveau.
                            </small>
                        </div>

                        <form action="" method="post" id="formReport" novalidate>
                            <!-- le medecin ne change pas : champ cache lu par creneaux.js -->
                            <input type="hidden" id="id_medecin" value="<?= (int) $rdv['id_medecin'] ?>">

                            <div class="mb-3">
                                <label for="jour" class="form-label">Nouveau jour</label>
                                <input type="date" id="jour" class="form-control" value="">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nouveau créneau (45 min)</label>
                                <!-- le JS remplit cette zone avec des boutons (data-exclude = ce rdv : son ancien creneau reste libre) -->
                                <div id="creneaux" class="d-flex flex-wrap gap-2" data-exclude="<?= (int) $id ?>">
                                    <span class="text-muted">Choisissez un jour.</span>
                                </div>
                                <!-- champ envoye au serveur : rempli par le JS quand le patient clique un creneau -->
                                <input type="hidden" name="date_rendez_vous" id="date_rendez_vous" value="">
                            </div>

                            <button type="submit" class="btn btn-carthage">Reporter</button>
                            <a href="liste_rdv.php" class="btn btn-carthage-outline">Retour</a>
                        </form>

                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/creneaux.js"></script>
    <script>
        // controle JS : on ne laisse pas envoyer sans creneau choisi
        document.getElementById('formReport').addEventListener('submit', function (ev) {
            if (document.getElementById('date_rendez_vous').value === '') {
                ev.preventDefault();
                alert('Choisissez un nouveau créneau.');
            }
        });
    </script>
</body>

</html>