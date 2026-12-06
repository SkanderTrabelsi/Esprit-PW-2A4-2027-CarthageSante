<?php
$pageTitle="Mon espace médecin";$currentPage="espace_medecin";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medecins/MedecinController.php';
if(empty($_SESSION['id_utilisateur'])||($_SESSION['role']??'')!=='medecin'){header('Location: login.php');exit;}
$esc=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');$svc=new MedecinController();if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));$message='';if($_SERVER['REQUEST_METHOD']==='POST'&&hash_equals($_SESSION['csrf_token'],(string)($_POST['csrf']??''))){try{$svc->changerStatutUrgence((int)($_POST['id_alerte']??0),(int)$_SESSION['id_utilisateur'],(string)($_POST['statut']??''));$message='Statut de l’alerte mis à jour.';}catch(Throwable $e){$message=$e->getMessage();}}
try{$affectations=$svc->mesUrgencesAffectees((int)$_SESSION['id_utilisateur']);}catch(Throwable $e){$affectations=[];$erreur='La migration SQL des affectations doit être exécutée.';}
?>
<!DOCTYPE html><html lang="fr"><?php require './includes/head.php';?><body class="index-page"><?php require './includes/navbar.php';?><main class="main"><section class="section"><div class="container" style="padding-top:110px">
<div class="section-title"><h2>Espace médecin</h2><p>Consultez les urgences qui vous ont été affectées par l’administration.</p></div>
<?php if(!empty($erreur)):?><div class="alert alert-warning"><?= $esc($erreur) ?></div><?php endif;?><?php if($message):?><div class="alert alert-info"><?= $esc($message) ?></div><?php endif;?>
<?php if(empty($affectations)):?><div class="alert alert-light">Aucune urgence ne vous a encore été affectée.</div><?php endif;?>
<?php foreach($affectations as $a):?><div class="card border-0 shadow-sm mb-3"><div class="card-body"><div class="d-flex justify-content-between flex-wrap"><h5>#<?= (int)$a['id_alerte'] ?> — <?= $esc($a['titre']) ?></h5><span class="badge bg-warning text-dark"><?= $esc($a['statut_alerte']) ?></span></div>
<p class="mb-1"><strong>Patient :</strong> <?= $esc($a['patient_prenom'].' '.$a['patient_nom']) ?> <?= $a['patient_telephone']?'· '.$esc($a['patient_telephone']):'' ?></p>
<p class="mb-1"><strong>Type :</strong> <?= $esc($a['type_urgence']) ?> · <strong>Priorité :</strong> <?= $esc($a['niveau_priorite']) ?></p>
<p class="mb-1"><strong>Localisation :</strong> <?= $esc($a['localisation']) ?></p><p><?= nl2br($esc($a['description'])) ?></p>
<small class="text-muted">Affectée le <?= $esc(date('d/m/Y H:i',strtotime($a['date_affectation']))) ?></small><?php if(!in_array($a['statut_alerte'], ['traitee','annulee'], true)): ?><form method="post" class="mt-3 d-flex gap-2 align-items-center"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="id_alerte" value="<?= (int)$a['id_alerte'] ?>"><select name="statut" class="form-select" style="max-width:220px" required><option value="en_cours" <?= $a['statut_alerte']==='en_cours'?'selected':'' ?>>Prendre en charge</option><option value="traitee">Marquer comme traitée</option></select><button class="btn btn-primary">Mettre à jour</button></form><?php else: ?><p class="text-success mt-3 mb-0">Cette alerte est clôturée.</p><?php endif; ?></div></div><?php endforeach;?>
</div></section></main><?php require './includes/footer.php';require './includes/scripts.php';?></body></html>
