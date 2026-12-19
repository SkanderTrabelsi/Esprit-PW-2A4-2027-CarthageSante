<?php
$pageTitle = "Recherche";
$currentPage = "recherche";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/stockC.php';

$q = trim($_GET['q'] ?? '');
$cherche = (mb_strlen($q) >= 2);

$medicaments = [];
$dispo = [];
$idm = 0;

if($cherche){
    $resultats = (new stockC())->rechercheMedicament($q, 0, 0)->fetchAll();
    foreach($resultats as $r ){
        $idm = $r['id_medicament'];
        //nafichiw arkhes soum 
        if(!isset($dispo[$idm])){
            $dispo[$idm] = ['prix_min' => $r['prix'], 'nb' => 0, 'image' => $r['image']];
        }
        $dispo[$idm]['nb']++;
    }
    $medicaments = (new medicamentC())->medicamentsParNom($q);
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
                <?php } else { ?>

                    <p class="text-muted mt-4">
                        Résultats pour « <strong><?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?></strong> »
                    </p>

                    <!-- Section : medicaments -->
                        <h2 class="h4 mb-3">
                            <i class="bi bi-capsule me-2" aria-hidden="true"></i>Médicaments
                            <span class="badge text-bg-light"><?= count($medicaments) ?></span>
                        </h2>

                        <?php if (empty($medicaments)) { ?>
                            <p class="text-muted">Aucun médicament ne correspond à cette recherche.</p>
                        <?php } ?>

                        <div class="row g-3 mb-5">
                            <?php foreach ($medicaments as $m) {
                                $d = $dispo[$m['id_medicament']] ?? null;
                            ?>
                                <div class="col-md-4">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <?php if ($d && !empty($d['image'])) { ?>
                                                <img src="../<?= htmlspecialchars($d['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                    alt="<?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?>" class="apercu-medicament">
                                            <?php } else { ?>
                                                <i class="bi bi-capsule display-4 text-body-secondary" aria-hidden="true"></i>
                                            <?php } ?>
                                            <h3 class="h6 mt-2"><?= htmlspecialchars($m['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <span class="badge text-bg-light mb-2"><?= htmlspecialchars($m['categorie'], ENT_QUOTES, 'UTF-8') ?></span>

                                            <?php if ($d) { ?>
                                                <p class="small text-body-secondary mb-3">
                                                    À partir de <strong><?= number_format($d['prix_min'], 3, ',', ' ') ?> DT</strong><br>
                                                    dans <?= (int) $d['nb'] ?> pharmacie(s)
                                                </p>
                                                <a href="recherche_medicament.php?nom=<?= urlencode($m['nom']) ?>" class="btn btn-sm btn-primary">Voir les pharmacies</a>
                                            <?php } else { ?>
                                                <p class="small mb-3"><span class="badge text-bg-secondary">Indisponible actuellement</span></p>
                                                <a href="recherche_medicament.php?nom=<?= urlencode($m['nom']) ?>" class="btn btn-sm btn-outline-primary">Voir des alternatives</a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                    <!-- ICI : les sections Pharmacies, Medecins et Campagnes de don viendront aux etapes 2 et 3 -->

                <?php } ?>
            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>

</html>