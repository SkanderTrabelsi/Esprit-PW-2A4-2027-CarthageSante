<?php
class medicament{
    private int $id_medicament = 0;
    private int $id_categorie;
    private string $nom;
    private ?string $description;
    private ?string $posologie;

    public function __construct(int $id_categorie, string $nom, ?string $description, ?string $posologie){
        $this->id_categorie = $id_categorie;
        $this->nom = $nom;
        $this->description = $description;
        $this->posologie = $posologie;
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