<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/game.manager.php';

    /*
        Fichier temporaire de test du manager.
        Il vérifie à la fois :
        - getAll(), qui hydrate des objets Game simples ;
        - getAllFull(), qui utilise des JOIN et retourne des objets GameCatalog.
    */
    $gameManager = new GameManager($bdd);

    echo '<pre>';
    var_dump($gameManager->getAll());
    echo '</pre>';

    echo '<pre>';
    var_dump($gameManager->getAllFull());
    echo '</pre>';

?>
