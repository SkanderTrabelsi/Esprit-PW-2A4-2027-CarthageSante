<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/rendez_vous.php';

// ============ CONTROLLER : tout le SQL de rendez_vous est ici ============
class rendez_vousC{

    // ---------- READ : tous les rdv (pour l'admin) avec nom du patient et du medecin ----------
    public function listeRdv(){
        $db = config::getConnexion();
        try{
            $req = $db->query("SELECT rv.*,
                                      up.nom AS patient_nom, up.prenom AS patient_prenom,
                                      um.nom AS medecin_nom, um.prenom AS medecin_prenom,
                                      m.specialite
                               FROM rendez_vous rv
                               JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                               JOIN medecins m ON rv.id_medecin = m.id_medecin
                               JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                               ORDER BY rv.date_rendez_vous DESC");
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- READ : les rdv d'un seul patient (Front Office) ----------
    public function listeRdvPatient($id_patient){
        $db = config::getConnexion();
        try{
                        $req = $db->prepare("SELECT rv.*,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom,
                                        m.specialite,
                                        c.plateforme, c.lien_reunion, c.heure_debut, c.heure_fin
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
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- UPDATE : le patient modifie son rdv (le statut ne change pas ici) ----------
    public function updateRdv($id, $r){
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
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- "DELETE" cote patient : on annule (on garde l'historique) ----------
    public function annulerRdv($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET statut = 'annule' WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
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
                                        up.telephone AS patient_telephone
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

        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE rendez_vous SET statut = :s WHERE id_rendez_vous = :id");
            $req->execute([":s" => $nouveauStatut, ":id" => $id]);
            return true;
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- CONTROLE DE SAISIE (utilise par add_rdv.php et update_rdv.php) ----------
    // Recoit $_POST, renvoie un tableau d'erreurs (vide = tout est bon)
    public function controleSaisie(array $post): array{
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
        } elseif (strtotime($date) <= time()) {
            $erreurs[] = "La date du rendez-vous doit être dans le futur.";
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
}
?>
