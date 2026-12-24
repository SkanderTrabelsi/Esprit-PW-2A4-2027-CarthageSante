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
$ctrl->terminerAuto();   // les rdv confirmes passes depuis 15 min deviennent "termine"

// 2) ANNULER un rdv (bouton "Annuler" = petit formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_annuler'])) {
    $idAnnuler = (int) $_POST['id_annuler'];
    $rdv = $ctrl->affRdv($idAnnuler);

    // Sécurité : vérifier que le rendez-vous appartient au patient
    if (!$rdv || (int) $rdv['id_patient'] !== (int) $_SESSION['id_utilisateur']) {
        header('Location: liste_rdv.php?msg=impossible');
    } elseif ($ctrl->peutAnnuler($rdv)) {
        $ctrl->annulerRdv($idAnnuler);
        header('Location: liste_rdv.php?msg=annule');
    } else {
        header('Location: liste_rdv.php?msg=trop_tard');
    }
    exit;
}

// 3) READ : les rdv de ce patient
$liste = $ctrl->listeRdvPatient((int) $_SESSION['id_utilisateur']);

// 3b) METIER 8 : regrouper les rdv par statut
$groupes = $ctrl->grouperParStatut($liste);

$titres = [
    'confirme' => 'Confirmés',
    'en_attente' => 'En attente',
    'termine' => 'Terminés',
    'annule' => 'Annulés'
];

// 4) messages de confirmation (apres ajout / modif / annulation)
$messages = [
    'ajoute' => 'Rendez-vous réservé avec succès.',
    'modifie' => 'Rendez-vous modifié.',
    'annule' => 'Rendez-vous annulé.',
    'impossible' => 'Action impossible sur ce rendez-vous.',
    'reporte' => 'Rendez-vous reporté : le médecin doit le confirmer à nouveau.',
    'trop_tard' => 'Annulation impossible : il faut annuler au moins 24 h avant le rendez-vous.',
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';

// 5) nom + couleur de chaque statut / urgence (pour les badges)
$statuts = [
    'en_attente' => ['En attente', 'warning'],
    'confirme' => ['Confirmé', 'success'],
    'annule' => ['Annulé', 'danger'],
    'termine' => ['Terminé', 'secondary']
];
// nom + couleurs de chaque niveau d'urgence : [texte, couleur du texte, fond, bordure]
$urgences = [
    'faible' => ['Faible', '#104840', '#E3F1EC', '#A9D1C5'],
    'moyen'  => ['Moyen',  '#8A5A1F', '#F7EBD9', '#E2C396'],
    'eleve'  => ['Élevé',  '#A32A1C', '#F8E0DB', '#E8A89E']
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
                    <a href="add_rdv.php" class="btn btn-carthage">
                        <i class="bi bi-plus-circle me-1"></i> Nouveau rendez-vous
                    </a>
                </div>

                                <!-- METIER 8 : un tableau par statut -->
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
                                        <th>Médecin</th>
                                        <th>Type</th>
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
                                                Dr <?= htmlspecialchars($r['medecin_prenom'] . ' ' . $r['medecin_nom'], ENT_QUOTES, 'UTF-8') ?>
                                                <small class="text-muted">(<?= htmlspecialchars($r['specialite'], ENT_QUOTES, 'UTF-8') ?>)</small>
                                            </td>
                                            <td><?= $r['type_rendez_vous'] === 'en_ligne' ? 'En ligne' : 'Cabinet' ?></td>
                                            <td><span class="badge rounded-pill" style="color: <?= $urgences[$r['niveau_urgence']][1] ?>; background: <?= $urgences[$r['niveau_urgence']][2] ?>; border: 1px solid <?= $urgences[$r['niveau_urgence']][3] ?>; font-weight: 600; padding: .45em 1em;"><?= $urgences[$r['niveau_urgence']][0] ?></span></td>
                                            <td class="text-end">

                                                <!-- Modifier : seulement si en attente -->
                                                <?php if ($r['statut'] === 'en_attente' && !$expire) { ?> 
                                                    <a href="update_rdv.php?id=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-carthage-outline">Modifier</a>
                                                <?php } ?>
                                                 <!-- Reporter : rdv confirme, a plus de 24 h, jamais reporte (METIER 6) -->
                                                <?php if ($ctrl->peutReporter($r)) { ?>
                                                    <a href="report_rdv.php?id=<?= (int) $r['id_rendez_vous'] ?>" class="btn btn-sm btn-carthage-outline">Reporter</a>
                                                <?php } ?>

                                                <!-- Annuler : seulement si au moins 24 h avant (METIER 5) -->
                                                <?php if ($ctrl->peutAnnuler($r)) { ?>
                                                    <form action="" method="post" class="d-inline"
                                                        onsubmit="return confirm('Annuler ce rendez-vous ?')">
                                                        <input type="hidden" name="id_annuler" value="<?= $r['id_rendez_vous'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button>
                                                    </form>
                                                <?php } elseif ($expire) { ?>
                                                    <small class="text-muted">Manqué (supprimé après 7 jours)</small>
                                                <?php } elseif (in_array($r['statut'], ['en_attente', 'confirme'], true)) { ?>
                                                    <small class="text-muted">Annulation impossible (moins de 24 h)</small>
                                                <?php } ?>
                                                 <!-- Documents : pour tout rdv non annule -->
                                                <?php if ($r['statut'] !== 'annule') { ?>
                                                    <a href="documents.php?id_rdv=<?= $r['id_rendez_vous'] ?>" class="btn btn-sm btn-carthage-outline" title="Documents">
                                                         <i class="bi bi-folder2-open"></i> Documents
                                                        <span class="badge rounded-pill <?= (int) $r['nb_documents'] > 0 ? 'bg-success' : 'bg-secondary' ?>"
                                                            title="<?= (int) $r['nb_documents'] > 0 ? 'Documents déposés' : 'Aucun document' ?>"><?= (int) $r['nb_documents'] ?></span>
                                                    </a>
                                                <?php } ?>
                                                <!-- Messagerie : seulement si le rdv est confirmé ou terminé -->
                                                <?php if (in_array($r['statut'], ['confirme', 'termine'], true)) { ?>
                                                   <a href="messagerie.php?id_medecin=<?= (int)$r['id_medecin'] ?>"
                                                   class="btn btn-sm btn-carthage-outline text-nowrap">
                                                    <i class="bi bi-chat-dots"></i> Messagerie
                                                    </a>
                                                <?php } ?>
                                                <!-- Consultation en ligne : lien du medecin, visible si le rdv est confirme -->
                                                <?php if ($r['type_rendez_vous'] === 'en_ligne' && $r['statut'] === 'confirme' && !empty($r['lien_reunion'])) { ?>
                                                    <a href="<?= htmlspecialchars($r['lien_reunion'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-carthage">
                                                        <i class="bi bi-camera-video"></i> Rejoindre
                                                        <?php if (!empty($r['heure_debut'])) { ?>(<?= substr($r['heure_debut'], 0, 5) ?>)<?php } ?>
                                                    </a>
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
