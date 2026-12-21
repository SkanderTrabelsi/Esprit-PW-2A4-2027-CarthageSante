<?php
$pageTitle = "Mon QR code";
$currentPage = "don_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/donNotifC.php';

if (empty($_SESSION['id_utilisateur'])) {
    header('Location: ./login.php');
    exit;
}

// l'inscription doit appartenir a l'utilisateur connecte
$notif = new donNotifC();
$i = $notif->inscriptionUtilisateur((int) ($_GET['id'] ?? 0), (int) $_SESSION['id_utilisateur']);
if (!$i) {
    header('Location: ./404.php');
    exit;
}

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$valide = in_array($i['statut'], ['confirmee', 'effectuee'], true) && !empty($i['token_qr']);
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
                            <h1 class="heading-title">Mon QR code</h1>
                            <p class="mb-0"><?= $h($i['titre']) ?></p>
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
                        <li class="current">QR code</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="don-form-card text-center">

                            <?php if (!$valide): ?>
                                <h2 class="h4">QR code indisponible</h2>
                                <p>
                                    <?php if ($i['statut'] === 'en_attente'): ?>
                                        Votre inscription est en attente de confirmation. Vous recevrez un email dès qu'elle sera confirmée, et votre QR code apparaîtra ici.
                                    <?php else: ?>
                                        Cette inscription est annulée : aucun QR code n'est disponible.
                                    <?php endif; ?>
                                </p>
                                <a href="mes_inscriptions_don.php" class="btn-don">Retour à mes inscriptions</a>

                            <?php else: ?>
                                <?php if ($i['statut'] === 'effectuee'): ?>
                                    <div class="alert alert-info">Ce don a déjà été effectué.</div>
                                <?php endif; ?>

                                <!-- le QR est dessine par don_qr.js (meme librairie que la double authentification du profil) -->
                                <div id="qrcode-don" class="d-inline-block mb-2" data-contenu="<?= $h($notif->contenuQr($i['token_qr'])) ?>"></div>
                                <p class="text-secondary mb-3">Code : <span style="font-family:monospace"><?= $h($i['token_qr']) ?></span></p>

                                <div class="text-start mb-3">
                                    <p class="mb-1"><strong>Donneur :</strong> <?= $h($i['prenom'] . ' ' . $i['nom']) ?></p>
                                    <p class="mb-1"><strong>Campagne :</strong> <?= $h($i['titre']) ?></p>
                                    <p class="mb-1"><strong>Lieu :</strong> <?= $h($i['lieu'] . ', ' . $i['ville']) ?></p>
                                    <p class="mb-1"><strong>Rendez-vous :</strong> <?= date('d/m/Y', strtotime($i['date_rdv'])) ?> à <?= substr($i['heure_rdv'], 0, 5) ?></p>
                                    <p class="mb-0"><strong>Don :</strong>
                                        <?= $h(inscriptionDonC::$types[$i['type_don']] ?? $i['type_don']) ?>
                                        (<?= $h(inscriptionDonC::$natures[$i['nature_don']] ?? $i['nature_don']) ?>)
                                    </p>
                                </div>

                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    <a href="#" id="qr-telecharger" class="btn-don" download="qr-don-<?= (int) $i['id_inscription'] ?>.png">Télécharger</a>
                                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Imprimer</button>
                                    <a href="mes_inscriptions_don.php" class="btn btn-outline-secondary">Retour</a>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <?php if ($valide): ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script src="../assets/js/don_qr.js"></script>
    <?php endif; ?>
</body>

</html>
