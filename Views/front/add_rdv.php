<?php
$pageTitle = "Prendre un rendez-vous";
$currentPage = "liste_rdv";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';

// 1) seul un patient connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: ./login.php');
    exit;
}

$ctrl = new rendez_vousC();
$medecins = $ctrl->listeMedecins();   // pour le <select>
$erreurs = [];

// METIER 11 : un patient avec 3 absences ne peut plus reserver
if ($ctrl->patientBloque((int) $_SESSION['id_utilisateur'])) {
    $erreurs[] = "Réservation bloquée : vous avez été absent à " . rendez_vousC::SEUIL_BLOCAGE . " rendez-vous confirmés. Contactez l'administration pour être débloqué.";
}

// 2) valeurs par defaut du formulaire (champs vides)
$valeurs = [
    'id_medecin' => 0,
    'date_rendez_vous' => '',
    'type_rendez_vous' => 'cabinet',
    'description_symptomes' => '',
    'duree_symptomes' => '',
    'niveau_urgence' => 'faible'
];

// 2 bis) venu depuis l'annuaire des medecins : on preselectionne le medecin (liste_medecins.php?... -> add_rdv.php?id_medecin=X)
if (isset($_GET['id_medecin'])) {
    $valeurs['id_medecin'] = (int) $_GET['id_medecin'];
}

// 3) quand le formulaire est envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = array_merge($valeurs, $_POST);        // on garde ce que le patient a saisi
    $erreurs = array_merge($erreurs, $ctrl->controleSaisie($_POST));   // controle de saisie (+ blocage)

    if (empty($erreurs)) {
        $rdv = $ctrl->postVersRdv((int) $_SESSION['id_utilisateur'], $_POST);   // objet rendez_vous
        $ctrl->addRdv($rdv);                                                    // INSERT
        header('Location: liste_rdv.php?msg=ajoute');
        exit;
    }
}

$texteBouton = "Réserver";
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
                            <h1 class="heading-title">Prendre un rendez-vous</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="liste_rdv.php">Mes rendez-vous</a></li>
                        <li class="current">Nouveau</li>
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
