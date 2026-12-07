<?php
require_once __DIR__ . '/rdvMailC.php';

// Depuis un navigateur : il faut la bonne cle (?cle=...). Depuis la ligne de commande (tache planifiee) : libre.
if (php_sapi_name() !== 'cli') {
    $env = @parse_ini_file(__DIR__ . '/../../.env');
    if (empty($env['RAPPELS_CLE']) || ($_GET['cle'] ?? '') !== $env['RAPPELS_CLE']) {
        http_response_code(403);
        exit('Acces refuse');
    }
}

$n = (new rdvMailC())->envoyerRappels();
echo $n . " rappel(s) envoyé(s)\n";