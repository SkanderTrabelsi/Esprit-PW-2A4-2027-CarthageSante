<?php
/** Contrôleur de l'espace médecin. Les requêtes sont centralisées dans UrgenceController. */
require_once __DIR__ . '/../urgences/UrgenceController.php';

class MedecinController
{
    private UrgenceController $urgenceController;
    public function __construct() { $this->urgenceController = new UrgenceController(); }
    public function mesUrgencesAffectees(int $idUtilisateur): array { return $this->urgenceController->mesAffectationsMedecin($idUtilisateur); }
    public function changerStatutUrgence(int $idAlerte, int $idUtilisateur, string $statut): void { $this->urgenceController->changerStatutParMedecin($idAlerte, $idUtilisateur, $statut); }
    public function listeDisponibilites(): array { return $this->urgenceController->medecinsDisponibilite(); }
    public function modifierDisponibilite(int $idMedecin, bool $disponible): void { $this->urgenceController->changerDisponibiliteMedecin($idMedecin, $disponible); }
}
