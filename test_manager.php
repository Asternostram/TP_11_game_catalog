<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/game.manager.php';

    /*
        Fichier temporaire de test du manager.
        Il vérifie que la connexion PDO, GameManager::findAll() et l'hydratation fonctionnent ensemble.
    */
    $gameManager = new GameManager($bdd);

    echo '<pre>';
    var_dump($gameManager->findAll());
    echo '</pre>';

?>
