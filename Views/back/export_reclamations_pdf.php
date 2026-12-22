<?php
$pageTitle = 'Rapport des réclamations';
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/reclamations/ReclamationController.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}
$service = new ReclamationController();
$rows = $service->donneesRapport();
$stats = $service->statistiques();
$e = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$labels = ['nouvelle'=>'Nouvelle', 'en_cours'=>'En cours', 'resolue'=>'Résolue', 'rejetee'=>'Rejetée'];
$priorites = ['faible'=>'Faible', 'moyenne'=>'Moyenne', 'elevee'=>'Élevée', 'critique'=>'Critique'];
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rapport des réclamations — Carthage Santé</title>
<style>
*{box-sizing:border-box}body{font:13px/1.45 Arial,sans-serif;color:#202733;margin:28px}.top{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:3px solid #0d6efd;padding-bottom:16px}.brand{font-size:23px;font-weight:700;color:#124b78}.muted{color:#687386}.actions{margin:18px 0}.btn{border:0;border-radius:6px;background:#0d6efd;color:#fff;padding:10px 16px;font-weight:700;cursor:pointer}.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:18px 0}.stat{border:1px solid #dce2ea;border-radius:8px;padding:12px}.stat b{display:block;font-size:22px}.stat span{color:#687386}.table-wrap{overflow:visible}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{border:1px solid #dce2ea;padding:8px;text-align:left;vertical-align:top}th{background:#edf3fa;color:#1c3654}.pill{display:inline-block;border-radius:20px;background:#edf3fa;padding:3px 8px}.foot{margin-top:20px;border-top:1px solid #ddd;padding-top:10px;color:#687386;font-size:11px}
@media print{@page{size:A4 landscape;margin:12mm}body{margin:0;font-size:10px}.actions{display:none}.stat{padding:8px}th,td{padding:5px;break-inside:avoid}tr{break-inside:avoid}.top{break-after:avoid}}
</style></head><body>
<header class="top"><div><div class="brand">CARTHAGE SANTÉ</div><h1>Rapport des réclamations</h1><div class="muted">Rapport administratif — données issues du système</div></div><div class="muted">Généré le <?= date('d/m/Y à H:i') ?><br>Total : <?= (int)$stats['total'] ?> réclamation(s)</div></header>
<div class="actions"><button class="btn" onclick="window.print()">Imprimer / Enregistrer en PDF</button> <span class="muted">Dans la fenêtre d’impression, choisissez « Enregistrer au format PDF ».</span></div>
<section class="stats"><div class="stat"><b><?= (int)$stats['total'] ?></b><span>Total</span></div><div class="stat"><b><?= (int)$stats['traitees'] ?></b><span>Traitées</span></div><div class="stat"><b><?= (int)$stats['en_attente'] ?></b><span>En attente</span></div><div class="stat"><b><?= $e($stats['taux_traitement']) ?>%</b><span>Taux de traitement</span></div></section>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Sujet</th><th>Utilisateur</th><th>Catégorie</th><th>Statut</th><th>Priorité</th><th>Date de création</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="7">Aucune réclamation.</td></tr><?php else: foreach ($rows as $r): ?><tr><td>#<?= (int)$r['id_reclamation'] ?></td><td><?= $e($r['sujet']) ?></td><td><?= $e(trim(($r['prenom'] ?? '').' '.($r['nom'] ?? ''))) ?><br><span class="muted"><?= $e($r['email']) ?></span></td><td><?= $e($r['categorie']) ?></td><td><span class="pill"><?= $e($labels[$r['statut']] ?? $r['statut']) ?></span></td><td><?= $e($priorites[$r['priorite'] ?? ''] ?? ($r['priorite'] ?: 'Non définie')) ?></td><td><?= $e(date('d/m/Y H:i', strtotime($r['date_reclamation']))) ?></td></tr><?php endforeach; endif; ?>
</tbody></table></div><div class="foot">Document interne — Carthage Santé. Les priorités sont affichées si le champ correspondant existe dans la base de données.</div>
<script>window.addEventListener('load',()=>{ if(new URLSearchParams(location.search).get('print')==='1') window.print(); });</script>
</body></html>
