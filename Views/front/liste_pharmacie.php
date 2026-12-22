<?php
$pageTitle = "Nos pharmacies";
$currentPage = "liste_pharmacie";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/pharmacieC.php';

if (!function_exists('h')) {
    function h($val) {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

//importa mta les pharmacie eli actif lkol
$pc = new pharmacieC();
$toutes = $pc->listePharmacies()->fetchAll();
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
                            <h1 class="heading-title">Nos pharmacies</h1>
                        </div> 
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Pharmacies</li>
                    </ol>
                </div>
            </nav>
        </div>

        <!-- Find A pharmacie Section -->
        <section id="liste_pharmacies" class="find-a-doctor section">
            <div class="container">

                <!-- Barre de recherche -->
                <div class="search-section">
                    <form class="search-form" onsubmit="return false;">
                        <div class="search-input-group">
                            <div class="input-wrapper">
                                <i class="bi bi-shop"></i>
                                <input type="search" id="pharmacie-search" class="form-control"
                                    placeholder="Nom de la pharmacie ou ville" autocomplete="off">
                            </div>
                            <div class="select-wrapper">
                                <i class="bi bi-clock"></i>
                                <select id="pharmacie-type-filter" class="form-select">
                                    <option value="all" selected>Jour &amp; Nuit</option>
                                    <option value="jour">Pharmacie de jour</option>
                                    <option value="nuit">Pharmacie de nuit</option>
                                </select>
                            </div>
                            <div class="select-wrapper">
                                <i class="bi bi-shield-check"></i>
                                <select id="pharmacie-garde-filter" class="form-select">
                                    <option value="all" selected>Toutes (garde / normale)</option>
                                    <option value="1">De garde uniquement</option>
                                    <option value="0">Hors garde</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Legende de la pastille de statut -->
                <div class="d-flex justify-content-center gap-4 mt-4 small text-muted">
                    <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#10b981"></span>De garde</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#f59e0b"></span>De nuit</span>
                </div>
                <!-- bouton visible seulement si on n'a pas la position du client -->
                <div class="text-center mt-3">
                    <button type="button" id="btn-proche" class="btn-site btn-site-outline d-none">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Trier par distance
                    </button>
                </div>

                <!-- Liste des pharmacie -->
                <div id="aucune-pharmacie" class="alert alert-info text-center mt-5 <?= empty($toutes) ? '' : 'd-none' ?>">
                    Aucune pharmacie a afficher.
                </div>

                <?php if (!empty($toutes)) { ?>
                    <div class="doctors-grid">
                        <?php foreach ($toutes as $p) {  
                            $photo = !empty($p['photo_profil_url']) ? $p['photo_profil_url'] : 'assets/uploads/default-avatar.svg';
                            $typeOuverture = $p['type_ouverture'] ?? 'jour';
                            $estNuit = $typeOuverture === 'nuit';
                            $deGarde = (int) ($p['est_de_garde'] ?? 0) === 1;
                            $nomPharmacie = $p['nom_officine'] ?? 'Pharmacie';
                            $statutLabel = $deGarde ? 'De garde' : ($estNuit ? 'Pharmacie de nuit' : 'Pharmacie de jour');
                            $adresseComplete = trim(($p['adresse'] ?? '') . (!empty($p['ville']) ? ', ' . $p['ville'] : ''), ', ');
                            $horaires = $p['horaires_ouverture'] ?? '';
                            $horairesPrecises = preg_match('/\d{1,2}:\d{2}/', $horaires) === 1;
                            $ouverte = $horairesPrecises && $pc->estOuverte($horaires);
                            $surCarte = $p['latitude'] !== null && $p['longitude'] !== null && $p['latitude'] >= 30 && $p['latitude'] <= 38 && $p['longitude'] >= 7 && $p['longitude'] <= 12;
                        ?>
                            <div class="doctor-profile" data-aos="fade-up"
                                data-type="<?= h($typeOuverture) ?>"
                                data-garde="<?= $deGarde ? '1' : '0' ?>"
                                data-lat="<?= h($p['latitude']) ?>"
                                data-lng="<?= h($p['longitude']) ?>">
                                <div class="profile-header">
                                    <div class="doctor-avatar">
                                        <img src="../<?= h($photo) ?>" alt="<?= h($nomPharmacie) ?>">
                                        <span class="status-indicator <?= ($deGarde || $estNuit) ? 'available' : 'busy' ?>"
                                            title="<?= h($statutLabel) ?>"></span>
                                    </div>
                                    <div class="doctor-details">
                                        <h4><?= h($nomPharmacie) ?></h4>
                                        <div class="experience-info">
                                            <i class="bi bi-geo-alt me-2"></i>
                                            <a href="https://www.google.com/maps?q=<?= urlencode($p['latitude'] . ',' . $p['longitude']) ?>"
                                            target="_blank" rel="noopener noreferrer"><?= h($adresseComplete !== '' ? $adresseComplete : 'Ville non précisée') ?></a>
                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="rating-section">
                                    <i class="bi bi-clock me-2"></i>
                                    <span class="review-count"><?= h($p['horaires_ouverture'] ?? '') !== '' ? h($p['horaires_ouverture']) : 'Horaires non précisés' ?></span>
                                </div>
                                <div class="mb-3">
                                    <?php if (!$horairesPrecises) { ?>
                                        <span class="badge bg-secondary">Horaires non précisés</span>
                                    <?php } else if ($ouverte) { ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Ouverte maintenant</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1" aria-hidden="true"></i>Fermée</span>
                                    <?php } ?>
                                </div>
                                <div class="action-buttons">
                                    <a href="pharmacie.php?id=<?= (int) $p['id_pharmacie'] ?>" class="btn btn-primary">
                                        <i class="bi bi-capsule me-1"></i>Voir le catalogue
                                    </a>
                                    <?php if ($surCarte) { ?>
                                        <a href="carte.php?pharmacie=<?= (int) $p['id_pharmacie'] ?>" class="btn btn-primary">
                                            <i class="bi bi-map me-1"></i>Voir sur la carte
                                        </a>
                                    <?php } ?>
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
    <script src="../assets/js/liste_pharmacie.js"></script>

</body>

</html>