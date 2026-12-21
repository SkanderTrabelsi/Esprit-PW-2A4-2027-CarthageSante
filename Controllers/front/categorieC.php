<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/categorie.php';  

class categorieC{
    public function listeCategorie(){
        $db = config::getConnexion();
        try{
            $liste = $db->query("SELECT * FROM categories_medicament ORDER BY nom ASC");
            return $liste;
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function nomcategorieexiste($nom){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM categories_medicament where nom = :n");
            $req->execute([
                ":n" => $nom
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }   
    }

    //combien de medicaments utilisent cette categorie
    public function nbMedicaments($id){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT COUNT(*) FROM medicaments WHERE id_categorie = :idc");
            $req->execute([
                ":idc" => $id
            ]);
            return (int) $req->fetchColumn();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }
    }

    public function addCategorie($c){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO categories_medicament 
            (nom, description)
            VALUES (:n, :d)");
            $req->execute([
                ":n" => $c->nom,
                ":d" => $c->description
            ]);
            return (int) $db->lastInsertId();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function affCategorie($id){
        $db=config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM categories_medicament WHERE id_categorie = :id");
            $req->execute([
                ":id" => $id
            ]);
            return $req-> fetch();
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function ajoutCat(array $post){
        $erreurs = [];
        //les champs et suprimer les espace du nom et cat
        $nom = trim($post['nom_categorie'] ?? '');
        $des = trim($post['description'] ?? '');

        //controle saisie 
        if($nom === ""){
            $erreurs[] = "Le nom est obligatoire.";
        }else if(mb_strlen($nom) > 100){
            $erreurs[] = "Le nom ne doit pas depaser les 150 caractere.";
        }
        
        if($des === ""){
            $erreurs[] = "La description est obligatoire.";
        }

        //le nom existe deja
        if($nom !== "" && $this->nomcategorieexiste($nom) !== false){
            $erreurs[] = "Cette categorie existe deja.";
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //najoutiw fel db
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO categories_medicament
            (nom, description)
            VALUES (:n , :d) ");
            $req->execute([
                ":n" => $nom,
                ":d" => $des
            ]);
            return [];
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function modifierCat(array $post){
        $erreurs = [];
        //les champs et suprimer les espace du nom et cat
        $id = trim($post['id'] ?? '');
        $nom = trim($post['nom_categorie'] ?? '');
        $des = trim($post['description'] ?? '');

        //controle saisie 
        if($nom === ""){
            $erreurs[] = "Le nom est obligatoire.";
        }else if(mb_strlen($nom) > 100){
            $erreurs[] = "Le nom ne doit pas depaser les 150 caractere.";
        }
        
        if($des === ""){
            $erreurs[] = "La description est obligatoire.";
        }

        //le nom est deja utilise par categorie okhra
        $existe = $this->nomcategorieexiste($nom);
        if($nom !== "" && $existe !== false && (int) $existe['id_categorie'] !== (int) $id){
            $erreurs[] = "Une autre categorie porte deja ce nom.";
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //nabathou lel base donne
        $db = config::getConnexion();
        try {
            $req = $db->prepare("UPDATE categories_medicament
            SET nom = :n ,description = :d
            WHERE id_categorie = :idc");
            $req->execute([
                "idc" => $id,
                ":n" => $nom,
                ":d" => $des
            ]);
            return [];
        }catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
    
    public function supprimerCat($id){
        $erreurs = [];
        $nbm = $this->nbMedicaments($id);
        if($nbm > 0){
            $erreurs[] = "Impossible : cette categorie est utilisee par " . $nbm . " medicament(s).";
            return $erreurs;
        }

        $db = config::getConnexion();
        try {
            $req = $db->prepare("DELETE FROM categories_medicament
            WHERE id_categorie = :idc");
            $req->execute([
                ":idc" => $id
            ]);
            return [];
        }catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
}
?>