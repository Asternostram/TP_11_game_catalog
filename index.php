<?php
    /*
        Point d'entrée unique du projet.

        index.php joue le rôle de routeur principal :
        - il charge la configuration et la connexion ;
        - il lit le controller et l'action demandés dans l'URL ;
        - il délègue ensuite au bon fichier.
    */
    session_start();

    // ROOT_PATH n'existe pas encore : __DIR__ est donc utilisé uniquement pour charger config.php.
    require_once __DIR__ . '/config/config.php';

    // Une fois config.php chargé, ROOT_PATH peut être utilisé pour les inclusions serveur.
    require_once ROOT_PATH . '/config/connexion.php';

    // Si aucun controller/action n'est fourni dans l'URL, on affiche l'accueil par défaut.
    $router = $_GET['controller'] ?? 'home';
    $action = $_GET['action'] ?? 'index';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Catalog</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/style/style.css">
</head>
<body>

    <?php
        require_once ROOT_PATH . '/views/templates/menu.php';
        require_once ROOT_PATH . '/views/templates/flash.view.php';

        /*
            Table de routage principale.
            On utilise un switch afin de garder une liste blanche
            des controllers autorisés.
        */
        switch ($router) {
            case 'home':
                require_once ROOT_PATH . '/views/home.php';
                break;

            case 'game':
                require_once ROOT_PATH . '/controllers/public/game.controller.php';
                break;

            case 'auth':
                require_once ROOT_PATH . '/controllers/public/auth.controller.php';
                break;

            case 'admin':
                require_once ROOT_PATH . '/controllers/admin/admin.controller.php';
                break;

            case 'commentaire':
                require_once ROOT_PATH . '/controllers/public/commentaire.controller.php';
                break;

            default:
                http_response_code(404);
                echo "Erreur 404 : Page introuvable";
                break;
        }
    ?>

    <script src="<?= BASE_URL ?>assets/script/flash.js"></script>
    <script src="<?= BASE_URL ?>assets/script/delete-confirm.js"></script>
    <script src="<?= BASE_URL ?>assets/script/admin-relations.js"></script>
</body>
</html>
