<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/ticketMessage.php';
require_once __DIR__ . '/mailC.php';

class ticketMessageC{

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

    public function listeMessages($idTicket){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT m.*, u.nom, u.prenom
                FROM tickets_messages m
                LEFT JOIN utilisateurs u ON m.id_admin = u.id_utilisateur
                WHERE m.id_ticket = :id
                ORDER BY m.date_envoi ASC");
            $req->execute([":id" => $idTicket]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function ajouterMessage($msg){
        $db = config::getConnexion();
        try{
            $db->beginTransaction();
            $this->executer("INSERT INTO tickets_messages (id_ticket, auteur, id_admin, message)
                VALUES (:idt, :a, :ida, :m)",
                [":idt" => $msg->id_ticket, ":a" => $msg->auteur, ":ida"=> $msg->id_admin ?? null, ":m"=> $msg->message]
            );
            if ($msg->auteur === 'client'){
                $this->executer("UPDATE tickets_contact
                    SET date_activite = NOW(), non_lu_admin = 1, non_lu_client = 0,
                    statut = IF(statut = 'resolue', 'en_cours', statut)
                    WHERE id_ticket = :id",
                    [":id" => $msg->id_ticket]
                );
            }else{
                //ken admin deja assing yokod mekenech eli jeweb iwali assaing
                $this->executer("UPDATE tickets_contact
                    SET date_activite = NOW(), non_lu_client = 1, non_lu_admin = 0,
                    id_admin_assigne = COALESCE(id_admin_assigne, :ida), 
                    statut = IF(statut = 'nouvelle', 'en_cours', statut)
                    WHERE id_ticket = :id",
                    [":id" => $msg->id_ticket, ":ida" => $msg->id_admin]
                );
            }
            $db->commit();
        }catch(Exception $e){
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            die("Erreur ".$e->getMessage());
        }  
    }

    //enregistrer un msg envoiyer par un client
    public function repondreClient($post, $ticket){
        $erreurs = [];
        $message = trim($post['message'] ?? '');

        if(mb_strlen($message) < 5 || mb_strlen($message) > 1000){
            $erreurs[] = "Le message doit contenir entre 5 et 1000 caracteres";
        }

        if(!empty($erreurs)){
            return $erreurs;
        }

        $m = new ticketMessage($ticket['id_ticket'], 'client', null, $message);
        $this->ajouterMessage($m);
        return [];
    }

    //enregistrer un msg envoiyer par un admin
    public function repondreAdmin($post, $ticket){
        $erreurs = [];
        $message = trim($post['message'] ?? '');

        if(mb_strlen($message) < 5 || mb_strlen($message) > 1000){
            $erreurs[] = "Le message doit contenir entre 5 et 1000 caracteres";
        }

        if(!empty($erreurs)){
            return $erreurs;
        }

        $m = new ticketMessage($ticket['id_ticket'], 'admin', $_SESSION['id_utilisateur'], $message);
        $this->ajouterMessage($m);
        //si visiteur non connecter nabathoulou email
        if ($ticket['id_utilisateur'] === null){
            $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['SCRIPT_NAME'])) . '/front';
            $lien = $base . '/suivi.php?token=' . $ticket['token'];
            $contenu = '<h3>Nouvelle réponse à votre demande</h3>'
                . '<p>Bonjour ' . htmlspecialchars($ticket['nom'], ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>Notre équipe a repondu votre demande « ' . htmlspecialchars($ticket['sujet'], ENT_QUOTES, 'UTF-8') . ' ».</p>'
                . '<p>Suivez la réponse et écrivez-nous depuis ce lien privé (ne le partagez pas) :</p>'
                . '<p><a href="' . $lien . '">Suivre ma demande</a></p>';
            (new mailC())->envoyer($ticket['email'], 'Réponse à votre demande', $contenu);
        }
        return [];
    }



}
?>