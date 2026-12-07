<?php
$pageTitle = "Historique du don de sang";
$currentPage = "historique_don";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/historiqueDonC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new historiqueDonC();
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$fdate = fn($d) => $d ? date('d/m/Y', strtotime($d)) : '-';

$tab = in_array($_GET['tab'] ?? '', ['campagnes', 'inscriptions', 'stats'], true) ? $_GET['tab'] : 'campagnes';
$villes = $ctrl->listeVilles();

// --- filtres (GET) ---
$fVille = trim($_GET['ville'] ?? '');
$fEtat = array_key_exists($_GET['etat'] ?? '', historiqueDonC::$etats) ? $_GET['etat'] : '';
$fStatut = array_key_exists($_GET['statut'] ?? '', inscriptionDonC::$statuts) ? $_GET['statut'] : '';
$fCampagne = (int) ($_GET['id_campagne'] ?? 0);
$fQ = trim($_GET['q'] ?? '');

if ($tab === 'campagnes') {
    $campagnes = $ctrl->historiqueCampagnes($fVille, $fEtat);
} elseif ($tab === 'inscriptions') {
    $campagnesFiltre = $ctrl->listeCampagnesSimple();
    $inscriptions = $ctrl->historiqueInscriptions([
        'statut' => $fStatut, 'id_campagne' => $fCampagne, 'ville' => $fVille, 'q' => $fQ
    ]);
} else {
    $st = $ctrl->statistiques();
    $t = $st['totaux'];
    $parCampagnes = historiqueDonC::classer($st['villes'], 'nb_campagnes', 'nb_inscrits');
    $parInscrits = historiqueDonC::classer($st['villes'], 'nb_inscrits', 'nb_campagnes');
    $topCampagnes = historiqueDonC::classer($st['campagnes'], 'nb_inscrits', 'taux');
    $meilleurTaux = historiqueDonC::classer($st['campagnes'], 'taux', 'nb_inscrits');
    $tauxAnnul = ((int) $t['nb_inscriptions'] > 0) ? round($t['nb_annulees'] / $t['nb_inscriptions'] * 100) : 0;

    // les "records" affiches en haut
    $records = [
        ['Ville avec le plus de campagnes', $parCampagnes[0]['ville'] ?? '-',
            isset($parCampagnes[0]) ? $parCampagnes[0]['nb_campagnes'] . ' campagne(s)' : '', 'bi-geo-alt'],
        ['Ville avec le plus d\'inscrits', $parInscrits[0]['ville'] ?? '-',
            isset($parInscrits[0]) ? $parInscrits[0]['nb_inscrits'] . ' inscrit(s)' : '', 'bi-people'],
        ['Campagne la plus demandée', $topCampagnes[0]['titre'] ?? '-',
            isset($topCampagnes[0]) ? $topCampagnes[0]['nb_inscrits'] . ' inscrit(s) - ' . $topCampagnes[0]['ville'] : '', 'bi-trophy'],
        ['Campagne la mieux remplie', $meilleurTaux[0]['titre'] ?? '-',
            isset($meilleurTaux[0]) ? $meilleurTaux[0]['taux'] . ' % de remplissage' : '', 'bi-droplet-fill']
    ];
}

//garde le filtre ville entre les onglets
function lienOnglet(string $tab): string{
    return 'historique_don.php?tab=' . $tab;
}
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
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Historique du don de sang</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                    <li class="breadcrumb-item"><a href="liste_campagnes.php">campagnes</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">historique</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!--begin::App Content-->
            <div class="app-content">
                <div class="container-fluid">

                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item"><a class="nav-link <?= $tab === 'campagnes' ? 'active' : '' ?>" href="<?= lienOnglet('campagnes') ?>">Campagnes</a></li>
                        <li class="nav-item"><a class="nav-link <?= $tab === 'inscriptions' ? 'active' : '' ?>" href="<?= lienOnglet('inscriptions') ?>">Inscriptions</a></li>
                        <li class="nav-item"><a class="nav-link <?= $tab === 'stats' ? 'active' : '' ?>" href="<?= lienOnglet('stats') ?>">Statistiques</a></li>
                    </ul>

                    <?php if ($tab === 'campagnes') { ?>
                        <!-- ===================== CAMPAGNES ===================== -->
                        <form method="get" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="campagnes">
                            <div class="col-md-3">
                                <select name="ville" class="form-select" aria-label="Ville">
                                    <option value="">Toutes les villes</option>
                                    <?php foreach ($villes as $v) { ?>
                                        <option value="<?= $h($v) ?>" <?= $fVille === $v ? 'selected' : '' ?>><?= $h($v) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="etat" class="form-select" aria-label="État">
                                    <option value="">Tous les états</option>
                                    <?php foreach (historiqueDonC::$etats as $cle => $lib) { ?>
                                        <option value="<?= $cle ?>" <?= $fEtat === $cle ? 'selected' : '' ?>><?= $lib[0] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-auto">
                                <button class="btn btn-primary" type="submit">Filtrer</button>
                                <a class="btn btn-outline-secondary" href="<?= lienOnglet('campagnes') ?>">Réinitialiser</a>
                            </div>
                        </form>

                        <div class="card mb-4">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle m-0">
                                        <thead>
                                            <tr>
                                                <th>Campagne</th>
                                                <th>Lieu</th>
                                                <th>Début</th>
                                                <th>Fin</th>
                                                <th>État</th>
                                                <th>Inscriptions</th>
                                                <th>Places</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($campagnes)) { ?>
                                                <tr><td colspan="8" class="text-center">Aucune campagne</td></tr>
                                            <?php } ?>
                                            <?php foreach ($campagnes as $c) {
                                                $actifs = (int) $c['nb_total'] - (int) $c['nb_annulees'];
                                                $lib = historiqueDonC::$etats[$c['etat']];
                                            ?>
                                                <tr>
                                                    <td>
                                                        <span class="fw-medium"><?= $h($c['titre']) ?></span><br>
                                                        <small class="text-body-secondary"><?= $h($c['organisateur']) ?></small>
                                                    </td>
                                                    <td><?= $h($c['lieu']) ?><br><small class="text-body-secondary"><?= $h($c['ville']) ?></small></td>
                                                    <td><?= $fdate($c['date_campagne']) ?><br><small class="text-body-secondary"><?= substr($c['heure_debut'], 0, 5) ?></small></td>
                                                    <td><?= $fdate($c['date_campagne']) ?><br><small class="text-body-secondary"><?= substr($c['heure_fin'], 0, 5) ?></small></td>
                                                    <td><span class="badge text-bg-<?= $lib[1] ?>"><?= $lib[0] ?></span></td>
                                                    <td>
                                                        <strong><?= (int) $c['nb_total'] ?></strong> au total<br>
                                                        <small>
                                                            <span class="text-warning-emphasis"><?= (int) $c['nb_attente'] ?> en attente</span> ·
                                                            <span class="text-success"><?= (int) $c['nb_confirmees'] ?> confirmée(s)</span> ·
                                                            <span class="text-info-emphasis"><?= (int) $c['nb_effectuees'] ?> effectuée(s)</span> ·
                                                            <span class="text-danger"><?= (int) $c['nb_annulees'] ?> annulée(s)</span>
                                                        </small>
                                                    </td>
                                                    <td><?= $actifs ?> / <?= (int) $c['nb_places'] ?></td>
                                                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="liste_inscriptions_don.php?campagne=<?= (int) $c['id_campagne'] ?>">Inscrits</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer text-body-secondary fs-7">Total : <?= count($campagnes) ?> campagne(s)</div>
                        </div>

                    <?php } elseif ($tab === 'inscriptions') { ?>
                        <!-- ===================== INSCRIPTIONS ===================== -->
                        <form method="get" class="row g-2 mb-3">
                            <input type="hidden" name="tab" value="inscriptions">
                            <div class="col-md-3">
                                <input type="search" name="q" class="form-control" placeholder="Nom, prénom ou email" value="<?= $h($fQ) ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="statut" class="form-select" aria-label="Statut">
                                    <option value="">Tous les statuts</option>
                                    <?php foreach (inscriptionDonC::$statuts as $cle => $lib) { ?>
                                        <option value="<?= $cle ?>" <?= $fStatut === $cle ? 'selected' : '' ?>><?= $lib[0] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="id_campagne" class="form-select" aria-label="Campagne">
                                    <option value="0">Toutes les campagnes</option>
                                    <?php foreach ($campagnesFiltre as $c) { ?>
                                        <option value="<?= (int) $c['id_campagne'] ?>" <?= $fCampagne === (int) $c['id_campagne'] ? 'selected' : '' ?>>
                                            <?= $h($c['titre']) ?> (<?= $fdate($c['date_campagne']) ?>)
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="ville" class="form-select" aria-label="Ville">
                                    <option value="">Toutes les villes</option>
                                    <?php foreach ($villes as $v) { ?>
                                        <option value="<?= $h($v) ?>" <?= $fVille === $v ? 'selected' : '' ?>><?= $h($v) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-auto">
                                <button class="btn btn-primary" type="submit">Filtrer</button>
                                <a class="btn btn-outline-secondary" href="<?= lienOnglet('inscriptions') ?>">Réinitialiser</a>
                            </div>
                        </form>

                        <div class="card mb-4">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle m-0">
                                        <thead>
                                            <tr>
                                                <th>Donneur</th>
                                                <th>Campagne</th>
                                                <th>Rendez-vous</th>
                                                <th>Don</th>
                                                <th>Statut</th>
                                                <th>Inscrit le</th>
                                                <th>Confirmé le</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($inscriptions)) { ?>
                                                <tr><td colspan="7" class="text-center">Aucune inscription</td></tr>
                                            <?php } ?>
                                            <?php foreach ($inscriptions as $i) {
                                                $lib = inscriptionDonC::$statuts[$i['statut']];
                                            ?>
                                                <tr>
                                                    <td>
                                                        <span class="fw-medium"><?= $h($i['prenom'] . ' ' . $i['nom']) ?></span><br>
                                                        <small class="text-body-secondary"><?= $h($i['email']) ?></small>
                                                    </td>
                                                    <td><?= $h($i['titre']) ?><br><small class="text-body-secondary"><?= $h($i['ville']) ?></small></td>
                                                    <td><?= $fdate($i['date_rdv']) ?><br><small class="text-body-secondary"><?= substr($i['heure_rdv'], 0, 5) ?></small></td>
                                                    <td><?= $h(inscriptionDonC::$types[$i['type_don']] ?? $i['type_don']) ?><br><small class="text-body-secondary"><?= $h(inscriptionDonC::$natures[$i['nature_don']] ?? $i['nature_don']) ?></small></td>
                                                    <td><span class="badge text-bg-<?= $lib[1] ?>"><?= $lib[0] ?></span></td>
                                                    <td><?= $i['date_inscription'] ? date('d/m/Y H:i', strtotime($i['date_inscription'])) : '-' ?></td>
                                                    <td><?= !empty($i['date_confirmation']) ? date('d/m/Y H:i', strtotime($i['date_confirmation'])) : '-' ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer text-body-secondary fs-7">Total : <?= count($inscriptions) ?> inscription(s)</div>
                        </div>

                    <?php } else { ?>
                        <!-- ===================== STATISTIQUES ===================== -->
                        <div class="row">
                            <?php foreach ($records as $r) { ?>
                                <div class="col-md-6 col-xl-3 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="text-body-secondary fs-7"><i class="bi <?= $r[3] ?> me-1"></i><?= $h($r[0]) ?></div>
                                            <div class="fs-5 fw-bold"><?= $h($r[1]) ?></div>
                                            <div class="text-body-secondary fs-7"><?= $h($r[2]) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="row">
                            <?php foreach ([
                                ['Campagnes', $t['nb_campagnes']],
                                ['Inscriptions', $t['nb_inscriptions']],
                                ['Donneurs différents', $t['nb_donneurs']],
                                ['Taux d\'annulation', $tauxAnnul . ' %']
                            ] as $k) { ?>
                                <div class="col-6 col-xl-3 mb-3">
                                    <div class="card text-center h-100">
                                        <div class="card-body">
                                            <div class="fs-3 fw-bold"><?= $h($k[1]) ?></div>
                                            <div class="text-body-secondary"><?= $h($k[0]) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header"><h3 class="card-title">Villes (campagnes / inscrits)</h3></div>
                                    <div class="card-body p-0">
                                        <table class="table m-0">
                                            <thead><tr><th>Ville</th><th>Campagnes</th><th>Inscrits</th></tr></thead>
                                            <tbody>
                                                <?php if (empty($parInscrits)) { ?><tr><td colspan="3" class="text-center">Aucune donnée</td></tr><?php } ?>
                                                <?php foreach ($parInscrits as $v) { ?>
                                                    <tr><td><?= $h($v['ville']) ?></td><td><?= (int) $v['nb_campagnes'] ?></td><td><?= (int) $v['nb_inscrits'] ?></td></tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header"><h3 class="card-title">Top campagnes (par inscrits)</h3></div>
                                    <div class="card-body p-0">
                                        <table class="table m-0 align-middle">
                                            <thead><tr><th>Campagne</th><th>Inscrits</th><th style="width:35%">Remplissage</th></tr></thead>
                                            <tbody>
                                                <?php if (empty($topCampagnes)) { ?><tr><td colspan="3" class="text-center">Aucune donnée</td></tr><?php } ?>
                                                <?php foreach (array_slice($topCampagnes, 0, 10) as $c) { ?>
                                                    <tr>
                                                        <td><?= $h($c['titre']) ?><br><small class="text-body-secondary"><?= $h($c['ville']) ?> - <?= $fdate($c['date_campagne']) ?></small></td>
                                                        <td><?= (int) $c['nb_inscrits'] ?> / <?= (int) $c['nb_places'] ?></td>
                                                        <td>
                                                            <div class="progress" role="progressbar" aria-valuenow="<?= min(100, (int) $c['taux']) ?>" aria-valuemin="0" aria-valuemax="100" style="height:8px">
                                                                <div class="progress-bar bg-danger" style="width: <?= min(100, (int) $c['taux']) ?>%"></div>
                                                            </div>
                                                            <small><?= (int) $c['taux'] ?> %</small>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header"><h3 class="card-title">Inscriptions par statut</h3></div>
                                    <div class="card-body p-0">
                                        <table class="table m-0">
                                            <tbody>
                                                <?php foreach (inscriptionDonC::$statuts as $cle => $lib) { ?>
                                                    <tr>
                                                        <td><span class="badge text-bg-<?= $lib[1] ?>"><?= $lib[0] ?></span></td>
                                                        <td class="text-end"><?= (int) ($st['statuts'][$cle] ?? 0) ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header"><h3 class="card-title">Types de don (hors annulées)</h3></div>
                                    <div class="card-body p-0">
                                        <table class="table m-0">
                                            <tbody>
                                                <?php if (empty($st['types'])) { ?><tr><td class="text-center">Aucune donnée</td></tr><?php } ?>
                                                <?php foreach ($st['types'] as $type => $n) { ?>
                                                    <tr><td><?= $h(inscriptionDonC::$types[$type] ?? $type) ?></td><td class="text-end"><?= (int) $n ?></td></tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>
