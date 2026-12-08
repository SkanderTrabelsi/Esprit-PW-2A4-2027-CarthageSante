<?php
/** Modèle de données simple : attributs, constructeur, getters et setters. */
class EquipementModel
{
    private $id_equipement;
    private $id_alerte;
    private $type_besoin;
    private $nom_equipement;
    private $groupe_sanguin;
    private $quantite;
    private $description;
    private $statut;

    public function __construct(array $data = [])
    {
        $this->setIdEquipement($data['id_equipement'] ?? null);
        $this->setIdAlerte($data['id_alerte'] ?? null);
        $this->setTypeBesoin($data['type_besoin'] ?? null);
        $this->setNomEquipement($data['nom_equipement'] ?? null);
        $this->setGroupeSanguin($data['groupe_sanguin'] ?? null);
        $this->setQuantite($data['quantite'] ?? null);
        $this->setDescription($data['description'] ?? null);
        $this->setStatut($data['statut'] ?? null);
    }

    public function getIdEquipement() { return $this->id_equipement; }
    public function setIdEquipement($value): void { $this->id_equipement = $value; }

    public function getIdAlerte() { return $this->id_alerte; }
    public function setIdAlerte($value): void { $this->id_alerte = $value; }

    public function getTypeBesoin() { return $this->type_besoin; }
    public function setTypeBesoin($value): void { $this->type_besoin = $value; }

    public function getNomEquipement() { return $this->nom_equipement; }
    public function setNomEquipement($value): void { $this->nom_equipement = $value; }

    public function getGroupeSanguin() { return $this->groupe_sanguin; }
    public function setGroupeSanguin($value): void { $this->groupe_sanguin = $value; }

    public function getQuantite() { return $this->quantite; }
    public function setQuantite($value): void { $this->quantite = $value; }

    public function getDescription() { return $this->description; }
    public function setDescription($value): void { $this->description = $value; }

    public function getStatut() { return $this->statut; }
    public function setStatut($value): void { $this->statut = $value; }
}
