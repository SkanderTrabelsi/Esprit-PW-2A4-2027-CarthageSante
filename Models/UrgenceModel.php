<?php
/** Modèle de données simple : attributs, constructeur, getters et setters. */
class UrgenceModel
{
    private $id_alerte;
    private $id_utilisateur;
    private $titre;
    private $type_urgence;
    private $description;
    private $localisation;
    private $niveau_priorite;
    private $statut;
    private $date_creation;

    public function __construct(array $data = [])
    {
        $this->setIdAlerte($data['id_alerte'] ?? null);
        $this->setIdUtilisateur($data['id_utilisateur'] ?? null);
        $this->setTitre($data['titre'] ?? null);
        $this->setTypeUrgence($data['type_urgence'] ?? null);
        $this->setDescription($data['description'] ?? null);
        $this->setLocalisation($data['localisation'] ?? null);
        $this->setNiveauPriorite($data['niveau_priorite'] ?? null);
        $this->setStatut($data['statut'] ?? null);
        $this->setDateCreation($data['date_creation'] ?? null);
    }

    public function getIdAlerte() { return $this->id_alerte; }
    public function setIdAlerte($value): void { $this->id_alerte = $value; }

    public function getIdUtilisateur() { return $this->id_utilisateur; }
    public function setIdUtilisateur($value): void { $this->id_utilisateur = $value; }

    public function getTitre() { return $this->titre; }
    public function setTitre($value): void { $this->titre = $value; }

    public function getTypeUrgence() { return $this->type_urgence; }
    public function setTypeUrgence($value): void { $this->type_urgence = $value; }

    public function getDescription() { return $this->description; }
    public function setDescription($value): void { $this->description = $value; }

    public function getLocalisation() { return $this->localisation; }
    public function setLocalisation($value): void { $this->localisation = $value; }

    public function getNiveauPriorite() { return $this->niveau_priorite; }
    public function setNiveauPriorite($value): void { $this->niveau_priorite = $value; }

    public function getStatut() { return $this->statut; }
    public function setStatut($value): void { $this->statut = $value; }

    public function getDateCreation() { return $this->date_creation; }
    public function setDateCreation($value): void { $this->date_creation = $value; }
}
