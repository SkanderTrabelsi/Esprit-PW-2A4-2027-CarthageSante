<?php
$pageTitle = "Inscription au don de sang";
$currentPage = "don_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/campagneDonC.php';
require_once '../../Controllers/front/inscriptionDonC.php';

// il faut etre connecte
if (empty($_SESSION['id_utilisateur'])) {
    header('Location: login.php');
    exit;
}

// la campagne choisie (on accepte ?id= et ?id_campagne=)
$idCampagne = (int) ($_GET['id'] ?? $_GET['id_campagne'] ?? 0);
$campagne = $idCampagne > 0 ? (new campagneDonC())->affCampagne($idCampagne) : false;
if (!$campagne) {
    header('Location: don_sang.php');
    exit;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = (new inscriptionDonC())->inscrire($idCampagne, (int) $_SESSION['id_utilisateur'], $_POST);
    if (empty($erreurs)) {
        header('Location: don_sang.php?ok=1');
        exit;
    }
}

// variables attendues par includes/form_inscription_don.php
$valeurs = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : [];
$texteBouton = "Valider l'inscription";
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <link href="../assets/css/don_sang.css" rel="stylesheet">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Inscription au don de sang</h1>
                            <p class="mb-0">Choisissez votre type de don et l'heure de votre rendez-vous.</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="don_sang.php">Don de sang</a></li>
                        <li class="current">Inscription</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="don-form-card">

                            <?php if (!empty($erreurs)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        <?php foreach ($erreurs as $err): ?>
                                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php require_once './includes/form_inscription_don.php'; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/don_inscription.js"></script>

</body>

</html>
