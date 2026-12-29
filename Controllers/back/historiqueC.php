
<?php
require_once __DIR__ . '/../../db.php';

class historiqueC {

    public static $exe = 'python';
    private $derniereErreur = '';

    private static function executable(): string {
        $env = getenv('PYTHON_EXE');
        if ($env && is_file($env)) {
            return $env;
        }
        foreach (glob('C:\\Users\\*\\AppData\\Local\\Programs\\Python\\Python*\\python.exe') ?: [] as $chemin) {
            if (is_file($chemin)) {
                return $chemin;
            }
        }
        foreach ([
            'C:\\Program Files\\Python313\\python.exe',
            'C:\\Program Files\\Python312\\python.exe',
            'C:\\Python315\\python.exe',
            'C:\\Python314\\python.exe',
            'C:\\Python313\\python.exe',
            'C:\\Python312\\python.exe',
            'C:\\Python311\\python.exe',
            'C:\\Python310\\python.exe',
        ] as $chemin) {
            if (is_file($chemin)) {
                return $chemin;
            }
        }
        return self::$exe;
    }
 
    // Ajouter une action dans l'historique
    public function ajouterHistorique(
        $idDossier,
        $idMedecin,
        $typeElement,
        $action,
        $donneesAvant = null,
        $donneesApres = null,
        $idMaladie = null
    ) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                INSERT INTO historique_dossier (
                    id_dossier,
                    id_medecin,
                    id_maladie,
                    type_element,
                    action,
                    donnees_avant,
                    donnees_apres
                ) VALUES (
                    :id_dossier,
                    :id_medecin,
                    :id_maladie,
                    :type_element,
                    :action,
                    :donnees_avant,
                    :donnees_apres
                )
            ");

            $req->execute([
                ":id_dossier" => $idDossier,
                ":id_medecin" => $idMedecin,
                ":id_maladie" => $idMaladie,
                ":type_element" => $typeElement,
                ":action" => $action,
                ":donnees_avant" => $donneesAvant !== null
                    ? json_encode($donneesAvant, JSON_UNESCAPED_UNICODE)
                    : null,
                ":donnees_apres" => $donneesApres !== null
                    ? json_encode($donneesApres, JSON_UNESCAPED_UNICODE)
                    : null
            ]);

        } catch (Exception $e) {
            die("Erreur historique: " . $e->getMessage());
        }
    }

    // Afficher l'historique d'un dossier médical
    public function listeHistoriqueDossier($idDossier) {
        $db = config::getConnexion();

        try {
            $req = $db->prepare("
                SELECT h.*, m.id_medecin
                FROM historique_dossier h
                INNER JOIN medecins m
                    ON h.id_medecin = m.id_medecin
                WHERE h.id_dossier = :id_dossier
                ORDER BY h.date_action DESC, h.id_historique DESC
            ");

            $req->execute([
                ":id_dossier" => $idDossier
            ]);

            return $req->fetchAll();

        } catch (Exception $e) {
            die("Erreur: " . $e->getMessage());
        }
    }
// Récupérer les données nécessaires à l'analyse de l'évolution
// Récupérer les données pour l'analyse de l'évolution médicale
public function donneesEvolution($idDossier) {
    $db = config::getConnexion();

    try {
        $req = $db->prepare("
            SELECT date_action, donnees_apres
            FROM historique_dossier
            WHERE id_dossier = :id_dossier
              AND type_element = 'dossier'
              AND action IN ('ajout', 'modification')
              AND donnees_apres IS NOT NULL
            ORDER BY date_action ASC, id_historique ASC
        ");

        $req->execute([
            ":id_dossier" => $idDossier
        ]);

        $historique = $req->fetchAll(PDO::FETCH_ASSOC);
        $evolution = [];

        foreach ($historique as $ligne) {

            $donnees = json_decode($ligne['donnees_apres'], true);

            if (!is_array($donnees)) {
                continue;
            }

            // Séparer la tension systolique et diastolique
            $tension = $donnees['tension_arterielle'] ?? null;
            $systolique = null;
            $diastolique = null;

            if ($tension && preg_match('/^\s*(\d+)\s*\/\s*(\d+)\s*$/', $tension, $match)) {
                $systolique = (int) $match[1];
                $diastolique = (int) $match[2];
            }

            $evolution[] = [
                'date' => $ligne['date_action'],
                'poids' => isset($donnees['poids']) ? (float) $donnees['poids'] : null,
                'tension_systolique' => $systolique,
                'tension_diastolique' => $diastolique,
                'glycemie' => isset($donnees['glycelie']) ? (float) $donnees['glycelie'] : null,
                'frequence_cardiaque' => isset($donnees['frequence_cardiaque']) ? (int) $donnees['frequence_cardiaque'] : null
            ];
        }

        return $evolution;

    } catch (Exception $e) {
        die("Erreur évolution: " . $e->getMessage());
    }
}
// Envoyer les données historiques au script Python pour analyser l'évolution
public function analyserAvecPython($idDossier) {

    // 1. Récupérer l'évolution du dossier
    $donnees = $this->donneesEvolution($idDossier);

    // 2. Définir les chemins Python et du script
    $python = self::executable();

    $script = dirname(__DIR__, 2)
        . DIRECTORY_SEPARATOR
        . 'python.dossier'
        . DIRECTORY_SEPARATOR
        . 'analyse_evolution.py';

    // 3. Vérifier que les fichiers existent
    if (!file_exists($python) || !file_exists($script)) {
        return [
            'erreur' => 'Fichier Python ou script introuvable.'
        ];
    }

    // 4. Préparer la commande
    $commande = '"' . $python . '" "' . $script . '"';

    $descripteurs = [
        0 => ["pipe", "r"],
        1 => ["pipe", "w"],
        2 => ["pipe", "w"]
    ];

    $processus = @proc_open(
        $commande,
        $descripteurs,
        $pipes,
        dirname(__DIR__, 2),
        null,
        ['bypass_shell' => true]
    );

    if (!is_resource($processus)) {
        return ['erreur' => 'Impossible de lancer Python.'];
    }

    // 5. Envoyer les données PHP vers Python
    fwrite(
        $pipes[0],
        json_encode($donnees, JSON_UNESCAPED_UNICODE)
    );

    fclose($pipes[0]);

    // 6. Récupérer le résultat Python
    $resultat = stream_get_contents($pipes[1]);
    fclose($pipes[1]);

    $erreur = stream_get_contents($pipes[2]);
    fclose($pipes[2]);

    $codeRetour = proc_close($processus);

    if ($codeRetour !== 0) {
        return [
            'erreur' => 'Erreur Python : ' . $erreur
        ];
    }

    // 7. Convertir le JSON en tableau PHP
    $analyse = json_decode($resultat, true);

    if (!is_array($analyse)) {
        return ['erreur' => 'Résultat Python invalide.'];
    }

    return $analyse;
}
}
?>
