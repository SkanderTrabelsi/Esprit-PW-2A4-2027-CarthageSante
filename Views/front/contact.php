<?php
$pageTitle = "Contact";
$currentPage = "contact";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/mailC.php';

// ---------- echappement HTML ----------
if (!function_exists('h')) {
    function h($t) {
        return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
    }
}

// ---------- valeurs du formulaire et erreurs ----------
$nom = '';
$email = '';
$sujet = '';
$message = '';
$erreurs = [];
$echecEnvoi = false;
$envoye = isset($_GET['envoye']); // message de succes apres redirection

// ---------- traitement du formulaire (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // controle de saisie PHP (meme regles que le JavaScript)
    if (mb_strlen($nom) < 3 || mb_strlen($nom) > 60) {
        $erreurs['nom'] = "Le nom doit contenir entre 3 et 60 caractères.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Adresse email invalide.";
    }
    if (mb_strlen($sujet) < 3 || mb_strlen($sujet) > 100) {
        $erreurs['sujet'] = "Le sujet doit contenir entre 3 et 100 caractères.";
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $erreurs['message'] = "Le message doit contenir entre 10 et 1000 caractères.";
    }

    // si tout est correct : envoi d'un email a l'equipe (mailC existant)
    if (empty($erreurs)) {
        $env = @parse_ini_file(__DIR__ . '/../../.env');
        $destinataire = $env['MAIL_USER'] ?? '';

        $contenu = '<h3>Nouveau message depuis le formulaire de contact</h3>'
            . '<p><strong>Nom :</strong> ' . h($nom) . '</p>'
            . '<p><strong>Email :</strong> ' . h($email) . '</p>'
            . '<p><strong>Sujet :</strong> ' . h($sujet) . '</p>'
            . '<p><strong>Message :</strong><br>' . nl2br(h($message)) . '</p>';

        if ($destinataire !== '' && (new mailC())->envoyer($destinataire, '[Contact] ' . $sujet, $contenu)) {
            header('Location: contact.php?envoye=1'); // Post-Redirect-Get
            exit;
        }
        $echecEnvoi = true;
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
        </div><!-- Fin titre -->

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
                            <?php if ($envoye) { ?>
                                <div class="alert alert-success">Votre message a bien été envoyé. Merci !</div>
                            <?php } ?>
                            <?php if ($echecEnvoi) { ?>
                                <div class="alert alert-danger">L'envoi a échoué. Réessayez plus tard ou écrivez-nous directement par email.</div>
                            <?php } ?>

                            <!-- novalidate : la validation est faite par notre JavaScript puis par PHP -->
                            <form action="contact.php" method="post" id="formContact" novalidate>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="nom" id="nom"
                                            placeholder="Votre nom" value="<?= h($nom) ?>">
                                        <small class="text-danger" id="err_nom"><?= h($erreurs['nom'] ?? '') ?></small>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="email" class="form-control" name="email" id="email"
                                            placeholder="Votre email" value="<?= h($email) ?>">
                                        <small class="text-danger" id="err_email"><?= h($erreurs['email'] ?? '') ?></small>
                                    </div>

                                    <div class="col-12">
                                        <input type="text" class="form-control" name="sujet" id="sujet"
                                            placeholder="Sujet" value="<?= h($sujet) ?>">
                                        <small class="text-danger" id="err_sujet"><?= h($erreurs['sujet'] ?? '') ?></small>
                                    </div>

                                    <div class="col-12">
                                        <textarea class="form-control" name="message" id="message"
                                            placeholder="Votre message" rows="6"><?= h($message) ?></textarea>
                                        <small class="text-danger" id="err_message"><?= h($erreurs['message'] ?? '') ?></small>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-submit">Envoyer le message</button>
                                    </div>
                                </div>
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

    <!-- ===== Controle de saisie JavaScript (memes regles que PHP) ===== -->
    <script>
        (function () {
            var form = document.getElementById('formContact');
            var dejaEssaye = false; // les erreurs se mettent a jour en direct apres le 1er essai

            // affiche (ou efface) le message d'erreur d'un champ
            function afficherErreur(id, texte) {
                document.getElementById('err_' + id).textContent = texte;
            }

            // verifie tous les champs, retourne true si tout est correct
            function verifier() {
                var ok = true;
                var nom = document.getElementById('nom').value.trim();
                var email = document.getElementById('email').value.trim();
                var sujet = document.getElementById('sujet').value.trim();
                var message = document.getElementById('message').value.trim();

                if (nom.length < 3 || nom.length > 60) { afficherErreur('nom', 'Le nom doit contenir entre 3 et 60 caractères.'); ok = false; }
                else { afficherErreur('nom', ''); }

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { afficherErreur('email', 'Adresse email invalide.'); ok = false; }
                else { afficherErreur('email', ''); }

                if (sujet.length < 3 || sujet.length > 100) { afficherErreur('sujet', 'Le sujet doit contenir entre 3 et 100 caractères.'); ok = false; }
                else { afficherErreur('sujet', ''); }

                if (message.length < 10 || message.length > 1000) { afficherErreur('message', 'Le message doit contenir entre 10 et 1000 caractères.'); ok = false; }
                else { afficherErreur('message', ''); }

                return ok;
            }

            // a l'envoi : on bloque si une erreur existe
            form.addEventListener('submit', function (e) {
                dejaEssaye = true;
                if (!verifier()) { e.preventDefault(); }
            });
            // apres le 1er essai : verification a chaque frappe
            form.addEventListener('input', function () {
                if (dejaEssaye) { verifier(); }
            });
        })();
    </script>

</body>

</html>