<?php
$pageTitle = "Details dun Ticket";
$currentPage = "liste_tickets";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/ticketC.php';
require_once '../../Controllers/front/ticketMessageC.php';
require_once '../../Controllers/front/medecinC.php';
require_once '../../Controllers/front/pharmacieC.php';


// admin kahaw ichouf page
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php'); 
    exit;
} 

$ctrl = new ticketC(); $msgCtrl = new ticketMessageC();
$erreurs = [];
$id = (int) ($_GET['id'] ?? 0);
$ticket = $ctrl->affTicket($id);
$compte = null;
$pro = null;
$compteExistant = null;
if ($ticket['id_utilisateur'] !== null) {
    $compte = (new utilisateurC())->affUtilisateur($ticket['id_utilisateur']);
    if ($compte && $compte['role'] === 'medecin') {
        $pro = (new medecinC())->affMedecin($ticket['id_utilisateur']);
    } else if ($compte && $compte['role'] === 'pharmacie') {
        $pro = (new pharmacieC())->affPharmacie($ticket['id_utilisateur']);
    }
} else { //si nest pas connecter mais il a un compte avec cet email 
    $compteExistant = $ctrl->compteParEmail($ticket['email']);
}
if(!$ticket){
    header('Location: liste_tickets.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if (isset($_POST['statut'])){ //modif de statut
        $ctrl->changerStatut($id, $_POST['statut']);
        header("Location: detail_ticket.php?id=" . $id);
        exit;
    } else if (isset($_POST['assigne_a'])){ //assigne
        $ctrl->assignerTicket($id, $_POST['assigne_a']);
        header("Location: detail_ticket.php?id=" . $id);
        exit;
    } else { //repns msg
        $erreurs = $msgCtrl->repondreAdmin($_POST, $ticket);
        if (empty($erreurs)) {
            header("Location: detail_ticket.php?id=" . $id);
            exit;
        }
    }
}

$admins = $ctrl->listeAdmins();
$ctrl->marquerLuAdmin($id);
$messages = $msgCtrl->listeMessages($id);

$statutsCompte = [
    'actif' => 'success',
    'en_attente' => 'warning'
];
$roles = [
    'admin' => ['Administrateur', 'danger'],
    'patient' => ['Patient', 'primary'],
    'medecin' => ['Médecin', 'info'],
    'pharmacie' => ['Pharmacie', 'secondary']
];
$statuts = [
    'nouvelle' => ['Nouvelle', 'secondary'],
    'en_cours' => ['En cours', 'warning'],
    'resolue'  => ['Résolue', 'success']
];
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
                                <h1 class="mb-0 fs-3">Details d'un ticket</h1>
                            </div>
                            <div class="col-sm-6">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb float-sm-end">
                                        <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">details tickets</li>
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
                            <div class="row">

                                <!-- le chat -->
                                <div class="col-lg-8">
                                    <div class="chat mb-4">
                                        <div class="chat-entete">
                                            <div class="chat-avatar"><i class="bi bi-person-fill" aria-hidden="true"></i></div>
                                            <div class="chat-titre">
                                                <strong><?= htmlspecialchars($ticket['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                <small><?= htmlspecialchars($ticket['sujet'], ENT_QUOTES, 'UTF-8') ?></small>
                                            </div>
                                            <span class="badge text-bg-<?= $statuts[$ticket['statut']][1] ?>"><?= $statuts[$ticket['statut']][0] ?></span>
                                        </div>

                                        <div class="chat-corps" id="chatCorps">
                                            <?php $jourPrec = ''; ?>
                                            <?php foreach ($messages as $m): ?>
                                                <?php
                                                $estAdmin = ($m['auteur'] === 'admin');
                                                $jour = date('Y-m-d', strtotime($m['date_envoi']));
                                                ?>
                                                <?php if ($jour !== $jourPrec): ?>
                                                    <div class="chat-jour">
                                                        <span><?= $jour === date('Y-m-d') ? "Aujourd'hui" : date('d/m/Y', strtotime($jour)) ?></span>
                                                    </div>
                                                    <?php $jourPrec = $jour; ?>
                                                <?php endif; ?>

                                                <!-- chat-client = bulle a droite (verte), chat-equipe = bulle a gauche (grise) -->
                                                <div class="chat-ligne <?= $estAdmin ? 'chat-client' : 'chat-equipe' ?>">
                                                    <div class="chat-bulle">
                                                        <span class="chat-auteur">
                                                            <?= $estAdmin ? htmlspecialchars(trim(($m['prenom'] ?? '') . ' ' . ($m['nom'] ?? '')) ?: 'Administrateur', ENT_QUOTES, 'UTF-8') : htmlspecialchars($ticket['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                        </span>
                                                        <?= nl2br(htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8')) ?>
                                                        <span class="chat-heure"><?= date('H:i', strtotime($m['date_envoi'])) ?></span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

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

                                            <form action="" method="post" id="formu">
                                                <label class="visually-hidden" for="suiviMessage">Réponse</label>
                                                <span class="err"></span>
                                                <div class="input-group">
                                                    <textarea id="suiviMessage" name="message" class="form-control" rows="1"
                                                        placeholder="Écrire une réponse..."><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                                    <button type="submit" class="chat-envoyer" aria-label="Envoyer la réponse">
                                                        <i class="bi bi-send-fill" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- infos du demandeur -->
                                <div class="col-lg-4">
                                    <div class="card mb-3">
                                        <div class="card-header"><h3 class="card-title">Demandeur</h3></div>
                                        <div class="card-body">
                                            <p class="mb-1"><strong><?= htmlspecialchars($ticket['nom'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                                            <p class="mb-1"><i class="bi bi-envelope me-1" aria-hidden="true"></i><?= htmlspecialchars($ticket['email'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <p class="mb-1"><i class="bi bi-telephone me-1" aria-hidden="true"></i><?= $ticket['telephone'] ? htmlspecialchars($ticket['telephone'], ENT_QUOTES, 'UTF-8') : 'Non renseigné' ?></p>
                                            <p class="mb-1">
                                                <?php if ($ticket['id_utilisateur'] === null) { ?>
                                                    <span class="badge text-bg-dark">Visiteur non connecté</span>
                                                <?php } else { ?>
                                                    <span class="badge text-bg-success">Compte connecté</span>
                                                <?php } ?>
                                            </p>
                                            <p class="small text-body-secondary mb-0">
                                                Demande créée le <?= date('d/m/Y à H:i', strtotime($ticket['date_creation'])) ?>
                                            </p>
                                        </div>
                                    </div>
<?php if ($compte): ?>
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Compte du demandeur</h3></div>
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="../<?= htmlspecialchars($compte['photo_profil_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    alt="Photo de profil" class="rounded-circle" width="56" height="56" style="object-fit: cover;">
                <div>
                    <strong><?= htmlspecialchars($compte['prenom'] . ' ' . $compte['nom'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                    <span class="badge text-bg-<?= $roles[$compte['role']][1] ?>"><?= $roles[$compte['role']][0] ?></span>
                    <span class="badge text-bg-<?= $statutsCompte[$compte['statut']] ?? 'secondary' ?>">
                        <?= htmlspecialchars($compte['statut'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            </div>

            <ul class="list-unstyled small mb-3">
                <li><i class="bi bi-calendar-check me-1" aria-hidden="true"></i>
                    Membre depuis le <?= date('d/m/Y', strtotime($compte['date_creation'])) ?></li>
                <?php if (!empty($compte['derniere_connexion'])): ?>
                    <li><i class="bi bi-clock-history me-1" aria-hidden="true"></i>
                        Dernière connexion le <?= date('d/m/Y à H:i', strtotime($compte['derniere_connexion'])) ?></li>
                <?php endif; ?>
                <?php if ($pro && $compte['role'] === 'medecin'): ?>
                    <li><i class="bi bi-heart-pulse me-1" aria-hidden="true"></i>
                        <?= htmlspecialchars($pro['specialite'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($pro['ville'], ENT_QUOTES, 'UTF-8') ?></li>
                <?php elseif ($pro && $compte['role'] === 'pharmacie'): ?>
                    <li><i class="bi bi-shop me-1" aria-hidden="true"></i>
                        <?= htmlspecialchars($pro['nom_officine'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($pro['ville'], ENT_QUOTES, 'UTF-8') ?></li>
                <?php endif; ?>
            </ul>

            <a href="modif_user.php?id=<?= (int) $compte['id_utilisateur'] ?>" class="btn btn-outline-primary w-100">
                <i class="bi bi-person-gear me-1" aria-hidden="true"></i> Gérer ce compte
            </a>
        </div>
    </div>
<?php elseif ($compteExistant): ?>
    <div class="alert alert-info mb-3">
        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
        Ce visiteur n'est pas connecté, mais un compte existe avec cet e-mail
        (<?= $roles[$compteExistant['role']][0] ?>) :
        <a href="modif_user.php?id=<?= (int) $compteExistant['id_utilisateur'] ?>">voir le compte</a>
    </div>
<?php endif; ?>
                                    <div class="card">
                                        <div class="card-body">
                                            <form action="" method="post">
                                                <?php if ($ticket['statut'] !== 'resolue') { ?>
                                                    <input type="hidden" name="statut" value="resolue">
                                                    <button type="submit" class="btn btn-success w-100">
                                                        <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Marquer comme résolue
                                                    </button>
                                                <?php } else { ?>
                                                    <input type="hidden" name="statut" value="en_cours">
                                                    <button type="submit" class="btn btn-outline-warning w-100">
                                                        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i> Rouvrir la demande
                                                    </button>
                                                <?php } ?>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card mt-3">
                                        <div class="card-header"><h3 class="card-title">Assignation</h3></div>
                                        <div class="card-body">
                                            <form action="" method="post">
                                                <label class="form-label small" for="assigne_a">Assignée à</label>
                                                <select name="assigne_a" id="assigne_a" class="form-select mb-3">
                                                    <option value="">Non assignée</option>
                                                    <?php foreach ($admins as $a): ?>
                                                        <option value="<?= $a['id_utilisateur'] ?>"
                                                            <?= $ticket['id_admin_assigne'] == $a['id_utilisateur'] ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                            <?= $a['id_utilisateur'] == $_SESSION['id_utilisateur'] ? ' (moi)' : '' ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bi bi-person-check me-1" aria-hidden="true"></i> Assigner
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!--end::Container-->
                </div>
            <!--end::App Content-->
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>
    <?php require_once './includes/scripts.php'; ?>
    <script src="../assets/js/suivi-ticket.js"></script>
    <script src="../assets/js/ticket-live.js"></script>
</body>

</html>