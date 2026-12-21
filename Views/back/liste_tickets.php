<?php
$pageTitle = "Liste des Ticket";
$currentPage = "liste_tickets";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ticketC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php'); 
    exit;
}  
//import mta les ticket lkolhom
$liste = (new ticketC())->listeTickets();

$roles = [
    'admin' => ['Administrateur', 'danger'],
    'patient' => ['Patient', 'primary'],
    'medecin' => ['Médecin', 'info'],
    'pharmacie' => ['Pharmacie', 'secondary']
];
$statuts = [
    'nouvelle' => ['Nouvelle', 'secondary'],
    'en_cours' => ['En cours', 'warning'],
    'resolue'  => ['Résolue', 'success']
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
                                                    <h3 class="card-title">Toutes les demandes</h3>
                                                </div>
                                                <div class="col-12 col-md-8">
                                                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                                        <div class="input-group input-group-sm w-auto">
                                                            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                                                            <input type="search" id="ticket-search" class="form-control"
                                                                placeholder="Rechercher" aria-label="Rechercher" style="width: 180px" />
                                                        </div>
                                                        <select id="ticket-statut-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par statut">
                                                            <option value="all">tous les statuts</option>
                                                            <option value="nouvelle">Nouvelle</option>
                                                            <option value="en_cours">En cours</option>
                                                            <option value="resolue">Résolue</option>
                                                        </select>
                                                        <select id="ticket-assigne-filter" class="form-select form-select-sm w-auto" aria-label="Filtrer par assignation">
                                                            <option value="all">toutes les demandes</option>
                                                            <option value="mine">mes demandes</option>
                                                            <option value="none">non assignées</option>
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
                                                            <th>Demandeur</th>
                                                            <th>Profil</th>
                                                            <th>Sujet</th>
                                                            <th>Statut</th>
                                                            <th>Assignée à</th>
                                                            <th>Dernière activité</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (empty($liste)) { ?>
                                                            <tr><td colspan="7" class="text-center">Aucune demande à afficher</td></tr>
                                                        <?php } ?>
                                                        <?php foreach ($liste as $t) { ?>
                                                            <tr data-statut="<?= htmlspecialchars($t['statut'], ENT_QUOTES, 'UTF-8') ?>"
                                                                data-assigne="<?= $t['id_admin_assigne'] === null ? 'none' : ($t['id_admin_assigne'] == $_SESSION['id_utilisateur'] ? 'mine' : 'other') ?>">
                                                                <td>
                                                                    <span class="fw-medium"><?= htmlspecialchars($t['nom'], ENT_QUOTES, 'UTF-8') ?></span><br>
                                                                    <small class="text-body-secondary"><?= htmlspecialchars($t['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                                                </td>
                                                                <td>
                                                                    <?php if ($t['id_utilisateur'] === null) { ?>
                                                                        <span class="badge text-bg-dark">Visiteur</span>
                                                                    <?php } else { ?>
                                                                        <span class="badge text-bg-<?= $roles[$t['role']][1] ?>"><?= $roles[$t['role']][0] ?></span>
                                                                        <small class="text-body-secondary d-block">connecté</small>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($t['non_lu_admin']) { ?>
                                                                        <span class="badge text-bg-danger me-1">Nouveau</span>
                                                                    <?php } ?>
                                                                    <span class="<?= $t['non_lu_admin'] ? 'fw-bold' : '' ?>"><?= htmlspecialchars($t['sujet'], ENT_QUOTES, 'UTF-8') ?></span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge text-bg-<?= $statuts[$t['statut']][1] ?>"><?= $statuts[$t['statut']][0] ?></span>
                                                                </td>
                                                                <td>
                                                                    <?= $t['admin_nom'] ? htmlspecialchars($t['admin_prenom'] . ' ' . $t['admin_nom'], ENT_QUOTES, 'UTF-8') : '<span class="text-body-secondary">Non assignée</span>' ?>
                                                                </td>
                                                                <td><?= date('d/m/Y H:i', strtotime($t['date_activite'])) ?></td>
                                                                <td class="text-end">
                                                                    <a href="detail_ticket.php?id=<?= $t['id_ticket'] ?>" class="btn btn-sm btn-outline-primary"
                                                                        title="Ouvrir" aria-label="Ouvrir la discussion">
                                                                        <i class="bi bi-chat-dots" aria-hidden="true"></i>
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
                                                Total : <?= count($liste) ?> demande(s)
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
    <script src="../assets/js/liste_tickets.js"></script>
</body>

</html>