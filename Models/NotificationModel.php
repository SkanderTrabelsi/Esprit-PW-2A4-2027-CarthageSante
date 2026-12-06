<?php
/** Modèle de données simple : attributs, constructeur, getters et setters. */
class NotificationModel
{
    private $id_notification;
    private $id_utilisateur;
    private $type_notification;
    private $titre;
    private $message;
    private $lien;
    private $lue;
    private $date_creation;

    public function __construct(array $data = [])
    {
        $this->setIdNotification($data['id_notification'] ?? null);
        $this->setIdUtilisateur($data['id_utilisateur'] ?? null);
        $this->setTypeNotification($data['type_notification'] ?? null);
        $this->setTitre($data['titre'] ?? null);
        $this->setMessage($data['message'] ?? null);
        $this->setLien($data['lien'] ?? null);
        $this->setLue($data['lue'] ?? null);
        $this->setDateCreation($data['date_creation'] ?? null);
    }

    public function getIdNotification() { return $this->id_notification; }
    public function setIdNotification($value): void { $this->id_notification = $value; }

    public function getIdUtilisateur() { return $this->id_utilisateur; }
    public function setIdUtilisateur($value): void { $this->id_utilisateur = $value; }

    public function getTypeNotification() { return $this->type_notification; }
    public function setTypeNotification($value): void { $this->type_notification = $value; }

    public function getTitre() { return $this->titre; }
    public function setTitre($value): void { $this->titre = $value; }

    public function getMessage() { return $this->message; }
    public function setMessage($value): void { $this->message = $value; }

    public function getLien() { return $this->lien; }
    public function setLien($value): void { $this->lien = $value; }

    public function getLue() { return $this->lue; }
    public function setLue($value): void { $this->lue = $value; }

    public function getDateCreation() { return $this->date_creation; }
    public function setDateCreation($value): void { $this->date_creation = $value; }
}
