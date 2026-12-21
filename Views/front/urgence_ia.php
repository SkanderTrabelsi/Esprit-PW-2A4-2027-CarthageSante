<?php
// ============ METIER 28 : triage de l'urgence (reponse JSON appelee par urgence_ia.js) ============
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/pythonC.php';
header('Content-Type: application/json; charset=utf-8');

// seul un patient connecte, et seulement en POST (les symptomes sont des donnees de sante : pas dans l'URL)
if (($_SESSION['role'] ?? '') !== 'patient' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['erreur' => 'Acces refuse']);
    exit;
}

$symptomes = trim($_POST['symptomes'] ?? '');
if (mb_strlen($symptomes) < 10) {
    echo json_encode(['erreur' => 'Texte trop court']);
    exit;
}
$symptomes = mb_substr($symptomes, 0, 1000);      // limite raisonnable

$python = new pythonC();
$res = $python->suggererUrgence($symptomes);      // scikit-learn (Python)
if ($res === null) {
    echo json_encode(['erreur' => 'Suggestion indisponible']);
    exit;
}
// on ne renvoie que le necessaire
echo json_encode([
    'niveau' => $res['niveau'],
    'confiance' => $res['confiance'],
    'source' => $res['source']
]);