<?php
$pageTitle = "Contact";
$currentPage = "contact";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ticketC.php';

$erreurs = [];
$envoye = isset($_GET['envoye']);
$connecte = !empty($_SESSION['id_utilisateur']);
if($connecte){
    $user = (new utilisateurC())->affUtilisateur($_SESSION['id_utilisateur']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $erreurs = (new ticketC())->nouvelleDemande($_POST);
    if(empty($erreurs)){
        if(isset($_SESSION['ticket_token'])){
            $token = $_SESSION['ticket_token'];
            unset($_SESSION['ticket_token']);
            header("Location: suivi.php?token=" . $token);
            exit;
        }else{
            header("Location: contact.php?envoye=1");
            exit;
        }
    }
}


?>

<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">

        <!-- ===== Titre de la page ===== -->
            <div class="page-title">
                <div class="heading">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title">Contactez-nous</h1>
                                <p class="mb-0">
                                    Une question sur un rendez-vous, une consultation en ligne ou votre compte ?
                                    Écrivez-nous, l'équipe CarthageSanté vous répond rapidement.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Accueil</a></li>
                            <li class="current">Contact</li>
                        </ol>
                    </div>
                </nav>
            </div>
        <!-- Fin titre -->

        <!-- ===== Coordonnees + formulaire ===== -->
        <section id="contact" class="contact section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-5">

                    <!-- colonne gauche : coordonnees (memes que le pied de page) -->
                    <div class="col-lg-5">
                        <div class="contact-info-wrapper">
                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="100">
                                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                                <div class="info-content">
                                    <h3>Adresse</h3>
                                    <p>1, Pôle Technologique, 2 Rue André Ampère, Ariana 2083</p>
                                </div>
                            </div>

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="200">
                                <div class="info-icon"><i class="bi bi-envelope"></i></div>
                                <div class="info-content">
                                    <h3>Email</h3>
                                    <p>carthage.sante@gmail.com</p>
                                </div>
                            </div>

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="300">
                                <div class="info-icon"><i class="bi bi-telephone"></i></div>
                                <div class="info-content">
                                    <h3>Téléphone</h3>
                                    <p>+216 20 042 692</p>
                                    <p>Lundi - Vendredi : 9h - 18h</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- colonne droite : formulaire de contact -->
                    <div class="col-lg-7">
                        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
                            <h2>Envoyez-nous un message</h2>
                            <p class="mb-4">Remplissez le formulaire : nous vous répondrons par email.</p>
                            <!-- message de succes / d'echec -->
                            <?php if ($envoye): ?>
                                <div class="alert alert-success">Votre demande a bien été envoyée. Merci !</div>
                            <?php endif; ?>
                            <?php if (!empty($erreurs)): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        <?php foreach ($erreurs as $err): ?>
                                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php if ($connecte): ?>
                                <div class="alert alert-info">
                                    <i class="bi bi-person-check"></i>
                                    Connecté en tant que <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    (<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>) : vos coordonnées sont jointes automatiquement.
                                </div>
                            <?php else: ?>
                                <p class="small mb-3">
                                    Vous avez un compte ? <a href="login.php">Connectez-vous</a> pour suivre vos demandes depuis votre profil.
                                    Sinon, vous recevrez par e-mail un lien pour suivre la réponse de l'équipe.
                                </p>
                            <?php endif; ?>

                            <form action="" method="post" id="formu">
                                <?php if (!$connecte): ?>
                                    <label class="visually-hidden" for="contactNom">Nom</label>
                                    <span class="err"></span>
                                    <div class="input-group mb-3">
                                        <input id="contactNom" name="nom" type="text" class="form-control" placeholder="Votre nom"
                                            value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                    </div>

                                    <label class="visually-hidden" for="contactEmail">Email</label>
                                    <span class="err"></span>
                                    <div class="input-group mb-3">
                                        <input id="contactEmail" name="email" type="text" class="form-control" placeholder="Votre email"
                                            value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                    </div>

                                    <label class="visually-hidden" for="contactTelephone">Telephone</label>
                                    <span class="err"></span>
                                    <div class="input-group mb-3">
                                        <input id="contactTelephone" name="telephone" type="text" class="form-control" placeholder="Votre téléphone (facultatif)"
                                            value="<?= htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                    </div>
                                <?php endif; ?>

                                <label class="visually-hidden" for="contactSujet">Sujet</label>
                                <span class="err"></span>
                                <div class="input-group mb-3">
                                    <input id="contactSujet" name="sujet" type="text" class="form-control" placeholder="Sujet"
                                        value="<?= htmlspecialchars($_POST['sujet'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                </div>

                                <label class="visually-hidden" for="contactMessage">Message</label>
                                <span class="err"></span>
                                <div class="input-group mb-3">
                                    <textarea id="contactMessage" name="message" class="form-control" rows="6"
                                        placeholder="Votre message ou réclamation"><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-submit">Envoyer ma demande</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== Carte : Pole Technologique, Ariana ===== -->
            <div class="container-fluid map-container" data-aos="fade-up" data-aos-delay="200">
                <div class="map-overlay"></div>
                <iframe
                    src="https://www.google.com/maps?q=P%C3%B4le+Technologique+El+Ghazala+Ariana+Tunisie&output=embed"
                    width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section><!-- /Contact -->
    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/contact-ticket.js"></script>
</body>

</html>