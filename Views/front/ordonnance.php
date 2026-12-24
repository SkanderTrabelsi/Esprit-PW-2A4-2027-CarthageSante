<?php
$pageTitle = "Ordonnances";
$currentPage = "rdv_medecin";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/front/ordonnanceC.php';
require_once '../../Controllers/front/securiteOrdonnanceC.php';   // METIER : verification allergies / interactions
// 1) seul un medecin connecte peut voir cette page
if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}

$rdvCtrl = new rendez_vousC();
$ordCtrl = new ordonnanceC();

// 2) retrouver le medecin et le rdv (id dans l'URL : ordonnance.php?id_rdv=5)
$idMedecin = $rdvCtrl->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']);
$idRdv = (int) ($_GET['id_rdv'] ?? 0);
$rdv = $rdvCtrl->affRdv($idRdv);

// 3) securite : le rdv doit etre a ce medecin ET "termine"
if ($idMedecin === 0 || !$rdv || (int) $rdv['id_medecin'] !== $idMedecin || $rdv['statut'] !== 'termine') {
    header('Location: rdv_medecin.php?msg=impossible');
    exit;
}
$entete = $rdvCtrl->entetePrescription($idRdv);   // infos medecin + patient pour le modele d'ordonnance

// 4) SUPPRIMER une ordonnance (petit formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $ord = $ordCtrl->affOrdonnance((int) ($_POST['id_ordonnance'] ?? 0));
    // securite : l'ordonnance doit appartenir a CE rdv
    if ($ord && (int) $ord['id_rendez_vous'] === $idRdv) {
        $ordCtrl->removeOrdonnance((int) $ord['id_ordonnance']);
    }
    header('Location: ordonnance.php?id_rdv=' . $idRdv . '&msg=supprimee');
    exit;
}

// 5) modification ? (ordonnance.php?id_rdv=5&id=3) -> sinon on est en creation
$ordEdit = false;
$idEdit = (int) ($_GET['id'] ?? 0);
if ($idEdit > 0) {
    $ordEdit = $ordCtrl->affOrdonnance($idEdit);
    if ($ordEdit && (int) $ordEdit['id_rendez_vous'] !== $idRdv) {
        $ordEdit = false;   // ordonnance d'un autre rdv : on refuse
    }
}

// 6) valeurs a afficher dans le formulaire
if ($ordEdit) {
    $valeurs = [                                  // modification : valeurs de la base
        'diagnostic' => $ordEdit['diagnostic'] ?? '',
        'contenu' => $ordEdit['contenu'],
        'bilan_demande' => $ordEdit['bilan_demande'] ?? ''
    ];
} else {
    $valeurs = ['diagnostic' => '', 'contenu' => '', 'bilan_demande' => ''];   // creation
}
$erreurs = [];
$alertes = [];   // alertes de securite (remplies si le formulaire est envoye)
$secu = new securiteOrdonnanceC();
// 7) formulaire ENREGISTRER envoye (creation ou modification)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['supprimer'])) {
    $valeurs = array_merge($valeurs, $_POST);              // on garde ce qui a ete saisi
    $erreurs = $ordCtrl->controleSaisie($_POST);           // controle de saisie

    // SECURITE : allergies / interactions. Une alerte bloquante refuse l'enregistrement sauf si le medecin coche "Je confirme"
    $secuBloque = false;
    if (empty($erreurs)) {
        $alertes = $secu->verifier($idRdv, $_POST['contenu']);
        $secuBloque = $secu->aBloquante($alertes) && ($_POST['forcer'] ?? '') !== '1';
    }

    if (empty($erreurs) && !$secuBloque) {
        // alerte bloquante ignoree volontairement par le medecin : on la note dans le journal (METIER 13)
        if ($secu->aBloquante($alertes)) {
            $rdvCtrl->journaliser($rdv, null, 'alerte_ordonnance', 'medecin', 'Ordonnance enregistree malgre une alerte de securite');
        }
        $objet = $ordCtrl->postVersOrdonnance($idRdv, $_POST);
        if ($ordEdit) {
            $ordCtrl->updateOrdonnance((int) $ordEdit['id_ordonnance'], $objet);   // UPDATE
            $msgCode = 'modifiee';
        } elseif (!empty($ordCtrl->listeParRdv($idRdv))) {
            // une seule ordonnance par rendez-vous : on refuse la 2e
            header('Location: ordonnance.php?id_rdv=' . $idRdv . '&msg=deja');
            exit;
        } else {
            $ordCtrl->addOrdonnance($objet);                                       // INSERT
            $msgCode = 'ajoutee';
        }
        header('Location: ordonnance.php?id_rdv=' . $idRdv . '&msg=' . $msgCode);
        exit;
    }
}

// 8) READ : les ordonnances de ce rdv + messages
$liste = $ordCtrl->listeParRdv($idRdv);
$messages = [
    'ajoutee' => 'Ordonnance enregistrée.',
    'modifiee' => 'Ordonnance modifiée.',
    'deja' => 'Une seule ordonnance par consultation : modifiez celle qui existe.',
    'supprimee' => 'Ordonnance supprimée.'
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';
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
                            <h1 class="heading-title">Ordonnances</h1>
                            <p class="mb-0">Rendez-vous du <?= date('d/m/Y à H:i', strtotime($rdv['date_rendez_vous'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="rdv_medecin.php">Rendez-vous patients</a></li>
                        <li class="current">Ordonnances</li>
                    </ol>
                </div>
            </nav>
        </div>

        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <!-- Message de confirmation -->
                        <?php if ($msg !== '') { ?>
                            <div class="alert alert-info"><?= $msg ?></div>
                        <?php } ?>

                        <!-- ===== READ : ordonnances deja redigees pour ce rdv ===== -->
                        <h4 class="mb-3">Ordonnances de ce rendez-vous</h4>
                        <?php if (empty($liste)) { ?>
                            <p class="text-muted">Aucune ordonnance pour le moment.</p>
                        <?php } ?>

                                               <?php foreach ($liste as $o) { ?>
                            <?php require './includes/modele_ordonnance.php'; ?>

                            <div class="mb-4 no-print">
                                <a href="ordonnance.php?id_rdv=<?= $idRdv ?>&id=<?= $o['id_ordonnance'] ?>" class="btn btn-sm btn-carthage-outline">Modifier</a>
                                <form action="" method="post" class="d-inline"
                                    onsubmit="return confirm('Supprimer cette ordonnance ?')">
                                    <input type="hidden" name="supprimer" value="1">
                                    <input type="hidden" name="id_ordonnance" value="<?= $o['id_ordonnance'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </div>
                        <?php } ?>
                        <?php if ($ordEdit || empty($liste)) { ?>
                        <hr class="my-4">

                        <!-- ===== CREATE / UPDATE : le formulaire ===== -->
                        <h4 class="mb-3"><?= $ordEdit ? 'Modifier l\'ordonnance' : 'Nouvelle ordonnance' ?></h4>

                        <!-- Erreurs du controle de saisie PHP -->
                        <?php if (!empty($erreurs)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($erreurs as $e) { ?>
                                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                                 <form action="" method="post" id="formOrdonnance" data-rdv="<?= $idRdv ?>" novalidate>

                                                            <div class="mb-3">
                                <label for="diagnostic" class="form-label">Diagnostic</label>

                                <!-- API NLM ICD-10 : recherche d'un diagnostic (le resultat s'ajoute dans le champ ci-dessous) -->
                                <input type="text" id="recherche_cim" class="form-control mb-1" autocomplete="off"
                                    placeholder="Rechercher un diagnostic (ex : tuberc, diabetes...)">
                                <div id="suggestions_cim" class="list-group mb-2"></div>

                                <textarea name="diagnostic" id="diagnostic" rows="3"
                                    class="form-control"><?= htmlspecialchars($valeurs['diagnostic'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="contenu" class="form-label">Contenu de l'ordonnance (médicaments, posologie)</label>
                                <textarea name="contenu" id="contenu" rows="5"
                                    class="form-control"><?= htmlspecialchars($valeurs['contenu'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="bilan_demande" class="form-label">Bilan demandé (facultatif)</label>
                                <textarea name="bilan_demande" id="bilan_demande" rows="2"
                                    class="form-control"><?= htmlspecialchars($valeurs['bilan_demande'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                                                        </div>

                            <!-- SECURITE : alertes allergies / interactions (mises a jour en direct par ordonnance_securite.js) -->
                            <div id="alertes_secu" class="mb-3"><?= !empty($alertes) ? $secu->html($alertes) : '' ?></div>

                            
                            <button type="submit" class="btn btn-carthage"><?= $ordEdit ? 'Enregistrer' : 'Créer l\'ordonnance' ?></button>
                            <?php if ($ordEdit) { ?>
                                <a href="ordonnance.php?id_rdv=<?= $idRdv ?>" class="btn btn-carthage-outline">Annuler</a>
                            <?php } ?>
                            <a href="rdv_medecin.php" class="btn btn-carthage-outline">Retour</a>
                        </form>
                     <?php } ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/ordonnance.js"></script>
    <script src="../assets/js/cim10.js"></script>
    <script src="../assets/js/dictee.js"></script>
    <script src="../assets/js/ordonnance_securite.js"></script>
</body>

</html>