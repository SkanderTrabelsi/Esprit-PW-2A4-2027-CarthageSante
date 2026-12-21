<?php

class conversation
{
    private $id_conversation;
    private $id_patient;
    private $id_medecin;
    private $date_creation;

    public function __construct($id_patient, $id_medecin, $date_creation = null)
    {
        $this->id_patient = $id_patient;
        $this->id_medecin = $id_medecin;
        $this->date_creation = $date_creation;
    }

    public function getIdConversation()
    {
        return $this->id_conversation;
    }

    public function setIdConversation($id_conversation)
    {
        $this->id_conversation = $id_conversation;
    }

    public function getIdPatient()
    {
        return $this->id_patient;
    }

    public function setIdPatient($id_patient)
    {
        $this->id_patient = $id_patient;
    }

    public function getIdMedecin()
    {
        return $this->id_medecin;
    }

    public function setIdMedecin($id_medecin)
    {
        $this->id_medecin = $id_medecin;
    }

    public function getDateCreation()
    {
        return $this->date_creation;
    }

    public function setDateCreation($date_creation)
    {
        $this->date_creation = $date_creation;
    }
}