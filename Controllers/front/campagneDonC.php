<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/campagne_don.php';

class campagneDonC{

    // statuts possibles : code => [libelle, couleur bootstrap]
    public static array $statuts = [
        'prevue'   => ['Prévue', 'primary'],
        'en_cours' => ['En cours', 'success'],
        'terminee' => ['Terminée', 'secondary'],
        'annulee'  => ['Annulée', 'danger']
    ];

    // ---------- LECTURE ----------

    // toutes les campagnes (back office) avec le nombre de places prises
    public function listeCampagnes(){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT c.*,
                (SELECT COUNT(*) FROM inscriptions_don i
                 WHERE i.id_campagne = c.id_campagne AND i.statut <> 'annulee') AS nb_inscrits
                FROM campagnes_don c
                ORDER BY c.date_campagne DESC, c.heure_debut DESC");
            return $liste;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    // campagnes ouvertes aux inscriptions (front office)
    public function listeCampagnesOuvertes(){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT c.*,
                (SELECT COUNT(*) FROM inscriptions_don i
                 WHERE i.id_campagne = c.id_campagne AND i.statut <> 'annulee') AS nb_inscrits
                FROM campagnes_don c
                WHERE c.statut IN ('prevue','en_cours') AND c.date_campagne >= CURDATE()
                ORDER BY c.date_campagne ASC, c.heure_debut ASC");
            return $liste;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
    public function campagnesInscrites($idUtilisateur): array{
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT id_campagne FROM inscriptions_don 
                                 WHERE id_utilisateur = :idu AND statut <> 'annulee'");
            $req->execute([":idu" => $idUtilisateur]);
            return $req->fetchAll(PDO::FETCH_COLUMN);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    public function affCampagne($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT c.*,
                (SELECT COUNT(*) FROM inscriptions_don i
                 WHERE i.id_campagne = c.id_campagne AND i.statut <> 'annulee') AS nb_inscrits
                FROM campagnes_don c WHERE c.id_campagne = :id");
            $req->execute([":id" => $id]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    // ---------- CONTROLE DE SAISIE (serveur) ----------

    // recupere + nettoie + verifie les champs du formulaire
    // retourne [erreurs, campagne_don|null]
    private function validerSaisie(array $post): array{
        $erreurs=[];

        $titre = trim($post['titre'] ?? '');
        $ville = trim($post['ville'] ?? '');
        $lieu = trim($post['lieu'] ?? '');
        $date = trim($post['date_campagne'] ?? '');
        $hd = trim($post['heure_debut'] ?? '');
        $hf = trim($post['heure_fin'] ?? '');
        $desc = trim($post['description'] ?? '');
        $org = trim($post['organisateur'] ?? '');
        $nb = trim($post['nb_places'] ?? '');
        $statut = trim($post['statut'] ?? 'prevue');
       

        if ($titre === '') {
            $erreurs[] = "Le titre est obligatoire.";
        } elseif (mb_strlen($titre) < 3 || mb_strlen($titre) > 150) {
            $erreurs[] = "Le titre doit contenir entre 3 et 150 caractères.";
        }
        if ($ville === '') {
            $erreurs[] = "La ville est obligatoire.";
        } elseif (mb_strlen($ville) > 100) {
            $erreurs[] = "La ville ne doit pas dépasser 100 caractères.";
        }
        if ($lieu === '') {
            $erreurs[] = "Le lieu est obligatoire.";
        } elseif (mb_strlen($lieu) > 255) {
            $erreurs[] = "Le lieu ne doit pas dépasser 255 caractères.";
        }
        if ($org === '') {
            $erreurs[] = "L'organisateur est obligatoire.";
        } elseif (mb_strlen($org) > 150) {
            $erreurs[] = "L'organisateur ne doit pas dépasser 150 caractères.";
        }

        $d = DateTime::createFromFormat('Y-m-d', $date);
        if ($date === '') {
            $erreurs[] = "La date de la campagne est obligatoire.";
        } elseif (!$d || $d->format('Y-m-d') !== $date) {
            $erreurs[] = "La date de la campagne n'est pas valide.";
        }

        if ($hd === '') {
            $erreurs[] = "L'heure de début est obligatoire.";
        } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $hd)) {
            $erreurs[] = "L'heure de début n'est pas valide.";
        }
        if ($hf === '') {
            $erreurs[] = "L'heure de fin est obligatoire.";
        } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $hf)) {
            $erreurs[] = "L'heure de fin n'est pas valide.";
        }
        if ($hd !== '' && $hf !== '' && substr($hd, 0, 5) >= substr($hf, 0, 5)) {
            $erreurs[] = "L'heure de fin doit être après l'heure de début.";
        }

        if ($nb === '') {
            $erreurs[] = "Le nombre de places est obligatoire.";
        } elseif (!ctype_digit($nb) || (int) $nb < 1 || (int) $nb > 10000) {
            $erreurs[] = "Le nombre de places doit être un entier entre 1 et 10000.";
        }

        if (!isset(self::$statuts[$statut])) {
            $erreurs[] = "Le statut choisi n'est pas valide.";
        }
        if (mb_strlen($desc) > 2000) {
            $erreurs[] = "La description ne doit pas dépasser 2000 caractères.";
        }

        if (!empty($erreurs)) {
            return [$erreurs, null]; //tableau d'erreur et NULL car aucun objet campagne valide n'a été créé
        }

        $c = new campagne_don($titre, $ville, $lieu, $date, substr($hd, 0, 5) . ':00', substr($hf, 0, 5) . ':00', $desc === '' ? null : $desc, $org, (int) $nb, $statut);
        return [[], $c];
    }

    // ---------- ECRITURE ----------

    // retourne la liste des erreurs (vide si tout est bon)
    public function addCampagne(array $post): array{
        [$erreurs, $c] = $this->validerSaisie($post);
        if (!empty($erreurs)) {
            return $erreurs;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO campagnes_don
                (titre, ville, lieu, date_campagne, heure_debut, heure_fin, description, organisateur, nb_places, statut)
                VALUES (:t,:v,:l,:d,:hd,:hf,:de,:o,:n,:s)");
            $req->execute([
                ":t" => $c->titre,
                ":v" => $c->ville,
                ":l" => $c->lieu,
                ":d" => $c->date_campagne,
                ":hd" => $c->heure_debut,
                ":hf" => $c->heure_fin,
                ":de" => $c->description,
                ":o" => $c->organisateur,
                ":n" => $c->nb_places,
                ":s" => $c->statut
            ]);
            return [];
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function updateCampagne($id, array $post): array{
        [$erreurs, $c] = $this->validerSaisie($post);
        if (!empty($erreurs)) {
            return $erreurs;
        }
        // on ne peut pas descendre sous le nombre d'inscrits actuels
        $actuelle = $this->affCampagne($id);
        if ($actuelle && $c->nb_places < (int) $actuelle['nb_inscrits']) {
            return ["Le nombre de places ne peut pas être inférieur au nombre d'inscrits (" . $actuelle['nb_inscrits'] . ")."];
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE campagnes_don SET titre=:t, ville=:v, lieu=:l, date_campagne=:d,
                heure_debut=:hd, heure_fin=:hf, description=:de, organisateur=:o, nb_places=:n, statut=:s
                WHERE id_campagne=:id");
            $req->execute([
                ":t" => $c->titre,
                ":v" => $c->ville,
                ":l" => $c->lieu,
                ":d" => $c->date_campagne,
                ":hd" => $c->heure_debut,
                ":hf" => $c->heure_fin,
                ":de" => $c->description,
                ":o" => $c->organisateur,
                ":n" => $c->nb_places,
                ":s" => $c->statut,
                ":id" => $id
            ]);
            return [];
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    public function updateCampagneStatut($id, string $statut){
        if (!isset(self::$statuts[$statut])) {
            return;
        }
        $db = config::getConnexion();
        try{
            $req = $db->prepare("UPDATE campagnes_don SET statut=:s WHERE id_campagne=:id");
            $req->execute([":s" => $statut, ":id" => $id]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // les inscriptions sont supprimees automatiquement (ON DELETE CASCADE)
    public function removeCampagne($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM campagnes_don WHERE id_campagne = :id");
            $req->execute([":id" => $id]);
        }catch(Exception $e){
            die("Error: ".$e->getMessage());
        }
    }

    // ---------- STATISTIQUES ----------
    public function statistiques(): array{
        $db = config::getConnexion();
        try{
            $r = $db->query("SELECT
                (SELECT COUNT(*) FROM campagnes_don) AS total_campagnes,
                (SELECT COUNT(*) FROM campagnes_don WHERE statut IN ('prevue','en_cours')) AS campagnes_ouvertes,
                (SELECT COUNT(*) FROM inscriptions_don WHERE statut <> 'annulee') AS total_inscriptions,
                (SELECT COUNT(*) FROM inscriptions_don WHERE statut = 'effectuee') AS dons_effectues")->fetch();
            return $r;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }
}
?>
