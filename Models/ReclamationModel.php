<?php
/** Modèle de données simple : attributs, constructeur, getters et setters. */
class ReclamationModel
{
    private $id_reclamation;
    private $id_utilisateur;
    private $sujet;
    private $categorie;
    private $description;
    private $statut;
    private $date_reclamation;

    public function __construct(array $data = [])
    {
        $this->setIdReclamation($data['id_reclamation'] ?? null);
        $this->setIdUtilisateur($data['id_utilisateur'] ?? null);
        $this->setSujet($data['sujet'] ?? null);
        $this->setCategorie($data['categorie'] ?? null);
        $this->setDescription($data['description'] ?? null);
        $this->setStatut($data['statut'] ?? null);
        $this->setDateReclamation($data['date_reclamation'] ?? null);
    }

    public function getIdReclamation() { return $this->id_reclamation; }
    public function setIdReclamation($value): void { $this->id_reclamation = $value; }

    public function getIdUtilisateur() { return $this->id_utilisateur; }
    public function setIdUtilisateur($value): void { $this->id_utilisateur = $value; }

    public function getSujet() { return $this->sujet; }
    public function setSujet($value): void { $this->sujet = $value; }

    public function getCategorie() { return $this->categorie; }
    public function setCategorie($value): void { $this->categorie = $value; }

    public function getDescription() { return $this->description; }
    public function setDescription($value): void { $this->description = $value; }

    public function getStatut() { return $this->statut; }
    public function setStatut($value): void { $this->statut = $value; }

    public function getDateReclamation() { return $this->date_reclamation; }
    public function setDateReclamation($value): void { $this->date_reclamation = $value; }
}
