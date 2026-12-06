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
                "idm" => $id_medicament,
                "idp" => $id_pharmacie
            ]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }
}

?>