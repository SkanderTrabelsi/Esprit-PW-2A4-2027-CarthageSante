<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/stock.php';
require_once __DIR__ . '/../../Models/medicament.php';
require_once __DIR__ . '/../../Models/reservation.php';
require_once __DIR__ . '/medicamentC.php';
require_once __DIR__ . '/categorieC.php';
require_once __DIR__ . '/reservationC.php';

class stockC{

    public function listeStock($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT stocks.*,m.nom as nom,m.id_categorie as id_c,m.description AS description, 
            c.nom as categorie, c.description AS description_categorie,
            (SELECT COUNT(*) FROM stocks s2 WHERE s2.id_medicament = stocks.id_medicament) AS nb_pharmacies
            FROM stocks 
            INNER JOIN medicaments m ON stocks.id_medicament = m.id_medicament
            INNER JOIN categories_medicament c ON m.id_categorie = c.id_categorie 
            WHERE stocks.id_pharmacie = :id
            ORDER BY m.nom"
            );
            $req->execute([
                ":id" => $id
            ]);
            return $req;
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function affStock($id_stock, $id_pharmacie){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM stocks
            WHERE id_stock = :ids
            AND id_pharmacie = :idp
            ");
            $req->execute([
                "ids" => $id_stock,
                "idp" => $id_pharmacie
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function stockexiste($id_medicament, $id_pharmacie){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM stocks
            WHERE id_medicament = :idm
            AND id_pharmacie = :idp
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

    public function addStock($s){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO stocks
            (id_medicament, id_pharmacie, quantite, prix, image)
            VALUES (:idm, :idp, :q, :p, :i)"
            );
            $req->execute([
                ":idm" => $s->id_medicament,
                ":idp" => $s->id_pharmacie,
                ":q" => $s->quantite,
                ":p" => $s->prix,
                ":i" => $s->image
            ]);
            return (int) $db->lastInsertId();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function ajouterStock($id_pharmacie, array $post, array $files){
        $erreurs = [];
        //les champs et suprimer les espace du nom et cat
        $nom = trim($post['nom_medicament'] ?? '');
        $cat = trim($post['categorie'] ?? '');
        $prix = str_replace(",", ".", trim($post['prix'] ?? ''));
        $qut = trim($post['quantite'] ?? '');
        $des = trim($post['description'] ?? '');
        $descat = trim($post['description_categorie'] ?? '');

        //controle saisie 
        if($nom === ""){
            $erreurs[] = "Le nom est obligatoire.";
        }else if(mb_strlen($nom) > 150){
            $erreurs[] = "Le nom ne doit pas depaser les 150 caractere.";
        }
        
        if(!is_numeric($prix) || $prix <= 0){
            $erreurs[] = "Le prix dois etre superieur a 0.";
        }
        
        if(!ctype_digit($qut)){
            $erreurs[] = "La quantite est obligatoire est supperieur a 0.";
        }

        //photo de profil
        $fichier = $files['image'] ?? null;
        $ext = '';
        $photo = "assets/uploads/default-medicament.svg";
        $photoEnvoyee = ($fichier !== null && $fichier['error'] !== UPLOAD_ERR_NO_FILE);
        if ($photoEnvoyee) {
            if ($fichier['error'] === UPLOAD_ERR_INI_SIZE || $fichier['size'] > 2 * 1024 * 1024) {
                $erreurs[] = "La photo ne doit pas dépasser 2 Mo.";
            } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
                $erreurs[] = "Erreur lors de l'envoi de la photo.";
            } else {
                // nchoufou el extention chniya
                $info = @getimagesize($fichier['tmp_name']);
                $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
                if ($info === false || !isset($types[$info[2]])) {
                    $erreurs[] = "La photo doit être une image JPG, PNG ou WEBP.";
                } else {
                    $ext = $types[$info[2]];
                }
            }
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        // dwe mawjoud deja wala le
        $dwe = (new medicamentC())->nommedicamentexiste($nom);
        if($dwe !== false) {
            //el dwe mawjoud fel BD ama el pharmacie hedhi andha menou wala le ?
            if($this->stockexiste($dwe['id_medicament'],$id_pharmacie)){
                $erreurs[] = "Ce médicament est déjà dans votre stock, modifiez-le.";
                return $erreurs;
            }
        }else{
            //dwe mahouch mawjoud fel BD
            if($cat === ""){
            $erreurs[] = "La categorie est obligatoire.";
            return $erreurs;
            }if(mb_strlen($cat) > 100){
                $erreurs[] = "La categorie ne depasse pas les 100 caractaires.";
                return $erreurs;
            }
            if($des === ""){
            $erreurs[] = "La description du medicament est obligatoire.";
            return $erreurs;
            }if(mb_strlen($des) > 1000){
                $erreurs[] = "La description du medicament ne depasse pas les 1000 caractaires.";
                return $erreurs;
            }

            // categorie mawjouda wala le
            if ($cat !== "" && mb_strlen($cat) <= 100) {
                $catexiste = (new categorieC())->nomcategorieexiste($cat);
                if ($catexiste === false) {
                    // categorie jdida : lazem description mte3ha
                    if ($descat === "") {
                        $erreurs[] = "Cette categorie n'existe pas encore : sa description est obligatoire.";
                    } elseif (mb_strlen($descat) > 1000) {
                        $erreurs[] = "La description de la categorie ne depasse pas les 1000 caracteres.";
                    }
                }
            }
            //nkoso mankamlouch
            if (!empty($erreurs)) {
                return $erreurs;
            }
        }

        //nsajlo taswira fel dossier
        if ($photoEnvoyee) {
            $nomFichier = bin2hex(random_bytes(16)) . '.' . $ext;
            $dossier = __DIR__ . '/../../Views/assets/uploads/medicaments/';
            if (!move_uploaded_file($fichier['tmp_name'], $dossier . $nomFichier)) {
                $erreurs[] = "Impossible d'enregistrer la photo.";
                return $erreurs;
            }
            $photo = 'assets/uploads/medicaments/' . $nomFichier;
        }

        // najoutiw lel tableau
        $db = config::getConnexion();
        $db->beginTransaction();
        try {
            if($dwe === false){
                //crea ou recup categorie
                    if($catexiste === false){
                        $ncat = new Categorie($cat, $descat);
                        $id_cat = (new categorieC())->addCategorie($ncat);
                    } else {
                        $id_cat = $catexiste['id_categorie'];
                    }
                //crea medicament 
                    $nmed = new Medicament($id_cat, $nom, $des,NULL);
                    $id_med = (new medicamentC())->addMedicament($nmed);
            }else { // recup dwe
                $id_med = $dwe['id_medicament'];
            }
            //crea stock
                $nstck = new Stock($id_med,$id_pharmacie,$qut,$prix,$photo);
                $this->addStock($nstck);
            $db->commit();
            return [];
        }catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
                $this->supprimerPhoto($photo);
            }
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du medicament.";
            return $erreurs;
        }
    }

    public function modifierStock($id_pharmacie, array $post, array $files){
        $erreurs = [];
        //les champs
        $id_s = $post['id_stock'] ?? 0;
        $prix = str_replace(",", ".", trim($post['prix'] ?? ''));
        $qut = trim($post['quantite'] ?? '');
        $fichier = $files['image'] ?? null;

        //controle saisie 
        if(!is_numeric($prix) || $prix <= 0){
            $erreurs[] = "Le prix dois etre superieur a 0.";
        }
        if(!ctype_digit($qut)){
            $erreurs[] = "La quantite est obligatoire est supperieur a 0.";
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //nekhdou el photo eli mahtouta tawa
        $stockActuel = $this->affStock($id_s,$id_pharmacie);
        if($stockActuel === false){
            $erreurs[] = "Ce médicament n'est pas dans votre stock.";
            return $erreurs;
        }
        $photo = $stockActuel['image'];
        $ext = '';
        $photoEnvoyee = ($fichier !== null && $fichier['error'] !== UPLOAD_ERR_NO_FILE);
        if ($photoEnvoyee) {
            if ($fichier['error'] === UPLOAD_ERR_INI_SIZE || $fichier['size'] > 2 * 1024 * 1024) {
                $erreurs[] = "La photo ne doit pas dépasser 2 Mo.";
            } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
                $erreurs[] = "Erreur lors de l'envoi de la photo.";
            } else {
                // nchoufou el extention chniya
                $info = @getimagesize($fichier['tmp_name']);
                $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
                if ($info === false || !isset($types[$info[2]])) {
                    $erreurs[] = "La photo doit être une image JPG, PNG ou WEBP.";
                } else {
                    $ext = $types[$info[2]];
                }
            }
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //nsajlo taswira
        if ($photoEnvoyee) {
            $nomFichier = bin2hex(random_bytes(16)) . '.' . $ext;
            $dossier = __DIR__ . '/../../Views/assets/uploads/medicaments/';
            if (!move_uploaded_file($fichier['tmp_name'], $dossier . $nomFichier)) {
                $erreurs[] = "Impossible d'enregistrer la photo.";
                return $erreurs;
            }
            $photo = 'assets/uploads/medicaments/' . $nomFichier;
        }

        //nabathou lel base donne
        $db = config::getConnexion();
        try {
            $req = $db->prepare("UPDATE stocks
            SET quantite = :q ,prix = :p ,image = :i
            WHERE id_stock = :ids AND id_pharmacie = :idp");
            $req->execute([
                ":q"  => $qut,
                ":p"  => $prix,
                ":i"  => $photo,
                ":ids" => $id_s,
                "idp" => $id_pharmacie
            ]);
            //photo jdida tsajlet donc nfas5ou el 9dima
            if ($photoEnvoyee) {
                $this->supprimerPhoto($stockActuel['image']);
            }
            return [];
        }catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }

    public function supprimerStock($id_pharmacie, $id_stock){
        $erreurs = [];
        $stock = $this->affStock($id_stock,$id_pharmacie);
        if($stock){
            $nbstatut = (new reservationC())->nbReservationsActives($id_pharmacie,$stock['id_medicament']);
            if($nbstatut > 0){
                $erreurs[] = "Des reservation sont deja placer sur ce medicament annuler les avant de le suprimer.";
            }
        }else{
            $erreurs[] = "Ce médicament n'est pas dans votre stock.";
        }

        //nkoso mankamlouch
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //ken mafamech des erreur nfaskhou
        $db=config::getConnexion();
        try{
            $req = $db->prepare("DELETE FROM stocks WHERE id_stock = :ids AND id_pharmacie = :idp");
            $req->execute([
                ":ids" => $id_stock,
                ":idp" => $id_pharmacie
            ]);
            $this->supprimerPhoto($stock['image']);
            return [];
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    private function supprimerPhoto($chemin){
        if (!str_starts_with((string) $chemin, 'assets/uploads/medicaments/')) {
            return;
        }
        $fichier = __DIR__ . '/../../Views/assets/uploads/medicaments/' . basename($chemin);
        if (is_file($fichier)) {
            unlink($fichier);
        }
    }
}
?> 