<?php
$pageTitle = "Accueil";
$currentPage = "index";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medecinC.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/front/pharmacieC.php';

//ken client partaga pos mte3ou nhoto les pharmacie el krab lih on repond seulement avec les cartes mouch el page lkol
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lat']) && isset($_POST['lng'])) {
    $lat = null;
    $lng = null;
    if (is_numeric($_POST['lat']) && is_numeric($_POST['lng'])) {
        if ($_POST['lat'] >= -90 && $_POST['lat'] <= 90 && $_POST['lng'] >= -180 && $_POST['lng'] <= 180) {
            $lat = (float) $_POST['lat'];
            $lng = (float) $_POST['lng'];
        }
    }
    $pharmaciesAffichees = (new pharmacieC())->ouvertesProches($lat, $lng, 6);
    require_once './includes/cartes_pharmacies.php';
    exit;
}

// ---------- section "Trouver un medecin" : 6 premiers medecins + specialites ----------
$ctrlMedecin = new medecinC();
$medecinsAccueil = array_slice($ctrlMedecin->rechercherMedecins(), 0, 6);
$specialitesAccueil = $ctrlMedecin->listeSpecialites();

//section "Pharmacies ouvertes" : sans position (le JS affine ensuite avec la position du client) 
$pharmaciesAffichees = (new pharmacieC())->ouvertesProches(null, null, 6);

// ---------- role de la personne connectee ----------
$role = $_SESSION['role'] ?? '';

// ---------- liens des boutons selon le role (visiteur -> connexion) ----------
$lienRdv = 'login.php';          // "Mes rendez-vous"
$lienOrdo = 'login.php';         // "Mes ordonnances"
$texteRdv = 'Prendre un rendez-vous';
if ($role === 'patient') {
  $lienRdv = 'liste_rdv.php';
  $lienOrdo = 'mes_ordonnances.php';
} elseif ($role === 'medecin') {
  $lienRdv = 'rdv_medecin.php';
  $lienOrdo = 'rdv_medecin.php';
  $texteRdv = 'Mes rendez-vous patients';
} elseif ($role === 'admin') {
  $lienRdv = '../back/liste_rdv.php';
  $lienOrdo = '../back/liste_ordonnances.php';
  $texteRdv = 'Gérer les rendez-vous';
}
// le patient (ou le visiteur) reserve depuis la liste des medecins
$lienReserver = ($role === 'medecin' || $role === 'admin') ? $lienRdv : 'liste_medecins.php';

// ---------- carte du hero : nombre de rendez-vous (meme calcul que le badge de la navbar) ----------
$carteTitre = '';
$carteNombre = 0;
if (!empty($_SESSION['id_utilisateur']) && in_array($role, ['patient', 'medecin'])) {
  $ctrlRdv = new rendez_vousC();
  if ($role === 'medecin') {
    $carteTitre = 'Demandes en attente';
    $carteNombre = $ctrlRdv->nombreEnAttenteMedecin($ctrlRdv->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']));
  } else {
    $carteTitre = 'Rendez-vous à venir';
    $carteNombre = $ctrlRdv->nombreAVenirPatient((int) $_SESSION['id_utilisateur']);
  }
}

// ---------- echappement HTML ----------
if (!function_exists('h')) {
  function h($t) {
    return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
  }
}
// lien "Reserver" d'un medecin : patient -> formulaire, sinon -> connexion
function lienRdvAccueil($idMedecin) {
  return (($_SESSION['role'] ?? '') === 'patient') ? 'add_rdv.php?id_medecin=' . (int) $idMedecin : 'login.php';
}
?>

<!DOCTYPE html>
<html lang="fr">

  <?php require_once './includes/head.php'; ?>

<body class="index-page">
  <?php require_once './includes/spinner.php'; ?>
  <?php require_once './includes/navbar.php'; ?>

  <main class="main">

    <!-- ===== RECHERCHE GLOBALE ===== -->
      <section id="recherche-globale" class="find-a-doctor section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
              <div class="search-section">
                <h3 class="search-title">Que cherchez-vous ?</h3>
                <p class="search-subtitle">Un médicament, un médecin, une pharmacie ou une campagne de don de sang</p>

                <?php require './includes/barre_recherche.php'; ?>

                <!-- raccourcis vers chaque service -->
                <div class="recherche-raccourcis">
                  <a href="recherche_medicament.php"><i class="bi bi-capsule" aria-hidden="true"></i>Médicaments</a>
                  <a href="liste_medecins.php"><i class="bi bi-heart-pulse" aria-hidden="true"></i>Médecins</a>
                  <a href="liste_pharmacie.php"><i class="bi bi-shop" aria-hidden="true"></i>Pharmacies</a>
                  <a href="don_sang.php"><i class="bi bi-droplet-half" aria-hidden="true"></i>Don de sang</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    <!-- /Recherche globale -->

    <!-- ===== HERO : presentation du service rendez-vous ===== -->
      <section id="hero" class="hero section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="hero-content">
                <!-- petits badges : points forts reels du module -->
                <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
                  <div class="badge-item"><i class="bi bi-camera-video"></i><span>Téléconsultation</span></div>
                  <div class="badge-item"><i class="bi bi-shield-check"></i><span>Documents sécurisés</span></div>
                </div>

                <h1 data-aos="fade-right" data-aos-delay="300">
                  Prenez rendez-vous avec <span class="highlight">votre médecin</span> en quelques clics
                </h1>

                <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                  Choisissez un médecin, réservez un créneau libre, consultez au cabinet ou en ligne,
                  échangez vos documents médicaux et retrouvez vos ordonnances, le tout au même endroit.
                </p>

                <!-- boutons principaux -->
                <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                  <a href="<?= h($lienReserver) ?>" class="btn btn-primary"><?= h($texteRdv) ?></a>
                  <a href="<?= h($lienRdv) ?>" class="btn btn-outline">
                    <i class="bi bi-calendar-check me-2"></i>
                    <?= ($role === 'patient') ? 'Mes rendez-vous' : 'Espace rendez-vous' ?>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
                <div class="main-image">
                  <img src="../assets/img/health/staff-5.webp" alt="Rendez-vous médical" class="img-fluid">

                  <!-- carte flottante : affichee seulement pour un patient / medecin connecte -->
                  <?php if ($carteTitre !== '') { ?>
                  <div class="floating-card appointment-card">
                    <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                    <div class="card-content">
                      <h6><?= h($carteTitre) ?></h6>
                      <p><?= (int) $carteNombre ?></p>
                      <small>Mise à jour en direct</small>
                    </div>
                  </div>
                  <?php } ?>
                </div>
                <div class="background-elements">
                  <div class="element element-1"></div>
                  <div class="element element-2"></div>
                  <div class="element element-3"></div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>
    <!-- /Hero -->
    
    <!-- ===== SERVICES : les 4 services de mon module ===== -->
    <section id="featured-services" class="featured-services section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Nos services de rendez-vous</h2>
        <p>Du premier rendez-vous à l'ordonnance, tout le parcours médical en ligne</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-0">

          <!-- grand bloc : le rendez-vous -->
          <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
            <div class="featured-service-main">
              <div class="service-image-wrapper">
                <img src="../assets/img/health/consultation-4.webp" alt="Rendez-vous" class="img-fluid" loading="lazy">
                <div class="service-overlay">
                  <div class="service-badge">
                    <i class="bi bi-calendar-check"></i>
                    <span>Rendez-vous</span>
                  </div>
                </div>
              </div>
              <div class="service-details">
                <h2>Réservez le créneau qui vous convient</h2>
                <p>Chaque médecin a ses horaires : le site vous propose uniquement les créneaux libres de 45 minutes.
                  Le médecin confirme ou refuse votre demande, et vous êtes prévenu par email.</p>
                <a href="<?= h($lienReserver) ?>" class="main-cta"><?= h($texteRdv) ?></a>
              </div>
            </div>
          </div>

          <!-- 3 petits blocs : consultation, documents, ordonnances -->
          <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
            <div class="services-sidebar">

              <div class="service-item" data-aos="fade-up" data-aos-delay="400">
                <div class="service-icon-wrapper"><i class="bi bi-camera-video"></i></div>
                <div class="service-info">
                  <h4>Consultation en ligne</h4>
                  <p>Consultez à distance par visioconférence : le médecin génère un lien Jitsi pour votre rendez-vous.</p>
                  <a href="<?= h($lienRdv) ?>" class="service-link">Voir mes rendez-vous</a>
                </div>
              </div>

              <div class="service-item" data-aos="fade-up" data-aos-delay="500">
                <div class="service-icon-wrapper"><i class="bi bi-folder2-open"></i></div>
                <div class="service-info">
                  <h4>Documents médicaux</h4>
                  <p>Déposez analyses, radios ou comptes rendus et partagez-les avec votre médecin en sécurité.</p>
                  <a href="<?= h($lienRdv) ?>" class="service-link">Gérer mes documents</a>
                </div>
              </div>

              <div class="service-item" data-aos="fade-up" data-aos-delay="600">
                <div class="service-icon-wrapper"><i class="bi bi-file-earmark-medical"></i></div>
                <div class="service-info">
                  <h4>Ordonnances</h4>
                  <p>Après la consultation, retrouvez votre ordonnance et imprimez-la à tout moment.</p>
                  <a href="<?= h($lienOrdo) ?>" class="service-link">Mes ordonnances</a>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- ===== COMMENT CA MARCHE : 4 etapes du parcours ===== -->
        <div class="specialties-grid" data-aos="fade-up" data-aos-delay="300">
          <div class="row align-items-center">

            <div class="col-lg-3 col-md-6">
              <div class="specialty-card">
                <div class="specialty-image"><img src="../assets/img/health/staff-1.webp" alt="Choisir" class="img-fluid" loading="lazy"></div>
                <div class="specialty-content"><h5>1. Choisir</h5><span>Un médecin par nom ou spécialité</span></div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="specialty-card">
                <div class="specialty-image"><img src="../assets/img/health/facilities-9.webp" alt="Réserver" class="img-fluid" loading="lazy"></div>
                <div class="specialty-content"><h5>2. Réserver</h5><span>Un créneau libre, au cabinet ou en ligne</span></div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="specialty-card">
                <div class="specialty-image"><img src="../assets/img/health/cardiology-3.webp" alt="Consulter" class="img-fluid" loading="lazy"></div>
                <div class="specialty-content"><h5>3. Consulter</h5><span>Après confirmation du médecin</span></div>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="specialty-card">
                <div class="specialty-image"><img src="../assets/img/health/ordonnance.jpg" alt="Ordonnance" class="img-fluid" loading="lazy"></div>
                <div class="specialty-content"><h5>4. Ordonnance</h5><span>Disponible dans votre espace</span></div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>
    <!-- /Services -->

    <!-- ===== TROUVER UN MEDECIN : recherche + 6 medecins (donnees de la base) ===== -->
      <section id="find-a-doctor" class="find-a-doctor section">

        <div class="container section-title" data-aos="fade-up">
          <h2>Trouver un médecin</h2>
          <p>Recherchez par nom ou par spécialité, puis réservez directement</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

          <!-- formulaire de recherche : envoie nom + specialite a liste_medecins.php -->
          <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-8 text-center">
              <div class="search-section">
                <h3 class="search-title">Quel médecin cherchez-vous ?</h3>
                <p class="search-subtitle">Parcourez notre annuaire de médecins</p>
                <form class="search-form" action="liste_medecins.php" method="get">
                  <div class="search-input-group">
                    <div class="input-wrapper">
                      <i class="bi bi-person"></i>
                      <input type="text" class="form-control" name="medecin" placeholder="Nom du médecin" autocomplete="off">
                    </div>
                    <div class="select-wrapper">
                      <i class="bi bi-heart-pulse"></i>
                      <select class="form-select" name="specialite">
                        <option value="">Toutes les spécialités</option>
                        <?php foreach ($specialitesAccueil as $sp) { ?>
                          <option value="<?= h($sp) ?>"><?= h($sp) ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <button type="submit" class="search-btn">
                      <i class="bi bi-search"></i>
                      Rechercher
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- cartes des medecins -->
          <div class="doctors-grid" data-aos="fade-up" data-aos-delay="300">
            <?php if (empty($medecinsAccueil)) { ?>
              <p class="text-center text-muted">Aucun médecin disponible pour le moment.</p>
            <?php } ?>
            <?php foreach ($medecinsAccueil as $k => $m) {
              $photo = !empty($m['photo_profil_url']) ? $m['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
              $enLigne = (int) $m['teleconsultation_active'] === 1;
            ?>
            <div class="doctor-profile" data-aos="zoom-in" data-aos-delay="<?= 100 * ($k + 1) ?>">
              <div class="profile-header">
                <div class="doctor-avatar">
                  <img src="../<?= h($photo) ?>" alt="Dr. <?= h($m['prenom'] . ' ' . $m['nom']) ?>" loading="lazy">
                  <span class="status-indicator <?= $enLigne ? 'available' : 'busy' ?>"
                    title="<?= $enLigne ? 'Téléconsultation disponible' : 'Au cabinet uniquement' ?>"></span>
                </div>
                <div class="doctor-details">
                  <h4>Dr. <?= h($m['prenom'] . ' ' . $m['nom']) ?></h4>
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
                <!-- ouvre la fenetre de details (meme page, pas de redirection) -->
                <button type="button" class="btn-secondary" data-bs-toggle="modal"
                  data-bs-target="#modalMedecin<?= (int) $m['id_medecin'] ?>">Détails</button>
                <a href="<?= h(lienRdvAccueil($m['id_medecin'])) ?>" class="btn-primary text-center text-decoration-none">Réserver</a>
              </div>
            </div>

            <!-- Fenetre "Details" du medecin (affichee sur la meme page) -->
            <div class="modal fade" id="modalMedecin<?= (int) $m['id_medecin'] ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Dr. <?= h($m['prenom'] . ' ' . $m['nom']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                  </div>
                  <div class="modal-body">
                    <div class="text-center mb-3">
                      <img src="../<?= h($photo) ?>" alt="Dr. <?= h($m['prenom'] . ' ' . $m['nom']) ?>"
                        style="width:110px;height:110px;border-radius:24px;object-fit:cover">
                      <div class="mt-2"><span style="display:inline-block;background:#E3F1EC;color:#104840;padding:4px 12px;border-radius:12px"><?= h($m['specialite']) ?></span></div>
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
                    <a href="<?= h(lienRdvAccueil($m['id_medecin'])) ?>" class="btn btn-success" style="background:#104840;border-color:#104840">Prendre rendez-vous</a>
                  </div>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>

          <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="700">
            <a href="liste_medecins.php" class="btn-view-all">
              Voir tous les médecins
              <i class="bi bi-arrow-right"></i>
            </a>
          </div>

        </div>
      </section>
    <!-- /Trouver un medecin -->

    <!-- ===== PHARMACIES OUVERTES : les 6 plus proches (donnees de la base) ===== -->
      <section id="pharmacies-ouvertes" class="find-a-doctor section">

        <div class="container section-title" data-aos="fade-up">
          <h2>Pharmacies ouvertes en ce moment</h2>
          <p id="pharmacies-message">Partagez votre position pour voir les pharmacies ouvertes les plus proches de vous. Elle n'est ni enregistrée ni partagée.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

          <div class="text-center mb-4">
            <button type="button" id="btn-position" class="btn-site d-none">
              <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Autour de moi
            </button>
          </div>

          <!-- cartes : le JS remplace le contenu quand la position est connue -->
          <div id="pharmacies-liste">
            <?php require_once './includes/cartes_pharmacies.php'; ?>
          </div>

          <div class="text-center mt-5">
            <a href="liste_pharmacie.php" class="btn-view-all">
              Voir toutes les pharmacies
              <i class="bi bi-arrow-right"></i>
            </a>
          </div>

        </div>
      </section>
    <!-- /Pharmacies ouvertes -->
    
    <!-- ===== APPEL A L'ACTION + points forts ===== -->
    <section id="call-to-action" class="call-to-action section light-background">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="hero-content">
          <div class="row align-items-center">
            <div class="col-lg-6">
              <div class="content-wrapper" data-aos="fade-up" data-aos-delay="200">
                <h1>Votre santé, organisée simplement</h1>
                <p>Réservez, consultez, échangez vos documents et recevez votre ordonnance sans vous déplacer inutilement.</p>
                <div class="cta-wrapper">
                  <a href="<?= h($lienReserver) ?>" class="primary-cta">
                    <span><?= h($texteRdv) ?></span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  <a href="liste_medecins.php" class="secondary-cta">
                    <span>Voir les médecins</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="image-container" data-aos="fade-left" data-aos-delay="300">
                <img src="../assets/img/health/facilities-9.webp" alt="Rendez-vous médical" class="img-fluid">
              </div>
            </div>
          </div>
        </div>

        <!-- 3 points forts reels du module -->
        <div class="features-section">
          <div class="row g-0">

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon"><i class="bi bi-calendar2-check"></i></div>
                <h3>Pas de double réservation</h3>
                <p>Les créneaux déjà confirmés sont bloqués : vous ne réservez que des horaires réellement libres.</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon"><i class="bi bi-envelope-check"></i></div>
                <h3>Emails et rappels</h3>
                <p>Confirmation, refus ou annulation : vous êtes prévenu par email, avec un rappel 24 h avant.</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                <h3>Données protégées</h3>
                <p>Vos documents médicaux ne sont visibles que par vous et votre médecin.</p>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>
    <!-- /CTA -->

  </main>

  <?php require_once './includes/footer.php'; ?>
  <?php require_once './includes/scripts.php'; ?>
  <script src="../assets/js/pharmacies_home.js"></script>

</body>

</html>