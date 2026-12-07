<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/reservation.php';

class reservationC{

    // ================== compteurs ==================

    //reservations en cours de ce medicament dans cette pharmacie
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

    //reservations en cours du meme patient pour ce medicament dans cette pharmacie
    public function nbReservationsPatient($id_patient,$id_pharmacie,$id_medicament){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*)
            FROM reservations
            WHERE id_utilisateur = :idu AND id_pharmacie = :idp AND id_medicament = :idm
            AND statut IN ('en_attente','confirmee')
            ");
            $req->execute([
                ":idu" => $id_patient,
                ":idp" => $id_pharmacie,
                ":idm" => $id_medicament
            ]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    // ================== lectures ==================

    //les reservations recues par une pharmacie (avec le client et le medicament)
    public function listeReservationsPharmacie($id_pharmacie){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT reservations.*, utilisateurs.nom AS nom_patient,
                    utilisateurs.prenom AS prenom_patient, utilisateurs.telephone,
                    medicaments.nom AS medicament
                FROM reservations
                INNER JOIN utilisateurs ON reservations.id_utilisateur = utilisateurs.id_utilisateur
                INNER JOIN medicaments ON reservations.id_medicament = medicaments.id_medicament
                WHERE reservations.id_pharmacie = :idp
                ORDER BY reservations.date_creation DESC");
            $req->execute([
                ":idp" => $id_pharmacie
            ]);
            return $req;
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //les reservations d'un patient (avec la pharmacie et le medicament)
    public function listeReservationsPatient($id_patient){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT reservations.*, pharmacies.nom_officine, pharmacies.adresse,
                    pharmacies.ville, medicaments.nom AS medicament
                FROM reservations
                INNER JOIN pharmacies ON reservations.id_pharmacie = pharmacies.id_pharmacie
                INNER JOIN medicaments ON reservations.id_medicament = medicaments.id_medicament
                WHERE reservations.id_utilisateur = :idu
                ORDER BY reservations.date_creation DESC");
            $req->execute([
                ":idu" => $id_patient
            ]);
            return $req;
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function affReservation($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM reservations WHERE id_reservation = :id");
            $req->execute([
                ":id" => $id
            ]);
            return $req-> fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //quantite et prix du medicament dans cette pharmacie (seulement si le compte de la pharmacie est actif)
    public function stockDispo($id_pharmacie,$id_medicament){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT stocks.quantite, stocks.prix
                FROM stocks
                INNER JOIN pharmacies ON stocks.id_pharmacie = pharmacies.id_pharmacie
                INNER JOIN utilisateurs ON pharmacies.id_utilisateur = utilisateurs.id_utilisateur
                WHERE stocks.id_pharmacie = :idp AND stocks.id_medicament = :idm
                AND utilisateurs.statut = 'actif'");
            $req->execute([
                ":idp" => $id_pharmacie,
                ":idm" => $id_medicament
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    //est ce que ce compte est un patient actif
    public function patientactif($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT role, statut FROM utilisateurs WHERE id_utilisateur = :id");
            $req->execute([
                ":id" => $id
            ]);
            $u = $req->fetch();
            return ($u !== false && $u['role'] === 'patient' && $u['statut'] === 'actif');
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    // ================== ajout ==================

    public function addReservation($r){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO reservations
            (id_utilisateur, id_pharmacie, id_medicament, quantite, prix_unitaire)
            VALUES (:idu,:idp,:idm,:q,:p)
            ");
            $req->execute([
                ":idu" => $r->id_utilisateur,
                ":idp" => $r->id_pharmacie,
                ":idm" => $r->id_medicament,
                ":q" => $r->quantite,
                ":p" => $r->prix_unitaire
            ]);
            return (int) $db->lastInsertId();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    // ================== fonctions mta les pages ==================

    //un patient place une reservation
    public function placerReservation($id_patient,$id_pharmacie,$id_medicament,array $post): array{
        $erreurs = [];
        $qut = trim($post['quantite'] ?? '');

        //control saisie
        if($qut === "" || !ctype_digit($qut) || (int) $qut < 1){
            $erreurs[] = "La quantite doit etre un nombre entier superieur a 0.";
        }else if((int) $qut > 100){
            $erreurs[] = "La quantite ne doit pas depasser 100.";
        }
        //nkosou script w nraj3ou err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //seulement un patient actif peut reserver
        if(!$this->patientactif($id_patient)){
            $erreurs[] = "Seul un compte patient peut reserver un medicament.";
            return $erreurs;
        }

        //le medicament lazem ykoun fel stock mta pharmacie hethi
        $stock = $this->stockDispo($id_pharmacie,$id_medicament);
        if($stock === false){
            $erreurs[] = "Ce medicament n'est pas disponible dans cette pharmacie.";
            return $erreurs;
        }
        if((int) $stock['quantite'] < (int) $qut){
            $erreurs[] = "Stock insuffisant : il reste " . $stock['quantite'] . " unite(s).";
            return $erreurs;
        }

        //une seule reservation en cours par medicament et par pharmacie
        if($this->nbReservationsPatient($id_patient,$id_pharmacie,$id_medicament) > 0){
            $erreurs[] = "Vous avez deja une reservation en cours pour ce medicament dans cette pharmacie.";
            return $erreurs;
        }

        //el prix ykhouh mel stock (mouch mel formulaire)
        $r = new reservation((int) $id_patient,(int) $id_pharmacie,(int) $id_medicament,(int) $qut,(string) $stock['prix']);
        $this->addReservation($r);
        return [];
    }

    //la pharmacie repond a une reservation : confirmer / refuser / retiree
    public function repondreReservation($id_pharmacie,$id_reservation,$action): array{
        $erreurs = [];
        $r = $this->affReservation((int) $id_reservation);
        //la reservation lazem tkoun mta pharmacie hethi
        if($r === false || (int) $r['id_pharmacie'] !== (int) $id_pharmacie){
            $erreurs[] = "Cette reservation n'existe pas.";
            return $erreurs;
        }

        //action => nouveau statut
        $actions = ['confirmer' => 'confirmee', 'refuser' => 'refusee', 'retiree' => 'retiree'];
        if(!isset($actions[$action])){
            $erreurs[] = "Action invalide.";
            return $erreurs;
        }
        return $this->changerStatut($r, $actions[$action]);
    }

    //le patient annule sa reservation
    public function annulerReservation($id_patient,$id_reservation): array{
        $erreurs = [];
        $r = $this->affReservation((int) $id_reservation);
        //la reservation lazem tkoun mta patient hedha
        if($r === false || (int) $r['id_utilisateur'] !== (int) $id_patient){
            $erreurs[] = "Cette reservation n'existe pas.";
            return $erreurs;
        }
        return $this->changerStatut($r, 'annulee');
    }

    // ================== fonction privee ==================

    //changement de statut avec les regles et le stock ($r = la ligne de la reservation)
    private function changerStatut($r,$nouveau): array{
        $erreurs = [];
        //les changements autorises : ancien statut => nouveaux statuts possibles
        $autorise = [
            'en_attente' => ['confirmee','refusee','annulee'],
            'confirmee' => ['retiree','annulee']
        ];
        $ancien = $r['statut'];
        if(!isset($autorise[$ancien]) || !in_array($nouveau, $autorise[$ancien])){
            $erreurs[] = "Ce changement de statut n'est pas possible.";
            return $erreurs;
        }

        $db=config::getConnexion();
        $db->beginTransaction();
        try{
            //le WHERE statut = ancien evite qu'une reservation soit traitee 2 fois
            $req = $db->prepare("UPDATE reservations SET statut = :n
                WHERE id_reservation = :id AND statut = :a");
            $req->execute([
                ":n" => $nouveau,
                ":id" => $r['id_reservation'],
                ":a" => $ancien
            ]);
            if($req->rowCount() === 0){
                $db->rollBack();
                $erreurs[] = "Cette reservation a deja ete modifiee.";
                return $erreurs;
            }

            //confirmation : le stock baisse (seulement s'il y en a assez)
            if($nouveau === 'confirmee'){
                $req = $db->prepare("UPDATE stocks SET quantite = quantite - :q1
                    WHERE id_pharmacie = :idp AND id_medicament = :idm AND quantite >= :q2");
                $req->execute([
                    ":q1" => $r['quantite'],
                    ":q2" => $r['quantite'],
                    ":idp" => $r['id_pharmacie'],
                    ":idm" => $r['id_medicament']
                ]);
                if($req->rowCount() === 0){
                    $db->rollBack();
                    $erreurs[] = "Stock insuffisant pour confirmer cette reservation.";
                    return $erreurs;
                }
            }

            //annulation d'une reservation deja confirmee : le stock revient
            if($nouveau === 'annulee' && $ancien === 'confirmee'){
                $req = $db->prepare("UPDATE stocks SET quantite = quantite + :q
                    WHERE id_pharmacie = :idp AND id_medicament = :idm");
                $req->execute([
                    ":q" => $r['quantite'],
                    ":idp" => $r['id_pharmacie'],
                    ":idm" => $r['id_medicament']
                ]);
            }

            $db->commit();
            return [];
        }catch(Throwable $e){
            if($db->inTransaction()){
                $db->rollBack();
            }
            $erreurs[] = "Une erreur est survenue, reessayez.";
            return $erreurs;
        }
    }
}

?>