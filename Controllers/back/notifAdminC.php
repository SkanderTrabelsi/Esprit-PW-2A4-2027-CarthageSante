<?php
require_once __DIR__ . '/../../db.php';

class notifAdminC{
    //fonct bech nehsbou biha count
    private function compter($sql, $params = []){
        $db = config::getConnexion();
        try{
            $req = $db->prepare($sql);
            $req->execute($params);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    //function tehseb w traja tableau mta kol notif
    public function listeNotifications($idAdmin){
        $liste = [];
        //recup des donne 
            //nb compte non confirmer
            $nbc = $this->compter("SELECT COUNT(*) FROM utilisateurs WHERE statut = 'en_attente'");
            //nb ticket assign lel admin hedha w marahomch
            $nbt = $this->compter("SELECT COUNT(*) FROM tickets_contact t 
                WHERE t.id_admin_assigne = :ida AND t.statut <> 'resolue' 
                AND (SELECT tm.auteur FROM tickets_messages tm WHERE tm.id_ticket = t.id_ticket 
                ORDER BY tm.id_message DESC LIMIT 1) = 'client'
            ", [":ida" => $idAdmin]);
            //nb ticket mahomch assing lel hata admin
            $nbtna = $this->compter("SELECT COUNT(*) FROM tickets_contact WHERE id_admin_assigne IS NULL AND statut <> 'resolue' ");
            //nb ticket assaing ama had ma jeweb akther men 15h
            $nbtnl = $this->compter("SELECT COUNT(*) FROM tickets_contact t 
                WHERE t.id_admin_assigne IS NOT NULL AND t.id_admin_assigne <> :ida AND t.statut <> 'resolue' AND t.date_activite < NOW() - INTERVAL 15 HOUR
                AND (SELECT tm.auteur FROM tickets_messages tm WHERE tm.id_ticket = t.id_ticket 
                ORDER BY tm.id_message DESC LIMIT 1) = 'client'
            ", [":ida" => $idAdmin]);
            //nb pharmacies eli andhom reservation en att > 15h
            $nbrsr = $this->compter("SELECT COUNT(DISTINCT id_pharmacie) FROM reservations WHERE statut = 'en_attente' AND date_creation < NOW() - INTERVAL 15 HOUR");
            //nb medicament mafihomch posologie
            $nbmsp = $this->compter("SELECT COUNT(*) FROM medicaments WHERE posologie IS NULL OR TRIM(posologie) = '' ");

        //crea des liste des notif
            if ($nbc > 0) {
                $liste[] = [
                    'icone' => 'bi-person-check',
                    'texte' => $nbc . ' compte(s) pro en attente de validation',
                    'lien'  => 'demnd_pro.php'
                ];
            }
            if ($nbt > 0) {
                $liste[] = [
                    'icone' => 'bi-chat-dots',
                    'texte' => $nbt . ' Vos tickets qui attente votre reponse',
                    'lien'  => 'liste_tickets.php'
                ];
            }
            if ($nbtna > 0) {
                $liste[] = [
                    'icone' => 'bi-chat-dots',
                    'texte' => $nbtna . ' Les tickets qui attente detre assigner a un admin',
                    'lien'  => 'liste_tickets.php'
                ];
            }
            if ($nbtnl > 0) {
                $liste[] = [
                    'icone' => 'bi-hourglass-split',
                    'texte' => $nbtnl . ' Tickets sans reponse plus de 15h',
                    'lien'  => 'liste_tickets.php'
                ];
            }
            if ($nbmsp > 0) {
                $liste[] = [
                    'icone' => 'bi-capsule',
                    'texte' => $nbmsp . ' Medicament sans posologie',
                    'lien'  => 'liste_med.php'
                ];
            }
            if ($nbrsr > 0) {
                $liste[] = [
                    'icone' => 'bi-clock-history',
                    'texte' => $nbrsr . ' pharmacie(s) n\'ont pas encore répondu à leurs réservations (plus de 15 h)',
                    'lien'  => 'liste_reservation.php?statut=en_attente'
                ];
            }

        //nrajou liste 
        return $liste;
    }

}