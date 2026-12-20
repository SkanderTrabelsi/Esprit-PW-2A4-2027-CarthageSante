<?php
$pageTitle = "Recherche";
$currentPage = "recherche";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rechercheC.php';
require_once '../../Controllers/front/pharmacieC.php';   
require_once '../../Controllers/front/campagneDonC.php';  

$q = trim($_GET['q'] ?? '');
$cherche = (mb_strlen($q) >= 2);
//lel dwe
$medicaments = [];
//lel pharmacie
$pharmacies = [];
//lel tobba 
$medecins = [];
//lel les don de song
$campagnes = [];
$mesCampagnes = [];

if($cherche){
    $rc = new rechercheC();
    //lel dwe
        $medicaments = $rc->medicaments($q);
    //lel pharmacies
        $pharmacies = $rc->pharmacies($q);
        $pharmaciesAffichees = array_slice($pharmacies, 0, 6);
    //medecins
        $medecins = $rc->medecins($q);
        $medecinsAffiches = array_slice($medecins, 0, 6);
    //lel les compagen song
        $campagnes = $rc->campagnes($q);
        //ken el compte deja inscri nafichiwlou el compagne eli inscrit fihom
        if (!empty($_SESSION['id_utilisateur'])) {
            $mesCampagnes = (new campagneDonC())->campagnesInscrites($_SESSION['id_utilisateur']);
        }
}
//ttl des resultat tous type m3a badhom
$total = count($medicaments) + count($pharmacies) + count($medecins) + count($campagnes);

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
                            <h1 class="heading-title">Recherche</h1>
                            <p class="mb-0">Médicaments, médecins, pharmacies et dons de sang au même endroit</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Recherche</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section id="resultats-recherche" class="find-a-doctor section">
            <div class="container">

                <!-- Barre de recherche -->
                <div class="search-section">
                    <?php require './includes/barre_recherche.php'; ?>
                </div>

                <?php if (!$cherche) { ?>
                    <div class="alert alert-info text-center mt-4">
                        Tapez au moins 2 caractères pour lancer la recherche.
                    </div>
                <?php } else if ($total === 0) { ?>
                    <div class="alert alert-info text-center mt-4">
                        Aucun résultat pour « <strong><?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?></strong> ».
                        Essayez un autre mot : un nom de médicament, un médecin, une ville...
                    </div>
                <?php } else { ?>

                    <p class="text-muted mt-4 mb-2">
                        <?= $total ?> résultat(s) pour « <strong><?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?></strong> »
                    </p>

                    <!-- raccourcis vers les sections qui ont des resultats -->
                        <div class="recherche-raccourcis mb-5">
                            <?php if (!empty($medicaments)) { ?>
                                <a href="#res-medicaments"><i class="bi bi-capsule" aria-hidden="true"></i>Médicaments (<?= count($medicaments) ?>)</a>
                            <?php } ?>
                            <?php if (!empty($pharmacies)) { ?>
                                <a href="#res-pharmacies"><i class="bi bi-shop" aria-hidden="true"></i>Pharmacies (<?= count($pharmacies) ?>)</a>
                            <?php } ?>
                            <?php if (!empty($medecins)) { ?>
                                <a href="#res-medecins"><i class="bi bi-heart-pulse" aria-hidden="true"></i>Médecins (<?= count($medecins) ?>)</a>
                            <?php } ?>
                            <?php if (!empty($campagnes)) { ?>
                                <a href="#res-dons"><i class="bi bi-droplet-half" aria-hidden="true"></i>Don de sang (<?= count($campagnes) ?>)</a>
                            <?php } ?>
                        </div>

                    <!-- Section : medicaments -->
                        <?php if (!empty($medicaments)) { ?>
                            <h2 class="h4 mb-3" id="res-medicaments">
                                <i class="bi bi-capsule me-2" aria-hidden="true"></i>Médicaments
                                <span class="badge text-bg-light"><?= count($medicaments) ?></span>
                            </h2>
                        <div class="mb-5">
                            <?php require './includes/cartes_medicaments.php'; ?>
                        </div>
                        <?php } ?>

                    <!-- Section : pharmacies -->
                        <?php if (!empty($pharmacies)) { ?>
                            <h2 class="h4 mb-3" id="res-pharmacies">
                                <i class="bi bi-shop me-2" aria-hidden="true"></i>Pharmacies
                                <span class="badge text-bg-light"><?= count($pharmacies) ?></span>
                            </h2>
                            <div class="mb-3">
                                <?php require './includes/cartes_pharmacies.php'; ?>
                            </div>
                            <?php if (count($pharmacies) > 6) { ?>
                                <p class="text-center">
                                    <a href="liste_pharmacie.php" class="btn-view-all">
                                        Voir toutes les pharmacies (<?= count($pharmacies) ?>)
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </p>
                            <?php } ?>
                            <div class="mb-5"></div>
                        <?php } ?>

                    <!-- Section : medecins -->
                        <?php if (!empty($medecins)) { ?>
                            <h2 class="h4 mb-3" id="res-medecins">
                                <i class="bi bi-heart-pulse me-2" aria-hidden="true"></i>Médecins
                                <span class="badge text-bg-light"><?= count($medecins) ?></span>
                            </h2>
                            <div class="mb-3">
                                <?php require './includes/cartes_medecins.php'; ?>
                            </div>
                            <?php if (count($medecins) > 6) { ?>
                                <p class="text-center">
                                    <a href="liste_medecins.php?medecin=<?= urlencode($q) ?>" class="btn-view-all">
                                        Voir tous les médecins (<?= count($medecins) ?>)
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </p>
                            <?php } ?>
                            <div class="mb-5"></div>
                        <?php } ?>

                    <!-- Section : campagnes de don de sang -->
                        <?php if (!empty($campagnes)) { ?>
                            <h2 class="h4 mb-3" id="res-dons">
                                <i class="bi bi-droplet-half me-2" aria-hidden="true"></i>Don de sang
                                <span class="badge text-bg-light"><?= count($campagnes) ?></span>
                            </h2>
                            <div class="mb-3">
                                <?php require './includes/cartes_campagnes.php'; ?>
                            </div>
                            <p class="text-center mb-5">
                                <a href="campagnes_don.php" class="btn-view-all">
                                    Toutes les campagnes
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </p>
                        <?php } ?>

                <?php } ?>
            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>

</html>