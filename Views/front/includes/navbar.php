<?php
if (!isset($currentPage)) {
    $currentPage = '';
}

if (!function_exists('navActive')) {
    function navActive($page, $currentPage) {
        return $page === $currentPage ? 'active' : '';
    }
}

$isLoggedIn = !empty($_SESSION['id_utilisateur']);
$role = $_SESSION['role'] ?? '';
$nbAttente = 0;

if ($isLoggedIn && in_array($role, ['medecin', 'patient'], true)) {
    require_once __DIR__ . '/../../../Controllers/front/rendez_vousC.php';
    $ctrlBadge = new rendez_vousC();
    $userId = (int) $_SESSION['id_utilisateur'];

    if ($role === 'medecin') {
        $idMedecin = $ctrlBadge->idMedecinParUtilisateur($userId);
        if (!empty($idMedecin)) {
            $nbAttente = (int) $ctrlBadge->nombreEnAttenteMedecin((int) $idMedecin);
        }
    } else {
        $nbAttente = (int) $ctrlBadge->nombreAVenirPatient($userId);
    }
}

$prenom = htmlspecialchars((string) ($_SESSION['prenom'] ?? ''), ENT_QUOTES, 'UTF-8');
$nom = htmlspecialchars((string) ($_SESSION['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
$nomComplet = trim($prenom . ' ' . $nom);
$photoRaw = trim((string) ($_SESSION['photo'] ?? ''));
$photoSrc = $photoRaw !== '' ? '../' . ltrim($photoRaw, '/') : '../assets/img/default-avatar.png';
$photoSafe = htmlspecialchars($photoSrc, ENT_QUOTES, 'UTF-8');
$dateCreationRaw = $_SESSION['date_creation'] ?? '';
$dateCreationSafe = !empty($dateCreationRaw) ? htmlspecialchars(date('d/m/Y', strtotime((string) $dateCreationRaw)), ENT_QUOTES, 'UTF-8') : '';
?>
<header id="header" class="header fixed-top">

    <div class="branding d-flex align-items-center">

        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="index.php" class="logo d-flex align-items-center">
                <h1 class="sitename">Carthage Santé</h1>
            </a> 

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="liste_medecins.php" class="<?php echo navActive('liste_medecins', $currentPage); ?>">Médecins</a></li>
                    <li><a href="liste_pharmacie.php" class="<?php echo navActive('liste_pharmacie', $currentPage); ?>">Pharmacies</a></li>
                    <li><a href="recherche_medicament.php" class="<?php echo navActive('recherche_medicament', $currentPage); ?>">Médicaments</a></li>
                    <li><a href="don_sang.php" class="<?php echo navActive('don_sang', $currentPage); ?>">Don de sang</a></li>
                    <li><a href="forum.php" class="<?php echo navActive('forum', $currentPage); ?>">Forum</a></li>
                    <li><a href="contact.php" class="<?php echo navActive('contact', $currentPage); ?>">Contact</a></li>
                    <li><a href="about.php" class="<?php echo navActive('about', $currentPage); ?>">À propos</a></li>
                    <li>
                        <button type="button" id="btn-theme" class="nav-theme-btn" aria-label="Activer le mode sombre">
                            <i class="bi bi-moon-fill" id="icone-theme" aria-hidden="true"></i>
                        </button>
                    </li>
                    <!-- Liens patient -->
                                       <?php
                    // nombre affiche dans le badge a cote du nom :
                    // medecin = rdv en attente, patient = rdv confirmes a venir
                    $nbAttente = 0;
                    if (!empty($_SESSION['id_utilisateur']) && in_array(($_SESSION['role'] ?? ''), ['medecin', 'patient'])) {
                        require_once __DIR__ . '/../../../Controllers/front/rendez_vousC.php';
                        $ctrlBadge = new rendez_vousC();
                        if ($_SESSION['role'] === 'medecin') {
                            $nbAttente = $ctrlBadge->nombreEnAttenteMedecin($ctrlBadge->idMedecinParUtilisateur((int) $_SESSION['id_utilisateur']));
                        } else {
                            $nbAttente = $ctrlBadge->nombreAVenirPatient((int) $_SESSION['id_utilisateur']);
                        }
                    }
                    ?>

                    <!-- drop down user -->
                        <?php if (! empty($_SESSION['id_utilisateur'])): ?>
                            <li class="dropdown nav-user-dropdown">
                                <a href="#" class="nav-user-trigger <?php echo navActive('profile', $currentPage); ?>">
                                    <span class="nav-user-badge">
                                        <img src="../<?php echo($_SESSION['photo']) ?>" alt="<?php echo($_SESSION['nom']) ?>" class="nav-user-avatar">
                                        <span class="nav-user-name"><?php echo($_SESSION['prenom'] .' '. $_SESSION['nom']) ?></span>
                                        <?php if ($nbAttente > 0): ?><span class="badge bg-danger rounded-pill ms-2" title="<?= $_SESSION['role'] === 'medecin' ? 'Rendez-vous en attente' : 'Rendez-vous à venir' ?>"><?= $nbAttente ?></span><?php endif; ?>
                                    </span>
                                    <i class="bi bi-chevron-down toggle-dropdown"></i>
                                </a>
                                <ul class="nav-user-menu">
                                    <li class="nav-user-header">
                                        <img src="../<?php echo($_SESSION['photo']) ?>" alt="<?php echo($_SESSION['nom']) ?>" class="nav-user-avatar-lg">
                                        <div>
                                            <strong><?php echo($_SESSION['prenom'] .' '. $_SESSION['nom']) ?></strong>
                                            <small>Membre depuis le <?php echo( date('d/m/Y', strtotime($_SESSION['date_creation']))) ?></small>
                                        </div>
                                    </li>
                                    <li><a href="profile.php?id=<?php echo($_SESSION['id_utilisateur']) ?>" class="<?php echo navActive('profile', $currentPage); ?>"><i class="bi bi-person me-2"></i>Profil</a></li>
                                    <?php if (in_array($_SESSION['role'] ?? '', ['patient', 'admin'], true)): ?>
                                        <li><a href="alertes.php"><i class="bi bi-exclamation-triangle me-2"></i>Alertes d'urgence</a></li>
                                        <li><a href="equipements.php"><i class="bi bi-box-seam me-2"></i>Mes équipements</a></li>
                                        <li><a href="reclamations.php"><i class="bi bi-chat-square-text me-2"></i>Réclamations</a></li>
                                    <?php endif; ?>
                                    <?php if (($_SESSION['role'] ?? '') === 'medecin'): ?>
                                        <li><a href="espace_medecin.php#urgences-affectees"><i class="bi bi-clipboard2-pulse me-2"></i>Urgences affectées</a></li>
                                    <?php endif; ?>
                                    <?php
                                    $nbNotifications = 0;
                                    if (!empty($_SESSION['id_utilisateur'])) {
                                        require_once __DIR__ . '/../../../Controllers/front/notifications/NotificationController.php';
                                        try {
                                            $nbNotifications = (new NotificationController())->nombreNonLues((int) $_SESSION['id_utilisateur']);
                                        } catch (Throwable $e) {
                                            $nbNotifications = 0;
                                        }
                                    }
                                    ?>
                                    <li><a href="notifications.php"><i class="bi bi-bell me-2"></i>Notifications
                                        <?php if ($nbNotifications > 0): ?><span class="badge bg-danger rounded-pill ms-1"><?= $nbNotifications ?></span><?php endif; ?>
                                    </a></li>
                                    <!-- liens patient : dans le menu deroulant -->
                                    <?php if ($_SESSION['role'] === 'patient'): ?>
                                        <li><a href="liste_rdv.php" class="<?php echo navActive('liste_rdv', $currentPage); ?>"><i class="bi bi-calendar-check me-2"></i>Mes rendez-vous
                                         <?php if ($nbAttente > 0): ?><span class="badge bg-danger rounded-pill ms-1" title="Rendez-vous à venir"><?= $nbAttente ?></span><?php endif; ?>
                                          </a></li>
                                        <li><a href="mes_ordonnances.php" class="<?php echo navActive('mes_ordonnances', $currentPage); ?>"><i class="bi bi-file-earmark-medical me-2"></i>Mes ordonnances</a></li>
                                        <li><a href="mes_reservations.php" class="<?php echo navActive('mes_reservations', $currentPage); ?>"><i class="bi bi-capsule me-2"></i>Mes réservations</a></li>
                                    <?php endif; ?>
                                    <?php if ($_SESSION['role'] === 'admin'){ ?>
                                        <li><a href="../back/index.php"><i class="bi bi-speedometer2 me-2"></i>Backoffice</a></li>
                                    <?php }if ($_SESSION['role'] === 'medecin'){ ?>
                                        <li><a href="espace_medecin.php"><i class="bi bi-speedometer2 me-2"></i>Espace pro</a></li>
                                    <?php }if ($_SESSION['role'] === 'pharmacie'){
                                        //nombre en attente (pour le badge)
                                        require_once __DIR__ . '/../../../Controllers/front/reservationC.php';
                                        require_once __DIR__ . '/../../../Controllers/front/pharmacieC.php';
                                        $idp = (new pharmacieC())->affPharmacie((int) $_SESSION['id_utilisateur']);
                                        $listeReservations = (new reservationC())->listeReservationsPharmacie($idp['id_pharmacie'])->fetchAll();
                                        $nbAttenteResa = 0;
                                        foreach ($listeReservations as $res) {
                                            if ($res['statut'] === 'en_attente') {
                                                $nbAttenteResa++;
                                            }
                                        }
                                        ?>
                                        <li>
                                            <a href="espace_pharmacie.php">
                                                <i class="bi bi-speedometer2 me-2"></i>Espace pro
                                                <?php if ($nbAttenteResa > 0): ?>
                                                    <span class="badge bg-danger rounded-pill ms-1" title="Réservations en attente"><?= $nbAttenteResa ?></span>
                                                <?php endif; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <li><a href="logout.php" class="nav-logout-link"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>


                                </ul>
                            </li>
                        <?php else: ?>
                            <li>
                                <a href="login.php" class="nav-login-pill <?php echo navActive('login', $currentPage); ?>">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                                </a>
                            </li>
                        <?php endif; ?>
                    <!-- wfe drop down -->
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>

    </div>

</header>