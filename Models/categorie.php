<?php
class categorie{
    private int $id_categorie = 0;
    private string $nom;
    private ?string $description;

    public function __construct(string $nom, ?string $description = null){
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