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
 catch(Throwable $e){error_log('[CarthageSante][admin.reclamations] '.$e->getMessage());$erreur=$e->getMessage();}}
}
$liste=$svc->toutes();
$stats=['nouvelle'=>'Nouvelle','en_cours'=>'En cours','resolue'=>'Résolue','rejetee'=>'Rejetée'];
$totaux=['nouvelle'=>0,'en_cours'=>0,'resolue'=>0,'rejetee'=>0];
foreach($liste as $item){$s=$item['statut']??'';if(isset($totaux[$s]))$totaux[$s]++;}
$totalReclamations=count($liste);
$tauxTraitement=$totalReclamations>0?round(($totaux['resolue']/$totalReclamations)*100):0;
$periode=(int)($_GET['periode']??30);if(!in_array($periode,[7,30,90],true))$periode=30;
$debut=(new DateTimeImmutable('today'))->modify('-'.($periode-1).' days')->format('Y-m-d 00:00:00');
$parJour=[];for($i=$periode-1;$i>=0;$i--){$d=(new DateTimeImmutable('today'))->modify("-$i days");$parJour[$d->format('Y-m-d')]=0;}
try{$q=config::getConnexion()->prepare("SELECT DATE(date_reclamation) jour, COUNT(*) total FROM reclamations WHERE date_reclamation >= :debut GROUP BY DATE(date_reclamation)");$q->execute([':debut'=>$debut]);foreach($q->fetchAll(PDO::FETCH_ASSOC) as $x){if(isset($parJour[$x['jour']]))$parJour[$x['jour']]=(int)$x['total'];}}catch(Throwable $e){error_log('[CarthageSante][stats.reclamations] '.$e->getMessage());}
$labelsGraph=array_map(fn($d)=>date('d/m',strtotime($d)),array_keys($parJour));
$valuesGraph=array_values($parJour);
$categories=[];foreach($liste as $item){$cat=(string)($item['categorie']??'autre');$categories[$cat]=($categories[$cat]??0)+1;}arsort($categories);
?>
<!DOCTYPE html><html lang="fr"><?php require './includes/head.php';?><body class="layout-fixed sidebar-expand-lg bg-body-tertiary"><div class="app-wrapper"><?php require './includes/header.php';require './includes/sidebar.php';?><main class="app-main"><div class="app-content"><div class="container-fluid py-4"><h1 class="fs-3 mb-4">Gestion des réclamations</h1>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
 <p class="text-muted mb-0">Suivi, statistiques et exportation des réclamations.</p>
 <div class="d-flex gap-2">
  <form method="get" class="d-flex gap-2"><select class="form-select" name="periode" aria-label="Période statistique"><option value="7" <?= $periode===7?'selected':'' ?>>7 jours</option><option value="30" <?= $periode===30?'selected':'' ?>>30 jours</option><option value="90" <?= $periode===90?'selected':'' ?>>90 jours</option></select><button class="btn btn-outline-primary">Actualiser</button></form>
  <a class="btn btn-primary" target="_blank" href="export_reclamations_pdf.php">Exporter PDF</a>
 </div>
</div>
<div class="row g-3 mb-4">
 <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Total</div><div class="fs-2 fw-bold"><?= $totalReclamations ?></div></div></div></div>
 <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Nouvelles</div><div class="fs-2 fw-bold text-primary"><?= $totaux['nouvelle'] ?></div></div></div></div>
 <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">En cours</div><div class="fs-2 fw-bold text-warning"><?= $totaux['en_cours'] ?></div></div></div></div>
 <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Résolues · taux <?= $tauxTraitement ?>%</div><div class="fs-2 fw-bold text-success"><?= $totaux['resolue'] ?></div></div></div></div>
</div>
<div class="row g-3 mb-4 no-print">
 <div class="col-lg-8"><div class="card shadow-sm h-100"><div class="card-header fw-semibold">Évolution des réclamations — <?= $periode ?> derniers jours</div><div class="card-body"><canvas id="reclamationsEvolution" height="105"></canvas></div></div></div>
 <div class="col-lg-4"><div class="card shadow-sm h-100"><div class="card-header fw-semibold">Répartition par catégorie</div><div class="card-body"><canvas id="reclamationsCategories" height="180"></canvas><?php if(!$categories):?><p class="text-muted small mb-0">Aucune donnée disponible.</p><?php endif;?></div></div></div>
</div>
<div class="d-none d-print-block mb-3"><h2>Rapport des réclamations — Carthage Santé</h2><p>Généré le <?= date('d/m/Y à H:i') ?></p></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const labels=<?= json_encode($labelsGraph,JSON_UNESCAPED_UNICODE) ?>, values=<?= json_encode($valuesGraph) ?>;
 const catLabels=<?= json_encode(array_keys($categories),JSON_UNESCAPED_UNICODE) ?>, catValues=<?= json_encode(array_values($categories)) ?>;
 if(window.Chart){
  new Chart(document.getElementById('reclamationsEvolution'),{type:'line',data:{labels,datasets:[{label:'Réclamations reçues',data:values,borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,.12)',fill:true,tension:.35,pointRadius:2}]},options:{responsive:true,plugins:{legend:{display:true}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
  new Chart(document.getElementById('reclamationsCategories'),{type:'doughnut',data:{labels:catLabels,datasets:[{data:catValues,backgroundColor:['#2563eb','#16a34a','#f59e0b','#9333ea','#dc2626','#0891b2']}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
 }
});
</script><?php if($message):?><div class="alert alert-success"><?= $esc($message) ?></div><?php endif;?><?php if($erreur):?><div class="alert alert-danger"><?= $esc($erreur) ?></div><?php endif;?>
<?php foreach($liste as $r):?><div class="card shadow-sm mb-4"><div class="card-header d-flex justify-content-between flex-wrap gap-2"><div><strong>#<?= (int)$r['id_reclamation'] ?> — <?= $esc($r['sujet']) ?></strong><br><small><?= $esc($r['prenom'].' '.$r['nom']) ?> · <?= $esc($r['email']) ?> · <?= $esc(date('d/m/Y H:i',strtotime($r['date_reclamation']))) ?></small></div><span class="badge text-bg-info"><?= $esc($stats[$r['statut']]??$r['statut']) ?></span></div><div class="card-body"><p><strong>Catégorie :</strong> <?= $esc($r['categorie']) ?></p><p><?= nl2br($esc($r['description'])) ?></p>
<div class="bg-body-tertiary rounded p-3 mb-3"><strong>Historique des réponses et du traitement</strong>
<?php $hist=$svc->historique((int)$r['id_reclamation']); if($hist): ?><ul class="small mt-2"><?php foreach($hist as $h): ?><li><?= $esc(date('d/m/Y H:i',strtotime($h['date_changement']))) ?> — <?= $esc($h['message']) ?></li><?php endforeach; ?></ul><?php endif; ?><?php $rs=$svc->reponses((int)$r['id_reclamation']);if(!$rs):?><p class="text-muted mb-0 mt-2">Aucune réponse envoyée.</p><?php else:foreach($rs as $rp):?><div class="border-start border-3 ps-3 mt-2"><p class="mb-1"><?= nl2br($esc($rp['message'])) ?></p><small class="text-muted">Par <?= $esc($rp['prenom'].' '.$rp['nom']) ?> · <?= $esc(date('d/m/Y H:i',strtotime($rp['date_reponse']))) ?></small></div><?php endforeach;endif;?></div>
<div class="row g-3"><div class="col-lg-8"><form class="js-validated-form"  method="post"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="repondre"><input type="hidden" name="id_reclamation" value="<?= (int)$r['id_reclamation'] ?>"><label class="form-label">Répondre au patient</label><textarea class="form-control mb-2" name="message" rows="2" placeholder="Votre réponse..."></textarea><div class="d-flex gap-2"><select class="form-select" name="statut"><option value="en_cours">En cours</option><option value="resolue">Résolue</option><option value="rejetee">Rejetée</option></select><button class="btn btn-primary">Envoyer la réponse</button></div></form></div><div class="col-lg-4"><form class="js-validated-form"  method="post"><input type="hidden" name="csrf" value="<?= $esc($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="statut"><input type="hidden" name="id_reclamation" value="<?= (int)$r['id_reclamation'] ?>"><label class="form-label">Modifier le statut sans réponse</label><div class="d-flex gap-2"><select class="form-select" name="statut"><?php foreach($stats as $k=>$v):?><option value="<?= $esc($k) ?>" <?= $r['statut']===$k?'selected':'' ?>><?= $esc($v) ?></option><?php endforeach;?></select><button class="btn btn-outline-secondary">OK</button></div></form></div></div>
</div></div><?php endforeach;?><?php if(!$liste):?><div class="alert alert-light">Aucune réclamation reçue.</div><?php endif;?></div></div></main></div><?php require './includes/scripts.php';?></body></html>