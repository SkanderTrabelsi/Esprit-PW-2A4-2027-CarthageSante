<?php
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/notifications/NotificationController.php';
if(empty($_SESSION['id_utilisateur'])){header('Location: login.php');exit;}
$id=(int)($_GET['id']??0);
$lien=(new NotificationController())->marquerLue($id,(int)$_SESSION['id_utilisateur']);
if($lien===null){header('Location: index.php');exit;}
$role=$_SESSION['role']??'patient';
if($role==='admin'){
    $destination=$lien==='reclamations'?'../back/reclamations.php':($lien==='medecins'?'../back/medecins.php':'../back/alertes.php');
} elseif($role==='medecin'){
    $destination=$lien==='espace_medecin'?'espace_medecin.php':($lien==='reclamations'?'reclamations.php':'alertes.php');
} else {
    $destination=$lien==='reclamations'?'reclamations.php':'alertes.php';
}
header('Location: '.$destination);exit;
