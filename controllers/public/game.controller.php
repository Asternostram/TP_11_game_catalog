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
    case 'list':

        $catalogGames = $gameManager->getAllFull();

        require_once ROOT_PATH . '/views/public/game.view.php';
        break;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le catalogue.";
        break;
}

?>
