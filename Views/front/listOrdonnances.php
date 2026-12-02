<?php
require_once __DIR__ . '/../../session_test.php';
require_once __DIR__ . '/../../Controller/OrdonnanceController.php';

if ($_SESSION['role'] !== 'patient') die('Accès refusé');

// Le contrôleur filtre sur id_patient : impossible de voir celles d'un autre
$liste = (new OrdonnanceController())
    ->listOrdonnancesPatient((int) $_SESSION['id_utilisateur']);
?>
<h1>Mes ordonnances</h1>

<?php if (empty($liste)): ?>
  <p>Aucune ordonnance pour le moment.</p>
<?php endif; ?>

<?php foreach ($liste as $o): ?>
  <div style="border:1px solid #999; margin:10px; padding:10px">
    <h3>Ordonnance du <?= date('d/m/Y', strtotime($o['date_emission'])) ?></h3>
    <p><strong>Médecin :</strong>
       Dr <?= htmlspecialchars($o['medecin_nom'].' '.$o['medecin_prenom']) ?>
       (<?= htmlspecialchars($o['specialite']) ?>)</p>
    <p><strong>Rendez-vous du :</strong>
       <?= date('d/m/Y H:i', strtotime($o['date_rendez_vous'])) ?></p>
    <p><strong>Diagnostic :</strong> <?= nl2br(htmlspecialchars($o['diagnostic'])) ?></p>
    <p><strong>Ordonnance :</strong> <?= nl2br(htmlspecialchars($o['contenu'])) ?></p>
    <?php if (!empty($o['bilan_demande'])): ?>
      <p><strong>Bilan demandé :</strong> <?= nl2br(htmlspecialchars($o['bilan_demande'])) ?></p>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
<!-- Pas de bouton Modifier/Supprimer : le patient lit seulement -->