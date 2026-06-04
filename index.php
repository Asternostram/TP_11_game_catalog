<?php

session_start();

/*
Exceptionnellement, on utilise __DIR__ pour charger config.php depuis index.php,
car ROOT_PATH n’existe pas encore à cet instant.
*/
require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';

    $router = $_GET['controller'] ?? 'home';

    $action = $_GET['action'] ?? 'index';
/* Rappel, cela équivaut à :

if (isset($_GET['controller'])) {
    $router = $_GET['controller'];
} else {
    $router = 'home';
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
} else {
    $action = 'index';
}

Cela signifie que par défaut, on se dirige vers http://localhost/TP_11_game_catalog/index.php?controller=home&action=index
*/

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue de jeux</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/style/style.css">
</head>
<body>

<?php
require_once ROOT_PATH . '/views/templates/menu.php';

switch ($router) {
    case 'home':
        require_once ROOT_PATH . '/controllers/public/home.controller.php';
        break;

    default:
        http_response_code(404);
        echo '<h1>Erreur 404</h1>';
        echo '<p>La page demandée est introuvable.</p>';
        break;
}
?>

</body>
</html>