<?php
require_once __DIR__ . '/../../db.php';

class pharmacieC{
    public function listePharmacies(){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT pharmacies.*, utilisateurs.telephone, utilisateurs.photo_profil_url
                FROM pharmacies
                INNER JOIN utilisateurs ON pharmacies.id_utilisateur = utilisateurs.id_utilisateur
                WHERE utilisateurs.statut = 'actif'
                ORDER BY pharmacies.nom_officine");
            return $liste;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function addPharmacie($f){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO pharmacies 
            VALUES(NULL,:idu,:o,:n,:a,:v,:la,:lo,:h,DEFAULT,DEFAULT)" );
            $req->execute([
                ":idu" => $f->id_utilisateur ,
                ":o" => $f->nom_officine,
                ":n" => $f->num_autorisation,
                ":a" => $f->adresse,
                ":v" => $f->ville,
                ":la" => $f->latitude,
                ":lo" => $f->longitude,
                ":h" => $f->horaires_ouverture
            ]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    } 

    public function removePharmacie($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM pharmacies WHERE id_pharmacie = :id");
            $req->execute([
                ":id" => $id
            ]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function updatePharmacie($id, array $post): array{
        $erreurs = [];
        //recupt champ et tandhifa
        $nomOfficine = trim($post['nom_officine'] ?? '');
        $numAutorisation = trim($post['num_pro'] ?? '');
        $ville = trim($post['ville'] ?? '');
        $adresse = trim($post['adresse'] ?? '');
        $horaires = trim($post['horaires_ouverture'] ?? '');
        $latitude = trim($post['latitude'] ?? '');
        $longitude = trim($post['longitude'] ?? '');
        $typeOuverture = trim($post['type_ouverture'] ?? '');
        $estDeGarde = isset($post['est_de_garde']) ? 1 : 0;
        
        //controle saisie
        if ($nomOfficine === '') {
            $erreurs[] = "Le nom de l'officine est obligatoire.";
        }
        if ($numAutorisation === '') {
            $erreurs[] = "Le numéro d'autorisation est obligatoire.";
        }
        if ($ville === '') {
            $erreurs[] = "La ville est obligatoire.";
        }
        if ($adresse === '') {
            $erreurs[] = "L'adresse est obligatoire.";
        }
        if ($horaires === '') {
            $erreurs[] = "Les horaires d'ouverture sont obligatoires.";
        }
        if ($latitude === '') {
            $erreurs[] = "La latitude est obligatoire.";
        } elseif (!is_numeric($latitude) || (float) $latitude < -90 || (float) $latitude > 90) {
            $erreurs[] = "La latitude doit être comprise entre -90 et 90.";
        }
        if ($longitude === '') {
            $erreurs[] = "La longitude est obligatoire.";
        } elseif (!is_numeric($longitude) || (float) $longitude < -180 || (float) $longitude > 180) {
            $erreurs[] = "La longitude doit être comprise entre -180 et 180.";
        }
        if ($typeOuverture !== 'jour' && $typeOuverture !== 'nuit') {
            $erreurs[] = "Veuillez choisir si la pharmacie est de jour ou de nuit.";
        }
        
        //nkosou script w nraj3ou err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        // Vérifie si le numéro d'autorisation appartient déjà à une AUTRE pharmacie
        $num_pro = $this->numautorisationexiste($numAutorisation);
        if($num_pro && $num_pro['id_pharmacie'] !== $id) {
            $erreurs[] = "Un autre compte avec le meme numero existe deja.";
            return $erreurs;
        }

        //nabathou lel BD
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE pharmacies SET nom_officine=:o ,num_autorisation=:n ,adresse=:a ,ville=:v ,latitude =:la ,
            longitude=:lo ,horaires_ouverture=:h ,type_ouverture =:t ,est_de_garde =:g
            WHERE id_pharmacie=:id ");
            $req->execute([
                ":o"  => $nomOfficine,
                ":n"  => $numAutorisation,
                ":a"  => $adresse,
                ":v"  => $ville,
                ":la" => $latitude,
                ":lo" => $longitude,
                ":h"  => $horaires,
                ":t"  => $typeOuverture,
                ":g"  => $estDeGarde,
                ":id" => $id
            ]);
            return [];
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function affPharmacie($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM pharmacies WHERE id_utilisateur = :id");
            $req->execute([
                ":id" => $id
            ]);
            return $req-> fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //pour afficher les pharmacie coter utilisateur
    public function affPharmaciePublic($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT pharmacies.*, utilisateurs.telephone, utilisateurs.photo_profil_url
                FROM pharmacies
                INNER JOIN utilisateurs ON pharmacies.id_utilisateur = utilisateurs.id_utilisateur
                WHERE pharmacies.id_pharmacie = :id AND utilisateurs.statut = 'actif'");
            $req ->execute([
                ":id" => $id
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function numautorisationexiste($no){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM pharmacies WHERE num_autorisation = :o ");
            $req->execute([
                ":o" => $no
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //fonc tehseb el bo3d bin point a w point b
    public function distanceKm($lat1, $lon1, $lat2, $lon2){
        $rayon = 6371; //rayon de la terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $rayon * 2 * asin(sqrt($a));
    }

    //bech nchoufou el pharmacie mahloula tawa wala le 
    public function estOuverte($horaires, $minutes = null){
        //on cherche le premier intervalle "08:00 - 20:00" (el tiret inajem ikoun "/")
        if (!preg_match('/(\d{1,2}):(\d{2})\s*[-\/]\s*(\d{1,2}):(\d{2})/', (string) $horaires, $m)) {
            return false; //mandhech wakt halen msajel
        }
        $ouverture = (int) $m[1] * 60 + (int) $m[2];
        $fermeture = (int) $m[3] * 60 + (int) $m[4];
        if ($minutes === null) {
            date_default_timezone_set('Africa/Tunis');
            $minutes = (int) date('H') * 60 + (int) date('i');
        }
        if ($ouverture <= $fermeture) {
            return $minutes >= $ouverture && $minutes < $fermeture;  //ex : 08:00 - 20:00
        }
        return $minutes >= $ouverture || $minutes < $fermeture;      //ex : 20:00 - 08:00
    }

    //mahloulin w krab lel pos mta utilisateur
    public function ouvertesProches($lat = null, $lng = null, $limite = 6){
        $toutes = $this->listePharmacies()->fetchAll();
        $ouvertes = [];
        foreach($toutes as $p){
            if ($this->estOuverte($p['horaires_ouverture'])){
                if ($lat !== null && $p['latitude'] !== null && $p['longitude'] !== null){
                    $p['distance'] = round($this->distanceKm($lat, $lng, $p['latitude'], $p['longitude']), 1);
                }else{
                    $p['distance'] = null;
                }
                $ouvertes[] = $p;
            }
        }
        //tri : les plus proches d'abord, de garde puis ordre alphabetique
        usort($ouvertes, function ($a, $b) {
            //les deux ont une distance donc nhotou el akreb kbal
            if ($a['distance'] !== null && $b['distance'] !== null) {
                return $a['distance'] <=> $b['distance'];
            }
            //un seul a une distance : celui-la passe avant
            if ($a['distance'] !== null) {
                return -1;
            }
            if ($b['distance'] !== null) {
                return 1;
            }
            //aucune distance (position inconnue) : ordre alphabetique
            return strcmp($a['nom_officine'], $b['nom_officine']);
        });
        return array_slice($ouvertes, 0, $limite);
    }
}
?>