<?php
$pageTitle = "Se connecter";
$currentPage = "login";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilisateurCtrl = new utilisateurC();
    // Effacer une ancienne inscription Google non terminée
    unset($_SESSION['google_inscription']);

    // Google renvoie le champ "credential"
    if (isset($_POST['credential'])) {
        // Connexion avec Google
        $erreurs = $utilisateurCtrl->connexionGoogle($_POST);
    } else {
        // Connexion normale sans Google
        $erreurs = $utilisateurCtrl->connexion($_POST);
    }
    if (empty($erreurs)) {
      //si le compte google na pas de compte dans le site
      if (!empty($_SESSION['google_inscription'])) {
          header('Location: completer-inscription.php');
          exit;
      }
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
