<?php
$pageTitle = "Consultation en ligne";
$currentPage = "rdv_medecin";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/front/consultation_en_ligneC.php';

// 1) seul un medecin connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}

$rdvCtrl = new rendez_vousC();
$consCtrl = new consultation_en_ligneC();

// 2) retrouver le medecin et le rdv (id dans l'URL : consultation.php?id_rdv=5)
$idMedecin = $rdvCtrl->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']);
$idRdv = (int) ($_GET['id_rdv'] ?? 0);
$rdv = $rdvCtrl->affRdv($idRdv);

// 3) securite : le rdv doit etre a ce medecin, "en_ligne" et "confirme"
if ($idMedecin === 0 || !$rdv || (int) $rdv['id_medecin'] !== $idMedecin
    || $rdv['type_rendez_vous'] !== 'en_ligne' || $rdv['statut'] !== 'confirme') {
    header('Location: rdv_medecin.php?msg=impossible');
    exit;
}

// 4) la consultation existe deja ? (false = on est en train de la creer)
$consultation = $consCtrl->affParRdv($idRdv);
$erreurs = [];

// 5) valeurs a afficher dans le formulaire
if ($consultation) {
    $valeurs = [                                                    // modification : valeurs de la base
        'plateforme' => $consultation['plateforme'],
        'lien_reunion' => $consultation['lien_reunion'],
        'heure_debut' => substr($consultation['heure_debut'], 0, 5),   // 10:00:00 -> 10:00
        'heure_fin' => substr($consultation['heure_fin'], 0, 5),
        'statut_consultation' => $consultation['statut_consultation']
    ];
} else {
    $valeurs = [                                                    // creation : champs vides
        'plateforme' => 'Jitsi Meet',
        'lien_reunion' => '',
        'heure_debut' => date('H:i', strtotime($rdv['date_rendez_vous'])),   // heure du rdv par defaut
                'heure_fin' => date('H:i', strtotime($rdv['date_rendez_vous']) + 45 * 60),   // debut + 45 min par defaut
        'statut_consultation' => 'planifiee'
    ];
}

// 6) formulaire envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 6a) SUPPRIMER la consultation
    if (isset($_POST['supprimer']) && $consultation) {
        $consCtrl->removeConsultation((int) $consultation['id_consultation']);
        header('Location: rdv_medecin.php?msg=consultation_supprimee');
        exit;
    }

    // 6b) ENREGISTRER (creation ou modification)
    $valeurs = array_merge($valeurs, $_POST);             // on garde ce qui a ete saisi
    $erreurs = $consCtrl->controleSaisie($_POST);         // controle de saisie

    if (empty($erreurs)) {
        $objet = $consCtrl->postVersConsultation($idRdv, $_POST);
        if ($consultation) {
            $consCtrl->updateConsultation((int) $consultation['id_consultation'], $objet);   // UPDATE
        } else {
            $consCtrl->addConsultation($objet);                                              // INSERT
        }
        header('Location: rdv_medecin.php?msg=consultation_ok');
        exit;
    }
}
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
                            <h1 class="heading-title">Consultation en ligne</h1>
                            <p class="mb-0">Rendez-vous du <?= date('d/m/Y à H:i', strtotime($rdv['date_rendez_vous'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="rdv_medecin.php">Rendez-vous patients</a></li>
                        <li class="current">Consultation</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <!-- Erreurs du controle de saisie -->
                        <?php if (!empty($erreurs)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($erreurs as $e) { ?>
                                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <!-- Formulaire creation / modification -->
                        <form action="" method="post" novalidate>

                            <div class="mb-3">
                                <label for="plateforme" class="form-label">Plateforme</label>
                                <select name="plateforme" id="plateforme" class="form-select">
                                    <?php foreach (['Jitsi Meet', 'Google Meet', 'Zoom'] as $p) { ?>
                                        <option value="<?= $p ?>" <?= $valeurs['plateforme'] === $p ? 'selected' : '' ?>><?= $p ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                                                        <div class="mb-3">
                                <label for="lien_reunion" class="form-label">Lien de la réunion</label>
                                <div class="input-group">
                                    <input type="text" name="lien_reunion" id="lien_reunion" class="form-control"
                                        placeholder="https://meet.jit.si/mon-rdv"
                                        value="<?= htmlspecialchars($valeurs['lien_reunion'], ENT_QUOTES, 'UTF-8') ?>">
                                    <!-- API Jitsi : cree un lien unique pour ce rdv -->
                                    <button type="button" id="btnGenererLien" class="btn btn-carthage-outline" data-rdv="<?= $idRdv ?>">
                                        <i class="bi bi-camera-video"></i> Générer le lien
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="heure_debut" class="form-label">Heure de début</label>
                                    <input type="time" name="heure_debut" id="heure_debut" class="form-control"
                                        value="<?= htmlspecialchars($valeurs['heure_debut'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="heure_fin" class="form-label">Heure de fin</label>
                                    <input type="time" name="heure_fin" id="heure_fin" class="form-control"
                                        data-auto="<?= $consultation ? '0' : '1' ?>"
                                        value="<?= htmlspecialchars($valeurs['heure_fin'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="statut_consultation" class="form-label">Statut de la consultation</label>
                                <select name="statut_consultation" id="statut_consultation" class="form-select">
                                    <option value="planifiee" <?= $valeurs['statut_consultation'] === 'planifiee' ? 'selected' : '' ?>>Planifiée</option>
                                    <option value="en_cours" <?= $valeurs['statut_consultation'] === 'en_cours' ? 'selected' : '' ?>>En cours</option>
                                    <option value="terminee" <?= $valeurs['statut_consultation'] === 'terminee' ? 'selected' : '' ?>>Terminée</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-carthage"><?= $consultation ? 'Enregistrer' : 'Créer la consultation' ?></button>
                            <a href="rdv_medecin.php" class="btn btn-carthage-outline">Retour</a>
                        </form>

                        <!-- Supprimer (seulement si la consultation existe) -->
                        <?php if ($consultation) { ?>
                            <form action="" method="post" class="mt-3"
                                onsubmit="return confirm('Supprimer cette consultation ?')">
                                <input type="hidden" name="supprimer" value="1">
                                <button type="submit" class="btn btn-outline-danger">Supprimer la consultation</button>
                            </form>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/jitsi.js"></script>

</body>

</html>