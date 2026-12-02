<?php
$pageTitle = "Liste des rendez-vous";
$currentPage = "liste_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new rendez_vousC();

// 2) DELETE : suppression definitive d'un rdv (formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_supprimer'])) {
    $idSuppr = (int) $_POST['id_supprimer'];
    if ($idSuppr > 0) {
        $ctrl->removeRdv($idSuppr);
    }
    header('Location: liste_rdv.php');
    exit;
}

// 3) READ : tous les rdv
$liste = $ctrl->listeRdv();

// 4) nom + couleur de chaque statut (pour les badges)
$statuts = [
    'en_attente' => ['En attente', 'warning'],
    'confirme' => ['Confirmé', 'success'],
    'annule' => ['Annulé', 'danger'],
    'termine' => ['Terminé', 'secondary']
];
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
                            <h1 class="mb-0 fs-3">Liste des rendez-vous</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Rendez-vous</li>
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
                            <h3 class="card-title">Tous les rendez-vous</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Patient</th>
                                            <th>Médecin</th>
                                            <th>Type</th>
                                            <th>Statut</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($liste)) { ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun rendez-vous à afficher</td>
                                            </tr>
                                        <?php } ?>

                                        <?php foreach ($liste as $r) { ?>
                                            <tr>
                                                <td><?= date('d/m/Y H:i', strtotime($r['date_rendez_vous'])) ?></td>
                                                <td><?= htmlspecialchars($r['patient_prenom'] . ' ' . $r['patient_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td>
                                                    Dr <?= htmlspecialchars($r['medecin_prenom'] . ' ' . $r['medecin_nom'], ENT_QUOTES, 'UTF-8') ?>
                                                    <small class="text-muted">(<?= htmlspecialchars($r['specialite'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                                </td>
                                                <td><?= $r['type_rendez_vous'] === 'en_ligne' ? 'En ligne' : 'Cabinet' ?></td>
                                                <td><span class="badge text-bg-<?= $statuts[$r['statut']][1] ?>"><?= $statuts[$r['statut']][0] ?></span></td>
                                                <td class="text-end">
                                                    <!-- Supprimer (POST + confirmation) -->
                                                    <form action="" method="post" class="d-inline"
                                                        onsubmit="return confirm('Supprimer définitivement ce rendez-vous ?')">
                                                        <input type="hidden" name="id_supprimer" value="<?= $r['id_rendez_vous'] ?>">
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
                    </div>
                </div>
            </div>

        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>
