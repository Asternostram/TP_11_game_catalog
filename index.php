<?php
    // On démarre ou on récupère la session PHP.
    // Elle servira plus tard pour savoir si un utilisateur est connecté
    // et s'il possède les droits admin.
    session_start();

    // Premier require_once particulier :
    // ROOT_PATH n'existe pas encore, donc on utilise __DIR__ uniquement ici.
    // __DIR__ représente le dossier dans lequel se trouve index.php,
    // c'est-à-dire la racine du projet.
    require_once __DIR__ . '/config/config.php';

    // Maintenant que config.php est chargé, ROOT_PATH existe.
    // On l'utilise donc pour charger la connexion à la base de données.
    require_once ROOT_PATH . '/config/connexion.php';

    // Le routeur récupère le contrôleur demandé dans l'URL.
    // Exemple : index.php?controller=game&action=list
    // Ici, $_GET['controller'] vaudra "game".
    // Si aucun controller n'est fourni, on choisit "home" par défaut.
    $router = $_GET['controller'] ?? 'home';

    // On récupère l'action demandée dans l'URL.
    // Exemple : index.php?controller=game&action=list
    // Ici, $_GET['action'] vaudra "list".
    // Si aucune action n'est fournie, on choisit "index" par défaut.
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
        // On affiche le menu commun du site.
        require_once ROOT_PATH . '/views/templates/menu.php';

        // Le switch joue le rôle de table de routage.
        // Il décide quel fichier charger selon la valeur de $router.
        switch ($router) {

            case 'home':
                require_once ROOT_PATH . '/views/home.php';
                break;

            /*
                Les autres routes seront ajoutées progressivement.
                Exemple plus tard :
                case 'game':
                    require_once ROOT_PATH . '/controllers/front/game.controller.php';
                    break;
            */

            case 'game':
                require_once ROOT_PATH . '/controllers/public/game.controller.php';
                break;

            default:
                http_response_code(404);
                echo "Erreur 404 : Page introuvable";
                break;
        }
    ?>

</body>
</html>