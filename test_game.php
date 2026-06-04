<?php

require_once 'models/classes/game.class.php';

$donnees = [
    'idGame' => 1,
    'titre' => 'Zelda',
    'description' => 'Jeu d’aventure en monde ouvert'
];

$game = new Game($donnees);

echo $game;

echo $game->getTitre();

echo $game->getDescription();

?>