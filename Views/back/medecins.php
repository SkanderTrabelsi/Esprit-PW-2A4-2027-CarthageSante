<?php
$pageTitle="Disponibilité des médecins";$currentPage="medecins";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medecins/MedecinController.php';
if(($_SESSION['role']??'')!=='admin'){header('Location: ../front/login.php');exit;}
if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
$esc=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');$svc=new MedecinController();$message='';$erreur='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!hash_equals($_SESSION['csrf_token'],(string)($_POST['csrf']??''))){$erreur='Session expirée.';}
    else {
        try{$id=(int)($_POST['id_medecin']??0);$disponible=($_POST['disponible']??'0')==='1';$svc->modifierDisponibilite($id,$disponible);$message='Disponibilité mise à jour. Les urgences en attente d’affectation ont été traitées si ce médecin est disponible.';}
        catch(Throwable $e){$erreur='Impossible de modifier la disponibilité. Vérifiez que la migration SQL a été exécutée.';}
    }
}
$medecins=$svc->listeDisponibilites();
?>
<!DOCTYPE html><html lang="fr"><?php require './includes/head.php';?><body class="layout-fixed sidebar-expand-lg bg-body-tertiary"><div class="app-wrapper"><?php require './includes/header.php';require './includes/sidebar.php';?><main class="app-main"><div class="app-content"><div class="container-fluid py-4">
<h1 class="fs-3 mb-4">Disponibilité des médecins</h1>
<?php if($message):?><div class="alert alert-success"><?= $esc($message) ?></div><?php endif;?><?php if($erreur):?><div class="alert alert-danger"><?= $esc($erreur) ?></div><?php endif;?>
<div class="card"><div class="card-body table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Médecin</th><th>Spécialité</th><th>Compte</th><th>Affectations actives</th><th>Disponibilité (admin)</th><th>Action</th></tr></thead><tbody>
<?php foreach($medecins as $m):?><tr><td><?= $esc($m['prenom'].' '.$m['nom']) ?><br><small><?= $esc($m['email']) ?></small></td><td><?= $esc($m['specialite']) ?></td><td><?= $esc($m['statut']) ?></td><td><?= (int)$m['affectations_actives'] ?></td><td><span class="badge <?= $m['disponible']?'text-bg-success':'text-bg-secondary' ?>"><?= $m['disponible']?'Disponible':'Indisponible' ?></span></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="id_medecin" value="<?= (int)$m['id_medecin'] ?>"><input type="hidden" name="disponible" value="<?= $m['disponible']?'0':'1' ?>"><button class="btn btn-sm <?= $m['disponible']?'btn-outline-danger':'btn-success' ?>"><?= $m['disponible']?'Rendre indisponible':'Rendre disponible' ?></button></form></td></tr><?php endforeach;?>
<?php if(!$medecins):?><tr><td colspan="6" class="text-center">Aucun médecin enregistré.</td></tr><?php endif;?>
</tbody></table></div></div></div></div></main></div><?php require './includes/scripts.php';?></body></html>
