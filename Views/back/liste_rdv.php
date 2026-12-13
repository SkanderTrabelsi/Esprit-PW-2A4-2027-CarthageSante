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
$ctrl->terminerAuto();   // METIER 6

// 2) DELETE (suppression definitive) et UPDATE (changer le statut) : formulaires POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id_supprimer'])) {
        $idSuppr = (int) $_POST['id_supprimer'];
        if ($idSuppr > 0) {
            $ctrl->removeRdv($idSuppr);
        }
    } elseif (isset($_POST['id_statut'])) {
        $ctrl->changerStatutAdmin((int) $_POST['id_statut'], $_POST['nouveau_statut'] ?? '');
    }
    header('Location: liste_rdv.php');
    exit;

}

// 3) METIER 1 : filtres de recherche (lus dans l'URL, valides un par un)
$filtres = [
    'q' => trim($_GET['q'] ?? ''),
    'statut' => in_array($_GET['statut'] ?? '', ['en_attente', 'confirme', 'annule', 'termine'], true) ? $_GET['statut'] : '',
    'type' => in_array($_GET['type'] ?? '', ['cabinet', 'en_ligne'], true) ? $_GET['type'] : '',
    'd1' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['d1'] ?? '') ? $_GET['d1'] : '',
    'd2' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['d2'] ?? '') ? $_GET['d2'] : ''
];
// si les dates sont dans le mauvais ordre, on les echange
if ($filtres['d1'] !== '' && $filtres['d2'] !== '' && $filtres['d1'] > $filtres['d2']) {
    [$filtres['d1'], $filtres['d2']] = [$filtres['d2'], $filtres['d1']];
}

// 3b) METIER 4 : pagination (10 rdv par page)
$parPage = 10;
$total = $ctrl->compterRdv($filtres);
$nbPages = max(1, (int) ceil($total / $parPage));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $nbPages);

// 3c) READ : les rdv de la page demandee
$liste = $ctrl->rechercherRdv($filtres, $page, $parPage);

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
                                                <!-- METIER 1 : recherche multicritere (formulaire GET) -->
                        <form method="get" class="row g-2 p-3 border-bottom">
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control" placeholder="Médecin ou spécialité"
                                    value="<?= htmlspecialchars($filtres['q'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="statut" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <?php foreach ($statuts as $valeur => $infos) { ?>
                                        <option value="<?= $valeur ?>" <?= $filtres['statut'] === $valeur ? 'selected' : '' ?>><?= $infos[0] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="type" class="form-select">
                                    <option value="">Tous les types</option>
                                    <option value="cabinet" <?= $filtres['type'] === 'cabinet' ? 'selected' : '' ?>>Cabinet</option>
                                    <option value="en_ligne" <?= $filtres['type'] === 'en_ligne' ? 'selected' : '' ?>>En ligne</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="d1" class="form-control" title="Du" value="<?= $filtres['d1'] ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="d2" class="form-control" title="Au" value="<?= $filtres['d2'] ?>">
                            </div>
                            <div class="col-md-1 d-grid">
                                <button type="submit" class="btn btn-carthage">OK</button>
                            </div>
                            <div class="col-12">
                                <a href="liste_rdv.php" class="small">Réinitialiser les filtres</a>
                            </div>
                        </form>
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
                                                <a href="historique_rdv.php?id=<?= (int) $r['id_rendez_vous'] ?>" class="small">Historique</a>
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
                                                <td>
                                                  <!-- UPDATE : l'admin change le statut (le formulaire part quand on choisit) -->
                                                  <form action="" method="post" class="m-0">
                                                         <input type="hidden" name="id_statut" value="<?= $r['id_rendez_vous'] ?>">
                                                        <select name="nouveau_statut" class="form-select form-select-sm" onchange="this.form.submit()">
                                                        <?php foreach ($statuts as $valeur => $infos) { ?>
                                                         <option value="<?= $valeur ?>" <?= $r['statut'] === $valeur ? 'selected' : '' ?>><?= $infos[0] ?></option>
                                                          <?php } ?>
                                                        </select>
                                                 </form>
                                               </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                                                <!-- METIER 4 : pagination (les filtres sont conserves dans les liens) -->
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <span><?= $total ?> rendez-vous - page <?= $page ?> / <?= $nbPages ?></span>
                            <div>
                                <?php if ($page > 1) { ?>
                                    <a class="btn btn-sm btn-carthage-outline"
                                        href="?<?= http_build_query(array_merge($filtres, ['page' => $page - 1])) ?>">Précédent</a>
                                <?php } ?>
                                <?php if ($page < $nbPages) { ?>
                                    <a class="btn btn-sm btn-carthage-outline"
                                        href="?<?= http_build_query(array_merge($filtres, ['page' => $page + 1])) ?>">Suivant</a>
                                <?php } ?>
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
