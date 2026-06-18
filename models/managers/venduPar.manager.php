<?php

require_once ROOT_PATH . '/models/classes/venduPar.class.php';

class VenduParManager {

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

    /*
        Récupère toutes les lignes de la table vendu_par.

        Cette méthode servira surtout au futur back-office, car vendu_par
        représente les prix d'un jeu selon ses distributeurs.
    */
    public function getAll(){
        $ventes = [];

        $req = $this->bdd->prepare('
            SELECT
                id_distributeur AS idDistributeur,
                id_game AS idGame,
                prix
            FROM vendu_par
            ORDER BY id_game ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $ventes[] = new VenduPar($donnees);
        }

        return $ventes;
    }

    /* --------------------------------------------------- */
    /* ----------- Méthode getMinPricesByGameId ---------- */
    /* --------------------------------------------------- */

    /*
        Récupère le prix minimum de chaque jeu.

        Cette méthode sert au catalogue : les cards doivent rester synthétiques,
        donc on affiche seulement le prix le plus bas trouvé pour chaque jeu.

        Le tableau retourné est indexé par idGame :
        $prixMinByGameId[12] donne directement le prix minimum du jeu 12.
    */
    public function getMinPricesByGameId(){
        $prixMinByGameId = [];

        $req = $this->bdd->prepare('
            SELECT
                id_game AS idGame,
                MIN(prix) AS prixMin
            FROM vendu_par
            GROUP BY id_game
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $prixMinByGameId[$donnees['idGame']] = (float) $donnees['prixMin'];
        }

        return $prixMinByGameId;
    }

    /* ---------------------------------------------- */
    /* ----------- Méthode findByGame --------------- */
    /* ---------------------------------------------- */

    /*
        Récupère les prix associés à un jeu.

        La table vendu_par relie un jeu à un distributeur.
        Elle contient aussi le prix, qui dépend donc du couple jeu/distributeur.

        Le marqueur nommé :idGame permet d'utiliser une requête préparée :
        l'id du jeu n'est jamais collé directement dans la chaîne SQL.
    */
    public function findByGame($idGame){
        $ventes = [];

        $req = $this->bdd->prepare('
            SELECT
                id_distributeur AS idDistributeur,
                id_game AS idGame,
                prix
            FROM vendu_par
            WHERE id_game = :idGame
            ORDER BY prix ASC
        ');

        $req->execute([
            'idGame' => $idGame
        ]);

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $ventes[] = new VenduPar($donnees);
        }

        return $ventes;
    }
}

?>
