<?php
$pageTitle = "Mes ordonnances";
$currentPage = "mes_ordonnances";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ordonnanceC.php';

// 1) seul un patient connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: ./login.php');
    exit;
}

// 2) READ : les ordonnances de ce patient (le SQL filtre sur son id : il ne voit que les siennes)
$liste = (new ordonnanceC())->listePatient((int) $_SESSION['id_utilisateur']);
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <!-- Titre de la page -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Mes ordonnances</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Mes ordonnances</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <?php if (empty($liste)) { ?>
                            <p class="text-center text-muted">Aucune ordonnance pour le moment.</p>
                        <?php } ?>

                        <?php foreach ($liste as $o) { ?>
                            <?php require './includes/modele_ordonnance.php'; ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>

</html>