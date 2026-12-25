<?php
// ============ CONTROLLER : assistant IA sur le sang ============
class sangC{

    // Envoie la question à python_sang/assistant_sang.py et renvoie la réponse
    public function assistantSang(string $question): string {
        // Dossier des scripts de cette partie
        $dossier = realpath(__DIR__ . '/../../python_sang') . DIRECTORY_SEPARATOR;

        // Commande : mettre le chemin complet de python.exe si 'python' n'est pas trouvé
        $commande = ['python', '-X', 'utf8', $dossier . 'assistant_sang.py'];
        $flux = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];

        // Lance le script 
        $processus = @proc_open($commande, $flux, $tubes, $dossier, null, ['bypass_shell' => true]);
        if (!is_resource($processus)) {
            return 'Erreur : Python introuvable.';
        }

        // Envoie la question, puis lit la réponse et les erreurs
        fwrite($tubes[0], $question);
        fclose($tubes[0]);
        $sortie = stream_get_contents($tubes[1]);
        $erreurs = stream_get_contents($tubes[2]);
        fclose($tubes[1]);
        fclose($tubes[2]);
        proc_close($processus);

        // Le script répond en JSON : {"reponse": "..."} ou {"erreur": "..."}
        $json = json_decode($sortie, true);
        return $json['reponse'] ?? ('Erreur : ' . ($json['erreur'] ?? $erreurs));
    }
}
?>