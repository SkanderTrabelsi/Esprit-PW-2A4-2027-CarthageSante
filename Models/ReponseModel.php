<?php
/** Modèle de données simple : attributs, constructeur, getters et setters. */
class ReponseModel
{
    private $id_reponse;
    private $id_reclamation;
    private $id_utilisateur;
    private $message;
    private $date_reponse;

    public function __construct(array $data = [])
    {
        $this->setIdReponse($data['id_reponse'] ?? null);
        $this->setIdReclamation($data['id_reclamation'] ?? null);
        $this->setIdUtilisateur($data['id_utilisateur'] ?? null);
        $this->setMessage($data['message'] ?? null);
        $this->setDateReponse($data['date_reponse'] ?? null);
    }

    public function getIdReponse() { return $this->id_reponse; }
    public function setIdReponse($value): void { $this->id_reponse = $value; }

    public function getIdReclamation() { return $this->id_reclamation; }
    public function setIdReclamation($value): void { $this->id_reclamation = $value; }

    public function getIdUtilisateur() { return $this->id_utilisateur; }
    public function setIdUtilisateur($value): void { $this->id_utilisateur = $value; }

    public function getMessage() { return $this->message; }
    public function setMessage($value): void { $this->message = $value; }

    public function getDateReponse() { return $this->date_reponse; }
    public function setDateReponse($value): void { $this->date_reponse = $value; }
}
