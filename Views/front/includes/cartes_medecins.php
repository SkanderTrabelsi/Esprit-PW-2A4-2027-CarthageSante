<?php
//attend la variable $medecinsAffiches : un tableau de medecins mel bar de rech el fichier rechercheC
?>
<div class="doctors-grid">
    <?php foreach ($medecinsAffiches as $m) {
        $photo = !empty($m['photo_profil_url']) ? $m['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
        $enLigne = (int) $m['teleconsultation_active'] === 1;
        //patient : formulaire de rendez-vous, sinon : connexion
        $lienReserver = (($_SESSION['role'] ?? '') === 'patient') ? 'add_rdv.php?id_medecin=' . (int) $m['id_medecin'] : 'login.php';
    ?>
        <div class="doctor-profile">
            <div class="profile-header">
                <div class="doctor-avatar">
                    <img src="../<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Dr. <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    <span class="status-indicator <?= $enLigne ? 'available' : 'busy' ?>"
                        title="<?= $enLigne ? 'Téléconsultation disponible' : 'Au cabinet uniquement' ?>"></span>
                </div>
                <div class="doctor-details">
                    <h4>Dr. <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <span class="specialty-tag"><?= htmlspecialchars($m['specialite'], ENT_QUOTES, 'UTF-8') ?></span>
                    <div class="experience-info">
                        <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>
                        <span><?= htmlspecialchars($m['ville'] ?: 'Ville non précisée', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </div>
            <div class="rating-section">
                <i class="bi bi-clock me-2" aria-hidden="true"></i>
                <span class="review-count"><?= htmlspecialchars($m['horaires_travail'] ?: 'Horaires non précisés', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="action-buttons">
                <a href="<?= htmlspecialchars($lienReserver, ENT_QUOTES, 'UTF-8') ?>" class="btn-primary text-center text-decoration-none">Réserver</a>
            </div>
        </div>
    <?php } ?>
</div>