<?php

    require_once 'models/classes/game.class.php';

    /*
        Fichier temporaire de test de la classe Game.
        Il ne fait pas partie du parcours utilisateur final.
    */
    $donnees = [
        'idGame' => 1,
        'titre' => 'Zelda',
        'description' => 'Jeu d’aventure',
        'releaseDate' => '2017-03-03',
        'idEditeur' => 1,
        'idDeveloppeur' => 1,
        'imagePath' => 'assets/img/games/default-cover.png'
    ];

    // Données volontairement invalides pour vérifier que les setters filtrent correctement.
    $donnees2 = [
        'idGame' => '2',
        'titre' => '     ',
        'description' => 'Jeu d’aventure',
        'releaseDate' => '2024-99-99',
        'idEditeur' => -3,
        'idDeveloppeur' => 1,
        'imagePath' => 'assets/img/games/default-cover.png'
    ];

    $listeDonnees = [
        [
            'idGame' => 1,
            'titre' => 'Zelda',
            'description' => 'Jeu d’aventure',
            'releaseDate' => '2017-03-03',
            'idEditeur' => 1,
            'idDeveloppeur' => 1,
            'imagePath' => 'assets/img/games/default-cover.png'
        ],
        [
            'idGame' => 2,
            'titre' => 'Mario Kart',
            'description' => 'Jeu de course',
            'releaseDate' => '2014-05-30',
            'idEditeur' => 1,
            'idDeveloppeur' => 1,
            'imagePath' => 'assets/img/games/default-cover.png'
        ]
    ];

    $game = new Game($donnees);
    $game2 = new Game($donnees2);

    echo $game;
    var_dump($game);

    echo $game2;
    var_dump($game2);

    $games = [];

    foreach ($listeDonnees as $ligne) {
        $newGame = new Game($ligne);
        $games[] = $newGame;
        echo $newGame;
    }

    var_dump($games);

?>
