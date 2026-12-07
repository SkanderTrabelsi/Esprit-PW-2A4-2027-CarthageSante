<?php
$pageTitle = "Mon espace";
$currentPage = "espace_medecin.php";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';
require_once '../../Controllers/front/medecins/MedecinController.php';

// compte conecter kahaw ichouf page 
if (empty($_SESSION['id_utilisateur']) || $_SESSION['role'] !== 'medecin') {
    header('Location: ./login.php');
    exit;
} 

//importation donne du compte
$utilisateurCtrl = new utilisateurC();
$user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']);
$medecinModule = new MedecinController();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$messageUrgence = '';
$erreurUrgence = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['maj_urgence'])) {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf'] ?? ''))) {
        $erreurUrgence = 'Session expirée. Rechargez la page.';
    } else {
        try {
            $medecinModule->changerStatutUrgence(
                (int) ($_POST['id_alerte'] ?? 0),
                (int) $_SESSION['id_utilisateur'],
                (string) ($_POST['statut'] ?? '')
            );
            $messageUrgence = 'Statut de l’urgence mis à jour.';
        } catch (Throwable $e) {
            $erreurUrgence = $e->getMessage();
        }
    }
}
try {
    $urgencesAffectees = $medecinModule->mesUrgencesAffectees((int) $_SESSION['id_utilisateur']);
} catch (Throwable $e) {
    $urgencesAffectees = [];
    $erreurUrgence = 'Impossible de charger les urgences. Vérifiez la migration SQL.';
}

//importation doonne pro
    //LEHNE IMPORTIE EL HAJET ELI HACHTEK BIHOM

$erreurs = [];
$succes = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['maj_urgence'])) {
    exit;
    //RIMESS LEHNE HOT CHNAWA ISIR KIF TAMEL TENZEL ALA BUTTON MTA FORMULAIRE
}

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
                                <h1 class="heading-title">Mon espace</h1>
                                <p class="mb-0">
                                    Gérez vos informations rendez vous et consultation
                                    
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
                                </div>
                               <div class="profile-nav nav nav-pills flex-column" id="profile-nav">
                               <!-- lien vers les rendez-vous des patients (badge = rdv en attente) -->
                               <a href="rdv_medecin.php" class="nav-link">
                                     <i class="bi bi-calendar-check" aria-hidden="true"></i> Mes rendez-vous patients
                                     <?php if ($nbAttente > 0): ?><span class="badge bg-danger rounded-pill ms-1"><?= $nbAttente ?></span><?php endif; ?>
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
                                    <?php }?>
                            <div class="tab-content">

                                <!-- RIMESS KHEDEMTEK LEHNEEEEEEEEEEEEEEE HOTHAAAAAAAAAAAA-->

                            </div>
                        </div>
                    <!-- fin Contenu -->
                </div>
            </div>
        </section>

        <section id="urgences-affectees" class="section">
            <div class="container">
                <div class="section-title">
                    <h2>Urgences qui me sont affectées</h2>
                    <p>Consultez les alertes transmises par l’administration et mettez à jour leur traitement.</p>
                </div>
                <?php if ($erreurUrgence !== ''): ?><div class="alert alert-warning"><?= htmlspecialchars($erreurUrgence, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <?php if ($messageUrgence !== ''): ?><div class="alert alert-success"><?= htmlspecialchars($messageUrgence, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <?php if (empty($urgencesAffectees)): ?><div class="alert alert-light">Aucune urgence ne vous a encore été affectée.</div><?php endif; ?>
                <?php foreach ($urgencesAffectees as $urgence): ?>
                    <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <h5>#<?= (int) $urgence['id_alerte'] ?> — <?= htmlspecialchars($urgence['titre'], ENT_QUOTES, 'UTF-8') ?></h5>
                            <span class="badge bg-warning text-dark"><?= htmlspecialchars($urgence['statut_alerte'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <p class="mb-1"><strong>Patient :</strong> <?= htmlspecialchars($urgence['patient_prenom'] . ' ' . $urgence['patient_nom'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-1"><strong>Type :</strong> <?= htmlspecialchars($urgence['type_urgence'], ENT_QUOTES, 'UTF-8') ?> · <strong>Priorité :</strong> <?= htmlspecialchars($urgence['niveau_priorite'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-1"><strong>Localisation :</strong> <?= htmlspecialchars($urgence['localisation'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= nl2br(htmlspecialchars($urgence['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if (!in_array($urgence['statut_alerte'], ['traitee', 'annulee'], true)): ?>
                            <form method="post" class="d-flex gap-2 flex-wrap">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id_alerte" value="<?= (int) $urgence['id_alerte'] ?>">
                                <input type="hidden" name="maj_urgence" value="1">
                                <select name="statut" class="form-select" style="max-width:220px">
                                    <option value="en_cours">Prendre en charge</option>
                                    <option value="traitee">Marquer comme traitée</option>
                                </select>
                                <button class="btn btn-primary" type="submit">Mettre à jour</button>
                            </form>
                        <?php else: ?>
                            <p class="text-success mb-0">Cette urgence est clôturée.</p>
                        <?php endif; ?>
                    </div></div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>
</html>
