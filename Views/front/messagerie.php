<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pageTitle = "Messagerie";
$currentPage = "messagerie";


require_once '../../Controllers/front/includes/session.php';


require_once '../../Controllers/front/messagerieC.php';
require_once '../../Services/CorrectionTexte.php';

// Vérifier que l'utilisateur est patient ou médecin
$role = $_SESSION['role'] ?? '';

if (!in_array($role, ['patient', 'medecin'], true)) {
    header('Location: ./login.php');
    exit;
}


// Récupérer l'utilisateur connecté
$idUtilisateur = (int) $_SESSION['id_utilisateur'];

// Initialiser le contrôleur
$ctrl = new messagerieC();

// Initialiser les variables
$idConversation = isset($_GET['id_conversation'])
    ? (int) $_GET['id_conversation']
    : 0;

$listeMessages = [];
$erreurMessage = '';
$contenuSaisi = '';
$resultatCorrection = null;

// Ouvrir ou créer une conversation
if (isset($_GET['id_patient']) && $role === 'medecin') {

// Récupérer l'id_medecin du médecin connecté
    $idMedecin = (int) $ctrl->idMedecinParUtilisateur($idUtilisateur);

    if ($idMedecin > 0) {

        $idPatient = (int) $_GET['id_patient'];

        // Récupérer ou créer la conversation
        $resultat = $ctrl->getOuCreerConversation(
            $idPatient,
            $idMedecin
        );

        if ($resultat !== false) {
            $idConversation = (int) $resultat;
        } else {
            $erreurMessage = "Vous ne pouvez pas contacter ce patient sans rendez-vous confirmé ou terminé.";
        }

    } else {
        $erreurMessage = "Compte médecin introuvable.";
    }
}


// Ouvrir ou créer une conversation côté patient
if (isset($_GET['id_medecin']) && $role === 'patient') {

    $idMedecin = (int) $_GET['id_medecin'];

    $idPatient = $idUtilisateur;

    $resultat = $ctrl->getOuCreerConversation(
        $idPatient,
        $idMedecin
    );

    if ($resultat !== false) {
        $idConversation = (int) $resultat;
    } else {
        $erreurMessage = "Vous ne pouvez pas contacter ce médecin sans rendez-vous confirmé ou terminé.";
    }
}




// Vérifier si une conversation est sélectionnée
if ($idConversation > 0) {

    if ($ctrl->conversationAutorisee(
        $idConversation,
        $idUtilisateur,
        $role
    )) {

        // Envoyer un message
// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['contenu'])) {

    $contenu = trim($_POST['contenu']);
    $action = $_POST['action'] ?? 'envoyer';

    if ($contenu === '') {

        if ($action === 'correction_ajax') {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Veuillez écrire un message.'
            ]);
            exit;
        }

        $erreurMessage = 'Veuillez écrire un message.';

    } elseif ($action === 'correction_ajax') {

        $resultatCorrection = CorrectionTexte::corriger($contenu);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resultatCorrection, JSON_UNESCAPED_UNICODE);
        exit;

    } elseif ($action === 'corriger') {

        $contenuSaisi = $contenu;
        $resultatCorrection = CorrectionTexte::corriger($contenu);

        if (empty($resultatCorrection['success'])) {
            $erreurMessage = $resultatCorrection['error']
                ?? 'Erreur pendant la correction.';
        }

    } elseif ($action === 'envoyer') {

        $ok = $ctrl->envoyerMessage(
            $idConversation,
            $idUtilisateur,
            $contenu
        );

        if ($ok) {
            header('Location: messagerie.php?id_conversation=' . $idConversation);
            exit;
        } else {
            $contenuSaisi = $contenu;
            $erreurMessage = "Impossible d'envoyer le message.";
        }
    }
}
        // Récupérer les messages
        $listeMessages = $ctrl->listeMessages(
            $idConversation,
            $idUtilisateur,
            $role
        );

        // Marquer les messages reçus comme lus
        $ctrl->marquerMessagesLus(
            $idConversation,
            $idUtilisateur,
            $role
        );

    } else {
        $erreurMessage = "Vous n'avez pas accès à cette conversation.";
    }
}

// Récupérer les conversations
$listeConversations = $ctrl->listeConversations(
    $idUtilisateur,
    $role
);

?>
<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">

<?php require_once './includes/navbar.php'; ?>

<main class="main">
    <section class="container py-5">

        <div class="container section-title" data-aos="fade-up">
            <h2>Messagerie</h2>
            <p>Communication entre médecin et patient</p>
        </div>

        <?php if ($erreurMessage !== '') { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($erreurMessage) ?>
            </div>
        <?php } ?>

        <div class="row g-4">

 <!-- Liste des conversations -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Mes conversations</h5>
                    </div>

                    <div class="card-body p-0">
                        <?php if (!empty($listeConversations)) { ?>

                            <?php foreach ($listeConversations as $conversation) { ?>

                                <a
                                    href="messagerie.php?id_conversation=<?= (int)$conversation['id_conversation'] ?>"
                                    class="list-group-item list-group-item-action p-3
                                    <?= $idConversation == $conversation['id_conversation'] ? 'active' : '' ?>"
                                >
                                    <strong>
    <?= htmlspecialchars(
        $role === 'patient'
            ? ($conversation['prenom_medecin'] . ' ' . $conversation['nom_medecin'])
            : ($conversation['prenom_patient'] . ' ' . $conversation['nom_patient'])
    ) ?>
</strong>

                                    <div class="small text-muted">
                                        <?= htmlspecialchars(
                                            $conversation['dernier_message'] ?? 'Aucun message'
                                        ) ?>
                                    </div>
                                </a>

                            <?php } ?>

                        <?php } else { ?>

                            <p class="text-center text-muted p-3 mb-0">
                                Aucune conversation pour le moment.
                            </p>

                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Zone de discussion -->
            <div class="col-lg-8">
                <div class="card shadow-sm">

                    <div class="card-header">
                        <h5 class="mb-0">Discussion</h5>
                    </div>

                    <div class="card-body">

                        <?php if ($idConversation > 0 && $ctrl->conversationAutorisee($idConversation, $idUtilisateur, $role)) { ?>

                            <!-- Affichage des messages -->
                            <div class="mb-4" style="min-height:300px; max-height:450px; overflow-y:auto;">

                                <?php if (!empty($listeMessages)) { ?>

                                    <?php foreach ($listeMessages as $message) { ?>

                                        <?php $estMoi = ((int)$message['id_expediteur'] === $idUtilisateur); ?>

                                        <div class="d-flex mb-3 <?= $estMoi ? 'justify-content-end' : 'justify-content-start' ?>">

                                            <div class="p-3 rounded"
                                                 style="max-width:75%; background:<?= $estMoi ? '#d1e7dd' : '#f1f1f1' ?>;">

                                                <strong>
                                                <?= $message['role'] === 'patient' ? 'Patient' : 'Médecin' ?> :
                                                </strong>

                                                <p class="mb-1">
                                                    <?= nl2br(htmlspecialchars($message['contenu'])) ?>
                                                </p>

                                                <small class="text-muted">
                                                    <?= htmlspecialchars($message['date_envoi']) ?>
                                                </small>

                                            </div>
                                        </div>

                                    <?php } ?>

                                <?php } else { ?>

                                    <p class="text-center text-muted">
                                        Aucun message. Commencez la discussion !
                                    </p>

                                <?php } ?>

                            </div>

<!-- Formulaire d'envoi -->
                           
<form method="POST" action="messagerie.php?id_conversation=<?= $idConversation ?>">

    <div class="input-group">
        <input
            type="text"
            name="contenu"
            class="form-control"
            placeholder="Écrire votre message..."
            value="<?= htmlspecialchars($contenuSaisi, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

<button
    type="button"
    id="btn-corriger"
    class="btn btn-outline-secondary"
    onclick="corrigerTexte()">
    <i class="bi bi-robot"></i> Assistant intelligent
</button>

        <button type="submit" name="action" value="envoyer"
                class="btn btn-primary">
            <i class="bi bi-send"></i> Envoyer
        </button>
    </div>

</form>
<div class="alert alert-info mt-2" id="suggestions-correction" style="display: none;"></div>
                        <?php } else { ?>

                            <div class="text-center text-muted py-5">
                                <i class="bi bi-chat-dots" style="font-size:45px;"></i>
                                <p class="mt-3">
                                    Sélectionnez une conversation pour afficher les messages.
                                </p>
                            </div>

                        <?php } ?>

                    </div>
                </div>
            </div>

        </div>

    </section>
</main>

<?php require_once './includes/footer.php'; ?>

<!-- Vendor JS Files -->
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../assets/vendor/aos/aos.js"></script>
<script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="../assets/js/main.js"></script>
<script src="../assets/js/dark-mode.js"></script>   

<!-- Fonction de correction -->
<script>
function appliquerCorrection(debut, fin, suggestion) {
    const champ = document.querySelector('input[name="contenu"]');

    if (!champ) return;

    const texte = champ.value;

    champ.value =
        texte.substring(0, debut) +
        suggestion +
        texte.substring(fin);

    const difference = suggestion.length - (fin - debut);

    document.querySelectorAll('.suggestion-correction').forEach(bouton => {
        let d = Number(bouton.dataset.debut);
        let f = Number(bouton.dataset.fin);

        if (d === debut && f === fin) {
            bouton.disabled = true;
        } else if (d >= fin) {
            bouton.dataset.debut = d + difference;
            bouton.dataset.fin = f + difference;

            bouton.setAttribute(
                'onclick',
                `appliquerCorrection(${d + difference}, ${f + difference}, ${JSON.stringify(bouton.textContent.trim())})`
            );
        }
    });

    champ.focus();
}
async function corrigerTexte() {
    const champ = document.querySelector('input[name="contenu"]');
    const zone = document.getElementById('suggestions-correction');

    if (!champ || !zone) return;
zone.style.display = 'block';
zone.textContent = 'Correction en cours...';

    const donnees = new FormData();
    donnees.append('contenu', champ.value);
    donnees.append('action', 'correction_ajax');

    try {
        const reponse = await fetch(window.location.href, {
            method: 'POST',
            body: donnees
        });
const texteReponse = await reponse.text();
console.log(texteReponse);
const resultat = JSON.parse(texteReponse);
        

        zone.innerHTML = '';

        if (!resultat.success) {
            zone.textContent = resultat.error || 'Erreur de correction.';
            return;
        }

        if (!resultat.erreurs || resultat.erreurs.length === 0) {
            zone.textContent = 'Aucune faute détectée !';
            return;
        }

        const titre = document.createElement('strong');
        titre.textContent = 'Suggestions de correction :';
        zone.appendChild(titre);

        resultat.erreurs.forEach(erreur => {
            const ligne = document.createElement('div');
            ligne.className = 'mt-2';

            const message = document.createElement('span');
            message.textContent = erreur.message;
            ligne.appendChild(message);

            (erreur.suggestions || []).forEach(suggestion => {
                const bouton = document.createElement('button');
                bouton.type = 'button';
                bouton.className = 'btn btn-sm btn-outline-success ms-2';
                bouton.textContent = suggestion;
bouton.classList.add('suggestion-correction');
bouton.dataset.debut = erreur.debut;
bouton.dataset.fin = erreur.fin;

bouton.addEventListener('click', () => {
    appliquerCorrection(
        Number(bouton.dataset.debut),
        Number(bouton.dataset.fin),
        suggestion
    );
});

                ligne.appendChild(bouton);
            });

            zone.appendChild(ligne);
        });

    } catch (erreur) {
        zone.textContent = 'Erreur pendant la correction.';
    }
}
</script>

</body>
</html>