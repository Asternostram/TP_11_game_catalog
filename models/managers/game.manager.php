<?php

    require_once ROOT_PATH . '/models/classes/game.class.php';

    class GameManager {
        /*
            Manager des jeux.

            Il encapsule l'accès à la table game : les vues ne font pas de SQL.
            Il reçoit l'objet PDO $bdd, prépare les requêtes, récupère les résultats,
            puis transforme chaque ligne SQL en objet Game.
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

        /*
            Récupère tous les jeux.

            Retour : tableau d'objets Game.
            Les alias SQL sont nécessaires pour que hydrate() appelle les bons setters.
        */
        public function findAll(){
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
                FROM `game`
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
    }

?>
