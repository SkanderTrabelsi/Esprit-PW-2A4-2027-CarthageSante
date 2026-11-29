
<?php

$page = $_GET['page'] ?? 'alertes';

$pages = [
    'alertes' => 'view/AlerteUrgence/index.php',
    'ajouter_alerte' => 'view/AlerteUrgence/ajouter.php',
    'modifier_alerte' => 'view/AlerteUrgence/modifier.php',
    'details_alerte' => 'view/AlerteUrgence/details.php',

    'equipements' => 'view/EquipementUrgence/index.php',
    'ajouter_equipement' => 'view/EquipementUrgence/ajouter.php',
    'modifier_equipement' => 'view/EquipementUrgence/modifier.php',
    'details_equipement' => 'view/EquipementUrgence/details.php'
];

if ($page === 'supprimer_alerte' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

    $controller = new AlerteUrgenceController();
    $controller->supprimer((int)($_POST['id'] ?? 0));

    header('Location: index.php?page=alertes');
    exit;
}

if ($page === 'supprimer_equipement' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'Controllers/EquipementUrgence/Back/EquipementUrgenceController.php';

    $controller = new EquipementUrgenceController();
    $controller->supprimer((int)($_POST['id'] ?? 0));

    header('Location: index.php?page=equipements');
    exit;
}

if (isset($pages[$page])) {
    require $pages[$page];
} else {
    http_response_code(404);
    echo "Page introuvable.";
}
