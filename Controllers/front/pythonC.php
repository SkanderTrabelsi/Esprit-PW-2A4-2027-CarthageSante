<?php
// ============ CONTROLLER : appelle les scripts Python du dossier python_rdv/ ============
// Metier 25 (comparaison de photos), 26 (doublons) et 28 (triage de l'urgence)
// PHP lance le script, lui envoie les donnees, et lit la reponse en JSON.
class pythonC{

    // Si Python n'est pas dans le PATH d'Apache, mets ici le chemin complet.
    // ex : 'C:\\Users\\rimes\\AppData\\Local\\Programs\\Python\\Python313\\python.exe'
    public static $exe = 'python';
    //fonction pour trouver python fi aya pc 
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
        foreach (['C:\\Python315\\python.exe', 'C:\\Python314\\python.exe', 'C:\\Python313\\python.exe', 'C:\\Python312\\python.exe', 'C:\\Python311\\python.exe', 'C:\\Python310\\python.exe'] as $chemin) {
            if (is_file($chemin)) {
                return $chemin;
            }
        }
        return self::$exe;
    }

    private $derniereErreur = '';

    // dossier des scripts : <racine du projet>/python_rdv/
    private function dossier(): string{
        return realpath(__DIR__ . '/../../python_sang') . DIRECTORY_SEPARATOR;
    }

    public function erreur(): string{
        return $this->derniereErreur;
    }

    // ---------- Lance un script Python ----------
    // $args = arguments (chemins...), $entree = texte envoye au script (stdin, en UTF-8)
    // Renvoie le tableau JSON repondu par le script, ou null si Python n'a pas pu repondre
    private function executer(string $script, array $args = [], string $entree = ''): ?array{
        $this->derniereErreur = '';
        $commande = array_merge([self::executable(), '-X', 'utf8', $this->dossier() . $script], $args);   // -X utf8 : accents OK sous Windows
        $flux = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];

        // tableau = pas besoin d'echapper les chemins (bypass_shell pour Windows)
        $processus = @proc_open($commande, $flux, $tubes, $this->dossier(), null, ['bypass_shell' => true]);
        if (!is_resource($processus)) {
            $this->derniereErreur = "Python introuvable (verifie pythonC::\$exe).";
            return null;
        }
        fwrite($tubes[0], $entree);
        fclose($tubes[0]);
        $sortie = stream_get_contents($tubes[1]);
        $erreurs = stream_get_contents($tubes[2]);
        fclose($tubes[1]);
        fclose($tubes[2]);
        proc_close($processus);

        $json = json_decode($sortie, true);
        if (!is_array($json)) {
            $this->derniereErreur = trim($erreurs) !== '' ? trim($erreurs) : 'Reponse Python invalide.';
            return null;
        }
        if (isset($json['erreur'])) {
            $this->derniereErreur = (string) $json['erreur'];
            return null;
        }
        return $json;
    }

    // Python est-il installe et accessible depuis PHP ?
    public function disponible(): bool{
        $processus = @proc_open([self::executable(), '--version'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $tubes, null, null, ['bypass_shell' => true]);
        if (!is_resource($processus)) {
            return false;
        }
        stream_get_contents($tubes[1]);
        stream_get_contents($tubes[2]);
        fclose($tubes[1]);
        fclose($tubes[2]);
        return proc_close($processus) === 0;
    }

    // ---------- METIER 25 : compare deux photos ----------
    // Renvoie ['similarite' => 88.8, 'zones' => 2, 'image' => '<image JPEG en base64>'] ou null
    public function comparerPhotos(string $photoAvant, string $photoApres): ?array{
        $base = tempnam(sys_get_temp_dir(), 'cmp_');    // fichier temporaire (cree vide par PHP)
        $sortie = $base . '.jpg';                       // image que Python va ecrire
        $res = $this->executer('comparer_photos.py', [$photoAvant, $photoApres, $sortie]);
        if ($res !== null) {
            // l'image est renvoyee dans la page en base64 : rien n'est garde sur le serveur
            $res['image'] = is_file($sortie) ? base64_encode(file_get_contents($sortie)) : '';
        }
        @unlink($sortie);
        @unlink($base);
        return $res;
    }

    // ---------- METIER 26 : cherche une image deja deposee qui ressemble a la nouvelle ----------
    // Renvoie ['doublon' => true, 'index' => 2, 'distance' => 3] ou null
    public function chercherDoublon(string $nouvelle, array $existantes): ?array{
        if (empty($existantes)) {
            return ['doublon' => false];
        }
        return $this->executer('doublon_document.py', array_merge([$nouvelle], array_values($existantes)));
    }

    // ---------- METIER 28 : niveau d'urgence propose a partir des symptomes ----------
    // Renvoie ['niveau' => 'moyen', 'confiance' => 0.72, ...] ou null
    public function suggererUrgence(string $symptomes): ?array{
        return $this->executer('triage_urgence.py', [], $symptomes);
    }


    // ---------- Assistant IA sur le sang ----------
    public function assistantSang(string $question): string {
        $res = $this->executer('assistant_sang.py', [], $question);
        return $res['reponse'] ?? ('Erreur : ' . $this->erreur());
    }
}
?>