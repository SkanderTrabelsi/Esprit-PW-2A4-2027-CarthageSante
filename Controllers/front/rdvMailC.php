<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/mailC.php';   // le systeme d'envoi de Skander (meme .env)

// ============ CONTROLLER : tous les emails du module rendez-vous ============
class rdvMailC{

    // ---------- READ : tout ce qu'il faut pour ecrire un email (patient, medecin, date...) ----------
    public function infosRdv($id){
        $db = config::getConnexion();
        try{
                        $req = $db->prepare("SELECT rv.id_rendez_vous, rv.date_rendez_vous, rv.type_rendez_vous, rv.statut, rv.date_creation,
                                        up.email AS patient_email, up.prenom AS patient_prenom, up.nom AS patient_nom,
                                        um.email AS medecin_email, um.prenom AS medecin_prenom, um.nom AS medecin_nom,
                                        m.specialite, m.adresse_cabinet, m.ville
                                 FROM rendez_vous rv
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 WHERE rv.id_rendez_vous = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();
        }catch(Exception $e){
            return false;
        }
    }

    // ---------- Les 3 lignes de details communes a tous les emails ----------
    private function details(array $i): array{
        $lieu = ($i['type_rendez_vous'] === 'en_ligne')
            ? 'Consultation en ligne'
            : 'Au cabinet' . (!empty($i['adresse_cabinet']) ? ' : ' . $i['adresse_cabinet'] . ', ' . $i['ville'] : '');
        return [
            'Médecin : Dr ' . $i['medecin_prenom'] . ' ' . $i['medecin_nom'] . ' (' . $i['specialite'] . ')',
            'Date : ' . date('d/m/Y \à H:i', strtotime($i['date_rendez_vous'])),
            'Lieu : ' . $lieu
        ];
    }

    // ---------- Fabrique le HTML de l'email (simple, aux couleurs du site) ----------
    private function modeleHtml(string $titre, array $lignes): string{
        $h = function ($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); };
        $corps = '';
        foreach ($lignes as $l) {
            $corps .= '<p style="margin:6px 0;">' . $h($l) . '</p>';
        }
        return '<div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;border:1px solid #e3e3e3;border-radius:8px;overflow:hidden;">'
            . '<div style="background:#104840;color:#ffffff;padding:16px 20px;font-size:18px;">CarthageSanté</div>'
            . '<div style="padding:20px;color:#3c4049;">'
            . '<h3 style="color:#104840;margin-top:0;">' . $h($titre) . '</h3>' . $corps
            . '</div></div>';
    }

    // ---------- Envoi : on utilise mailC (meme .env et meme compte que le reste du site) ----------
    private function envoyer($destinataire, string $sujet, string $titre, array $lignes): bool{
        if (empty($destinataire)) {
            return false;
        }
        return (new mailC())->envoyer($destinataire, $sujet, $this->modeleHtml($titre, $lignes));
    }

    // ================= LES EMAILS =================

    // 1) Le medecin a confirme le rdv -> email au patient
    public function confirmation($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $lignes = array_merge(['Bonjour ' . $i['patient_prenom'] . ',', 'Votre rendez-vous est confirmé.'], $this->details($i));
        return $this->envoyer($i['patient_email'], 'Rendez-vous confirmé', 'Rendez-vous confirmé', $lignes);
    }

    // 2) Le creneau demande est deja confirme pour un autre patient -> email au patient
    public function creneauDejaPris($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $lignes = array_merge(
            ['Bonjour ' . $i['patient_prenom'] . ',',
             "Le créneau que vous avez choisi est déjà confirmé pour un autre patient. Veuillez modifier l'horaire de votre rendez-vous."],
            $this->details($i),
            ['Connectez-vous, ouvrez « Mes rendez-vous » puis cliquez sur « Modifier » pour choisir un autre créneau.']
        );
        return $this->envoyer($i['patient_email'], 'Créneau indisponible : veuillez modifier l\'horaire', 'Créneau indisponible', $lignes);
    }

    // 3) Le medecin a refuse une demande (rdv en attente) -> email au patient
    public function refus($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $lignes = array_merge(['Bonjour ' . $i['patient_prenom'] . ',', "Le médecin n'a pas pu accepter votre demande de rendez-vous."], $this->details($i), ['Vous pouvez réserver un autre créneau ou un autre médecin.']);
        return $this->envoyer($i['patient_email'], 'Demande de rendez-vous refusée', 'Rendez-vous refusé', $lignes);
    }

    // 4a) Le patient annule -> email au patient (accuse) et au medecin (information)
    public function annulationParPatient($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $details = $this->details($i);
        $ok1 = $this->envoyer($i['patient_email'], 'Rendez-vous annulé', 'Rendez-vous annulé',
            array_merge(['Bonjour ' . $i['patient_prenom'] . ',', 'Votre rendez-vous a bien été annulé.'], $details));
        $ok2 = $this->envoyer($i['medecin_email'], 'Un patient a annulé son rendez-vous', 'Rendez-vous annulé',
            array_merge(['Bonjour Dr ' . $i['medecin_nom'] . ',', 'Le patient ' . $i['patient_prenom'] . ' ' . $i['patient_nom'] . ' a annulé son rendez-vous.'], $details));
        return $ok1 && $ok2;
    }

    // 4b) Le medecin annule un rdv deja confirme -> email au patient
    public function annulationParMedecin($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $lignes = array_merge(['Bonjour ' . $i['patient_prenom'] . ',', "Nous sommes désolés : le médecin a dû annuler votre rendez-vous."], $this->details($i), ['Vous pouvez réserver un nouveau créneau depuis votre espace.']);
        return $this->envoyer($i['patient_email'], 'Rendez-vous annulé par le médecin', 'Rendez-vous annulé', $lignes);
    }
        // 4c) Le patient reporte un rdv confirme -> email au patient et au medecin (qui doit confirmer le nouveau creneau)
    public function reportParPatient($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $details = $this->details($i);
        $ok1 = $this->envoyer($i['patient_email'], 'Rendez-vous reporté', 'Rendez-vous reporté',
            array_merge(['Bonjour ' . $i['patient_prenom'] . ',', 'Votre rendez-vous a été reporté. Le médecin doit confirmer le nouveau créneau.'], $details));
        $ok2 = $this->envoyer($i['medecin_email'], 'Un patient a reporté son rendez-vous', 'Rendez-vous reporté',
            array_merge(['Bonjour Dr ' . $i['medecin_nom'] . ',', 'Le patient ' . $i['patient_prenom'] . ' ' . $i['patient_nom'] . ' a reporté son rendez-vous. Merci de confirmer le nouveau créneau.'], $details));
        return $ok1 && $ok2;
    }
    // 5) Rappel 24 h avant -> email au patient
    public function rappel24h($id): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }
        $lignes = array_merge(['Bonjour ' . $i['patient_prenom'] . ',', 'Rappel : vous avez un rendez-vous dans moins de 24 heures.'], $this->details($i));
        return $this->envoyer($i['patient_email'], 'Rappel de votre rendez-vous', 'Rappel de rendez-vous', $lignes);
    }

    // ---------- Envoie les rappels a tous les rdv confirmes qui ont lieu dans les 24 h ----------
    // rappel_envoye = 1 pour ne jamais envoyer 2 fois le meme rappel. Retourne le nombre d'emails envoyes.
    public function envoyerRappels(): int{
        $db = config::getConnexion();
        $n = 0;
        try{
            $req = $db->prepare("SELECT id_rendez_vous FROM rendez_vous
                                 WHERE statut = 'confirme' AND rappel_envoye = 0
                                 AND date_rendez_vous > :maintenant AND date_rendez_vous <= :dans24h
                                 LIMIT 20");
            $req->execute([":maintenant" => date('Y-m-d H:i:s'), ":dans24h" => date('Y-m-d H:i:s', time() + 24 * 3600)]);
            foreach ($req->fetchAll() as $r) {
                if ($this->rappel24h($r['id_rendez_vous'])) {
                    $maj = $db->prepare("UPDATE rendez_vous SET rappel_envoye = 1 WHERE id_rendez_vous = :id");
                    $maj->execute([":id" => $r['id_rendez_vous']]);
                    $n++;
                }
            }
        }catch(Exception $e){
            // colonne rappel_envoye absente ? on retourne ce qui a deja ete envoye
        }
        return $n;
        }
            // ---------- METIER 15 : email d'anomalie -> au medecin concerne ----------
    // $type : 'sans_consultation' | 'sans_ordonnance' | 'sans_reponse' (les 3 listes de la page Anomalies)
    // L'email decrit exactement l'anomalie detectee : quoi, quel rdv, quel patient, et ce que le medecin doit faire
    public function anomalie($id, string $type): bool{
        $i = $this->infosRdv($id);
        if (!$i) { return false; }

        // titre de l'anomalie | ce qui a ete constate | ce que le medecin doit faire
        $textes = [
            'sans_consultation' => [
                'Rendez-vous en ligne sans consultation',
                "Ce rendez-vous en ligne est " . ($i['statut'] === 'termine' ? 'terminé' : 'confirmé') . " mais le lien de visioconférence n'a pas été créé.",
                "Connectez-vous, ouvrez « Mes rendez-vous patients », cliquez sur « Consultation » puis sur « Générer le lien »."
            ],
            'sans_ordonnance' => [
                'Rendez-vous terminé sans ordonnance',
                "Ce rendez-vous est terminé mais aucune ordonnance n'a été enregistrée.",
                "Si une ordonnance est nécessaire, ouvrez « Mes rendez-vous patients » puis « Ordonnance ». Sinon, vous pouvez ignorer ce message."
            ],
            'sans_reponse' => [
                'Demande de rendez-vous sans réponse',
                "Cette demande est en attente depuis plus de 48 h (reçue le " . date('d/m/Y \à H:i', strtotime($i['date_creation'])) . ") : vous ne l'avez ni confirmée ni refusée.",
                "Connectez-vous, ouvrez « Mes rendez-vous patients » puis confirmez ou refusez la demande."
            ]
        ];
        if (!isset($textes[$type])) { return false; }
        [$titre, $constat, $action] = $textes[$type];

        $lignes = array_merge(
            ['Bonjour Dr ' . $i['medecin_nom'] . ',',
             'Anomalie détectée par l\'administration : ' . $titre . '.',
             $constat,
             'Rendez-vous n° ' . $i['id_rendez_vous'],
             'Patient : ' . $i['patient_prenom'] . ' ' . $i['patient_nom']],
            $this->details($i),
            [$action]
        );
        return $this->envoyer($i['medecin_email'], 'Anomalie : ' . $titre . ' (rdv n° ' . $i['id_rendez_vous'] . ')', 'Anomalie à corriger', $lignes);
    }
}
?>