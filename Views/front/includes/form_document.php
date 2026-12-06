<?php
// ============ FORMULAIRE COMMUN (ajout + modification d'un document) ============
// Variables attendues (preparees par documents.php / update_document.php) :
//   $types           : types de document permis pour ce role
//   $typeChoisi      : type a selectionner
//   $erreurs         : tableau des messages d'erreur
//   $texteBouton     : "Déposer" ou "Enregistrer"
//   $fichierObligatoire : true (ajout) ou false (modification)
$noms = [
    'analyse' => 'Analyse', 'radio' => 'Radio', 'photo' => 'Photo',
    'compte_rendu' => 'Compte rendu', 'autre' => 'Autre'
];
?>

<!-- Affichage des erreurs du controle de saisie -->
<?php if (!empty($erreurs)) { ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $e) { ?>
                <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<!-- enctype="multipart/form-data" est OBLIGATOIRE pour envoyer un fichier -->
<form action="" method="post" enctype="multipart/form-data" id="formDoc"
    data-obligatoire="<?= $fichierObligatoire ? '1' : '0' ?>" novalidate>

    <!-- Type de document -->
    <div class="mb-3">
        <label for="type_document" class="form-label">Type de document</label>
        <select name="type_document" id="type_document" class="form-select">
            <option value="">-- Choisir --</option>
            <?php foreach ($types as $t) { ?>
                <option value="<?= $t ?>" <?= $typeChoisi === $t ? 'selected' : '' ?>><?= $noms[$t] ?></option>
            <?php } ?>
        </select>
    </div>

    <!-- Fichier -->
    <div class="mb-3">
        <label for="fichier" class="form-label">
            Fichier (JPG, PNG ou PDF, 5 Mo max)
            <?= $fichierObligatoire ? '' : '- laisser vide pour garder le fichier actuel' ?>
        </label>
        <input type="file" name="fichier" id="fichier" class="form-control">
    </div>

    <button type="submit" class="btn btn-carthage"><?= $texteBouton ?></button>
    <a href="<?= $lienRetour ?>" class="btn btn-carthage-outline">Retour</a>
</form>