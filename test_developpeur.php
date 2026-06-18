<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/developpeur.manager.php';

    $developpeurManager = new DeveloppeurManager($bdd);

    echo '<pre>';
    var_dump($developpeurManager->getAll());
    echo '</pre>';

    echo '<pre>';
    var_dump($developpeurManager->getAllById());
    echo '</pre>';

?>