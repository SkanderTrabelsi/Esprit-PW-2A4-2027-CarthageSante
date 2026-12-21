<?php
// ============ FORMULAIRE COMMUN (ajout + modification) ============
// Variables attendues (preparees par add_rdv.php / update_rdv.php) :
//   $medecins   : liste des medecins pour le <select>
//   $valeurs    : valeurs a afficher dans les champs (vides pour un ajout, remplies pour une modification)
//   $erreurs    : tableau des messages d'erreur
//   $texteBouton: texte du bouton ("Réserver" ou "Enregistrer")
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

<form action="" method="post" id="formRdv" novalidate>

    <!-- Choix du medecin -->
    <div class="mb-3">
        <label for="id_medecin" class="form-label">Médecin</label>
                <!-- Recherche : nom, specialite ou ville (filtre la liste ci-dessous) -->
        <input type="text" id="recherche_medecin" class="form-control mb-2" autocomplete="off"
            placeholder="Rechercher par nom, spécialité ou ville (ex : Tunis, dermatologue...)">
        <select name="id_medecin" id="id_medecin" class="form-select">
            <option value="">-- Choisir un médecin --</option>
            <?php foreach ($medecins as $m) { ?>
               <option value="<?= $m['id_medecin'] ?>" data-en-ligne="<?= (int) $m['teleconsultation_active'] ?>" <?= ((int) $valeurs['id_medecin'] === (int) $m['id_medecin']) ? 'selected' : '' ?>>
                    Dr <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom'], ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars($m['specialite'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($m['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
                    <?= $m['teleconsultation_active'] ? ' - en ligne possible' : '' ?>
                </option>
            <?php } ?>
        </select>
    </div>

       <!-- Date : le patient choisit un JOUR, puis un CRENEAU de 45 min -->
    <div class="mb-3">
        <label for="jour" class="form-label">Jour</label>
        <input type="date" id="jour" class="form-control"
            value="<?= htmlspecialchars(substr($valeurs['date_rendez_vous'], 0, 10), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Créneau (45 min)</label>
        <!-- le JS remplit cette zone avec des boutons (data-exclude = id du rdv modifie, 0 pour un ajout) -->
        <div id="creneaux" class="d-flex flex-wrap gap-2" data-exclude="<?= (int) ($id ?? 0) ?>">
            <span class="text-muted">Choisissez un médecin et un jour.</span>
        </div>
        <!-- champ envoye au serveur : rempli par le JS quand le patient clique un creneau -->
        <input type="hidden" name="date_rendez_vous" id="date_rendez_vous"
            value="<?= htmlspecialchars($valeurs['date_rendez_vous'], ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <!-- Type : cabinet ou en ligne -->
    <div class="mb-3">
        <label for="type_rendez_vous" class="form-label">Type de rendez-vous</label>
        <select name="type_rendez_vous" id="type_rendez_vous" class="form-select">
            <option value="cabinet" <?= $valeurs['type_rendez_vous'] === 'cabinet' ? 'selected' : '' ?>>Au cabinet</option>
            <option value="en_ligne" <?= $valeurs['type_rendez_vous'] === 'en_ligne' ? 'selected' : '' ?>>En ligne</option>
        </select>
    </div>

    <!-- Symptomes -->
    <div class="mb-3">
        <label for="description_symptomes" class="form-label">Description des symptômes</label>
        <textarea name="description_symptomes" id="description_symptomes" rows="4"
            class="form-control"><?= htmlspecialchars($valeurs['description_symptomes'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <!-- Duree des symptomes (facultatif) -->
    <div class="mb-3">
        <label for="duree_symptomes" class="form-label">Depuis combien de temps ? (facultatif)</label>
        <input type="text" name="duree_symptomes" id="duree_symptomes" class="form-control" placeholder="ex : 3 jours"
            value="<?= htmlspecialchars($valeurs['duree_symptomes'], ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <!-- Niveau d'urgence -->
    <div class="mb-3">
        <label for="niveau_urgence" class="form-label">Niveau d'urgence</label>
        <select name="niveau_urgence" id="niveau_urgence" class="form-select">
            <option value="faible" <?= $valeurs['niveau_urgence'] === 'faible' ? 'selected' : '' ?>>Faible</option>
            <option value="moyen" <?= $valeurs['niveau_urgence'] === 'moyen' ? 'selected' : '' ?>>Moyen</option>
            <option value="eleve" <?= $valeurs['niveau_urgence'] === 'eleve' ? 'selected' : '' ?>>Élevé</option>
        </select>
    </div>

    <button type="submit" class="btn btn-carthage"><?= $texteBouton ?></button>
    <a href="liste_rdv.php" class="btn btn-carthage-outline">Retour</a>
</form>
<script src="../assets/js/dictee.js"></script>
<script src="../assets/js/urgence_ia.js"></script>
