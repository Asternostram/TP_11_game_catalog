<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/nationalite.manager.php';

$nationaliteManager = new NationaliteManager($bdd);

echo '<pre>';
var_dump($nationaliteManager->getAll());
echo '</pre>';

echo '<pre>';
var_dump($nationaliteManager->getAllById());
echo '</pre>';

?>