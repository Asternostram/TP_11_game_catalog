<?php

    /* ========================================================================
    BASE_URL : Constante utilisée côté navigateur pour construire les liens HTML.
    Exemple : href="<?= BASE_URL ?>index.php?controller=game&action=list"
    ======================================================================== */
    define('BASE_URL', 'http://localhost/TP_11_game_catalog/');

    // ROOT_PATH : Constante utilisée côté serveur pour inclure proprement des fichiers PHP.
    // __DIR__ correspond au dossier actuel, donc ici le dossier config.
    // dirname(__DIR__) remonte d'un niveau et pointe vers la racine du projet.
    define('ROOT_PATH', dirname(__DIR__));

?>