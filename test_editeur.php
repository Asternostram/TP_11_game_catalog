<?php

    require_once __DIR__ . '/config/config.php';
    require_once ROOT_PATH . '/config/connexion.php';
    require_once ROOT_PATH . '/models/managers/editeur.manager.php';

    $editeurManager = new EditeurManager($bdd);

    echo '<pre>';
    var_dump($editeurManager->findAll());
    echo '</pre>';

    echo '<pre>';
    var_dump($editeurManager->findAllById());
    echo '</pre>';

?>