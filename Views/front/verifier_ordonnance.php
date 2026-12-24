<?php
// Verification en direct : appelee par ordonnance_securite.js pendant que le medecin ecrit (renvoie du HTML)
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/front/securiteOrdonnanceC.php';

// seul un medecin connecte, et seulement pour un de SES rendez-vous
if (($_SESSION['role'] ?? '') !== 'medecin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    exit;
}
$rdvCtrl = new rendez_vousC();
$idMedecin = $rdvCtrl->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']);
$idRdv = (int) ($_POST['id_rdv'] ?? 0);
$rdv = $rdvCtrl->affRdv($idRdv);
if ($idMedecin === 0 || !$rdv || (int) $rdv['id_medecin'] !== $idMedecin) {
    http_response_code(403);
    exit;
}

// texte vide = rien a afficher
$contenu = trim($_POST['contenu'] ?? '');
if ($contenu === '') {
    exit;
}
$secu = new securiteOrdonnanceC();
echo $secu->html($secu->verifier($idRdv, $contenu));