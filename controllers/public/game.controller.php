<?php

require_once ROOT_PATH . '/models/managers/game.manager.php';

/*
    Contrôleur public des jeux.

    Son rôle n'est pas d'exécuter directement du SQL, ni d'afficher du HTML.
    Il appelle le manager adapté, récupère les données nécessaires,
    puis charge la vue correspondant à l'action demandée.
*/

$gameManager = new GameManager($bdd);

switch ($action) {
    case 'index':
    case 'list':
        /*
            Le catalogue utilise une méthode avec JOIN.
            Elle retourne des objets GameCatalog, pensés pour l'affichage public.
            Cela permet d'avoir une vue plus lisible sans ajouter dans Game
            des propriétés qui viennent d'autres tables.
        */
        $catalogGames = $gameManager->getAllFull();

        require_once ROOT_PATH . '/views/public/game.view.php';
        break;

    case 'show':
        /*
            L'id du jeu vient de l'URL.
            On vérifie donc qu'il existe et qu'il contient uniquement des chiffres
            avant de le convertir en entier.

            ctype_digit() vérifie qu'une chaîne ne contient que des chiffres.
            Cela évite d'accepter une valeur du type "1abc" ou "test".
        */
        if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de jeu invalide.";
            break;
        }

        $idGame = (int) $_GET['id'];

        /*
            getOneFull() utilise une requête préparée avec un marqueur nommé.
            L'id n'est donc pas concaténé directement dans le SQL.
        */
        $catalogGame = $gameManager->getOneFull($idGame);

        if ($catalogGame === null) {
            http_response_code(404);
            echo "Erreur 404 : jeu introuvable.";
            break;
        }

        require_once ROOT_PATH . '/views/public/game-detail.view.php';
        break;


    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le catalogue.";
        break;
}

?>
