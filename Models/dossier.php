
<?php

class dossier {

    // Attributs
    private int $id_dossier = 0;
    private int $id_utilisateur;
    private string $date_creation;
    private ?string $antecedent_medicaux;
    private ?string $allergies;
    private ?string $groupe_sanguin;
    private ?string $vaccins;
    private ?float $poids;
    private ?float $taille;
    private ?string $tension_arterielle;
    private ?float $glycelie;
    private ?int $frequence_cardiaque;

    // Constructeur
    public function __construct(
        int $id_utilisateur,
        string $date_creation,
        ?string $antecedent_medicaux = null,
        ?string $allergies = null,
        ?string $groupe_sanguin = null,
        ?string $vaccins = null,
        ?float $poids = null,
        ?float $taille = null,
        ?string $tension_arterielle = null,
        ?float $glycelie = null,
        ?int $frequence_cardiaque = null
    ) 
    {
        $this->id_utilisateur = $id_utilisateur;
        $this->date_creation = $date_creation;
        $this->antecedent_medicaux = $antecedent_medicaux;
        $this->allergies = $allergies;
        $this->groupe_sanguin = $groupe_sanguin;
        $this->vaccins = $vaccins;
        $this->poids = $poids;
        $this->taille = $taille;
        $this->tension_arterielle = $tension_arterielle;
        $this->glycelie = $glycelie;
        $this->frequence_cardiaque = $frequence_cardiaque;
    }

    // Getter
    public function __get($prop) { //t3ytlha bara + $prop esm l'attibut li n7ebou na9raw valeurha
        if (property_exists($this, $prop)) {
            return $this->$prop;
        }
    }

    // Setter
    public function __set($prop, $value) {
        if (property_exists($this, $prop)) {
            $this->$prop = $value;
        }
    }
}
