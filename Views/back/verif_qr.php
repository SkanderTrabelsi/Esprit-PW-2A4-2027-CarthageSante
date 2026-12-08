<?php
$pageTitle = "Vérification QR code";
$currentPage = "verif_qr";
require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/donNotifC.php';

// admin kahaw ichouf page (si on scanne avec un telephone, l'admin doit etre connecte dessus)
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../front/login.php');
    exit;
}

$ctrl = new donNotifC();
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$token = strtolower(trim($_GET['t'] ?? ''));

// le donneur s'est presente : confirmee -> effectuee
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_effectuee'])) {
    $ins = $ctrl->inscriptionParToken($_POST['t'] ?? '');
    if ($ins && (int) $ins['id_inscription'] === (int) $_POST['id_effectuee']) {
        $ctrl->marquerEffectuee((int) $ins['id_inscription']);
    }

    header('Location: verif_qr.php?t=' . urlencode($_POST['t'] ?? '') . '&ok=1');
    exit;
}

$ins = ($token !== '') ? $ctrl->inscriptionParToken($token) : false;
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
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mb-0 fs-3">Vérification d'un QR code</h1>
                        </div>
                        <div class="col-sm-6">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">vérification QR</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!--begin::App Content-->
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">

                            <!-- saisie manuelle du code (si le scan n'est pas possible) -->
                            <form method="get" class="input-group mb-4">
                                <input type="text" name="t" class="form-control" maxlength="32" placeholder="Code de l'inscription (32 caractères)" value="<?= $h($token) ?>">
                                <button class="btn btn-primary" type="submit">Vérifier</button>
                            </form>

                            <?php if (isset($_GET['ok'])) { ?>
                                <div class="alert alert-success">Don enregistré comme effectué.</div>
                            <?php } ?>

                            <?php if ($token !== '' && !$ins) { ?>
                                <div class="alert alert-danger"><strong>QR code inconnu.</strong> Aucune inscription ne correspond à ce code.</div>

                            <?php } elseif ($ins) {
                                $statut = $ins['statut'];
                                $aujourdhui = (new DateTime('now', new DateTimeZone('Africa/Tunis')))->format('Y-m-d');
                                $lib = inscriptionDonC::$statuts[$statut];
                            ?>
                                <?php if ($statut === 'confirmee') { ?>
                                    <div class="alert alert-success"><strong>QR code valide</strong> - inscription confirmée.</div>
                                    <?php if ($ins['date_rdv'] !== $aujourdhui) { ?>
                                        <div class="alert alert-warning">Attention : le rendez-vous est prévu le <?= date('d/m/Y', strtotime($ins['date_rdv'])) ?>, pas aujourd'hui.</div>
                                    <?php } ?>
                                <?php } elseif ($statut === 'effectuee') { ?>
                                    <div class="alert alert-info"><strong>Déjà utilisé</strong> - ce don a déjà été enregistré comme effectué.</div>
                                <?php } else { ?>
                                    <div class="alert alert-danger"><strong>QR code non valide</strong> - inscription « <?= $lib[0] ?> ».</div>
                                <?php } ?>

                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="card-title"><?= $h($ins['prenom'] . ' ' . $ins['nom']) ?>
                                            <span class="badge text-bg-<?= $lib[1] ?> ms-2"><?= $lib[0] ?></span>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-1"><strong>Contact :</strong> <?= $h($ins['email']) ?> - <?= $h($ins['telephone']) ?></p>
                                        <p class="mb-1"><strong>Campagne :</strong> <?= $h($ins['titre']) ?></p>
                                        <p class="mb-1"><strong>Lieu :</strong> <?= $h($ins['lieu']) ?>, <?= $h($ins['ville']) ?></p>
                                        <p class="mb-1"><strong>Rendez-vous :</strong> <?= date('d/m/Y', strtotime($ins['date_rdv'])) ?> à <?= substr($ins['heure_rdv'], 0, 5) ?></p>
                                        <p class="mb-1"><strong>Don :</strong> <?= $h(inscriptionDonC::$types[$ins['type_don']] ?? $ins['type_don']) ?> (<?= $h(inscriptionDonC::$natures[$ins['nature_don']] ?? $ins['nature_don']) ?>)</p>
                                        <p class="mb-0"><strong>Dernier don :</strong>
                                            <?= $ins['deja_donne'] ? date('d/m/Y', strtotime($ins['date_dernier_don'])) . ' - ' . $h($ins['lieu_dernier_don']) : 'Premier don' ?>
                                        </p>
                                    </div>
                                    <?php if ($statut === 'confirmee') { ?>
                                        <div class="card-footer">
                                            <form method="post" action="">
                                                <input type="hidden" name="t" value="<?= $h($ins['token_qr']) ?>">
                                                <input type="hidden" name="id_effectuee" value="<?= (int) $ins['id_inscription'] ?>">
                                                <button type="submit" class="btn btn-success">Marquer le don comme effectué</button>
                                            </form>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php require_once './includes/footer.php'; ?>
    </div>

    <?php require_once './includes/scripts.php'; ?>
</body>

</html>
