<?php
$pageTitle = "Liste des ordonnances";
$currentPage = "liste_ordonnances";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ordonnanceC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new ordonnanceC();

// DELETE : suppression d'une ordonnance (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_supprimer'])) {
    $ctrl->removeOrdonnance((int) $_POST['id_supprimer']);
    header('Location: liste_ordonnances.php');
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

            <!-- Titre de la page -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Liste des ordonnances</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Ordonnances</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau -->
            <div class="app-content">
                <div class="container-fluid">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Ordonnances émises</h3>
                        </div>

                        <!-- recherche (formulaire GET) -->
                        <form method="get" class="row g-2 p-3 border-bottom">
                            <div class="col-md-5">
                                <input type="text" name="q" class="form-control"
                                    placeholder="Patient, médecin ou diagnostic"
                                    value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" class="btn btn-carthage">Rechercher</button>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <a href="liste_ordonnances.php" class="small">Réinitialiser</a>
                            </div>
                        </form>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Rendez-vous</th>
                                            <th>Patient</th>
                                            <th>Médecin</th>
                                            <th>Diagnostic</th>
                                            <th>Émise le</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($liste)) { ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucune ordonnance à afficher</td>
                                            </tr>
                                        <?php } ?>

                                        <?php foreach ($liste as $o) { ?>
                                            <tr>
                                                <td><?= date('d/m/Y H:i', strtotime($o['date_rendez_vous'])) ?></td>
                                                <td><?= htmlspecialchars($o['patient_prenom'] . ' ' . $o['patient_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>Dr <?= htmlspecialchars($o['medecin_prenom'] . ' ' . $o['medecin_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars(mb_strimwidth($o['diagnostic'], 0, 60, '...'), ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= date('d/m/Y', strtotime($o['date_emission'])) ?></td>
                                                <td class="text-end">
                                                    <!-- Supprimer (POST + confirmation) -->
                                                    <form action="" method="post" class="d-inline"
                                                        onsubmit="return confirm('Supprimer cette ordonnance ?')">
                                                        <input type="hidden" name="id_supprimer" value="<?= $o['id_ordonnance'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer">
                            <?= count($liste) ?> ordonnance(s)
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