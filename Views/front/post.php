<?php
/**
 * Views/front/post.php?id=XX
 * Détail d'un post + ses réponses (ajouter / modifier / supprimer ses propres réponses)
 * + analyse vocale / IA pour rédiger une réponse + 👍 / 👎 sur le post et sur chaque réponse.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/front/PostController.php';
require_once __DIR__ . '/../../controllers/front/ReponsePostController.php';

$postCtrl = new PostController();
$repCtrl  = new ReponsePostController();
$idUser   = isset($_SESSION['id_utilisateur']) ? (int) $_SESSION['id_utilisateur'] : null;
$e        = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

// ---------- Le post doit exister et être public ----------
$idPost = (int) ($_GET['id'] ?? $_POST['id_post'] ?? 0);
$post   = $idPost > 0 ? $postCtrl->get_post($idPost, $idUser) : null;
if (!$post || $post['statut'] !== 'public') {
    header('Location: 404.php');
    exit;
}

// ---------- Actions (POST) : ajouter / modifier / supprimer une réponse ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$idUser) {
        header('Location: login.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'add_reponse') {
        try {
            $id = $repCtrl->addreponse($idPost, $idUser, $_POST['contenu'] ?? '');
            if ($id !== false) {
                $_SESSION['flash_ok'] = "Votre réponse a été publiée.";
            } else {
                $_SESSION['flash_error'] = "Réponse impossible : le message est vide ou le post n'est plus accessible.";
            }
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = "Réponse impossible : une erreur inattendue est survenue.";
        }
    } elseif ($action === 'edit_reponse') {
        try {
            $ok = $repCtrl->modifyreponse((int) ($_POST['id_reponse_post'] ?? 0), $idUser, $_POST['contenu'] ?? '');
            if ($ok) {
                $_SESSION['flash_ok'] = "Réponse modifiée.";
            } else {
                $_SESSION['flash_error'] = "Modification impossible.";
            }
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
        }
    } elseif ($action === 'delete_reponse') {
        $ok = $repCtrl->removereponse((int) ($_POST['id_reponse_post'] ?? 0), $idUser);
        if ($ok) {
            $_SESSION['flash_ok'] = "Réponse supprimée.";
        } else {
            $_SESSION['flash_error'] = "Suppression impossible.";
        }
    }

    header('Location: post.php?id=' . $idPost);
    exit;
}

// ---------- Messages flash ----------
$flashOk    = $_SESSION['flash_ok']    ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

$reponses = $repCtrl->liste_reponses($idPost, $idUser);
$editId   = (int) ($_GET['edit'] ?? 0); // ?edit=ID_REPONSE → affiche le formulaire de modification

if (file_exists(__DIR__ . '/includes/head.php')) {
    include __DIR__ . '/includes/head.php';
}
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}
if (file_exists(__DIR__ . '/includes/navbar.php')) {
    include __DIR__ . '/includes/navbar.php';
}
?>
<div class="container py-5">
    <a href="forum.php" class="btn btn-sm btn-outline-secondary mb-4">&larr; Retour au forum</a>

    <?php if ($flashOk): ?>
        <div class="alert alert-success"><?= $e($flashOk) ?></div>
    <?php endif; ?>
    <?php if ($flashError): ?>
        <div class="alert alert-danger"><?= $e($flashError) ?></div>
    <?php endif; ?>

    <!-- Le post -->
    <div class="card mb-4" id="post-<?= (int) $post['id_post'] ?>">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4 class="card-title mb-1">
                    <?= $e($post['prenom'] . ' ' . $post['nom']) ?>
                    <span class="badge <?= $post['type'] === 'question' ? 'bg-warning text-dark' : 'bg-info' ?>">
                        <?= $e(ucfirst($post['type'])) ?>
                    </span>
                </h4>
                <small class="text-muted"><?= $e(date('d/m/Y H:i', strtotime($post['date_publication']))) ?></small>
            </div>
            <p class="card-text mt-3"><?= nl2br($e($post['contenu'])) ?></p>

            <?php
            // 👍 / 👎 du post
            $cible        = 'post';
            $idCible      = (int) $post['id_post'];
            $nbLikes      = (int) $post['nb_likes'];
            $nbDislikes   = (int) $post['nb_dislikes'];
            $maReaction   = $post['ma_reaction'];
            $retour       = 'post';
            $idPostRetour = $idPost;
            include __DIR__ . '/includes/reaction_buttons.php';
            ?>

            <?php if ($idUser === (int) $post['id_utilisateur']): ?>
                <a href="edit_post.php?id=<?= (int) $post['id_post'] ?>" class="btn btn-sm btn-outline-secondary">Modifier</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Les réponses -->
    <h5 class="mb-3"><?= count($reponses) ?> réponse(s)</h5>

    <?php foreach ($reponses as $r): ?>
        <?php $mine = ($idUser === (int) $r['id_utilisateur']); ?>
        <div class="card mb-2" id="reponse-<?= (int) $r['id_reponse_post'] ?>">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <strong>
                        <?= $e($r['prenom'] . ' ' . $r['nom']) ?>
                        <?php if (($r['role'] ?? '') === 'medecin'): ?>
                            <span class="badge bg-success">Médecin</span>
                        <?php elseif (($r['role'] ?? '') === 'pharmacie'): ?>
                            <span class="badge bg-primary">Pharmacie</span>
                        <?php endif; ?>
                    </strong>
                    <small class="text-muted"><?= $e(date('d/m/Y H:i', strtotime($r['date_reponse']))) ?></small>
                </div>

                <?php if ($mine && $editId === (int) $r['id_reponse_post']): ?>
                    <form method="post" action="post.php?id=<?= $idPost ?>" class="mt-2">
                        <input type="hidden" name="action" value="edit_reponse">
                        <input type="hidden" name="id_post" value="<?= $idPost ?>">
                        <input type="hidden" name="id_reponse_post" value="<?= (int) $r['id_reponse_post'] ?>">
                        <textarea name="contenu" rows="3" class="form-control mb-2" required><?= $e($r['contenu']) ?></textarea>
                        <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                        <a href="post.php?id=<?= $idPost ?>" class="btn btn-sm btn-outline-secondary">Annuler</a>
                    </form>
                <?php else: ?>
                    <p class="mt-2 mb-2"><?= nl2br($e($r['contenu'])) ?></p>

                    <?php
                    // 👍 / 👎 de la réponse
                    $cible        = 'reponse';
                    $idCible      = (int) $r['id_reponse_post'];
                    $nbLikes      = (int) $r['nb_likes'];
                    $nbDislikes   = (int) $r['nb_dislikes'];
                    $maReaction   = $r['ma_reaction'];
                    $retour       = 'post';
                    $idPostRetour = $idPost;
                    include __DIR__ . '/includes/reaction_buttons.php';
                    ?>

                    <?php if ($mine): ?>
                        <a href="post.php?id=<?= $idPost ?>&edit=<?= (int) $r['id_reponse_post'] ?>"
                           class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="post" action="post.php?id=<?= $idPost ?>" class="d-inline"
                              onsubmit="return confirm('Supprimer cette réponse ?');">
                            <input type="hidden" name="action" value="delete_reponse">
                            <input type="hidden" name="id_post" value="<?= $idPost ?>">
                            <input type="hidden" name="id_reponse_post" value="<?= (int) $r['id_reponse_post'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Nouvelle réponse -->
    <?php if ($idUser): ?>
        <form method="post" action="post.php?id=<?= $idPost ?>" class="card card-body mt-4" id="form-new-reponse">
            <input type="hidden" name="action" value="add_reponse">
            <input type="hidden" name="id_post" value="<?= $idPost ?>">

            <div class="mb-3">
                <label for="contenu_reponse" class="form-label">Votre réponse</label>

                <div class="js-voice-widget mb-2"
                     data-contexte="reponse"
                     data-target-textarea="#contenu_reponse">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary js-btn-voice">
                            🎤 Analyse vocale
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success js-btn-ai" disabled>
                            ✨ Analyser &amp; rédiger par IA
                        </button>
                        <small class="text-muted js-voice-status"></small>
                    </div>
                    <div class="alert alert-warning mt-2 d-none js-ai-notice" role="alert"></div>
                </div>

                <textarea name="contenu" id="contenu_reponse" rows="3" class="form-control"
                          placeholder="Cliquez sur Analyse vocale et parlez, ou rédigez votre réponse..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Répondre</button>
        </form>
    <?php else: ?>
        <p class="alert alert-info mt-4"><a href="login.php">Connectez-vous</a> pour répondre.</p>
    <?php endif; ?>
</div>

<script src="../assets/js/forum-voice-ai.js"></script>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
if (file_exists(__DIR__ . '/includes/scripts.php')) {
    include __DIR__ . '/includes/scripts.php';
}