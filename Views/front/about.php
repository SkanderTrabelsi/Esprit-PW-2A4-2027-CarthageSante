<?php
$pageTitle = "À propos";
$currentPage = "about";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/medecinC.php';

// ---------- chiffres reels : nombre de medecins et de specialites (base de donnees) ----------
$ctrlMedecin = new medecinC();
$nbMedecins = count($ctrlMedecin->rechercherMedecins());
$nbSpecialites = count($ctrlMedecin->listeSpecialites());

// ---------- lien du bouton selon le role (visiteur -> connexion) ----------
$role = $_SESSION['role'] ?? '';
$lienRdv = ($role === 'patient') ? 'liste_medecins.php' : (($role === '') ? 'login.php' : 'index.php');
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <!-- ===== Titre de la page ===== -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">À propos de CarthageSanté</h1>
                            <p class="mb-0">
                                Une plateforme tunisienne qui rapproche patients et médecins :
                                rendez-vous, consultations en ligne, documents et ordonnances au même endroit.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Accueil</a></li>
                        <li class="current">À propos</li>
                    </ol>
                </div>
            </nav>
        </div><!-- Fin titre -->

        <!-- ===== Presentation de la plateforme ===== -->
        <section id="about" class="about section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                        <div class="about-content">
                            <h2>Simplifier le parcours de soins</h2>
                            <p class="lead">CarthageSanté permet à chaque patient de trouver un médecin, de réserver
                                un créneau et de suivre ses soins sans attente ni déplacement inutile.</p>

                            <p>Le patient choisit un médecin et un horaire libre ; le médecin confirme ou refuse la
                                demande. La consultation peut avoir lieu au cabinet ou par visioconférence. Les
                                documents médicaux sont partagés en toute sécurité et l'ordonnance est disponible
                                dans l'espace du patient dès la fin de la consultation.</p>

                            <!-- chiffres : 2 viennent de la base, 1 est une regle du site -->
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <span class="stat-number" data-purecounter-start="0"
                                        data-purecounter-end="<?= (int) $nbMedecins ?>"
                                        data-purecounter-duration="2"><?= (int) $nbMedecins ?></span>
                                    <span class="stat-label">Médecins inscrits</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number" data-purecounter-start="0"
                                        data-purecounter-end="<?= (int) $nbSpecialites ?>"
                                        data-purecounter-duration="2"><?= (int) $nbSpecialites ?></span>
                                    <span class="stat-label">Spécialités</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number" data-purecounter-start="0"
                                        data-purecounter-end="45" data-purecounter-duration="2">45</span>
                                    <span class="stat-label">Minutes par créneau</span>
                                </div>
                            </div><!-- Fin chiffres -->
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                        <div class="image-wrapper">
                            <img src="../assets/img/health/facilities-9.webp" class="img-fluid main-image"
                                alt="Accueil d'un cabinet médical">
                            <div class="floating-image" data-aos="zoom-in" data-aos-delay="400">
                                <img src="../assets/img/health/staff-3.webp" class="img-fluid" alt="Médecin">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== Nos engagements (valeurs) ===== -->
                <div class="values-section" data-aos="fade-up" data-aos-delay="300">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <h3>Nos engagements</h3>
                            <p class="section-description">Quatre principes guident la conception du site</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-calendar-check"></i></div>
                                <h4>Simplicité</h4>
                                <p>Réserver en quelques clics, avec uniquement des créneaux réellement disponibles.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-shield-lock"></i></div>
                                <h4>Confidentialité</h4>
                                <p>Les documents médicaux ne sont visibles que par le patient et son médecin.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-camera-video"></i></div>
                                <h4>Accessibilité</h4>
                                <p>La téléconsultation permet de consulter depuis chez soi, où que l'on soit.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-envelope-check"></i></div>
                                <h4>Transparence</h4>
                                <p>Confirmation, refus, annulation et rappel 24 h avant : tout est notifié par email.</p>
                            </div>
                        </div>
                    </div><!-- Fin valeurs -->
                </div>

                <!-- ===== Le parcours en 4 etapes ===== -->
                <div class="values-section" data-aos="fade-up" data-aos-delay="400">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <h3>Comment ça marche ?</h3>
                            <p class="section-description">Du choix du médecin à l'ordonnance</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-search"></i></div>
                                <h4>1. Choisir</h4>
                                <p>Recherchez un médecin par nom ou par spécialité.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-calendar2-plus"></i></div>
                                <h4>2. Réserver</h4>
                                <p>Sélectionnez un créneau libre, au cabinet ou en ligne.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-heart-pulse"></i></div>
                                <h4>3. Consulter</h4>
                                <p>Le médecin confirme, puis la consultation a lieu à l'heure prévue.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                            <div class="value-item">
                                <div class="value-icon"><i class="bi bi-file-earmark-medical"></i></div>
                                <h4>4. Ordonnance</h4>
                                <p>Retrouvez et imprimez votre ordonnance depuis votre espace.</p>
                            </div>
                        </div>
                    </div><!-- Fin etapes -->

                    <!-- bouton d'action -->
                    <div class="text-center mt-4">
                        <a href="<?= htmlspecialchars($lienRdv, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                            <?= ($role === '') ? 'Se connecter pour réserver' : 'Trouver un médecin' ?>
                        </a>
                    </div>
                </div>

            </div>
        </section><!-- /About -->

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>

</html>