<?php
class ticketMessage{
    private int $id_ticket;
    private string $auteur;
    private ?int $id_admin;
    private string $message;

    public function __construct(int $id_ticket,string $auteur, ?int $id_admin, string $message){
        $this->id_ticket = $id_ticket;
        $this->auteur = $auteur;
        $this->id_admin = $id_admin;
        $this->message = $message;
        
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