<?php
//barre de recherche al site lkolou : medicaments, medecins, pharmacies, dons de sang
?>
<form class="search-form" action="recherche.php" method="get" role="search">
    <div class="search-input-group">
        <div class="input-wrapper">
            <i class="bi bi-search" aria-hidden="true"></i>
            <label class="visually-hidden" for="champ-recherche">Rechercher sur Carthage Santé</label>
            <input type="text" class="form-control" id="champ-recherche" name="q"
                value="<?= htmlspecialchars($q ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Médicament, médecin, pharmacie, don de sang..." autocomplete="off">
        </div>
        <button type="submit" class="search-btn">
            <i class="bi bi-search" aria-hidden="true"></i>
            Rechercher
        </button>
    </div>
</form>