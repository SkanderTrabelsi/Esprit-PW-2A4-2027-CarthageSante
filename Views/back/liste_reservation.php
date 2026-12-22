<?php
$pageTitle = "Liste des réservations";
$currentPage = "liste_reservation";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/reservationC.php';

//el admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}
(new reservationC())->annulerNonRetirees();

$liste = (new reservationC())->listeToutesReservations();
$statutInitial = $_GET['statut'] ?? 'all';

$statuts = [
    'en_attente' => ['En attente', 'warning'],
    'confirmee'  => ['Confirmée', 'success'],
    'refusee'    => ['Refusée', 'danger'],
    'retiree'    => ['Retirée', 'primary'],
    'annulee'    => ['Annulée', 'secondary']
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
            <!--begin::App Content Header-->
                <div class="app-content-header">
                    <!--begin::Container--> 
                    <div class="container-fluid">
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-sm-6">
                                <h1 class="mb-0 fs-3">Liste de tous les tickets de support</h1>
                            </div>
                            <div class="col-sm-6">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Tickets</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content Header-->
            <!--begin::App Content-->
                <div class="app-content">
                    <!--begin::Container-->
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <div class="row g-2 align-items-center">
                                                <div class="col-12 col-md-4">
                                                    <h3 class="card-title">Toutes les réservations</h3>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                        <div class="input-group input-group-sm w-auto">
                                                            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                                            <input type="search" id="reservation-search" class="form-control"
                                                                placeholder="Rechercher" aria-label="Rechercher" style="width: 180px" />
                                                        </div>
                                                        <select id="reservation-statut-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par statut">
                                                            <option value="all">tous les statuts</option>
                                                            <?php foreach ($statuts as $cle => $s) { ?>
                                                                <option value="<?= $cle ?>" <?= $statutInitial === $cle ? 'selected' : '' ?>><?= $s[0] ?></option>
                                                            <?php } ?>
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
                                                            <th>Date</th>
                                                            <th>Pharmacie</th>
                                                            <th>Patient</th>
                                                            <th>Médicament</th>
                                                            <th class="text-end">Qté</th>
                                                            <th class="text-end">Total</th>
                                                            <th>Statut</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (empty($liste)) { ?>
                                                            <tr><td colspan="8" class="text-center">Aucune réservation à afficher</td></tr>
                                                        <?php } ?>
                                                        <?php foreach ($liste as $r) { ?>
                                                            <?php $retard = ($r['statut'] === 'en_attente' && strtotime($r['date_creation']) < time() - 15 * 3600); ?>
                                                            <tr data-statut="<?= htmlspecialchars($r['statut'], ENT_QUOTES, 'UTF-8') ?>">
                                                                <td><?= date('d/m/Y H:i', strtotime($r['date_creation'])) ?></td>
                                                                <td>
                                                                    <span class="fw-medium"><?= htmlspecialchars($r['nom_officine'], ENT_QUOTES, 'UTF-8') ?></span><br>
                                                                    <small class="text-body-secondary"><?= htmlspecialchars($r['ville'], ENT_QUOTES, 'UTF-8') ?></small>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($r['prenom_patient'] . ' ' . $r['nom_patient'], ENT_QUOTES, 'UTF-8') ?><br>
                                                                    <small class="text-body-secondary"><?= htmlspecialchars($r['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                                                </td>
                                                                <td><?= htmlspecialchars($r['medicament'], ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td class="text-end"><?= (int) $r['quantite'] ?></td>
                                                                <td class="text-end"><?= number_format((float) $r['quantite'] * (float) $r['prix_unitaire'], 3, ',', ' ') ?> DT</td>
                                                                <td>
                                                                    <span class="badge text-bg-<?= $statuts[$r['statut']][1] ?>"><?= $statuts[$r['statut']][0] ?></span>
                                                                    <?php if ($retard) { ?>
                                                                        <span class="badge text-bg-danger" title="Sans réponse depuis plus de 15 h">+ de 15 h</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td class="text-end">
                                                                    <a href="modif_user.php?id=<?= (int) $r['id_user_pharmacie'] ?>" class="btn btn-sm btn-outline-primary"
                                                                        title="Voir le compte de la pharmacie" aria-label="Voir le compte de la pharmacie">
                                                                        <i class="bi bi-shop" aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer clearfix">
                                            <div class="float-start pt-1 fs-7 text-body-secondary">
                                                Total : <?= count($liste) ?> réservation(s)
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content-->
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/liste_reservation.js"></script>
</body>

</html>