<?php
$pageTitle = "Questions du chatbot";
$currentPage = "liste_questions_chatbot";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/chatbotQuestionC.php';

// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php'); 
    exit;
}  

$ctrl = new chatbotQuestionC();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id_question'] ?? 0);
    if (isset($_POST['valider'])) {
        $ctrl->valider($id, $_POST['intention'] ?? '');
    } else if (isset($_POST['ignorer'])) {
        $ctrl->ignorer($id);
    }
    header('Location: liste_questions_chatbot.php');
    exit;
}
$liste = $ctrl->liste();

?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php require_once './includes/header.php'; ?>
        <?php require_once './includes/sidebar.php'; ?>

        <main class="app-main">
            <!--begin::App Content Header-->
                <div class="app-content-header">
                    <!--begin::Container--> 
                    <div class="container-fluid">
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-sm-6">
                                <h1 class="mb-0 fs-3">Liste de tous les tickets de support</h1>
                            </div>
                            <div class="col-sm-6">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Tickets</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content Header-->
            <!--begin::App Content-->
                <div class="app-content">
                    <!--begin::Container-->
                        <div class="container-fluid">
                            <div class="alert alert-info">
                                Les questions que l'assistant n'a pas comprises. Choisissez la bonne intention puis cliquez sur « Valider » :
                                elles seront ajoutées au jeu d'entraînement au prochain <code>reentrainer.bat</code>.
                            </div>
                            <div class="card mb-4">
                                <div class="card-header"><h3 class="card-title">Questions non comprises (<?= count($liste) ?>)</h3></div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>Question</th>
                                                    <th class="text-center">Fois</th>
                                                    <th>Prédiction du modèle</th>
                                                    <th>Dernière fois</th>
                                                    <th>Bonne intention</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($liste)) { ?>
                                                    <tr><td colspan="5" class="text-center">Aucune question à corriger</td></tr>
                                                <?php } ?>
                                                <?php foreach ($liste as $q) { ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8') ?></td>
                                                        <td class="text-center"><span class="badge text-bg-secondary"><?= (int) $q['nb'] ?></span></td>
                                                        <td>
                                                            <span class="badge text-bg-light"><?= htmlspecialchars($q['intention_predite'], ENT_QUOTES, 'UTF-8') ?></span>
                                                            <small class="text-body-secondary"><?= round($q['proba'] * 100) ?> %</small>
                                                        </td>
                                                        <td><?= date('d/m/Y H:i', strtotime($q['derniere_date'])) ?></td>
                                                        <td>
                                                            <?php if ($q['statut'] === 'validee') { ?>
                                                                <span class="badge text-bg-success"><?= htmlspecialchars($q['intention_corrigee'], ENT_QUOTES, 'UTF-8') ?></span>
                                                                <small class="text-body-secondary">à intégrer</small>
                                                            <?php } else { ?>
                                                                <form action="" method="post" class="d-flex gap-2">
                                                                    <input type="hidden" name="id_question" value="<?= (int) $q['id_question'] ?>">
                                                                    <select name="intention" class="form-select form-select-sm" aria-label="Bonne intention">
                                                                        <?php foreach (chatbotQuestionC::INTENTIONS as $i) { ?>
                                                                            <option value="<?= $i ?>"><?= $i ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                    <button type="submit" name="valider" class="btn btn-sm btn-success" title="Valider" aria-label="Valider">
                                                                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                                                                    </button>
                                                                    <button type="submit" name="ignorer" class="btn btn-sm btn-outline-secondary" title="Ignorer" aria-label="Ignorer">
                                                                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                                    </button>
                                                                </form>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content-->
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/liste_tickets.js"></script>
</body>

</html>