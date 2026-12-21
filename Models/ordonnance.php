<?php
// ============ MODEL : table ordonnances ============
// Le model contient seulement les attributs (= colonnes). Aucun SQL ici.
class ordonnance{
    private int $id_ordonnance = 0;         // 0 = pas encore enregistree (auto-increment)
    private int $id_rendez_vous;            // = rendez_vous.id_rendez_vous
    private string $date_emission;          // DATE : 2026-12-05
    private string $diagnostic;
    private string $contenu;                // medicaments + posologie
    private ?string $bilan_demande;         // facultatif

    public function __construct(int $id_rendez_vous, string $date_emission, string $diagnostic,
                                string $contenu, ?string $bilan_demande
    ){
        $this->id_rendez_vous = $id_rendez_vous;
        $this->date_emission = $date_emission;
        $this->diagnostic = $diagnostic;
        $this->contenu = $contenu;
        $this->bilan_demande = $bilan_demande;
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