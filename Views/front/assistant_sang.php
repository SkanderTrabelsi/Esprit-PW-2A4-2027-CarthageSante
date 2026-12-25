<?php
$pageTitle = "Assistant Don de sang";
$currentPage = "assistant_sang";

require_once '../../Controllers/front/includes/session.php';
require_once '../../Controllers/front/pythonC.php';

$question = trim((string) ($_POST['question'] ?? ''));
$reponse = '';
if ($question !== '' && strlen($question) <= 2000) {
    $reponse = (new pythonC())->assistantSang($question);
}
?>
<!DOCTYPE html>
<html lang="fr">

<?php require_once './includes/head.php'; ?>

<body class="index-page">
    <?php require_once './includes/spinner.php'; ?>
    <?php require_once './includes/navbar.php'; ?>

    <main class="main">
        <div class="page-title">
            <div class="heading">
                <div class="container text-center">
                    <h1 class="heading-title">Assistant Don de sang</h1>
                    <p class="mb-0">Posez vos questions sur le sang et le don de sang.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="container" style="max-width: 750px;">
                <form method="post" class="d-flex gap-2 mb-4">
                    <input type="text" name="question" class="form-control" maxlength="500" required
                           aria-label="Votre question" placeholder="Ex : Qui peut recevoir du O+ ?">
                    <button type="submit" class="btn btn-danger">Envoyer</button>
                </form>

                <?php if ($reponse !== ''): ?>
                    <p><strong>Vous :</strong> <?= htmlspecialchars($question) ?></p>
                    <div class="alert" style="background:#d6d4d4; color:#4d0505;"><?= nl2br(htmlspecialchars($reponse)) ?></div>
                <?php endif; ?>

                <p><small>Informations générales, ne remplace pas un avis médical.</small></p>
            </div>
        </section>
    </main>

    <?php require_once './includes/footer.php'; ?>
    <?php require_once './includes/scripts.php'; ?>
</body>

</html>
