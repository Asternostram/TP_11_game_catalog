<?php

require_once ROOT_PATH . '/models/classes/game.class.php';

class GameManager {
    /*
        Manager des jeux.

        Il encapsule l'accès à la table game : les vues ne font pas de SQL.
        Il reçoit l'objet PDO $bdd, prépare les requêtes, récupère les résultats,
        puis retourne les données nécessaires au contrôleur.
    */
    private $bdd;

    public function setBdd(PDO $bdd){
        // Le typage PDO indique que $bdd doit obligatoirement être un objet PDO.
        // Cela sécurise le manager : il reçoit bien une connexion à la base,
        // qu'il pourra ensuite utiliser avec $this->bdd->prepare().
        $this->bdd = $bdd;
        // $bdd est le paramètre reçu ; $this->bdd est la propriété privée du manager courant.
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* ------------------------------------------- */
    /* ------------- Méthode getAll -------------- */
    /* ------------------------------------------- */

    /*
        Récupère tous les jeux sous forme d'objets Game.

        Cette méthode travaille uniquement avec la table game.
        Une ligne de la table devient donc un objet Game grâce à hydrate().
        Les alias SQL font correspondre les colonnes SQL aux setters PHP.
    */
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

        // $req est un PDOStatement : la requête est préparée, puis exécutée.
        $req->execute();

        // fetch(PDO::FETCH_ASSOC) récupère une ligne sous forme de tableau associatif.
        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            // Les crochets vides [] ajoutent le nouvel objet à la fin du tableau $games.
            $games[] = new Game($donnees);
        }

        return $games;
    }


    /* ------------------------------------------ */
    /* ----------- Méthode getAllById ----------- */
    /* ------------------------------------------ */

    /*
        Récupère tous les jeux dans un tableau indexé par idGame.

        Cette structure permet de retrouver rapidement un jeu à partir de son
        identifiant, notamment pour afficher le titre d'un jeu lié à un commentaire.
    */
    public function getAllById(){
        $gamesById = [];

        $games = $this->getAll();

        foreach ($games as $game) {
            $gamesById[$game->getIdGame()] = $game;
        }

        return $gamesById;
    }

    /* ------------------------------------------ */
    /* ------------ Méthode getById ------------- */
    /* ------------------------------------------ */

    /*
        Récupère un seul jeu sous forme d'objet Game.

        L'id sera fourni par l'URL dans le contrôleur.
        On utilise donc un marqueur nommé :idGame pour éviter de coller directement
        une valeur extérieure dans la requête SQL.
    */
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

        /*
            Le tableau donné à execute() associe le marqueur nommé :idGame
            à la vraie valeur PHP contenue dans $idGame.
            La requête reste préparée : la valeur n'est jamais concaténée au SQL.
        */
        $req->execute([
            'idGame' => $idGame
        ]);

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        // Si aucun jeu ne correspond à l'id demandé, fetch() renvoie false.
        if ($donnees === false) {
            return null;
        }

        return new Game($donnees);
    }
}

?>
