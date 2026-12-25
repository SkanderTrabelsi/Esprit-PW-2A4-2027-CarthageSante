<?php
$pageTitle = "Se connecter";
$currentPage = "login";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $emailCle = strtolower(trim((string) ($_POST['email'] ?? '')));
  $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  $cleLogin = 'login_' . md5($emailCle . '_' . $ip);
  $bloqueJusqua = (int) ($_SESSION['login_bloque_jusqua'][$cleLogin] ?? 0);
  if ($bloqueJusqua > 0 && $bloqueJusqua <= time()) {
    unset($_SESSION['login_bloque_jusqua'][$cleLogin], $_SESSION['login_rate'][$cleLogin]);
    $bloqueJusqua = 0;
  }

  $utilisateurCtrl = new utilisateurC();
  //on efface une ancienne inscription google non terminee
  unset($_SESSION['google_inscription']);
  // Google renvoie un champ 'credential', le formulaire normal non
  if(isset($_POST['credential'])){//donc connexion avec google 
    $erreurs = $utilisateurCtrl->connexionGoogle($_POST);
  }else{//connexion normal maghir google
    if ($bloqueJusqua > time()){
      $erreurs = ['Trop de tentatives. Réessayez dans quelques minutes.'];
    }else{
      $erreurs = $utilisateurCtrl->connexion($_POST);
    }
  }
  if (empty($erreurs)) {
    //si le compte google na pas de compte dans le site
    if (!empty($_SESSION['google_inscription'])) {
        header('Location: completer-inscription.php');
        exit;
    }
    unset($_SESSION['login_rate'][$cleLogin], $_SESSION['login_bloque_jusqua'][$cleLogin]);
    //ken fama methode de a2f actif
    if (!empty($_SESSION['a2f_user_id'])) {
        header('Location: verif-2fa.php');
        exit;
    }
    $role = $_SESSION['role'] ?? '';
    if($role === 'admin'){
      header('Location: ../back/index.php');
    }else if($role === 'medecin'){
      header('Location: espace_medecin.php');
    }else if($role === 'pharmacie'){
      header('Location: espace_pharmacie.php');
    }else{
      header('Location: index.php');
    }
    exit; 
  }else if (!isset($_POST['credential']) && $bloqueJusqua <= time()) {
    $essais = (int) ($_SESSION['login_rate'][$cleLogin] ?? 0) + 1;
    if ($essais >= 3) {
      $_SESSION['login_bloque_jusqua'][$cleLogin] = time() + 300;
      $_SESSION['login_rate'][$cleLogin] = 0;
    } else {
      $_SESSION['login_rate'][$cleLogin] = $essais;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
 
<?php require_once '../back/includes/head.php'; ?>  


<body class="login-page bg-body-secondary">
  <main class="login-box">
    <h1 class="login-logo">
      <a href="./index.php"><b>Carthage</b> Santé</a>
    </h1>
    <!-- /.login-logo -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Connectez-vous à votre compte</p>

        <!-- affichage des err mta3 php -->
          <?php if (!empty($erreurs)): ?>
              <div class="alert alert-danger" role="alert">
                  <ul class="mb-0">
                      <?php foreach ($erreurs as $err): ?>
                          <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                      <?php endforeach; ?>
                  </ul>
              </div>
          <?php endif; ?>


        <form action="" method="post" id="formu">
          <label class="visually-hidden" for="loginEmail">Email</label>
          <span class="err "></span>
          <div class="input-group mb-3">
            <input id="loginEmail" name="email" type="text" class="form-control" placeholder="Email" 
                        value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            />
            <div class="input-group-text">
              <span class="bi bi-envelope"></span>
            </div>
          </div>
          <label class="visually-hidden" for="loginPassword">MotDePasse</label>
          <span class="err "></span>
          <div class="input-group mb-3">
            <input id="loginPassword" name="password" type="password" class="form-control" placeholder="Mot de passe" />
            <div class="input-group-text">
              <span id="iconm" class="bi bi-lock-fill"></span>
            </div>
          </div>
          <!-- aff mot de pass -->
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" id="affmdp">
                <label class="form-check-label" for="affmdp">Afficher le mot de passe</label>
            </div>
          <!--begin::Row-->
          <div class="row">
            <div class="col-8">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="souvenir" name="souvenir" />
                <label class="form-check-label" for="souvenir"> Se souvenir de moi </label>
              </div>
            </div>
            <!-- /.col -->
            <div class="col-4">
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">SeConnecter</button>
              </div>
            </div>
            <!-- /.col -->
          </div>
          <!--end::Row-->
        </form>

        <div class="social-auth-links text-center mb-3 d-grid gap-2">
          <p>- OU -</p>
          <!-- btn gooogle -->
            <div id="g_id_onload"
                data-client_id="<?= htmlspecialchars(config::env('GOOGLE_CLIENT_ID'), ENT_QUOTES, 'UTF-8') ?>"
                data-login_uri="<?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] ?>"
                data-ux_mode="redirect"
                data-auto_prompt="false"></div>
            <div class="position-relative mx-auto" style="width:300px; height:40px;">
              <button type="button" class="btn w-100 h-100">
                <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                Se connecter avec Google
              </button>
              <div class="g_id_signin" data-type="standard" data-size="large" data-width="300"
                  style="position:absolute; top:0; left:0; width:300px; height:40px; overflow:hidden; opacity:0.01;">
              </div>
            </div>
        </div>
        <!-- /.social-auth-links -->

        <p class="mb-1">
          <a href="forgot-password.php">Mot de passe oublie ?</a>
        </p>
        <p class="mb-0">
          <a href="register.php" class="text-center"> Pas de compte ? Cree un compte </a>
        </p>
      </div>
      <!-- /.login-card-body -->
    </div>
  </main>



  <?php require_once './includes/scripts.php'; ?>
  <script src="../assets/js/login.js"></script>
  <script src="https://accounts.google.com/gsi/client" async defer></script>


</body>

</html>
