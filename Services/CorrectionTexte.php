
<?php

class CorrectionTexte
{
    private static function trouverPython(string $racine): ?string
    {
        $env = getenv('PYTHON_EXE');
        if ($env && is_file($env)) {
            return $env;
        }

        $candidats = [
            $racine . DIRECTORY_SEPARATOR . '.venv' . DIRECTORY_SEPARATOR . 'Scripts' . DIRECTORY_SEPARATOR . 'python.exe',
            $racine . DIRECTORY_SEPARATOR . '.venv' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'python',
        ];

        if (DIRECTORY_SEPARATOR === '\\') {
            foreach (glob('C:\\Users\\*\\AppData\\Local\\Programs\\Python\\Python*\\python.exe') ?: [] as $chemin) {
                $candidats[] = $chemin;
            }
            foreach ([
                'C:\\Program Files\\Python313\\python.exe',
                'C:\\Program Files\\Python312\\python.exe',
                'C:\\Python313\\python.exe',
                'C:\\Python312\\python.exe',
            ] as $chemin) {
                $candidats[] = $chemin;
            }
        } else {
            $candidats[] = '/usr/bin/python3';
            $candidats[] = '/usr/local/bin/python3';
        }

        foreach (array_unique($candidats) as $chemin) {
            if (is_file($chemin)) {
                return $chemin;
            }
        }

        return null;
    }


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

        $python = self::trouverPython($racine);

        $scriptsCandidats = [
            $racine . DIRECTORY_SEPARATOR . 'python.dossier' . DIRECTORY_SEPARATOR . 'correction_fr.py',
            $racine . DIRECTORY_SEPARATOR . 'python.dossier' . DIRECTORY_SEPARATOR . 'correction_fr_2.py',
        ];
        $script = null;
        foreach ($scriptsCandidats as $candidat) {
            if (is_file($candidat)) {
                $script = $candidat;
                break;
            }
        }

        if ($python === null || $script === null) {
            return [
                'success' => false,
                'error' => 'Python ou le script de correction est introuvable.'
            ];
        }

        $commande = [$python, '-X', 'utf8', $script];
        $options = DIRECTORY_SEPARATOR === '\\' ? ['bypass_shell' => true] : [];

        $descripteurs = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ];

        $processus = proc_open(
            $commande,
            $descripteurs,
            $pipes,
            $racine,
            null,
            $options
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
