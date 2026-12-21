<?php
/** Rapport imprimable des réclamations. L'administrateur peut l'enregistrer en PDF depuis le navigateur. */
require_once __DIR__ . '/../front/includes/session.php';
require_once __DIR__ . '/../front/reclamations/ReclamationController.php';
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Accès interdit.'); }
$periode=(int)($_GET['periode']??30); if(!in_array($periode,[7,30,90],true))$periode=30;
$debut=(new DateTimeImmutable('today'))->modify('-'.($periode-1).' days')->format('Y-m-d 00:00:00');
$service=new ReclamationController(); $toutes=$service->toutes();
$liste=array_values(array_filter($toutes,static function($r)use($debut){return (string)$r['date_reclamation'] >= $debut;}));
$compte=['nouvelle'=>0,'en_cours'=>0,'resolue'=>0,'rejetee'=>0]; foreach($liste as $r){if(isset($compte[$r['statut']]))$compte[$r['statut']]++;}
$total=count($liste);$taux=$total?round($compte['resolue']/$total*100):0;
$labels=['nouvelle'=>'Nouvelle','en_cours'=>'En cours','resolue'=>'Résolue','rejetee'=>'Rejetée'];
$esc=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rapport des réclamations - Carthage Santé</title><link rel="stylesheet" href="../../Views/back/assets/css/reclamations_pdf.css"></head><body>
<header><div><h1>Carthage Santé</h1><p>Rapport de gestion des réclamations</p></div><div class="date">Généré le <?= date('d/m/Y à H:i') ?><br>Période : <?= $periode ?> derniers jours</div></header>
<section class="stats"><div><span>Total reçues</span><strong><?= $total ?></strong></div><div><span>Nouvelles</span><strong><?= $compte['nouvelle'] ?></strong></div><div><span>En cours</span><strong><?= $compte['en_cours'] ?></strong></div><div><span>Résolues</span><strong><?= $compte['resolue'] ?></strong></div><div><span>Taux de résolution</span><strong><?= $taux ?>%</strong></div></section>
<div class="actions"><button onclick="window.print()">Imprimer / Enregistrer en PDF</button><span>Dans la fenêtre d'impression, choisissez « Enregistrer au format PDF ».</span></div>
<h2>Détail des réclamations</h2><table><thead><tr><th>N°</th><th>Sujet</th><th>Utilisateur</th><th>Catégorie</th><th>Statut</th><th>Date</th></tr></thead><tbody>
<?php foreach($liste as $r):?><tr><td>#<?= (int)$r['id_reclamation'] ?></td><td><?= $esc($r['sujet']) ?></td><td><?= $esc(($r['prenom']??'').' '.($r['nom']??'')) ?></td><td><?= $esc($r['categorie']) ?></td><td><?= $esc($labels[$r['statut']]??$r['statut']) ?></td><td><?= $esc(date('d/m/Y H:i',strtotime($r['date_reclamation']))) ?></td></tr><?php endforeach;?>
<?php if(!$liste):?><tr><td colspan="6" class="empty">Aucune réclamation pour cette période.</td></tr><?php endif;?></tbody></table><footer>Document généré depuis l'espace administrateur Carthage Santé.</footer></body></html>
