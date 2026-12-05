<?php
class reservation{
    private int $id_reservation = 0;
    private int $id_utilisateur;
    private int $id_pharmacie;
    private int $id_medicament;
    private int $quantite;
    private string $prix_unitaire;
    private string $statut;          
    private string $date_creation;

    public function __construct(int $id_utilisateur,int $id_pharmacie, int $id_medicament, int $quantite,string $prix_unitaire,
                                string $statut, string $date_creation
    ){
        $this->id_utilisateur = $id_utilisateur;
        $this->id_pharmacie = $id_pharmacie;
        $this->id_medicament = $id_medicament;
        $this->quantite = $quantite;
        $this->prix_unitaire = $prix_unitaire;
        $this->statut = $statut;
        $this->date_creation = $date_creation;
        
    }

    public function __get($prop){
        if(property_exists($this, $prop)){
            return  $this-> $prop;
        }
    }

    public function __set($prop, $value){
        if(property_exists($this, $prop)){
            $this-> $prop = $value;
        }
    }
}