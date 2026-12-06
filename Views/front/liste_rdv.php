<?php
$pageTitle = "Mes rendez-vous";
$currentPage = "liste_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul un patient connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: ./login.php');
    exit;
}

$ctrl = new rendez_vousC();

// 2) ANNULER un rdv (bouton "Annuler" = petit formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_annuler'])) {
    $idAnnuler = (int) $_POST['id_annuler'];
    $rdv = $ctrl->affRdv($idAnnuler);

    if (
        $rdv &&
        (int) $rdv['id_patient'] === (int) $_SESSION['id_utilisateur'] &&
        in_array($rdv['statut'], ['en_attente', 'confirme'], true)
    ) {
        $ctrl->annulerRdv($idAnnuler);
        header('Location: liste_rdv.php?msg=annule');
    } else {
        header('Location: liste_rdv.php?msg=impossible');
    }

    exit;
}

// 3) READ : les rdv de ce patient
$liste = $ctrl->listeRdvPatient((int) $_SESSION['id_utilisateur']);

// 4) messages de confirmation (apres ajout / modif / annulation)
$messages = [
    'ajoute' => 'Rendez-vous réservé avec succès.',
    'modifie' => 'Rendez-vous modifié.',
    'annule' => 'Rendez-vous annulé.',
    'impossible' => 'Action impossible sur ce rendez-vous.'
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';

// 5) nom + couleur de chaque statut / urgence (pour les badges)
$statuts = [
    'en_attente' => ['En attente', 'warning'],
    'confirme' => ['Confirmé', 'success'],
    'annule' => ['Annulé', 'danger'],
    'termine' => ['Terminé', 'secondary']
];
$urgences = [
    'faible' => ['Faible', 'success'],
    'moyen' => ['Moyen', 'warning'],
    'eleve' => ['Élevé', 'danger']
];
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
                            <h1 class="heading-title">Mes rendez-vous</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Mes rendez-vous</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">

                <!-- Message de confirmation -->
                <?php if ($msg !== '') { ?>
                    <div class="alert alert-info"><?= $msg ?></div>
                <?php } ?>

                <!-- Bouton nouveau rdv -->
                <div class="mb-3 text-end">
                    <a href="add_rdv.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Nouveau rendez-vous
                    </a>
                </div>

                <!-- Tableau des rdv -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Médecin</th>
                                <th>Type</th>
                                <th>Urgence</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($liste)) { ?>
                                <tr>
                                    <td colspan="6" class="text-center">Aucun rendez-vous pour le moment.</td>
                                </tr>
                            <?php } ?>

                            <?php foreach ($liste as $r) { ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($r['date_rendez_vous'])) ?></td>
                                    <td>
                                        Dr <?= htmlspecialchars($r['medecin_prenom'] . ' ' . $r['medecin_nom'], ENT_QUOTES, 'UTF-8') ?>
                                        <small class="text-muted">(<?= htmlspecialchars($r['specialite'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                    </td>
                                    <td><?= $r['type_rendez_vous'] === 'en_ligne' ? 'En ligne' : 'Cabinet' ?></td>
                                    <td><span class="badge text-bg-<?= $urgences[$r['niveau_urgence']][1] ?>"><?= $urgences[$r['niveau_urgence']][0] ?></span></td>
                                    <td><span class="badge text-bg-<?= $statuts[$r['statut']][1] ?>"><?= $statuts[$r['statut']][0] ?></span></td>
                                   <td class="text-end">

                                      <!-- Rejoindre : rdv en ligne confirme dont le medecin a cree la consultation -->
                                      <?php if ($r['type_rendez_vous'] === 'en_ligne' && $r['statut'] === 'confirme' && !empty($r['lien_reunion'])) { ?>
                                        <a href="<?= htmlspecialchars($r['lien_reunion'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success">Rejoindre</a>
                                       <small class="d-block text-muted"><?= htmlspecialchars($r['plateforme'], ENT_QUOTES, 'UTF-8') ?> · <?= substr($r['heure_debut'], 0, 5) ?> - <?= substr($r['heure_fin'], 0, 5) ?></small>
                                        <?php } ?>

                                       <!-- Documents : deposer / voir les fichiers de ce rdv (sauf rdv annule) -->
                                      <?php if ($r['statut'] !== 'annule') { ?>
                                        <a href="documents.php?id_rdv=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-secondary">Documents</a>
                                        <?php } ?>
                                        
                                        
                                        
                                        
                                        <!-- Messagerie : seulement si le rdv est confirme ou termine -->
                                        <?php if (in_array($r['statut'], ['confirme', 'termine'], true)) { ?>
                                        <a href="messagerie.php?id_medecin=<?= (int)$r['id_medecin'] ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        Messagerie
                                        </a>
                                        <?php } ?>

                                       
                                       
                                        <!-- Modifier : seulement si le rdv est en attente -->
                                      <?php if ($r['statut'] === 'en_attente') { ?>
                                       <a href="update_rdv.php?id=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                                      <?php } ?>

                                      <!-- Annuler : si en attente ou confirme -->
                                      <?php if (in_array($r['statut'], ['en_attente', 'confirme'], true)) { ?>
                                      <form action="" method="post" class="d-inline"
                                       onsubmit="return confirm('Annuler ce rendez-vous ?')">
                                       <input type="hidden" name="id_annuler" value="<?= $r['id_rendez_vous'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button>
                                       </form>
                                           <?php } ?>

                                      </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>

</html>
