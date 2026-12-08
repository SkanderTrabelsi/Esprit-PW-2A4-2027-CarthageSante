<?php
$pageTitle = "Mes inscriptions don de sang";
$currentPage = "don_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/inscriptionDonC.php';

if (empty($_SESSION['id_utilisateur'])) {
    header('Location: ./login.php');
    exit;
}

$idUser = (int) $_SESSION['id_utilisateur'];
$ctrl = new inscriptionDonC();

// annulation (modal)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_annuler'])) {
    $idAnnuler = (int) $_POST['id_annuler'];
    if ($idAnnuler > 0) {
        $ctrl->annulerInscription($idAnnuler, $idUser);
    }
    header('Location: mes_inscriptions_don.php?annule=1');
    exit;
}

$liste = $ctrl->listeParUtilisateur($idUser);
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
                            <h1 class="heading-title">Mes inscriptions</h1>
                            <p class="mb-0">Retrouvez vos rendez-vous de don de sang.</p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="don_sang.php">Don de sang</a></li>
                        <li class="current">Mes inscriptions</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <?php if (isset($_GET['modif'])): ?>
                    <div class="alert alert-success">Votre inscription a bien été modifiée.</div>
                <?php elseif (isset($_GET['annule'])): ?>
                    <div class="alert alert-info">Votre inscription a été annulée.</div>
                <?php endif; ?>

                <div class="don-form-card p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th>Campagne</th>
                                    <th>Rendez-vous</th>
                                    <th>Type</th>
                                    <th>Nature</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($liste)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            Vous n'êtes inscrit à aucune campagne.
                                            <a href="don_sang.php">Voir les campagnes</a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($liste as $i):
                                    $st = inscriptionDonC::$statuts[$i['statut']];
                                ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($i['titre'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                                            <small><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($i['lieu'] . ', ' . $i['ville'], ENT_QUOTES, 'UTF-8') ?></small>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($i['date_rdv'])) ?> à <?= substr($i['heure_rdv'], 0, 5) ?></td>
                                        <td><?= htmlspecialchars(inscriptionDonC::$types[$i['type_don']] ?? $i['type_don'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars(inscriptionDonC::$natures[$i['nature_don']] ?? $i['nature_don'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="badge text-bg-<?= $st[1] ?>"><?= $st[0] ?></span></td>
                                        <td class="text-end">
                                            <?php if ($i['statut'] === 'confirmee'): ?>
                                                <a href="mon_qr.php?id=<?= (int) $i['id_inscription'] ?>"
                                                   class="btn btn-sm btn-outline-success" title="Mon QR code" aria-label="Mon QR code">
                                                    <i class="bi bi-qr-code"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($i['statut'] === 'en_attente'): ?>
                                                <a href="modif_inscription_don.php?id=<?= (int) $i['id_inscription'] ?>"
                                                   class="btn btn-sm btn-outline-secondary" title="Modifier" aria-label="Modifier">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (in_array($i['statut'], ['en_attente', 'confirmee'], true)): ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal" data-bs-target="#modal-annuler"
                                                        data-id="<?= (int) $i['id_inscription'] ?>"
                                                        data-titre="<?= htmlspecialchars($i['titre'], ENT_QUOTES, 'UTF-8') ?>"
                                                        title="Annuler" aria-label="Annuler">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="don_sang.php" class="btn-don"><i class="bi bi-droplet-fill me-1"></i>Voir les campagnes</a>
                </div>

                <!-- modal annulation -->
                <div class="modal fade" id="modal-annuler" tabindex="-1" aria-labelledby="modal-annuler-label" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal-annuler-label">Annuler l'inscription</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Voulez-vous vraiment annuler votre inscription à <strong id="titre-annuler"></strong> ?
                            </div>
                            <div class="modal-footer">
                                <form method="post" action="" class="d-flex gap-2">
                                    <input type="hidden" name="id_annuler" id="id-annuler" value="">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retour</button>
                                    <button type="submit" class="btn btn-danger">Annuler l'inscription</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script>
        // on envoie l'id de l'inscription au modal
        document.getElementById('modal-annuler').addEventListener('show.bs.modal', function (event) {
            const b = event.relatedTarget;
            document.getElementById('id-annuler').value = b.dataset.id;
            document.getElementById('titre-annuler').textContent = b.dataset.titre;
        });
    </script>

</body>

</html>
