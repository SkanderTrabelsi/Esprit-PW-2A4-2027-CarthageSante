<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/pharmacieC.php';
require_once __DIR__ . '/campagneDonC.php';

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

    public function medecins(){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT m.id_medecin, m.specialite, m.adresse_cabinet, m.ville, m.horaires_travail,
                    m.teleconsultation_active, m.latitude, m.longitude, u.nom, u.prenom
                FROM medecins m
                JOIN utilisateurs u ON m.id_utilisateur = u.id_utilisateur
                WHERE u.statut = 'actif'
                AND m.latitude BETWEEN 30 AND 38 AND m.longitude BETWEEN 7 AND 12
            ");
            $points = [];
            foreach ($liste as $m){
                if($m['latitude'] !== null && $m['longitude'] !== null ){
                    $lien = (($_SESSION['role'] ?? '') === 'patient') ? 'add_rdv.php?id_medecin=' . (int) $m['id_medecin'] : 'login.php';
                    $points[] = [
                        'id'               => (int) $m['id_medecin'],
                        'nom'              => $m['prenom'] . ' ' . $m['nom'],
                        'specialite'       => $m['specialite'],
                        'adresse'          => trim(($m['adresse_cabinet'] ?? '') . ', ' . ($m['ville'] ?? ''), ', '),
                        'horaires'         => $m['horaires_travail'] ?? '',
                        'teleconsultation' => (int) $m['teleconsultation_active'] === 1,
                        'lien'             => $lien,
                        'lat'              => (float) $m['latitude'],
                        'lng'              => (float) $m['longitude']
                    ];
                }
            }
            return $points;

        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    } 

    public function campagnes($idUtilisateur){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT c.id_campagne, c.titre, c.lieu, c.ville, c.date_campagne, c.heure_debut, c.heure_fin,
                    c.nb_places, c.latitude, c.longitude,
                    (SELECT COUNT(*) FROM inscriptions_don i
                        WHERE i.id_campagne = c.id_campagne AND i.statut <> 'annulee') AS nb_inscrits
                FROM campagnes_don c
                WHERE c.statut IN ('prevue','en_cours') AND c.date_campagne >= CURDATE()
                AND c.latitude BETWEEN 30 AND 38 AND c.longitude BETWEEN 7 AND 12
                ORDER BY c.date_campagne, c.heure_debut
            ");
            //ken el utilisateur hedha inscrit fi compagne deja 
            $mesCampagnes = $idUtilisateur ? (new campagneDonC())->campagnesInscrites($idUtilisateur) : [];
            $points = [];
            foreach ($liste as $c){
                if($c['latitude'] !== null && $c['longitude'] !== null ){
                    $restantes = max(0, $c['nb_places'] - $c['nb_inscrits']);
                    //el btn hasb el etat mta el compagne wel user
                        if ($idUtilisateur == 0){
                            $etat = 'connexion';
                        }elseif(in_array($c['id_campagne'], $mesCampagnes)){
                            $etat = 'inscrit';
                        }elseif($restantes === 0){
                            $etat = 'complet';
                        }else{
                            $etat = 'ouvert';
                        }
                    $points[] = [
                        'id'        => (int) $c['id_campagne'],
                        'titre'     => $c['titre'],
                        'lieu'      => $c['lieu'] . ', ' . $c['ville'],
                        'date'      => date('d/m/Y', strtotime($c['date_campagne'])),
                        'heures'    => substr($c['heure_debut'], 0, 5) . ' - ' . substr($c['heure_fin'], 0, 5),
                        'restantes' => $restantes,
                        'etat'      => $etat,
                        'lat'       => (float) $c['latitude'],
                        'lng'       => (float) $c['longitude']
                    ];
                }
            }
            return $points;

        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    } 

}
?>