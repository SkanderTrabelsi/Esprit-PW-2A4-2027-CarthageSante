<?php
$pageTitle = "Pharmacie";
$currentPage = "pharmacie";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/pharmacieC.php';
require_once '../../Controllers/front/stockC.php';
require_once '../../Controllers/front/reservationC.php';

//la pharmacie demandee (id dans l'url)
$id = (int) ($_GET['id'] ?? 0);
$ph = (new pharmacieC())->affPharmaciePublic($id);
if ($ph === false) {
    header('Location: 404.php');
    exit;
}

//catalogue de la pharmacie
$liste = (new stockC())->listeStock($id)->fetchAll();
//crea mta3 liste de categorie lel filtre
$categoriesCatalogue = [];
foreach ($liste as $item) {
    if (!in_array($item['categorie'], $categoriesCatalogue)) {
        $categoriesCatalogue[] = $item['categorie'];
    }
}
sort($categoriesCatalogue);

//seul un patient connecte peut reserver
$estPatient = (!empty($_SESSION['id_utilisateur']) && ($_SESSION['role'] ?? '') === 'patient');

$erreurs = [];
$succes = isset($_GET['reserve']) ? "Votre demande a été envoyée à la pharmacie. Elle vous répondra bientôt." : "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    //reservation d'un medicament
    if ($formType === 'reserver') {
        //il faut etre connecte
        if (empty($_SESSION['id_utilisateur'])) {
            header('Location: login.php');
            exit;
        }
        $erreurs = (new reservationC())->placerReservation($_SESSION['id_utilisateur'], $id, (int) ($_POST['id_medicament'] ?? 0), $_POST);
        if (empty($erreurs)) {
            header('Location: pharmacie.php?id=' . $id . '&reserve=ok');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">
        <!-- Page Title -->
            <div class="page-title page-title-compact">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title"><?= htmlspecialchars($ph['nom_officine'], ENT_QUOTES, 'UTF-8') ?></h1>
                                <p class="mb-0">Catalogue des médicaments de la pharmacie</p>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Home</a></li>
                            <li class="current">Pharmacie</li>
                        </ol>
                    </div>
                </nav>
            </div>

        <section id="pharmacie" class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <!-- infos de la pharmacie -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="../<?= htmlspecialchars($ph['photo_profil_url'] ?? 'assets/uploads/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>"
                                        alt="Photo de la pharmacie" class="profile-avatar">
                                </div>
                                <div class="col-md-10">
                                    <h2 class="h4 mb-2"><?= htmlspecialchars($ph['nom_officine'], ENT_QUOTES, 'UTF-8') ?></h2>
                                    <div class="mb-2">
                                        <span class="badge text-bg-info">
                                            <?= ($ph['type_ouverture'] === 'nuit') ? 'Pharmacie de nuit' : 'Pharmacie de jour' ?>
                                        </span>
                                        <?php if ((int) $ph['est_de_garde'] === 1): ?>
                                            <span class="badge text-bg-danger">De garde</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-1">
                                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                        <?= htmlspecialchars($ph['adresse'] . ', ' . $ph['ville'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php if ($ph['latitude'] !== null && $ph['longitude'] !== null): ?>
                                            - <a href="https://www.google.com/maps?q=<?= urlencode($ph['latitude'] . ',' . $ph['longitude']) ?>"
                                                target="_blank" rel="noopener noreferrer">Voir sur la carte</a>
                                        <?php endif; ?>
                                    </p>
                                    <p class="mb-1">
                                        <i class="bi bi-clock" aria-hidden="true"></i>
                                        <?= htmlspecialchars($ph['horaires_ouverture'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <?php if (!empty($ph['telephone'])): ?>
                                        <p class="mb-0">
                                            <i class="bi bi-telephone" aria-hidden="true"></i>
                                            <a href="tel:<?= htmlspecialchars($ph['telephone'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($ph['telephone'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- messages err et succes -->
                    <?php if (!empty($erreurs)): ?>
                        <div class="alert alert-danger mb-4" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($erreurs as $err): ?>
                                    <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($succes)): ?>
                        <div class="alert alert-success mb-4" role="alert">
                            <?= htmlspecialchars($succes, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                <!-- catalogue -->
                    <h2 class="h4 mb-3">Médicaments disponibles</h2>
                    <!-- recherche dans le catalogue -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <input type="search" id="recherche-med" class="form-control"
                                placeholder="Rechercher un médicament ou une catégorie" autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <select id="filtre-categorie" class="form-select">
                                <option value="all">Toutes les catégories</option>
                                <?php foreach ($categoriesCatalogue as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-4">
                        <?php foreach ($liste as $item): ?>
                            <?php
                                //badge selon la quantite
                                if ((int) $item['quantite'] === 0) {
                                    $badge = 'text-bg-danger';
                                    $etat = 'Rupture';
                                } elseif ((int) $item['quantite'] <= 5) {
                                    $badge = 'text-bg-warning';
                                    $etat = 'Stock faible';
                                } else {
                                    $badge = 'text-bg-success';
                                    $etat = 'En stock';
                                }
                            ?>
                            <div class="col-sm-6 col-lg-4 carte-medicament"
                                data-nom="<?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                data-cat="<?= htmlspecialchars($item['categorie'], ENT_QUOTES, 'UTF-8') ?>">
                                <div class="card medicament-card card-statique h-100">
                                    <img src="../<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="card-img-top medicament-img"
                                        alt="<?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="card-body d-flex flex-column">
                                        <span class="badge text-bg-light mb-2 align-self-start">
                                            <?= htmlspecialchars($item['categorie'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <h3 class="card-title h5"><?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p class="small text-body-secondary">
                                            <?= htmlspecialchars(mb_strimwidth($item['description'] ?? '', 0, 90, '…', 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <p class="medicament-prix mb-2"><?= number_format($item['prix'], 3, ',', ' ') ?> DT</p>
                                        <div class="mb-3">
                                            <span class="badge <?= $badge ?>"><?= $etat ?></span>
                                        </div>
                                        <!-- reservation -->
                                        <div class="mt-auto">
                                            <?php if ((int) $item['quantite'] === 0): ?>
                                                <small class="text-body-secondary">Indisponible pour le moment</small>
                                            <?php elseif ($estPatient): ?>
                                                <form action="" method="post">
                                                    <input type="hidden" name="form_type" value="reserver">
                                                    <input type="hidden" name="id_medicament" value="<?= (int) $item['id_medicament'] ?>">
                                                    <div class="input-group">
                                                        <input type="text" name="quantite" value="1" class="form-control"
                                                            inputmode="numeric" aria-label="Quantité à réserver">
                                                        <button type="submit" class="btn btn-submit w-auto px-3">Réserver</button>
                                                    </div>
                                                </form>
                                            <?php elseif (empty($_SESSION['id_utilisateur'])): ?>
                                                <a href="login.php" class="btn btn-outline-primary btn-sm w-100">Se connecter pour réserver</a>
                                            <?php else: ?>
                                                <small class="text-body-secondary">La réservation est réservée aux comptes patients.</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($liste)): ?>
                            <div class="col-12">
                                <p class="text-center mb-0">Cette pharmacie n'a pas encore publié de médicaments.</p>
                            </div>
                        <?php endif; ?>
                        <div id="aucun-resultat" class="col-12 d-none">
                            <p class="text-center mb-0">Aucun médicament ne correspond à votre recherche.</p>
                        </div>
                    </div>
            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/pharmacie.js"></script>
</body>
</html>     