<?php
// Compatibilité avec les anciens liens : la page appartient au dossier Views/front.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$destination = '../../Views/front/mon_qr.php';
if ($id !== false && $id !== null && $id > 0) {
    $destination .= '?id=' . $id;
}
header('Location: ' . $destination, true, 302);
exit;
