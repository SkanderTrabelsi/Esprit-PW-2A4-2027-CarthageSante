<?php

class message
{
    private $id_message;
    private $id_conversation;
    private $id_expediteur;
    private $contenu;
    private $date_envoi;
    private $lu;

    public function __construct($id_conversation, $id_expediteur, $contenu, $date_envoi = null, $lu = 0)
    {
        $this->id_conversation = $id_conversation;
        $this->id_expediteur = $id_expediteur;
        $this->contenu = $contenu;
        $this->date_envoi = $date_envoi;
        $this->lu = $lu;
    }

    public function getIdMessage()
    {
        return $this->id_message;
    }

    public function setIdMessage($id_message)
    {
        $this->id_message = $id_message;
    }

    public function getIdConversation()
    {
        return $this->id_conversation;
    }

    public function setIdConversation($id_conversation)
    {
        $this->id_conversation = $id_conversation;
    }

    public function getIdExpediteur()
    {
        return $this->id_expediteur;
    }

    public function setIdExpediteur($id_expediteur)
    {
        $this->id_expediteur = $id_expediteur;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function setContenu($contenu)
    {
        $this->contenu = $contenu;
    }

    public function getDateEnvoi()
    {
        return $this->date_envoi;
    }

    public function setDateEnvoi($date_envoi)
    {
        $this->date_envoi = $date_envoi;
    }

    public function getLu()
    {
        return $this->lu;
    }

    public function setLu($lu)
    {
        $this->lu = $lu;
    }
}