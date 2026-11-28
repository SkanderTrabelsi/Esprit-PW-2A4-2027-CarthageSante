<?php
$pageTitle = "Mon espace";
$currentPage = "espace_medecin.php";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';

// compte conecter kahaw ichouf page 
if (empty($_SESSION['id_utilisateur']) || $_SESSION['role'] !== 'pharmacie') {
    header('Location: ./login.php');
    exit;
} 

//importation donne du compte
$utilisateurCtrl = new utilisateurC();
$user = $utilisateurCtrl->affUtilisateur($_SESSION['id_utilisateur']);

//importation doonne pro
require_once '../../Controllers/front/pharmacieC.php';
$pharmacieCtrl = new pharmacieC();
$pro = $pharmacieCtrl->affpharmacie($_SESSION['id_utilisateur']);

$erreurs = [];
$succes = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                                    Gérez vos informations votre stock de medicament et reservation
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
                                <div class="profile-nav nav nav-pills flex-column" id="profile-nav" role="tablist">
                                    <a href="#stock" class="nav-link active" data-bs-toggle="pill" role="tab"
                                        aria-selected="true">
                                        <i class="bi bi-person" aria-hidden="true"></i> Stock medicament
                                    </a>
                                    <a href="#reservation" class="nav-link" data-bs-toggle="pill" role="tab">
                                        <i class="bi bi-shield-lock" aria-hidden="true"></i> Reservation medicament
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
                            <!-- stock -->
                                <div class="tab-pane fade show active" id="stock" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Votre stock de medicament</h2>
                                        <p>Ces informations sont visibles sur votre page pharmacie par tous les clients.</p>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="form_type" value="stock">
                                            <div class="row gx-4">
                                                

                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Enregistrer les modifications
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <!-- reservation -->
                                <div class="tab-pane fade" id="reservation" role="tabpanel">
                                    <div class="contact-form-card">
                                        <h2>Les reservation des clients</h2>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <input type="hidden" name="form_type" value="reservation">
                                            <div class="row gx-4">
                                                     

                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-submit w-auto px-5">
                                                        Enregistrer les modifications
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!-- fin Contenu -->
                </div>
            </div>
        </section>
    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>
</html>
