<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/theme.manager.php';

$themeManager = new ThemeManager($bdd);

echo '<pre>';
var_dump($themeManager->findByGame(12));
echo '</pre>';

echo '<pre>';
var_dump($themeManager->getAll());
echo '</pre>';

?>