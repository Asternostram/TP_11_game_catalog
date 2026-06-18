<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/plateforme.manager.php';

$plateformeManager = new PlateformeManager($bdd);

echo '<pre>';
var_dump($plateformeManager->findByGame(12));
echo '</pre>';

echo '<pre>';
var_dump($plateformeManager->getAll());
echo '</pre>';

?>