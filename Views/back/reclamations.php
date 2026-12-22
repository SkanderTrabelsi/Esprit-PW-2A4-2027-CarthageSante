<?php
/** MODULE ADMIN — RÉPONSES : traitement des réclamations et réponse au patient. */
$pageTitle="Gestion des réclamations";$currentPage="reclamations";
require_once '../../Controllers/front/includes/session.php';require_once '../../Controllers/front/reclamations/ReclamationController.php';
if(($_SESSION['role']??'')!=='admin'){header('Location: ../front/login.php');exit;}
if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));
$esc=fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');$svc=new ReclamationController();$message='';$erreur='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf_token'],(string)($_POST['csrf']??'')))$erreur="Session expirée.";
 else {$id=(int)($_POST['id_reclamation']??0);$action=$_POST['action']??'';
 try{if($action==='repondre'){$txt=trim($_POST['message']??'');$st=$_POST['statut']??'en_cours';if($txt===''||!in_array($st,['en_cours','resolue','rejetee'],true))throw new RuntimeException();$svc->repondre($id,(int)$_SESSION['id_utilisateur'],$txt,$st);$message="Réponse envoyée au patient.";}
 elseif($action==='statut'&&in_array($_POST['statut']??'', ['nouvelle','en_cours','resolue','rejetee'],true)){$svc->changerStatut($id,$_POST['statut']);$message="Statut mis à jour.";}}
 catch(Throwable $e){error_log('[CarthageSante][adminReclamations] action='.$action.' id='.$id.' erreur='.$e->getMessage());$erreur="Impossible d'effectuer cette opération. Consultez le journal PHP pour le détail technique.";}}
}
$liste=$svc->toutes();$stats=['nouvelle'=>'Nouvelle','en_cours'=>'En cours','resolue'=>'Résolue','rejetee'=>'Rejetée'];
$indicateurs=$svc->statistiques();$parCategorie=$svc->statistiquesParCategorie();$evolution=$svc->evolutionMensuelle(6);
$flags=JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE;
$labelsMois=array_map(fn($m)=>date('m/Y',strtotime($m.'-01')),array_keys($evolution));
?>
<!DOCTYPE html><html lang="fr"><?php require './includes/head.php';?><body class="layout-fixed sidebar-expand-lg bg-body-tertiary"><div class="app-wrapper"><?php require './includes/header.php';require './includes/sidebar.php';?><main class="app-main"><div class="app-content"><div class="container-fluid py-4"><h1 class="fs-3 mb-4">Réclamations des utilisateurs</h1>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
 <div><h2 class="h5 mb-1">Vue d’ensemble</h2><p class="text-muted small mb-0">Indicateurs actualisés automatiquement depuis les réclamations.</p></div>
 <a class="btn btn-outline-danger" href="export_reclamations_pdf.php" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf me-1"></i> Exporter le rapport PDF</a>
</div>
<div class="row g-3 mb-4">
 <div class="col-xl-3 col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Total des réclamations</div><div class="d-flex align-items-end justify-content-between"><div class="fs-2 fw-bold"><?= (int)$indicateurs['total'] ?></div><i class="bi bi-inbox fs-2 text-primary"></i></div></div></div></div>
 <div class="col-xl-3 col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Réclamations traitées</div><div class="d-flex align-items-end justify-content-between"><div class="fs-2 fw-bold text-success"><?= (int)$indicateurs['traitees'] ?></div><i class="bi bi-check2-circle fs-2 text-success"></i></div><small class="text-muted">Résolues ou rejetées</small></div></div></div>
 <div class="col-xl-3 col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">En attente</div><div class="d-flex align-items-end justify-content-between"><div class="fs-2 fw-bold text-warning"><?= (int)$indicateurs['en_attente'] ?></div><i class="bi bi-hourglass-split fs-2 text-warning"></i></div><small class="text-muted">Nouvelles ou en cours</small></div></div></div>
 <div class="col-xl-3 col-sm-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Taux de traitement</div><div class="fs-2 fw-bold text-info"><?= $esc($indicateurs['taux_traitement']) ?>%</div><div class="progress" role="progressbar" aria-label="Taux de traitement" aria-valuenow="<?= (float)$indicateurs['taux_traitement'] ?>" aria-valuemin="0" aria-valuemax="100" style="height:8px"><div class="progress-bar bg-info" style="width:<?= (float)$indicateurs['taux_traitement'] ?>%"></div></div></div></div></div>
</div>
<div class="row g-3 mb-4">
 <div class="col-lg-5"><div class="card shadow-sm h-100"><div class="card-header"><h3 class="card-title h6 mb-0">Réclamations par catégorie</h3></div><div class="card-body"><canvas id="graphReclamationsCategorie" height="230"></canvas><?php if(!$parCategorie):?><p class="text-muted text-center mb-0">Aucune donnée à afficher.</p><?php endif;?></div></div></div>
 <div class="col-lg-7"><div class="card shadow-sm h-100"><div class="card-header"><h3 class="card-title h6 mb-0">Évolution des réclamations — 6 derniers mois</h3></div><div class="card-body"><canvas id="graphEvolutionReclamations" height="150"></canvas></div></div></div>
</div>
<?php if($message):?><div class="alert alert-success"><?= $esc($message) ?></div><?php endif;?><?php if($erreur):?><div class="alert alert-danger"><?= $esc($erreur) ?></div><?php endif;?>
<?php foreach($liste as $r):?><div class="card shadow-sm mb-4"><div class="card-header d-flex justify-content-between flex-wrap gap-2"><div><strong>#<?= (int)$r['id_reclamation'] ?> — <?= $esc($r['sujet']) ?></strong><br><small><?= $esc($r['prenom'].' '.$r['nom']) ?> · <?= $esc($r['email']) ?> · <?= $esc(date('d/m/Y H:i',strtotime($r['date_reclamation']))) ?></small></div><span class="badge text-bg-info"><?= $esc($stats[$r['statut']]??$r['statut']) ?></span></div><div class="card-body"><p><strong>Catégorie :</strong> <?= $esc($r['categorie']) ?></p><p><?= nl2br($esc($r['description'])) ?></p>
<div class="bg-body-tertiary rounded p-3 mb-3"><strong>Historique des réponses et du traitement</strong>
<?php $hist=$svc->historique((int)$r['id_reclamation']); if($hist): ?><ul class="small mt-2"><?php foreach($hist as $h): ?><li><?= $esc(date('d/m/Y H:i',strtotime($h['date_changement']))) ?> — <?= $esc($h['message']) ?></li><?php endforeach; ?></ul><?php endif; ?><?php $rs=$svc->reponses((int)$r['id_reclamation']);if(!$rs):?><p class="text-muted mb-0 mt-2">Aucune réponse envoyée.</p><?php else:foreach($rs as $rp):?><div class="border-start border-3 ps-3 mt-2"><p class="mb-1"><?= nl2br($esc($rp['message'])) ?></p><small class="text-muted">Par <?= $esc($rp['prenom'].' '.$rp['nom']) ?> · <?= $esc(date('d/m/Y H:i',strtotime($rp['date_reponse']))) ?></small></div><?php endforeach;endif;?></div>
<div class="row g-3"><div class="col-lg-8"><form class="js-validated-form"  method="post"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="repondre"><input type="hidden" name="id_reclamation" value="<?= (int)$r['id_reclamation'] ?>"><label class="form-label">Répondre au patient</label><textarea class="form-control mb-2" name="message" rows="2" placeholder="Votre réponse..."></textarea><div class="d-flex gap-2"><select class="form-select" name="statut"><option value="en_cours">En cours</option><option value="resolue">Résolue</option><option value="rejetee">Rejetée</option></select><button class="btn btn-primary">Envoyer la réponse</button></div></form></div><div class="col-lg-4"><form method="post" action=""><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="statut"><input type="hidden" name="id_reclamation" value="<?= (int)$r['id_reclamation'] ?>"><label class="form-label">Modifier le statut sans réponse</label><div class="d-flex gap-2"><select class="form-select" name="statut"><?php foreach($stats as $k=>$v):?><option value="<?= $esc($k) ?>" <?= $r['statut']===$k?'selected':'' ?>><?= $esc($v) ?></option><?php endforeach;?></select><button class="btn btn-outline-secondary">OK</button></div></form></div></div>
</div></div><?php endforeach;?><?php if(!$liste):?><div class="alert alert-light">Aucune réclamation reçue.</div><?php endif;?></div></div></main></div><?php require './includes/scripts.php';?>
<script>
(() => {
 if (typeof Chart === 'undefined') return;
 const categories = <?= json_encode(array_column($parCategorie, 'categorie'), $flags) ?>;
 const valeurs = <?= json_encode(array_map('intval', array_column($parCategorie, 'total')), $flags) ?>;
 const mois = <?= json_encode($labelsMois, $flags) ?>;
 const evolution = <?= json_encode(array_values($evolution), $flags) ?>;
 const catCanvas = document.getElementById('graphReclamationsCategorie');
 if (catCanvas) new Chart(catCanvas, {
  type: 'doughnut',
  data: { labels: categories, datasets: [{ data: valeurs, backgroundColor: ['#0d6efd','#20c997','#ffc107','#6f42c1','#fd7e14','#dc3545','#0dcaf0'], borderWidth: 2, borderColor: '#fff' }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
 });
 const evoCanvas = document.getElementById('graphEvolutionReclamations');
 if (evoCanvas) new Chart(evoCanvas, {
  type: 'line',
  data: { labels: mois, datasets: [{ label: 'Réclamations', data: evolution, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.12)', fill: true, tension: .35, pointRadius: 4, pointHoverRadius: 6 }] },
  options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
 });
})();
</script>
</body></html>