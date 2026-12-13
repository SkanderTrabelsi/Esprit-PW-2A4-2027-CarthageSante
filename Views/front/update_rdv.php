<?php
$pageTitle = "Modifier un rendez-vous";
$currentPage = "liste_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul un patient connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: ./login.php');
    exit;
}

$ctrl = new rendez_vousC();

// 2) recuperer le rdv a modifier (id dans l'URL : update_rdv.php?id=5)
$id = (int) ($_GET['id'] ?? 0);
$rdv = $ctrl->affRdv($id);

// 3) securite : le rdv doit exister, appartenir a ce patient et etre encore "en_attente"
if (!$rdv || (int) $rdv['id_patient'] !== (int) $_SESSION['id_utilisateur'] || $rdv['statut'] !== 'en_attente' || $ctrl->estExpire($rdv)) {
    header('Location: liste_rdv.php?msg=impossible');
    exit;
}

$medecins = $ctrl->listeMedecins();   // pour le <select>
$erreurs = [];

// le medecin de ce rdv est-il encore dans la liste des medecins actifs ?
$medecinDispo = false;
foreach ($medecins as $m) {
    if ((int) $m['id_medecin'] === (int) $rdv['id_medecin']) {
        $medecinDispo = true;
    }
}
if (!$medecinDispo) {
    $erreurs[] = "Le médecin de ce rendez-vous n'est plus disponible : choisissez un autre médecin.";
}

// 4) valeurs a pre-remplir = celles de la base
$valeurs = [
    'id_medecin' => $rdv['id_medecin'],
    'date_rendez_vous' => date('Y-m-d\TH:i', strtotime($rdv['date_rendez_vous'])),   // format datetime-local
    'type_rendez_vous' => $rdv['type_rendez_vous'],
    'description_symptomes' => $rdv['description_symptomes'] ?? '',
    'duree_symptomes' => $rdv['duree_symptomes'] ?? '',
    'niveau_urgence' => $rdv['niveau_urgence']
];

// 5) quand le formulaire est envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = array_merge($valeurs, $_POST);        // on garde ce que le patient a saisi
    $erreurs = $ctrl->controleSaisie($_POST, $id);   // meme controle que pour l'ajout ($id = ce rdv, exclu du controle des creneaux)

    if (empty($erreurs)) {
        $nouveau = $ctrl->postVersRdv((int) $_SESSION['id_utilisateur'], $_POST);
        $ctrl->updateRdv($id, $nouveau);             // UPDATE
        header('Location: liste_rdv.php?msg=modifie');
        exit;
    }
}

$texteBouton = "Enregistrer";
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
                            <h1 class="heading-title">Modifier mon rendez-vous</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="liste_rdv.php">Mes rendez-vous</a></li>
                        <li class="current">Modifier</li>
                    </ol>
                </div>
            </nav>
        </div>

        <!-- Formulaire (le meme fichier sert pour l'ajout et la modification) -->
        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <?php require_once './includes/form_rdv.php'; ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/rdv.js"></script>
    <script src="../assets/js/creneaux.js"></script>
    <script src="../assets/js/recherche_medecin.js"></script>
</body>

</html>
