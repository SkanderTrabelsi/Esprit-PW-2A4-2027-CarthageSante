<?php
$pageTitle = "Profile";
$currentPage = "profile";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';
require_once '../../Models/dossier.php';
require_once '../../Controllers/back/dossierC.php';
require_once '../../Models/maladie.php';
require_once '../../Controllers/back/maladieC.php';
require_once '../../Controllers/front/a2fC.php';
require_once '../../Controllers/front/ticketC.php'; 

// compte conecter kahaw ichouf page 
if (empty($_SESSION['id_utilisateur'])) {
    header('Location: ./login.php');
    exit;
} 

//importation donne du compte
$utilisateurCtrl = new utilisateurC();
$user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']);
//demandes de contact du compte
$ticketCtrl = new ticketC();
$mesTickets = $ticketCtrl->listeTicketsUtilisateur($_SESSION['id_utilisateur']);
$nbRepondus = array_sum(array_column($mesTickets, 'non_lu_client'));
// Récupération du dossier médical
$dossier = null;
$dossierCtrl = null;

if ($_SESSION['role'] === 'patient') {
    $dossierCtrl = new dossierC();
    $dossier = $dossierCtrl->affDossier(
        (int) $_SESSION['id_utilisateur']
    );
}
// Récupération des maladies du patient
$listeMaladies = [];

if ($_SESSION['role'] === 'patient' && $dossier) {
    $maladieCtrl = new maladieC();

    $listeMaladies = $maladieCtrl->affMaladie(
        (int) $dossier['id_dossier']
    );
}

//importation doonne pro
if ($user['role'] === 'medecin') {
    require_once '../../Controllers/front/medecinC.php';
    $medecinCtrl = new medecinC();
    $pro = $medecinCtrl->affMedecin($_SESSION['id_utilisateur']);
}else if ($user['role'] === 'pharmacie') {
    require_once '../../Controllers/front/pharmacieC.php';
    $pharmacieCtrl = new pharmacieC();
    $pro = $pharmacieCtrl->affPharmacie($_SESSION['id_utilisateur']);
}
 
//couleurs et nom mta les role
$roles = [
    'admin' => ['Administrateur', 'danger'],
    'patient' => ['Patient', 'primary'],
    'medecin' => ['Médecin', 'info'],
    'pharmacie' => ['Pharmacie', 'secondary']
];

$erreurs = [];          // Erreurs des autres formulaires (on les garde)
$erreursDossier = [];   // Erreurs du dossier médical
$erreursMaladie = [];   // Erreurs des maladies

$succes = '';
$info = '';
$ongletDossierActif = (
    ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    in_array($_POST['form_type'] ?? '', [
        'dossier',
        'ajouter_maladie',
        'modifier_maladie',
        'supprimer_maladie'
    ], true))
    || ($_GET['tab'] ?? '') === 'dossier-medical'
);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mise à jour du dossier médical
if (($_POST['form_type'] ?? '') === 'dossier') {


if (!$dossier) {
    $erreursDossier['general'] = "Aucun dossier médical trouvé.";
} else {

    $antecedents = trim($_POST['antecedent_medicaux'] ?? '');
    $allergies = trim($_POST['allergies'] ?? '');
    $groupe = trim($_POST['groupe_sanguin'] ?? '');
    $vaccins = trim($_POST['vaccins'] ?? '');
    $poids = trim($_POST['poids'] ?? '');
    $taille = trim($_POST['taille'] ?? '');
    $tension = trim($_POST['tension_arterielle'] ?? '');
    $glycelie = trim($_POST['glycelie'] ?? '');
    $frequence = trim($_POST['frequence_cardiaque'] ?? '');

    // Vérification du poids
    if ($poids !== '' && (!is_numeric($poids) || (float)$poids <= 0)) {
        $erreursDossier['poids'] = "Le poids doit être un nombre positif.";
    }

    // Vérification de la taille
    if ($taille !== '' && (!is_numeric($taille) || (float)$taille <= 0)) {
        $erreursDossier['taille'] = "La taille doit être un nombre positif.";
    }

    // Vérification de la glycémie
    if ($glycelie !== '' && (!is_numeric($glycelie) || (float)$glycelie <= 0)) {
        $erreursDossier['glycelie'] = "La glycémie doit être un nombre positif.";
    }

    // Vérification de la fréquence cardiaque
    if ($frequence !== '' &&
        (filter_var($frequence, FILTER_VALIDATE_INT) === false || (int)$frequence <= 0)) {
        $erreursDossier['frequence_cardiaque'] = "La fréquence cardiaque doit être un entier positif.";
    }

    // Vérification de la tension artérielle
    if ($tension !== '' && !preg_match('/^[0-9]{1,3}\s*\/\s*[0-9]{1,3}$/', $tension)) {
        $erreursDossier['tension_arterielle'] = "La tension artérielle doit respecter le format 12/8.";
    }

    // Vérification du groupe sanguin
    $groupesAutorises = [
        '', 'A+', 'A-', 'B+', 'B-',
        'AB+', 'AB-', 'O+', 'O-'
    ];

    if (!in_array($groupe, $groupesAutorises, true)) {
        $erreursDossier['groupe_sanguin'] = "Groupe sanguin invalide.";
    }

    // Enregistrement si aucune erreur
    if (empty($erreursDossier)) {

        $d = new dossier(
            (int) $_SESSION['id_utilisateur'],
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

        $succes = "Votre dossier médical a été mis à jour.";

        $dossier = $dossierCtrl->affDossier(
            (int) $_SESSION['id_utilisateur']
        );
    }
}
}
// Ajout d'une maladie
if (($_POST['form_type'] ?? '') === 'ajouter_maladie') {

    if ($_SESSION['role'] !== 'patient' || !$dossier) {

        $erreursMaladie['general'] = "Aucun dossier médical trouvé.";

    } else {

        $nom = trim($_POST['nom_maladie'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = trim($_POST['date_diagnostic'] ?? '');
        $statut = trim($_POST['statut'] ?? '');

        // Vérification du nom
        if ($nom === '') {
            $erreursMaladie['nom_maladie'] = "Le nom de la maladie est obligatoire.";
        }

        // Conversion du statut
        $statut = mb_strtolower($statut, 'UTF-8');

        // Vérification du statut
        $statutsAutorises = ['en cours', 'guérie', 'chronique'];

        if (!in_array($statut, $statutsAutorises, true)) {
            $erreursMaladie['statut'] = "Statut invalide.";
        }

        // Enregistrement si aucune erreur
        if (empty($erreursMaladie)) {

            $m = new maladie(
                (int) $dossier['id_dossier'],
                $nom,
                $description !== '' ? $description : null,
                $date !== '' ? $date : null,
                $statut
            );

            $maladieCtrl = new maladieC();
            $maladieCtrl->addMaladie($m);

            header("Location: profile.php");
            exit;
        }
    }
}

// Modification d'une maladie
if (($_POST['form_type'] ?? '') === 'modifier_maladie') {

    if ($_SESSION['role'] !== 'patient' || !$dossier) {

        $erreursMaladie['general'] = "Aucun dossier médical trouvé.";

    } else {

        $idMaladie = (int) ($_POST['id_maladie'] ?? 0);

        $nom = trim($_POST['nom_maladie'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = trim($_POST['date_diagnostic'] ?? '');
        $statut = mb_strtolower(trim($_POST['statut'] ?? ''), 'UTF-8');

        if ($idMaladie <= 0) {
            $erreursMaladie['id_maladie'] = "Identifiant de maladie invalide.";
        }

        if ($nom === '') {
            $erreursMaladie['nom_maladie'] = "Le nom de la maladie est obligatoire.";
        }

        $statutsAutorises = ['en cours', 'guérie', 'chronique'];

        if (!in_array($statut, $statutsAutorises, true)) {
            $erreursMaladie['statut'] = "Statut invalide.";
        }

        if (empty($erreursMaladie)) {

            $m = new maladie(
                (int) $dossier['id_dossier'],
                $nom,
                $description !== '' ? $description : null,
                $date !== '' ? $date : null,
                $statut
            );

            $maladieCtrl = new maladieC();

            $maladieCtrl->updateMaladie(
                $idMaladie,
                (int) $dossier['id_dossier'],
                $m
            );

            header("Location: profile.php");
            exit;
        }
    }
}

// Supprimer une maladie
if (($_POST['form_type'] ?? '') === 'supprimer_maladie') {

    if ($_SESSION['role'] !== 'patient' || !$dossier) {
        $erreursMaladie['general'] = "Aucun dossier médical trouvé.";

    } else {

        $idMaladie = (int) ($_POST['id_maladie'] ?? 0);

        if ($idMaladie > 0) {

            $maladieCtrl = new maladieC();

            $maladieCtrl->removeMaladie(
                $idMaladie,
                (int) $dossier['id_dossier']
            );

            header("Location: profile.php");
            exit;

        } else {
            $erreursMaladie['id_maladie'] = "Identifiant de maladie invalide.";
        }
    }
}

    //idha ken mis a jour info perso
        if($_POST['form_type'] === 'perso'){
            $erreurs = $utilisateurCtrl->updateUtilisateur($_SESSION['id_utilisateur'], $_POST, $_FILES);
            if (empty($erreurs)) {
                $user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']); // met les infos à jour
                $succes = "Informations personnelles mises à jour.";
            }
        }
    //idha ken mis a jour info pro
        if($_POST['form_type'] === 'pro'){
            //ken compte medecin
                if($_SESSION['role'] === 'medecin'){
                    $erreurs = $medecinCtrl->updateMedecin($pro['id_medecin'], $_POST);
                    if (empty($erreurs)) {
                        $pro = $medecinCtrl->affMedecin($_SESSION['id_utilisateur']); // met les infos à jour
                        $succes = "Informations professionnelles mises à jour.";
                    }
                }
    //ken compte pharmacie
        if($_SESSION['role'] === 'pharmacie'){
            $erreurs = $pharmacieCtrl->updatePharmacie($pro['id_pharmacie'], $_POST);
            if (empty($erreurs)) {
                $pro = $pharmacieCtrl->affPharmacie($_SESSION['id_utilisateur']); // met les infos à jour
                $succes = "Informations professionnelles mises à jour.";
            }
        }
    }
    //idha mise a jour mot de passe 
        elseif ($_POST['form_type'] === 'securite'){
            $erreurs = $utilisateurCtrl->updateMotDePasse($_SESSION['id_utilisateur'], $_POST);
            if (empty($erreurs)) {
                $succes = "Mot de passe mis à jour.";
            }
        }
    //idha mise a jour 2fa
        elseif ($_POST['form_type'] === '2fa') {
            $erreurs = (new a2fC())->update2FA($_SESSION['id_utilisateur'], $_POST);
            //toujours recharger : la base a peut-etre change meme s'il y a une erreur
            $user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']);
            if (empty($erreurs)) {
                if (!empty($_SESSION['a2f_attente'])) {
                    $info = "Saisissez le code de confirmation pour terminer l'activation.";
                } else {
                    $succes = "Double authentification mise à jour.";
                }
            }
        }
    //idha regeneration des codes de secours
        elseif ($_POST['form_type'] === 'codes_secours') {
            if (!empty($user['a2f_actif'])) {
                $_SESSION['codes_secours_affiches'] = (new a2fC())->genererCodesSecours($_SESSION['id_utilisateur']);
                $succes = "Nouveaux codes générés. Les anciens ne fonctionnent plus.";
            } else {
                $erreurs[] = "Activez d'abord la double authentification.";
            }
        }
    //idha supresion compte
        elseif ($_POST['form_type'] === 'supprimer_compte') {
            (new utilisateurC())->removeUtilisateur($_SESSION['id_utilisateur']);
            header('Location: logout.php');
            exit;
        }
}
//codes de secours a afficher (une seule fois)
$codesSecours = $_SESSION['codes_secours_affiches'] ?? [];
//nfaskhouhom mel session
unset($_SESSION['codes_secours_affiches']);
$nbCodesSecours = (new a2fC())->nombreCodesSecours($_SESSION['id_utilisateur']);
?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>


<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">
        <!-- Page Title -->
            <div class="page-title page-title-compact">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Mon profil</h1>
                                <p class="mb-0">
                                    Gérez vos informations personnelles
                                    <?php if($_SESSION['role'] !== 'patient'){ ?>
                                        et vos informations professionnelles.
                                    <?php } ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Home</a></li>
                            <li class="current">Mon profil</li>
                        </ol>
                    </div>
                </nav>
            </div>
        <!-- Profile Section -->
        <section id="profil" class="profile contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-4">
                    <!-- Menu de gauche -->
                        <div class="col-lg-3">
                            <div class="profile-card">
                                <div class="text-center mb-4">
                                    <img src="../<?php echo($_SESSION['photo']) ?>" alt="Photo de profil"
                                        class="profile-avatar">
                                </div>
                              <div class="profile-identity">
                                    <strong class="profile-name"><?php echo($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></strong>
                                    <small class="profile-since">
                                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                                        Membre depuis le <?= date('d/m/Y', strtotime($_SESSION['date_creation'])) ?>
                                    </small>
                                    <small>
                                        <span class="badge text-bg-<?= $roles[$_SESSION['role']][1] ?>">
                                            <?php if($_SESSION['role'] === 'admin'){
                                                echo( ($_SESSION['niveau_acces'] === 'super') ? 'Super Moderateur' : 'Moderateur' );
                                            }else{
                                                echo ($_SESSION['role']);
                                            }?>
                                        </span>
                                    </small> 
                                </div>
                                <div class="profile-nav nav nav-pills flex-column" id="profile-nav" role="tablist">
<a href="#infos-perso"
   class="nav-link <?= !$ongletDossierActif ? 'active' : '' ?>"
   data-bs-toggle="pill" role="tab"
   aria-selected="<?= !$ongletDossierActif ? 'true' : 'false' ?>">
    <i class="bi bi-person" aria-hidden="true"></i> Informations personnelles
</a>

<?php if ($_SESSION['role'] === 'patient') { ?>
    <a href="#dossier-medical"
       class="nav-link <?= $ongletDossierActif ? 'active' : '' ?>"
       data-bs-toggle="pill" role="tab"
       aria-selected="<?= $ongletDossierActif ? 'true' : 'false' ?>">
        <i class="bi bi-heart-pulse" aria-hidden="true"></i> Dossier médical
    </a>
<?php } ?>


                                    <?php if($_SESSION['role'] === 'medecin' || $_SESSION['role'] === 'pharmacie'){?>
                                        <a href="#infos-pro" class="nav-link" data-bs-toggle="pill" role="tab">
                                            <i class="bi bi-briefcase" aria-hidden="true"></i> Informations professionnelles
                                        </a>
                                    <?php }?>
                                    <a href="#demandes" class="nav-link" data-bs-toggle="pill" role="tab">
                                        <i class="bi bi-chat-dots" aria-hidden="true"></i> Mes demandes
                                        <?php if ($nbRepondus > 0): ?>
                                            <span class="badge bg-danger rounded-pill ms-2" title="Demandes avec une réponse"><?= (int) $nbRepondus ?></span>
                                        <?php endif; ?>
                                    </a>
                                    <a href="#securite" class="nav-link" data-bs-toggle="pill" role="tab">
                                        <i class="bi bi-shield-lock" aria-hidden="true"></i> Sécurité
                                    </a>
                                    <a href="#zone-danger" class="nav-link nav-link-danger" data-bs-toggle="pill"
                                        role="tab">
                                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Zone de danger
                                    </a>
                                </div>
                            </div>
                        </div>

                    <!-- Contenu -->
                    <div class="col-lg-9">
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
                                <?php if (!empty($succes)){ ?>
                                    <div class="alert alert-success mb-4" role="alert">
                                        <?= htmlspecialchars((string) $succes, ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                <?php }if (!empty($info)){ ?>
                                    <div class="alert alert-info mb-4" role="alert">
                                        <?= htmlspecialchars($info, ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                              <?php } ?>
                        <div class="tab-content">
                            <!-- Informations personnelles -->
                                <div class="tab-pane fade <?= !$ongletDossierActif ? 'show active' : '' ?>" id="infos-perso" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Informations personnelles</h2>
                                        <p>Ces informations sont visibles sur votre compte.</p>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="form_type" value="perso">
                                            <div class="row gx-4">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-prenom">Prénom</label>
                                                    <input type="text" class="form-control" id="profil-prenom" 
                                                    name="prenom" value="<?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?>" >
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-nom">Nom</label>
                                                    <input type="text" class="form-control" id="profil-nom"
                                                    name="nom" value="<?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>" >
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-email">Email</label>
                                                    <input type="text" class="form-control" id="profil-email" 
                                                    name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" >
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-telephone">Téléphone</label>
                                                    <input type="text" class="form-control" id="profil-telephone"
                                                    name="telephone" value="<?= htmlspecialchars($user['telephone'], ENT_QUOTES, 'UTF-8') ?>" >
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label" for="profil-photo">Photo de profil</label>
                                                    <input type="file" class="form-control" id="profil-photo" name="photo">
                                                    <small class="text-secondary d-block mb-4">
                                                        JPG, PNG ou WEBP, 2 Mo maximum.
                                                    </small>
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Enregistrer les modifications
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            <!-- Informations professionnelles (médecins et pharmacies) -->
                                <div class="tab-pane fade" id="infos-pro" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Informations professionnelles</h2>
                                        <p>Ces informations concernent votre 
                                            <?php if($_SESSION['role'] === 'medecin'){ ?>
                                              cabinet.
                                            <?php }else if (($_SESSION['role'] === 'pharmacie')){ ?>
                                              votre officine.
                                            <?php }?>    
                                        </p>
                                        <form action="" method="post">
                                            <input type="hidden" name="form_type" value="pro">
                                            <div class="row gx-4">
                                                <!-- Médecin et pharmacie -->
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="profil-num-pro">
                                                            <?php if($_SESSION['role'] === 'medecin'){ ?>
                                                                N° d'ordre</label>
                                                                <input type="text" class="form-control" id="profil-num-pro"
                                                                name="num_pro" value="<?= htmlspecialchars($pro['num_ordre_medecin'], ENT_QUOTES, 'UTF-8') ?>" >
                                                            <?php }else if (($_SESSION['role'] === 'pharmacie')){ ?>
                                                                N° d'autorisation</label>
                                                                <input type="text" class="form-control" id="profil-num-pro"
                                                                name="num_pro" value="<?= htmlspecialchars($pro['num_autorisation'], ENT_QUOTES, 'UTF-8') ?>" >
                                                            <?php }?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="profil-ville">Ville</label>
                                                        <input type="text" class="form-control" id="profil-ville"
                                                        name="ville" value="<?= htmlspecialchars($pro['ville'], ENT_QUOTES, 'UTF-8') ?>">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label" for="profil-adresse">Adresse</label>
                                                        <?php if($_SESSION['role'] === 'medecin'){ ?>
                                                            <input type="text" class="form-control" id="profil-adresse"
                                                            name="adresse" value="<?= htmlspecialchars($pro['adresse_cabinet'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?php }else if (($_SESSION['role'] === 'pharmacie')){ ?>
                                                            <input type="text" class="form-control" id="profil-adresse"
                                                            name="adresse" value="<?= htmlspecialchars($pro['adresse'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?php }?>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label" for="profil-horaires">
                                                        <?php if($_SESSION['role'] === 'medecin'){ ?>
                                                                horaires_travail</label>
                                                                <input type="text" class="form-control" id="profil-num-pro"
                                                                name="horaires_travail" value="<?= htmlspecialchars($pro['horaires_travail'], ENT_QUOTES, 'UTF-8') ?>" >
                                                            <?php }else if (($_SESSION['role'] === 'pharmacie')){ ?>
                                                                horaires_ouverture</label>
                                                                <input type="text" class="form-control" id="profil-num-pro"
                                                                name="horaires_ouverture" value="<?= htmlspecialchars($pro['horaires_ouverture'], ENT_QUOTES, 'UTF-8') ?>" >
                                                            <?php }?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="profil-latitude">Latitude</label>
                                                        <input type="text" class="form-control" id="profil-latitude"
                                                        name="latitude" value="<?= htmlspecialchars($pro['latitude'], ENT_QUOTES, 'UTF-8') ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="profil-longitude">Longitude</label>
                                                        <input type="text" class="form-control" id="profil-longitude"
                                                        name="longitude" value="<?= htmlspecialchars($pro['longitude'], ENT_QUOTES, 'UTF-8') ?>">
                                                    </div>
                                                <!-- Médecin uniquement -->
                                                    <?php if($_SESSION['role'] === 'medecin'){ ?>
                                                        <div class="col-md-6">
                                                            <label class="form-label" for="profil-specialite">Spécialité</label>
                                                            <input type="text" class="form-control" id="profil-specialite"
                                                            name="specialite" value="<?= htmlspecialchars($pro['specialite'], ENT_QUOTES, 'UTF-8') ?>">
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
                                                    <?php if($_SESSION['role'] === 'pharmacie'){ ?>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="profil-officine">Nom de l'officine</label>
                                                        <input type="text" class="form-control" id="profil-officine"
                                                        name="nom_officine" value="<?= htmlspecialchars($pro['nom_officine'], ENT_QUOTES, 'UTF-8') ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <span class="form-label d-block">Pharmacie de jour ou nuit</span>
                                                        <input type="radio" class="form-check-input" id="profil-type_jour"
                                                            name="type_ouverture" value="jour"
                                                            <?= $pro['type_ouverture'] ==='jour' ? 'checked' : '' ?>
                                                        >Jour
                                                        <input type="radio" class="form-check-input" id="profil-type_nuit"
                                                            name="type_ouverture" value="nuit"
                                                            <?= $pro['type_ouverture'] === 'nuit' ? 'checked' : '' ?>
                                                        >Nuit
                                                        <div class="form-check mt-4">
                                                            <input type="checkbox" class="form-check-input" id="profil-est_de_garde"
                                                                name="est_de_garde" value="1"
                                                                <?= !empty($pro['est_de_garde']) ? 'checked' : '' ?>>
                                                            <label class="form-check-label" for="profil-est_de_garde">Pharmacie de garde</label>
                                                        </div>
                                                    </div>
                                                    <?php } ?> 
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Enregistrer les modifications
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- Dossier médical -->
<div class="tab-pane fade <?= $ongletDossierActif ? 'show active' : '' ?>" id="dossier-medical" role="tabpanel">

    <div class="contact-form-card">

        <h2>Informations médicales</h2>

        <?php if (!$dossier): ?>

            <div class="alert alert-warning">
                Aucun dossier médical n'est associé à votre compte.
            </div>

        <?php else: ?>

            <p>
                Dossier créé le :
                <strong>
                    <?= date('d/m/Y', strtotime($dossier['date_creation'])) ?>
                </strong>
            </p>

            <form method="POST" action="">

                <input type="hidden" name="form_type" value="dossier">

                <div class="row gx-4">

                    <div class="col-12">
                        <label class="form-label">Antécédents médicaux</label>
                        <textarea class="form-control" name="antecedent_medicaux" rows="3"><?= htmlspecialchars($dossier['antecedent_medicaux'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Allergies</label>
                        <textarea class="form-control" name="allergies" rows="3"><?= htmlspecialchars($dossier['allergies'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Groupe sanguin</label>
                        <select class="form-control" name="groupe_sanguin">
                            <option value="">Non renseigné</option>

                            <?php
                            $groupes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                            foreach ($groupes as $g):
                            ?>
                                <option value="<?= $g ?>"
                                    <?= ($dossier['groupe_sanguin'] ?? '') === $g ? 'selected' : '' ?>>
                                    <?= $g ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Vaccins</label>
                        <input type="text" class="form-control" name="vaccins"
                            value="<?= htmlspecialchars($dossier['vaccins'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>

<div class="col-md-6">
    <label class="form-label">Poids (kg)</label>

    <input type="text"
        class="form-control <?= isset($erreursDossier['poids']) ? 'is-invalid' : '' ?>"
        name="poids"
        value="<?= htmlspecialchars($dossier['poids'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <?php if (isset($erreursDossier['poids'])): ?>
        <div class="invalid-feedback" style="display:block; margin-top:0; margin-bottom:15px;">
            <?= htmlspecialchars($erreursDossier['poids'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>

                    <div class="col-md-6">
    <label class="form-label">Taille (cm)</label>
    <input type="text" step="0.01" min="0"
        class="form-control <?= isset($erreursDossier['taille']) ? 'is-invalid' : '' ?>"
        name="taille"
        value="<?= htmlspecialchars($dossier['taille'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <?php if (isset($erreursDossier['taille'])): ?>
        <div class="invalid-feedback" style="display:block; margin-top:0; margin-bottom:15px;">
            <?= htmlspecialchars($erreursDossier['taille'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>

<div class="col-md-6">
    <label class="form-label">Tension artérielle</label>
    <input type="text"
        class="form-control <?= isset($erreursDossier['tension_arterielle']) ? 'is-invalid' : '' ?>"
        name="tension_arterielle"
        placeholder="Exemple : 12/8"
        value="<?= htmlspecialchars($dossier['tension_arterielle'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <?php if (isset($erreursDossier['tension_arterielle'])): ?>
        <div class="invalid-feedback" style="display:block; margin-top:0; margin-bottom:15px;">
            <?= htmlspecialchars($erreursDossier['tension_arterielle'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>

<div class="col-md-6">
    <label class="form-label">Glycémie</label>
    <input type="text" step="0.01" min="0"
        class="form-control <?= isset($erreursDossier['glycelie']) ? 'is-invalid' : '' ?>"
        name="glycelie"
        value="<?= htmlspecialchars($dossier['glycelie'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <?php if (isset($erreursDossier['glycelie'])): ?>
        <div class="invalid-feedback" style="display:block; margin-top:0; margin-bottom:15px;">
            <?= htmlspecialchars($erreursDossier['glycelie'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>

<div class="col-md-6">
    <label class="form-label">Fréquence cardiaque (bpm)</label>
    <input type="text" min="0"
        class="form-control <?= isset($erreursDossier['frequence_cardiaque']) ? 'is-invalid' : '' ?>"
        name="frequence_cardiaque"
        value="<?= htmlspecialchars($dossier['frequence_cardiaque'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <?php if (isset($erreursDossier['frequence_cardiaque'])): ?>
        <div class="invalid-feedback" style="display:block; margin-top:0; margin-bottom:15px;">
            <?= htmlspecialchars($erreursDossier['frequence_cardiaque'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-submit px-5">
                            Enregistrer les modifications
                        </button>
                    </div>

                </div>
           </form>

<!-- Tableau des maladies -->
<div style="margin-top: 200px;">
    
    <h2>Maladies déclarées</h2>
    <button type="button" class="btn btn-submit mb-3"
        data-bs-toggle="modal" data-bs-target="#ajouterMaladie">
    Ajouter une maladie
    </button>
    <p>Consultez les maladies enregistrées dans votre dossier médical.</p>

    <?php if (empty($listeMaladies)): ?>

        <div class="alert alert-info">
            Aucune maladie enregistrée.
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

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

                    <?php foreach ($listeMaladies as $m): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($m['nom_maladie']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($m['description'] ?? 'Non renseignée') ?>
                            </td>

                            <td>
                                <?= !empty($m['date_diagnostic'])
                                    ? htmlspecialchars($m['date_diagnostic'])
                                    : 'Non renseignée' ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($m['statut'] ?? 'Non renseigné') ?>
                            </td>
                           <td>
    <button type="button" class="btn btn-outline-primary btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#modifierMaladie<?= (int) $m['id_maladie'] ?>"
    title="Modifier">
    <i class="bi bi-pencil-square"></i>
    </button>

    <button type="button" class="btn btn-outline-danger btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#supprimerMaladie<?= (int) $m['id_maladie'] ?>"
    title="Supprimer">
    <i class="bi bi-trash"></i>
    </button>


</td>
                       

</tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>


    <?php endif; ?>
    <!-- Modals de modification des maladies -->
<?php foreach ($listeMaladies as $m): ?>

    <div class="modal fade"
         id="modifierMaladie<?= (int) $m['id_maladie'] ?>"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Modifier une maladie</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form method="POST" action="">

                        <input type="hidden" name="form_type"
                            value="modifier_maladie">

                        <input type="hidden" name="id_maladie"
                            value="<?= (int) $m['id_maladie'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nom de la maladie</label>
                            <input type="text" name="nom_maladie"
                                class="form-control"
                                value="<?= htmlspecialchars($m['nom_maladie'], ENT_QUOTES, 'UTF-8') ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                class="form-control"><?= htmlspecialchars($m['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date diagnostic</label>
                            <input type="date" name="date_diagnostic"
                                class="form-control"
                                value="<?= htmlspecialchars($m['date_diagnostic'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select" required>

                                <option value="en cours"
                                    <?= $m['statut'] === 'en cours' ? 'selected' : '' ?>>
                                    En cours
                                </option>

                                <option value="guérie"
                                    <?= $m['statut'] === 'guérie' ? 'selected' : '' ?>>
                                    Guérie
                                </option>

                                <option value="chronique"
                                    <?= $m['statut'] === 'chronique' ? 'selected' : '' ?>>
                                    Chronique
                                </option>

                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Annuler
                            </button>

                            <button type="submit" class="btn btn-primary">
                                Enregistrer
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

<?php endforeach; ?>
<!-- Modals de suppression des maladies -->
<?php foreach ($listeMaladies as $m): ?>

    <div class="modal fade"
         id="supprimerMaladie<?= (int) $m['id_maladie'] ?>"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Voulez-vous vraiment supprimer
                    <strong>
                        <?= htmlspecialchars($m['nom_maladie']) ?>
                    </strong> ?
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <form method="POST" action="">
                        <input type="hidden" name="form_type"
                            value="supprimer_maladie">

                        <input type="hidden" name="id_maladie"
                            value="<?= (int) $m['id_maladie'] ?>">

                        <button type="submit" class="btn btn-danger">
                            Supprimer
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

<?php endforeach; ?>

</div>

<?php endif; ?>

    </div>
</div>

<!-- Modal Ajouter une maladie -->
<div class="modal fade" id="ajouterMaladie" tabindex="-1"
     aria-labelledby="ajouterMaladieLabel" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="ajouterMaladieLabel">
                    Ajouter une maladie
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <form method="POST" action="">

                    <input type="hidden" name="form_type" value="ajouter_maladie">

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
                        <label class="form-label">Date de diagnostic</label>
                        <input type="date" name="date_diagnostic"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-control" required>
                            <option value="">Choisir un statut</option>
                            <option value="en cours">En cours</option>
                            <option value="guérie">Guérie</option>
                            <option value="chronique">Chronique</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn btn-submit">
                            Ajouter
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
                            <!-- Mes demandes de contact -->
                                <div class="tab-pane fade" id="demandes" role="tabpanel">
                                    <div class="contact-form-card">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                            <h2 class="mb-0">Mes demandes</h2>
                                            <a href="contact.php" class="btn btn-submit w-auto px-4">Nouvelle demande</a>
                                        </div>

                                        <?php if (empty($mesTickets)): ?>
                                            <div class="alert alert-info mb-0">Vous n'avez envoyé aucune demande pour le moment.</div>
                                        <?php else: ?>
                                            <?php
                                            $statutsTicket = [
                                                'nouvelle' => ['Nouvelle', 'bg-secondary'],
                                                'en_cours' => ['En cours', 'bg-warning text-dark'],
                                                'resolue'  => ['Résolue', 'bg-success'],
                                            ];
                                            ?>
                                            <div class="list-group">
                                                <?php foreach ($mesTickets as $t): ?>
                                                    <a href="suivi.php?token=<?= htmlspecialchars($t['token'], ENT_QUOTES, 'UTF-8') ?>"
                                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3">
                                                        <div class="text-start">
                                                            <div class="<?= $t['non_lu_client'] ? 'fw-bold' : '' ?>">
                                                                <?= htmlspecialchars($t['sujet'], ENT_QUOTES, 'UTF-8') ?>
                                                            </div>
                                                            <small class="text-secondary">
                                                                Dernière activité le <?= date('d/m/Y à H:i', strtotime($t['date_activite'])) ?>
                                                            </small>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                            <?php if ($t['non_lu_client']): ?>
                                                                <span class="badge bg-danger">Nouvelle réponse</span>
                                                            <?php endif; ?>
                                                            <span class="badge <?= $statutsTicket[$t['statut']][1] ?>"><?= $statutsTicket[$t['statut']][0] ?></span>
                                                        </div>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <!-- Sécurité -->
                                <div class="tab-pane fade" id="securite" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Mot de passe</h2>
                                        <p>Choisissez un mot de passe d'au moins 8 caractères.</p>
                                        <form action="" method="post">
                                            <input type="hidden" name="form_type" value="securite">
                                            <div class="row gx-4">
                                                <div class="col-12">
                                                    <label class="form-label" for="profil-mdp-actuel">
                                                        Mot de passe actuel
                                                    </label>
                                                    <input type="password" class="form-control" id="profil-mdp-actuel" name="mdp_actuel">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-mdp-nouveau">
                                                        Nouveau mot de passe
                                                    </label>
                                                    <input type="password" class="form-control" id="profil-mdp-nouveau" name="mdp_nouveau">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="profil-mdp-confirm">
                                                        Confirmer le nouveau mot de passe
                                                    </label>
                                                    <input type="password" class="form-control" id="profil-mdp-confirm" name="mdp_confirm">
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Changer le mot de passe
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Formulaire 2FA -->
                                        <div class="contact-form-card mt-4">
                                            <h2>Double authentification (2FA)</h2>
                                            <p>Ajoutez une sécurité supplémentaire lors de votre connexion.</p>

                                            <form action="" method="post">
                                                <input type="hidden" name="form_type" value="2fa">

                                                <div class="mb-3">
                                                    <div class="form-check form-switch mb-2">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="a2f_email" name="a2f_email" value="1"
                                                            <?= (!empty($user['a2f_email']) || !empty($_POST['a2f_email'])) ? 'checked' : '' ?> >
                                                        <label class="form-check-label" for="a2f_email">
                                                            Code de vérification par email (<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>)
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="a2f_totp" name="a2f_totp" value="1"
                                                            <?= (!empty($user['a2f_totp']) || (!empty($_POST['a2f_totp']) && empty($user['a2f_totp']))) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="a2f_totp">
                                                            Application d'authentification (Google Authenticator)
                                                        </label>
                                                    </div>
                                                </div>

                                                <?php if (!empty($_POST['a2f_totp']) && empty($user['a2f_totp']) && !empty($_SESSION['a2f_setup_secret'])): ?>
                                                    <div id="bloc-totp-setup" class="border rounded-2 p-3 mb-3 bg-body-tertiary">
                                                        <p class="small mb-2">
                                                            Scannez ce QR code ou saisissez la clé secrète dans <strong>Google Authenticator</strong>
                                                            (compte : <code><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></code>) :
                                                        </p>
                                                        <div class="mb-2 text-center">
                                                            <div id="qrcode-totp" class="d-inline-block"data-uri="<?= htmlspecialchars((new a2fC())->uriTotp($user['email'], $_SESSION['a2f_setup_secret']), ENT_QUOTES, 'UTF-8') ?>"></div>
                                                        </div>
                                                        <div class="mb-3 text-center">
                                                            <code class="fs-6 user-select-all"><?= htmlspecialchars($_SESSION['a2f_setup_secret'], ENT_QUOTES, 'UTF-8') ?></code>
                                                        </div>
                                                        <label class="form-label small" for="code_totp_verif">
                                                            Entrez le code à 6 chiffres généré par l'application pour confirmer :
                                                        </label>
                                                        <input type="text" class="form-control" id="code_totp_verif" name="code_totp_verif"
                                                            maxlength="6" inputmode="numeric" placeholder="123456">
                                                    </div>
                                                <?php elseif (!empty($user['a2f_totp'])): ?>
                                                    <div class="mb-3">
                                                        <span class="badge text-bg-success">Google Authenticator activé</span>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($_POST['a2f_email']) && empty($user['a2f_email'])): ?>
                                                    <div class="border rounded-2 p-3 mb-3 bg-body-tertiary">
                                                        <p class="small mb-2">
                                                            Un code à 6 chiffres a été envoyé à <strong><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></strong>.
                                                            Entrez-le pour confirmer :
                                                        </p>
                                                        <input type="text" class="form-control" id="code_email_verif" name="code_email_verif"
                                                            inputmode="numeric" placeholder="123456">
                                                    </div>
                                                <?php elseif (!empty($user['a2f_email'])): ?>
                                                    <div class="mb-3">
                                                        <span class="badge text-bg-success">Code par email activé</span>
                                                    </div>
                                                <?php endif; ?>

                                                <button type="submit" class="btn btn-submit w-auto px-5">
                                                    Enregistrer les préférences 2FA
                                                </button>
                                            </form>
                                        </div>
                                        <?php if (!empty($user['a2f_actif'])): ?>
                                            <!-- Codes de secours -->
                                            <div class="contact-form-card mt-4">
                                                <h2>Codes de secours</h2>
                                                <?php if (!empty($codesSecours)): ?>
                                                    <div class="alert alert-warning" role="alert">
                                                        Notez ces codes dans un endroit sûr. Ils ne seront <strong>plus affichés</strong>
                                                        et chacun ne peut être utilisé qu'une seule fois.
                                                    </div>
                                                    <div class="row g-2 mb-3">
                                                        <?php foreach ($codesSecours as $c): ?>
                                                            <div class="col-6 col-md-3">
                                                                <code class="d-block text-center border rounded-2 py-2 fs-6 user-select-all"><?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?></code>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <p>Utilisez un code de secours si vous n'avez plus accès à votre application ou à votre email.</p>
                                                    <p>
                                                        Il vous reste <strong><?= (int) $nbCodesSecours ?></strong> code(s) de secours.
                                                        <?php if ($nbCodesSecours <= 2): ?>
                                                            <span class="text-danger">Pensez à en générer de nouveaux.</span>
                                                        <?php endif; ?>
                                                    </p>
                                                <?php endif; ?>
                                                <form action="" method="post">
                                                    <input type="hidden" name="form_type" value="codes_secours">
                                                    <small class="text-secondary d-block mb-3">Générer de nouveaux codes remplace les anciens.</small>
                                                    <button type="submit" class="btn btn-submit w-auto px-5">Générer de nouveaux codes</button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                </div>
                            <!-- Zone de danger -->
                                <div class="tab-pane fade" id="zone-danger" role="tabpanel">
                                    <div class="contact-form-card danger-card">
                                        <h2 class="text-danger">Zone de danger</h2>
                                        <p>Cette action est définitive.</p>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                            <div>
                                                <p class="mb-0 fw-semibold">Supprimer mon compte</p>
                                                <small class="text-secondary">
                                                    Votre compte et toutes les données associées seront supprimés
                                                    définitivement.
                                                </small>
                                            </div>
                                            <button type="button" class="btn btn-danger px-4"
                                                data-bs-toggle="modal" data-bs-target="#modal-delete-user"
                                                aria-label="Supprimer"    
                                                title="Supprimer" 
                                            >Supprimer mon compte</button>
                                        </div>
                                    </div>
                                </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <!--Model de suppresion de compte-->
        <div class="modal fade" id="modal-delete-user" tabindex="-1"
            aria-labelledby="modal-delete-user-label" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-delete-user-label">Supprimer mon compte</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">
                            Êtes-vous sûr de vouloir supprimer <strong> <?php echo($_SESSION['prenom'].' '.$_SESSION['nom']); ?> </strong> ?
                            Tout le contenu appartenant à votre compte sera définitivement perdu.
                        </p>
                    </div>  
                    <div class="modal-footer">
                        <form method="post" action="" class="d-flex gap-2">
                            <input type="hidden" name="form_type" value="supprimer_compte">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger">Oui supprimer mon compte</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const zone = document.getElementById("qrcode-totp");
        if (zone) {
            new QRCode(zone, { text: zone.dataset.uri, width: 180, height: 180 });
        }
    });
    </script>
    <?php if (in_array($_POST['form_type'] ?? '', ['2fa', 'securite', 'codes_secours'], true)){ ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const lien = document.querySelector('a[href="#securite"]');
        if (lien) { bootstrap.Tab.getOrCreateInstance(lien).show(); }
    });
    </script>
    <?php } ?>

</body>
</html>