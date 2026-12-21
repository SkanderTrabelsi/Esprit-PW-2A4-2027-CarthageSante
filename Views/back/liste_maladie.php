
<?php

$pageTitle = "Liste des maladies";
$currentPage = "liste_maladie";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/back/maladieC.php';

// Accès réservé à l'admin
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

// Récupération de toutes les maladies
$mc = new maladieC();
$liste = $mc->listeMaladie()->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <?php require_once './includes/header.php'; ?>
        <?php require_once './includes/sidebar.php'; ?>

        <main class="app-main">

            <!-- Header de la page -->
            <div class="app-content-header">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">
                                Liste des maladies
                            </h1>
                        </div>

                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item">
                                        <a href="index.php">Accueil</a>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        Maladies
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Contenu -->
            <div class="app-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">

                            <div class="card mb-4">

                                <!-- Header du tableau -->
                                <div class="card-header">

                                    <div class="row g-2 align-items-center">

                                        <div class="col-12 col-md-6">
                                            <h3 class="card-title">
                                                Dictionnaire des maladies
                                            </h3>
                                        </div>

                                        <div class="col-12 col-md-6">

                                            <div class="d-flex justify-content-md-end">

                                                <div class="input-group input-group-sm w-auto">

                                                    <span class="input-group-text">
                                                        <i class="bi bi-search"></i>
                                                    </span>

                                                    <input
                                                        type="search"
                                                        id="maladie-search"
                                                        class="form-control"
                                                        placeholder="Rechercher une maladie..."
                                                        aria-label="Rechercher une maladie"
                                                        style="width: 220px"
                                                    >

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- Tableau des maladies -->
                                <div class="card-body p-0">

                                    <div class="table-responsive">

                                        <table class="table table-hover align-middle m-0">

                                            <thead>
                                                <tr>
                                                    <th>ID Maladie</th>
                                                    <th>ID Dossier</th>
                                                    <th>Nom maladie</th>
                                                    <th>Description</th>
                                                    <th>Date diagnostic</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php if (empty($liste)) { ?>

                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            Aucune maladie à afficher.
                                                        </td>
                                                    </tr>

                                                <?php } ?>

                                                <?php foreach ($liste as $m) { ?>

                                                    <tr>

                                                        <td>
                                                            <?= htmlspecialchars($m['id_maladie']) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($m['id_dossier']) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($m['nom_maladie']) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($m['description'] ?? 'Non renseignée') ?>
                                                        </td>

                                                        <td>
                                                            <?= !empty($m['date_diagnostic'])
                                                                ? htmlspecialchars(date('d/m/Y', strtotime($m['date_diagnostic'])))
                                                                : 'Non renseignée' ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($m['statut']) ?>
                                                        </td>

                                                    </tr>

                                                <?php } ?>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                                <!-- Footer -->
                                <div class="card-footer clearfix">

                                    <div class="float-start pt-1 fs-7 text-body-secondary">

                                        Total :
                                        <?= count($liste) ?>
                                        maladie(s)

                                    </div>

                                </div>

                            </div>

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
