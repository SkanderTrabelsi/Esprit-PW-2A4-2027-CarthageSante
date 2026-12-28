<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/pharmacieC.php';
require_once __DIR__ . '/rechercheC.php';
require_once __DIR__ . '/chatbotQuestionC.php';

class chatbotC{
    private $modele = [];
    private $marques = null;
    private $villes = null;
    private $specialites = null;

    //nal9aw el modele (fichier json eli 3mellou python)
    public function __construct(){
        $chemin = __DIR__ . '/../../ia_chatbot/modele_chatbot.json';
        if (!file_exists($chemin)) {
            die("Modele introuvable : lancez reentrainer.bat dans ia_chatbot");
        }
        $this->modele = json_decode(file_get_contents($chemin), true);
    }

    //meme normalisation que normaliser.py : minuscules, sans accents, tout sauf a-z et 0-9 devient espace
    public function normaliser($texte){
        $accents = [
            "à" => "a", "â" => "a", "ä" => "a",
            "é" => "e", "è" => "e", "ê" => "e", "ë" => "e",
            "î" => "i", "ï" => "i",
            "ô" => "o", "ö" => "o",
            "ù" => "u", "û" => "u", "ü" => "u",
            "ç" => "c", "œ" => "oe", "æ" => "ae"
        ];
        $t = strtr(mb_strtolower($texte, 'UTF-8'), $accents);
        $t = preg_replace('/[^a-z0-9]+/', ' ', $t);
        return trim($t);
    }

    //decoupe en morceaux de 2 a 4 lettres
    public function morceaux($texte){
        $min = $this->modele['ngrammes'][0];
        $max = $this->modele['ngrammes'][1];
        $liste = [];
        $mots = preg_split('/\s+/', $this->normaliser($texte), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($mots as $mot) {
            $mot = ' ' . $mot . ' ';
            for ($n = $min; $n <= $max; $n++) {
                for ($debut = 0; $debut + $n <= strlen($mot); $debut++) {
                    $liste[] = substr($mot, $debut, $n);
                }
            }
        }
        return $liste;
    }

    //retourne la classe (intention) et la probabilite
    public function predireIntention($question){
        //compter les morceaux connus
        $compte = [];
        foreach ($this->morceaux($question) as $m) {
            if (isset($this->modele['vocabulaire'][$m])) {
                $i = $this->modele['vocabulaire'][$m];
                $compte[$i] = ($compte[$i] ?? 0) + 1;
            }
        }
        if (empty($compte)) {
            return ['classe' => 'inconnu', 'proba' => 0.0];
        }

        //poids de chaque morceau
        $poids = [];
        $somme = 0.0;
        foreach ($compte as $i => $nombre) {
            $poids[$i] = (1 + log($nombre)) * $this->modele['idf'][$i];
            $somme += $poids[$i] * $poids[$i];
        }
        $norme = sqrt($somme);
        foreach ($poids as $i => $p) {
            $poids[$i] = $p / $norme;
        }

        //score de chaque intention
        $scores = [];
        foreach ($this->modele['classes'] as $k => $classe) {
            $s = $this->modele['intercept'][$k];
            foreach ($poids as $i => $p) {
                $s += $this->modele['coef'][$k][$i] * $p;
            }
            $scores[$k] = $s;
        }

        //softmax : on enleve le plus grand score avant exp() pour eviter les nombres trop grands
        $maxi = max($scores);
        $exps = [];
        $total = 0.0;
        foreach ($scores as $k => $s) {
            $exps[$k] = exp($s - $maxi);
            $total += $exps[$k];
        }

        //la meilleure intention
        $meilleure = array_search(max($exps), $exps);
        $proba = $exps[$meilleure] / $total;
        $classe = ($proba >= $this->modele['seuil']) ? $this->modele['classes'][$meilleure] : 'inconnu';
        return ['classe' => $classe, 'proba' => $proba];
    }

    //njibou les donnee mel bd mara bark
    public function chargerVocabulaire(){
        if($this->marques !== null && $this->villes !== null && $this->specialites !== null){
            return;
        }
        //ken marque dwe fer8a
        if($this->marques === null){
            $db = config::getConnexion();
            try{
                $this->marques = [];
                $req = $db->query("SELECT nom FROM medicaments");
                foreach($req->fetchAll() as $ligne){
                    if (empty($ligne['nom'])){
                        continue;
                    }
                    $affichage = explode(' ', $ligne['nom'])[0];
                    $norm = $this->normaliser($affichage);
                    if ($norm === '') {
                        continue;
                    }
                    if (!isset($this->marques[$norm])) {
                        $this->marques[$norm] = $affichage;
                    }
                }
            }catch(Exception $e){
                die("Erreur: ".$e->getMessage());
            } 
        }
        //ken ville fer8a
        if($this->villes === null){
            $db = config::getConnexion();
            try{
                $this->villes = [];
                $req = $db->query("SELECT ville FROM pharmacies UNION SELECT ville FROM medecins UNION SELECT ville FROM campagnes_don");
                foreach($req->fetchAll() as $ligne){
                    if (empty($ligne['ville'])){
                        continue;
                    }
                    $affichage = $ligne['ville'];
                    $norm = $this->normaliser($affichage);
                    if ($norm === '') {
                        continue;
                    }
                    if (!isset($this->villes[$norm])) {
                        $this->villes[$norm] = $affichage;
                    }
                }
            }catch(Exception $e){
                die("Erreur: ".$e->getMessage());
            } 
        }
        //ken specialliter fer8a
        if($this->specialites === null){
            $db = config::getConnexion();
            try{
                $this->specialites = [];
                $req = $db->query("SELECT DISTINCT specialite FROM medecins");
                foreach($req->fetchAll() as $ligne){
                    if (empty($ligne['specialite'])){
                        continue;
                    }
                    $affichage = $ligne['specialite'];
                    $norm = $this->normaliser($affichage);
                    if ($norm === '') {
                        continue;
                    }
                    if (!isset($this->specialites[$norm])) {
                        $this->specialites[$norm] = $affichage;
                    }
                }
            }catch(Exception $e){
                die("Erreur: ".$e->getMessage());
            } 
        }
    }

    //nalkaw el user ala ema dwe yahki
    public function trouverMarque($question){
        $this->chargerVocabulaire();

        $mots = preg_split('/\s+/', $this->normaliser($question), -1, PREG_SPLIT_NO_EMPTY);
        $meilleure = null;
        $meilleureDistance = 99;

        foreach ($mots as $mot){
            if (strlen($mot) < 4){
                continue;
            }
            foreach ($this->marques as $norm => $affichage){
                if ($mot[0] !== $norm[0]){ 
                    continue; 
                }
                $d = levenshtein($mot, $norm);
                $tolerance = (strlen($norm) >= 8) ? 2 : 1;
                if($d <= $tolerance && $d < $meilleureDistance){
                    $meilleure = $affichage;
                    $meilleureDistance = $d;
                }
            }
        }
        return $meilleure;
    }

    //nalkaw user ala ema pharmacie yahki
    public function trouverVille($question){
        $this->chargerVocabulaire();

        $q = ' ' . $this->normaliser($question) . ' ';
        $mots = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);
        $meilleure = null;
        $meilleureDistance = 99;

        foreach ($this->villes as $norm => $affichage){
            if (strpos($norm, ' ') !== false){
                if(strpos($q, ' ' . $norm . ' ') !== false){
                    return $affichage;
                }
            }else{
                $tolerance = (strlen($norm) >= 5) ? 1 : 0;
                foreach ($mots as $mot){
                    if (strlen($mot) < 4){
                        continue;
                    }
                    $d = levenshtein($mot, $norm);
                    if($d <= $tolerance && $d < $meilleureDistance){
                        $meilleure = $affichage;
                        $meilleureDistance = $d;
                    }
                }
            }
        }
        return $meilleure;
    }

    //nalkaw user ala ema spacialite yahki
    public function trouverSpecialite($question){
        $this->chargerVocabulaire();

        $exclus = ['medecine', 'medecin', 'docteur'];  
        $synonymes = [
            'dentiste'       => 'dentaire',
            'dentaire'       => 'dentaire',
            'generaliste'    => 'generale',
            'pediatre'       => 'pediatrie',
            'dermatologue'   => 'dermatologie',
            'gynecologue'    => 'gynecologie',
            'obstetricien'   => 'obstetrique',
            'orthopediste'   => 'orthopedie',
            'traumatologue'  => 'traumatologie',
            'urologue'       => 'urologie',
            'psychiatre'     => 'psychiatrie',
            'endocrinologue' => 'endocrinologie',
            'nephrologue'    => 'nephrologie',
            'chirurgien'     => 'chirurgie',
            'orl'            => 'oto',
            'kine'           => 'readaptation',
            'kinesitherapeute' => 'readaptation',
            'tbib'           => 'generale',
            'tabib'          => 'generale'
        ];
        $mots = preg_split('/\s+/', $this->normaliser($question), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($mots as $mot){
            if (isset($synonymes[$mot])) {
                $mot = $synonymes[$mot];
            }
            if (strlen($mot) < 5 || in_array($mot, $exclus, true)){
                continue;
            }
            $prefixeMot = substr($mot, 0, 5);

            foreach ($this->specialites as $norm => $affichage){
                $motsSpecialite = preg_split('/\s+/', $norm, -1, PREG_SPLIT_NO_EMPTY);

                foreach ($motsSpecialite as $motSpec) {
                    if (strlen($motSpec) < 5 || in_array($motSpec, $exclus, true)) {
                        continue;
                    }
                    if ($prefixeMot === substr($motSpec, 0, 5)) {
                        return $affichage;
                    }
                }
            }
        }
        return null;
    }

    //fnc pour savoir el user yahki ala chnawa
    public function repondre($question){
        //keni urgence fama njewbou bel urgence w nkosou
        if ($this->estUrgence($question)) {
            return $this->reponseUrgence();
        }

        $res = $this->predireIntention($question);
        $classe = $res['classe'];

        //nsajlou les quest eli el model mafhemhomch w bad el admin inajem irenih alihom
        if (($classe === 'inconnu' || $classe === 'hors_sujet') && $this->normaliser($question) !== '') {
            (new chatbotQuestionC())->enregistrer($question, $this->normaliser($question), $classe, $res['proba']);
        }

        switch ($classe) {
            case 'salutation':
                return $this->reponseSalutation();
            case 'merci':
                return $this->reponseMerci();
            case 'pharmacie_ouverte':
                return $this->reponsePharmacie($question);
            case 'medicament_dispo':
                return $this->reponseDisponibilite($question);
            case 'posologie':
                return $this->reponsePosologie($question);
            case 'don_sang':
                return $this->reponseDon($question);
            case 'medecin':
                return $this->reponseMedecin($question);
            default:
                return $this->reponseNonComprise($classe);
        }   
    }

    //nchoufou ken fama urgence fel quest
    private function estUrgence($question){
        $q = ' ' . $this->normaliser($question) . ' ';

        $signes = [
            'urgence',
            'urgent',
            'samu',
            'ambulance',
            'empoisonnement',
            'surdose',
            'overdose',
            'intoxication',
            'avale trop',
            'douleur poitrine',
            'mal a la poitrine',
            'ne respire plus',
            'difficulte a respirer',
            'perdu connaissance',
            'inconscient',
            'convulsion',
            'hemorragie',
            'saigne beaucoup',
            'suicide',
            'urgences',
            'douleur a la poitrine',
            'douleurs poitrine',
            'crise cardiaque',
            'arret cardiaque',
            'n arrive pas a respirer',
            'etouffe',
            'se suicider'
        ];

        foreach ($signes as $signe) {
            if (strpos($q, ' ' . $signe . ' ') !== false) {
                return true;
            }
        }

        return false;
    }

    private function reponseSalutation(){
        return[
            'intention' => 'salutation',
            'texte' => "Bonjour ! Je suis l'assistant de Carthage Santé. Je peux vous aider à trouver une pharmacie ouverte, un medecin, un médicament, sa posologie ou une campagne de don de sang.",
            'liens' => []
        ];
    }

    private function reponseMerci(){
        return [
            'intention' => 'merci',
            'texte' => "Avec plaisir ! N'hésitez pas si vous avez d'autres questions.",
            'liens' => []
        ];
    }

    private function reponsePharmacie($question){
        $ville = $this->trouverVille($question);    
        $pc = new pharmacieC();
        $toute = $pc->ouvertesProches(null, null, 50);
        $liste = [];
        if($toute !== null){
            foreach($toute as $p){
                if ($ville !== null && $this->normaliser($p['ville']) !== $this->normaliser($ville)) {
                    continue;
                }
                $liste[] = $p ;
            }
        }
        $liste = array_slice($liste, 0, 3);
        $LaVille = ($ville !== null) ? " à {$ville}" : "";

        if(empty($liste)){
            return [
                'intention' => 'pharmacie_ouverte',
                'texte' => "Aucune pharmacie n'est ouverte en ce moment{$LaVille}.",
                'liens' => [
                    ['texte' => 'Voir la carte', 'url' => 'carte.php']
                ]
            ];
        }else{
            $lignes = ["Pharmacies ouvertes en ce moment{$LaVille} :"];
            $liens = [];

            foreach ($liste as $p) {
                $nom = $p['nom_officine'] ?? '';
                $villeP = $p['ville'] ?? '';
                $horaires = $p['horaires_ouverture'] ?? '';

                $lignes[] = "- {$nom} ({$villeP}) — {$horaires}";
                $liens[] = [
                    'texte' => $nom,
                    'url' => 'pharmacie.php?id=' . ($p['id_pharmacie'] ?? '')
                ];
            }

            $liens[] = ['texte' => 'Voir la carte', 'url' => 'carte.php'];

            return [
                'intention' => 'pharmacie_ouverte',
                'texte' => implode("\n", $lignes),
                'liens' => $liens
            ];
        }
    }

    private function reponseDisponibilite($question){
        $marque = $this->trouverMarque($question);

        if($marque === null){
            return [
                'intention' => 'medicament_dispo',
                'texte' => "De quel médicament parlez-vous ? Écrivez ou verifiez son nom!",
                'liens' => []
            ];
        }

        $rc = new rechercheC();
        $toute = $rc->medicaments($marque);
        $liste = [];
        if($toute !== null){
            foreach($toute as $p){
                if($p['nb_pharmacies'] <= 0){
                    continue ;
                }
                $liste[] = $p ;
            }
        }
        
        $liste = array_slice($liste, 0, 4);
        if(empty($liste)){
            return [
                'intention' => 'medicament_dispo',
                'texte' => "{$marque} n'est actuellement disponible dans aucune pharmacie.",
                'liens' => [
                    ['texte' => 'Voir des alternatives', 'url' => 'recherche_medicament.php?nom=' . urlencode($marque)]
                ]
            ];
        }else{
            $lignes = ["Disponibilité pour {$marque} :"];
            $liens = [];

            foreach ($liste as $m) {
                $nom = $m['nom'] ?? '';
                $nb = (int) ($m['nb_pharmacies'] ?? 0);
                $prix = number_format((float) ($m['prix_min'] ?? 0), 3, ',', ' ');

                $lignes[] = "- {$nom} : à partir de {$prix} DT dans {$nb} pharmacie(s)";
                $liens[] = [
                    'texte' => "Voir les pharmacies : {$nom}",
                    'url' => 'recherche_medicament.php?nom=' . urlencode($nom)
                ];
            }
            return [
                'intention' => 'medicament_dispo',
                'texte' => implode("\n", $lignes),
                'liens' => $liens
            ];
        }
    }

    private function reponsePosologie($question){
        $marque = $this->trouverMarque($question);

        if($marque === null){
            return [
                'intention' => 'posologie',
                'texte' => "De quel médicament voulez-vous connaître la posologie ? Écrivez ou verifiez son nom!",
                'liens' => []
            ];
        }

        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT nom, posologie FROM medicaments WHERE nom LIKE :n ORDER BY nom" );
            $req->execute([
                ":n" => $marque . '%'
            ]);
            $liste = $req->fetchAll();
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }

        $liste = array_slice($liste, 0, 4);
        if(empty($liste)){
            return [
                'intention' => 'posologie',
                'texte' => "Je n'ai pas trouvé {$marque} dans notre catalogue.",
                'liens' => []
            ];
        }

        $lignes = [];
        $liens = [];
        foreach ($liste as $m) {
            $nom = $m['nom'] ?? '';
            $poso = trim($m['posologie'] ?? '');

            if(empty($poso)){
                $lignes[] = "- {$nom} : la posologie n'est pas encore renseignée. Demandez conseil à votre pharmacien ou à votre médecin.";
            }else{
                $lignes[] = "- {$nom} : {$poso}";
            }

            $liens[] = [
                'texte' => "Voir les pharmacies : {$nom}",
                'url' => 'recherche_medicament.php?nom=' . urlencode($nom)
            ];
        }
        if(!empty($poso)){
                $lignes[] = "- Ces informations sont données à titre indicatif : suivez l'avis de votre médecin ou de votre pharmacien, surtout pour un enfant, une femme enceinte ou en cas de traitement en cours.";
            }
        return [
            'intention' => 'posologie',
            'texte' => implode("\n", $lignes),
            'liens' => $liens
        ];

        

    }

    private function reponseDon($question){
        $ville = $this->trouverVille($question);
        $rc = new rechercheC();
        $toute = $rc->campagnes('');
        $liste = [];

        foreach($toute as $c){
            if($ville !== null){
                if($this->normaliser($c['ville']) !== $this->normaliser($ville)){
                    continue ;
                }
            }
            $liste[] = $c;
        }
        $liste = array_slice($liste, 0, 3);
        $LaVille = ($ville !== null) ? " à {$ville}" : "";

        if(empty($liste)){
            return [
                'intention' => 'don_sang',
                'texte' => "Aucune campagne de don de sang n'est prévue pour le moment{$LaVille}.",
                'liens' => [
                    ['texte' => "Voir les campagnes",
                    'url' => 'campagnes_don.php']
                ]
            ];
        }

        $lignes = ["Campagnes de don de sang prévues pour le moment{$LaVille} :"];
        $liens = [];

        foreach ($liste as $c){
            $nom = $c['titre'] ?? '';
            $villeP = $c['ville'] ?? '';
            $lieu = $c['lieu'] ?? '';
            $place = max(0, $c['nb_places'] - $c['nb_inscrits']);
            $date = date('d/m/Y', strtotime($c['date_campagne']));
            $deb = substr($c['heure_debut'], 0, 5);
            $fin = substr($c['heure_fin'], 0, 5);


            $lignes[] = "- {$nom} — {$lieu} — ({$villeP}) — le {$date} de {$deb} à {$fin} — {$place} place(s) restante(s)";
            if($place > 0){
                $liens[] = [
                    'texte' => "S'inscrire : $nom",
                    'url' => 'inscription_don.php?id_campagne=' . ($c['id_campagne'] ?? '')
                ];
            }
        }

        $liens[] = ['texte' => 'Toutes les campagnes', 'url' => 'campagnes_don.php'];

        return [
            'intention' => 'don_sang',
            'texte' => implode("\n", $lignes),
            'liens' => $liens
        ];
    }

    private function reponseNonComprise($intention = 'inconnu'){
        return [
            'intention' => $intention,
            'texte' => "Je n'ai pas bien compris votre question. Voici ce que je sais faire : trouver une pharmacie ouverte ou un medecin, savoir si un médicament est disponible, donner sa posologie, ou vous parler des campagnes de don de sang.",
            'liens' => []
        ];
    }

    private function reponseMedecin($question){
        $ville = $this->trouverVille($question);
        $spec = $this->trouverSpecialite($question);

        if($ville === null && $spec === null){
            return [
                'intention' => 'medecin',
                'texte' => "Quelle spécialité cherchez-vous ?",
                'liens' => [
                    ['texte' => 'Voir tous les médecins', 'url' => 'liste_medecins.php']
                ]
            ];
        }

        $rc = new rechercheC();
        $toute = $rc->medecins($spec ?? '');
        $liste = [];
        if($toute !== null){
            foreach($toute as $m){
                if ($ville !== null && $this->normaliser($m['ville']) !== $this->normaliser($ville)) {
                    continue;
                }
                $liste[] = $m ;
            }
        }
        $liste = array_slice($liste, 0, 3);
        $LaVille = ($ville !== null) ? " à {$ville}" : "";

        if(empty($liste)){
            return [
                'intention' => 'medecin',
                'texte' => "Aucun médecin trouvé pour cette recherche{$LaVille}.",
                'liens' => [
                    ['texte' => 'Voir tous les médecins', 'url' => 'liste_medecins.php']
                ]
            ];
        }

        $lignes = ["Médecin trouvé pour cette recherche{$LaVille} :"];
        $liens = [];

        foreach ($liste as $m) {
            $nom = $m['nom'] ?? '';
            $pnom = $m['prenom'] ?? '';
            $spe = $m['specialite'] ?? '';
            $villeP = $m['ville'] ?? '';
            $horaires = $m['horaires_travail'] ?? '';

            $lignes[] = "- Dr. {$pnom} {$nom}, {$spe}, {$villeP} — {$horaires}";
            $liens[] = [
                'texte' => 'Réserver : Dr ' . $nom,
                'url' => 'add_rdv.php?id_medecin=' . ($m['id_medecin'] ?? '')
            ];
        }

        $urlListe = $spec !== null ? 'liste_medecins.php?specialite=' . urlencode($spec) : 'liste_medecins.php';
        $liens[] = ['texte' => 'Voir tous les médecins', 'url' => $urlListe];

        return [
            'intention' => 'medecin',
            'texte' => implode("\n", $lignes),
            'liens' => $liens
        ];
    }

    private function reponseUrgence(){
        return [
            'intention' => 'urgence',
            'texte' => "Si vous ou une autre personne êtes en danger, appelez immédiatement le 190 (SAMU) ou rendez-vous aux urgences les plus proches. Je suis un assistant du site et je ne peux pas évaluer une situation médicale.",
            'liens' => []
        ];
    }
}
?>