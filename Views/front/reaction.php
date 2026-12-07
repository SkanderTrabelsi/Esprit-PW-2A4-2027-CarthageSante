>

<?php
/**
 * Views/front/reaction.php
 * Reçoit le clic 👍 / 👎 (POST), appelle ReactionController, puis revient à la page d'origine.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controllers/front/ReactionController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forum.php');
    exit;
}

$idUser = isset($_SESSION['id_utilisateur']) ? (int) $_SESSION['id_utilisateur'] : null;
if (!$idUser) {
    header('Location: login.php');
    exit;
}

$cible = $_POST['cible'] ?? '';
$id    = (int) ($_POST['id'] ?? 0);
$type  = $_POST['type'] ?? '';

$ctrl = new ReactionController();
if ($cible === 'post') {
    $resultat = $ctrl->reagirpost($id, $idUser, $type);
} elseif ($cible === 'reponse') {
    $resultat = $ctrl->reagirreponse($id, $idUser, $type);
} else {
    $resultat = false;
}

if ($resultat === false) {
    $_SESSION['flash_error'] = "Action impossible : ce contenu n'existe plus ou n'est plus accessible.";
}

// Retour à la bonne page, au bon endroit (ancre #post-ID ou #reponse-ID)
$ancre = ($cible === 'reponse' ? '#reponse-' : '#post-') . $id;
if (($_POST['retour'] ?? '') === 'post') {
    header('Location: post.php?id=' . (int) ($_POST['id_post'] ?? 0) . $ancre);
} else {
    header('Location: forum.php' . $ancre);
}


if (file_exists(__DIR__ . '/includes/head.php')) {
    include __DIR__ . '/includes/head.php';
}
if (file_exists(__DIR__ . '/includes/navbar.php')) {
    include __DIR__ . '/includes/navbar.php';
}

if (file_exists(__DIR__ . '/includes/head.php')) {
    include __DIR__ . '/includes/head.php';
}
if (file_exists(__DIR__ . '/includes/navbar.php')) {
    include __DIR__ . '/includes/navbar.php';
}

if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
if (file_exists(__DIR__ . '/includes/scripts.php')) {
    include __DIR__ . '/includes/scripts.php';
}

if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
if (file_exists(__DIR__ . '/includes/scripts.php')) {
    include __DIR__ . '/includes/scripts.php';
}
exit;
