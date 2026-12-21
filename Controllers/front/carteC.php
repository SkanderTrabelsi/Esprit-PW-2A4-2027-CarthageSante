<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/pharmacieC.php';

class carteC{
    public function pharmacies(){
        $pc = new pharmacieC();
        $liste = $pc->listePharmacies()->fetchAll();
        $points = [];
        
        foreach ($liste as $p){
            if($p['latitude'] !== null && $p['longitude'] !== null ){
                $precises = preg_match('/\d{1,2}:\d{2}/', $p['horaires_ouverture']) === 1;
                $ouverte = $precises ? $pc->estOuverte($p['horaires_ouverture']) : null;

                $points[] = [
                    'id'       => (int) $p['id_pharmacie'],
                    'nom'      => $p['nom_officine'],
                    'adresse'  => trim($p['adresse'] . ', ' . $p['ville'], ', '),
                    'horaires' => $p['horaires_ouverture'] ?? '',
                    'lat'      => (float) $p['latitude'],
                    'lng'      => (float) $p['longitude'],
                    'ouverte'  => $ouverte,
                    'garde'    => (int) $p['est_de_garde'] === 1
                ];
            }
        }
        return $points;
    } 

}
?>