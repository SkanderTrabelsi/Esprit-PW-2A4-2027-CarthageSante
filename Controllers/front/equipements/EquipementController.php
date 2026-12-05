<?php
/**
 * CONTROLLER — ÉQUIPEMENTS
 * Responsabilité : déclarer, consulter et mettre à jour les besoins en équipements.
 * Les alertes d'urgence sont gérées séparément par UrgenceController.
 */
require_once __DIR__ . '/../../../Models/EquipementModel.php';

class EquipementController {
    private EquipementModel $equipementModel;

    public function __construct() {
        $this->equipementModel = new EquipementModel();
    }

    /** Ajouter un besoin rattaché à une alerte appartenant à l'utilisateur. */
    public function ajouter(int $userId, array $donnees): void {
        $this->equipementModel->ajouter($userId, $donnees);
    }

    /** Retourner les besoins déclarés par un utilisateur. */
    public function mesEquipements(int $userId): array {
        return $this->equipementModel->pourUtilisateur($userId);
    }

    /** Retourner tous les besoins pour l'administration. */
    public function tous(): array {
        return $this->equipementModel->tous();
    }

    /** Modifier le statut d'un besoin. */
    public function changerStatut(int $idEquipement, string $statut): void {
        if (!in_array($statut, ['disponible', 'recherche', 'satisfait'], true)) {
            throw new InvalidArgumentException('Statut d’équipement invalide.');
        }
        $this->equipementModel->changerStatut($idEquipement, $statut);
    }
}
