<?php
$pageTitle = "Anomalies des rendez-vous";
$currentPage = "anomalies_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/back/statsRdvC.php';
require_once '../../Controllers/front/rdvMailC.php';   // email d'anomalie (rdvMailC)

// 1) seul l'admin peut voir cette page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

// 2) READ : les 3 listes d'anomalies (METIER 15) - la 4e valeur est la cle utilisee pour l'email
$stats = new statsRdvC();
$blocs = [
    ['Rendez-vous en ligne confirmés sans consultation', 'Le médecin n\'a pas créé le lien de visioconférence.', $stats->enLigneSansConsultation(), 'sans_consultation'],
    ['Rendez-vous terminés sans ordonnance', 'À vérifier : une ordonnance n\'est pas toujours nécessaire.', $stats->terminesSansOrdonnance(), 'sans_ordonnance'],
    ['Demandes sans réponse depuis plus de 48 h', 'Le médecin n\'a ni confirmé ni refusé.', $stats->enAttenteIgnorees(), 'sans_reponse']
];

// 3) formulaire envoye : on envoie l'email d'anomalie au medecin (un rdv, ou tous ceux d'une liste)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cle = $_POST['type'] ?? '';
    $cible = $_POST['id_rdv'] ?? '';          // un numero de rdv, ou "tous"
    $envoyes = 0;
    $echecs = 0;
    $mail = new rdvMailC();
    foreach ($blocs as [$titre, $aide, $liste, $cleBloc]) {
        if ($cleBloc !== $cle) {
            continue;
        }
        // securite : on n'envoie que pour les rdv qui sont VRAIMENT dans la liste d'anomalies
        // ("tous" est limite a 20 emails par clic : l'envoi SMTP est lent)
        $aEnvoyer = ($cible === 'tous') ? array_slice($liste, 0, 20) : array_filter($liste, fn($r) => (int) $r['id_rendez_vous'] === (int) $cible);
        foreach ($aEnvoyer as $r) {
            try {
                $ok = $mail->anomalie((int) $r['id_rendez_vous'], $cle);
            } catch (Throwable $ex) {
                $ok = false;                  // un probleme d'envoi ne doit pas faire planter la page
            }
            $ok ? $envoyes++ : $echecs++;
        }
    }
    header('Location: anomalies_rdv.php?envoyes=' . $envoyes . '&echecs=' . $echecs);   // Post-Redirect-Get
    exit;
}

// 4) message apres l'envoi
$retour = isset($_GET['envoyes']) ? ['envoyes' => (int) $_GET['envoyes'], 'echecs' => (int) ($_GET['echecs'] ?? 0)] : null;
$e = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php require_once './includes/header.php'; ?>
        <?php require_once './includes/sidebar.php'; ?>

        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6"><h1 class="mb-0 fs-3">Anomalies des rendez-vous</h1></div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Anomalies</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <!-- resultat de l'envoi des emails -->
                    <?php if ($retour !== null) { ?>
                        <?php if ($retour['envoyes'] > 0) { ?>
                            <div class="alert alert-success"><?= $retour['envoyes'] ?> email(s) envoyé(s) au(x) médecin(s).</div>
                        <?php } ?>
                        <?php if ($retour['echecs'] > 0) { ?>
                            <div class="alert alert-danger"><?= $retour['echecs'] ?> email(s) n'ont pas pu être envoyés (adresse manquante ou problème d'envoi).</div>
                        <?php } ?>
                        <?php if ($retour['envoyes'] === 0 && $retour['echecs'] === 0) { ?>
                            <div class="alert alert-warning">Aucun email envoyé : cette anomalie n'existe plus.</div>
                        <?php } ?>
                    <?php } ?>

                    <!-- une carte par type d'anomalie -->
                    <?php foreach ($blocs as [$titre, $aide, $liste, $cle]) { ?>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0"><?= $e($titre) ?></h3>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (count($liste) > 0) { ?>
                                        <!-- un email par rdv de la liste (20 maximum par clic) -->
                                        <form action="" method="post" class="m-0"
                                            onsubmit="return confirm('Envoyer un email aux médecins pour toutes les anomalies de cette liste ?');">
                                            <input type="hidden" name="type" value="<?= $e($cle) ?>">
                                            <input type="hidden" name="id_rdv" value="tous">
                                            <button type="submit" class="btn btn-sm btn-carthage">Envoyer à tous</button>
                                        </form>
                                    <?php } ?>
                                    <span class="badge text-bg-<?= count($liste) > 0 ? 'danger' : 'success' ?>"><?= count($liste) ?></span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle m-0">
                                        <thead>
                                            <tr><th>Rdv n°</th><th>Date</th><th>Patient</th><th>Médecin</th><th>Type</th><th></th></tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($liste)) { ?>
                                                <tr><td colspan="6" class="text-center text-success">Aucune anomalie</td></tr>
                                            <?php } ?>
                                            <?php foreach ($liste as $r) { ?>
                                                <tr>
                                                    <td>#<?= (int) $r['id_rendez_vous'] ?></td>
                                                    <td><?= date('d/m/Y H:i', strtotime($r['date_rendez_vous'])) ?></td>
                                                    <td><?= $e($r['patient_prenom'] . ' ' . $r['patient_nom']) ?></td>
                                                    <td>Dr <?= $e($r['medecin_prenom'] . ' ' . $r['medecin_nom']) ?></td>
                                                    <td><?= $r['type_rendez_vous'] === 'en_ligne' ? 'En ligne' : 'Cabinet' ?></td>
                                                    <td class="text-end">
                                                        <!-- email d'anomalie au medecin de ce rdv -->
                                                        <form action="" method="post" class="d-inline">
                                                            <input type="hidden" name="type" value="<?= $e($cle) ?>">
                                                            <input type="hidden" name="id_rdv" value="<?= (int) $r['id_rendez_vous'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-carthage">Envoyer un mail</button>
                                                        </form>
                                                        <a href="historique_rdv.php?id=<?= (int) $r['id_rendez_vous'] ?>" class="btn btn-sm btn-carthage-outline">Historique</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer small text-muted"><?= $e($aide) ?></div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>