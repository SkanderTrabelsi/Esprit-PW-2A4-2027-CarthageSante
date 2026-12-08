<?php
$pageTitle = "Campagnes de don de sang";
$currentPage = "liste_campagnes";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/campagneDonC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new campagneDonC();

// suppression (modal)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_supprimer'])) {
    $idSuppr = (int) $_POST['id_supprimer'];
    if ($idSuppr > 0) {
        $ctrl->removeCampagne($idSuppr);
    }
    header('Location: liste_campagnes.php?suppr=1');
    exit;
}

// changement de statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_statut'])) {
    $idModif = (int) $_POST['id_statut'];
    if ($idModif > 0) {
        $ctrl->updateCampagneStatut($idModif, $_POST['statut'] ?? '');
    }
    header('Location: liste_campagnes.php');
    exit;
}

$liste = $ctrl->listeCampagnes()->fetchAll();
$stats = $ctrl->statistiques();
$statuts = campagneDonC::$statuts;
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
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Campagnes de don de sang</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Campagnes</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <?php if (isset($_GET['ajout'])): ?>
                        <div class="alert alert-success">La campagne a bien été créée.</div>
                    <?php elseif (isset($_GET['modif'])): ?>
                        <div class="alert alert-success">La campagne a bien été modifiée.</div>
                    <?php elseif (isset($_GET['suppr'])): ?>
                        <div class="alert alert-info">La campagne a été supprimée.</div>
                    <?php endif; ?>

                    <!-- petites statistiques -->
                    <div class="row">
                        <div class="col-6 col-lg-3">
                            <div class="small-box text-bg-primary">
                                <div class="inner"><h3><?= (int) $stats['total_campagnes'] ?></h3><p>Campagnes</p></div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="small-box text-bg-success">
                                <div class="inner"><h3><?= (int) $stats['campagnes_ouvertes'] ?></h3><p>Campagnes ouvertes</p></div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="small-box text-bg-warning">
                                <div class="inner"><h3><?= (int) $stats['total_inscriptions'] ?></h3><p>Inscriptions actives</p></div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3">
                            <div class="small-box text-bg-danger">
                                <div class="inner"><h3><?= (int) $stats['dons_effectues'] ?></h3><p>Dons effectués</p></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-12 col-md-4">
                                            <h3 class="card-title">Liste des campagnes</h3>
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                <div class="input-group input-group-sm w-auto">
                                                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                                    <input type="search" id="don-search" class="form-control"
                                                           placeholder="Rechercher" aria-label="Rechercher" style="width: 180px" />
                                                </div>
                                                <select id="don-statut-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par statut">
                                                    <option value="all" selected>tous les statuts</option>
                                                    <?php foreach ($statuts as $code => $s): ?>
                                                        <option value="<?= $code ?>"><?= $s[0] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <a href="add_campagne.php" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Ajouter une campagne
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>Campagne</th>
                                                    <th>Date</th>
                                                    <th>Lieu</th>
                                                    <th>Places</th>
                                                    <th>Statut</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($liste)): ?>
                                                    <tr><td colspan="6" class="text-center">Aucune campagne à afficher</td></tr>
                                                <?php endif; ?>
                                                <?php foreach ($liste as $c): ?>
                                                    <tr data-statut="<?= htmlspecialchars($c['statut'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <td>
                                                            <span class="fw-medium"><?= htmlspecialchars($c['titre'], ENT_QUOTES, 'UTF-8') ?></span><br>
                                                            <small class="text-body-secondary"><?= htmlspecialchars($c['organisateur'], ENT_QUOTES, 'UTF-8') ?></small>
                                                        </td>
                                                        <td>
                                                            <?= date('d/m/Y', strtotime($c['date_campagne'])) ?><br>
                                                            <small class="text-body-secondary"><?= substr($c['heure_debut'], 0, 5) ?> - <?= substr($c['heure_fin'], 0, 5) ?></small>
                                                        </td>
                                                        <td><?= htmlspecialchars($c['lieu'] . ', ' . $c['ville'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td>
                                                            <a href="liste_inscriptions_don.php?campagne=<?= (int) $c['id_campagne'] ?>">
                                                                <?= (int) $c['nb_inscrits'] ?> / <?= (int) $c['nb_places'] ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge text-bg-<?= $statuts[$c['statut']][1] ?>"><?= $statuts[$c['statut']][0] ?></span>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="btn-group btn-group-sm">
                                                                <!-- inscrits -->
                                                                <a href="liste_inscriptions_don.php?campagne=<?= (int) $c['id_campagne'] ?>"
                                                                   class="btn btn-outline-info" title="Voir les inscrits" aria-label="Voir les inscrits">
                                                                    <i class="bi bi-people" aria-hidden="true"></i>
                                                                </a>
                                                                <!-- modifier -->
                                                                <a href="modif_campagne.php?id=<?= (int) $c['id_campagne'] ?>"
                                                                   class="btn btn-outline-rose" title="Modifier" aria-label="Modifier">
                                                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                                                </a>
                                                                <!-- statut rapide -->
                                                                <?php if ($c['statut'] === 'prevue'): ?>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $c['id_campagne'] ?>">
                                                                        <input type="hidden" name="statut" value="en_cours">
                                                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Démarrer" aria-label="Démarrer">
                                                                            <i class="bi bi-play-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                <?php elseif ($c['statut'] === 'en_cours'): ?>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $c['id_campagne'] ?>">
                                                                        <input type="hidden" name="statut" value="terminee">
                                                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Terminer" aria-label="Terminer">
                                                                            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                <?php endif; ?>
                                                                <?php if (in_array($c['statut'], ['prevue', 'en_cours'], true)): ?>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $c['id_campagne'] ?>">
                                                                        <input type="hidden" name="statut" value="annulee">
                                                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Annuler la campagne" aria-label="Annuler la campagne">
                                                                            <i class="bi bi-slash-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                <?php endif; ?>
                                                                <!-- supprimer -->
                                                                <button type="button" class="btn btn-outline-danger"
                                                                        data-bs-toggle="modal" data-bs-target="#modal-delete-don"
                                                                        data-id="<?= (int) $c['id_campagne'] ?>"
                                                                        data-nom="<?= htmlspecialchars($c['titre'], ENT_QUOTES, 'UTF-8') ?>"
                                                                        title="Supprimer" aria-label="Supprimer">
                                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer clearfix">
                                    <div class="float-start pt-1 fs-7 text-body-secondary">
                                        Total : <?= count($liste) ?> campagne(s)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- modal de suppression -->
                    <div class="modal fade" id="modal-delete-don" tabindex="-1" aria-labelledby="modal-delete-don-label" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modal-delete-don-label">Supprimer une campagne</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-0">
                                        Êtes-vous sûr de vouloir supprimer <strong id="nom-supprimer"></strong> ?
                                        Toutes les inscriptions liées seront définitivement perdues.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <form method="post" action="" class="d-flex gap-2">
                                        <input type="hidden" name="id_supprimer" id="id-supprimer" value="">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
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
    <script src="../assets/js/don_admin.js"></script>
</body>

</html>
