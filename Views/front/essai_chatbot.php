<?php
require_once __DIR__ . '/../../Controllers/front/chatbotC.php';

header('Content-Type: text/plain; charset=utf-8');

$bot = new chatbotC();
$tests = $bot->getTests();

$ok = 0;
echo "=== Tests du JSON (" . count($tests) . ") ===\n";

foreach ($tests as $i => $t) {
    $phrase = (string) ($t['phrase'] ?? '');
    $attenduClasse = (string) ($t['classe'] ?? '');
    $attenduProba = (float) ($t['proba'] ?? 0.0);

    $res = $bot->predireIntention($phrase);
    $obtenuClasse = $res['classe'];
    $obtenuProba = $res['proba'];

    $match = ($obtenuClasse === $attenduClasse)
        && (abs($obtenuProba - $attenduProba) <= 0.0001);

    if ($match) {
        $ok++;
        echo sprintf(
            "[%d] OK   : %s -> %s (%.6f)\n",
            $i + 1,
            $phrase,
            $obtenuClasse,
            $obtenuProba
        );
    } else {
        echo sprintf(
            "[%d] FAIL : %s -> obtenu %s (%.6f), attendu %s (%.6f)\n",
            $i + 1,
            $phrase,
            $obtenuClasse,
            $obtenuProba,
            $attenduClasse,
            $attenduProba
        );
    }
}

echo "\n{$ok} OK\n\n=== Test repondre() ===\n";
foreach (['salam', 'merci beaucoup', 'quel temps fait il', 'pharmacie ouverte a tunis', 'pharmacie ouverte a sousse', 'pharmacie de nuit',
            'dolipran dispo', 'prix du nurofen', 'fama augmentin', 'vous avez du xyz', 'posologie du doliprane', 'kifech nakhou nurofen',
            'dose de dolipran', 'quelle dose de xyz', 'kifeh nekhou Advil', 'je veux donner mon sang', 'campagne de don a ariana', 'tabarra3 bel dem',
            'j ai mal a la poitrine', 'mon enfant a avale trop de doliprane', 'urgence pharmacie de nuit'] as $phrase) {
    echo "--- {$phrase} ---\n";
    print_r($bot->repondre($phrase));
}

echo "\n=== Test marques & villes ===\n";
$testsEntites = [
    'dolipran dispo',
    'diloprine fama?',
    'posologie du nurofen',
    'pharmacie ouverte a tunis',
    'pharmacie a la marsa',
    'don du sang a sfax',
    'nheb netbara3',
];

foreach ($testsEntites as $phrase) {
    $marque = $bot->trouverMarque($phrase);
    $ville  = $bot->trouverVille($phrase);
    echo sprintf(
        "%s  ->  marque: %s | ville: %s\n",
        $phrase,
        $marque ?? 'null',
        $ville ?? 'null'
    );
}