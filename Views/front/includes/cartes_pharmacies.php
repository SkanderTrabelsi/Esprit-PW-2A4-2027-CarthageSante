<?php
//attend la variable $pharmaciesAffichees : le tableau retourne par ouvertesProches()
?>
<?php if (empty($pharmaciesAffichees)) { ?>
    <div class="alert alert-info text-center">Aucune pharmacie n'est ouverte en ce moment.</div>
<?php } else { ?>
    <div class="doctors-grid">
        <?php foreach ($pharmaciesAffichees as $p) {
            $photo = !empty($p['photo_profil_url']) ? $p['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
            $adresse = trim($p['adresse'] . ', ' . $p['ville'], ', ');
        ?>
            <div class="doctor-profile">
                <div class="profile-header">
                    <div class="doctor-avatar">
                        <img src="../<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($p['nom_officine'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="status-indicator available" title="Ouverte maintenant"></span>
                    </div>
                    <div class="doctor-details">
                        <h4><?= htmlspecialchars($p['nom_officine'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <div class="experience-info">
                            <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>
                            <?= htmlspecialchars($adresse, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <?php if ($p['distance'] !== null) { ?>
                            <div class="experience-info">
                                <i class="bi bi-signpost-2 me-2" aria-hidden="true"></i>
                                À <strong><?= number_format($p['distance'], 1, ',', ' ') ?> km</strong> de vous
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="rating-section">
                    <i class="bi bi-clock me-2" aria-hidden="true"></i>
                    <span class="review-count"><?= htmlspecialchars($p['horaires_ouverture'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="mb-3">
                    <span class="badge bg-success">Ouverte maintenant</span>
                    <?php if ($p['est_de_garde'] == 1) { ?>
                        <span class="badge bg-warning text-dark">De garde</span>
                    <?php } ?>
                </div>

                <div class="action-buttons">
                    <a href="pharmacie.php?id=<?= (int) $p['id_pharmacie'] ?>" class="btn btn-primary w-100">
                        <i class="bi bi-capsule me-1" aria-hidden="true"></i>Voir le catalogue
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>