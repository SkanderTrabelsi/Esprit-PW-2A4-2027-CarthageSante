<?php
require __DIR__ . '/../../Controllers/front/pythonC.php';
$q = trim($_POST['question'] ?? '');
$r = ($q !== '' && mb_strlen($q) <= 500) ? (new pythonC())->assistantSang($q) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assistant Don de Sang</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:30px}
    main{max-width:650px;margin:auto;background:#fff;padding:25px;border-radius:12px}
    h1{color:#8b1e3f}
    form{display:flex;gap:8px}
    input{flex:1;padding:10px;border:1px solid #ccc;border-radius:6px}
    button{background:#8b1e3f;color:#fff;border:0;padding:10px 18px;border-radius:6px}
    .reponse{background:#f8eef1;padding:12px;border-radius:8px}
  </style>
</head>
<body>
<main>
  <h1>Assistant Don de Sang</h1>
  <form method="post">
    <input name="question" maxlength="500" required placeholder="Ex : Qui peut recevoir du O+ ?">
    <button>Envoyer</button>
  </form>
  <?php if ($r): ?>
    <p><b>Vous :</b> <?= htmlspecialchars($q) ?></p>
    <p class="reponse"><?= nl2br(htmlspecialchars($r)) ?></p>
  <?php endif; ?>
  <p><small>Informations générales, ne remplace pas un avis médical.</small></p>
</main>
</body>
</html>
