<?php
/**
 * Views/front/edit_post.php?id=XX
 * Formulaire de modification d'un post (réservé à son auteur).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/front/PostController.php';

$postCtrl = new PostController();
$idUser   = isset($_SESSION['id_utilisateur']) ? (int) $_SESSION['id_utilisateur'] : null;
$e        = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

if (!$idUser) {
    header('Location: login.php');
    exit;
}

$idPost = (int) ($_GET['id'] ?? $_POST['id_post'] ?? 0);
$post   = $idPost > 0 ? $postCtrl->get_post($idPost) : null;

// Post introuvable ou appartenant à quelqu'un d'autre → 404
if (!$post || (int) $post['id_utilisateur'] !== $idUser) {
    header('Location: 404.php');
    exit;
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $postCtrl->modifypost($idPost, $idUser, $_POST['contenu'] ?? '', $_POST['type'] ?? '');
        $_SESSION['flash_ok'] = "Le post a été modifié.";
        header('Location: post.php?id=' . $idPost);
        exit;
    } catch (InvalidArgumentException $ex) {
        $erreur = $ex->getMessage();
        // On réaffiche ce que l'utilisateur vient de saisir
        $post['contenu'] = $_POST['contenu'] ?? $post['contenu'];
        $post['type']    = $_POST['type']    ?? $post['type'];
    }
}

$header = __DIR__ . '/includes/header.php';
if (file_exists($header)) {
    include $header;
}

if (file_exists(__DIR__ . '/includes/head.php')) {
    include __DIR__ . '/includes/head.php';
}
if (file_exists(__DIR__ . '/includes/navbar.php')) {
    include __DIR__ . '/includes/navbar.php';
}
?>
<div class="container py-5" style="max-width: 720px;">
    <h1 class="mb-4">Modifier mon post</h1>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" action="edit_post.php?id=<?= $idPost ?>">
        <input type="hidden" name="id_post" value="<?= $idPost ?>">
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="question"    <?= $post['type'] === 'question'    ? 'selected' : '' ?>>Question</option>
                <option value="information" <?= $post['type'] === 'information' ? 'selected' : '' ?>>Information</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="contenu" class="form-label">Message</label>
            <textarea name="contenu" id="contenu" rows="6" class="form-control" required><?= $e($post['contenu']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="post.php?id=<?= $idPost ?>" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?php
$footer = __DIR__ . '/includes/footer.php';
if (file_exists($footer)) {
    include $footer;
}

if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
if (file_exists(__DIR__ . '/includes/scripts.php')) {
    include __DIR__ . '/includes/scripts.php';
}