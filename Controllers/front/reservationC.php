<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/reservation.php';

class reservationC{

    //reservations en cours de ce medicament fel pharmacie hzshi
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

    //ken patien andou reserv deja fel dwe hedha fel pharmacie hedi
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

    //les reservations recues par l pharmacie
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

    //les reservations d'un patient 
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

    //quantite et prix du medicament dans cette pharmacie 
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

    //est ce que el compte est actif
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
        //nabathou el email mta nouv reserv
        $this->notifierNouvelleReservation($id_patient, $id_pharmacie, $id_medicament, (int) $qut, (string) $stock['prix']);
        return [];
    }

    //la pharmacie tbadel statue mta reservation 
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
                //on enregistre la date de confirmation (pour le delai de retrait)
                $req = $db->prepare("UPDATE reservations SET date_confirmation = NOW()
                    WHERE id_reservation = :id");
                $req->execute([":id" => $r['id_reservation']]);
                $req = $db->prepare("UPDATE stocks SET quantite = quantite - :q1
                    WHERE id_pharmacie = :idp AND id_medicament = :idm AND quantite >= :q2");
                $req->execute([
                    ":q1" => $r['quantite'],
                    ":q2" => $r['quantite'],
                    ":idp" => $r['id_pharmacie'],
                    ":idm" => $r['id_medicament']
                ]);
                $this->verifierAlerteStockReservation($r['id_pharmacie'], $r['id_medicament']);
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

    //fonction lel notif nouv reservation wala stock nkos bad confirmation
    private function notifierNouvelleReservation($id_patient, $id_pharmacie, $id_medicament, $quantite, $prixUnitaire){
        $db = config::getConnexion();
        $req = $db->prepare("SELECT u_ph.email AS email_pharmacie, p.nom_officine,
                m.nom AS medicament,
                u_pat.nom AS nom_patient, u_pat.prenom AS prenom_patient, u_pat.telephone
            FROM pharmacies p
            INNER JOIN utilisateurs u_ph ON p.id_utilisateur = u_ph.id_utilisateur
            INNER JOIN medicaments m ON m.id_medicament = :idm
            INNER JOIN utilisateurs u_pat ON u_pat.id_utilisateur = :ipat
            WHERE p.id_pharmacie = :idp
            LIMIT 1");
        $req->execute([
            ":idp"  => (int) $id_pharmacie,
            ":idm"  => (int) $id_medicament,
            ":ipat" => (int) $id_patient
        ]);
        $d = $req->fetch();
        if (!$d || empty($d['email_pharmacie'])) {
            return;
        }

        $total = (float) $quantite * (float) $prixUnitaire;
        $sujet = "Nouvelle réservation : " . $d['medicament'] . " – " . $d['nom_officine'];
        $contenu = '<p>Bonjour <strong>' . htmlspecialchars($d['nom_officine'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p>Une nouvelle demande de réservation vient d\'être enregistrée sur <strong>Carthage Santé</strong> :</p>'
            . '<ul>'
            . '<li><strong>Médicament :</strong> ' . htmlspecialchars($d['medicament'], ENT_QUOTES, 'UTF-8') . '</li>'
            . '<li><strong>Quantité :</strong> ' . (int) $quantite . '</li>'
            . '<li><strong>Prix unitaire :</strong> ' . number_format((float) $prixUnitaire, 3, ',', ' ') . ' DT</li>'
            . '<li><strong>Total estimé :</strong> ' . number_format($total, 3, ',', ' ') . ' DT</li>'
            . '<li><strong>Patient :</strong> ' . htmlspecialchars($d['prenom_patient'] . ' ' . $d['nom_patient'], ENT_QUOTES, 'UTF-8')
            . (!empty($d['telephone']) ? ' (' . htmlspecialchars($d['telephone'], ENT_QUOTES, 'UTF-8') . ')' : '') . '</li>'
            . '</ul>';

        require_once __DIR__ . '/mailC.php';
        (new mailC())->envoyer($d['email_pharmacie'], $sujet, $contenu);
    }

    private function verifierAlerteStockReservation($id_pharmacie, $id_medicament){
        $db = config::getConnexion();
        $req = $db->prepare("SELECT s.quantite, u.email, p.nom_officine, m.nom AS medicament
            FROM stocks s
            INNER JOIN pharmacies p ON s.id_pharmacie = p.id_pharmacie
            INNER JOIN utilisateurs u ON p.id_utilisateur = u.id_utilisateur
            INNER JOIN medicaments m ON s.id_medicament = m.id_medicament
            WHERE s.id_pharmacie = :idp AND s.id_medicament = :idm
            LIMIT 1");
        $req->execute([
            ":idp" => (int) $id_pharmacie,
            ":idm" => (int) $id_medicament
        ]);
        $row = $req->fetch();
        if (!$row || empty($row['email']) || (int) $row['quantite'] > 5) {
            return;
        }

        $sujet = "Alerte stock faible : " . $row['medicament'] . " (" . (int) $row['quantite'] . " restant(s))";
        $contenu = '<p>Bonjour <strong>' . htmlspecialchars($row['nom_officine'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p>Après confirmation d\'une réservation, le stock de <strong>' . htmlspecialchars($row['medicament'], ENT_QUOTES, 'UTF-8') . '</strong> '
            . 'est désormais de <strong>' . (int) $row['quantite'] . ' unité(s)</strong> (seuil inférieur ou égal à 5).</p>';

        require_once __DIR__ . '/mailC.php';
        (new mailC())->envoyer($row['email'], $sujet, $contenu);
    }

    //lel admin tafichi les reservaation lkol 
    public function listeToutesReservations(){
        $db=config::getConnexion();
        try{
            $req = $db->query("SELECT r.*, u.nom AS nom_patient, u.prenom AS prenom_patient, u.telephone,
                ph.nom_officine, ph.ville, ph.id_utilisateur AS id_user_pharmacie,
                m.nom AS medicament
                FROM reservations r
                INNER JOIN utilisateurs u ON r.id_utilisateur = u.id_utilisateur
                INNER JOIN pharmacies ph ON r.id_pharmacie = ph.id_pharmacie
                INNER JOIN medicaments m ON r.id_medicament = m.id_medicament
                ORDER BY r.date_creation DESC
            ");
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }    
    }

    //annule les commande w traja en stock el dwe baad 24h ken ma thazech
    public function annulerNonRetirees(){
        $db=config::getConnexion();
        try{
            $req = $db->query("SELECT * FROM reservations
                WHERE statut = 'confirmee' AND date_confirmation IS NOT NULL
                AND date_confirmation < NOW() - INTERVAL 24 HOUR
            ");
            $liste = $req->fetchAll();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }  
        foreach($liste as $r){
            $erreurs = $this->changerStatut($r, 'annulee');
            if(empty($erreurs)){
                $this->notifierAnnulationAuto($r);
            }
        }
    }

    //envoi email lel pharmacie w lel client
    private function notifierAnnulationAuto($r){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT u_pat.email AS email_patient, u_pat.prenom AS prenom_patient, u_pat.nom AS nom_patient,
                u_ph.email AS email_pharmacie, p.nom_officine, m.nom AS medicament
                FROM pharmacies p
                INNER JOIN utilisateurs u_ph ON p.id_utilisateur = u_ph.id_utilisateur
                INNER JOIN utilisateurs u_pat ON u_pat.id_utilisateur = :idpat
                INNER JOIN medicaments m ON m.id_medicament = :idm
                WHERE p.id_pharmacie = :idp
                LIMIT 1
            ");
            $req->execute([
                ":idpat" => $r['id_utilisateur'],
                ":idm" => $r['id_medicament'],
                ":idp" => $r['id_pharmacie']
            ]);
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        } 

        $d = $req->fetch();
        if (!$d) {
            return;
        }

        require_once __DIR__ . '/mailC.php';
        $contenuPatient = '<p>Bonjour <strong>' . htmlspecialchars($d['prenom_patient'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p>Votre réservation de <strong>' . htmlspecialchars($d['medicament'], ENT_QUOTES, 'UTF-8') . '</strong> ('
            . (int) $r['quantite'] . ' unité(s)) à la pharmacie <strong>' . htmlspecialchars($d['nom_officine'], ENT_QUOTES, 'UTF-8') . '</strong> '
            . 'a été <strong>annulée automatiquement</strong> : elle n\'a pas été retirée dans les 24 heures suivant sa confirmation.</p>'
            . '<p>Vous pouvez effectuer une nouvelle réservation sur <strong>Carthage Santé</strong> si vous êtes toujours intéressé(e).</p>';
        $contenuPharmacie = '<p>Bonjour <strong>' . htmlspecialchars($d['nom_officine'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p>La réservation de <strong>' . htmlspecialchars($d['prenom_patient'] . ' ' . $d['nom_patient'], ENT_QUOTES, 'UTF-8') . '</strong> ('
            . htmlspecialchars($d['medicament'], ENT_QUOTES, 'UTF-8') . ', ' . (int) $r['quantite'] . ' unité(s)) n\'a pas été retirée dans les 24 heures suivant sa confirmation.</p>'
            . '<p>Elle a été <strong>annulée automatiquement</strong> et la quantité a été remise en stock.</p>';

        (new mailC())->envoyer($d['email_patient'], "Réservation annulée (non retirée) : " . $d['medicament'], $contenuPatient);
        (new mailC())->envoyer($d['email_pharmacie'], "Réservation annulée (non retirée) : " . $d['medicament'], $contenuPharmacie);
    }
}

?>