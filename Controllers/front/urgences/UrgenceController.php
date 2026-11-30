<?php
/**
 * CONTROLLER — URGENCES & ÉQUIPEMENTS
 * Reçoit les demandes des Views et délègue les accès SQL aux Models.
 */
require_once __DIR__ . '/../../../Models/UrgenceModel.php';
require_once __DIR__ . '/../../../Models/EquipementModel.php';

class UrgenceController {
    private UrgenceModel $urgenceModel;
    private EquipementModel $equipementModel;

    public function __construct() {
        $this->urgenceModel = new UrgenceModel();
        $this->equipementModel = new EquipementModel();
    }

    public function mesAlertes(int $userId): array {
        return $this->urgenceModel->mesAlertes($userId);
    }
    public function toutesAlertes(): array {
        return $this->urgenceModel->toutesAlertes();
    }
    public function creerAlerte(int $userId, array $donnees): int {
        return $this->urgenceModel->creerAlerte($userId, $donnees);
    }
    public function ajouterEquipement(int $userId, array $donnees): void {
        $this->equipementModel->ajouter($userId, $donnees);
    }
    public function tousLesEquipementsUtilisateur(int $userId): array {
        return $this->equipementModel->pourUtilisateur($userId);
    }
    public function tousEquipements(): array {
        return $this->equipementModel->tous();
    }
    public function changerStatutAlerte(int $id, string $statut): void {
        $this->urgenceModel->changerStatutAlerte($id, $statut);
    }
    public function changerStatutEquipement(int $id, string $statut): void {
        $this->equipementModel->changerStatut($id, $statut);
    }
}

// Alias conservé pour les pages anciennes du projet.
if (!class_exists('urgenceCarthage', false)) {
    class_alias(UrgenceController::class, 'urgenceCarthage');
}
