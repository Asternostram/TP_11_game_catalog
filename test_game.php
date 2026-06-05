<?php

require_once 'models/classes/game.class.php';

$donnees = [
    'idGame' => 1,
    'titre' => 'Zelda',
    'description' => 'Jeu d’aventure',
    'releaseDate' => '2017-03-03',
    'idEditeur' => 1,
    'idDeveloppeur' => 1
];

$donnees2 = [
    'idGame' => "2",
    'titre' => '     ',
    'description' => 'Jeu d’aventure',
    'releaseDate' => '2024-99-99',
    'idEditeur' => -3,
    'idDeveloppeur' => 1
];

$listeDonnees = [
    [
        'idGame' => 1,
        'titre' => 'Zelda',
        'description' => 'Jeu d’aventure',
        'releaseDate' => '2017-03-03',
        'idEditeur' => 1,
        'idDeveloppeur' => 1
    ],
    [
        'idGame' => 2,
        'titre' => 'Mario Kart',
        'description' => 'Jeu de course',
        'releaseDate' => '2014-05-30',
        'idEditeur' => 1,
        'idDeveloppeur' => 1
    ]
];

$game = new Game($donnees);
$game2 = new Game($donnees2);

echo $game;

var_dump($game);

echo $game2;

var_dump($game2);

foreach ($listeDonnees as $ligne) {
    $newGame = new Game($ligne);
    $games [] = $game;
    echo $newGame;
}

var_dump($games);

?>