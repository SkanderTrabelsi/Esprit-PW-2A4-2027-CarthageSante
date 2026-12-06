<?php
$pageTitle = "Mes rendez-vous patients";
$currentPage = "rdv_medecin";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul un medecin connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}

$ctrl = new rendez_vousC();
$ctrl->terminerAuto();   // METIER 6

// 2) retrouver l'id_medecin a partir de l'utilisateur connecte
$idMedecin = $ctrl->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']);
if ($idMedecin === 0) {
    header('Location: index.php');
    exit;
}

// 3) CHANGER LE STATUT (boutons Confirmer / Refuser / Terminer = petits formulaires POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_rdv'], $_POST['nouveau_statut'])) {
    $ok = $ctrl->changerStatut((int) $_POST['id_rdv'], $_POST['nouveau_statut'], $idMedecin);
    header('Location: rdv_medecin.php?msg=' . ($ok ? 'ok' : 'impossible'));
    exit;
}

// 4) READ : les rdv de ce medecin (urgents en premier)
$liste = $ctrl->listeRdvMedecin($idMedecin);
$groupes = $ctrl->grouperParStatut($liste);   // METIER 8 (l'ordre par urgence est conserve dans chaque groupe)
$titres = ['confirme' => 'Confirmés', 'en_attente' => 'En attente', 'termine' => 'Terminés', 'annule' => 'Annulés'];

// 5) messages + nom/couleur des statuts et urgences (badges)
$messages = [
    'ok' => 'Statut mis à jour.',
    'impossible' => 'Action impossible (rendez-vous déjà traité, ou créneau déjà confirmé pour un autre patient).',
    'consultation_ok' => 'Consultation enregistrée.',
    'consultation_supprimee' => 'Consultation supprimée.'
    ];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';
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
                            <h1 class="heading-title">Mes rendez-vous patients</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Rendez-vous patients</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">

                <!-- Message de confirmation -->
                <?php if ($msg !== '') { ?>
                    <div class="alert alert-info">
    <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
</div>
                <?php } ?>

                               <!-- METIER 8 : un tableau par statut (urgents en premier dans chaque tableau) -->
                <?php foreach ($groupes as $statutGroupe => $rdvs) { ?>
                    <h5 class="mt-4">
                        <span class="badge text-bg-<?= $statuts[$statutGroupe][1] ?>"><?= $titres[$statutGroupe] ?></span>
                        <small class="text-muted">(<?= count($rdvs) ?>)</small>
                    </h5>

                    <?php if (empty($rdvs)) { ?>
                        <p class="text-muted">Aucun rendez-vous.</p>
                    <?php } else { ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Patient</th>
                                        <th>Type</th>
                                        <th>Symptômes</th>
                                        <th>Urgence</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                         <?php foreach ($rdvs as $r) { ?>
                                        <?php $expire = $ctrl->estExpire($r); ?>
                                        <tr class="<?= $expire ? 'rdv-rate' : '' ?>">
                                            <td><?= date('d/m/Y H:i', strtotime($r['date_rendez_vous'])) ?></td>
                                            <td>
                                                <?= htmlspecialchars($r['patient_prenom'] . ' ' . $r['patient_nom'], ENT_QUOTES, 'UTF-8') ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($r['patient_telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                            </td>
                                            <td><?= $r['type_rendez_vous'] === 'en_ligne' ? 'En ligne' : 'Cabinet' ?></td>
                                            <td>
                                                <?= htmlspecialchars($r['description_symptomes'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                <?php if (!empty($r['duree_symptomes'])) { ?>
                                                    <br><small class="text-muted">Depuis : <?= htmlspecialchars($r['duree_symptomes'], ENT_QUOTES, 'UTF-8') ?></small>
                                                <?php } ?>
                                            </td>
                                            <td><span class="badge text-bg-<?= $urgences[$r['niveau_urgence']][1] ?>"><?= $urgences[$r['niveau_urgence']][0] ?></span></td>
                                            <td class="text-end">

                                                                                                <!-- en attente : Confirmer ou Refuser -->
                                                <?php if ($r['statut'] === 'en_attente' && !$expire) { ?>
                                                    <form action="" method="post" class="d-inline">
                                                        <input type="hidden" name="id_rdv" value="<?= $r['id_rendez_vous'] ?>">
                                                        <input type="hidden" name="nouveau_statut" value="confirme">
                                                        <button type="submit" class="btn btn-sm btn-success">Confirmer</button>
                                                    </form>
                                                    <form action="" method="post" class="d-inline"
                                                        onsubmit="return confirm('Refuser ce rendez-vous ?')">
                                                        <input type="hidden" name="id_rdv" value="<?= $r['id_rendez_vous'] ?>">
                                                        <input type="hidden" name="nouveau_statut" value="annule">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Refuser</button>
                                                    </form>
                                                <?php } ?>

<!-- confirme : Terminer -->
<?php if ($r['statut'] === 'confirme') { ?>
    <form action="" method="post" class="d-inline">
        <input type="hidden" name="id_rdv" value="<?= $r['id_rendez_vous'] ?>">
        <input type="hidden" name="nouveau_statut" value="termine">
        <button type="submit" class="btn btn-sm btn-secondary">Terminer</button>
    </form>
<?php } ?>

<!-- confirme ou termine : consulter les informations du patient -->
<?php if (in_array($r['statut'], ['confirme', 'termine'], true)) { ?>
    <a href="informations_patient.php?id_rdv=<?= (int)$r['id_rendez_vous'] ?>"
       class="btn btn-sm btn-outline-success">
        Dossier médical
    </a>

    <a href="messagerie.php?id_patient=<?= (int)$r['id_patient'] ?>"
       class="btn btn-sm btn-outline-primary">
        Messagerie
    </a>
<?php } ?>

<!-- confirme + en ligne : creer / modifier la consultation -->
<?php if ($r['statut'] === 'confirme' && $r['type_rendez_vous'] === 'en_ligne') { ?>
    <a href="consultation.php?id_rdv=<?= $r['id_rendez_vous'] ?>"
       class="btn btn-sm btn-outline-primary">
        Consultation en ligne
    </a>
<?php } ?>

<!-- Documents : deposer / voir les fichiers de ce rdv (sauf rdv annule) -->
<?php if ($r['statut'] !== 'annule') { ?>
    <a href="documents.php?id_rdv=<?= $r['id_rendez_vous'] ?>"
       class="btn btn-sm btn-outline-secondary">
        Documents
    </a>
<?php } ?>

<!-- termine : rediger / gerer les ordonnances -->
<?php if ($r['statut'] === 'termine') { ?>
    <a href="ordonnance.php?id_rdv=<?= $r['id_rendez_vous'] ?>"
       class="btn btn-sm btn-outline-primary">
        Ordonnances
    </a>
<?php } ?>

<!-- Rendez-vous expiré -->
<?php if ($expire) { ?>
    <small class="text-muted">Manqué (supprimé après 7 jours)</small>
<?php } ?>

                                                
                                                                                                <!-- Documents : pour tout rdv non annule -->
                                                <?php if ($r['statut'] !== 'annule') { ?>
                                                    <a href="documents.php?id_rdv=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-secondary" title="Documents">
                                                        <i class="bi bi-folder2-open"></i> Documents
                                                    </a>
                                                <?php } ?>

                                                <!-- Consultation en ligne : rdv en ligne et confirme -->
                                                <?php if ($r['type_rendez_vous'] === 'en_ligne' && $r['statut'] === 'confirme') { ?>
                                                    <a href="consultation.php?id_rdv=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-camera-video"></i> Consultation
                                                    </a>
                                                <?php } ?>

                                                <!-- Ordonnance : rdv termine seulement -->
                                                <?php if ($r['statut'] === 'termine') { ?>
                                                    <a href="ordonnance.php?id_rdv=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-file-earmark-medical"></i> Ordonnance
                                                    </a>
                                                <?php } ?>
                                                <!-- confirme : Terminer -->
                                                <?php if ($r['statut'] === 'confirme') { ?>
                                                    <form action="" method="post" class="d-inline">
                                                        <input type="hidden" name="id_rdv" value="<?= $r['id_rendez_vous'] ?>">
                                                        <input type="hidden" name="nouveau_statut" value="termine">
                                                        <button type="submit" class="btn btn-sm btn-secondary">Terminer</button>
                                                    </form>
                                                <?php } ?>

                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                <?php } ?>

            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>

</html>
