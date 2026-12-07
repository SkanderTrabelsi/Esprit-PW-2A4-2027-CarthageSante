<?php
/*
 * Formulaire commun : inscription (inscription_don.php) et modification (modif_inscription_don.php)
 * Variables attendues : $campagne (array), $valeurs (array), $texteBouton (string)
 */
/** @var array $campagne */
/** @var array $valeurs */
/** @var string $texteBouton */




require_once __DIR__ . '/../../../Controllers/front/inscriptionDonC.php';
$v = fn($k) => htmlspecialchars($valeurs[$k] ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="don-recap">
    <h5 class="mb-1"><?= htmlspecialchars($campagne['titre'], ENT_QUOTES, 'UTF-8') ?></h5>
    <div><i class="bi bi-calendar-event me-1"></i><?= date('d/m/Y', strtotime($campagne['date_campagne'])) ?>
        &nbsp;·&nbsp;<i class="bi bi-clock me-1"></i><?= substr($campagne['heure_debut'], 0, 5) ?> - <?= substr($campagne['heure_fin'], 0, 5) ?></div>
    <div><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($campagne['lieu'] . ', ' . $campagne['ville'], ENT_QUOTES, 'UTF-8') ?></div>
</div>

<form action="" method="post" id="formu" novalidate
      data-date-campagne="<?= htmlspecialchars($campagne['date_campagne'], ENT_QUOTES, 'UTF-8') ?>"
      data-heure-debut="<?= substr($campagne['heure_debut'], 0, 5) ?>"
      data-heure-fin="<?= substr($campagne['heure_fin'], 0, 5) ?>"
      data-delai="<?= inscriptionDonC::DELAI_MIN_JOURS ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label for="typeDon">Type de don</label>
            <span class="err"></span>
            <div class="input-group">
                <select id="typeDon" name="type_don" class="form-select">
                    <option value="">Choisir un type de don</option>
                    <?php foreach (inscriptionDonC::$types as $code => $libelle): ?>
                        <option value="<?= $code ?>" <?= ($valeurs['type_don'] ?? '') === $code ? 'selected' : '' ?>><?= $libelle ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <label for="natureDon">Nature du don</label>
            <span class="err"></span>
            <div class="input-group">
                <select id="natureDon" name="nature_don" class="form-select">
                    <option value="">Choisir la nature du don</option>
                    <?php foreach (inscriptionDonC::$natures as $code => $libelle): ?>
                        <option value="<?= $code ?>" <?= ($valeurs['nature_don'] ?? '') === $code ? 'selected' : '' ?>><?= $libelle ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <label for="dateRdv">Date du rendez-vous</label>
            <span class="err"></span>
            <div class="input-group">
                <input id="dateRdv" name="date_rdv" type="date" class="form-control"
                       value="<?= $v('date_rdv') !== '' ? $v('date_rdv') : htmlspecialchars($campagne['date_campagne'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <div class="col-md-6">
            <label for="heureRdv">Heure du rendez-vous</label>
            <span class="err"></span>
            <div class="input-group">
                <input id="heureRdv" name="heure_rdv" type="time" class="form-control"
                       value="<?= substr($valeurs['heure_rdv'] ?? '', 0, 5) ?>">
            </div>
        </div>

        <div class="col-12">
            <span class="err"></span>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="dejaDonne" name="deja_donne"
                       <?= !empty($valeurs['deja_donne']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="dejaDonne">J'ai déjà donné mon sang</label>
            </div>
        </div>

        <div id="champsDernierDon" class="col-12 <?= !empty($valeurs['deja_donne']) ? '' : 'd-none' ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="dateDernierDon">Date du dernier don</label>
                    <span class="err"></span>
                    <div class="input-group">
                        <input id="dateDernierDon" name="date_dernier_don" type="date" class="form-control"
                               value="<?= $v('date_dernier_don') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="lieuDernierDon">Lieu du dernier don</label>
                    <span class="err"></span>
                    <div class="input-group">
                        <input id="lieuDernierDon" name="lieu_dernier_don" type="text" class="form-control"
                               placeholder="Ex : Centre de transfusion de Tunis" value="<?= $v('lieu_dernier_don') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn-don"><i class="bi bi-droplet-fill me-1"></i><?= htmlspecialchars($texteBouton, ENT_QUOTES, 'UTF-8') ?></button>
        <a href="don_sang.php" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
    </div>
</form>
