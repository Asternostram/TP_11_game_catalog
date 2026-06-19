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

    /* -------------------------------------- */
    /* ----------- Méthode getById ---------- */
    /* -------------------------------------- */

    /*
        Récupère un genre à partir de son identifiant.

        Cette méthode sera utilisée pour afficher le formulaire de modification.
        Si aucun genre ne correspond à l'id demandé, la méthode retourne null.
    */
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

    /* ------------------------------------ */
    /* ----------- Méthode add ------------ */
    /* ------------------------------------ */

    /*
        Ajoute un genre en base.

        Le contrôleur construit d'abord un objet Genre avec les données validées.
        Le manager reçoit ensuite cet objet et insère ses valeurs dans la table genre.
    */
    public function add(Genre $genre){
        $req = $this->bdd->prepare('
            INSERT INTO genre (
                lib_genre
            )
            VALUES (
                :libGenre
            )
        ');

        $req->bindValue(':libGenre', $genre->getLibGenre(), PDO::PARAM_STR);

        $req->execute();

        return $this->bdd->lastInsertId();
    }

    /* --------------------------------------- */
    /* ----------- Méthode update ------------ */
    /* --------------------------------------- */

    /*
        Modifie un genre existant.

        L'id du genre permet d'identifier la ligne à modifier.
        Le libellé est fourni par l'objet Genre reçu en paramètre.
    */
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

    /* --------------------------------------- */
    /* ----------- Méthode delete ------------ */
    /* --------------------------------------- */

    /*
        Supprime un genre à partir de son identifiant.

        Attention : si ce genre est encore lié à des jeux dans est_de_genre,
        la base peut refuser la suppression à cause des contraintes de clés étrangères.
        Cette situation devra être gérée plus finement plus tard.
    */
    public function delete($idGenre){
        $req = $this->bdd->prepare('
            DELETE FROM genre
            WHERE id_genre = :idGenre
        ');

        $req->bindValue(':idGenre', $idGenre, PDO::PARAM_INT);

        $req->execute();
    }
}

?>