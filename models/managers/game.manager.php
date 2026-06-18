<?php

    require_once ROOT_PATH . '/models/classes/game.class.php';
    require_once ROOT_PATH . '/models/classes/gameCatalog.class.php';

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
        /* ------------- Méthode getAll ------------- */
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

        /* ------------------------------------------ */
        /* ----------- Méthode getAllFull ----------- */
        /* ------------------------------------------ */

        /*
            Récupère les jeux avec les informations nécessaires au catalogue public.

            Cette méthode utilise des JOIN car l'affichage demande des données
            provenant de plusieurs tables : game, editeur, developpeur et nationalite.

            Le résultat est hydraté dans des objets GameCatalog.
            On évite ainsi de modifier Game avec des propriétés qui ne viennent pas
            directement de la table game, tout en évitant de manipuler dans la vue
            un tableau de tableaux difficile à lire.
        */
        public function getAllFull(){
            $catalogGames = [];

            /*
                Les alias SQL servent ici à préparer l'hydratation de GameCatalog.

                Exemple :
                - g.id_game devient idGame pour appeler setIdGame() ;
                - e.nom_editeur devient nomEditeur pour appeler setNomEditeur() ;
                - nd.pays devient paysDeveloppeur pour appeler setPaysDeveloppeur().

                Les alias de table g, e, d, ne et nd permettent aussi de distinguer
                clairement les tables utilisées, notamment nationalite qui est jointe
                deux fois : une fois pour l'éditeur et une fois pour le développeur.
            */
            $req = $this->bdd->prepare('
                SELECT
                    g.id_game AS idGame,
                    g.titre,
                    g.description,
                    g.releaseDate,
                    g.image_path AS imagePath,

                    e.id_editeur AS idEditeur,
                    e.nom_editeur AS nomEditeur,
                    ne.pays AS paysEditeur,

                    d.id_developpeur AS idDeveloppeur,
                    d.nom_developpeur AS nomDeveloppeur,
                    nd.pays AS paysDeveloppeur,

                    MIN(vp.prix) AS prixMin

                FROM game g

                INNER JOIN editeur e
                    ON g.id_editeur = e.id_editeur

                INNER JOIN nationalite ne
                    ON e.id_pays = ne.id_pays

                INNER JOIN developpeur d
                    ON g.id_developpeur = d.id_developpeur

                INNER JOIN nationalite nd
                    ON d.id_pays = nd.id_pays

                LEFT JOIN vendu_par vp
                    ON g.id_game = vp.id_game

                GROUP BY
                    g.id_game,
                    g.titre,
                    g.description,
                    g.releaseDate,
                    g.image_path,
                    e.id_editeur,
                    e.nom_editeur,
                    ne.pays,
                    d.id_developpeur,
                    d.nom_developpeur,
                    nd.pays

                ORDER BY g.titre ASC
            ');

            $req->execute();

            while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
                // Chaque ligne de jointure est transformée en objet dédié au catalogue.
                $catalogGames[] = new GameCatalog($donnees);
            }

            return $catalogGames;
        }

        /* ------------------------------------------ */
        /* ----------- Méthode getOneFull ----------- */
        /* ------------------------------------------ */

        /*
            Récupère les informations principales d'un seul jeu pour la page détail.

            L'id sera fourni par l'URL dans le contrôleur.
            On utilise donc un marqueur nommé :idGame pour éviter de coller directement
            une valeur extérieure dans la requête SQL.
        */
        public function getOneFull($idGame){
            $req = $this->bdd->prepare('
                SELECT
                    g.id_game AS idGame,
                    g.titre AS titre,
                    g.description AS description,
                    g.releaseDate AS releaseDate,
                    g.image_path AS imagePath,

                    e.id_editeur AS idEditeur,
                    e.nom_editeur AS nomEditeur,
                    ne.pays AS paysEditeur,

                    d.id_developpeur AS idDeveloppeur,
                    d.nom_developpeur AS nomDeveloppeur,
                    nd.pays AS paysDeveloppeur

                FROM game g

                INNER JOIN editeur e
                    ON g.id_editeur = e.id_editeur

                INNER JOIN nationalite ne
                    ON e.id_pays = ne.id_pays

                INNER JOIN developpeur d
                    ON g.id_developpeur = d.id_developpeur

                INNER JOIN nationalite nd
                    ON d.id_pays = nd.id_pays

                WHERE g.id_game = :idGame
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

            return new GameCatalog($donnees);
        }
    }

?>
