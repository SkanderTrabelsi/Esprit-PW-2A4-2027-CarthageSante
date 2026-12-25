<?php
$pageTitle = "Don de sang";
$currentPage = "don_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/campagneDonC.php';

$campagnes = (new campagneDonC())->listeCampagnesOuvertes()->fetchAll();

// liste des villes pour le filtre
$villes = array_unique(array_column($campagnes, 'ville'));
sort($villes);

$connecte = !empty($_SESSION['id_utilisateur']);
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <link href="../assets/css/don_sang.css" rel="stylesheet">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Don de sang</h1>
                            <p class="mb-0">
                                Un don de sang peut sauver jusqu'à trois vies. Trouvez une campagne près de chez vous
                                et réservez votre créneau en quelques clics.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Don de sang</li>
                        <li><a href="mes_inscriptions_don.php">Mes inscriptions</a></li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <?php if (isset($_GET['ok'])): ?>
                    <div class="alert alert-success" role="alert">
                        Votre inscription a bien été enregistrée. Merci pour votre geste !
                        <a href="mes_inscriptions_don.php" class="alert-link">Voir mes inscriptions</a>
                    </div>
                <?php endif; ?>

                <!-- filtres -->
                 <div class="text-center mb-4">
    <a href="assistant_sang.php" class="btn btn-danger btn-lg rounded-pill px-4">
        <i class="bi bi-chat-dots-fill me-2"></i>Assistant IA du don de sang
    </a>
</div>
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="don-filtres d-flex flex-wrap gap-2 align-items-center">
                            <i class="bi bi-search ms-2"></i>
                            <input type="search" id="don-recherche" class="form-control flex-grow-1 w-auto"
                                   placeholder="Rechercher une campagne, un lieu..." aria-label="Rechercher">
                            <select id="don-ville" class="form-select w-auto" aria-label="Filtrer par ville">
                                <option value="all">Toutes les villes</option>
                                <?php foreach ($villes as $ville): ?>
                                    <option value="<?= htmlspecialchars($ville, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($ville, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- liste des campagnes -->
                <div class="row gy-4" id="don-liste">
                    <?php foreach ($campagnes as $c):
                        $restantes = max(0, (int) $c['nb_places'] - (int) $c['nb_inscrits']);
                        $pourcent = $c['nb_places'] > 0 ? min(100, round($c['nb_inscrits'] * 100 / $c['nb_places'])) : 100;
                        $statut = campagneDonC::$statuts[$c['statut']];
                    ?>
                        <div class="col-lg-4 col-md-6 don-item" data-ville="<?= htmlspecialchars($c['ville'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="don-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h3><?= htmlspecialchars($c['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <span class="badge text-bg-<?= $statut[1] ?>"><?= $statut[0] ?></span>
                                </div>
                                <div class="don-orga"><i class="bi bi-building me-1"></i><?= htmlspecialchars($c['organisateur'], ENT_QUOTES, 'UTF-8') ?></div>

                                <ul class="don-infos">
                                    <li><i class="bi bi-calendar-event"></i><span><?= date('d/m/Y', strtotime($c['date_campagne'])) ?></span></li>
                                    <li><i class="bi bi-clock"></i><span><?= substr($c['heure_debut'], 0, 5) ?> - <?= substr($c['heure_fin'], 0, 5) ?></span></li>
                                    <li><i class="bi bi-geo-alt"></i><span><?= htmlspecialchars($c['lieu'] . ', ' . $c['ville'], ENT_QUOTES, 'UTF-8') ?></span></li>
                                </ul>

                                <?php if (!empty($c['description'])): ?>
                                    <p class="don-desc"><?= htmlspecialchars($c['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php else: ?>
                                    <p class="don-desc"></p>
                                <?php endif; ?>

                                <div class="don-places">
                                    <div class="progress" role="progressbar" aria-valuenow="<?= $pourcent ?>" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: <?= $pourcent ?>%"></div>
                                    </div>
                                    <small><?= $restantes ?> place(s) restante(s) sur <?= (int) $c['nb_places'] ?></small>
                                </div>

                                <?php if ($restantes === 0): ?>
                                    <span class="btn-don disabled">Complet</span>
                                <?php elseif ($connecte): ?>
                                    <a href="inscription_don.php?id=<?= (int) $c['id_campagne'] ?>" class="btn-don">
                                        <i class="bi bi-droplet-fill me-1"></i>S'inscrire
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn-don">Connectez-vous pour participer</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p id="don-vide" class="text-center mt-4 <?= empty($campagnes) ? '' : 'd-none' ?>">
                    Aucune campagne disponible pour le moment.
                </p>

                <?php if ($connecte): ?>
                    <div class="text-center mt-5">
                        <a href="mes_inscriptions_don.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-list-check me-1"></i>Mes inscriptions
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/don_liste.js"></script>

</body>

</html>
