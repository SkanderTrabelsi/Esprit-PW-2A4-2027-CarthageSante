<?php
/**
 * Views/back/stats_forum.php
 * Tableau de bord admin : meilleurs posts et meilleures réponses (likes / dislikes).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/back/StatsForumController.php';

// Accès réservé aux administrateurs
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

// ?limite=5|10|20 (liste blanche)
$limite = (int) ($_GET['limite'] ?? 10);
if (!in_array($limite, [5, 10, 20], true)) {
    $limite = 10;
}

$stats     = new StatsForumController();
$totaux    = $stats->totaux();
$topPosts  = $stats->meilleurs_posts($limite);
$topReps   = $stats->meilleures_reponses($limite);

// Données du graphique (5 premiers posts)
$graph = array_slice($topPosts, 0, 5);
$labels   = array_map(fn($p) => '#' . $p['id_post'] . ' ' . mb_strimwidth($p['contenu'], 0, 25, '…'), $graph);
$dataLike = array_map(fn($p) => (int) $p['nb_likes'], $graph);
$dataDis  = array_map(fn($p) => (int) $p['nb_dislikes'], $graph);
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;

$header = __DIR__ . '/includes/header.php';
if (file_exists($header)) {
    include $header;
}
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Statistiques du forum</h2>
        <div>
            <a href="liste_posts.php" class="btn btn-sm btn-outline-secondary">Modération</a>
            <?php foreach ([5, 10, 20] as $n): ?>
                <a href="stats_forum.php?limite=<?= $n ?>"
                   class="btn btn-sm <?= $limite === $n ? 'btn-primary' : 'btn-outline-primary' ?>">Top <?= $n ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Totaux -->
    <div class="row mb-4">
        <?php
        $cartes = [
            ['Posts',     $totaux['nb_posts'],     'primary'],
            ['Réponses',  $totaux['nb_reponses'],  'info'],
            ['Likes',     $totaux['nb_likes'],     'success'],
            ['Dislikes',  $totaux['nb_dislikes'],  'danger'],
        ];
        foreach ($cartes as [$titre, $valeur, $couleur]): ?>
            <div class="col-6 col-md-3 mb-2">
                <div class="card border-<?= $couleur ?>">
                    <div class="card-body text-center">
                        <div class="text-muted"><?= $e($titre) ?></div>
                        <div class="fs-3 fw-bold text-<?= $couleur ?>"><?= (int) $valeur ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Graphique -->
    <?php if (!empty($graph)): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Top 5 des posts — likes vs dislikes</h5>
                <canvas id="graphPosts" height="90"></canvas>
            </div>
        </div>
    <?php endif; ?>

    <!-- Meilleurs posts -->
    <h4>Meilleurs posts</h4>
    <div class="table-responsive mb-5">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Auteur</th><th>Contenu</th><th>Type</th><th>Statut</th>
                    <th class="text-success">👍</th><th class="text-danger">👎</th><th>Score</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($topPosts as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $e($p['prenom'] . ' ' . $p['nom']) ?></td>
                    <td style="max-width: 360px;"><?= $e(mb_strimwidth($p['contenu'], 0, 100, '…')) ?></td>
                    <td><?= $e($p['type']) ?></td>
                    <td>
                        <span class="badge <?= $p['statut'] === 'public' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $e($p['statut']) ?>
                        </span>
                    </td>
                    <td><?= (int) $p['nb_likes'] ?></td>
                    <td><?= (int) $p['nb_dislikes'] ?></td>
                    <td><strong class="<?= (int) $p['score'] >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= (int) $p['score'] ?></strong></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($topPosts)): ?>
                <tr><td colspan="8" class="text-center text-muted">Aucun post.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Meilleures réponses -->
    <h4>Meilleures réponses</h4>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Auteur</th><th>Réponse</th><th>Post concerné</th>
                    <th class="text-success">👍</th><th class="text-danger">👎</th><th>Score</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($topReps as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $e($r['prenom'] . ' ' . $r['nom']) ?></td>
                    <td style="max-width: 320px;"><?= $e(mb_strimwidth($r['contenu'], 0, 100, '…')) ?></td>
                    <td style="max-width: 260px;" class="text-muted">
                        #<?= (int) $r['id_post'] ?> — <?= $e(mb_strimwidth($r['contenu_post'], 0, 60, '…')) ?>
                    </td>
                    <td><?= (int) $r['nb_likes'] ?></td>
                    <td><?= (int) $r['nb_dislikes'] ?></td>
                    <td><strong class="<?= (int) $r['score'] >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= (int) $r['score'] ?></strong></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($topReps)): ?>
                <tr><td colspan="7" class="text-center text-muted">Aucune réponse.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($graph)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
if (typeof Chart !== 'undefined') {
    new Chart(document.getElementById('graphPosts'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels, $jsonFlags) ?>,
            datasets: [
                { label: 'Likes',    data: <?= json_encode($dataLike, $jsonFlags) ?>, backgroundColor: '#198754' },
                { label: 'Dislikes', data: <?= json_encode($dataDis,  $jsonFlags) ?>, backgroundColor: '#dc3545' }
            ]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
}
</script>
<?php endif; ?>
<?php
$footer = __DIR__ . '/includes/footer.php';
if (file_exists($footer)) {
    include $footer;
}