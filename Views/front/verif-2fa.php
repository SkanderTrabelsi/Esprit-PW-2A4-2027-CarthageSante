<?php
$pageTitle = "Vérification en deux étapes";
$currentPage = "login";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/utilisateurC.php';
require_once '../../Controllers/front/a2fC.php';

//personne n'est passe par login, ou plus de 10 minutes
if (empty($_SESSION['a2f_user_id']) || time() - ($_SESSION['a2f_debut'] ?? 0) > 600) {
    unset($_SESSION['a2f_user_id'], $_SESSION['a2f_souvenir'], $_SESSION['a2f_debut'],$_SESSION['a2f_essais'], $_SESSION['a2f_login_email_envoye']);
    header('Location: login.php');
    exit;
}

$uc = new utilisateurC();
$a2f = new a2fC();
$id = (int) $_SESSION['a2f_user_id'];
$user = $uc->affUtilisateur($id);

$aTotp = !empty($user['a2f_totp']);
$aEmail = !empty($user['a2f_email']);
//par defaut Google si active, sinon email. ?methode=email ou ?methode=secours permettent de choisir
if (($_GET['methode'] ?? '') === 'secours') {
    $methode = 'secours';
} else {
    $methode = ($aTotp && !($aEmail && ($_GET['methode'] ?? '') === 'email')) ? 'totp' : 'email';
}
$nbSecours = $a2f->nombreCodesSecours($id);

//si methode email : on envoie le code (une seule fois)
if ($methode === 'email' && empty($_SESSION['a2f_login_email_envoye'])) {
    $a2f->envoyerCodeEmail($id);
    $_SESSION['a2f_login_email_envoye'] = true;
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    if ($methode === 'totp') {
        $ok = $a2f->verifierTotp($user['a2f_secret'], $code);
    } elseif ($methode === 'secours') {
        $ok = $a2f->verifierCodeSecours($id, $code);
    } else {
        $ok = $a2f->verifierCodeEmail($id, $code);
    }
    if ($ok) {
        $souvenir = !empty($_SESSION['a2f_souvenir']);
        unset($_SESSION['a2f_user_id'], $_SESSION['a2f_souvenir'], $_SESSION['a2f_debut'],
              $_SESSION['a2f_essais'], $_SESSION['a2f_login_email_envoye']);
        $uc->finaliserConnexion($id, $souvenir);
        if($user['role'] === 'admin'){
          header('Location: ../back/index.php');
        }else if($user['role'] === 'medecin'){
          header('Location: espace_medecin.php');
        }else if($user['role'] === 'pharmacie'){
          header('Location: espace_pharmacie.php');
        }else{
          header('Location: index.php');
        }
        exit;
    }
    //code faux : 3 essais maximum
    $_SESSION['a2f_essais'] = ($_SESSION['a2f_essais'] ?? 0) + 1;
    if ($_SESSION['a2f_essais'] >= 3) {
        unset($_SESSION['a2f_user_id'], $_SESSION['a2f_souvenir'], $_SESSION['a2f_debut'],
              $_SESSION['a2f_essais'], $_SESSION['a2f_login_email_envoye']);
        header('Location: login.php');  
        exit;
    }
    $erreurs[] = "Code incorrect, expiré ou trop de tentatives.";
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
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Vérification en deux étapes</p>

        <?php if (!empty($erreurs)): ?>
          <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
              <?php foreach ($erreurs as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <p class="small">
          <?php if ($methode === 'totp'): ?>
            Entrez le code à 6 chiffres affiché dans <strong>Google Authenticator</strong>.
          <?php elseif ($methode === 'secours'): ?>
            Entrez l'un de vos <strong>codes de secours</strong> (format XXXX-XXXX). Chaque code ne fonctionne qu'une seule fois.
          <?php else: ?>
            Un code à 6 chiffres a été envoyé à <strong><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></strong>.
          <?php endif; ?>
        </p>

        <form action="" method="post" id="formu">
          <div class="input-group mb-3">
            <input name="code" type="text" class="form-control"
                   placeholder="<?= $methode === 'secours' ? 'XXXX-XXXX' : '123456' ?>"
                   inputmode="<?= $methode === 'secours' ? 'text' : 'numeric' ?>"
                   autocomplete="one-time-code" autofocus />
            <div class="input-group-text"><span class="bi bi-shield-lock"></span></div>
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Vérifier</button>
          </div>
        </form>

        <p class="mt-3 mb-1">
          <?php if ($methode === 'secours'): ?>
            <a href="verif-2fa.php">Retour à la vérification normale</a>
          <?php else: ?>
            <?php if ($methode === 'totp' && $aEmail): ?>
              <a href="verif-2fa.php?methode=email">Recevoir un code par email</a><br>
            <?php elseif ($methode === 'email' && $aTotp): ?>
              <a href="verif-2fa.php">Utiliser Google Authenticator</a><br>
            <?php endif; ?>
            <?php if ($nbSecours > 0): ?>
              <a href="verif-2fa.php?methode=secours">Utiliser un code de secours</a>
            <?php endif; ?>
          <?php endif; ?>
        </p>
        <p class="mb-0"><a href="login.php">Annuler</a></p>
      </div>
    </div>
  </main>

  <?php require_once './includes/scripts.php'; ?>
</body>

</html>