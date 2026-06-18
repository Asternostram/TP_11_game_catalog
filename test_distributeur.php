<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/distributeur.manager.php';

$distributeurManager = new DistributeurManager($bdd);

echo '<pre>';
var_dump($distributeurManager->getAll());
echo '</pre>';

echo '<pre>';
var_dump($distributeurManager->getAllById());
echo '</pre>';

?>