<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/consultation_en_ligne.php';

// ============ CONTROLLER : tout le SQL de consultations_en_ligne est ici ============
class consultation_en_ligneC{

    // ---------- READ : la consultation d'un rendez-vous (false s'il n'y en a pas) ----------
    public function affParRdv($id_rendez_vous){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM consultations_en_ligne WHERE id_rendez_vous = :id");
            $req->execute([":id" => $id_rendez_vous]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // ---------- CREATE ----------
    public function addConsultation($c){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO consultations_en_ligne
                (id_rendez_vous, plateforme, lien_reunion, heure_debut, heure_fin, statut_consultation)
                VALUES (:r, :p, :l, :d, :f, :s)");
            $req->execute([
                ":r" => $c->id_rendez_vous,
                ":p" => $c->plateforme,
                ":l" => $c->lien_reunion,
                ":d" => $c->heure_debut,
                ":f" => $c->heure_fin,
                ":s" => $c->statut_consultation
            ]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- UPDATE ----------
    public function updateConsultation($id_consultation, $c){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE consultations_en_ligne SET
                plateforme = :p, lien_reunion = :l, heure_debut = :d, heure_fin = :f, statut_consultation = :s
                WHERE id_consultation = :id");
            $req->execute([
                ":p" => $c->plateforme,
                ":l" => $c->lien_reunion,
                ":d" => $c->heure_debut,
                ":f" => $c->heure_fin,
                ":s" => $c->statut_consultation,
                ":id" => $id_consultation
            ]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- DELETE ----------
    public function removeConsultation($id_consultation){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM consultations_en_ligne WHERE id_consultation = :id");
            $req->execute([":id" => $id_consultation]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- CONTROLE DE SAISIE : recoit $_POST, renvoie un tableau d'erreurs ----------
    public function controleSaisie(array $post): array{
        $erreurs = [];

        // 1) recuperer les champs et enlever les espaces inutiles
        $plateforme = trim($post['plateforme'] ?? '');
        $lien = trim($post['lien_reunion'] ?? '');
        $debut = trim($post['heure_debut'] ?? '');
        $fin = trim($post['heure_fin'] ?? '');
        $statut = trim($post['statut_consultation'] ?? '');

        // 2) plateforme : une des valeurs proposees
        if (!in_array($plateforme, ['Jitsi Meet', 'Google Meet', 'Zoom'], true)) {
            $erreurs[] = "La plateforme est invalide.";
        }

        // 3) lien : obligatoire, adresse valide qui commence par https://
        if ($lien === '') {
            $erreurs[] = "Le lien de la réunion est obligatoire.";
        } elseif (!filter_var($lien, FILTER_VALIDATE_URL) || strpos($lien, 'https://') !== 0) {
            $erreurs[] = "Le lien doit être une adresse valide qui commence par https://";
        } elseif (strlen($lien) > 255) {
            $erreurs[] = "Le lien ne doit pas dépasser 255 caractères.";
        }

        // 4) heures : format HH:MM, et fin apres debut
        $formatHeure = '/^([01]\d|2[0-3]):[0-5]\d$/';
        $debutOk = preg_match($formatHeure, $debut) === 1;
        $finOk = preg_match($formatHeure, $fin) === 1;
        if (!$debutOk) {
            $erreurs[] = "L'heure de début est invalide.";
        }
        if (!$finOk) {
            $erreurs[] = "L'heure de fin est invalide.";
        }
        if ($debutOk && $finOk && $fin <= $debut) {
            $erreurs[] = "L'heure de fin doit être après l'heure de début.";
        }

        // 5) statut : une des 3 valeurs de l'ENUM
        if (!in_array($statut, ['planifiee', 'en_cours', 'terminee'], true)) {
            $erreurs[] = "Le statut de la consultation est invalide.";
        }

        return $erreurs;
    }

    // ---------- Transforme $_POST en objet consultation_en_ligne ----------
    public function postVersConsultation(int $id_rendez_vous, array $post): consultation_en_ligne{
        return new consultation_en_ligne(
            $id_rendez_vous,
            trim($post['plateforme']),
            trim($post['lien_reunion']),
            trim($post['heure_debut']) . ':00',      // HH:MM -> HH:MM:SS (format TIME)
            trim($post['heure_fin']) . ':00',
            trim($post['statut_consultation'])
        );
    }

    // ---------- READ (admin) : toutes les consultations + rdv + patient + medecin, avec recherche ----------
    public function listeAdmin($q = ''){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT c.*, rv.date_rendez_vous,
                                        up.prenom AS patient_prenom, up.nom AS patient_nom,
                                        um.prenom AS medecin_prenom, um.nom AS medecin_nom
                                 FROM consultations_en_ligne c
                                 JOIN rendez_vous rv ON c.id_rendez_vous = rv.id_rendez_vous
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 WHERE CONCAT(up.prenom, ' ', up.nom) LIKE :q1
                                    OR CONCAT(um.prenom, ' ', um.nom) LIKE :q2
                                    OR c.plateforme LIKE :q3
                                 ORDER BY rv.date_rendez_vous DESC
                                 LIMIT 200");
            $req->execute([":q1" => "%$q%", ":q2" => "%$q%", ":q3" => "%$q%"]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
}
?>