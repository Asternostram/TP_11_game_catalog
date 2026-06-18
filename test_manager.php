<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/game.manager.php';

    /*
        Fichier temporaire de test du manager.
        Il vérifie :
        - getAll(), qui hydrate des objets Game simples ;
        - getById(), qui récupère un seul objet Game avec une requête préparée.
    */
    $gameManager = new GameManager($bdd);

    echo '<pre>';
    var_dump($gameManager->getAll());
    echo '</pre>';

    echo '<pre>';
    var_dump($gameManager->getById(1));
    echo '</pre>';

?>
