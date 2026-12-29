<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/ordonnance.php';

// ============ CONTROLLER : tout le SQL de ordonnances est ici ============
class ordonnanceC{

    // ---------- READ : une ordonnance ----------
    public function affOrdonnance($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM ordonnances WHERE id_ordonnance = :id");
            $req->execute([":id" => $id]);
            return $req->fetch(); // tableau ou false
        }catch(Exception $e){
            die("Erreur: " . $e->getMessage());
        }
    }

    // ---------- READ : ordonnances d'un rendez-vous (vue médecin) ----------
    public function listeParRdv($id_rendez_vous){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM ordonnances
                                 WHERE id_rendez_vous = :id
                                 ORDER BY date_emission DESC, id_ordonnance DESC");
            $req->execute([":id" => $id_rendez_vous]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: " . $e->getMessage());
        }
    }

    // ---------- READ : ordonnances d'un patient (double jointure pour le nom du médecin) ----------
    public function listePatient($id_patient){
        $db = config::getConnexion();
        try{
                        $req = $db->prepare("SELECT o.*, rv.date_rendez_vous,
                                        um.nom AS medecin_nom, um.prenom AS medecin_prenom, um.telephone AS medecin_tel,
                                        m.specialite, m.adresse_cabinet, m.ville, m.num_ordre_medecin AS num_ordre,
                                        up.nom AS patient_nom, up.prenom AS patient_prenom
                                 FROM ordonnances o
                                 JOIN rendez_vous rv ON o.id_rendez_vous = rv.id_rendez_vous
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 WHERE rv.id_patient = :id
                                 ORDER BY o.date_emission DESC, o.id_ordonnance DESC");
            $req->execute([":id" => $id_patient]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: " . $e->getMessage());
        }
    }

    // ---------- CREATE ----------
    public function addOrdonnance($o){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO ordonnances
                (id_rendez_vous, date_emission, diagnostic, contenu, bilan_demande)
                VALUES (:r, :d, :di, :c, :b)");
            $req->execute([
                ":r"  => $o->id_rendez_vous,
                ":d"  => $o->date_emission,
                ":di" => $o->diagnostic,
                ":c"  => $o->contenu,
                ":b"  => $o->bilan_demande
            ]);
        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }

    // ---------- UPDATE (on ne change ni le rdv ni la date d'émission) ----------
    public function updateOrdonnance($id, $o){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE ordonnances
                SET diagnostic = :di, contenu = :c, bilan_demande = :b
                WHERE id_ordonnance = :id");
            $req->execute([
                ":di" => $o->diagnostic,
                ":c"  => $o->contenu,
                ":b"  => $o->bilan_demande,
                ":id" => $id
            ]);
        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }

    // ---------- DELETE ----------
    public function removeOrdonnance($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM ordonnances WHERE id_ordonnance = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Error: " . $e->getMessage());
        }
    }
        // ---------- READ : le 1er mot de chaque medicament du catalogue ("Doliprane 500 mg" -> "Doliprane") ----------
    // sert a rendre les noms de medicaments cliquables dans l'ordonnance (voir modele_ordonnance.php)
    public function motsMedicaments(){
        $db = config::getConnexion();
        try{
            $mots = [];
            foreach ($db->query("SELECT nom FROM medicaments") as $l) {
                $premier = trim(strtok($l['nom'], ' '));
                // on ignore les mots trop courts ou faits de chiffres
                if (mb_strlen($premier) >= 4 && !ctype_digit($premier)) {
                    $mots[mb_strtolower($premier)] = $premier;
                }
            }
            return array_values($mots);
        }catch(Exception $e){
            return [];   // en cas de probleme l'ordonnance s'affiche sans liens
        }
    }
    // ---------- Contrôle de saisie côté serveur (add ET update) ----------
    public function controleSaisie(array $post): array{
        $erreurs = [];
        if (mb_strlen(trim($post['diagnostic'] ?? '')) < 3) {
            $erreurs[] = "Le diagnostic est obligatoire (3 caractères minimum).";
        }
        if (mb_strlen(trim($post['contenu'] ?? '')) < 5) {
            $erreurs[] = "Le contenu de l'ordonnance est obligatoire (5 caractères minimum).";
        }
        return $erreurs; // tableau vide = tout est bon
    }

    // ---------- Transforme $_POST en objet ordonnance ----------
    public function postVersOrdonnance(int $id_rendez_vous, array $post): ordonnance{
        $bilan = trim($post['bilan_demande'] ?? '');
        return new ordonnance(
            $id_rendez_vous,
            date('Y-m-d'),                       // date d'émission = aujourd'hui
            trim($post['diagnostic']),
            trim($post['contenu']),
            $bilan !== '' ? $bilan : null
        );
    }
        // ---------- READ (admin) : toutes les ordonnances + rdv + patient + medecin, avec recherche ----------
    public function listeAdmin($q = ''){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT o.*, rv.date_rendez_vous,
                                        up.prenom AS patient_prenom, up.nom AS patient_nom,
                                        um.prenom AS medecin_prenom, um.nom AS medecin_nom
                                 FROM ordonnances o
                                 JOIN rendez_vous rv ON o.id_rendez_vous = rv.id_rendez_vous
                                 JOIN utilisateurs up ON rv.id_patient = up.id_utilisateur
                                 JOIN medecins m ON rv.id_medecin = m.id_medecin
                                 JOIN utilisateurs um ON m.id_utilisateur = um.id_utilisateur
                                 WHERE CONCAT(up.prenom, ' ', up.nom) LIKE :q1
                                    OR CONCAT(um.prenom, ' ', um.nom) LIKE :q2
                                    OR o.diagnostic LIKE :q3
                                 ORDER BY o.date_emission DESC
                                 LIMIT 200");
            $req->execute([":q1" => "%$q%", ":q2" => "%$q%", ":q3" => "%$q%"]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
}
?>