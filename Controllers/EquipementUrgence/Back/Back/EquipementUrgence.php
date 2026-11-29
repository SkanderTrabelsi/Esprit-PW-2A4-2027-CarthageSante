
<?php

require_once __DIR__ . '/../../../Models/EquipementUrgence.php';

class EquipementUrgenceController
{
    private $model;

    public function __construct()
    {
        $this->model = new EquipementUrgence();
    }

    public function afficher()
    {
        return $this->model->getAll();
    }

    public function ajouter()
    {
        $erreurs = [];

        $alertes = $this->model->getAlertes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (!filter_var($data['id_alerte'] ?? null,
                FILTER_VALIDATE_INT) ||
                !$this->model->getAlertes() ||
                !in_array((int)$data['id_alerte'],
                    array_column($alertes, 'id_alerte'))) {
                $erreurs[] = "Veuillez sélectionner une alerte valide.";
            }

            if (empty(trim($data['type_besoin'] ?? ''))) {
                $erreurs[] = "Le type de besoin est obligatoire.";
            }

            if (empty(trim($data['nom_equipement'] ?? ''))) {
                $erreurs[] = "Le nom de l'équipement est obligatoire.";
            }

            if (!filter_var($data['quantite'] ?? null,
                FILTER_VALIDATE_INT) || $data['quantite'] <= 0) {
                $erreurs[] = "La quantité doit être un entier positif.";
            }

            if (empty(trim($data['description'] ?? ''))) {
                $erreurs[] = "La description est obligatoire.";
            }

            if (!in_array($data['statut'] ?? '',
                ['disponible', 'en_attente', 'utilise'], true)) {
                $erreurs[] = "Statut invalide.";
            }

            if (empty($erreurs)) {
                $this->model->ajouter($data);

                header('Location: index.php?page=equipements');
                exit;
            }
        }

        return [
            'erreurs' => $erreurs,
            'alertes' => $alertes
        ];
    }

    public function modifier($id)
    {
        $equipement = $this->model->getById($id);

        if (!$equipement) {
            return null;
        }

        $erreurs = [];
        $alertes = $this->model->getAlertes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (!in_array((int)($data['id_alerte'] ?? 0),
                array_map('intval', array_column($alertes, 'id_alerte')),
                true)) {
                $erreurs[] = "Alerte invalide.";
            }

            if (empty(trim($data['nom_equipement'] ?? ''))) {
                $erreurs[] = "Le nom est obligatoire.";
            }

            if (!filter_var($data['quantite'] ?? null,
                FILTER_VALIDATE_INT) || $data['quantite'] <= 0) {
                $erreurs[] = "Quantité invalide.";
            }

            if (empty(trim($data['type_besoin'] ?? ''))) {
                $erreurs[] = "Le type de besoin est obligatoire.";
            }

            if (empty(trim($data['description'] ?? ''))) {
                $erreurs[] = "La description est obligatoire.";
            }

            if (!in_array($data['statut'] ?? '',
                ['disponible', 'en_attente', 'utilise'], true)) {
                $erreurs[] = "Statut invalide.";
            }

            if (empty($erreurs)) {
                $this->model->modifier($id, $data);

                header('Location: index.php?page=equipements');
                exit;
            }
        }

        return [
            'equipement' => $equipement,
            'erreurs' => $erreurs,
            'alertes' => $alertes
        ];
    }

    public function supprimer($id)
    {
        return $this->model->supprimer($id);
    }
}
