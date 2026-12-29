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
$pageTitle   = "Modifier mon post";
$currentPage = "forum";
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

?>
<!DOCTYPE html>
<html lang="fr">

<?php require_once __DIR__ . '/includes/head.php'; ?>

<body class="index-page">
<link href="../assets/css/forum.css" rel="stylesheet">
<?php require_once __DIR__ . '/includes/spinner.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="main forum-page">
    <!-- Titre de la page -->
    <div class="page-title page-title-compact">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="heading-title">Modifier mon post</h1>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="forum.php">Forum</a></li>
                    <li class="current">Modifier</li>
                </ol>
            </div>
        </nav>
    </div>

    <section class="find-a-doctor section">
        <div class="container" style="max-width: 720px;">
    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" action="edit_post.php?id=<?= $idPost ?>" class="card forum-card card-body">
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
        <button type="submit" class="btn btn-forum">Enregistrer</button>
        <a href="post.php?id=<?= $idPost ?>" class="btn btn-forum-outline">Annuler</a>
    </form>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>

</body>

</html>