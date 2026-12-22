<?php
$pageTitle = "Suivi ticket";
$currentPage = "suivi";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ticketC.php';
require_once '../../Controllers/front/ticketMessageC.php';

$erreurs = [];
$ctrl = new ticketC();
$msgCtrl = new ticketMessageC();
$token = $_GET['token'] ?? '';

$ticket = $ctrl->affTicketParToken($token);
if($ticket && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $erreurs = $msgCtrl->repondreClient($_POST, $ticket);
    if(empty($erreurs)){
        header("Location: suivi.php?token=" . $token);
        exit;
    }
}
if($ticket){
    $ctrl->marquerLuClient($ticket['id_ticket']);
    $messages = $msgCtrl->listeMessages($ticket['id_ticket']);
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
                <div class="heading py-3">
                    <div class="container">
                        <div class="row d-flex justify-content-center text-center">
                            <div class="col-lg-8">
                                <h1 class="heading-title fs-3 mb-0">Suivi de ma demande</h1>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="breadcrumbs">
                    <div class="container">
                        <ol>
                            <li><a href="index.php">Accueil</a></li>
                            <li><a href="profile.php">Profil</a></li>
                            <li class="current">Suivi</li>
                        </ol>
                    </div>
                </nav>
            </div>
        <!-- Fin titre -->
        <section id="suivi" class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                    <?php if (!$ticket): ?>
                        <div class="alert alert-warning">
                            Ce lien n'est pas valide ou la demande n'existe plus.
                            <a href="contact.php">Envoyer une nouvelle demande</a>
                        </div>
                    <?php else: ?>
                        <?php
                        $statuts = [
                            'nouvelle' => ['Nouvelle', 'bg-secondary'],
                            'en_cours' => ['En cours', 'bg-warning text-dark'],
                            'resolue'  => ['Résolue', 'bg-success'],
                        ];
                        $jourPrec = '';
                        ?>
                        <div class="chat">

                            <!-- en-tete -->
                            <div class="chat-entete">
                                <div class="chat-avatar"><i class="bi bi-heart-pulse-fill" aria-hidden="true"></i></div>
                                <div class="chat-titre">
                                    <strong>Équipe Carthage Santé</strong>
                                    <small><?= htmlspecialchars($ticket['sujet'], ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                                <span class="badge <?= $statuts[$ticket['statut']][1] ?>"><?= $statuts[$ticket['statut']][0] ?></span>
                            </div>

                            <!-- messages -->
                            <div class="chat-corps" id="chatCorps">
                                <?php foreach ($messages as $m): ?>
                                    <?php
                                    $estClient = ($m['auteur'] === 'client');
                                    $jour = date('Y-m-d', strtotime($m['date_envoi']));
                                    ?>
                                    <?php if ($jour !== $jourPrec): ?>
                                        <div class="chat-jour">
                                            <span><?= $jour === date('Y-m-d') ? "Aujourd'hui" : date('d/m/Y', strtotime($jour)) ?></span>
                                        </div>
                                        <?php $jourPrec = $jour; ?>
                                    <?php endif; ?>

                                    <div class="chat-ligne <?= $estClient ? 'chat-client' : 'chat-equipe' ?>">
                                        <div class="chat-bulle">
                                            <?php if (!$estClient): ?>
                                                <span class="chat-auteur">L'admin:</span>
                                                <span class="chat-auteur"><?= htmlspecialchars($m['prenom'] ?: 'Équipe Carthage Santé', ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endif; ?>
                                            <?= nl2br(htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8')) ?>
                                            <span class="chat-heure"><?= date('H:i', strtotime($m['date_envoi'])) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- saisie -->
                            <div class="chat-saisie">
                                <?php if (!empty($erreurs)): ?>
                                    <div class="alert alert-danger py-2" role="alert">
                                        <ul class="mb-0">
                                            <?php foreach ($erreurs as $err): ?>
                                                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if ($ticket['statut'] === 'resolue'): ?>
                                    <p class="chat-note">Cette demande est marquée comme résolue. Écrire un nouveau message la rouvrira.</p>
                                <?php endif; ?>

                                <form action="" method="post" id="formu">
                                    <label class="visually-hidden" for="suiviMessage">Message</label>
                                    <span class="err"></span>
                                    <div class="input-group">
                                        <textarea id="suiviMessage" name="message" class="form-control" rows="1"
                                            placeholder="Écrire un message..."><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                        <button type="submit" class="chat-envoyer" aria-label="Envoyer le message">
                                            <i class="bi bi-send-fill" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>



    </main>
    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/suivi-ticket.js"></script>
    <script src="../assets/js/ticket-live.js"></script>
</body>

</html>