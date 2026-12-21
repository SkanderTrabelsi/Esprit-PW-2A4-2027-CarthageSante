<?php
//attend $campagnes (rechercheC::campagnes) et $mesCampagnes (ids des campagnes ou le client est deja inscrit)
?>
<div class="doctors-grid">
    <?php foreach ($campagnes as $c) {
        $restantes = max(0, (int) $c['nb_places'] - (int) $c['nb_inscrits']);
        $dejaInscrit = in_array($c['id_campagne'], $mesCampagnes);
    ?>
        <div class="doctor-profile">
            <div class="profile-header">
                <div class="doctor-avatar">
                    <span class="avatar-icone avatar-don"><i class="bi bi-droplet-half" aria-hidden="true"></i></span>
                </div>
                <div class="doctor-details">
                    <h4><?= htmlspecialchars($c['titre'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <span class="specialty-tag"><?= date('d/m/Y', strtotime($c['date_campagne'])) ?></span>
                    <div class="experience-info">
                        <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>
                        <?= htmlspecialchars($c['lieu'] . ', ' . $c['ville'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </div>

            <div class="rating-section">
                <i class="bi bi-clock me-2" aria-hidden="true"></i>
                <span class="review-count"><?= substr($c['heure_debut'], 0, 5) ?> - <?= substr($c['heure_fin'], 0, 5) ?> · <?= $restantes ?> place(s) restante(s)</span>
            </div>

            <div class="action-buttons">
                <?php if (empty($_SESSION['id_utilisateur'])) { ?>
                    <a href="login.php" class="btn btn-primary w-100">Se connecter pour s'inscrire</a>
                <?php } else if ($dejaInscrit) { ?>
                    <span class="btn btn-outline-success w-100 disabled">Déjà inscrit(e)</span>
                <?php } else if ($restantes === 0) { ?>
                    <span class="btn btn-outline-danger w-100 disabled">Complet</span>
                <?php } else { ?>
                    <a href="inscription_don.php?id_campagne=<?= (int) $c['id_campagne'] ?>" class="btn btn-primary w-100">
                        <i class="bi bi-droplet-half me-1" aria-hidden="true"></i>S'inscrire
                    </a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>