<?php

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/connexion.php';

$controller = isset($_GET['controller'])
    ? filter_var($_GET['controller'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)
    : 'home';

$action = isset($_GET['action'])
    ? filter_var($_GET['action'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)
    : 'index';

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

switch ($controller) {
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