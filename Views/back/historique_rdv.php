<?php
$pageTitle = "Historique des rendez-vous";
$currentPage = "historique_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul l'admin peut voir cette page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new rendez_vousC();

// 2) READ : tout le journal, ou seulement un rdv (?id=12)
$idRdv = (int) ($_GET['id'] ?? 0);
$liste = $ctrl->historiqueRdv($idRdv);

// 3) texte et couleur de chaque evenement
$evenements = [
    'creation' => ['Création', 'primary'],
    'en_attente' => ['En attente', 'warning'],
    'confirme' => ['Confirmé', 'success'],
    'annule' => ['Annulé', 'danger'],
    'termine' => ['Terminé', 'secondary'],
    'manque' => ['Manqué (supprimé)', 'dark'],
    'alerte_ordonnance' => ['Alerte ordonnance ignorée', 'danger'],
    'absent' => ['Patient absent', 'danger'],
    'deblocage' => ['Patient débloqué', 'info'],
    'modification' => ['Modification', 'primary'],
    'report' => ['Report', 'warning']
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
                        <div class="col-sm-6"><h1 class="mb-0 fs-3">Historique des rendez-vous</h1></div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Historique</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?= $idRdv > 0 ? 'Journal du rendez-vous n° ' . $idRdv : 'Journal des 200 derniers changements' ?>
                            </h3>
                        </div>

                        <!-- filtre par numero de rendez-vous (formulaire GET) -->
                        <form method="get" class="row g-2 p-3 border-bottom">
                            <div class="col-md-3">
                                <input type="number" min="1" name="id" class="form-control" placeholder="N° du rendez-vous"
                                    value="<?= $idRdv > 0 ? $idRdv : '' ?>">
                            </div>
                            <div class="col-md-1 d-grid"><button type="submit" class="btn btn-carthage">OK</button></div>
                            <div class="col-md-3 d-flex align-items-center"><a href="historique_rdv.php" class="small">Tout afficher</a></div>
                        </form>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead>
                                        <tr>
                                            <th>Date de l'action</th>
                                            <th>Rdv n°</th>
                                            <th>Patient</th>
                                            <th>Médecin</th>
                                            <th>Changement</th>
                                            <th>Par</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($liste)) { ?>
                                            <tr><td colspan="6" class="text-center">Aucun événement enregistré</td></tr>
                                        <?php } ?>
                                        <?php foreach ($liste as $h) {
                                            $ev = $evenements[$h['nouveau_statut']] ?? [$h['nouveau_statut'], 'secondary'];
                                        ?>
                                            <tr>
                                                <td><?= date('d/m/Y H:i', strtotime($h['date_action'])) ?></td>
                                                <td>
                                                    <?php if ((int) $h['id_rendez_vous'] > 0) { ?>
                                                        <a href="?id=<?= (int) $h['id_rendez_vous'] ?>">#<?= (int) $h['id_rendez_vous'] ?></a>
                                                    <?php } else { ?>
                                                        —
                                                    <?php } ?>
                                                </td>
                                                <td><?= $e(trim(($h['patient_prenom'] ?? '') . ' ' . ($h['patient_nom'] ?? ''))) ?></td>
                                                <td><?= !empty($h['medecin_nom']) ? 'Dr ' . $e($h['medecin_prenom'] . ' ' . $h['medecin_nom']) : '—' ?></td>
                                                <td>
                                                    <?php if (!empty($h['ancien_statut']) && isset($evenements[$h['ancien_statut']])) { ?>
                                                        <?= $e($evenements[$h['ancien_statut']][0]) ?> →
                                                    <?php } ?>
                                                    <span class="badge text-bg-<?= $ev[1] ?>"><?= $e($ev[0]) ?></span>
                                                    <?php if (!empty($h['details'])) { ?>
                                                        <div class="small text-muted mt-1"><?= $e($h['details']) ?></div>
                                                    <?php } ?>
                                                </td>
                                                <td><?= $e(ucfirst($h['acteur'])) ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer"><?= count($liste) ?> événement(s)</div>
                    </div>
                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>