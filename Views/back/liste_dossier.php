
<?php

$pageTitle = "Liste des dossiers médicaux";
$currentPage = "liste_dossier";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/back/dossierC.php';

// Accès réservé à l'admin pour cette première version
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

// Récupération de tous les dossiers
$dc = new dossierC();
$liste = $dc->listeDossier()->fetchAll();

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
                                Liste des dossiers médicaux
                            </h1>
                        </div>

                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item">
                                        <a href="index.php">Accueil</a>
                                    </li>
                                    <li class="breadcrumb-item active">
                                        Dossiers médicaux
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
                                                Dictionnaire des dossiers médicaux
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
                                                        id="dossier-search"
                                                        class="form-control"
                                                        placeholder="Rechercher un dossier..."
                                                        aria-label="Rechercher un dossier"
                                                        style="width: 220px"
                                                    >

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- Tableau des dossiers -->
                                <div class="card-body p-0">

                                    <div class="table-responsive">

                                        <table class="table table-hover align-middle m-0">

                                            <thead>
                                                <tr>
                                                    <th>ID Dossier</th>
                                                    <th>ID Utilisateur</th>
                                                    <th>Date création</th>
                                                    <th>Groupe sanguin</th>
                                                    <th>Poids</th>
                                                    <th>Taille</th>
                                                    <th>Tension artérielle</th>
                                                    <th>Glycémie</th>
                                                    <th>Fréquence cardiaque</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php if (empty($liste)) { ?>

                                                    <tr>
                                                        <td colspan="9" class="text-center py-4">
                                                            Aucun dossier médical à afficher.
                                                        </td>
                                                    </tr>

                                                <?php } ?>

                                                <?php foreach ($liste as $d) { ?>

                                                    <tr>

                                                        <td>
                                                            <?= htmlspecialchars($d['id_dossier']) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['id_utilisateur']) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars(
                                                                date('d/m/Y', strtotime($d['date_creation']))
                                                            ) ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['groupe_sanguin'] ?? 'Non renseigné') ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['poids'] ?? 'Non renseigné') ?>
                                                            <?= $d['poids'] !== null ? ' kg' : '' ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['taille'] ?? 'Non renseignée') ?>
                                                            <?= $d['taille'] !== null ? ' cm' : '' ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['tension_arterielle'] ?? 'Non renseignée') ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['glycelie'] ?? 'Non renseignée') ?>
                                                        </td>

                                                        <td>
                                                            <?= htmlspecialchars($d['frequence_cardiaque'] ?? 'Non renseignée') ?>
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
                                        dossier(s)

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
