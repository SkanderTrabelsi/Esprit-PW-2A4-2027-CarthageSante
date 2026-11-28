<?php
class medicament{
    private int $id_medicament = 0;
    private int $id_categorie;
    private string $nom;
    private ?string $description;

    public function __construct(int $id_categorie, string $nom, ?string $description){
        $this->id_categorie = $id_categorie;
        $this->nom = $nom;
        $this->description = $description;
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