<?php
// ============ Affiche un document (le dossier uploads/ est interdit d'acces direct) ============
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/documentC.php';

// 1) seuls un patient ou un medecin connectes
$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['patient', 'medecin'], true)) {
    header('Location: ./login.php');
    exit;
}

// 2) le document doit exister et son rdv doit etre accessible a cet utilisateur
$ctrl = new documentC();
$doc = $ctrl->affDocument((int) ($_GET['id'] ?? 0));
if (!$doc || !$ctrl->accesRdv((int) $doc['id_rendez_vous'], (int) $_SESSION['id_utilisateur'], $role)) {
    http_response_code(403);
    die('Accès refusé');
}

// 3) le fichier doit exister sur le disque
$chemin = __DIR__ . '/../assets/uploads/documents/' . basename($doc['url_fichier']);
if (!is_file($chemin)) {
    http_response_code(404);
    die('Fichier introuvable');
}
header('X-Frame-Options: SAMEORIGIN');   // autorise l'affichage dans un cadre, mais seulement depuis notre propre site
// 4) on envoie le fichier au navigateur
header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($chemin));
header('Content-Disposition: inline; filename="document_' . $doc['id_document'] . '.' . pathinfo($chemin, PATHINFO_EXTENSION) . '"');
header('Content-Length: ' . filesize($chemin));
readfile($chemin);