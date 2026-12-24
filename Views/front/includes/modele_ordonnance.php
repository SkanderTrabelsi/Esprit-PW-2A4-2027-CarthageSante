<?php
// ============ MODELE D'ORDONNANCE (aspect papier medical, imprimable) ============
// Variables attendues :
//   $o       : l'ordonnance (date_emission, diagnostic, contenu, bilan_demande)
//   $entete  : (facultatif) infos medecin + patient ; sinon on les lit dans $o
$e = isset($entete) ? $entete : $o;
$h = function ($t) { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); };
// Rend cliquable chaque nom de medicament du catalogue : le lien ouvre la page "Medicaments" avec ce nom dans la recherche
if (!function_exists('lierMedicaments')) {
    function lierMedicaments($texte) {
        static $mots = null;   // la liste est lue une seule fois
        if ($mots === null) {
            $mots = (new ordonnanceC())->motsMedicaments();
        }
        $propre = htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');   // on securise d'abord le texte
        if (empty($mots)) {
            return $propre;
        }
        // un seul motif "Doliprane|Efferalgan|..." : mot entier, majuscules ou minuscules
        $motif = '/(?<![\p{L}\p{N}&])(' . implode('|', array_map(function ($m) { return preg_quote($m, '/'); }, $mots)) . ')(?![\p{L}])/iu';
        return preg_replace_callback($motif, function ($t) {
            return '<a href="recherche_medicament.php?nom=' . urlencode($t[1]) . '" class="lien-medicament" title="Où trouver ce médicament ?">' . $t[1] . '</a>';
        }, $propre);
    }
}
?>

<?php if (!defined('STYLE_ORDONNANCE')) { define('STYLE_ORDONNANCE', 1); ?>
    <style>
        .ordonnance-papier { background: #fff; border: 1px solid #d9d4c7; border-top: 6px solid #104840; border-radius: 4px;
            padding: 28px 34px; margin-bottom: 12px; box-shadow: 0 2px 10px rgba(16, 72, 64, 0.08); color: #2b2f36; }
        .ordo-entete { display: flex; justify-content: space-between; gap: 20px; }
        .ordo-nom { font-size: 1.25rem; font-weight: 700; color: #104840; }
        .ordo-spec { color: #8A6A3B; font-weight: 600; }
        .ordo-petit { font-size: .85rem; color: #5b6068; }
        .ordo-marque { text-align: right; color: #104840; font-weight: 700; font-size: 1.1rem; white-space: nowrap; }
        .ordo-trait { border: 0; border-top: 2px solid #C09868; margin: 16px 0; opacity: 1; }
        .ordo-ligne { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .ordo-titre { text-align: center; letter-spacing: 6px; color: #104840; margin: 22px 0 18px; font-weight: 700; }
        .ordo-diag { font-style: italic; color: #4a4f57; }
        .ordo-rp { display: flex; gap: 14px; margin: 18px 0; }
        .ordo-rp .rp { font-size: 2.4rem; line-height: 1; color: #104840; font-family: serif; }
        .ordo-contenu { flex: 1; font-size: 1.05rem; line-height: 1.9;
            background-image: repeating-linear-gradient(transparent, transparent 1.9em, #e7e2d6 1.9em, #e7e2d6 calc(1.9em + 1px)); }
        .lien-medicament { color: #104840; font-weight: 700; text-decoration: underline dotted; text-underline-offset: 3px; }
        .lien-medicament:hover { color: #C09868; }
        .ordo-bilan { border-left: 3px solid #C09868; padding-left: 12px; margin: 14px 0; }
        .ordo-pied { display: flex; justify-content: flex-end; margin-top: 34px; }
        .ordo-signature { width: 230px; text-align: center; font-size: .85rem; color: #5b6068; border-top: 1px solid #9aa0a6; padding-top: 6px; }
        @media print {
            body * { visibility: hidden; }
            .ordonnance-papier, .ordonnance-papier * { visibility: visible; }
            .ordonnance-papier { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none; }
            .no-print { display: none !important; }
        }
    </style>
<?php } ?>

<div class="ordonnance-papier">

    <!-- En-tete : le medecin + la marque du site -->
    <div class="ordo-entete">
        <div>
            <div class="ordo-nom">Dr <?= $h(($e['medecin_prenom'] ?? '') . ' ' . ($e['medecin_nom'] ?? '')) ?></div>
            <div class="ordo-spec"><?= $h($e['specialite'] ?? '') ?></div>
            <?php if (!empty($e['num_ordre'])) { ?>
                <div class="ordo-petit">N° d'ordre : <?= $h($e['num_ordre']) ?></div>
            <?php } ?>
            <?php if (!empty($e['adresse_cabinet'])) { ?>
                <div class="ordo-petit"><?= $h($e['adresse_cabinet']) ?><?= !empty($e['ville']) ? ', ' . $h($e['ville']) : '' ?></div>
            <?php } ?>
            <?php if (!empty($e['medecin_tel'])) { ?>
                <div class="ordo-petit">Tél : <?= $h($e['medecin_tel']) ?></div>
            <?php } ?>
        </div>
        <div class="ordo-marque"><i class="bi bi-heart-pulse"></i> CarthageSanté</div>
    </div>

    <hr class="ordo-trait">

    <!-- Patient et date -->
    <div class="ordo-ligne">
        <span>Patient : <strong><?= $h(($e['patient_prenom'] ?? '') . ' ' . ($e['patient_nom'] ?? '')) ?></strong></span>
        <span>Le <?= date('d/m/Y', strtotime($o['date_emission'])) ?></span>
    </div>

    <h4 class="ordo-titre">ORDONNANCE</h4>

    <?php if (!empty($o['diagnostic'])) { ?>
        <p class="ordo-diag"><strong>Diagnostic :</strong> <?= nl2br($h($o['diagnostic'])) ?></p>
    <?php } ?>

    <!-- Prescription : le symbole Rp/ puis le contenu sur des lignes -->
    <div class="ordo-rp">
        <span class="rp">&#8478;</span>
        <div class="ordo-contenu"><?= nl2br(lierMedicaments($o['contenu'])) ?></div>
    </div>

    <?php if (!empty($o['bilan_demande'])) { ?>
        <div class="ordo-bilan"><strong>Bilan demandé :</strong><br><?= nl2br($h($o['bilan_demande'])) ?></div>
    <?php } ?>

    <!-- Signature -->
    <div class="ordo-pied">
        <div class="ordo-signature">Cachet et signature du médecin</div>
    </div>
</div>

<!-- Impression (seule l'ordonnance est imprimee) -->
<div class="text-end mb-3 no-print">
    <button type="button" class="btn btn-sm btn-carthage-outline" onclick="window.print()">
        <i class="bi bi-printer"></i> Imprimer
    </button>
</div>