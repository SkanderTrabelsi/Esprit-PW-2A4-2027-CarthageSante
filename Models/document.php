<?php
// ============ MODEL : table documents ============
// Le model contient seulement les attributs (= colonnes). Aucun SQL ici.
class document{
    private int $id_document = 0;               // 0 = pas encore enregistre (auto-increment)
    private int $id_rendez_vous;                // le rdv auquel appartient le document
    private int $id_utilisateur;                // celui qui depose le fichier (patient ou medecin)
    private string $type_document;              // analyse | radio | photo | compte_rendu | autre
    private string $url_fichier;                // ex : Views/assets/uploads/documentsdoc_ab12cd34.pdf

    public function __construct(int $id_rendez_vous, int $id_utilisateur, string $type_document, string $url_fichier){
        $this->id_rendez_vous = $id_rendez_vous;
        $this->id_utilisateur = $id_utilisateur;
        $this->type_document = $type_document;
        $this->url_fichier = $url_fichier;
    }

    // getter / setter magiques (meme style que les autres models du projet)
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