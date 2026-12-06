
<?php
$pageTitle = "Dossier médical du patient";
$currentPage = "rdv_medecin";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/rendez_vousC.php';
require_once '../../Controllers/back/dossierC.php';
require_once '../../Controllers/back/maladieC.php';
require_once '../../Models/dossier.php';
require_once '../../Models/maladie.php';


// 1) Seul un médecin connecté peut accéder à cette page
if (($_SESSION['role'] ?? '') !== 'medecin') {
    header('Location: ./login.php');
    exit;
}

// 2) Récupérer l'id du rendez-vous
$idRdv = (int) ($_GET['id_rdv'] ?? 0);

if ($idRdv <= 0) {
    header('Location: rdv_medecin.php');
    exit;
}

// 3) Initialiser le Controller des rendez-vous
$ctrlRdv = new rendez_vousC();

// 4) Récupérer l'id_medecin du médecin connecté
$idMedecin = $ctrlRdv->idMedecinParUtilisateur(
    (int) $_SESSION['id_utilisateur']
);

if ($idMedecin === 0) {
    header('Location: ./index.php');
    exit;
}

// 5) Vérifier que le rendez-vous appartient à ce médecin
// et que son statut est confirmé ou terminé
$idPatient = $ctrlRdv->patientAutorise($idRdv, $idMedecin);

if ($idPatient === 0) {
    http_response_code(403);
    exit("Accès refusé : ce rendez-vous n'est pas autorisé.");
}

// 6) Récupérer le dossier médical du patient
$ctrlDossier = new dossierC();
$dossier = $ctrlDossier->affDossier($idPatient);
// Initialiser le Controller des maladies
$ctrlMaladie = new maladieC();
// 6 bis) Modifier le dossier médical
$msgDossier = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_dossier']) && $dossier) {

    $poids = trim($_POST['poids'] ?? '');
    $taille = trim($_POST['taille'] ?? '');
    $tension = trim($_POST['tension_arterielle'] ?? '');
    $glycelie = trim($_POST['glycelie'] ?? '');
    $frequence = trim($_POST['frequence_cardiaque'] ?? '');

    // Vérifier le poids et la taille
    if (
        ($poids !== '' && (!is_numeric($poids) || (float)$poids <= 0)) ||
        ($taille !== '' && (!is_numeric($taille) || (float)$taille <= 0))
    ) {
        $msgDossier = "Veuillez vérifier le poids et la taille.";

    // Vérifier la tension artérielle
    } elseif (
        $tension !== '' &&
        !preg_match('/^\d{1,3}\s*\/\s*\d{1,3}$/', $tension)
    ) {
        $msgDossier = "La tension artérielle doit respecter le format 12/8.";

    // Vérifier la glycémie
    } elseif (
        $glycelie !== '' &&
        (!is_numeric($glycelie) || (float)$glycelie <= 0)
    ) {
        $msgDossier = "La glycémie doit être un nombre positif.";

    // Vérifier la fréquence cardiaque
    } elseif (
        $frequence !== '' &&
        (!ctype_digit($frequence) || (int)$frequence <= 0)
    ) {
        $msgDossier = "La fréquence cardiaque doit être un entier positif.";

    } else {

        $nouveauDossier = new dossier(
            (int) $idPatient,
            $dossier['date_creation'],
            trim($_POST['antecedent_medicaux'] ?? '') ?: null,
            trim($_POST['allergies'] ?? '') ?: null,
            trim($_POST['groupe_sanguin'] ?? '') ?: null,
            trim($_POST['vaccins'] ?? '') ?: null,
            $poids !== '' ? (float) $poids : null,
            $taille !== '' ? (float) $taille : null,
            $tension ?: null,
            $glycelie !== '' ? (float) $glycelie : null,
            $frequence !== '' ? (int) $frequence : null
        );

        $ctrlDossier->updateDossier(
            (int) $dossier['id_dossier'],
            $nouveauDossier
        );

        header('Location: informations_patient.php?id_rdv=' . $idRdv . '&msg=dossier_ok');
        exit;
    }
}

// 6 bis) Traitement des actions sur les maladies
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $dossier) {

    $actionMaladie = $_POST['action_maladie'] ?? '';

    // Ajouter une maladie
    if ($actionMaladie === 'ajouter') {

        $nom = trim($_POST['nom_maladie'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = trim($_POST['date_diagnostic'] ?? '');
        $statut = mb_strtolower(trim($_POST['statut'] ?? ''), 'UTF-8');

        if ($nom === '') {
            $erreurMaladie = "Le nom de la maladie est obligatoire.";
        } elseif (!in_array($statut, ['en cours', 'guérie', 'chronique'], true)) {
            $erreurMaladie = "Statut invalide.";
        } else {
            $m = new maladie(
                (int) $dossier['id_dossier'],
                $nom,
                $description !== '' ? $description : null,
                $date !== '' ? $date : null,
                $statut
            );

            $ctrlMaladie->addMaladie($m);

            header('Location: informations_patient.php?id_rdv=' . $idRdv . '&maladie=ajoute');
            exit;
        }
    }

    // Modifier une maladie
    elseif ($actionMaladie === 'modifier') {

        $idMaladie = (int) ($_POST['id_maladie'] ?? 0);
        $nom = trim($_POST['nom_maladie'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = trim($_POST['date_diagnostic'] ?? '');
        $statut = mb_strtolower(trim($_POST['statut'] ?? ''), 'UTF-8');

        if ($idMaladie <= 0 || $nom === '') {
            $erreurMaladie = "Identifiant ou nom de maladie invalide.";
        } elseif (!in_array($statut, ['en cours', 'guérie', 'chronique'], true)) {
            $erreurMaladie = "Statut invalide.";
        } else {
            $m = new maladie(
                (int) $dossier['id_dossier'],
                $nom,
                $description !== '' ? $description : null,
                $date !== '' ? $date : null,
                $statut
            );

            $ctrlMaladie->updateMaladie(
                $idMaladie,
                (int) $dossier['id_dossier'],
                $m
            );

            header('Location: informations_patient.php?id_rdv=' . $idRdv . '&maladie=modifiee');
            exit;
        }
    }

    // Supprimer une maladie
    elseif ($actionMaladie === 'supprimer') {

        $idMaladie = (int) ($_POST['id_maladie'] ?? 0);

        if ($idMaladie > 0) {
            $ctrlMaladie->removeMaladie(
                $idMaladie,
                (int) $dossier['id_dossier']
            );

            header('Location: informations_patient.php?id_rdv=' . $idRdv . '&maladie=supprimee');
            exit;
        } else {
            $erreurMaladie = "Identifiant de maladie invalide.";
        }
    }
}

// 7) Récupérer les maladies de ce dossier
$listeMaladies = [];

if ($dossier) {
    $listeMaladies = $ctrlMaladie->affMaladie(
        (int) $dossier['id_dossier']
    );
}
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">

    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <div class="container section">

            <h2 style="padding-top: 100px;">Dossier médical du patient</h2>

<?php if (($_GET['msg'] ?? '') === 'dossier_ok' && $msgDossier === '') { ?>
    <div class="alert alert-success">
        Le dossier médical a été modifié avec succès.
    </div>
<?php } ?>

<?php if ($msgDossier !== '') { ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($msgDossier) ?>
    </div>
<?php } ?>

            <?php if (!$dossier) { ?>

                <div class="alert alert-warning">
                    Aucun dossier médical n'a été trouvé pour ce patient.
                </div>

            <?php } else { ?>

                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="mb-0">Informations médicales</h4>
                    </div>

                    <div class="card-body">

<hr>

<button class="btn btn-outline-success mb-3"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#formModifierDossier">
    <i class="bi bi-pencil-square"></i>
    Modifier le dossier
</button>

<div class="collapse" id="formModifierDossier">

    <form method="POST" action="">

        <div class="mb-3">
            <label class="form-label">Antécédents médicaux</label>
            <textarea name="antecedent_medicaux" class="form-control"><?= htmlspecialchars($dossier['antecedent_medicaux'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Allergies</label>
            <textarea name="allergies" class="form-control"><?= htmlspecialchars($dossier['allergies'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Groupe sanguin</label>
            <select name="groupe_sanguin" class="form-select">
                <option value="">Non renseigné</option>
                <?php
                $groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                foreach ($groupes as $g) {
                ?>
                    <option value="<?= $g ?>"
                        <?= ($dossier['groupe_sanguin'] ?? '') === $g ? 'selected' : '' ?>>
                        <?= $g ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Vaccins</label>
            <textarea name="vaccins" class="form-control"><?= htmlspecialchars($dossier['vaccins'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Poids (kg)</label>
            <input type="number" step="0.01" name="poids"
                   class="form-control"
                   value="<?= htmlspecialchars((string)($dossier['poids'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Taille (cm)</label>
            <input type="number" step="0.01" name="taille"
                   class="form-control"
                   value="<?= htmlspecialchars((string)($dossier['taille'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tension artérielle</label>
            <input type="text" name="tension_arterielle"
                   class="form-control"
                   value="<?= htmlspecialchars($dossier['tension_arterielle'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Glycémie</label>
            <input type="number" step="0.01" name="glycelie"
                   class="form-control"
                   value="<?= htmlspecialchars((string)($dossier['glycelie'] ?? '')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Fréquence cardiaque</label>
            <input type="number" step="1" name="frequence_cardiaque"
                   class="form-control"
                   value="<?= htmlspecialchars((string)($dossier['frequence_cardiaque'] ?? '')) ?>">
        </div>

        <button type="submit" name="modifier_dossier"
                class="btn btn-success">
            Enregistrer les modifications
        </button>

    </form>

</div>


                        <p><strong>Antécédents médicaux :</strong>
                            <?= htmlspecialchars($dossier['antecedent_medicaux'] ?? 'Non renseigné') ?>
                        </p>

                        <p><strong>Allergies :</strong>
                            <?= htmlspecialchars($dossier['allergies'] ?? 'Non renseigné') ?>
                        </p>

                        <p><strong>Groupe sanguin :</strong>
                            <?= htmlspecialchars($dossier['groupe_sanguin'] ?? 'Non renseigné') ?>
                        </p>

                        <p><strong>Vaccins :</strong>
                            <?= htmlspecialchars($dossier['vaccins'] ?? 'Non renseigné') ?>
                        </p>

                        <p><strong>Poids :</strong>
                            <?= htmlspecialchars((string) ($dossier['poids'] ?? 'Non renseigné')) ?>
                        </p>

                        <p><strong>Taille :</strong>
                            <?= htmlspecialchars((string) ($dossier['taille'] ?? 'Non renseigné')) ?>
                        </p>

                        <p><strong>Tension artérielle :</strong>
                            <?= htmlspecialchars($dossier['tension_arterielle'] ?? 'Non renseigné') ?>
                        </p>

                        <p><strong>Glycémie :</strong>
                            <?= htmlspecialchars((string) ($dossier['glycelie'] ?? 'Non renseigné')) ?>
                        </p>

                        <p><strong>Fréquence cardiaque :</strong>
                            <?= htmlspecialchars((string) ($dossier['frequence_cardiaque'] ?? 'Non renseigné')) ?>
                        </p>

                    </div>
                </div>

                <div class="card mb-4">

                   <div class="card-header d-flex justify-content-between align-items-center">

    <h4 class="mb-0">Maladies du patient</h4>

    <button type="button" class="btn btn-success btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#ajouterMaladie">
                            <i class="bi bi-plus-circle"></i>
                            Ajouter une maladie
                            </button>

                </div>

                    <div class="card-body">

                        <?php if (empty($listeMaladies)) { ?>

                            <p>Aucune maladie déclarée.</p>

                        <?php } else { ?>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">

                                    <thead>
                                        <tr>
                                            <th>Maladie</th>
                                            <th>Description</th>
                                            <th>Date diagnostic</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                  <tbody>

    <?php foreach ($listeMaladies as $m) { ?>
        <tr>
            <td>
                <?= htmlspecialchars($m['nom_maladie']) ?>
            </td>

            <td>
                <?= htmlspecialchars($m['description'] ?? '—') ?>
            </td>

            <td>
                <?= htmlspecialchars($m['date_diagnostic'] ?? '—') ?>
            </td>

            <td>
                <?= htmlspecialchars($m['statut']) ?>
            </td>

            <td>
                <!-- Bouton Modifier -->
                <button type="button" class="btn btn-outline-primary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modifierMaladie<?= (int) $m['id_maladie'] ?>"
                    title="Modifier">
                    <i class="bi bi-pencil-square"></i>
                </button>

                <!-- Bouton Supprimer -->
                <button type="button" class="btn btn-outline-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#supprimerMaladie<?= (int) $m['id_maladie'] ?>"
                    title="Supprimer">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    <?php } ?>

</tbody>
<?php foreach ($listeMaladies as $m) { ?>

    <!-- Modal Modifier une maladie -->
    <div class="modal fade" id="modifierMaladie<?= (int)$m['id_maladie'] ?>"
         tabindex="-1" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="">

                    <div class="modal-header">
                        <h5 class="modal-title">Modifier la maladie</h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" name="action_maladie" value="modifier">
                        <input type="hidden" name="id_maladie"
                            value="<?= (int)$m['id_maladie'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nom de la maladie</label>
                            <input type="text" name="nom_maladie"
                                class="form-control"
                                value="<?= htmlspecialchars($m['nom_maladie']) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"><?= htmlspecialchars($m['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date diagnostic</label>
                            <input type="date" name="date_diagnostic"
                                class="form-control"
                                value="<?= htmlspecialchars($m['date_diagnostic'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select" required>
                                <option value="en cours" <?= $m['statut'] === 'en cours' ? 'selected' : '' ?>>En cours</option>
                                <option value="guérie" <?= $m['statut'] === 'guérie' ? 'selected' : '' ?>>Guérie</option>
                                <option value="chronique" <?= $m['statut'] === 'chronique' ? 'selected' : '' ?>>Chronique</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Annuler</button>

                        <button type="submit" class="btn btn-primary">
                            Enregistrer
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<?php } ?>

<?php foreach ($listeMaladies as $m) { ?>

    <div class="modal fade"
         id="supprimerMaladie<?= (int)$m['id_maladie'] ?>"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="">

                    <div class="modal-header">
                        <h5 class="modal-title">Supprimer la maladie</h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden"
                            name="action_maladie"
                            value="supprimer">

                        <input type="hidden"
                            name="id_maladie"
                            value="<?= (int)$m['id_maladie'] ?>">

                        <p>
                            Voulez-vous vraiment supprimer la maladie
                            <strong>
                                <?= htmlspecialchars($m['nom_maladie']) ?>
                            </strong> ?
                        </p>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn btn-danger">
                            Supprimer
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

<?php } ?>

<!-- Modal Ajouter une maladie -->
<div class="modal fade" id="ajouterMaladie"
     tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="">

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une maladie</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="action_maladie" value="ajouter">

                    <div class="mb-3">
                        <label class="form-label">Nom de la maladie</label>
                        <input type="text" name="nom_maladie"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                            class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date diagnostic</label>
                        <input type="date" name="date_diagnostic"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select" required>
                            <option value="">Choisir un statut</option>
                            <option value="en cours">En cours</option>
                            <option value="guérie">Guérie</option>
                            <option value="chronique">Chronique</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Annuler</button>

                    <button type="submit" class="btn btn-success">
                        Ajouter
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</table>
</div>

<?php } ?>

</div>
</div>

<?php } ?>

<a href="rdv_medecin.php" class="btn btn-secondary">
    Retour aux rendez-vous
</a>

        </div>

    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

</body>
</html>
