<?php

require_once ROOT_PATH . '/models/classes/genre.class.php';

class GenreManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------- */
    /* ------------ Méthode getAll ----------- */
    /* --------------------------------------- */

    public function getAll(){
        $genres = [];

        $req = $this->bdd->prepare('
            SELECT
                id_genre AS idGenre,
                lib_genre AS libGenre
            FROM genre
            ORDER BY lib_genre ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $genres[] = new Genre($donnees);
        }

        return $genres;
    }

    public function getById($idGenre){
        $req = $this->bdd->prepare('
            SELECT
                id_genre AS idGenre,
                lib_genre AS libGenre
            FROM genre
            WHERE id_genre = :idGenre
        ');

        $req->bindValue(':idGenre', $idGenre, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Genre($donnees);
    }

    public function add(Genre $genre){
        $req = $this->bdd->prepare('
            INSERT INTO genre (lib_genre)
            VALUES (:libGenre)
        ');

        $req->bindValue(':libGenre', $genre->getLibGenre(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Genre $genre){
        $req = $this->bdd->prepare('
            UPDATE genre
            SET lib_genre = :libGenre
            WHERE id_genre = :idGenre
        ');

        $req->bindValue(':libGenre', $genre->getLibGenre(), PDO::PARAM_STR);
        $req->bindValue(':idGenre', $genre->getIdGenre(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByGenre($idGenre){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM est_de_genre
            WHERE id_genre = :idGenre
        ');

        $req->bindValue(':idGenre', $idGenre, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idGenre){
        $req = $this->bdd->prepare('
            DELETE FROM genre
            WHERE id_genre = :idGenre
        ');

        $req->bindValue(':idGenre', $idGenre, PDO::PARAM_INT);
        $req->execute();
    }

    public function findByGame($idGame){
        $genres = [];

        /*
            La relation entre un jeu et ses genres passe par est_de_genre.
            La jointure permet de retourner des objets Genre complets plutôt
            que de laisser le contrôleur manipuler directement la table de liaison.
        */
        $req = $this->bdd->prepare('
            SELECT
                g.id_genre AS idGenre,
                g.lib_genre AS libGenre
            FROM genre g
            INNER JOIN est_de_genre eg
                ON g.id_genre = eg.id_genre
            WHERE eg.id_game = :idGame
            ORDER BY g.lib_genre ASC
        ');

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $genres[] = new Genre($donnees);
        }

        return $genres;
    }

    public function syncGameGenres($idGame, array $genreIds){
        /*
            Synchronisation complète des genres d'un jeu.

            On supprime d'abord les anciennes liaisons, puis on insère la liste
            validée par le contrôleur. Cette méthode évite de comparer une par
            une les anciennes et nouvelles sélections du formulaire.
        */
        $deleteReq = $this->bdd->prepare('
            DELETE FROM est_de_genre
            WHERE id_game = :idGame
        ');

        $deleteReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $deleteReq->execute();

        $insertReq = $this->bdd->prepare('
            INSERT INTO est_de_genre (id_game, id_genre)
            VALUES (:idGame, :idGenre)
        ');

        foreach ($genreIds as $idGenre) {
            $insertReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
            $insertReq->bindValue(':idGenre', $idGenre, PDO::PARAM_INT);
            $insertReq->execute();
        }
    }
}

?>
