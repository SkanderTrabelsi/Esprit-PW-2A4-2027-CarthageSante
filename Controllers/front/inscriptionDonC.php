<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/inscription_don.php';
require_once __DIR__ . '/campagneDonC.php';

class inscriptionDonC{

    // code => libelle
    public static array $types = [
        'sang_total' => 'Sang total',
        'plasma'     => 'Plasma',
        'plaquettes' => 'Plaquettes'
    ];
    public static array $natures = [
        'volontaire' => 'Don volontaire',
        'proche'     => 'Don pour un proche',
        'urgence'    => 'Don en urgence'
    ];
    // statut => [libelle, couleur bootstrap]
    public static array $statuts = [
        'en_attente' => ['En attente', 'warning'],
        'confirmee'  => ['Confirmée', 'primary'],
        'effectuee'  => ['Effectuée', 'success'],
        'annulee'    => ['Annulée', 'danger']
    ];
    // delai minimum entre deux dons de sang (en jours)
    const DELAI_MIN_JOURS = 29;

    // ---------- LECTURE ----------

    // inscriptions d'un utilisateur (avec les infos de la campagne)
    public function listeParUtilisateur($idUser){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT i.*, c.titre, c.ville, c.lieu, c.date_campagne, c.heure_debut, c.heure_fin,
                                        c.statut AS statut_campagne
                FROM inscriptions_don i
                JOIN campagnes_don c ON c.id_campagne = i.id_campagne
                WHERE i.id_utilisateur = :idu
                ORDER BY i.date_rdv DESC, i.heure_rdv DESC");
            $req->execute([":idu" => $idUser]);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // toutes les inscriptions (back office), filtre campagne facultatif
    public function listeInscriptions($idCampagne = 0){
        $db = config::getConnexion();
        try{
            $sql = "SELECT i.*, c.titre, c.ville, c.date_campagne,
                           u.nom, u.prenom, u.email, u.telephone
                    FROM inscriptions_don i
                    JOIN campagnes_don c ON c.id_campagne = i.id_campagne
                    JOIN utilisateurs u ON u.id_utilisateur = i.id_utilisateur";
            $params = [];
            // si >0 affiche les inscri d'une campagne precise sinon affiche tous les inscrits
            if ($idCampagne > 0) {
                $sql .= " WHERE i.id_campagne = :c";
                $params[":c"] = $idCampagne;
            }
            $sql .= " ORDER BY i.date_inscription DESC"; 
            $req = $db->prepare($sql);
            $req->execute($params);
            return $req->fetchAll();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    public function affInscription($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM inscriptions_don WHERE id_inscription = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    // l'utilisateur a-t-il deja une inscription active a cette campagne ?
    private function dejaInscrit($idCampagne, $idUser, $exclureId = 0){
        $db = config::getConnexion();
        $req = $db->prepare("SELECT COUNT(*) FROM inscriptions_don
            WHERE id_campagne = :c AND id_utilisateur = :u AND statut <> 'annulee' AND id_inscription <> :x");
        $req->execute([":c" => $idCampagne, ":u" => $idUser, ":x" => $exclureId]);
        return (int) $req->fetchColumn() > 0;
    }

    // ---------- CONTROLE DE SAISIE (serveur) ----------

    // retourne [erreurs, inscription_don|null]
    private function validerSaisie(array $campagne, int $idUser, array $post, int $exclureId = 0): array{
        $erreurs = [];

        $type = trim($post['type_don'] ?? '');
        $nature = trim($post['nature_don'] ?? '');
        $dateRdv = trim($post['date_rdv'] ?? '');
        $heureRdv = trim($post['heure_rdv'] ?? '');
        $dejaDonne = isset($post['deja_donne']) ? 1 : 0;
        $dateDernier = trim($post['date_dernier_don'] ?? '');
        $lieuDernier = trim($post['lieu_dernier_don'] ?? '');

        // la campagne doit accepter des inscriptions
        if (!in_array($campagne['statut'], ['prevue', 'en_cours'], true)) {
            $erreurs[] = "Cette campagne n'accepte plus d'inscriptions.";
        }
        if ($campagne['date_campagne'] < date('Y-m-d')) {
            $erreurs[] = "Cette campagne est déjà passée.";
        }

        if ($type === '') {
            $erreurs[] = "Le type de don est obligatoire.";
        } elseif (!isset(self::$types[$type])) {
            $erreurs[] = "Le type de don choisi n'est pas valide.";
        }
        if ($nature === '') {
            $erreurs[] = "La nature du don est obligatoire.";
        } elseif (!isset(self::$natures[$nature])) {
            $erreurs[] = "La nature du don choisie n'est pas valide.";
        }

        // date du rendez-vous = date de la campagne
        $d = DateTime::createFromFormat('Y-m-d', $dateRdv);
        if ($dateRdv === '') {
            $erreurs[] = "La date du rendez-vous est obligatoire.";
        } elseif (!$d || $d->format('Y-m-d') !== $dateRdv) {
            $erreurs[] = "La date du rendez-vous n'est pas valide.";
        } elseif ($dateRdv !== $campagne['date_campagne']) {
            $erreurs[] = "Le rendez-vous doit avoir lieu le jour de la campagne (" . date('d/m/Y', strtotime($campagne['date_campagne'])) . ").";
        }

        // heure du rendez-vous dans le creneau de la campagne
        if ($heureRdv === '') {
            $erreurs[] = "L'heure du rendez-vous est obligatoire.";
        } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $heureRdv)) {
            $erreurs[] = "L'heure du rendez-vous n'est pas valide.";
        } else {
            $h = substr($heureRdv, 0, 5);
            if ($h < substr($campagne['heure_debut'], 0, 5) || $h >= substr($campagne['heure_fin'], 0, 5)) {
                $erreurs[] = "L'heure doit être comprise entre " . substr($campagne['heure_debut'], 0, 5)
                           . " et " . substr($campagne['heure_fin'], 0, 5) . ".";
            }
        }

        // historique de don
        if ($dejaDonne === 1) {
            $dd = DateTime::createFromFormat('Y-m-d', $dateDernier);
            if ($dateDernier === '') {
                $erreurs[] = "La date du dernier don est obligatoire.";
            } elseif (!$dd || $dd->format('Y-m-d') !== $dateDernier) {
                $erreurs[] = "La date du dernier don n'est pas valide.";
            } elseif ($dateDernier > date('Y-m-d')) {
                $erreurs[] = "La date du dernier don ne peut pas être dans le futur.";
            } elseif ($type === 'sang_total' && $d) {
                $jours = (int) $dd->diff($d)->format('%r%a');
                if ($jours < self::DELAI_MIN_JOURS) {
                    $erreurs[] = "Il faut attendre au moins " . self::DELAI_MIN_JOURS . " jours entre deux dons de sang.";
                }
            }
            if (mb_strlen($lieuDernier) > 255) {
                $erreurs[] = "Le lieu du dernier don ne doit pas dépasser 255 caractères.";
            }
        } else {
            $dateDernier = '';
            $lieuDernier = '';
        }

        if ($this->dejaInscrit((int) $campagne['id_campagne'], $idUser, $exclureId)) {
            $erreurs[] = "Vous êtes déjà inscrit à cette campagne.";
        }

        if (!empty($erreurs)) {
            return [$erreurs, null];
        }

        $i = new inscription_don((int) $campagne['id_campagne'], $idUser, $type, $nature,
                                 $dateRdv, substr($heureRdv, 0, 5) . ':00', $dejaDonne,
                                 $dateDernier === '' ? null : $dateDernier,
                                 $lieuDernier === '' ? null : $lieuDernier);
        return [[], $i];
    }

    // ---------- ECRITURE ----------

    // inscription d'un utilisateur a une campagne (retourne les erreurs)
    public function inscrire(int $idCampagne, int $idUser, array $post): array{
        $db = config::getConnexion();
        try{
            $db->beginTransaction();
            // on verrouille la campagne pour eviter de depasser le nb de places
            $req = $db->prepare("SELECT * FROM campagnes_don WHERE id_campagne = :c FOR UPDATE");
            $req->execute([":c" => $idCampagne]);
            $campagne = $req->fetch();
            if (!$campagne) {
                $db->rollBack();
                return ["Campagne introuvable."];
            }

            [$erreurs, $i] = $this->validerSaisie($campagne, $idUser, $post);
            if (empty($erreurs)) {
                $cpt = $db->prepare("SELECT COUNT(*) FROM inscriptions_don WHERE id_campagne = :c AND statut <> 'annulee'");
                $cpt->execute([":c" => $idCampagne]);
                if ((int) $cpt->fetchColumn() >= (int) $campagne['nb_places']) {
                    $erreurs[] = "Il n'y a plus de places disponibles pour cette campagne.";
                }
            }
            if (!empty($erreurs)) {
                $db->rollBack();
                return $erreurs;
            }

            $ins = $db->prepare("INSERT INTO inscriptions_don
                (id_campagne, id_utilisateur, type_don, nature_don, date_rdv, heure_rdv, deja_donne, date_dernier_don, lieu_dernier_don)
                VALUES (:c,:u,:t,:n,:d,:h,:dj,:dd,:ld)");
            $ins->execute([
                ":c" => $i->id_campagne,
                ":u" => $i->id_utilisateur,
                ":t" => $i->type_don,
                ":n" => $i->nature_don,
                ":d" => $i->date_rdv,
                ":h" => $i->heure_rdv,
                ":dj" => $i->deja_donne,
                ":dd" => $i->date_dernier_don,
                ":ld" => $i->lieu_dernier_don
            ]);
            $db->commit();
            return [];
        }catch(Exception $e){
            if ($db->inTransaction()) { $db->rollBack(); }
            die("Error: ".$e->getMessage());
        }
    }

    // modification par le donneur (seulement si en attente)
    public function modifierInscription(int $idInscription, int $idUser, array $post): array{
        $ins = $this->affInscription($idInscription);
        if (!$ins || (int) $ins['id_utilisateur'] !== $idUser) {
            return ["Inscription introuvable."];
        }
        if ($ins['statut'] !== 'en_attente') {
            return ["Seule une inscription en attente peut être modifiée."];
        }
        $campagne = (new campagneDonC())->affCampagne($ins['id_campagne']);
        if (!$campagne) {
            return ["Campagne introuvable."];
        }
        [$erreurs, $i] = $this->validerSaisie($campagne, $idUser, $post, $idInscription);
        if (!empty($erreurs)) {
            return $erreurs;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE inscriptions_don SET type_don=:t, nature_don=:n, date_rdv=:d, heure_rdv=:h,
                deja_donne=:dj, date_dernier_don=:dd, lieu_dernier_don=:ld
                WHERE id_inscription=:id AND id_utilisateur=:u");
            $req->execute([
                ":t" => $i->type_don,
                ":n" => $i->nature_don,
                ":d" => $i->date_rdv,
                ":h" => $i->heure_rdv,
                ":dj" => $i->deja_donne,
                ":dd" => $i->date_dernier_don,
                ":ld" => $i->lieu_dernier_don,
                ":id" => $idInscription,
                ":u" => $idUser
            ]);
            return [];
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // annulation par le donneur
    public function annulerInscription(int $idInscription, int $idUser){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE inscriptions_don SET statut='annulee'
                WHERE id_inscription=:id AND id_utilisateur=:u AND statut IN ('en_attente','confirmee')");
            $req->execute([":id" => $idInscription, ":u" => $idUser]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // changement de statut par l'admin (retourne un message d'erreur ou '')
    public function updateInscriptionStatut(int $id, string $statut): string{
        if (!isset(self::$statuts[$statut])) {
            return "Statut non valide.";
        }
        $ins = $this->affInscription($id);
        if (!$ins) {
            return "Inscription introuvable.";
        }
        $db = config::getConnexion();
        try{
            // reactivation d'une inscription annulee : on reverifie les places
            if ($ins['statut'] === 'annulee' && $statut !== 'annulee') {
                $c = (new campagneDonC())->affCampagne($ins['id_campagne']);
                if ((int) $c['nb_inscrits'] >= (int) $c['nb_places']) {
                    return "Plus de places disponibles : impossible de réactiver cette inscription.";
                }
            }
            $req = $db->prepare("UPDATE inscriptions_don SET statut=:s WHERE id_inscription=:id");
            $req->execute([":s" => $statut, ":id" => $id]);
            // QR code + email de confirmation (donNotifC)
            if ($statut === 'confirmee' && $ins['statut'] !== 'confirmee') {
                require_once __DIR__ . '/donNotifC.php';
                (new donNotifC())->apresConfirmation($id);
            }
            return "";
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function removeInscription($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM inscriptions_don WHERE id_inscription = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }
}
?>
