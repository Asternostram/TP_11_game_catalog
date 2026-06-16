<?php

require_once ROOT_PATH . '/models/managers/game.manager.php';

$gameManager = new GameManager($bdd);

switch ($action) {
    case 'list':
    default:
        $games = $gameManager->findAll();
        require_once ROOT_PATH . '/views/public/game.view.php';
        break;
}

?>