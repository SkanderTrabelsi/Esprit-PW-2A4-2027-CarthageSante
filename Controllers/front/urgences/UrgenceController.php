<?php
/**
 * CONTROLLER — ALERTES D’URGENCE
 * Responsabilité : créer les alertes, consulter leur suivi et modifier leur statut.
 * Les équipements et l’espace médecin possèdent leurs propres contrôleurs.
 */
require_once __DIR__ . '/../../../Models/UrgenceModel.php';

class UrgenceController {
    private UrgenceModel $urgenceModel;

    public function __construct() {
        $this->urgenceModel = new UrgenceModel();
    }

    /** Alertes de l'utilisateur connecté. */
    public function mesAlertes(int $userId): array {
        return $this->urgenceModel->mesAlertes($userId);
    }

    /** Toutes les alertes pour l'administration. */
    public function toutesAlertes(): array {
        return $this->urgenceModel->toutesAlertes();
    }

    /** Créer une alerte et son besoin initial associé. */
    public function creerAlerte(int $userId, array $donnees): int {
        return $this->urgenceModel->creerAlerte($userId, $donnees);
    }

    /** Historique d'une alerte. */
    public function historiqueAlerte(int $idAlerte, int $userId = 0): array {
        return $this->urgenceModel->historiqueAlerte($idAlerte, $userId);
    }

    /** Modifier le statut d'une alerte. */
    public function changerStatutAlerte(int $idAlerte, string $statut): void {
        if (!in_array($statut, ['en_attente', 'en_cours', 'traitee', 'annulee'], true)) {
            throw new InvalidArgumentException('Statut d’alerte invalide.');
        }
        $this->urgenceModel->changerStatutAlerte($idAlerte, $statut);
    }
}

// Alias conservé pour les anciennes pages du projet.
if (!class_exists('urgenceCarthage', false)) {
    class_alias(UrgenceController::class, 'urgenceCarthage');
}
