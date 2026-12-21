<?php
/**
 * Views/front/includes/reaction_buttons.php
 * Boutons 👍 / 👎 réutilisables (posts ET réponses).
 *
 * Variables à définir avant l'include :
 *   $cible         'post' | 'reponse'
 *   $idCible       id du post ou de la réponse
 *   $nbLikes       nombre de likes
 *   $nbDislikes    nombre de dislikes
 *   $maReaction    'like' | 'dislike' | null  (réaction de l'utilisateur connecté)
 *   $retour        'forum' | 'post'           (page où revenir après le clic)
 *   $idPostRetour  id du post (utile si $retour = 'post')
 *   $idUser        id de l'utilisateur connecté, ou null
 */
// Valeurs par défaut : ce fichier est inclus par forum.php / post.php, qui définissent ces variables.
// (Ces lignes évitent aussi les avertissements « Undefined variable » de l'éditeur.)
$cible        = $cible        ?? 'post';
$idCible      = $idCible      ?? 0;
$nbLikes      = $nbLikes      ?? 0;
$nbDislikes   = $nbDislikes   ?? 0;
$maReaction   = $maReaction   ?? null;
$retour       = $retour       ?? 'forum';
$idPostRetour = $idPostRetour ?? 0;
$idUser       = $idUser       ?? null;

$boutons = [
    'like'    => ['👍', (int) $nbLikes,    'success'],
    'dislike' => ['👎', (int) $nbDislikes, 'danger'],
];
foreach ($boutons as $t => [$icone, $nb, $couleur]):
    $actif = ($maReaction === $t);
    if ($idUser): ?>
        <form method="post" action="reaction.php" class="d-inline">
            <input type="hidden" name="cible" value="<?= htmlspecialchars($cible, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= (int) $idCible ?>">
            <input type="hidden" name="type" value="<?= $t ?>">
            <input type="hidden" name="retour" value="<?= htmlspecialchars($retour, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id_post" value="<?= (int) $idPostRetour ?>">
            <button type="submit" class="btn btn-sm <?= $actif ? "btn-$couleur" : "btn-outline-$couleur" ?>">
                <?= $icone ?> <?= $nb ?>
            </button>
        </form>
    <?php else: ?>
        <span class="btn btn-sm btn-outline-secondary disabled"><?= $icone ?> <?= $nb ?></span>
    <?php endif;
endforeach;