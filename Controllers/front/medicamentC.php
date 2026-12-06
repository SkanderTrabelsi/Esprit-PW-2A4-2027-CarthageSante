<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../Models/medicament.php';

class medicamentC{
    public function listeMedicament(){ 
        $db=config::getConnexion();
        try{ 
            $liste = $db->query("SELECT medicaments.*,c.nom as categorie 
            FROM medicaments
            INNER JOIN categories_medicament c ON medicaments.id_categorie = c.id_categorie
            ORDER BY medicaments.nom"
            );
            return $liste;
        }catch(Exception $e){
            die("Erreur ".$e->getMessage());
        }
    }

    public function nommedicamentexiste($nom){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("SELECT * FROM medicaments where nom = :n");
            $req->execute([
                ":n" => $nom
            ]);
            return $req->fetch();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        }   
    }

    public function addMedicament($m){
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO medicaments
            (id_categorie, nom, description, posologie)
            VALUES (:idc, :n, :d, :p)
            ");
            $req->execute([
                ":idc" => $m->id_categorie,
                ":n" => $m->nom,
                ":d" => $m->description,
                ":p" => $m->posologie
            ]);
            return (int) $db->lastInsertId();
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function ajoutMed(array $post){
        $erreurs = [];
        //les champs et suprimer les espace du nom et cat
        $nom = trim($post['nom_medicament'] ?? '');
        $cat = trim($post['categorie'] ?? '');
        $des = trim($post['description'] ?? '');
        $poso = trim($post['posologie'] ?? '');

        //controle saisie 
        if($nom === ""){
            $erreurs[] = "Le nom est obligatoire.";
        }else if(mb_strlen($nom) > 150){
            $erreurs[] = "Le nom ne doit pas depaser les 150 caractere.";
        }
        
        if($des === ""){
            $erreurs[] = "La desciption est obligatoire.";
        }

        if($poso === ""){ 
            $erreurs[] = "La poso est obligatoire pour que l'ia lutilise.";
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //najoutiw fel db
        $db = config::getConnexion();
        try{
            $req = $db->prepare("INSERT INTO medicaments
            (id_categorie, nom, description, posologie)
            VALUES (:idc, :n, :d, :p)
            ");
            $req->execute([
                ":idc" => $cat,
                ":n" => $nom,
                ":d" => $des,
                ":p" => $poso
            ]);
        }catch(Exception $e){
            die("Erreur: ".$e->getMessage());
        } 
    }

    public function modifierMed(array $post){
        $erreurs = [];
        //les champs et suprimer les espace du nom et cat
        $id = trim($post['id'] ?? '');
        $nom = trim($post['nom_medicament'] ?? '');
        $cat = trim($post['categorie'] ?? '');
        $des = trim($post['description'] ?? '');
        $poso = trim($post['posologie'] ?? '');

        //controle saisie 
        if($nom === ""){
            $erreurs[] = "Le nom est obligatoire.";
        }else if(mb_strlen($nom) > 150){
            $erreurs[] = "Le nom ne doit pas depaser les 150 caractere.";
        }
        
        if($des === ""){
            $erreurs[] = "La categorie est obligatoire.";
        }

        if($poso === ""){ 
            $erreurs[] = "La poso est obligatoire pour que l'ia lutilise.";
        }

        // nkoso script w nraj3o tableau err
        if (!empty($erreurs)) {
            return $erreurs;
        }

        //nabathou lel base donne
        $db = config::getConnexion();
        try {
            $req = $db->prepare("UPDATE medicaments
            SET id_categorie = :idc ,nom = :n , description = :d , posologie = :p
            WHERE id_medicament = :idm");
            $req->execute([
                "idm" => $id,
                ":idc" => $cat,
                ":n" => $nom,
                ":d" => $des,
                ":p" => $poso
            ]);
        }catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
    
    public function supprimerMed($id){
        $db = config::getConnexion();
        try {
            $req = $db->prepare("DELETE FROM medicaments
            WHERE id_medicament = :idm");
            $req->execute([
                "idm" => $id
            ]);
        }catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
}
?>