<?php
$pageTitle = "Liste des consultations";
$currentPage = "liste_consultations";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/consultation_en_ligneC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new consultation_en_ligneC();

// DELETE : suppression d'une consultation (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_supprimer'])) {
    $ctrl->removeConsultation((int) $_POST['id_supprimer']);
    header('Location: liste_consultations.php');
    exit;
}

// READ : liste avec jointures + recherche
$q = trim($_GET['q'] ?? '');
$liste = $ctrl->listeAdmin($q);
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
                        <div class="col-sm-6"><h1 class="mb-0 fs-3">Liste des consultations</h1></div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Consultations</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="card mb-4">
                        <div class="card-header"><h3 class="card-title">Consultations en ligne</h3></div>

                        <!-- recherche -->
                        <form method="get" class="row g-2 p-3 border-bottom">
                            <div class="col-md-5">
                                <input type="text" name="q" class="form-control" placeholder="Patient, médecin ou plateforme"
                                    value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-2 d-grid"><button type="submit" class="btn btn-carthage">Rechercher</button></div>
                            <div class="col-md-3 d-flex align-items-center"><a href="liste_consultations.php" class="small">Réinitialiser</a></div>
                        </form>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Rendez-vous</th>
                                            <th>Patient</th>
                                            <th>Médecin</th>
                                            <th>Plateforme</th>
                                            <th>Horaire</th>
                                            <th>Statut</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($liste)) { ?>
                                            <tr><td colspan="7" class="text-center">Aucune consultation à afficher</td></tr>
                                        <?php } ?>
                                        <?php foreach ($liste as $c) { ?>
                                            <tr>
                                                <td><?= date('d/m/Y H:i', strtotime($c['date_rendez_vous'])) ?></td>
                                                <td><?= htmlspecialchars($c['patient_prenom'] . ' ' . $c['patient_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>Dr <?= htmlspecialchars($c['medecin_prenom'] . ' ' . $c['medecin_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($c['plateforme'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= substr($c['heure_debut'], 0, 5) ?> - <?= substr($c['heure_fin'], 0, 5) ?></td>
                                                <td><?= htmlspecialchars($c['statut_consultation'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td class="text-end">
                                                    <!-- Supprimer (POST + confirmation) -->
                                                    <form action="" method="post" class="d-inline"
                                                        onsubmit="return confirm('Supprimer cette consultation ?')">
                                                        <input type="hidden" name="id_supprimer" value="<?= $c['id_consultation'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer"><?= count($liste) ?> consultation(s)</div>
                    </div>
                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>
    <?php require_once './includes/scripts.php'; ?>
</body>

</html>