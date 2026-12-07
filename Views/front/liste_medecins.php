<?php
$pageTitle = "Nos médecins";
$currentPage = "liste_medecins";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medecinC.php';

$ctrl = new medecinC();

// 1) criteres de recherche (formulaire GET : nom + specialite)
$nom = trim($_GET['nom'] ?? '');
$specialite = trim($_GET['specialite'] ?? '');

// 2) READ : medecins actifs (filtres appliques cote SQL) + specialites pour la liste deroulante
$medecins = $ctrl->rechercherMedecins($nom, $specialite);
$specialites = $ctrl->listeSpecialites();

// 3) fonctions d'affichage
function h($t) {
    return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
}
// lien du bouton "Prendre rendez-vous" : patient -> formulaire, sinon -> connexion
function lienRdv($idMedecin) {
    if (($_SESSION['role'] ?? '') === 'patient') {
        return 'add_rdv.php?id_medecin=' . (int) $idMedecin;
    }
    return 'login.php';
}
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">
        <!-- Titre de la page -->
        <div class="page-title page-title-compact">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Nos médecins</h1>
                        </div> 
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Médecins</li>
                    </ol>
                </div>
            </nav>
        </div>

        <!-- Find A Doctor Section -->
        <section id="find-a-doctor" class="find-a-doctor section">
            <div class="container">

                <!-- Barre de recherche -->
                <div class="search-section">
                    <form class="search-form" method="get" action="liste_medecins.php">
                        <div class="search-input-group">
                            <div class="input-wrapper">
                                <i class="bi bi-person"></i>
                                <input type="text" name="nom" class="form-control" placeholder="Saisissez le nom du médecin"
                                    value="<?= h($nom) ?>" autocomplete="off">
                            </div>
                            <div class="select-wrapper">
                                <i class="bi bi-heart-pulse"></i>
                                <select name="specialite" class="form-select">
                                    <option value="">Toutes les spécialités</option>
                                    <?php foreach ($specialites as $sp) { ?>
                                        <option value="<?= h($sp) ?>" <?= $sp === $specialite ? 'selected' : '' ?>><?= h($sp) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <button type="submit" class="search-btn">
                                <i class="bi bi-search"></i> Trouver des médecins
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Legende de la pastille de statut -->
                <div class="d-flex justify-content-center gap-4 mt-4 small text-muted">
                    <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#10b981"></span>Téléconsultation disponible</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#f59e0b"></span>Au cabinet uniquement</span>
                </div>

                <!-- Liste des medecins (vient de la base de donnees) -->
                <?php if (empty($medecins)) { ?>
                    <div class="alert alert-info text-center mt-5">Aucun médecin ne correspond à votre recherche.</div>
                <?php } else { ?>
                    <div class="doctors-grid">
                        <?php foreach ($medecins as $m) {
                            $photo = !empty($m['photo_profil_url']) ? $m['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
                            $enLigne = (int) $m['teleconsultation_active'] === 1;
                            $nomComplet = 'Dr. ' . $m['prenom'] . ' ' . $m['nom'];
                        ?>
                            <div class="doctor-profile" data-aos="fade-up">
                                <div class="profile-header">
                                    <div class="doctor-avatar">
                                        <img src="../<?= h($photo) ?>" alt="<?= h($nomComplet) ?>">
                                        <span class="status-indicator <?= $enLigne ? 'available' : 'busy' ?>"
                                            title="<?= $enLigne ? 'Téléconsultation disponible' : 'Au cabinet uniquement' ?>"></span>
                                    </div>
                                    <div class="doctor-details">
                                        <h4><?= h($nomComplet) ?></h4>
                                        <span class="specialty-tag"><?= h($m['specialite']) ?></span>
                                        <div class="experience-info">
                                            <i class="bi bi-geo-alt me-2"></i>
                                            <span><?= h($m['ville'] ?: 'Ville non précisée') ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="rating-section">
                                    <i class="bi bi-clock me-2"></i>
                                    <span class="review-count"><?= h($m['horaires_travail'] ?: 'Horaires non précisés') ?></span>
                                </div>

                                <div class="action-buttons">
                                    <button type="button" class="btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#modalMedecin<?= (int) $m['id_medecin'] ?>">Voir les détails</button>
                                    <a href="<?= h(lienRdv($m['id_medecin'])) ?>" class="btn-primary text-center text-decoration-none">Prenez rendez-vous dès maintenant</a>
                                </div>
                            </div>

                            <!-- Fenetre "View Details" -->
                            <div class="modal fade" id="modalMedecin<?= (int) $m['id_medecin'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?= h($nomComplet) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="text-center mb-3">
                                                <img src="../<?= h($photo) ?>" alt="<?= h($nomComplet) ?>"
                                                    style="width:110px;height:110px;border-radius:24px;object-fit:cover">
                                                <div class="mt-2"><span class="specialty-tag" style="display:inline-block;background:#E3F1EC;color:#104840;padding:4px 12px;border-radius:12px"><?= h($m['specialite']) ?></span></div>
                                            </div>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2"><i class="bi bi-geo-alt me-2"></i><strong>Cabinet :</strong> <?= h($m['adresse_cabinet'] ?: '—') ?>, <?= h($m['ville'] ?: '') ?></li>
                                                <li class="mb-2"><i class="bi bi-clock me-2"></i><strong>Horaires :</strong> <?= h($m['horaires_travail'] ?: '—') ?></li>
                                                <li class="mb-2"><i class="bi bi-telephone me-2"></i><strong>Téléphone :</strong> <?= h($m['telephone'] ?: '—') ?></li>
                                                <li><i class="bi bi-camera-video me-2"></i><strong>Téléconsultation :</strong> <?= $enLigne ? 'Disponible' : 'Non disponible' ?></li>
                                            </ul>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
                                            <a href="<?= h(lienRdv($m['id_medecin'])) ?>" class="btn btn-success" style="background:#104840;border-color:#104840">Prendre rendez-vous</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>

</html>
