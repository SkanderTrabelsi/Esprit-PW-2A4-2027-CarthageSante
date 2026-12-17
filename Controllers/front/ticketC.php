<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/ticketContact.php';
require_once __DIR__ . '/utilisateurC.php';
require_once __DIR__ . '/mailC.php';

class ticketC{

    //fonction sghayra bech nlansiw sql toul(INSERT wala UPDATE)
    private function executer($sql, $params){
        $db = config::getConnexion();
        try{
            $req = $db->prepare($sql);
            $req->execute($params);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function nouvelleDemande($post){
        $connecte = !empty($_SESSION['id_utilisateur']);
        $erreurs = [];
        if($connecte){
            //njibou les info mta utilisateur connct
            $user = (new utilisateurC())->affUtilisateur($_SESSION['id_utilisateur']);
            $nom = $user['prenom'] . ' ' . $user['nom'];
            $email = $user['email'];
            $telephone = $user['telephone'];
            $idu = $_SESSION['id_utilisateur'];
        }else{
            $nom = trim($post['nom']);
            $email = trim($post['email']);
            $telephone = trim($post['telephone']);
            $idu = null;

            if(mb_strlen($nom) > 60 || $nom === ""){
                $erreurs[] = "Le nom est obligatoir et ne depasse pas les 60 caractaires";
            }
            if(! filter_var($email, FILTER_VALIDATE_EMAIL) || $email===""){
                $erreurs[] = "L'email est incorecte";
            }
            if($telephone !== "" && ! preg_match('/^[2459][0-9]{7}$/', $telephone)){
                $erreurs[] = "Verifier le numero de telephone";
            }
        }
        $sujet = trim($post['sujet']);
        $message = trim($post['message']);
        if(mb_strlen($sujet) < 10 || mb_strlen($sujet) > 100){
            $erreurs[] = "Le sujet doit contenir entre 10 et 100 caracteres";
        }
        if(mb_strlen($message) < 20 || mb_strlen($message) > 1000){
            $erreurs[] = "Le message doit contenir entre 20 et 1000 caracteres";
        }
        //nkoso w nrajo les err
        if(!empty($erreurs)){
            return $erreurs;
        }

        //crea de ticket
        $t = new ticketContact($idu, $nom, $email, $telephone === '' ? null : $telephone, $sujet);
        $res = $this->creerTicket($t, $message);
        
        if(!$connecte){
            //cree lien suivi si pas coonecter 
            $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            $lien = $base . '/suivi.php?token=' . $res['token'];
            $contenu = '<h3>Votre demande a bien été reçue</h3>'
                . '<p>Bonjour ' . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>Notre équipe a bien reçu votre demande « ' . htmlspecialchars($sujet, ENT_QUOTES, 'UTF-8') . ' ».</p>'
                . '<p>Suivez la réponse et écrivez-nous depuis ce lien privé (ne le partagez pas) :</p>'
                . '<p><a href="' . $lien . '">Suivre ma demande</a></p>';
            $_SESSION['ticket_token'] = $res['token'];
        }else{
            //connecter 
            $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            $lien = $base . '/profile.php';
            $contenu = '<h3>Votre demande a bien été reçue</h3>'
                . '<p>Bonjour ' . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>Notre équipe a bien reçu votre demande « ' . htmlspecialchars($sujet, ENT_QUOTES, 'UTF-8') . ' ».</p>'
                . '<p>Suivez la réponse et écrivez-nous depuis votre page profil sur notre site</p>'
                . '<p><a href="' . $lien . '">Suivre ma demande</a></p>';
        }
        (new mailC())->envoyer($email, 'Votre demande est bien reçue', $contenu);
        return [];
    }

    public function affTicket($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM tickets_contact WHERE id_ticket = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function creerTicket($ticket, $texte){
        $db = config::getConnexion();
        try{
            $db->beginTransaction();
            $this->executer("INSERT INTO tickets_contact (id_utilisateur, nom, email, telephone, sujet, token)
                VALUES (:idu, :n, :e, :t, :s, :tok)",
                [":idu" => $ticket->id_utilisateur, ":n" => $ticket->nom, ":e" => $ticket->email, ":t" => $ticket->telephone, ":s" => $ticket->sujet, ":tok" =>$ticket->token]);
            $id = $db->lastInsertId();
            $this->executer("INSERT INTO tickets_messages (id_ticket, auteur, id_admin, message)
                VALUES (:idt, 'client', NULL, :m)",   
                [":idt" => $id, ":m" => $texte]);
            $db->commit();
            return ['id' => $id, 'token' => $ticket->token];
        }catch(Exception $e){
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            die("Erreur ".$e->getMessage());
        }   
    }

    public function affTicketParToken($token){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM tickets_contact WHERE token = :t");
            $req->execute([":t" => $token]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function marquerLuClient($idTicket){
        $db = config::getConnexion();
        try{
            $this->executer("UPDATE tickets_contact SET non_lu_client = 0 WHERE id_ticket = :id",
                [":id" => $idTicket]
            );
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function marquerLuAdmin($idTicket){
        $db = config::getConnexion();
        try{
            $this->executer("UPDATE tickets_contact SET non_lu_admin = 0 WHERE id_ticket = :id",
                [":id" => $idTicket]
            );
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function listeTickets(){
        $db = config::getConnexion();
        try{  
            $liste = $db->query("SELECT t.*, u.role, a.nom AS admin_nom, a.prenom AS admin_prenom
                FROM tickets_contact t
                LEFT JOIN utilisateurs u ON t.id_utilisateur = u.id_utilisateur
                LEFT JOIN utilisateurs a ON t.id_admin_assigne = a.id_utilisateur
                ORDER BY t.date_activite DESC");
            return $liste->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }
   
    public function changerStatut($id, $statut){
        if($statut === "resolue"){
            $this->executer("UPDATE tickets_contact SET statut = 'resolue', date_activite = NOW(), non_lu_client = 1
                WHERE id_ticket = :id",   
                [":id" => $id]);
        }else if($statut === "en_cours"){
            $this->executer("UPDATE tickets_contact SET statut = 'en_cours', date_activite = NOW()
                WHERE id_ticket = :id",   
                [":id" => $id]);
        }
    }

    public function listeAdmins(){
        $db = config::getConnexion();
        try{  
            $liste = $db->query("SELECT id_utilisateur, nom, prenom FROM utilisateurs
            WHERE role = 'admin' AND statut = 'actif'
            ORDER BY prenom");
            return $liste->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function assignerTicket($idTicket, $idAdmin){
        if($idAdmin === ""){
            $this->executer("UPDATE tickets_contact SET id_admin_assigne = NULL
                WHERE id_ticket = :id",   
                [":id" => $idTicket]);
            return;
        }else{
            //nthabto admin wala le eli amal el assign
            $u = (new utilisateurC())->affUtilisateur($idAdmin);
            if (!$u || $u['role'] !== 'admin'){
                return;
            }
            $this->executer("UPDATE tickets_contact SET id_admin_assigne = :a, statut = IF(statut = 'nouvelle', 'en_cours', statut)
                WHERE id_ticket = :id",   
                [":a" => $idAdmin, ":id" => $idTicket]);
        }
    }

    //aff tt les ticket dun utilisateur
    public function listeTicketsUtilisateur($idUtilisateur){
        $db = config::getConnexion();
        try{  
            $liste = $db->prepare("SELECT id_ticket, sujet, statut, token, non_lu_client, date_creation, date_activite
                FROM tickets_contact
                WHERE id_utilisateur = :id
                ORDER BY date_activite DESC");
            $liste->execute([":id" => $idUtilisateur]);
            return $liste->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //kadeh men ticket non lue mta utilisateur mou3ayen
    public function nombreNonLusClient($idUtilisateur){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM tickets_contact
                WHERE id_utilisateur = :id AND non_lu_client = 1");
            $req->execute([":id" => $idUtilisateur]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }  
    }

    //eli nahkiw mah andou compte mais mouch connecter
    public function compteParEmail($email){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT id_utilisateur, role FROM utilisateurs
                WHERE email = :e");
            $req->execute([":e" => $email]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }   
    }
}
?>