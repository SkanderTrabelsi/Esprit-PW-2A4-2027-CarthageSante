<?php
$pageTitle = "Documents du rendez-vous";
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

// 2) le rdv (id dans l'URL : documents.php?id_rdv=5) doit etre accessible a cet utilisateur
$idRdv = (int) ($_GET['id_rdv'] ?? 0);
$rdv = $ctrl->accesRdv($idRdv, $idUser, $role);
$lienRetour = ($role === 'medecin') ? 'rdv_medecin.php' : 'liste_rdv.php';
if (!$rdv) {
    header('Location: ' . $lienRetour . '?msg=impossible');
    exit;
}

$types = $ctrl->typesAutorises($role);
$typeChoisi = '';
$erreurs = [];

// 3) formulaire envoye
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 3a) SUPPRIMER un document (seulement ceux qu'on a deposes soi-meme)
    if (isset($_POST['id_supprimer'])) {
        $doc = $ctrl->affDocument((int) $_POST['id_supprimer']);
        if ($doc && (int) $doc['id_rendez_vous'] === $idRdv && (int) $doc['id_utilisateur'] === $idUser) {
            $ctrl->removeDocument((int) $doc['id_document']);
        }
        header('Location: documents.php?id_rdv=' . $idRdv . '&msg=supprime');
        exit;
    }

    // 3b) DEPOSER un document
    $typeChoisi = trim($_POST['type_document'] ?? '');
    $fichier = $_FILES['fichier'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    $erreurs = $ctrl->controleSaisie($_POST, $fichier, $role, true);    // fichier obligatoire

    if (empty($erreurs)) {
        $url = $ctrl->enregistrerFichier($fichier);                      // on range le fichier
        if ($url === false) {
            $erreurs[] = "Impossible d'enregistrer le fichier.";
        } else {
            $idNouveau = $ctrl->addDocument(new document($idRdv, $idUser, $typeChoisi, $url));   // INSERT
            // METIER 26 : ce document ressemble-t-il a un document deja depose ? (hash perceptuel, Python)
            $doublon = $ctrl->chercherDoublon($idNouveau, $rdv, $role);
            $suite = $doublon ? '&doublon=' . (int) $doublon['id_document'] : '';
            header('Location: documents.php?id_rdv=' . $idRdv . '&msg=ajoute' . $suite);
            exit;
        }
    }
}

// 4) READ : les documents de ce rdv
$liste = $ctrl->listeParRdv($idRdv);

// 5) messages + noms des types
$messages = [
    'ajoute' => 'Document déposé.',
    'modifie' => 'Document modifié.',
    'supprime' => 'Document supprimé.'
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';

// METIER 26 : avertissement "doublon" (le document est deja depose, on previent seulement)
$docDoublon = null;
$dateDoublon = '';
if (isset($_GET['doublon'])) {
    $cand = $ctrl->affDocument((int) $_GET['doublon']);
    // securite : on n'affiche le lien que si ce document est visible par cet utilisateur
    if ($cand && $ctrl->accesRdv((int) $cand['id_rendez_vous'], $idUser, $role)) {
        $docDoublon = $cand;
        $rdvDoublon = (new rendez_vousC())->affRdv((int) $cand['id_rendez_vous']);
        $dateDoublon = date('d/m/Y', strtotime($rdvDoublon['date_rendez_vous']));
    }
}
$noms = [
    'analyse' => 'Analyse', 'radio' => 'Radio', 'photo' => 'Photo',
    'compte_rendu' => 'Compte rendu', 'autre' => 'Autre'
];
$texteBouton = "Déposer";
$fichierObligatoire = true;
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
                            <h1 class="heading-title">Documents</h1>
                            <p class="mb-0">Rendez-vous du <?= date('d/m/Y à H:i', strtotime($rdv['date_rendez_vous'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="<?= $lienRetour ?>">Rendez-vous</a></li>
                        <li class="current">Documents</li>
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

                <!-- METIER 26 : avertissement doublon -->
                <?php if ($docDoublon) { ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Ce document semble déjà déposé : il ressemble à
                        <a href="voir_document.php?id=<?= (int) $docDoublon['id_document'] ?>" target="_blank">un document</a>
                        du rendez-vous du <?= $dateDoublon ?>.
                        Si c'est une erreur, vous pouvez supprimer le nouveau document ci-dessous.
                    </div>
                <?php } ?>

                <!-- METIER 25 : le medecin compare des photos du patient -->
                <?php if ($role === 'medecin') { ?>
                    <div class="mb-3 text-end">
                        <a href="comparer_photos.php?id_rdv=<?= $idRdv ?>" class="btn btn-carthage-outline">Comparer des photos du patient</a>
                    </div>
                <?php } ?>

                <!-- Liste des documents -->
                <div class="table-responsive mb-5">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Déposé par</th>
                                <th>Date</th>
                                <th>QR code</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($liste)) { ?>
                                <tr>
                                    <td colspan="4" class="text-center">Aucun document pour ce rendez-vous.</td>
                                </tr>
                            <?php } ?>

                            <?php foreach ($liste as $d) { ?>
                                <tr>
                                    <td><?= $noms[$d['type_document']] ?? htmlspecialchars($d['type_document'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?= htmlspecialchars($d['prenom'] . ' ' . $d['nom'], ENT_QUOTES, 'UTF-8') ?>
                                        <small class="text-muted">(<?= $d['role'] === 'medecin' ? 'médecin' : 'patient' ?>)</small>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($d['date_creation'])) ?></td>
                                    <!-- API QR code : scanner pour ouvrir le document (connexion necessaire) -->
                                    <td>
                                        <img src="<?= htmlspecialchars($ctrl->lienQr($d['id_document']), ENT_QUOTES, 'UTF-8') ?>"
                                            alt="QR code du document" width="90" height="90" loading="lazy">
                                    </td>
                                    <td class="text-end">
                                        <!-- Voir : passe par voir_document.php (le fichier n'est pas accessible directement) -->
                                        <a href="voir_document.php?id=<?= $d['id_document'] ?>" target="_blank" class="btn btn-sm btn-carthage-outline">Voir</a>

                                        <!-- Modifier / Supprimer : seulement pour celui qui a depose le document -->
                                        <?php if ((int) $d['id_utilisateur'] === $idUser) { ?>
                                            <a href="update_document.php?id=<?= $d['id_document'] ?>" class="btn btn-sm btn-carthage-outline">Modifier</a>
                                            <form action="" method="post" class="d-inline"
                                                onsubmit="return confirm('Supprimer ce document ?')">
                                                <input type="hidden" name="id_supprimer" value="<?= $d['id_document'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                            </form>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Formulaire de depot -->
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h4 class="mb-3">Déposer un document</h4>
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