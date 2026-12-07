<?php
$pageTitle = "Modifier un document";
$currentPage = "documents";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/documentC.php';

// 1) seuls un patient ou un medecin connectes peuvent voir cette page
$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['patient', 'medecin'], true)) {
    header('Location: ./login.php');
    exit;
}
$idUser = (int) $_SESSION['id_utilisateur'];
$ctrl = new documentC();

// 2) le document a modifier (id dans l'URL : update_document.php?id=5)
$id = (int) ($_GET['id'] ?? 0);
$doc = $ctrl->affDocument($id);

// 3) securite : le document doit etre a CET utilisateur, et le rdv encore accessible
if (!$doc || (int) $doc['id_utilisateur'] !== $idUser || !$ctrl->accesRdv((int) $doc['id_rendez_vous'], $idUser, $role)) {
    header('Location: ' . ($role === 'medecin' ? 'rdv_medecin.php' : 'liste_rdv.php') . '?msg=impossible');
    exit;
}
$idRdv = (int) $doc['id_rendez_vous'];
$lienRetour = 'documents.php?id_rdv=' . $idRdv;

$types = $ctrl->typesAutorises($role);
$typeChoisi = $doc['type_document'];         // pre-rempli avec la valeur de la base
$erreurs = [];

// 4) formulaire envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typeChoisi = trim($_POST['type_document'] ?? '');
    $fichier = $_FILES['fichier'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    $erreurs = $ctrl->controleSaisie($_POST, $fichier, $role, false);   // fichier facultatif ici

    if (empty($erreurs)) {
        $nouvelleUrl = null;                                    // null = on garde l'ancien fichier
        if ($ctrl->fichierEnvoye($fichier)) {
            $nouvelleUrl = $ctrl->enregistrerFichier($fichier);
            if ($nouvelleUrl === false) {
                $erreurs[] = "Impossible d'enregistrer le fichier.";
            }
        }
        if (empty($erreurs)) {
            $ctrl->updateDocument($id, $typeChoisi, $nouvelleUrl);   // UPDATE
            header('Location: documents.php?id_rdv=' . $idRdv . '&msg=modifie');
            exit;
        }
    }
}

$texteBouton = "Enregistrer";
$fichierObligatoire = false;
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
                            <h1 class="heading-title">Modifier le document</h1>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="<?= $lienRetour ?>">Documents</a></li>
                        <li class="current">Modifier</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <?php require_once './includes/form_document.php'; ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/document.js"></script>

</body>

</html>