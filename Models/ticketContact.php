<?php
class ticketContact{
    private int $id_ticket = 0;
    private ?int $id_utilisateur;
    private string $nom;
    private string $email;
    private ?string $telephone;
    private string $sujet;          
    private string $token;

    public function __construct(?int $id_utilisateur, string $nom, string $email,?string $telephone,
                                string $sujet){
        $this->id_utilisateur = $id_utilisateur;
        $this->nom = $nom;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->sujet = $sujet;
        $this->token = bin2hex(random_bytes(16));
        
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