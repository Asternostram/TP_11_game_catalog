<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/venduPar.manager.php';

$venduParManager = new VenduParManager($bdd);

echo '<pre>';
var_dump($venduParManager->findByGame(12));
echo '</pre>';

echo '<pre>';
var_dump($venduParManager->getAll());
echo '</pre>';

?>