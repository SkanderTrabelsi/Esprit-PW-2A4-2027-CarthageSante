<?php
$pageTitle = "Inscriptions au don de sang";
$currentPage = "liste_inscriptions_don";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/campagneDonC.php';
require_once '../../Controllers/front/inscriptionDonC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new inscriptionDonC();
$idCampagne = (int) ($_GET['campagne'] ?? 0);
$retour = 'liste_inscriptions_don.php' . ($idCampagne > 0 ? '?campagne=' . $idCampagne : '');

// suppression (modal)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_supprimer'])) {
    $idSuppr = (int) $_POST['id_supprimer'];
    if ($idSuppr > 0) {
        $ctrl->removeInscription($idSuppr);
    }
    header('Location: ' . $retour);
    exit;
}

// changement de statut
$erreurStatut = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_statut'])) {
    $idModif = (int) $_POST['id_statut'];
    if ($idModif > 0) {
        $erreurStatut = $ctrl->updateInscriptionStatut($idModif, $_POST['statut'] ?? '');
    }
    if ($erreurStatut === '') {
        header('Location: ' . $retour);
        exit;
    }
}

$liste = $ctrl->listeInscriptions($idCampagne);
$campagnes = (new campagneDonC())->listeCampagnes()->fetchAll();
$statuts = inscriptionDonC::$statuts;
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
                            <h1 class="mb-0 fs-3">Inscriptions au don de sang</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Inscriptions</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <?php if ($erreurStatut !== ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreurStatut, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <?php if (!empty($_SESSION['don_mail'])): ?>
                        <?php if ($_SESSION['don_mail'] === 'ok'): ?>
                            <div class="alert alert-success">Inscription confirmée : l'email avec le lien vers le QR code a été envoyé au donneur.</div>
                        <?php else: ?>
                            <div class="alert alert-warning">Inscription confirmée, mais l'email n'a pas pu être envoyé (voir la configuration MAIL_* du .env et la migration SQL).</div>
                        <?php endif; ?>
                        <?php unset($_SESSION['don_mail']); ?>
                    <?php endif; ?>
                    

                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-12 col-md-4">
                                            <h3 class="card-title">Liste des inscriptions</h3>
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                <div class="input-group input-group-sm w-auto">
                                                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                                    <input type="search" id="don-search" class="form-control"
                                                           placeholder="Rechercher" aria-label="Rechercher" style="width: 180px" />
                                                </div>
                                                <select id="don-campagne-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par campagne">
                                                    <option value="">toutes les campagnes</option>
                                                    <?php foreach ($campagnes as $c): ?>
                                                        <option value="<?= (int) $c['id_campagne'] ?>" <?= $idCampagne === (int) $c['id_campagne'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($c['titre'], ENT_QUOTES, 'UTF-8') ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <select id="don-statut-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par statut">
                                                    <option value="all" selected>tous les statuts</option>
                                                    <?php foreach ($statuts as $code => $s): ?>
                                                        <option value="<?= $code ?>"><?= $s[0] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>Donneur</th>
                                                    <th>Campagne</th>
                                                    <th>Rendez-vous</th>
                                                    <th>Don</th>
                                                    <th>Dernier don</th>
                                                    <th>Statut</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($liste)): ?>
                                                    <tr><td colspan="7" class="text-center">Aucune inscription à afficher</td></tr>
                                                <?php endif; ?>
                                                <?php foreach ($liste as $i): ?>
                                                    <tr data-statut="<?= htmlspecialchars($i['statut'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <td>
                                                            <span class="fw-medium"><?= htmlspecialchars($i['prenom'] . ' ' . $i['nom'], ENT_QUOTES, 'UTF-8') ?></span><br>
                                                            <small class="text-body-secondary"><?= htmlspecialchars($i['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                                        </td>
                                                        <td><?= htmlspecialchars($i['titre'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td><?= date('d/m/Y', strtotime($i['date_rdv'])) ?> à <?= substr($i['heure_rdv'], 0, 5) ?></td>
                                                        <td>
                                                            <?= htmlspecialchars(inscriptionDonC::$types[$i['type_don']] ?? $i['type_don'], ENT_QUOTES, 'UTF-8') ?><br>
                                                            <small class="text-body-secondary"><?= htmlspecialchars(inscriptionDonC::$natures[$i['nature_don']] ?? $i['nature_don'], ENT_QUOTES, 'UTF-8') ?></small>
                                                        </td>
                                                        <td>
                                                            <?php if ($i['deja_donne']): ?>
                                                                <?= $i['date_dernier_don'] ? date('d/m/Y', strtotime($i['date_dernier_don'])) : '-' ?>
                                                                <?php if (!empty($i['lieu_dernier_don'])): ?>
                                                                    <br><small class="text-body-secondary"><?= htmlspecialchars($i['lieu_dernier_don'], ENT_QUOTES, 'UTF-8') ?></small>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-body-secondary">Premier don</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><span class="badge text-bg-<?= $statuts[$i['statut']][1] ?>"><?= $statuts[$i['statut']][0] ?></span></td>
                                                        <td class="text-end">
                                                            <div class="btn-group btn-group-sm">
                                                                <?php if ($i['statut'] === 'en_attente'): ?>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $i['id_inscription'] ?>">
                                                                        <input type="hidden" name="statut" value="confirmee">
                                                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Confirmer" aria-label="Confirmer">
                                                                            <i class="bi bi-check-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                <?php endif; ?>
                                                                <?php if (in_array($i['statut'], ['en_attente', 'confirmee'], true)): ?>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $i['id_inscription'] ?>">
                                                                        <input type="hidden" name="statut" value="effectuee">
                                                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Don effectué" aria-label="Don effectué">
                                                                            <i class="bi bi-droplet-fill" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                    <form action="" method="post" class="d-inline">
                                                                        <input type="hidden" name="id_statut" value="<?= (int) $i['id_inscription'] ?>">
                                                                        <input type="hidden" name="statut" value="annulee">
                                                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Annuler" aria-label="Annuler">
                                                                            <i class="bi bi-slash-circle" aria-hidden="true"></i>
                                                                        </button>
                                                                    </form>
                                                                <?php endif; ?>
                                                                <button type="button" class="btn btn-outline-danger"
                                                                        data-bs-toggle="modal" data-bs-target="#modal-delete-don"
                                                                        data-id="<?= (int) $i['id_inscription'] ?>"
                                                                        data-nom="l'inscription de <?= htmlspecialchars($i['prenom'] . ' ' . $i['nom'], ENT_QUOTES, 'UTF-8') ?>"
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
                                        Total : <?= count($liste) ?> inscription(s)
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
                                    <h5 class="modal-title" id="modal-delete-don-label">Supprimer une inscription</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer <strong id="nom-supprimer"></strong> ?</p>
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
