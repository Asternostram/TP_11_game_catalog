<?php

require_once ROOT_PATH . '/models/classes/genre.class.php';

class GenreManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        // Le typage PDO indique que $bdd doit obligatoirement être un objet PDO.
        // Le manager reçoit donc bien une connexion à la base.
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------- */
    /* ------------ Méthode getAll ----------- */
    /* --------------------------------------- */

    /*
        Récupère tous les genres enregistrés en base.

        Cette méthode servira notamment au back-office :
        affichage de la liste complète des genres, formulaires d'ajout/modification
        de jeu, cases à cocher, listes déroulantes, etc.

        Contrairement à findByGame(), cette méthode ne filtre pas par jeu.
        Elle retourne simplement tous les objets Genre disponibles.
    */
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

    /* ---------------------------------------------- */
    /* ----------- Méthode findByGame --------------- */
    /* ---------------------------------------------- */

    /*
        Récupère les genres associés à un jeu.

        La table genre ne contient pas directement id_game.
        Il faut donc passer par la table de liaison est_de_genre.

        Le marqueur nommé :idGame permet d'utiliser une requête préparée :
        on ne concatène pas directement l'id du jeu dans le SQL.
    */
    public function findByGame($idGame){
        $genres = [];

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

        $req->execute([
            'idGame' => $idGame
        ]);

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $genres[] = new Genre($donnees);
        }

        return $genres;
    }
}

?>