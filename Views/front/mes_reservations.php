<?php
$pageTitle = "Mes reservations";
$currentPage = "mes_reservations";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/reservationC.php';

//seulement un patient connecte
if (empty($_SESSION['id_utilisateur']) || ($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: login.php');
    exit;
}
(new reservationC())->annulerNonRetirees();

$reservationCtrl = new reservationC();
$erreurs = [];
$succes = isset($_GET['annule']) ? "Votre réservation a été annulée." : "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    //annulation d'une reservation
    if ($formType === 'annuler_reservation') {
        $erreurs = $reservationCtrl->annulerReservation($_SESSION['id_utilisateur'], $_POST['id_reservation'] ?? 0);
        if (empty($erreurs)) {
            header('Location: mes_reservations.php?annule=ok');
            exit;
        }
    }
}

//mes reservations
$liste = $reservationCtrl->listeReservationsPatient($_SESSION['id_utilisateur'])->fetchAll();
//texte et couleur du badge de chaque statut
$libStatut = [
    'en_attente' => ['En attente', 'text-bg-warning'],
    'confirmee' => ['Confirmée', 'text-bg-primary'],
    'refusee' => ['Refusée', 'text-bg-danger'],
    'retiree' => ['Retirée', 'text-bg-success'],
    'annulee' => ['Annulée', 'text-bg-secondary']
];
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
                                <h1 class="heading-title">Mes réservations</h1>
                                <p class="mb-0">Suivez vos réservations de médicaments</p>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Home</a></li>
                            <li class="current">Mes réservations</li>
                        </ol>
                    </div>
                </nav>
            </div>

        <section id="mes-reservations" class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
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

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Pharmacie</th>
                                        <th>Médicament</th>
                                        <th>Qté</th>
                                        <th>Total</th>
                                        <th>Statut</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($liste as $res): ?>
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($res['date_creation'])) ?></td>
                                            <td>
                                                <a href="pharmacie.php?id=<?= (int) $res['id_pharmacie'] ?>">
                                                    <?= htmlspecialchars($res['nom_officine'], ENT_QUOTES, 'UTF-8') ?>
                                                </a><br>
                                                <small class="text-body-secondary">
                                                    <?= htmlspecialchars($res['adresse'] . ', ' . $res['ville'], ENT_QUOTES, 'UTF-8') ?>
                                                </small>
                                            </td>
                                            <td><?= htmlspecialchars($res['medicament'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= (int) $res['quantite'] ?></td>
                                            <td><?= number_format($res['quantite'] * $res['prix_unitaire'], 3, ',', ' ') ?> DT</td>
                                            <td>
                                                <span class="badge <?= $libStatut[$res['statut']][1] ?>"><?= $libStatut[$res['statut']][0] ?></span>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($res['statut'] === 'en_attente' || $res['statut'] === 'confirmee'): ?>
                                                    <form action="" method="post" class="d-inline">
                                                        <input type="hidden" name="form_type" value="annuler_reservation">
                                                        <input type="hidden" name="id_reservation" value="<?= (int) $res['id_reservation'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-body-secondary">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($liste)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Vous n'avez aucune réservation. <a href="liste_pharmacie.php">Trouver une pharmacie</a></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-body-secondary mb-0">
                            Une réservation confirmée est à retirer directement à la pharmacie dans les 24 h après la confirmation, sinon elle sera annulée.
                         </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>
</html>