<?php
$pageTitle = "Liste des utilisateurs";
$currentPage = "liste_user";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';
require_once '../../Models/dossier.php';
require_once '../../Models/maladie.php';
require_once '../../Controllers/back/dossierC.php';
require_once '../../Controllers/back/maladieC.php';


// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
} 

$id = (int) ($_GET['id'] ?? 0);
//importation donne du compte
$utilisateurCtrl = new utilisateurC();
$user = $utilisateurCtrl->affUtilisateur($id);

// Récupération du dossier médical du patient
$dossier = null;

if ($user['role'] === 'patient') {
    $dossierCtrl = new dossierC();
    $dossier = $dossierCtrl->affDossier($id);  //njibou dossier mta3 user selon id
}
$listeMaladies = [];

if (!empty($dossier)) {
    $maladieCtrl = new maladieC();
    $listeMaladies = $maladieCtrl->affMaladie(
        (int) $dossier['id_dossier']
    );
}

//importation doonne pro
if ($user['role'] === 'medecin') {
    require_once '../../Controllers/front/medecinC.php';
    $medecinCtrl = new medecinC();
    $pro = $medecinCtrl->affMedecin($id);
}else if ($user['role'] === 'pharmacie') {
    require_once '../../Controllers/front/pharmacieC.php';
    $pharmacieCtrl = new pharmacieC();
    $pro = $pharmacieCtrl->affPharmacie($id);
}else if($user['role'] === 'admin'){
    require_once '../../Controllers/back/adminC.php';
    $adminCtrl = new adminC();
    $pro = $adminCtrl->affAdmin($id);
}

$erreurs = [];
$succes = isset($_GET['ok']) ? "Le compte a été mis à jour." : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // Mise à jour des informations communes
    $erreurs = $utilisateurCtrl->updateUtilisateur($id, $_POST, $_FILES);

    if (empty($erreurs)) {

        // Médecin
        if ($user['role'] === 'medecin') {

            $erreurs = $medecinCtrl->updateMedecin(
                $pro['id_medecin'],
                $_POST
            );

        // Pharmacie
        } elseif ($user['role'] === 'pharmacie') {

            $erreurs = $pharmacieCtrl->updatePharmacie(
                $pro['id_pharmacie'],
                $_POST
            );

        // Administrateur
        } elseif ($user['role'] === 'admin') {

            $niv = trim($_POST['niv'] ?? '');

            if ($niv !== 'super' && $niv !== 'moderateur') {
                $erreurs[] = "Veuillez choisir un niveau d'accès.";
            } else {
                $adminCtrl->updateAdmin(
                    $pro['id_admin'],
                    new admin($id, $niv)
                );
            }

        // Patient : mise à jour du dossier médical
        } elseif ($user['role'] === 'patient') {

            if (empty($dossier)) {

                $erreurs[] = "Aucun dossier médical trouvé.";

            } else {

                $antecedents = trim($_POST['antecedent_medicaux'] ?? '');//valeur eli user b3athha ki 3mal submit
                $allergies = trim($_POST['allergies'] ?? '');
                $groupe = trim($_POST['groupe_sanguin'] ?? '');
                $vaccins = trim($_POST['vaccins'] ?? '');
                $poids = trim($_POST['poids'] ?? '');
                $taille = trim($_POST['taille'] ?? '');
                $tension = trim($_POST['tension_arterielle'] ?? '');
                $glycelie = trim($_POST['glycelie'] ?? '');
                $frequence = trim($_POST['frequence_cardiaque'] ?? '');

                // Vérification des nombres
                if ($poids !== '' && !is_numeric($poids)) {
                    $erreurs[] = "Le poids doit être un nombre.";
                }

                if ($taille !== '' && !is_numeric($taille)) {
                    $erreurs[] = "La taille doit être un nombre.";
                }

                if ($glycelie !== '' && !is_numeric($glycelie)) {
                    $erreurs[] = "La glycémie doit être un nombre.";
                }

                if ($frequence !== '' &&
                    filter_var($frequence, FILTER_VALIDATE_INT) === false) {
                    $erreurs[] = "La fréquence cardiaque doit être un entier.";
                }

                $groupesAutorises = [
                    '', 'A+', 'A-', 'B+', 'B-',
                    'AB+', 'AB-', 'O+', 'O-'
                ];

                if (!in_array($groupe, $groupesAutorises, true)) {
                    $erreurs[] = "Groupe sanguin invalide.";
                }


// Vérification des maladies
if (isset($_POST['maladies']) && is_array($_POST['maladies'])) {

    $idsAutorises = array_column($listeMaladies, 'id_maladie');

    foreach ($_POST['maladies'] as $idMaladie => $donnees) {

        if (!in_array((int)$idMaladie, $idsAutorises)) {
            $erreurs[] = "Maladie invalide.";
            continue;
        }

        $nom = trim($donnees['nom_maladie'] ?? '');
        $statut = trim($donnees['statut'] ?? '');

        if ($nom === '') {
            $erreurs[] = "Le nom de la maladie est obligatoire.";
        }

        if (!in_array($statut, ['en cours', 'guérie', 'chronique'], true)) {
            $erreurs[] = "Statut de maladie invalide.";
        }
    }
}

                // Validation de la nouvelle maladie
if (isset($_POST['nouvelle_maladie'])) {

    $nouvelle = $_POST['nouvelle_maladie'];

    $nomNouveau = trim($nouvelle['nom_maladie'] ?? '');
    $descriptionNouvelle = trim($nouvelle['description'] ?? '');
    $dateNouvelle = trim($nouvelle['date_diagnostic'] ?? '');
    $statutNouveau = trim($nouvelle['statut'] ?? '');

    // Vérifier si l'admin a commencé à remplir le formulaire
    if (
        $nomNouveau !== '' ||
        $descriptionNouvelle !== '' ||
        $dateNouvelle !== '' ||
        $statutNouveau !== ''
    ) {
        if ($nomNouveau === '') {
            $erreurs[] = "Le nom de la nouvelle maladie est obligatoire.";
        }

        if (!in_array($statutNouveau, ['en cours', 'guérie', 'chronique'], true)) {
            $erreurs[] = "Statut de la nouvelle maladie invalide.";
        }
    }
}
                // Enregistrement du dossier      hajet jdid li da5alhom user
                if (empty($erreurs)) {

                    $d = new dossier(
                        (int) $id,
                        $dossier['date_creation'],
                        $antecedents !== '' ? $antecedents : null,
                        $allergies !== '' ? $allergies : null,
                        $groupe !== '' ? $groupe : null,
                        $vaccins !== '' ? $vaccins : null,
                        $poids !== '' ? (float) $poids : null,
                        $taille !== '' ? (float) $taille : null,
                        $tension !== '' ? $tension : null,
                        $glycelie !== '' ? (float) $glycelie : null,
                        $frequence !== '' ? (int) $frequence : null
                    );

                    $dossierCtrl->updateDossier(
                        (int) $dossier['id_dossier'],
                        $d
                    );
                    // Enregistrement des maladies
if (isset($_POST['maladies']) && is_array($_POST['maladies'])) {

    foreach ($_POST['maladies'] as $idMaladie => $donnees) {

        $nom = trim($donnees['nom_maladie'] ?? '');
        $description = trim($donnees['description'] ?? '');
        $date = trim($donnees['date_diagnostic'] ?? '');
        $statut = trim($donnees['statut'] ?? '');

        $m = new maladie(
            (int) $dossier['id_dossier'],
            $nom,
            $description !== '' ? $description : null,
            $date !== '' ? $date : null,
            $statut
        );

        $maladieCtrl->updateMaladie(
            (int) $idMaladie,
            (int) $dossier['id_dossier'],
            $m
        );
    }
}

// Enregistrement d'une nouvelle maladie
if (
    isset($_POST['nouvelle_maladie']) &&
    trim($_POST['nouvelle_maladie']['nom_maladie'] ?? '') !== ''
) {
    $nouvelle = $_POST['nouvelle_maladie'];

    $nom = trim($nouvelle['nom_maladie']);
    $description = trim($nouvelle['description'] ?? '');
    $date = trim($nouvelle['date_diagnostic'] ?? '');
    $statut = trim($nouvelle['statut'] ?? '');

    $m = new maladie(
        (int) $dossier['id_dossier'],
        $nom,
        $description !== '' ? $description : null,
        $date !== '' ? $date : null,
        $statut
    );

    $maladieCtrl->addMaladie($m);
}
                }
            }
        }
    }

    // Redirection après enregistrement
    if (empty($erreurs)) {
        header("Location: modif_user.php?id=" . $id . "&ok=1");
        exit;
    }
}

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
                                <h1 class="mb-0 fs-3">Modifier Un utilisateur</h1>
                            </div>
                            <div class="col-sm-6">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Modifier un utilisateur</li>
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
                        <!--begin::Row-->
                        <div class="row">
                            <div class="col-12">
                                <!--begin::Card-->
                                <div class="card mb-4">
                                <!-- messages err et susc -->
                                    <!-- msg err -->
                                        <?php if (!empty($erreurs)): ?>
                                            <div class="alert alert-danger mb-4" role="alert">
                                                <ul class="mb-0">
                                                    <?php foreach ($erreurs as $err): ?>
                                                        <li><?= htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8') ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    <!-- msg suces --> 
                                        <?php if (!empty($succes)): ?>
                                            <div class="alert alert-success mb-4" role="alert">
                                                <?= htmlspecialchars((string) $succes, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                <form action="" method="post" id="formu" enctype="multipart/form-data">
                                    <!-- champs en commun pour tous les utilisateurs -->
                                        <label class="visually-hidden" for="registerName">Nom</label>Nom
                                        <span class="err "></span>
                                        <div class="input-group mb-3">
                                            <input id="registerName" name="nom" type="text" class="form-control" placeholder="Nom" 
                                                value="<?= htmlspecialchars($user['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" 
                                            />
                                            <div class="input-group-text">
                                                <span class="bi bi-person"></span>
                                            </div>
                                        </div>
                                        <label class="visually-hidden" for="registerPreNom">Prenom</label>Prenom
                                        <span class="err "></span>
                                        <div class="input-group mb-3">
                                            <input id="registerPreNom" name="prenom" type="text" class="form-control" placeholder="Prenom" 
                                                    value="<?= htmlspecialchars($user['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            />
                                            <div class="input-group-text">
                                                <span class="bi bi-person"></span>
                                            </div>
                                        </div>
                                        <label class="visually-hidden" for="registerEmail">Email</label>Email
                                        <span class="err "></span>
                                        <div class="input-group mb-3">
                                            <input id="registerEmail" name="email" type="text" class="form-control" placeholder="Email" 
                                                    value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            />
                                            <div class="input-group-text">
                                                <span class="bi bi-envelope"></span>
                                            </div>
                                        </div>
                                        <label class="visually-hidden" for="registerTelephone">Telephone</label>Telephone
                                        <span class="err "></span>
                                        <div class="input-group mb-3">
                                            <input id="registerTelephone" name="telephone" type="text" class="form-control" placeholder="Votre numero de telephone" 
                                                    value="<?= htmlspecialchars($user['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            />
                                            <div class="input-group-text">
                                                <span class="bi bi-phone"></span>
                                            </div>
                                        </div>
                                      
<?php if ($user['role'] === 'patient') { ?>

    <hr class="my-4">

    <h4 class="mb-3">
        <i class="bi bi-heart-pulse me-2"></i>
        Dossier médical du patient
    </h4>

    <?php if (!empty($dossier)) { ?>

        <!-- Date de création -->
        <div class="mb-3">
            <label class="form-label">Date de création</label>
            <input type="text" class="form-control"
                value="<?= htmlspecialchars($dossier['date_creation'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                readonly>
        </div>

        <!-- Antécédents médicaux -->
        <div class="mb-3">
            <label class="form-label">Antécédents médicaux</label>
            <textarea name="antecedent_medicaux" class="form-control" rows="3"><?= htmlspecialchars($dossier['antecedent_medicaux'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <!-- Allergies -->
        <div class="mb-3">
            <label class="form-label">Allergies</label>
            <textarea name="allergies" class="form-control" rows="3"><?= htmlspecialchars($dossier['allergies'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <!-- Groupe sanguin -->
        <div class="mb-3">
            <label class="form-label">Groupe sanguin</label>
            <select name="groupe_sanguin" class="form-select">
                <option value="">Choisir un groupe sanguin</option>
                <?php
                $groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                foreach ($groupes as $groupe) {
                ?>
                    <option value="<?= $groupe ?>"
                        <?= ($dossier['groupe_sanguin'] ?? '') === $groupe ? 'selected' : '' ?>>
                        <?= $groupe ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Vaccins -->
        <div class="mb-3">
            <label class="form-label">Vaccins</label>
            <textarea name="vaccins" class="form-control" rows="3"><?= htmlspecialchars($dossier['vaccins'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <!-- Poids -->
        <div class="mb-3">
            <label class="form-label">Poids (kg)</label>
            <input type="text" step="0.01" name="poids" class="form-control"
                value="<?= htmlspecialchars((string)($dossier['poids'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- Taille -->
        <div class="mb-3">
            <label class="form-label">Taille (cm)</label>
            <input type="text" step="0.01" name="taille" class="form-control"
                value="<?= htmlspecialchars((string)($dossier['taille'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- Tension artérielle -->
        <div class="mb-3">
            <label class="form-label">Tension artérielle</label>
            <input type="text" name="tension_arterielle" class="form-control"
                value="<?= htmlspecialchars($dossier['tension_arterielle'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- Glycémie -->
        <div class="mb-3">
            <label class="form-label">Glycémie</label>
            <input type="number" step="0.01" name="glycelie" class="form-control"
                value="<?= htmlspecialchars((string)($dossier['glycelie'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- Fréquence cardiaque -->
        <div class="mb-3">
            <label class="form-label">Fréquence cardiaque (bpm)</label>
            <input type="number" step="1" name="frequence_cardiaque" class="form-control"
                value="<?= htmlspecialchars((string)($dossier['frequence_cardiaque'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- Maladies du patient -->
<hr class="my-4">

<h4 class="mb-3">
    <i class="bi bi-clipboard2-pulse me-2"></i>
    Maladies du patient
</h4>

<?php if (!empty($listeMaladies)) { ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nom maladie</th>
                    <th>Description</th>
                    <th>Date diagnostic</th>
                    <th>Statut</th>
                </tr>
            </thead>

          
<tbody>
    <?php foreach ($listeMaladies as $m) { ?>
        <tr>
            <td>
                <input type="text"
                    name="maladies[<?= (int)$m['id_maladie'] ?>][nom_maladie]"
                    class="form-control"
                    value="<?= htmlspecialchars($m['nom_maladie'], ENT_QUOTES, 'UTF-8') ?>">
            </td>

            <td>
                <textarea
                    name="maladies[<?= (int)$m['id_maladie'] ?>][description]"
                    class="form-control"><?= htmlspecialchars($m['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </td>

            <td>
                <input type="date"
                    name="maladies[<?= (int)$m['id_maladie'] ?>][date_diagnostic]"
                    class="form-control"
                    value="<?= htmlspecialchars($m['date_diagnostic'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </td>

            <td>
                <select
                    name="maladies[<?= (int)$m['id_maladie'] ?>][statut]"
                    class="form-select">
                    <option value="en cours" <?= $m['statut'] === 'en cours' ? 'selected' : '' ?>>En cours</option>
                    <option value="guérie" <?= $m['statut'] === 'guérie' ? 'selected' : '' ?>>Guérie</option>
                    <option value="chronique" <?= $m['statut'] === 'chronique' ? 'selected' : '' ?>>Chronique</option>
                </select>
            </td>
        </tr>
    <?php } ?>
</tbody>

        </table>
    </div>

<?php } else { ?>

    <div class="alert alert-info">
        Aucune maladie enregistrée pour ce patient.
    </div>

<?php } ?>

<hr class="my-4">

<h5 class="mb-3">Ajouter une nouvelle maladie</h5>

<div class="mb-3">
    <label class="form-label">Nom maladie</label>
    <input type="text" name="nouvelle_maladie[nom_maladie]"
        class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="nouvelle_maladie[description]"
        class="form-control"></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Date diagnostic</label>
    <input type="date" name="nouvelle_maladie[date_diagnostic]"
        class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Statut</label>
    <select name="nouvelle_maladie[statut]" class="form-select">
        <option value="">Choisir un statut</option>
        <option value="en cours">En cours</option>
        <option value="guérie">Guérie</option>
        <option value="chronique">Chronique</option>
    </select>
</div>

    <?php } else { ?>

        <div class="alert alert-warning">
            Aucun dossier médical trouvé pour ce patient.
        </div>

    <?php } ?>

<?php } ?>

                                        <label class="visually-hidden" for="registerPhoto">photoDeProfil</label>photoDeProfil
                                        <span class="err "></span>
                                        <div class="input-group mb-3">
                                            <input id="registerPhoto" name="photo" type="file" class="form-control" placeholder="photo de profil" />
                                            <div class="input-group-text">
                                                <span class="bi bi-image"></span>
                                            </div>
                                            <div class="avatar-preview-box position-relative flex-shrink-0">
                                                <img src="../<?php echo($user['photo_profil_url']) ?>" alt="Photo de profil" class="avatar-preview-img rounded-circle">
                                            </div>
                                        </div>
                                    <!-- champs en commun pour medecin et pharmacie -->
                                        <?php if($user['role'] === 'medecin' || $user['role'] === 'pharmacie'){ ?>                                
                                            <div id="champsPro" >
                                                <h5>Champs pour comptes pro</h5>
                                                <label class="visually-hidden" for="registerNumPro">NumPro</label>NumPro
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerNumPro" name="num_pro" type="text" class="form-control" placeholder="N° professionnel" 
                                                        value="<?= htmlspecialchars($pro['num_ordre_medecin'] ?? $pro['num_autorisation'], ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-hash"></span></div>
                                                </div>

                                                <label class="visually-hidden" for="registerAdresse">Adresse</label>Adresse
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerAdresse" name="adresse" type="text" class="form-control" placeholder="Adresse" 
                                                        value="<?= htmlspecialchars($pro['adresse_cabinet'] ?? $pro['adresse'], ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-geo-alt"></span></div>
                                                </div>

                                                <label class="visually-hidden" for="registerVille">Ville</label>Ville
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerVille" name="ville" type="text" class="form-control" placeholder="Ville" 
                                                        value="<?= htmlspecialchars($pro['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-building"></span></div>
                                                </div>

                                                <label class="visually-hidden" for="registerHoraires">Horaires</label>Horaires
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerHoraires" name="<?= $user['role'] === 'medecin' ? 'horaires_travail' : 'horaires_ouverture' ?>"
                                                        type="text" class="form-control" placeholder="Horaires (ex : Lun-Ven 08h-18h)" 
                                                        value="<?= htmlspecialchars($pro['horaires_travail'] ?? $pro['horaires_ouverture'], ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-clock"></span></div>
                                                </div>

                                                <label class="visually-hidden" for="registerLatitude">Latitude</label>Latitude
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerLatitude" name="latitude" type="text" class="form-control" placeholder="Latitude (ex : 36.806389)" 
                                                        value="<?= htmlspecialchars($pro['latitude'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-compass"></span></div>
                                                </div>

                                                <label class="visually-hidden" for="registerLongitude">Longitude</label>Longitude
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerLongitude" name="longitude" type="text" class="form-control" placeholder="Longitude (ex : 10.181667)" 
                                                        value="<?= htmlspecialchars($pro['longitude'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-compass"></span></div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <!-- Medecin uniquement -->
                                        <?php if($user['role'] === 'medecin'){ ?>
                                            <div id="champsMedecin" >
                                                <label class="visually-hidden" for="registerSpecialite">Spécialité</label>Spécialité
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerSpecialite" name="specialite" type="text" class="form-control" placeholder="Generaliste" 
                                                            value="<?= htmlspecialchars($pro['specialite'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-heart-pulse"></span></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check mt-4">
                                                    <input type="checkbox" class="form-check-input" id="profil-teleconsultation"
                                                        name="teleconsultation_active" value="1"
                                                        <?= !empty($pro['teleconsultation_active']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="profil-teleconsultation">Téléconsultation</label>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <!-- Pharmacie uniquement -->
                                        <?php if($user['role'] === 'pharmacie'){ ?>
                                            <div id="champsPharmacie">
                                                <label class="visually-hidden" for="registerNomOfficine">Nom de l'officine</label>Nom de l'officine
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <input id="registerNomOfficine" name="nom_officine" type="text" class="form-control" placeholder="Nom de la pharmacie" 
                                                            value="<?= htmlspecialchars($pro['nom_officine'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    />
                                                    <div class="input-group-text"><span class="bi bi-shop"></span></div>
                                                </div>
                                            </div>
                                            <div >
                                                <span class="form-label d-block">Pharmacie de jour ou nuit</span>
                                                <input type="radio" class="form-check-input" id="profil-type_jour"
                                                    name="type_ouverture" value="jour"
                                                    <?= $pro['type_ouverture'] ==='jour' ? 'checked' : '' ?>
                                                >Jour
                                                <input type="radio" class="form-check-input" id="profil-type_nuit"
                                                    name="type_ouverture" value="nuit"
                                                    <?= $pro['type_ouverture'] === 'nuit' ? 'checked' : '' ?>
                                                >Nuit
                                                <div class="input-group mb-3">
                                                    <input type="checkbox" class="form-check-input" id="profil-est_de_garde"
                                                        name="est_de_garde" value="1"
                                                        <?= !empty($pro['est_de_garde']) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="profil-est_de_garde">Pharmacie de garde</label>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <!-- champs pour admin -->
                                        <?php if($user['role'] === 'admin'){ ?>
                                            <div id="champsAdmin" >
                                                <h5>Niveau acces de l'admin</h5>
                                                <label class="visually-hidden" for="registerNiv">niveau_acces</label>
                                                <span class="err "></span>
                                                <div class="input-group mb-3">
                                                    <select id="registerNiv" name="niv" class="form-select">
                                                        <option value="">Choisir un niveau d'acces</option>
                                                        <option value="super" <?php if (($pro["niveau_acces"] ?? "") == "super") echo "selected"; ?>>Super moderateur</option>
                                                        <option value="moderateur" <?php if (($pro["niveau_acces"] ?? "") == "moderateur") echo "selected"; ?>>Moderateur</option>
                                                    </select>
                                                    <div class="input-group-text">
                                                        <span class="bi bi-person-badge"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <!-- btn -->
                                        <div >
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary">Modifier le compte</button>
                                            </div>
                                        </div>
                                </form>
                                <!--end::Card-->
                            </div>
                            <!-- /.col -->
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content-->
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>


    <?php require_once './includes/scripts.php'; ?>
</body>

</html>