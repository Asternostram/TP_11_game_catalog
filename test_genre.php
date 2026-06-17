<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/genre.manager.php';

$genreManager = new GenreManager($bdd);

echo '<pre>';
var_dump($genreManager->findByGame(12));
echo '</pre>';

echo '<pre>';
var_dump($genreManager->getAll());
echo '</pre>';

?>