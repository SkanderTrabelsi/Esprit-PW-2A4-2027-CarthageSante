<?php
require_once '../../Controllers/front/includes/session.php';
require_once '../../db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: ../front/login.php'); exit; }
$db = config::getConnexion();
$sql = "SELECT r.id_reclamation, r.sujet, r.categorie, r.description, r.statut, r.date_reclamation,
               u.nom, u.prenom, u.email
        FROM reclamations r
        JOIN utilisateurs u ON u.id_utilisateur = r.id_utilisateur
        ORDER BY r.date_reclamation DESC";
$rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$labels = ['nouvelle'=>'Nouvelle','en_cours'=>'En cours','resolue'=>'Résolue','rejetee'=>'Rejetée'];
$esc = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Rapport des réclamations — Carthage Santé</title>
<style>
body{font-family:Arial,sans-serif;color:#172033;margin:28px}h1{color:#174a83;margin-bottom:4px}.muted{color:#64748b}
.summary{display:flex;gap:12px;margin:22px 0}.metric{border:1px solid #dbe3ed;border-radius:8px;padding:12px;flex:1}.metric strong{display:block;font-size:22px;margin-top:5px}
table{width:100%;border-collapse:collapse;font-size:12px}th,td{border:1px solid #d7dee8;padding:8px;text-align:left;vertical-align:top}th{background:#edf3f9}tr{break-inside:avoid}.desc{max-width:300px;white-space:pre-wrap;overflow-wrap:anywhere}
.actions{margin:18px 0}.btn{background:#175ea8;color:#fff;border:0;padding:10px 16px;border-radius:6px;cursor:pointer}
@media print{body{margin:10mm}.actions{display:none}a{color:inherit;text-decoration:none}thead{display:table-header-group}}
</style></head><body>
<h1>Carthage Santé — Rapport des réclamations</h1>
<p class="muted">Rapport généré le <?= date('d/m/Y à H:i') ?> · <?= count($rows) ?> réclamation(s)</p>
<div class="summary">
<?php foreach (['nouvelle'=>'Nouvelles','en_cours'=>'En cours','resolue'=>'Résolues','rejetee'=>'Rejetées'] as $key=>$label):
$count=0; foreach($rows as $row){if($row['statut']===$key)$count++;} ?>
<div class="metric"><?= $esc($label) ?><strong><?= $count ?></strong></div>
<?php endforeach; ?>
</div>
<div class="actions"><button class="btn" onclick="window.print()">Imprimer / Enregistrer en PDF</button></div>
<table><thead><tr><th>ID</th><th>Sujet / description</th><th>Patient</th><th>Catégorie</th><th>Statut</th><th>Date</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td>#<?= (int)$r['id_reclamation'] ?></td>
<td><strong><?= $esc($r['sujet']) ?></strong><div class="desc"><?= $esc($r['description']) ?></div></td>
<td><?= $esc(trim($r['prenom'].' '.$r['nom'])) ?><br><?= $esc($r['email']) ?></td>
<td><?= $esc($r['categorie']) ?></td><td><?= $esc($labels[$r['statut']] ?? $r['statut']) ?></td>
<td><?= $esc(date('d/m/Y H:i', strtotime($r['date_reclamation']))) ?></td>
</tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6">Aucune réclamation.</td></tr><?php endif; ?>
</tbody></table>
</body></html>
