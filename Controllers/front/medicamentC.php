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
}
?>