<?php
/**
 * Views/front/forum.php
 * Liste des posts du forum + formulaire de publication + analyse vocale / IA
 * + suppression de ses propres posts + 👍 / 👎 sur chaque post.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/front/PostController.php';

$postCtrl = new PostController();
$idUser   = isset($_SESSION['id_utilisateur']) ? (int) $_SESSION['id_utilisateur'] : null;
$pageTitle   = "Forum";
$currentPage = "forum";
$e        = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

// ---------- Actions (POST) : ajouter / supprimer ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$idUser) {
        header('Location: login.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        try {
            $id = $postCtrl->addpost($idUser, $_POST['contenu'] ?? '', $_POST['type'] ?? '');
            if ($id !== false) {
                $_SESSION['flash_ok'] = "Votre post a été publié.";
            } else {
                $_SESSION['flash_error'] = "Publication impossible : le message est vide ou le type est invalide.";
            }
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = "Publication impossible : une erreur inattendue est survenue.";
        }
    } elseif ($action === 'delete') {
        $ok = $postCtrl->removepost((int) ($_POST['id_post'] ?? 0), $idUser);
        if ($ok) {
            $_SESSION['flash_ok'] = "Le post a été supprimé.";
        } else {
            $_SESSION['flash_error'] = "Suppression impossible.";
        }
    }

    header('Location: forum.php');
    exit;
}

// ---------- Messages flash ----------
$flashOk    = $_SESSION['flash_ok']    ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

// ---------- Liste (filtre optionnel ?type=question|information) ----------
$type = $_GET['type'] ?? null;
if (!in_array($type, ['question', 'information'], true)) {
    $type = null;
}
$posts = $postCtrl->liste_posts($type, $idUser);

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
                        <h1 class="heading-title">Forum Carthage Santé</h1>
                        <p class="mb-0">Posez vos questions et partagez des informations sur la santé</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="index.php">Home</a></li>
                    <li class="current">Forum</li>
                </ol>
            </div>
        </nav>
    </div>

    <section class="find-a-doctor section">
        <div class="container">
    <?php if ($flashOk): ?>
        <div class="alert alert-success"><?= $e($flashOk) ?></div>
    <?php endif; ?>
    <?php if ($flashError): ?>
        <div class="alert alert-danger"><?= $e($flashError) ?></div>
    <?php endif; ?>

    <!-- Filtres -->
    <div class="forum-filters mb-5">
        <a href="forum.php" class="btn <?= $type === null ? 'btn-forum' : 'btn-forum-outline' ?>">Tous</a>
        <a href="forum.php?type=question" class="btn <?= $type === 'question' ? 'btn-forum' : 'btn-forum-outline' ?>">Questions</a>
        <a href="forum.php?type=information" class="btn <?= $type === 'information' ? 'btn-forum' : 'btn-forum-outline' ?>">Informations</a>
    </div>

    <!-- Nouveau post -->
    <?php if ($idUser): ?>
        <form method="post" action="forum.php" class="card forum-card card-body mb-5" id="form-new-post">
            <input type="hidden" name="action" value="add">

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select name="type" id="type" class="form-select" required>
                    <option value="question">Question</option>
                    <option value="information">Information</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="contenu" class="form-label">Votre message</label>

                <div class="js-voice-widget mb-2"
                     data-contexte="post"
                     data-target-textarea="#contenu"
                     data-target-type="#type">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-forum-outline js-btn-voice">
                            🎤 Analyse vocale
                        </button>
                        <button type="button" class="btn btn-sm btn-forum-outline js-btn-ai" disabled>
                            ✨ Analyser &amp; rédiger par IA
                        </button>
                        <small class="text-muted js-voice-status"></small>
                    </div>
                    <div class="alert alert-warning mt-2 d-none js-ai-notice" role="alert"></div>
                </div>

                <textarea name="contenu" id="contenu" rows="4" class="form-control"
                          placeholder="Cliquez sur Analyse vocale et parlez, ou saisissez votre message..." required></textarea>
            </div>

            <button type="submit" class="btn btn-forum">Publier</button>
        </form>
    <?php else: ?>
        <p class="alert alert-info">
            <a href="login.php">Connectez-vous</a> pour publier ou répondre.
        </p>
    <?php endif; ?>

    <!-- Liste des posts -->
    <?php if (empty($posts)): ?>
        <p class="text-muted">Aucun post pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($posts as $p): ?>
        <div class="card forum-card mb-3" id="post-<?= (int) $p['id_post'] ?>">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title mb-1">
                        <?= $e($p['prenom'] . ' ' . $p['nom']) ?>
                        <span class="badge <?= $p['type'] === 'question' ? 'bg-warning text-dark' : 'bg-info' ?>">
                            <?= $e(ucfirst($p['type'])) ?>
                        </span>
                    </h5>
                    <small class="text-muted"><?= $e(date('d/m/Y H:i', strtotime($p['date_publication']))) ?></small>
                </div>
                <p class="card-text mt-2"><?= nl2br($e($p['contenu'])) ?></p>

                <?php
                // 👍 / 👎 du post
                $cible        = 'post';
                $idCible      = (int) $p['id_post'];
                $nbLikes      = (int) $p['nb_likes'];
                $nbDislikes   = (int) $p['nb_dislikes'];
                $maReaction   = $p['ma_reaction'];
                $retour       = 'forum';
                $idPostRetour = 0;
                include __DIR__ . '/includes/reaction_buttons.php';
                ?>

                <a href="post.php?id=<?= (int) $p['id_post'] ?>" class="btn btn-sm btn-forum-outline">
                    <?= (int) $p['nb_reponses'] ?> réponse(s) — Voir
                </a>

                <?php if ($idUser === (int) $p['id_utilisateur']): ?>
                    <a href="edit_post.php?id=<?= (int) $p['id_post'] ?>" class="btn btn-sm btn-forum-outline">Modifier</a>
                    <form method="post" action="forum.php" class="d-inline"
                          onsubmit="return confirm('Supprimer ce post et toutes ses réponses ?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id_post" value="<?= (int) $p['id_post'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php require_once __DIR__ . '/includes/scripts.php'; ?>
<script src="../assets/js/forum-voice-ai.js"></script>

</body>

</html>
