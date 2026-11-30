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
}
?>