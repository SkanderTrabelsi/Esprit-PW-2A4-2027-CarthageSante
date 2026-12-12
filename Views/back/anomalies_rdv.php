<?php
$pageTitle = "Anomalies des rendez-vous";
$currentPage = "anomalies_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/back/statsRdvC.php';

// 1) seul l'admin peut voir cette page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

// 2) READ : les 3 listes d'anomalies (METIER 15)
$stats = new statsRdvC();
$blocs = [
    ['Rendez-vous en ligne confirmés sans consultation', 'Le médecin n\'a pas créé le lien de visioconférence.', $stats->enLigneSansConsultation()],
    ['Rendez-vous terminés sans ordonnance', 'À vérifier : une ordonnance n\'est pas toujours nécessaire.', $stats->terminesSansOrdonnance()],
    ['Demandes sans réponse depuis plus de 48 h', 'Le médecin n\'a ni confirmé ni refusé.', $stats->enAttenteIgnorees()]
];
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

                    <!-- une carte par type d'anomalie -->
                    <?php foreach ($blocs as [$titre, $aide, $liste]) { ?>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0"><?= $e($titre) ?></h3>
                                <span class="badge text-bg-<?= count($liste) > 0 ? 'danger' : 'success' ?>"><?= count($liste) ?></span>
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