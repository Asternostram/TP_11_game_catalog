<?php

require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/config/connexion.php';
require_once ROOT_PATH . '/models/managers/user.manager.php';

$userManager = new UserManager($bdd);

echo '<pre>';
var_dump($userManager->getAll());
echo '</pre>';

echo '<pre>';
var_dump($userManager->findByMail('admin@gamecatalog.local'));
echo '</pre>';

?>