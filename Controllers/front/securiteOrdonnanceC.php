<?php
require_once __DIR__ . '/../../db.php';

// ============ CONTROLLER : verification de securite d'une ordonnance ============
// Compare le contenu de l'ordonnance avec : les allergies du patient, ses antecedents,
// ses ordonnances recentes, et les medicaments entre eux. Rien n'est enregistre ici (lecture seule).
class securiteOrdonnanceC{

    // ordonnances des 90 derniers jours prises en compte comme "traitement recent"
    const JOURS_RECENTS = 90;

    // Familles de medicaments : cle => libelle, mots a chercher (sans accents, en minuscules), alias pour le texte des allergies
    private $familles = [
        'penicillines'   => ['Pénicillines', ['penicilline', 'amoxicilline', 'ampicilline', 'augmentin', 'clamoxyl', 'oracilline', 'bristopen', 'flucloxacilline'], []],
        'cephalosporines'=> ['Céphalosporines', ['cefixime', 'ceftriaxone', 'cefuroxime', 'cefalexine', 'cefadroxil', 'cefpodoxime', 'oroken', 'claforan'], ['cephalosporine']],
        'aines'          => ['Anti-inflammatoires (AINS) / aspirine', ['aspirine', 'acide acetylsalicylique', 'aspegic', 'ibuprofene', 'diclofenac', 'ketoprofene', 'naproxene', 'voltarene', 'advil', 'nurofen', 'brufen', 'profenid', 'piroxicam', 'celecoxib'], ['anti inflammatoire', 'aine']],
        'sulfamides'     => ['Sulfamides', ['sulfamide', 'sulfametoxazole', 'sulfamethoxazole', 'bactrim', 'cotrimoxazole', 'sulfadiazine'], []],
        'macrolides'     => ['Macrolides', ['clarithromycine', 'erythromycine', 'azithromycine', 'josamycine', 'spiramycine', 'zithromax'], []],
        'quinolones'     => ['Quinolones', ['ciprofloxacine', 'ofloxacine', 'levofloxacine', 'norfloxacine', 'ciflox'], ['fluoroquinolone']],
        'tetracyclines'  => ['Cyclines', ['doxycycline', 'tetracycline', 'minocycline', 'vibramycine'], ['cycline']],
        'paracetamol'    => ['Paracétamol', ['paracetamol', 'doliprane', 'efferalgan', 'dafalgan', 'panadol'], []],
        'opioides'       => ['Opioïdes', ['codeine', 'tramadol', 'morphine', 'contramal'], ['opiace', 'opioide']],
        'benzodiazepines'=> ['Benzodiazépines', ['diazepam', 'bromazepam', 'lorazepam', 'alprazolam', 'lexomil', 'xanax', 'temesta', 'valium'], ['benzodiazepine']],
        'corticoides'    => ['Corticoïdes', ['prednisone', 'prednisolone', 'cortancyl', 'solupred', 'dexamethasone', 'betamethasone', 'hydrocortisone', 'methylprednisolone', 'medrol'], ['corticoide', 'cortisone']],
        'anticoagulants' => ['Anticoagulants / antiagrégants', ['warfarine', 'coumadine', 'previscan', 'acenocoumarol', 'sintrom', 'rivaroxaban', 'xarelto', 'apixaban', 'eliquis', 'heparine', 'lovenox', 'clopidogrel', 'plavix'], ['anticoagulant']],
        'statines'       => ['Statines', ['simvastatine', 'atorvastatine', 'rosuvastatine', 'tahor', 'zocor'], ['statine']],
        'metronidazole'  => ['Métronidazole', ['metronidazole', 'flagyl'], []],
        'methotrexate'   => ['Méthotrexate', ['methotrexate'], []],
        'retinoides'     => ['Isotrétinoïne', ['isotretinoine', 'roaccutane'], []],
        'iode'           => ['Produits iodés', ['iode', 'betadine', 'povidone'], []]
    ];

    // Interactions entre 2 familles : [famille A, famille B, niveau (bloquant / precaution), message]
    private $interactions = [
        ['aines', 'anticoagulants', 'bloquant', "Risque hémorragique majeur (anti-inflammatoire/aspirine + anticoagulant)."],
        ['aines', 'methotrexate', 'bloquant', "Toxicité du méthotrexate fortement augmentée par les anti-inflammatoires."],
        ['tetracyclines', 'retinoides', 'bloquant', "Risque d'hypertension intracrânienne (cycline + isotrétinoïne)."],
        ['opioides', 'benzodiazepines', 'bloquant', "Risque de dépression respiratoire (opioïde + benzodiazépine)."],
        ['aines', 'corticoides', 'precaution', "Risque d'ulcère et d'hémorragie digestive."],
        ['statines', 'macrolides', 'precaution', "Risque de toxicité musculaire (rhabdomyolyse)."],
        ['quinolones', 'corticoides', 'precaution', "Risque de rupture tendineuse augmenté."],
        ['metronidazole', 'anticoagulants', 'precaution', "L'effet de l'anticoagulant peut être augmenté."]
    ];

    // Antecedents du dossier : [mot(s) cherches (regex), famille, niveau, message]
    private $antecedents = [
        ['diabete', 'corticoides', 'precaution', "Les corticoïdes peuvent déséquilibrer la glycémie (antécédent : diabète)."],
        ['ulcere|gastrite', 'aines', 'bloquant', "Anti-inflammatoire déconseillé (antécédent d'ulcère ou de gastrite)."],
        ['insuffisance renale', 'aines', 'bloquant', "Anti-inflammatoire déconseillé (insuffisance rénale)."],
        ['asthme', 'aines', 'precaution', "Les anti-inflammatoires peuvent déclencher une crise (antécédent : asthme)."],
        ['hypertension|tension elevee', 'aines', 'precaution', "Les anti-inflammatoires peuvent augmenter la tension artérielle."]
    ];

    // ---------- Met un texte en minuscules, sans accents ni ponctuation ----------
    // $negation = true : on enleve d'abord les phrases du type "pas d'allergie a ...", "aucune allergie"
    public function normaliser($texte, $negation = false): string{
        $t = mb_strtolower((string) $texte, 'UTF-8');
        $t = strtr($t, ['à'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','œ'=>'oe']);
        if ($negation) {
            $t = preg_replace('/\b(pas d|pas de|aucun|aucune|sans|non)\b[^.;,\n]{0,30}/u', ' ', $t);
        }
        $t = preg_replace('/[^a-z0-9]+/', ' ', $t);
        return ' ' . trim($t) . ' ';
    }

    // ---------- Un mot est-il dans le texte ? (debut de mot : "amoxicilline" trouve "amoxicillines") ----------
    private function contient(string $texteNormalise, string $mot): bool{
        return strpos($texteNormalise, ' ' . $mot) !== false;
    }

    // ---------- Familles de medicaments trouvees dans un texte : [famille => [mots trouves]] ----------
    public function trouverFamilles($texte): array{
        $t = $this->normaliser($texte);
        $trouve = [];
        foreach ($this->familles as $cle => $f) {
            foreach ($f[1] as $mot) {
                if ($this->contient($t, $mot)) {
                    $trouve[$cle][] = $mot;
                }
            }
        }
        return $trouve;
    }

    // ---------- Familles auxquelles le patient est allergique (texte libre du dossier) ----------
    private function famillesAllergie($texteAllergies): array{
        $t = $this->normaliser($texteAllergies, true);
        $res = [];
        foreach ($this->familles as $cle => $f) {
            foreach (array_merge($f[1], $f[2], [$this->normaliser($f[0])]) as $mot) {
                $mot = trim($mot);
                if ($mot !== '' && $this->contient($t, $mot)) {
                    $res[$cle] = true;
                    break;
                }
            }
        }
        return $res;
    }

    // ---------- READ : allergies + antecedents du patient (table dossier) ----------
    private function dossierPatient($idPatient): array{
        $db = config::getConnexion();
        $req = $db->prepare("SELECT allergies, antecedent_medicaux FROM dossier
                             WHERE id_utilisateur = :p ORDER BY id_dossier DESC LIMIT 1");
        $req->execute([":p" => $idPatient]);
        return $req->fetch() ?: [];
    }

    // ---------- READ : ordonnances des 90 derniers jours du patient (autres rdv) ----------
    private function ordonnancesRecentes($idPatient, $idRdv): array{
        $db = config::getConnexion();
        $req = $db->prepare("SELECT o.contenu, o.date_emission FROM ordonnances o
                             JOIN rendez_vous rv ON o.id_rendez_vous = rv.id_rendez_vous
                             WHERE rv.id_patient = :p AND o.id_rendez_vous <> :r AND o.date_emission >= :d");
        $req->execute([":p" => $idPatient, ":r" => $idRdv, ":d" => date('Y-m-d', time() - self::JOURS_RECENTS * 24 * 3600)]);
        return $req->fetchAll();
    }

    // ---------- Une alerte = niveau + titre + message ----------
    private function alerte($niveau, $titre, $message): array{
        return ['niveau' => $niveau, 'titre' => $titre, 'message' => $message];
    }

    // ---------- Fonction principale : renvoie la liste des alertes pour ce contenu ----------
    public function verifier($idRdv, $contenu): array{
        $alertes = [];
        $actuel = $this->trouverFamilles($contenu);
        if (empty($actuel)) {
            return $alertes;   // aucun medicament connu dans le texte : rien a verifier
        }

        try{
            $db = config::getConnexion();
            $req = $db->prepare("SELECT id_patient FROM rendez_vous WHERE id_rendez_vous = :id");
            $req->execute([":id" => $idRdv]);
            $idPatient = (int) $req->fetchColumn();
            $dossier = $this->dossierPatient($idPatient);
            $recentes = $this->ordonnancesRecentes($idPatient, $idRdv);
        }catch(Exception $e){
            return $alertes;   // en cas de probleme on n'empeche pas le medecin de travailler
        }

        // 1) ALLERGIES du dossier
        $allergies = $this->famillesAllergie($dossier['allergies'] ?? '');
        foreach ($actuel as $cle => $mots) {
            if (isset($allergies[$cle])) {
                $alertes[] = $this->alerte('bloquant', 'Allergie déclarée',
                    "Le dossier indique une allergie : " . $this->familles[$cle][0] . ". L'ordonnance contient : " . implode(', ', $mots) . ".");
            }
        }
        // allergie aux penicillines : reaction croisee possible avec les cephalosporines
        if (isset($allergies['penicillines']) && isset($actuel['cephalosporines'])) {
            $alertes[] = $this->alerte('precaution', 'Allergie croisée possible',
                "Allergie aux pénicillines et céphalosporine prescrite (" . implode(', ', $actuel['cephalosporines']) . ") : risque de réaction croisée.");
        }

        // 2) INTERACTIONS entre les medicaments de l'ordonnance
        foreach ($this->interactions as $i) {
            if (isset($actuel[$i[0]]) && isset($actuel[$i[1]])) {
                $alertes[] = $this->alerte($i[2], 'Interaction médicamenteuse',
                    $this->familles[$i[0]][0] . " + " . $this->familles[$i[1]][0] . " : " . $i[3]);
            }
        }

        // 3) INTERACTIONS avec une ordonnance recente (traitement peut-etre encore en cours : niveau "precaution")
        foreach ($recentes as $r) {
            $ancien = $this->trouverFamilles($r['contenu']);
            foreach ($this->interactions as $i) {
                if ((isset($actuel[$i[0]]) && isset($ancien[$i[1]])) || (isset($actuel[$i[1]]) && isset($ancien[$i[0]]))) {
                    $alertes[] = $this->alerte('precaution', 'Interaction avec une ordonnance récente',
                        "Ordonnance du " . date('d/m/Y', strtotime($r['date_emission'])) . " : " . $this->familles[$i[0]][0] . " + " . $this->familles[$i[1]][0] . " : " . $i[3]);
                }
            }
        }

        // 4) ANTECEDENTS du dossier
        $ante = $this->normaliser($dossier['antecedent_medicaux'] ?? '', true);
        foreach ($this->antecedents as $a) {
            if (isset($actuel[$a[1]]) && preg_match('/ (' . $a[0] . ')/', $ante)) {
                $alertes[] = $this->alerte($a[2], 'Antécédent du patient', $a[3]);
            }
        }
        return $alertes;
    }

    // ---------- Y a-t-il au moins une alerte bloquante ? ----------
    public function aBloquante(array $alertes): bool{
        foreach ($alertes as $a) {
            if ($a['niveau'] === 'bloquant') {
                return true;
            }
        }
        return false;
    }

    // ---------- HTML de l'encadre d'alertes (utilise par ordonnance.php ET par la verification en direct) ----------
    public function html(array $alertes): string{
        $h = fn($t) => htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
        if (empty($alertes)) {
            return '<div class="alert alert-success py-2 mb-0"><i class="bi bi-shield-check me-1"></i>Aucune allergie ni interaction détectée.</div>';
        }
        $out = '';
        foreach ($alertes as $a) {
            $rouge = $a['niveau'] === 'bloquant';
            $out .= '<div class="alert ' . ($rouge ? 'alert-danger' : 'alert-warning') . ' py-2 mb-2">'
                  . '<i class="bi ' . ($rouge ? 'bi-exclamation-octagon-fill' : 'bi-exclamation-triangle-fill') . ' me-1"></i>'
                  . '<strong>' . $h($a['titre']) . ' :</strong> ' . $h($a['message']) . '</div>';
        }
        if ($this->aBloquante($alertes)) {
            $out .= '<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="forcer" value="1" id="forcer">'
                  . '<label class="form-check-label" for="forcer">Je confirme l\'ordonnance malgré l\'alerte (l\'action sera enregistrée dans le journal).</label></div>';
        }
        return $out;
    }
}
?>