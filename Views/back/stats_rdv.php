<?php
$pageTitle = "Statistiques des rendez-vous";
$currentPage = "stats_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/back/statsRdvC.php';

// 1) seul l'admin peut voir cette page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

// 2) READ : toutes les statistiques viennent du controleur
$stats = new statsRdvC();
$totaux = $stats->totaux();                    // METIER 9
$parMois = $stats->parMois(6);                 // METIER 9
$top = $stats->topMedecins(5);                 // METIER 9
$manques = $stats->tauxManquesParMedecin();    // METIER 10

// 3) donnees des graphiques (JSON sans risque pour le HTML)
$flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
$labelsMois = array_map(fn($m) => date('m/Y', strtotime($m . '-01')), array_keys($parMois));
$e = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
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
                        <div class="col-sm-6"><h1 class="mb-0 fs-3">Statistiques des rendez-vous</h1></div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Statistiques</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <!-- METIER 9 : les 4 chiffres cles -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6"><div class="card text-center h-100"><div class="card-body">
                            <h2 class="mb-0"><?= (int) $totaux['total'] ?></h2><span class="text-muted">Rendez-vous</span></div></div></div>
                        <div class="col-md-3 col-6"><div class="card text-center h-100"><div class="card-body">
                            <h2 class="mb-0 text-success"><?= (int) $totaux['confirme'] ?></h2><span class="text-muted">Confirmés</span></div></div></div>
                        <div class="col-md-3 col-6"><div class="card text-center h-100"><div class="card-body">
                            <h2 class="mb-0 text-danger"><?= (int) $totaux['annule'] ?></h2><span class="text-muted">Annulés</span></div></div></div>
                        <div class="col-md-3 col-6"><div class="card text-center h-100"><div class="card-body">
                            <h2 class="mb-0"><?= $e($totaux['taux_annulation']) ?> %</h2><span class="text-muted">Taux d'annulation</span></div></div></div>
                    </div>

                    <!-- METIER 9 : 2 graphiques -->
                    <div class="row g-3 mb-4">
                        <div class="col-lg-5">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Répartition par statut</h3></div>
                                <div class="card-body"><canvas id="graphStatut" height="220"></canvas></div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Rendez-vous par mois (6 derniers mois)</h3></div>
                                <div class="card-body"><canvas id="graphMois" height="140"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- METIER 9 : top 5 des medecins -->
                        <div class="col-lg-5">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Médecins les plus demandés</h3></div>
                                <div class="card-body p-0">
                                    <table class="table table-hover align-middle m-0">
                                        <thead><tr><th>Médecin</th><th>Spécialité</th><th class="text-end">Rdv</th></tr></thead>
                                        <tbody>
                                            <?php if (empty($top)) { ?>
                                                <tr><td colspan="3" class="text-center">Aucune donnée</td></tr>
                                            <?php } ?>
                                            <?php foreach ($top as $t) { ?>
                                                <tr>
                                                    <td>Dr <?= $e($t['prenom'] . ' ' . $t['nom']) ?></td>
                                                    <td><?= $e($t['specialite']) ?></td>
                                                    <td class="text-end"><strong><?= (int) $t['nb'] ?></strong></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- METIER 10 : taux de rdv manques par medecin -->
                        <div class="col-lg-7">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Taux de rendez-vous manqués par médecin</h3></div>
                                <div class="card-body p-0">
                                    <table class="table table-hover align-middle m-0">
                                        <thead><tr><th>Médecin</th><th class="text-end">Manqués</th><th class="text-end">Total</th><th class="text-end">Taux</th></tr></thead>
                                        <tbody>
                                            <?php if (empty($manques)) { ?>
                                                <tr><td colspan="4" class="text-center">Aucune donnée</td></tr>
                                            <?php } ?>
                                            <?php foreach ($manques as $m) {
                                                // couleur du taux : vert (< 15 %), orange (< 30 %), rouge (30 % et plus)
                                                $couleur = $m['taux'] >= 30 ? 'danger' : ($m['taux'] >= 15 ? 'warning' : 'success');
                                            ?>
                                                <tr>
                                                    <td>Dr <?= $e($m['prenom'] . ' ' . $m['nom']) ?> <small class="text-muted">(<?= $e($m['specialite']) ?>)</small></td>
                                                    <td class="text-end"><?= (int) $m['manques'] ?></td>
                                                    <td class="text-end"><?= (int) $m['total'] ?></td>
                                                    <td class="text-end"><span class="badge text-bg-<?= $couleur ?>"><?= $e($m['taux']) ?> %</span></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer small text-muted">
                                    Manqué = demande restée « en attente » alors que sa date est passée.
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

    <!-- graphiques Chart.js (la bibliotheque est deja chargee par scripts.php) -->
    <script>
        if (typeof Chart !== 'undefined') {
            // camembert : rendez-vous par statut (memes couleurs que les badges)
            new Chart(document.getElementById('graphStatut'), {
                type: 'doughnut',
                data: {
                    labels: ['En attente', 'Confirmé', 'Annulé', 'Terminé'],
                    datasets: [{
                        data: <?= json_encode([(int) $totaux['en_attente'], (int) $totaux['confirme'], (int) $totaux['annule'], (int) $totaux['termine']], $flags) ?>,
                        backgroundColor: ['#ffc107', '#198754', '#dc3545', '#6c757d']
                    }]
                },
                options: { plugins: { legend: { position: 'bottom' } } }
            });

            // barres : rendez-vous par mois
            new Chart(document.getElementById('graphMois'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($labelsMois, $flags) ?>,
                    datasets: [{
                        label: 'Rendez-vous',
                        data: <?= json_encode(array_values($parMois), $flags) ?>,
                        backgroundColor: '#104840'
                    }]
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            });
        }
    </script>
</body>

</html>