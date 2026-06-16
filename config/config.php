<?php

    /*
        Constantes globales du projet.

        BASE_URL sert côté navigateur : liens HTML, CSS, JS, images.
        ROOT_PATH sert côté serveur : chemins fiables pour les require_once.
    */
    define('BASE_URL', 'http://localhost/TP_11_game_catalog/');

    // __DIR__ vaut ici le dossier config ; dirname(__DIR__) remonte à la racine du projet.
    define('ROOT_PATH', dirname(__DIR__));

?>
