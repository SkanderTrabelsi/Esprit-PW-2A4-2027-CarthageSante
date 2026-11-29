
<?php

$page = $_GET['page'] ?? 'alertes';

$pages = [
    'alertes' => __DIR__ . '/AlerteUrgence/index.php',
    'ajouter_alerte' => __DIR__ . '/AlerteUrgence/ajouter.php',
    'modifier_alerte' => __DIR__ . '/AlerteUrgence/modifier.php',
    'details_alerte' => __DIR__ . '/AlerteUrgence/details.php',

    'equipements' => __DIR__ . '/EquipementUrgence/index.php',
    'ajouter_equipement' => __DIR__ . '/EquipementUrgence/ajouter.php',
    'modifier_equipement' => __DIR__ . '/EquipementUrgence/modifier.php',
    'details_equipement' => __DIR__ . '/EquipementUrgence/details.php'
];

if ($page === 'supprimer_alerte' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once __DIR__ . '/../Controllers/AlerteUrgence/Back/AlerteUrgenceController.php';

    $controller = new AlerteUrgenceController();
    $controller->supprimer((int)($_POST['id'] ?? 0));

    header('Location: index.php?page=alertes');
    exit;
}

if ($page === 'supprimer_equipement' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once __DIR__ . '/../Controllers/EquipementUrgence/Back/EquipementUrgenceController.php';

    $controller = new EquipementUrgenceController();
    $controller->supprimer((int)($_POST['id'] ?? 0));

    header('Location: index.php?page=equipements');
    exit;
}

if (isset($pages[$page]) && file_exists($pages[$page])) {

    require $pages[$page];

} else {

    http_response_code(404);
    echo "Page introuvable.";
}
