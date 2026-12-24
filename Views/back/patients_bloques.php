<?php
$pageTitle = "Patients bloqués";
$currentPage = "patients_bloques";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul l'admin peut voir cette page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new rendez_vousC();
$ctrl->terminerAuto();   // met le journal a jour (les rdv manques de plus de 7 jours sont notes puis supprimes)

// 2) UPDATE : l'admin debloque un patient (formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_debloquer'])) {
    $idPatient = (int) $_POST['id_debloquer'];
    if ($idPatient > 0) {
        $ctrl->debloquerPatient($idPatient);
    }
    header('Location: patients_bloques.php');
    exit;
}

// 3) READ : patients qui ont au moins 1 rdv manque
$liste = $ctrl->patientsSurveilles();
$e = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php require_once './includes/header.php'; ?>
        <?php require_once './includes/sidebar.php'; ?>

        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6"><h1 class="mb-0 fs-3">Patients et rendez-vous manqués</h1></div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Patients bloqués</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Un patient est bloqué à partir de <?= rendez_vousC::SEUIL_BLOCAGE ?> rendez-vous manqués</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Patient</th>
                                            <th>Email</th>
                                            <th class="text-center">Rdv manqués</th>
                                            <th>État</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($liste)) { ?>
                                            <tr><td colspan="5" class="text-center">Aucun patient avec des rendez-vous manqués</td></tr>
                                        <?php } ?>
                                        <?php foreach ($liste as $p) { ?>
                                            <tr>
                                                <td><?= $e($p['prenom'] . ' ' . $p['nom']) ?></td>
                                                <td><?= $e($p['email']) ?></td>
                                                <td class="text-center"><strong><?= (int) $p['nb_manques'] ?></strong></td>
                                                <td>
                                                    <?php if ($p['bloque']) { ?>
                                                        <span class="badge text-bg-danger">Bloqué</span>
                                                    <?php } else { ?>
                                                        <span class="badge text-bg-warning">Surveillé</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-end">
                                                    <?php if ($p['bloque']) { ?>
                                                        <!-- UPDATE : debloquer (les manques passes ne comptent plus) -->
                                                        <form method="post" class="m-0"
                                                            onsubmit="return confirm('Débloquer ce patient ?')">
                                                            <input type="hidden" name="id_debloquer" value="<?= (int) $p['id_utilisateur'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-carthage">Débloquer</button>
                                                        </form>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer small text-muted">
                            Absence = rendez-vous confirmé auquel le patient ne s'est pas présenté (signalé par le médecin avec le bouton « Patient absent »). Les demandes restées sans réponse du médecin ne comptent pas.
                            Un patient bloqué ne peut plus réserver jusqu'au déblocage.
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>