
<?php

class CorrectionTexte
{
    public static function corriger(string $texte): array
    {
        $texte = trim($texte);

        if ($texte === '') {
            return [
                'success' => false,
                'error' => 'Le texte est vide.'
            ];
        }

        if (strlen($texte) > 10000) {
            return [
                'success' => false,
                'error' => 'Le texte est trop long.'
            ];
        }

        $racine = dirname(__DIR__);

        $python = $racine . '/.venv/Scripts/python.exe';
        $script = $racine . '/python.dossier/correction_fr.py';

        if (!is_file($python) || !is_file($script)) {
            return [
                'success' => false,
                'error' => 'Python ou le script de correction est introuvable.'
            ];
        }

        $commande = [$python, $script];

        $descripteurs = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ];

        $processus = proc_open(
            $commande,
            $descripteurs,
            $pipes,
            $racine
        );

        if (!is_resource($processus)) {
            return [
                'success' => false,
                'error' => 'Impossible de lancer Python.'
            ];
        }

        $json = json_encode(
            ['text' => $texte],
            JSON_UNESCAPED_UNICODE
        );

        if ($json === false) {
            fclose($pipes[0]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($processus);

            return [
                'success' => false,
                'error' => 'Impossible de préparer le texte.'
            ];
        }

        fwrite($pipes[0], $json);
        fclose($pipes[0]);

        $sortie = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $erreur = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $code = proc_close($processus);

        $resultat = json_decode($sortie, true);

        if (
    $code !== 0 ||
    !is_array($resultat) ||
    empty($resultat['success'])
) {
    return [
        'success' => false,
        'error' => 'Erreur Python',
        'code' => $code,
        'stderr' => $erreur,
        'sortie' => $sortie
    ];
}

        return $resultat;
    }
}
