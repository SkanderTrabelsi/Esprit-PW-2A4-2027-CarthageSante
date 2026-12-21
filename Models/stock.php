<?php
class stock{
    private int $id_stock = 0;
    private int $id_medicament;
    private int $id_pharmacie;
    private int $quantite;
    private string $prix;
    private string $image;

    public function __construct(int $id_medicament, int $id_pharmacie, int $quantite, string $prix, string $image){
        $this->id_medicament = $id_medicament;
        $this->id_pharmacie = $id_pharmacie;
        $this->quantite = $quantite;
        $this->prix = $prix;
        $this->image = $image;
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