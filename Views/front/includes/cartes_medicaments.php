<?php
//attend $medicaments (rechercheC::medicaments) et $dispo
?>
<div class="doctors-grid">
    <?php foreach ($medicaments as $m) {
        $disponible = ((int) $m['nb_pharmacies'] > 0);
    ?>
        <div class="doctor-profile">
            <div class="profile-header">
                <div class="doctor-avatar">
                    <?php if ($disponible && !empty($m['image'])) { ?>
                        <img src="../<?= htmlspecialchars($m['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    <?php } else { ?>
                        <span class="avatar-icone"><i class="bi bi-capsule" aria-hidden="true"></i></span>
                    <?php } ?>
                    <span class="status-indicator <?= $disponible ? 'available' : 'busy' ?>"
                        title="<?= $disponible ? 'Disponible' : 'Indisponible' ?>"></span>
                </div>
                <div class="doctor-details">
                    <h4><?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <span class="specialty-tag"><?= htmlspecialchars($m['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <div class="rating-section">
                <?php if ($disponible) { ?>
                    <i class="bi bi-tag me-2" aria-hidden="true"></i>
                    <span class="review-count">À partir de <?= number_format((float) $m['prix_min'], 3, ',', ' ') ?> DT · <?= (int) $m['nb_pharmacies'] ?> pharmacie(s)</span>
                <?php } else { ?>
                    <i class="bi bi-x-circle me-2" aria-hidden="true"></i>
                    <span class="review-count">Indisponible actuellement</span>
                <?php } ?>
            </div>

            <div class="action-buttons">
                <?php if ($disponible) { ?>
                    <a href="recherche_medicament.php?nom=<?= urlencode($m['nom']) ?>" class="btn btn-primary w-100">
                        <i class="bi bi-shop me-1" aria-hidden="true"></i>Voir les pharmacies
                    </a>
                <?php } else { ?>
                    <a href="recherche_medicament.php?nom=<?= urlencode($m['nom']) ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Voir des alternatives
                    </a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>