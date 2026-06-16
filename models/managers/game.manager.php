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

        /*
            Récupère tous les jeux sous forme d'objets Game.

            Cette méthode reste utile pour tester l'hydratation simple :
            une ligne de la table game devient un objet Game.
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

        /*
            Récupère les jeux avec leurs informations lisibles pour le catalogue.

            Cette méthode se rapproche du modèle fourni : elle utilise des JOIN pour réunir
            les données utiles à l'affichage dans une seule requête SQL.
            Le résultat n'est pas hydraté en objet Game, car il ne représente plus seulement
            une ligne de la table game : il contient aussi des données d'éditeur,
            de développeur et de nationalité.
        */
        public function getAllFull(){
            $games = [];

            $req = $this->bdd->prepare('
                SELECT
                    g.id_game AS game_id,
                    g.titre AS game_titre,
                    g.description AS game_description,
                    g.releaseDate AS game_releaseDate,
                    g.image_path AS game_imagePath,

                    e.id_editeur AS editeur_id,
                    e.nom_editeur AS editeur_nom,
                    ne.pays AS editeur_pays,

                    d.id_developpeur AS developpeur_id,
                    d.nom_developpeur AS developpeur_nom,
                    nd.pays AS developpeur_pays

                FROM game g

                INNER JOIN editeur e
                    ON g.id_editeur = e.id_editeur

                INNER JOIN nationalite ne
                    ON e.id_pays = ne.id_pays

                INNER JOIN developpeur d
                    ON g.id_developpeur = d.id_developpeur

                INNER JOIN nationalite nd
                    ON d.id_pays = nd.id_pays

                ORDER BY g.titre ASC
            ');

            $req->execute();

            while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
                /*
                    On reconstruit un tableau plus lisible pour la vue.
                    Les données liées sont regroupées dans un tableau de tableaux.
                */
                $games[] = [
                    'id' => $donnees['game_id'],
                    'titre' => $donnees['game_titre'],
                    'description' => $donnees['game_description'],
                    'releaseDate' => $donnees['game_releaseDate'],
                    'imagePath' => $donnees['game_imagePath'],
                    'editeur' => [
                        'id' => $donnees['editeur_id'],
                        'nom' => $donnees['editeur_nom'],
                        'pays' => $donnees['editeur_pays']
                    ],
                    'developpeur' => [
                        'id' => $donnees['developpeur_id'],
                        'nom' => $donnees['developpeur_nom'],
                        'pays' => $donnees['developpeur_pays']
                    ]
                ];
            }

            return $games;
        }
    }

?>
