<?php
/**
 * CONTROLLER — RÉCLAMATIONS & RÉPONSES
 * Reçoit les demandes des Views et délègue les accès SQL aux Models.
 */
require_once __DIR__ . '/../../../Models/ReclamationModel.php';
require_once __DIR__ . '/../../../Models/ReponseModel.php';

class ReclamationController {
    private ReclamationModel $reclamationModel;
    private ReponseModel $reponseModel;

    public function __construct() {
        $this->reclamationModel = new ReclamationModel();
        $this->reponseModel = new ReponseModel();
    }

    public function mesReclamations(int $userId): array {
        return $this->reclamationModel->mesReclamations($userId);
    }
    public function reponsesPourUtilisateur(int $userId): array {
        return $this->reponseModel->pourUtilisateur($userId);
    }
    public function creer(int $userId, array $donnees): void {
        $this->reclamationModel->creer($userId, $donnees);
    }
    public function historique(int $id, int $userId = 0): array {
        return $this->reclamationModel->historique($id, $userId);
    }
    public function toutes(): array {
        return $this->reclamationModel->toutes();
    }
    public function reponses(int $id): array {
        return $this->reponseModel->pourReclamation($id);
    }
    public function repondre(int $id, int $adminId, string $message, string $statut): void {
        $this->reponseModel->repondre($id, $adminId, $message, $statut);
    }
    public function changerStatut(int $id, string $statut): void {
        $this->reclamationModel->changerStatut($id, $statut);
    }
}

// Alias conservé pour les pages anciennes du projet.
if (!class_exists('reclamationCarthage', false)) {
    class_alias(ReclamationController::class, 'reclamationCarthage');
}
