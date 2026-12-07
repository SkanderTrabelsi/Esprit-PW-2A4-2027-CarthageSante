<?php
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
header('Content-Type: application/json; charset=utf-8');

// seul un patient connecte peut demander les creneaux
if (($_SESSION['role'] ?? '') !== 'patient') {
    echo '[]';
    exit;
}

$ctrl = new rendez_vousC();
// exclude = rdv en cours de modification (son propre creneau reste disponible)
echo json_encode($ctrl->creneauxDuJour(
    (int) ($_GET['id_medecin'] ?? 0),
    $_GET['date'] ?? '',
    (int) ($_GET['exclude'] ?? 0)
));
?>