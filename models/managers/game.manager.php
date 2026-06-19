<?php

require_once ROOT_PATH . '/models/classes/game.class.php';

class GameManager {
    /*
        Manager des jeux.

        Il encapsule l'accès à la table game : les vues ne font pas de SQL.
        Les relations du jeu sont gérées par les managers spécialisés.
    */
    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    public function getAll(){
        $games = [];

        $req = $this->bdd->prepare('
            SELECT
                id_game AS idGame,
                releaseDate,
                description,
                titre,
                id_editeur AS idEditeur,
                id_developpeur AS idDeveloppeur,
                image_path AS imagePath
            FROM game
            ORDER BY titre ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $games[] = new Game($donnees);
        }

        return $games;
    }

    public function getAllById(){
        $gamesById = [];

        foreach ($this->getAll() as $game) {
            $gamesById[$game->getIdGame()] = $game;
        }

        return $gamesById;
    }

    public function getById($idGame){
        $req = $this->bdd->prepare('
            SELECT
                id_game AS idGame,
                releaseDate,
                description,
                titre,
                id_editeur AS idEditeur,
                id_developpeur AS idDeveloppeur,
                image_path AS imagePath
            FROM game
            WHERE id_game = :idGame
        ');

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Game($donnees);
    }

    public function add(Game $game){
        $req = $this->bdd->prepare('
            INSERT INTO game (
                releaseDate,
                description,
                titre,
                id_editeur,
                id_developpeur,
                image_path
            )
            VALUES (
                :releaseDate,
                :description,
                :titre,
                :idEditeur,
                :idDeveloppeur,
                :imagePath
            )
        ');

        $req->bindValue(':releaseDate', $game->getReleaseDate(), PDO::PARAM_STR);
        $req->bindValue(':description', $game->getDescription(), PDO::PARAM_STR);
        $req->bindValue(':titre', $game->getTitre(), PDO::PARAM_STR);
        $req->bindValue(':idEditeur', $game->getIdEditeur(), PDO::PARAM_INT);
        $req->bindValue(':idDeveloppeur', $game->getIdDeveloppeur(), PDO::PARAM_INT);
        $req->bindValue(':imagePath', $game->getImagePath(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Game $game){
        $req = $this->bdd->prepare('
            UPDATE game
            SET
                releaseDate = :releaseDate,
                description = :description,
                titre = :titre,
                id_editeur = :idEditeur,
                id_developpeur = :idDeveloppeur,
                image_path = :imagePath
            WHERE id_game = :idGame
        ');

        $req->bindValue(':releaseDate', $game->getReleaseDate(), PDO::PARAM_STR);
        $req->bindValue(':description', $game->getDescription(), PDO::PARAM_STR);
        $req->bindValue(':titre', $game->getTitre(), PDO::PARAM_STR);
        $req->bindValue(':idEditeur', $game->getIdEditeur(), PDO::PARAM_INT);
        $req->bindValue(':idDeveloppeur', $game->getIdDeveloppeur(), PDO::PARAM_INT);
        $req->bindValue(':imagePath', $game->getImagePath(), PDO::PARAM_STR);
        $req->bindValue(':idGame', $game->getIdGame(), PDO::PARAM_INT);
        $req->execute();
    }

    public function delete($idGame){
        $req = $this->bdd->prepare('
            DELETE FROM game
            WHERE id_game = :idGame
        ');

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
