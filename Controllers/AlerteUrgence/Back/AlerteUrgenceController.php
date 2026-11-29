
<?php

require_once __DIR__ . '/../../../Models/AlerteUrgence.php';

class AlerteUrgenceController
{
    private $model;

    public function __construct()
    {
        $this->model = new AlertUrgence();
    }

    public function afficher()
    {
        return $this->model->getAll();
    }

    public function ajouter()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (empty($data['id_utilisateur']) ||
                !filter_var($data['id_utilisateur'], FILTER_VALIDATE_INT) ||
                $data['id_utilisateur'] <= 0) {
                $erreurs[] = "Identifiant utilisateur invalide.";
            }

            if (empty(trim($data['type_urgence'] ?? ''))) {
                $erreurs[] = "Le type d'urgence est obligatoire.";
            }

            if (empty(trim($data['description'] ?? ''))) {
                $erreurs[] = "La description est obligatoire.";
            }

            if (empty(trim($data['localisation'] ?? ''))) {
                $erreurs[] = "La localisation est obligatoire.";
            }

            if (!in_array($data['niveau_priorite'] ?? '',
                ['faible', 'moyenne', 'haute', 'critique'], true)) {
                $erreurs[] = "Niveau de priorité invalide.";
            }

            if (!in_array($data['statut'] ?? '',
                ['en_attente', 'en_cours', 'traitee'], true)) {
                $erreurs[] = "Statut invalide.";
            }

            if (empty($erreurs)) {
                $this->model->ajouter($data);

                header('Location: index.php?page=alertes');
                exit;
            }
        }

        return $erreurs;
    }

    public function modifier($id)
    {
        $erreurs = [];

        $alerte = $this->model->getById($id);

        if (!$alerte) {
            return null;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (empty(trim($data['type_urgence'] ?? ''))) {
                $erreurs[] = "Le type est obligatoire.";
            }

            if (empty(trim($data['description'] ?? ''))) {
                $erreurs[] = "La description est obligatoire.";
            }

            if (empty(trim($data['localisation'] ?? ''))) {
                $erreurs[] = "La localisation est obligatoire.";
            }

            if (!in_array($data['niveau_priorite'] ?? '',
                ['faible', 'moyenne', 'haute', 'critique'], true)) {
                $erreurs[] = "Priorité invalide.";
            }

            if (!in_array($data['statut'] ?? '',
                ['en_attente', 'en_cours', 'traitee'], true)) {
                $erreurs[] = "Statut invalide.";
            }

            if (empty($erreurs)) {
                $this->model->modifier($id, $data);

                header('Location: index.php?page=alertes');
                exit;
            }
        }

        return [
            'alerte' => $alerte,
            'erreurs' => $erreurs
        ];
    }

    public function supprimer($id)
    {
        return $this->model->supprimer($id);
    }
}
