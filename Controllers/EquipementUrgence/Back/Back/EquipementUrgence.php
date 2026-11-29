
<?php

require_once __DIR__ . '/../../../Models/EquipementUrgence.php';

class EquipementUrgenceController
{
    private $model;

    public function __construct()
    {
        $this->model = new EquipementUrgence();
    }

    public function ajouter()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'id_alerte' => $_POST['id_alerte'],
                'type_besoin' => $_POST['type_besoin'],
                'nom_equipement' => $_POST['nom_equipement'],
                'groupe_sanguin' => $_POST['groupe_sanguin'] ?? '',
                'quantite' => $_POST['quantite'],
                'description' => $_POST['description'],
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

            $id = $_POST['id_equipement'];

            $data = [
                'id_alerte' => $_POST['id_alerte'],
                'type_besoin' => $_POST['type_besoin'],
                'nom_equipement' => $_POST['nom_equipement'],
                'groupe_sanguin' => $_POST['groupe_sanguin'] ?? '',
                'quantite' => $_POST['quantite'],
                'description' => $_POST['description'],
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

            $id = $_POST['id_equipement'];

            $this->model->supprimer($id);

            header("Location: ../Front/index.php?success=deleted");
            exit;
        }
    }
}

$controller = new EquipementUrgenceController();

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

