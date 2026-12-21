<?php
/*
 * Formulaire commun back office : ajout (add_campagne.php) et modification (modif_campagne.php)
 * Variables attendues : $valeurs (array), $texteBouton (string)
 */
require_once __DIR__ . '/../../../Controllers/front/campagneDonC.php';
$v = fn($k) => htmlspecialchars($valeurs[$k] ?? '', ENT_QUOTES, 'UTF-8');
?>
<form action="" method="post" id="formu" novalidate>
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-8">
                <label for="campTitre" class="form-label">Titre</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campTitre" name="titre" type="text" class="form-control" placeholder="Ex : Collecte de sang - Esprit" value="<?= $v('titre') ?>">
                    <div class="input-group-text"><span class="bi bi-droplet"></span></div>
                </div>
            </div>

            <div class="col-md-4">
                <label for="campOrganisateur" class="form-label">Organisateur</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campOrganisateur" name="organisateur" type="text" class="form-control" placeholder="Organisateur" value="<?= $v('organisateur') ?>">
                    <div class="input-group-text"><span class="bi bi-building"></span></div>
                </div>
            </div>

            <div class="col-md-4">
                <label for="campVille" class="form-label">Ville</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campVille" name="ville" type="text" class="form-control" placeholder="Ville" value="<?= $v('ville') ?>">
                    <div class="input-group-text"><span class="bi bi-geo-alt"></span></div>
                </div>
            </div>

            <div class="col-md-8">
                <label for="campLieu" class="form-label">Lieu</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campLieu" name="lieu" type="text" class="form-control" placeholder="Adresse du lieu de la collecte" value="<?= $v('lieu') ?>">
                    <div class="input-group-text"><span class="bi bi-pin-map"></span></div>
                </div>
            </div>

            <div class="col-md-3">
                <label for="campDate" class="form-label">Date</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campDate" name="date_campagne" type="date" class="form-control" value="<?= $v('date_campagne') ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label for="campHeureDebut" class="form-label">Heure de début</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campHeureDebut" name="heure_debut" type="time" class="form-control" value="<?= substr($valeurs['heure_debut'] ?? '', 0, 5) ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label for="campHeureFin" class="form-label">Heure de fin</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campHeureFin" name="heure_fin" type="time" class="form-control" value="<?= substr($valeurs['heure_fin'] ?? '', 0, 5) ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label for="campPlaces" class="form-label">Nombre de places</label>
                <span class="err"></span>
                <div class="input-group">
                    <input id="campPlaces" name="nb_places" type="text" class="form-control" placeholder="Ex : 80" value="<?= $v('nb_places') ?>">
                    <div class="input-group-text"><span class="bi bi-people"></span></div>
                </div>
            </div>

            <div class="col-md-4">
                <label for="campStatut" class="form-label">Statut</label>
                <span class="err"></span>
                <div class="input-group">
                    <select id="campStatut" name="statut" class="form-select">
                        <?php foreach (campagneDonC::$statuts as $code => $s): ?>
                            <option value="<?= $code ?>" <?= ($valeurs['statut'] ?? 'prevue') === $code ? 'selected' : '' ?>><?= $s[0] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="col-12">
                <label for="campDescription" class="form-label">Description (facultative)</label>
                <span class="err"></span>
                <div class="input-group">
                    <textarea id="campDescription" name="description" rows="4" class="form-control" placeholder="Informations utiles pour les donneurs"><?= $v('description') ?></textarea>
                </div>
            </div>

        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($texteBouton, ENT_QUOTES, 'UTF-8') ?></button>
        <a href="liste_campagnes.php" class="btn btn-outline-secondary ms-2">Annuler</a>
    </div>
</form>
