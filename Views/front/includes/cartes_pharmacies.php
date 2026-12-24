<?php
//attend la variable $pharmaciesAffichees : un tableau de pharmacies tji mel page home wala mel bar mta el recherche
$pcCartes = new pharmacieC();
?>
<?php if (empty($pharmaciesAffichees)) { ?>
    <div class="alert alert-info text-center">Aucune pharmacie n'est ouverte en ce moment.</div>
<?php } else { ?>
    <div class="doctors-grid">
        <?php foreach ($pharmaciesAffichees as $p) {
            $photo = !empty($p['photo_profil_url']) ? $p['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
            $adresse = trim(($p['adresse'] ?? '') . ', ' . ($p['ville'] ?? ''), ', ');
            $horaires = $p['horaires_ouverture'] ?? '';
            $horairesPrecises = preg_match('/\d{1,2}:\d{2}/', $horaires) === 1;
            $ouverte = $horairesPrecises && $pcCartes->estOuverte($horaires);
            $distance = $p['distance'] ?? null;
            $surCarte = $p['latitude'] !== null && $p['longitude'] !== null && $p['latitude'] >= 30 && $p['latitude'] <= 38 && $p['longitude'] >= 7 && $p['longitude'] <= 12;
        ?>
            <div class="doctor-profile">
                <div class="profile-header">
                    <div class="doctor-avatar">
                        <img src="../<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($p['nom_officine'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="status-indicator <?= $ouverte ? 'available' : 'busy' ?>"
                            title="<?= $ouverte ? 'Ouverte maintenant' : 'Fermée' ?>"></span>
                    </div>
                    <div class="doctor-details">
                        <h4><?= htmlspecialchars($p['nom_officine'], ENT_QUOTES, 'UTF-8') ?></h4>
                        <div class="experience-info">
                            <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>
                            <?= htmlspecialchars($adresse !== '' ? $adresse : 'Ville non précisée', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <?php if ($distance !== null) { ?>
                            <div class="experience-info">
                                <i class="bi bi-signpost-2 me-2" aria-hidden="true"></i>
                                À <strong><?= number_format($distance, 1, ',', ' ') ?> km</strong> de vous
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="rating-section">
                    <i class="bi bi-clock me-2" aria-hidden="true"></i>
                    <span class="review-count"><?= htmlspecialchars($horaires !== '' ? $horaires : 'Horaires non précisés', ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="mb-3">
                    <?php if (!$horairesPrecises) { ?>
                        <span class="badge bg-secondary">Horaires non précisés</span>
                    <?php } else if ($ouverte) { ?>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Ouverte maintenant</span>
                    <?php } else { ?>
                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1" aria-hidden="true"></i>Fermée</span>
                    <?php } ?>
                    <?php if ($p['est_de_garde'] == 1) { ?>
                        <span class="badge bg-warning text-dark">De garde</span>
                    <?php } ?>
                </div>

                <div class="action-buttons">
                    <a href="pharmacie.php?id=<?= (int) $p['id_pharmacie'] ?>" class="btn btn-primary">
                        <i class="bi bi-capsule me-1" aria-hidden="true"></i>Voir le catalogue
                    </a>
                    <?php if ($surCarte) { ?>
                        <a href="carte.php?pharmacie=<?= (int) $p['id_pharmacie'] ?>" class="btn btn-primary">
                            <i class="bi bi-map me-1" aria-hidden="true"></i>Voir sur la carte
                        </a>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>