<?php
$pageTitle = "Carte";
$currentPage = "carte";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/carteC.php';

$cc = new carteC();
$points = [
    'pharmacies' => $cc->pharmacies(),
    'medecins'   => $cc->medecins(),
    'campagnes'  => $cc->campagnes($_SESSION['id_utilisateur'] ?? 0)
];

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
                            <h1 class="heading-title">Carte</h1>
                            <p class="mb-0">Pharmacies, médecins et campagnes de don de sang autour de vous</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Carte</li>
                    </ol>
                </div>
            </nav>
        </div>

        <!-- css de la carte -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

        <section id="carte-section" class="find-a-doctor section">
            <div class="container">

                <!-- el hajet eli nafichiwhoum fouk el carte -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="filtre-pharmacies" checked>
                            <label class="form-check-label" for="filtre-pharmacies">
                                <i class="bi bi-capsule me-1" aria-hidden="true"></i>Pharmacies (<?= count($points['pharmacies']) ?>)
                            </label>
                        </div>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="filtre-ouvertes">
                            <label class="form-check-label" for="filtre-ouvertes">Ouvertes seulement</label>
                        </div>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="filtre-medecins" checked>
                            <label class="form-check-label" for="filtre-medecins">
                                <i class="bi bi-heart-pulse me-1" aria-hidden="true"></i>Médecins (<?= count($points['medecins']) ?>)
                            </label>
                        </div>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="filtre-dons" checked>
                            <label class="form-check-label" for="filtre-dons">
                                <i class="bi bi-droplet-half me-1" aria-hidden="true"></i>Don de sang (<?= count($points['campagnes']) ?>)
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="btn-tout" class="btn-site btn-site-outline">
                            <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>Tout afficher
                        </button>
                        <button type="button" id="btn-localiser" class="btn-site">
                            <i class="bi bi-crosshair" aria-hidden="true"></i>Me localiser
                        </button>
                    </div>
                </div>

                <div class="carte-legende mb-3">
                    <i class="legende m-moi"></i>Vous <p id="carte-message" class="text-body-secondary"></p>
                </div>

                <!-- la carte : les points sont envoyes au javascript dans data-points -->
                <div id="carte" role="region" aria-label="Carte des pharmacies, médecins et campagnes de don"
                    data-pharmacie="<?= (int) ($_GET['pharmacie'] ?? 0) ?>"
                    data-medecin="<?= (int) ($_GET['medecin'] ?? 0) ?>"
                    data-points="<?= htmlspecialchars(json_encode($points, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>">
                </div>

            </div>
        </section>
    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="../assets/js/carte.js"></script>
</body>
</html>