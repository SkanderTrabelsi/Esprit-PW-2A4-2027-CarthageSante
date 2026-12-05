<?php
/**
 * Views/back/liste_posts.php
 * Modération du forum : liste de tous les posts, mise en 'modere' / 'public',
 * suppression, et consultation / suppression des réponses (?reponses=ID_POST).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/back/PostAdminController.php';

// Accès réservé aux administrateurs
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$adminCtrl = new PostAdminController();
$e         = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

// ---------- Actions (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        if ($action === 'statut') {
            $adminCtrl->modifystatut((int) ($_POST['id_post'] ?? 0), $_POST['statut'] ?? '');
            $_SESSION['flash_ok'] = "Statut du post mis à jour.";
        } elseif ($action === 'delete_post') {
            $adminCtrl->removepost((int) ($_POST['id_post'] ?? 0));
            $_SESSION['flash_ok'] = "Post supprimé.";
        } elseif ($action === 'delete_reponse') {
            $adminCtrl->removereponse((int) ($_POST['id_reponse_post'] ?? 0));
            $_SESSION['flash_ok'] = "Réponse supprimée.";
        }
    } catch (InvalidArgumentException $ex) {
        $_SESSION['flash_error'] = $ex->getMessage();
    }
    $back = isset($_POST['retour_reponses']) ? '?reponses=' . (int) $_POST['retour_reponses'] : '';
    header('Location: liste_posts.php' . $back);
    exit;
}

$flashOk    = $_SESSION['flash_ok']    ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

$idVoirReponses = (int) ($_GET['reponses'] ?? 0);
$posts          = $adminCtrl->liste_posts();
$reponses       = $idVoirReponses > 0 ? $adminCtrl->liste_reponses($idVoirReponses) : [];

$header = __DIR__ . '/includes/header.php';
if (file_exists($header)) {
    include $header;
}
?>
<div class="container-fluid py-4">
    <h2 class="mb-4">Modération du forum</h2>

    <?php if ($flashOk): ?>
        <div class="alert alert-success"><?= $e($flashOk) ?></div>
    <?php endif; ?>
    <?php if ($flashError): ?>
        <div class="alert alert-danger"><?= $e($flashError) ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Auteur</th>
                    <th>Type</th>
                    <th>Contenu</th>
                    <th>Date</th>
                    <th>Réponses</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td><?= (int) $p['id_post'] ?></td>
                    <td><?= $e($p['prenom'] . ' ' . $p['nom']) ?></td>
                    <td><?= $e($p['type']) ?></td>
                    <td style="max-width: 320px;"><?= $e(mb_strimwidth($p['contenu'], 0, 120, '…')) ?></td>
                    <td><?= $e(date('d/m/Y H:i', strtotime($p['date_publication']))) ?></td>
                    <td>
                        <a href="liste_posts.php?reponses=<?= (int) $p['id_post'] ?>">
                            <?= (int) $p['nb_reponses'] ?>
                        </a>
                    </td>
                    <td>
                        <span class="badge <?= $p['statut'] === 'public' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $e($p['statut']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="statut">
                            <input type="hidden" name="id_post" value="<?= (int) $p['id_post'] ?>">
                            <input type="hidden" name="statut" value="<?= $p['statut'] === 'public' ? 'modere' : 'public' ?>">
                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                <?= $p['statut'] === 'public' ? 'Modérer' : 'Republier' ?>
                            </button>
                        </form>
                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Supprimer ce post et ses réponses ?');">
                            <input type="hidden" name="action" value="delete_post">
                            <input type="hidden" name="id_post" value="<?= (int) $p['id_post'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($posts)): ?>
                <tr><td colspan="8" class="text-center text-muted">Aucun post.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($idVoirReponses > 0): ?>
        <h4 class="mt-5">Réponses du post #<?= $idVoirReponses ?></h4>
        <?php if (empty($reponses)): ?>
            <p class="text-muted">Aucune réponse.</p>
        <?php endif; ?>
        <?php foreach ($reponses as $r): ?>
            <div class="card mb-2">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <strong><?= $e($r['prenom'] . ' ' . $r['nom']) ?></strong>
                        <small class="text-muted"><?= $e(date('d/m/Y H:i', strtotime($r['date_reponse']))) ?></small>
                        <p class="mb-0 mt-1"><?= nl2br($e($r['contenu'])) ?></p>
                    </div>
                    <form method="post" onsubmit="return confirm('Supprimer cette réponse ?');">
                        <input type="hidden" name="action" value="delete_reponse">
                        <input type="hidden" name="id_reponse_post" value="<?= (int) $r['id_reponse_post'] ?>">
                        <input type="hidden" name="retour_reponses" value="<?= $idVoirReponses ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
$footer = __DIR__ . '/includes/footer.php';
if (file_exists($footer)) {
    include $footer;
}