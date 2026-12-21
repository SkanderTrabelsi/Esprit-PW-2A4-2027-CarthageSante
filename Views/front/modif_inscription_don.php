<?php
$pageTitle = "Modifier mon inscription";
$currentPage = "don_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/campagneDonC.php';
require_once '../../Controllers/front/inscriptionDonC.php';

if (empty($_SESSION['id_utilisateur'])) {
    header('Location: ./login.php');
    exit;
}

$idUser = (int) $_SESSION['id_utilisateur'];
$idInscription = (int) ($_GET['id'] ?? 0);
$ctrl = new inscriptionDonC();
$inscription = $idInscription > 0 ? $ctrl->affInscription($idInscription) : false;

// seulement sa propre inscription, et tant qu'elle est en attente
if (!$inscription || (int) $inscription['id_utilisateur'] !== $idUser || $inscription['statut'] !== 'en_attente') {
    header('Location: mes_inscriptions_don.php');
    exit;
}
$campagne = (new campagneDonC())->affCampagne($inscription['id_campagne']);

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = $ctrl->modifierInscription($idInscription, $idUser, $_POST);
    if (empty($erreurs)) {
        header('Location: mes_inscriptions_don.php?modif=1');
        exit;
    }
}

$valeurs = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $inscription;
$texteBouton = "Enregistrer les modifications";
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
                            <h1 class="heading-title">Modifier mon inscription</h1>
                            <p class="mb-0">Vous pouvez modifier votre inscription tant qu'elle n'est pas confirmée.</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="don_sang.php">Don de sang</a></li>
                        <li><a href="mes_inscriptions_don.php">Mes inscriptions</a></li>
                        <li class="current">Modifier</li>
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
