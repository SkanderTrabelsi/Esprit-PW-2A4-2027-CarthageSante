<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/reservation.php';

class reservationC{

    public function nbReservationsActives($id_pharmacie,$id_medicament){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*)
            FROM reservations
            WHERE id_pharmacie = :idp AND id_medicament = :idm AND statut IN ('en_attente','confirmee')
            ");
            $req->execute([
                ":idm" => $id_medicament,
                ":idp" => $id_pharmacie
            ]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //nombre de reservations (tous les statuts) pour ce medicament
    public function nbReservationsMedicament($id_medicament){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM reservations WHERE id_medicament = :idm");
            $req->execute([
                ":idm" => $id_medicament
            ]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function placerReservation($id_pacient,$id_pharmacie,$id_medicament,array $post){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO reservations
            (id_utilisateur, id_pharmacie, id_medicament, quantite, prix_unitaire)
            VALUES (:idu,:idp,:idm,:q,:p)
            ");
            $req->execute([
                ":idu" => $id_pacient,
                ":idp" => $id_pharmacie,
                ":idm" => $id_medicament,
                ":q" => $post->quantiter,
                ":p" => $post->prix
            ]);
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function modifResrvStatut($id, $statut){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("UPDATE reservations
            SET statut = :s WHERE id_reservation = :id
            ");
            $req->execute([
                ":id" => $id,
                ":s" => $statut
            ]);
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }
}

?>