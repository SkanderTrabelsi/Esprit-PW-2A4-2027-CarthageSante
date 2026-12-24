<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/rendez_vous.php';
require_once __DIR__ . '/rdvMailC.php';   // emails du module rendez-vous

// ============ CONTROLLER : tout le SQL de rendez_vous est ici ============
class rendez_vousC{

   
    const SEUIL_BLOCAGE = 3;
        // METIER 4 : delai minimum entre la reservation et le rendez-vous (en heures)
    const DELAI_MIN_HEURES = 2;
    // METIER 6 : nombre maximum de reports d'un meme rendez-vous confirme
    const MAX_REPORTS = 1;

    // ---------- READ : les rdv d'un seul patient (Front Office) ----------
    public function listeRdvPatient($id_patient){
        $db = config::getConnexion();
        try{
                        $req = $db->prepare("SELECT rv.*,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom,
                                        m.specialite,
                                        c.plateforme, c.lien_reunion, c.heure_debut, c.heure_fin,
                                        (SELECT COUNT(*) FROM documents d WHERE d.id_rendez_vous = rv.id_rendez_vous) AS nb_documents
                                 FROM rendez_vous rv
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 LEFT JOIN consultations_en_ligne c ON c.id_rendez_vous = rv.id_rendez_vous
                                 WHERE rv.id_patient = :id
                                 ORDER BY rv.date_rendez_vous DESC");
            $req->execute([":id" => $id_patient]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- READ : un seul rdv (pour le formulaire de modification) ----------
    public function affRdv($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM rendez_vous WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();   // tableau, ou false si introuvable
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- READ : liste des medecins actifs (pour le <select> du formulaire) ----------
    public function listeMedecins(){
        $db = config::getConnexion();
        try{
            $req = $db->query("SELECT m.id_medecin, m.specialite, m.ville, m.teleconsultation_active,
                                      u.nom, u.prenom
                               FROM medecins m
                               JOIN utilisateurs u ON m.id_utilisateur = u.id_utilisateur
                               WHERE u.statut = 'actif'
                               ORDER BY u.nom");
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- CREATE ----------
    public function addRdv($r){
        $db = config::getConnexion();
        try{
            // date_creation se remplit toute seule (valeur par defaut de la base)
            $req = $db->prepare("INSERT INTO rendez_vous
                (id_patient, id_medecin, date_rendez_vous, statut, type_rendez_vous,
                 description_symptomes, duree_symptomes, niveau_urgence)
                VALUES (:p, :m, :d, :s, :t, :desc, :duree, :u)");
            $req->execute([
                ":p" => $r->id_patient,
                ":m" => $r->id_medecin,
                ":d" => $r->date_rendez_vous,
                ":s" => $r->statut,
                ":t" => $r->type_rendez_vous,
                ":desc" => $r->description_symptomes,
                ":duree" => $r->duree_symptomes,
                ":u" => $r->niveau_urgence
            ]);
                        // METIER 13 : on note la creation dans le journal
            $this->journaliser([
                'id_rendez_vous' => (int) $db->lastInsertId(),
                'id_patient' => $r->id_patient,
                'id_medecin' => $r->id_medecin,
                'date_rendez_vous' => $r->date_rendez_vous
            ], null, 'creation');
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- UPDATE : le patient modifie son rdv (le statut ne change pas ici) ----------
        public function updateRdv($id, $r){
        $ancien = $this->affRdv($id);   // METIER 13 : l'ancien rdv, pour savoir ce qui a change
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET
                id_medecin = :m, date_rendez_vous = :d, type_rendez_vous = :t,
                description_symptomes = :desc, duree_symptomes = :duree, niveau_urgence = :u
                WHERE id_rendez_vous = :id");
            $req->execute([
                ":m" => $r->id_medecin,
                ":d" => $r->date_rendez_vous,
                ":t" => $r->type_rendez_vous,
                ":desc" => $r->description_symptomes,
                ":duree" => $r->duree_symptomes,
                ":u" => $r->niveau_urgence,
                ":id" => $id
            ]);
            // METIER 13 : on note la modification (seulement si quelque chose a vraiment change)
            if ($ancien) {
                $details = $this->decrireModifications($ancien, $r);
                if ($details !== '') {
                    $apres = array_merge($ancien, [
                        'id_medecin' => $r->id_medecin,
                        'date_rendez_vous' => $r->date_rendez_vous
                    ]);
                    $this->journaliser($apres, null, 'modification', null, $details);
                }
            }
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // METIER 13 : texte qui decrit ce qui a change entre l'ancien rdv (tableau de la base) et le nouveau ($r = objet rendez_vous)
    private function decrireModifications(array $ancien, $r): string{
        $types = ['cabinet' => 'Au cabinet', 'en_ligne' => 'En ligne'];
        $urgences = ['faible' => 'Faible', 'moyen' => 'Moyen', 'eleve' => 'Élevé'];
        $diff = [];

        // date : on compare des timestamps (le formulaire et la base n'ont pas le meme format)
        if (strtotime($ancien['date_rendez_vous']) !== strtotime($r->date_rendez_vous)) {
            $diff[] = "Date : " . date('d/m/Y H:i', strtotime($ancien['date_rendez_vous']))
                    . " → " . date('d/m/Y H:i', strtotime($r->date_rendez_vous));
        }
        if ((int) $ancien['id_medecin'] !== (int) $r->id_medecin) {
            $diff[] = "Médecin changé";
        }
        if ($ancien['type_rendez_vous'] !== $r->type_rendez_vous) {
            $diff[] = "Type : " . ($types[$ancien['type_rendez_vous']] ?? $ancien['type_rendez_vous'])
                    . " → " . ($types[$r->type_rendez_vous] ?? $r->type_rendez_vous);
        }
        if (trim((string) $ancien['description_symptomes']) !== trim((string) $r->description_symptomes)) {
            $diff[] = "Symptômes modifiés";
        }
        if ((string) ($ancien['duree_symptomes'] ?? '') !== (string) ($r->duree_symptomes ?? '')) {
            $diff[] = "Durée : " . (($ancien['duree_symptomes'] ?? '') !== '' ? $ancien['duree_symptomes'] : 'vide')
                    . " → " . (((string) ($r->duree_symptomes ?? '')) !== '' ? $r->duree_symptomes : 'vide');
        }
        if ($ancien['niveau_urgence'] !== $r->niveau_urgence) {
            $diff[] = "Urgence : " . ($urgences[$ancien['niveau_urgence']] ?? $ancien['niveau_urgence'])
                    . " → " . ($urgences[$r->niveau_urgence] ?? $r->niveau_urgence);
        }
        return implode(' ; ', $diff);
    }

    // ---------- "DELETE" cote patient : on annule (on garde l'historique) ----------
        public function annulerRdv($id){
        $rdv = $this->affRdv($id);   // METIER 13 : on garde l'ancien statut pour le journal
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET statut = 'annule' WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
            if ($rdv) {
                $this->journaliser($rdv, $rdv['statut'], 'annule');   // METIER 13
            }
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
        // EMAIL 4a : annulation par le patient (patient + medecin)
        (new rdvMailC())->annulationParPatient($id);
    }

    // ---------- DELETE cote admin : suppression definitive ----------
    public function removeRdv($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM rendez_vous WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ================= PARTIE MEDECIN =================

    // rendez_vous.id_medecin contient medecins.id_medecin (PAS id_utilisateur) -> on le retrouve
    public function idMedecinParUtilisateur($id_utilisateur){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT id_medecin FROM medecins WHERE id_utilisateur = :id");
            $req->execute([":id" => $id_utilisateur]);
            $id = $req->fetchColumn();
            return $id === false ? 0 : (int) $id;   // 0 = ce compte n'a pas de fiche medecin
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- READ : les rdv recus par un medecin (les plus urgents d'abord) ----------
    public function listeRdvMedecin($id_medecin){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT rv.*,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom,
                                         up.telephone AS patient_telephone,
                                        (SELECT COUNT(*) FROM documents d WHERE d.id_rendez_vous = rv.id_rendez_vous) AS nb_documents,
                                        (SELECT COUNT(*) FROM ordonnances o WHERE o.id_rendez_vous = rv.id_rendez_vous) AS nb_ordonnances
                                 FROM rendez_vous rv
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 WHERE rv.id_medecin = :id
                                 ORDER BY FIELD(rv.niveau_urgence, 'eleve', 'moyen', 'faible'),
                                          rv.date_rendez_vous ASC");
            $req->execute([":id" => $id_medecin]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- UPDATE du statut par le medecin (confirmer / refuser / terminer) ----------
    // Retourne true si le changement est permis et fait, false sinon.
    public function changerStatut($id, $nouveauStatut, $id_medecin){
        // METIER 11 : le bouton "Patient absent" du medecin passe par ici
        if ($nouveauStatut === 'absent') {
            return $this->marquerAbsent($id, $id_medecin);
        } // <--- manquait ici

        // transitions permises : statut actuel => statuts possibles
        $permis = [
            'en_attente' => ['confirme', 'annule'],
            'confirme' => ['termine', 'annule']
        ];

        $rdv = $this->affRdv($id);
        // le rdv doit exister et appartenir a CE medecin
        if (!$rdv || (int) $rdv['id_medecin'] !== (int) $id_medecin) {
            return false;
        }
        // la transition doit etre permise
        if (!isset($permis[$rdv['statut']]) || !in_array($nouveauStatut, $permis[$rdv['statut']], true)) {
            return false;
        }
                // un rdv manque (date passee) ne peut plus etre confirme
        if ($nouveauStatut === 'confirme' && $this->estExpire($rdv)) {
            return false;
        }
        // anti double reservation : on ne confirme pas 2 rdv qui se chevauchent (45 min)
        if ($nouveauStatut === 'confirme' && $this->chevauchementConfirme($id_medecin, $rdv['date_rendez_vous'], $id)) {
            // EMAIL 2 : creneau deja confirme pour un autre patient -> le patient doit modifier l'horaire
            (new rdvMailC())->creneauDejaPris($id);
            return false;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET statut = :s WHERE id_rendez_vous = :id");
            $req->execute([":s" => $nouveauStatut, ":id" => $id]);
            $this->journaliser($rdv, $rdv['statut'], $nouveauStatut);   // METIER 13

            // EMAILS selon ce que le medecin vient de faire
            $mails = new rdvMailC();
            if ($nouveauStatut === 'confirme') {
                $mails->confirmation($id);                 // EMAIL 1 : confirme
            } elseif ($nouveauStatut === 'annule') {
                if ($rdv['statut'] === 'en_attente') {
                    $mails->refus($id);                    // EMAIL 3 : demande refusee
                } else {
                    $mails->annulationParMedecin($id);     // EMAIL 4b : rdv confirme annule par le medecin
                }
            }
            return true;
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }
         // ================= METIERS (regles de gestion) =================
        // ---------- METIER 10 : un rdv "en attente" dont la date est deja passee = manque ----------
    public function estExpire(array $rdv): bool{
        return $rdv['statut'] === 'en_attente' && strtotime($rdv['date_rendez_vous']) < time();
    }
    // ---------- METIER 5 : le patient peut annuler seulement 24 h avant ----------
    public function peutAnnuler(array $rdv): bool{
        if (!in_array($rdv['statut'], ['en_attente', 'confirme'], true)) {
            return false;
        }
        return (strtotime($rdv['date_rendez_vous']) - time()) >= 24 * 3600;
    }
        

        // ---------- METIER 6 + 10 : nettoyage automatique des rdv ----------
        public function terminerAuto(){
        $db = config::getConnexion();
        try{
            // 6) confirmes dont la date est passee depuis 15 min -> "termine"
            $limite = date('Y-m-d H:i:s', time() - 15 * 60);
            $sel = $db->prepare("SELECT * FROM rendez_vous
                                 WHERE statut = 'confirme' AND date_rendez_vous < :limite");
            $sel->execute([":limite" => $limite]);
            $aTerminer = $sel->fetchAll();

            if (!empty($aTerminer)) {
                $req = $db->prepare("UPDATE rendez_vous SET statut = 'termine'
                                     WHERE statut = 'confirme' AND date_rendez_vous < :limite");
                $req->execute([":limite" => $limite]);
                foreach ($aTerminer as $r) {
                    $this->journaliser($r, 'confirme', 'termine', 'systeme');   // METIER 13
                }
            }
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }

        // 10) en attente et passes depuis plus de 7 jours -> supprimes
        // (on garde ceux qui ont deja un document ou une consultation, pour ne rien laisser d'orphelin)
        try{
            $limite7 = date('Y-m-d H:i:s', time() - 7 * 24 * 3600);
            $sel = $db->prepare("SELECT * FROM rendez_vous
                                 WHERE statut = 'en_attente' AND date_rendez_vous < :limite
                                 AND NOT EXISTS (SELECT 1 FROM documents d WHERE d.id_rendez_vous = rendez_vous.id_rendez_vous)
                                 AND NOT EXISTS (SELECT 1 FROM consultations_en_ligne c WHERE c.id_rendez_vous = rendez_vous.id_rendez_vous)");
            $sel->execute([":limite" => $limite7]);
            $manques = $sel->fetchAll();

            $del = $db->prepare("DELETE FROM rendez_vous WHERE id_rendez_vous = :id");
            foreach ($manques as $r) {
                // METIER 11 + 13 : on note le rdv "manque" dans le journal AVANT de le supprimer
                $this->journaliser($r, 'en_attente', 'manque', 'systeme');
                $del->execute([":id" => $r['id_rendez_vous']]);
            }
        }catch(Exception $e){
            // si la suppression echoue, ce n'est pas grave : on reessaiera au prochain chargement
        }
    }
    // ---------- METIER 7 : nombre de rdv en attente d'un medecin (badge du menu) ----------
    public function nombreEnAttenteMedecin($id_medecin){
        if ((int) $id_medecin === 0) {
            return 0;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM rendez_vous
                                 WHERE id_medecin = :id AND statut = 'en_attente' AND date_rendez_vous >= :maintenant");
            $req->execute([":id" => $id_medecin, ":maintenant" => date('Y-m-d H:i:s')]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            return 0;
        }
    }
        // ---------- Badge patient : nombre de rdv confirmes a venir ----------
    public function nombreAVenirPatient($id_patient){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM rendez_vous
                                 WHERE id_patient = :id AND statut = 'confirme' AND date_rendez_vous >= :maintenant");
            $req->execute([":id" => $id_patient, ":maintenant" => date('Y-m-d H:i:s')]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            return 0;
        }
    }
    // ---------- METIER 8 : range la liste en 4 groupes selon le statut ----------
    public function grouperParStatut(array $liste): array{
        $groupes = ['confirme' => [], 'en_attente' => [], 'termine' => [], 'annule' => []];
        foreach ($liste as $r) {
            $groupes[$r['statut']][] = $r;
        }
        return $groupes;
    }

    // ---------- METIER 1 : recherche multicritere (admin) ----------
    // $f = ['q' => texte, 'statut' => ..., 'type' => ..., 'd1' => date debut, 'd2' => date fin]
    // Construit la partie WHERE : seuls les criteres remplis sont utilises
    private function filtresSql(array $f): array{
        $where = [];
        $p = [];
        if (($f['q'] ?? '') !== '') {
            $where[] = "(um.nom LIKE :q1 OR um.prenom LIKE :q2 OR CONCAT(um.prenom, ' ', um.nom) LIKE :q3 OR m.specialite LIKE :q4)";
            $p[':q1'] = $p[':q2'] = $p[':q3'] = $p[':q4'] = '%' . $f['q'] . '%';
        }
        if (($f['statut'] ?? '') !== '') {
            $where[] = "rv.statut = :s";
            $p[':s'] = $f['statut'];
        }
        if (($f['type'] ?? '') !== '') {
            $where[] = "rv.type_rendez_vous = :t";
            $p[':t'] = $f['type'];
        }
        if (($f['d1'] ?? '') !== '') {
            $where[] = "rv.date_rendez_vous >= :d1";
            $p[':d1'] = $f['d1'] . ' 00:00:00';
        }
        if (($f['d2'] ?? '') !== '') {
            $where[] = "rv.date_rendez_vous <= :d2";
            $p[':d2'] = $f['d2'] . ' 23:59:59';
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $p];
    }

    // ---------- METIER 1 + 4 : les rdv d'UNE page, filtres appliques ----------
    public function rechercherRdv(array $f, int $page, int $parPage){
        $db = config::getConnexion();
        try{
            [$where, $p] = $this->filtresSql($f);
            $offset = max(0, ($page - 1) * $parPage);
            $req = $db->prepare("SELECT rv.*,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom,
                                        m.specialite
                                 FROM rendez_vous rv
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 $where
                                 ORDER BY rv.date_rendez_vous DESC
                                 LIMIT " . (int) $parPage . " OFFSET " . (int) $offset);
            $req->execute($p);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 4 : nombre total de resultats (pour calculer les pages) ----------
    public function compterRdv(array $f){
        $db = config::getConnexion();
        try{
            [$where, $p] = $this->filtresSql($f);
            $req = $db->prepare("SELECT COUNT(*)
                                 FROM rendez_vous rv
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 $where");
            $req->execute($p);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- METIER 9 : creneaux de 45 min (anti double reservation) ----------

    // Lit "horaires_travail" du medecin, ex : "Lun-Ven 08:00-17:00"
    // Si le texte ne contient pas de jours ou d'heures, on prend Lun-Ven et 08:00-17:00
    public function horairesMedecin($id_medecin): array{
        $h = ['jours' => [1, 2, 3, 4, 5], 'debut' => '08:00', 'fin' => '17:00'];

        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT horaires_travail FROM medecins WHERE id_medecin = :id");
            $req->execute([":id" => $id_medecin]);
            $texte = (string) $req->fetchColumn();
        }catch(Exception $e){
            return $h;
        }

        // jours : "Lun-Ven", "Lun-Sam" ...
        $noms = ['lun' => 1, 'mar' => 2, 'mer' => 3, 'jeu' => 4, 'ven' => 5, 'sam' => 6, 'dim' => 7];
        if (preg_match('/(lun|mar|mer|jeu|ven|sam|dim)\w*\s*-\s*(lun|mar|mer|jeu|ven|sam|dim)/i', $texte, $m)) {
            $a = $noms[strtolower($m[1])];
            $b = $noms[strtolower($m[2])];
            $h['jours'] = ($a <= $b) ? range($a, $b) : array_merge(range($a, 7), range(1, $b));
        }

        // heures : "08:00-17:00" ou "8h-17h"
        if (preg_match('/(\d{1,2})\s*[:h]\s*(\d{2})?\s*-\s*(\d{1,2})\s*[:h]\s*(\d{2})?/i', $texte, $m)) {
            $debut = sprintf('%02d:%02d', (int) $m[1], (int) ($m[2] ?? 0));
            $fin = sprintf('%02d:%02d', (int) $m[3], (int) ($m[4] ?? 0));
            if ($debut < $fin && $fin <= '23:59') {
                $h['debut'] = $debut;
                $h['fin'] = $fin;
            }
        }
        return $h;
    }

    // Heures (timestamps) des rdv CONFIRMES d'un medecin pour un jour donne
    private function rdvConfirmesDuJour($id_medecin, $date, $excludeId){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT date_rendez_vous FROM rendez_vous
                                 WHERE id_medecin = :m AND statut = 'confirme'
                                 AND DATE(date_rendez_vous) = :d AND id_rendez_vous <> :x");
            $req->execute([":m" => $id_medecin, ":d" => $date, ":x" => $excludeId]);
            $heures = [];
            foreach ($req->fetchAll() as $r) {
                $heures[] = strtotime($r['date_rendez_vous']);
            }
            return $heures;
        }catch(Exception $e){
            return [];
        }
    }

    // Liste des creneaux d'un jour : [ ['heure' => '09:00', 'libre' => true], ... ]
    // libre = false si deja confirme pour ce medecin, ou si l'heure est passee
    public function creneauxDuJour($id_medecin, $date, $excludeId = 0): array{
        // date au format AAAA-MM-JJ et valide
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $d) || !checkdate((int) $d[2], (int) $d[3], (int) $d[1])) {
            return [];
        }
        $h = $this->horairesMedecin($id_medecin);

        // le medecin travaille-t-il ce jour-la ? (1 = lundi ... 7 = dimanche)
        if (!in_array((int) date('N', strtotime($date)), $h['jours'], true)) {
            return [];
        }

        $pris = $this->rdvConfirmesDuJour($id_medecin, $date, (int) $excludeId);
        $liste = [];
        $debut = strtotime($date . ' ' . $h['debut']);
        $fin = strtotime($date . ' ' . $h['fin']);

        // un creneau toutes les 45 minutes
        for ($t = $debut; $t + 45 * 60 <= $fin; $t += 45 * 60) {
            $libre = ($t >= time() + self::DELAI_MIN_HEURES * 3600);   // METIER 4 : pas dans le passe, ni a moins de 2 h
            foreach ($pris as $p) {
                if ($p >= $t && $p < $t + 45 * 60) {      // un rdv confirme tombe dans ce creneau
                    $libre = false;
                }
            }
            $liste[] = ['heure' => date('H:i', $t), 'libre' => $libre];
        }
        return $liste;
    }

    // Ce creneau precis (timestamp) est-il valide et libre ?
    public function creneauLibre($id_medecin, int $timestamp, int $excludeId = 0): bool{
        foreach ($this->creneauxDuJour($id_medecin, date('Y-m-d', $timestamp), $excludeId) as $c) {
            if ($c['heure'] === date('H:i', $timestamp)) {
                return $c['libre'];
            }
        }
        return false;   // heure hors creneaux (ou jour non travaille)
    }

    // Un autre rdv CONFIRME chevauche-t-il (moins de 45 min) ce rdv ? (utilise a la confirmation)
    private function chevauchementConfirme($id_medecin, $dateRdv, $id): bool{
        $db = config::getConnexion();
        try{
            $t = strtotime($dateRdv);
            $req = $db->prepare("SELECT COUNT(*) FROM rendez_vous
                                 WHERE id_medecin = :m AND statut = 'confirme' AND id_rendez_vous <> :x
                                 AND date_rendez_vous BETWEEN :a AND :b");
            $req->execute([
                ":m" => $id_medecin,
                ":x" => $id,
                ":a" => date('Y-m-d H:i:s', $t - 44 * 60),
                ":b" => date('Y-m-d H:i:s', $t + 44 * 60)
            ]);
            return (int) $req->fetchColumn() > 0;
        }catch(Exception $e){
            return true;   // dans le doute on refuse
        }
    }
        // ---------- READ : en-tete d'une ordonnance (medecin + patient d'un rdv) ----------
    public function entetePrescription($id_rdv){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT um.nom AS medecin_nom, um.prenom AS medecin_prenom, um.telephone AS medecin_tel,
                                        m.specialite, m.adresse_cabinet, m.ville, m.num_ordre_medecin AS num_ordre,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom
                                 FROM rendez_vous rv
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 WHERE rv.id_rendez_vous = :id");
            $req->execute([":id" => $id_rdv]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
    // ---------- CONTROLE DE SAISIE (utilise par add_rdv.php et update_rdv.php) ----------
    // Recoit $_POST, renvoie un tableau d'erreurs (vide = tout est bon)
       public function controleSaisie(array $post, int $excludeId = 0): array{
        $erreurs = [];

        // 1) recuperer les champs et enlever les espaces inutiles
        $idMedecin = (int) ($post['id_medecin'] ?? 0);
        $date = trim($post['date_rendez_vous'] ?? '');
        $type = trim($post['type_rendez_vous'] ?? '');
        $desc = trim($post['description_symptomes'] ?? '');
        $duree = trim($post['duree_symptomes'] ?? '');
        $urgence = trim($post['niveau_urgence'] ?? '');

        // 2) medecin : doit exister dans la liste des medecins actifs
        $medecin = null;
        foreach ($this->listeMedecins() as $m) {
            if ((int) $m['id_medecin'] === $idMedecin) {
                $medecin = $m;
            }
        }
        if ($medecin === null) {
            $erreurs[] = "Veuillez choisir un médecin.";
        }

        // 3) date : obligatoire, valide, dans le futur
        if ($date === '') {
            $erreurs[] = "La date du rendez-vous est obligatoire.";
        } elseif (strtotime($date) === false) {
            $erreurs[] = "La date du rendez-vous est invalide.";
        } elseif (strtotime($date) < time() + self::DELAI_MIN_HEURES * 3600) {
            // METIER 4 : delai minimum de reservation
            $erreurs[] = "Le rendez-vous doit être pris au moins " . self::DELAI_MIN_HEURES . " h à l'avance.";
        }
                // 3b) creneau : dans les horaires du medecin, par pas de 45 min, et pas deja pris
        if ($medecin !== null && $date !== '' && strtotime($date) !== false && strtotime($date) >= time() + self::DELAI_MIN_HEURES * 3600) {
             if (!$this->creneauLibre($idMedecin, strtotime($date), $excludeId)) {
                $erreurs[] = "Ce créneau n'est pas disponible (hors horaires du médecin ou déjà pris).";
             } else {
                // 3c) METIER 3 : le patient ne peut pas avoir 2 rdv a moins de 45 min d'intervalle (meme chez un autre medecin)
                $autre = $this->rdvPatientProche((int) ($_SESSION['id_utilisateur'] ?? 0), $date, $excludeId);
                if ($autre !== null) {
                    $erreurs[] = "Vous avez déjà un rendez-vous à cette heure-là (" . date('d/m/Y', strtotime($autre)) . " à " . date('H:i', strtotime($autre)) . "). Choisissez un autre horaire.";
                }
            }
        }
        // 4) type : cabinet ou en_ligne (en_ligne seulement si le medecin accepte)
        if (!in_array($type, ['cabinet', 'en_ligne'], true)) {
            $erreurs[] = "Le type de rendez-vous est invalide.";
        } elseif ($type === 'en_ligne' && $medecin !== null && (int) $medecin['teleconsultation_active'] !== 1) {
            $erreurs[] = "Ce médecin n'accepte pas les consultations en ligne.";
        }

        // 5) symptomes : obligatoires (10 caracteres minimum)
        if ($desc === '') {
            $erreurs[] = "La description des symptômes est obligatoire.";
        } elseif (mb_strlen($desc) < 10) {
            $erreurs[] = "Décrivez vos symptômes (10 caractères minimum).";
        }

        // 6) duree : facultative, 50 caracteres maximum (VARCHAR(50))
        if (mb_strlen($duree) > 50) {
            $erreurs[] = "La durée des symptômes ne doit pas dépasser 50 caractères.";
        }

        // 7) urgence : une des 3 valeurs de l'ENUM
        if (!in_array($urgence, ['faible', 'moyen', 'eleve'], true)) {
            $erreurs[] = "Le niveau d'urgence est invalide.";
        }

        return $erreurs;
    }

    // ---------- Transforme $_POST en objet rendez_vous (evite de repeter le code) ----------
    public function postVersRdv(int $id_patient, array $post): rendez_vous{
        return new rendez_vous(
            $id_patient,
            (int) $post['id_medecin'],
            date('Y-m-d H:i:s', strtotime(trim($post['date_rendez_vous']))),   // format MySQL
            trim($post['type_rendez_vous']),
            trim($post['description_symptomes']),
            trim($post['duree_symptomes']) !== '' ? trim($post['duree_symptomes']) : null,
            trim($post['niveau_urgence'])
        );
    }
            public function changerStatutAdmin($id, $statut){
        if (!in_array($statut, ['en_attente', 'confirme', 'annule', 'termine'], true)) {
            return false;
        }
        $rdv = $this->affRdv($id);   // METIER 13 : ancien statut pour le journal
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET statut = :s WHERE id_rendez_vous = :id");
            $req->execute([":s" => $statut, ":id" => $id]);
            if ($rdv && $rdv['statut'] !== $statut) {
                $this->journaliser($rdv, $rdv['statut'], $statut, 'admin');   // METIER 13
            }
            return true;
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }
    // Récupérer le patient si le rendez-vous appartient au médecin
// et si son statut est confirmé ou terminé
public function patientAutorise($idRdv, $idMedecin) {
    $db = config::getConnexion();

    try {
        $req = $db->prepare("
            SELECT id_patient
            FROM rendez_vous
            WHERE id_rendez_vous = :id
            AND id_medecin = :medecin
            AND statut IN ('confirme', 'termine')
        ");

        $req->execute([
            ":id" => $idRdv,
            ":medecin" => $idMedecin
        ]);

        $idPatient = $req->fetchColumn();

        return $idPatient ? (int) $idPatient : 0;

    } catch (Exception $e) {
        die("Erreur: " . $e->getMessage());
    }
}
        // ================= METIER 3 : pas de chevauchement cote patient =================

    // Le patient a-t-il deja un rdv (en attente ou confirme) a moins de 45 min de $dateRdv ?
    // Renvoie la date de ce rdv, ou null s'il n'y en a pas. $excludeId = rdv en cours de modification (ignore)
    public function rdvPatientProche($idPatient, $dateRdv, $excludeId = 0){
        if ((int) $idPatient <= 0) {
            return null;
        }
        $db = config::getConnexion();
        try{
            $t = strtotime($dateRdv);
            $req = $db->prepare("SELECT date_rendez_vous FROM rendez_vous
                                 WHERE id_patient = :p AND statut IN ('en_attente', 'confirme')
                                 AND id_rendez_vous <> :x
                                 AND date_rendez_vous BETWEEN :a AND :b
                                 ORDER BY date_rendez_vous LIMIT 1");
            $req->execute([
                ":p" => (int) $idPatient,
                ":x" => (int) $excludeId,
                ":a" => date('Y-m-d H:i:s', $t - 44 * 60),
                ":b" => date('Y-m-d H:i:s', $t + 44 * 60)
            ]);
            $d = $req->fetchColumn();
            return $d !== false ? $d : null;
        }catch(Exception $e){
            return null;
        }
    }

    // ================= METIER 6 : report d'un rendez-vous confirme =================

    // Combien de fois ce rdv a-t-il deja ete reporte ? (on lit le journal : pas de colonne en plus)
    public function nbReports($idRdv): int{
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM rdv_historique
                                 WHERE id_rendez_vous = :id AND nouveau_statut = 'report'");
            $req->execute([":id" => (int) $idRdv]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            return self::MAX_REPORTS;   // dans le doute on refuse le report
        }
    }

    // Le patient peut reporter : rdv confirme, a plus de 24 h (comme l'annulation), et pas deja reporte
    public function peutReporter(array $rdv): bool{
        if ($rdv['statut'] !== 'confirme') {
            return false;
        }
        if ((strtotime($rdv['date_rendez_vous']) - time()) < 24 * 3600) {
            return false;
        }
        return $this->nbReports((int) $rdv['id_rendez_vous']) < self::MAX_REPORTS;
    }

    // Controle du nouveau creneau : renvoie un tableau d'erreurs (vide = report possible)
    public function controleReport(array $rdv, string $nouvelleDate): array{
        if (!$this->peutReporter($rdv)) {
            return ["Ce rendez-vous ne peut plus être reporté (il doit être confirmé, à plus de 24 h, et pas déjà reporté)."];
        }
        $nouvelleDate = trim($nouvelleDate);
        $t = strtotime($nouvelleDate);
        if ($nouvelleDate === '' || $t === false) {
            return ["Choisissez un nouveau créneau."];
        }

        $erreurs = [];
        if ($t === strtotime($rdv['date_rendez_vous'])) {
            $erreurs[] = "Choisissez un créneau différent de l'actuel.";
        } elseif ($t < time() + self::DELAI_MIN_HEURES * 3600) {
            // METIER 4 : le delai minimum s'applique aussi au nouveau creneau
            $erreurs[] = "Le nouveau créneau doit être au moins " . self::DELAI_MIN_HEURES . " h à l'avance.";
        } elseif (!$this->creneauLibre((int) $rdv['id_medecin'], $t, (int) $rdv['id_rendez_vous'])) {
            $erreurs[] = "Ce créneau n'est pas disponible (hors horaires du médecin ou déjà pris).";
        } else {
            // METIER 3 : pas de chevauchement avec un autre rdv du patient
            $autre = $this->rdvPatientProche((int) $rdv['id_patient'], $nouvelleDate, (int) $rdv['id_rendez_vous']);
            if ($autre !== null) {
                $erreurs[] = "Vous avez déjà un rendez-vous à cette heure-là (" . date('d/m/Y', strtotime($autre)) . " à " . date('H:i', strtotime($autre)) . "). Choisissez un autre horaire.";
            }
        }
        return $erreurs;
    }

    // Reporte le rdv : nouvelle date, le rdv repasse "en attente" (le medecin doit le confirmer a nouveau)
    public function reporterRdv($id, string $nouvelleDate): bool{
        $rdv = $this->affRdv($id);
        if (!$rdv) {
            return false;
        }
        $nouvelle = date('Y-m-d H:i:s', strtotime($nouvelleDate));
        $db = config::getConnexion();
        try{
            // rappel_envoye = 0 : le rappel 24 h sera renvoye pour la nouvelle date
            $req = $db->prepare("UPDATE rendez_vous
                                 SET date_rendez_vous = :d, statut = 'en_attente', rappel_envoye = 0
                                 WHERE id_rendez_vous = :id AND statut = 'confirme'");
            $req->execute([":d" => $nouvelle, ":id" => (int) $id]);
            if ($req->rowCount() === 0) {
                return false;
            }
            // la consultation en ligne (heures + lien) ne vaut plus : le medecin la recreera apres confirmation
            $del = $db->prepare("DELETE FROM consultations_en_ligne WHERE id_rendez_vous = :id");
            $del->execute([":id" => (int) $id]);

            // METIER 13 : le report est note dans le journal (ancienne et nouvelle date)
            $this->journaliser(array_merge($rdv, ['date_rendez_vous' => $nouvelle]), 'confirme', 'report', null,
                "Date : " . date('d/m/Y H:i', strtotime($rdv['date_rendez_vous'])) . " → " . date('d/m/Y H:i', strtotime($nouvelle))
                . " ; repasse en attente");
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
        // email au patient et au medecin
                try {
            (new rdvMailC())->reportParPatient($id);
        } catch (Throwable $e) {
            // si l'email echoue, le report reste valide
        }
        return true;
    }


    // ================= METIER 13 : journal des changements =================

    // Ajoute une ligne dans rdv_historique. $rdv = ligne de rendez_vous (tableau)
    // $ancien = ancien statut (null a la creation), $nouveau = nouveau statut ou evenement (creation, manque, deblocage)
        public function journaliser(array $rdv, $ancien, string $nouveau, $acteur = null, $details = null){
        // qui fait l'action : le role connecte (patient / medecin / admin), sinon le systeme
        if ($acteur === null) {
            $acteur = $_SESSION['role'] ?? 'systeme';
        }
        // details = texte libre (ex : ce qui a change lors d'une modification), 500 caracteres maximum
        if ($details !== null) {
            $details = mb_substr($details, 0, 500);
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO rdv_historique
                (id_rendez_vous, id_patient, id_medecin, date_rdv, ancien_statut, nouveau_statut, acteur, details, date_action)
                VALUES (:r, :p, :m, :d, :a, :n, :ac, :de, :da)");
            $req->execute([
                ":r" => (int) $rdv['id_rendez_vous'],
                ":p" => (int) $rdv['id_patient'],
                ":m" => (int) $rdv['id_medecin'],
                ":d" => $rdv['date_rendez_vous'] ?? null,
                ":a" => $ancien,
                ":n" => $nouveau,
                ":ac" => $acteur,
                ":de" => $details,
                ":da" => date('Y-m-d H:i:s')
            ]);
        }catch(Exception $e){
            // le journal ne doit jamais empecher l'action principale
        }
    }
    // READ (admin) : le journal, tout ou seulement un rdv ($idRdv > 0), du plus recent au plus ancien
    public function historiqueRdv($idRdv = 0){
        $db = config::getConnexion();
        try{
            $where = '';
            $p = [];
            if ((int) $idRdv > 0) {
                $where = 'WHERE h.id_rendez_vous = :id';
                $p[':id'] = (int) $idRdv;
            }
            $req = $db->prepare("SELECT h.*,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom
                                 FROM rdv_historique h
                                 LEFT JOIN utilisateurs up ON h.id_patient = up.id_utilisateur
                                 LEFT JOIN medecins m ON h.id_medecin = m.id_medecin
                                 LEFT JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 $where
                                 ORDER BY h.date_action DESC, h.id_historique DESC
                                 LIMIT 200");
            $req->execute($p);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

        // ================= METIER 11 : blocage apres 3 absences =================

    // Le MEDECIN signale qu'un patient ne s'est pas presente a son rdv confirme (date passee, aucune ordonnance redigee)
    // -> le rdv passe a "annule" et le journal note l'evenement "absent" (c'est lui qui est compte pour le blocage)
    public function marquerAbsent($id, $idMedecin): bool{
        $rdv = $this->affRdv($id);
        // le rdv doit exister et appartenir a CE medecin
        if (!$rdv || (int) $rdv['id_medecin'] !== (int) $idMedecin) {
            return false;
        }
        // seulement un rdv confirme (ou deja termine automatiquement) dont la date est passee
        if (!in_array($rdv['statut'], ['confirme', 'termine'], true) || strtotime($rdv['date_rendez_vous']) > time()) {
            return false;
        }
        $db = config::getConnexion();
        try{
            // si une ordonnance existe, la consultation a bien eu lieu : le patient n'etait pas absent
            $req = $db->prepare("SELECT COUNT(*) FROM ordonnances WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
            if ((int) $req->fetchColumn() > 0) {
                return false;
            }
            $req = $db->prepare("UPDATE rendez_vous SET statut = 'annule' WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
            $this->journaliser($rdv, $rdv['statut'], 'absent', 'medecin', 'Patient absent signale par le medecin');
            return true;
        }catch(Exception $e){
            return false;
        }
    }

    // Nombre d'absences d'un patient depuis son dernier deblocage (evenements "absent" du journal)
    public function nbManquesPatient($idPatient){
        $db = config::getConnexion();
        try{
            // date du dernier deblocage par l'admin (les absences avant ne comptent plus)
            $req = $db->prepare("SELECT MAX(date_action) FROM rdv_historique
                                 WHERE id_patient = :p AND nouveau_statut = 'deblocage'");
            $req->execute([":p" => $idPatient]);
            $depuis = $req->fetchColumn() ?: '1970-01-01 00:00:00';

            $req = $db->prepare("SELECT COUNT(*) FROM rdv_historique
                                 WHERE id_patient = :p AND nouveau_statut = 'absent' AND date_action > :d");
            $req->execute([":p" => $idPatient, ":d" => $depuis]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            return 0;   // en cas de probleme on ne bloque personne
        }
    }

    // Le patient est-il bloque ? (3 absences ou plus)
    public function patientBloque($idPatient): bool{
        return $this->nbManquesPatient($idPatient) >= self::SEUIL_BLOCAGE;
    }

    // READ (admin) : les patients qui ont au moins 1 absence, avec leur compteur
    public function patientsSurveilles(): array{
        $db = config::getConnexion();
        try{
            $ids = $db->query("SELECT DISTINCT id_patient FROM rdv_historique WHERE nouveau_statut = 'absent'")
                      ->fetchAll(PDO::FETCH_COLUMN);

            $liste = [];
            $u = $db->prepare("SELECT id_utilisateur, nom, prenom, email FROM utilisateurs WHERE id_utilisateur = :id");
            foreach ($ids as $id) {
                $nb = $this->nbManquesPatient((int) $id);
                $u->execute([":id" => $id]);
                $patient = $u->fetch();
                if ($nb > 0 && $patient) {
                    $patient['nb_manques'] = $nb;
                    $patient['bloque'] = $nb >= self::SEUIL_BLOCAGE;
                    $liste[] = $patient;
                }
            }
            // les plus a risque d'abord
            usort($liste, fn($a, $b) => $b['nb_manques'] <=> $a['nb_manques']);
            return $liste;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // UPDATE (admin) : debloque un patient (on note "deblocage" dans le journal : les manques d'avant ne comptent plus)
   public function debloquerPatient($idPatient){
    $this->journaliser([
        'id_rendez_vous' => 0,
        'id_patient' => (int) $idPatient,
        'id_medecin' => 0,
        'date_rendez_vous' => null
    ], null, 'deblocage', 'admin');
}

} 
?>

