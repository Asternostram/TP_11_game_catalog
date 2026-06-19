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

    public function getMinPricesByGameId(){
        $pricesByGameId = [];

        /*
            Le catalogue public affiche seulement le prix minimum par jeu.
            MIN() évite de charger tous les prix pour refaire ce calcul en PHP.
        */
        $req = $this->bdd->prepare('
            SELECT
                id_game AS idGame,
                MIN(prix) AS prixMin
            FROM vendu_par
            GROUP BY id_game
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $pricesByGameId[$donnees['idGame']] = (float) $donnees['prixMin'];
        }

        return $pricesByGameId;
    }

    public function findByGame($idGame){
        $ventes = [];

        /*
            VenduPar contient une relation porteuse de donnée : le prix.
            On retourne donc des objets VenduPar afin de conserver à la fois
            le distributeur, le jeu et le montant associé.
        */
        $req = $this->bdd->prepare('
            SELECT
                id_distributeur AS idDistributeur,
                id_game AS idGame,
                prix
            FROM vendu_par
            WHERE id_game = :idGame
            ORDER BY prix ASC
        ');

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $ventes[] = new VenduPar($donnees);
        }

        return $ventes;
    }

    public function syncGamePrices($idGame, array $pricesByDistributeurId){
        /*
            Synchronisation complète des prix d'un jeu.

            Chaque clé du tableau correspond à un distributeur, et chaque valeur
            correspond au prix saisi. Comme pour les autres relations du jeu,
            on remplace l'ancien état par celui envoyé par le formulaire.
        */
        $deleteReq = $this->bdd->prepare('
            DELETE FROM vendu_par
            WHERE id_game = :idGame
        ');

        $deleteReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $deleteReq->execute();

        $insertReq = $this->bdd->prepare('
            INSERT INTO vendu_par (id_distributeur, id_game, prix)
            VALUES (:idDistributeur, :idGame, :prix)
        ');

        foreach ($pricesByDistributeurId as $idDistributeur => $prix) {
            $insertReq->bindValue(':idDistributeur', $idDistributeur, PDO::PARAM_INT);
            $insertReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
            $insertReq->bindValue(':prix', $prix);
            $insertReq->execute();
        }
    }
}

?>
