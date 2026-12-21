<?php
// ============ MODEL : table consultations_en_ligne ============
// Le model contient seulement les attributs (= colonnes). Aucun SQL ici.
class consultation_en_ligne{
    private int $id_consultation = 0;               // 0 = pas encore enregistree (auto-increment)
    private int $id_rendez_vous;                    // UNIQUE : 1 rdv = 0 ou 1 consultation
    private string $plateforme;                     // Jitsi Meet | Google Meet | Zoom
    private string $lien_reunion;                   // https://...
    private string $heure_debut;                    // TIME : 10:00:00
    private string $heure_fin;                      // TIME : 10:30:00
    private string $statut_consultation = 'planifiee';   // planifiee | en_cours | terminee

    public function __construct(int $id_rendez_vous, string $plateforme, string $lien_reunion,
                                string $heure_debut, string $heure_fin, string $statut_consultation
    ){
        $this->id_rendez_vous = $id_rendez_vous;
        $this->plateforme = $plateforme;
        $this->lien_reunion = $lien_reunion;
        $this->heure_debut = $heure_debut;
        $this->heure_fin = $heure_fin;
        $this->statut_consultation = $statut_consultation;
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