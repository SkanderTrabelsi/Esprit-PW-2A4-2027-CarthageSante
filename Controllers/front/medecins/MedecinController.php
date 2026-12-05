<?php
/**
 * CONTROLLER — ESPACE MÉDECIN
 * Responsabilité : consulter les urgences affectées et gérer la disponibilité
 * des médecins depuis l'administration.
 */
require_once __DIR__ . '/../../../Models/UrgenceModel.php';

class MedecinController {
    private UrgenceModel $urgenceModel;

    public function __construct() {
        $this->urgenceModel = new UrgenceModel();
    }

    /** Liste des urgences affectées au compte médecin connecté. */
    public function mesUrgencesAffectees(int $idUtilisateur): array {
        return $this->urgenceModel->mesAffectationsMedecin($idUtilisateur);
    }

    /** Liste des médecins et de leur disponibilité pour l'administration. */
    public function listeDisponibilites(): array {
        return $this->urgenceModel->medecinsDisponibilite();
    }

    /** Modifier la disponibilité et déclencher l'affectation automatique si disponible. */
    public function modifierDisponibilite(int $idMedecin, bool $disponible): void {
        if ($idMedecin < 1) {
            throw new InvalidArgumentException('Identifiant médecin invalide.');
        }
        $this->urgenceModel->changerDisponibiliteMedecin($idMedecin, $disponible);
    }
}
