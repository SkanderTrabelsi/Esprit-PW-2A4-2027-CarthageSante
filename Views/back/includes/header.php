<?php
$notificationsBack=[];$notificationsNonLuesBack=0;
if(!empty($_SESSION['id_utilisateur'])){
    require_once __DIR__ . '/../../../Controllers/front/notifications/NotificationController.php';
    try{$notificationServiceBack=new NotificationController();$notificationsBack=$notificationServiceBack->pourUtilisateur((int)$_SESSION['id_utilisateur'],8);$notificationsNonLuesBack=$notificationServiceBack->nombreNonLues((int)$_SESSION['id_utilisateur']);}catch(Throwable $e){error_log('Notifications backoffice: '.$e->getMessage());}
}
?>
<nav class="app-header navbar navbar-expand">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </a>
      </li>

      <li class="nav-item d-none d-md-block">
        <a href="../front/index.php" class="nav-link">
          <i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i>
          Acceder au site
        </a>
      </li>

    </ul>
    <!--end::Start Navbar Links-->



    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      


      <!-- Notifications réelles de l'utilisateur connecté -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Notifications">
          <i class="bi bi-bell-fill"></i>
          <?php if($notificationsNonLuesBack>0): ?><span class="navbar-badge badge text-bg-warning"><?= (int)$notificationsNonLuesBack ?></span><?php endif; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end" style="max-height:420px;overflow:auto">
          <span class="dropdown-item dropdown-header"><?= (int)$notificationsNonLuesBack ?> notification(s) non lue(s)</span>
          <div class="dropdown-divider"></div>
          <?php if(!$notificationsBack): ?><span class="dropdown-item text-muted">Aucune notification.</span><?php endif; ?>
          <?php foreach($notificationsBack as $nb): ?>
            <a href="../front/notification_lire.php?id=<?= (int)$nb['id_notification'] ?>" class="dropdown-item text-wrap" style="<?= empty($nb['lue'])?'font-weight:700;':'' ?>">
              <strong><?= htmlspecialchars($nb['titre'],ENT_QUOTES,'UTF-8') ?></strong><br>
              <small><?= htmlspecialchars($nb['message'],ENT_QUOTES,'UTF-8') ?></small><br>
              <small class="text-secondary"><?= htmlspecialchars(date('d/m/Y H:i',strtotime($nb['date_creation'])),ENT_QUOTES,'UTF-8') ?></small>
            </a><div class="dropdown-divider"></div>
          <?php endforeach; ?>
        </div>
      </li>

      <!--begin::Fullscreen Toggle-->
        <li class="nav-item">
          <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
          </a>
        </li>
      <!--end::Fullscreen Toggle-->

      <!--begin::Color Mode Toggle (#6010)-->
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
            <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
            <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
            <li>
              <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light"
                aria-pressed="false">
                <i class="bi bi-sun-fill me-2"></i>
                Jour
                <i class="bi bi-check-lg ms-auto d-none"></i>
              </button>
            </li>
            <li>
              <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark"
                aria-pressed="false">
                <i class="bi bi-moon-fill me-2"></i>
                Nuit
                <i class="bi bi-check-lg ms-auto d-none"></i>
              </button>
            </li>
            <li>
              <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto"
                aria-pressed="true">
                <i class="bi bi-circle-half me-2"></i>
                Auto
                <i class="bi bi-check-lg ms-auto d-none"></i>
              </button>
            </li>
          </ul>
        </li>
      <!--end::Color Mode Toggle-->

      <!--begin::User Menu Dropdown-->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img src="../<?php echo($_SESSION['photo']) ?>" class="user-image rounded-circle shadow" alt="" />
          <span class="d-none d-xl-inline"> <?php echo($_SESSION['prenom'] .' '. $_SESSION['nom']) ?> </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <!--begin::user info-->
            <li class="user-header text-bg-primary">
              <img src="../<?php echo($_SESSION['photo']) ?>" class="user-image rounded-circle shadow" alt="" />
              <p>
                <?php echo($_SESSION['prenom'] .' '. $_SESSION['nom']) ?>
                <small>Date de creation: <?php echo( date('d/m/Y', strtotime($_SESSION['date_creation']))) ?></small>
              </p>
            </li>
          <!--end::user info-->
          <!--begin::Menu Footer-->
            <li class="user-footer">
              <a href="../front/profile.php?id=<?php echo($_SESSION['id_utilisateur']) ?>" class="btn btn-outline-secondary">Profile</a>
              <a href="../front/logout.php" class="btn btn-outline-danger float-end">Déconnexion</a>
            </li>
          <!--end::Menu Footer-->
        </ul>
      </li> 
      <!--end::User Menu Dropdown-->
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>
