<?php
$pageTitle = "Carte";
$currentPage = "carte";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/carteC.php';

$points = ['pharmacies' => (new carteC())->pharmacies()];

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

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div class="carte-legende">
                        <span><i class="legende m-ouverte"></i>Pharmacie ouverte</span>
                        <span><i class="legende m-fermee"></i>Pharmacie fermée</span>
                        <span><i class="legende m-inconnue"></i>Horaires non précisés</span>
                    </div>
                    <button type="button" id="btn-localiser" class="btn btn-primary btn-sm">
                        <i class="bi bi-crosshair me-1" aria-hidden="true"></i>Me localiser
                    </button>
                </div>

                <p id="carte-message" class="small text-body-secondary"></p>

                <!-- la carte : les points sont envoyes au javascript dans data-points -->
                <div id="carte" role="region" aria-label="Carte des pharmacies"
                    data-points="<?= htmlspecialchars(json_encode($points), ENT_QUOTES, 'UTF-8') ?>"></div>

            </div>
        </section>
    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="../assets/js/carte.js"></script>
</body>
</html>