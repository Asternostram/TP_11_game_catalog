<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/nationalite.manager.php';

$nationaliteManager = new NationaliteManager($bdd);

echo '<pre>';
var_dump($nationaliteManager->findAll());
echo '</pre>';

echo '<pre>';
var_dump($nationaliteManager->findAllById());
echo '</pre>';

?>