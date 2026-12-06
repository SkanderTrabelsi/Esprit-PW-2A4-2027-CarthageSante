<?php

class maladie {

    // Attributs
    private int $id_maladie = 0;
    private int $id_dossier;
    private string $nom_maladie;
    private ?string $description;
    private ?string $date_diagnostic;
    private string $statut;

    // Constructeur
    public function __construct(
        int $id_dossier,
        string $nom_maladie,
        ?string $description,
        ?string $date_diagnostic,
        string $statut
    )
    {
        $this->id_dossier = $id_dossier;
        $this->nom_maladie = $nom_maladie;
        $this->description = $description;
        $this->date_diagnostic = $date_diagnostic;
        $this->statut = $statut;
    }

    // Getter
    public function __get($prop) {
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

?>