<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/game.manager.php';

    $gameManager = new GameManager($bdd);
    
    echo '<pre>';
    var_dump($gameManager->findAll());
    echo '</pre>';


?>
