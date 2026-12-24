<?php
$pageTitle = "Mes notifications";
$currentPage = "notifications";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/notifications/NotificationController.php';

if (empty($_SESSION['id_utilisateur'])) {
    header('Location: login.php');
    exit;
}

$service = new NotificationController();
$notifications = $service->pourUtilisateur((int) $_SESSION['id_utilisateur'], 50);
$esc = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<?php require './includes/head.php'; ?>
<body class="index-page">
<?php require './includes/navbar.php'; ?>
<main class="main">
    <section class="section">
        <div class="container" style="padding-top:110px">
            <div class="section-title">
                <h2>Mes notifications</h2>
                <p>Retrouvez les alertes, réponses et changements de statut concernant votre compte.</p>
            </div>
            <?php if (!$notifications): ?>
                <div class="alert alert-light">Vous n'avez aucune notification pour le moment.</div>
            <?php else: ?>
                <?php foreach ($notifications as $notification): ?>
                    <a class="text-decoration-none" href="notification_lire.php?id=<?= (int) $notification['id_notification'] ?>">
                        <div class="card border-0 shadow-sm mb-3 <?= empty($notification['lue']) ? 'border-start border-primary border-4' : '' ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <h5 class="mb-1 text-dark"><?= $esc($notification['titre']) ?></h5>
                                    <?php if (empty($notification['lue'])): ?><span class="badge bg-primary">Non lue</span><?php else: ?><span class="badge bg-secondary">Lue</span><?php endif; ?>
                                </div>
                                <p class="mb-2 text-dark"><?= nl2br($esc($notification['message'])) ?></p>
                                <small class="text-muted"><?= $esc(date('d/m/Y H:i', strtotime($notification['date_creation']))) ?></small>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require './includes/footer.php'; ?>
<?php require './includes/scripts.php'; ?>
</body>
</html>
