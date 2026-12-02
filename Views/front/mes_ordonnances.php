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

                        <!-- le patient lit seulement : aucun bouton Modifier / Supprimer -->
                        <?php foreach ($liste as $o) { ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Ordonnance du <?= date('d/m/Y', strtotime($o['date_emission'])) ?></h5>
                                    <h6 class="card-subtitle mb-3 text-muted">
                                        Dr <?= htmlspecialchars($o['medecin_prenom'] . ' ' . $o['medecin_nom'], ENT_QUOTES, 'UTF-8') ?>
                                        (<?= htmlspecialchars($o['specialite'], ENT_QUOTES, 'UTF-8') ?>)
                                        · rendez-vous du <?= date('d/m/Y', strtotime($o['date_rendez_vous'])) ?>
                                    </h6>
                                    <p class="mb-1"><strong>Diagnostic :</strong> <?= nl2br(htmlspecialchars($o['diagnostic'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
                                    <p class="mb-1"><strong>Ordonnance :</strong> <?= nl2br(htmlspecialchars($o['contenu'], ENT_QUOTES, 'UTF-8')) ?></p>
                                    <?php if (!empty($o['bilan_demande'])) { ?>
                                        <p class="mb-0"><strong>Bilan demandé :</strong> <?= nl2br(htmlspecialchars($o['bilan_demande'], ENT_QUOTES, 'UTF-8')) ?></p>
                                    <?php } ?>
                                </div>
                            </div>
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