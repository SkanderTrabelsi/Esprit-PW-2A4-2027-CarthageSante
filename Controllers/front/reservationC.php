<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/reservation.php';

class reservationC{

    public function statutReservation($id_pharmacie,$id_medicament){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT statut
            FROM reservations
            WHERE id_pharmacie = :idp AND id_medicament = :idm
            ");
            $req->execute([
                "idm" => $id_medicament,
                "idp" => $id_pharmacie
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }
}

?>