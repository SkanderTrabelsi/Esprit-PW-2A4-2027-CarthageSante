<?php
// ============ MODEL : table rendez_vous ============
// Le model contient seulement les attributs (= colonnes). Aucun SQL ici.
class rendez_vous{
    private int $id_rendez_vous = 0;            // 0 = pas encore enregistre (auto-increment)
    private int $id_patient;                    // = utilisateurs.id_utilisateur
    private int $id_medecin;                    // = medecins.id_medecin (pas id_utilisateur !)
    private string $date_rendez_vous;           // format SQL : 2026-12-05 10:00:00
    private string $statut = 'en_attente';      // en_attente | confirme | annule | termine
    private string $type_rendez_vous;           // cabinet | en_ligne
    private ?string $description_symptomes;
    private ?string $duree_symptomes;
    private string $niveau_urgence;             // faible | moyen | eleve

    public function __construct(int $id_patient, int $id_medecin, string $date_rendez_vous, string $type_rendez_vous,
                                ?string $description_symptomes, ?string $duree_symptomes, string $niveau_urgence
    ){
        $this->id_patient = $id_patient;
        $this->id_medecin = $id_medecin;
        $this->date_rendez_vous = $date_rendez_vous;
        $this->type_rendez_vous = $type_rendez_vous;
        $this->description_symptomes = $description_symptomes;
        $this->duree_symptomes = $duree_symptomes;
        $this->niveau_urgence = $niveau_urgence;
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