<?php
    require_once ROOT_PATH . '/models/classes/game.class.php';

    class GameManager {
        
        // On conserve la connexion issue de l'objet PDO $bdd dans une propriété privée de la classe manager.
        // Le manager utilisera cette connexion pour exécuter des requêtes SQL préparées sur la table game.
        // Ses méthodes pourront ensuite transformer les résultats SQL en objets Game.
        // Ainsi, le manager encapsule la logique d'accès aux données.
        
        private $bdd;
        public function setBdd(PDO $bdd){ //PDO est un typage de paramètre ici.
            // Autrement dit : on force un PDO en paramètre.
            // Rappel : Ici, $bdd est le paramètre reçu par la méthode.
            // propriété de l’objet = paramètre reçu
            $this->bdd = $bdd;
        }

        public function __construct(PDO $bdd){ // Typage PDO dans le construct.
        // Gain de cohérence avec setBdd.
            $this->setBdd($bdd);
        }
        /* --------------------------------------- */
        /* ----------- Méthode findAll ----------- */
        /* --------------------------------------- */

        // Récupérer tous les jeux de la table game.
        // Transformer chaque ligne SQL en objet Game.
        // Retourner un tableau d’objets Game.

        public function findAll(){
            $games = [];

            $req = $this->bdd->prepare('
                SELECT id_game AS idGame, releaseDate, description, titre, id_editeur AS idEditeur, id_developpeur AS idDeveloppeur, image_path AS imagePath FROM `game`
                ');
            // req contient alors un PDOStatement.
            // la requete est préparée, mais pas executée.
            $req->execute();

            while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
                // Rappel : on ajoute les crochets pour ajouter le nouvel objet à la suite du tableau.
                // Sans cela, on écraserait tout le tableau à chaque ajout.
                $games[] = new Game($donnees);
            }

            return $games;
        }

    }

?>