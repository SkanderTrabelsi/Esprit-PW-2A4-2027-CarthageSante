
<?php

require_once __DIR__ . '/../../../Models/AlerteUrgence.php';

class AlerteUrgenceController
{
    private $model;

    public function __construct()
    {
        $this->model = new AlerteUrgence();
    }

    public function index()
    {
        return $this->model->afficher();
    }

    public function ajouter()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'id_utilisateur' => $_POST['id_utilisateur'],
                'type_urgence' => $_POST['type_urgence'],
                'description' => $_POST['description'],
                'localisation' => $_POST['localisation'],
                'niveau_priorite' => $_POST['niveau_priorite'],
                'statut' => 'En attente'
            ];

            $this->model->ajouter($data);

            header("Location: ../Front/index.php?success=added");
            exit;
        }
    }

    public function modifier()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id_alerte'];

            $data = [
                'type_urgence' => $_POST['type_urgence'],
                'description' => $_POST['description'],
                'localisation' => $_POST['localisation'],
                'niveau_priorite' => $_POST['niveau_priorite'],
                'statut' => $_POST['statut']
            ];

            $this->model->modifier($id, $data);

            header("Location: ../Front/index.php?success=updated");
            exit;
        }
    }

    public function supprimer()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id_alerte'];

            $this->model->supprimer($id);

            header("Location: ../Front/index.php?success=deleted");
            exit;
        }
    }
}

// Gestion des actions
$controller = new AlerteUrgenceController();

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'ajouter':
        $controller->ajouter();
        break;

    case 'modifier':
        $controller->modifier();
        break;

    case 'supprimer':
        $controller->supprimer();
        break;

    default:
        header("Location: ../Front/index.php");
        exit;
}
