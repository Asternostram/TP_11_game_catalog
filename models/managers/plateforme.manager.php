<?php

require_once ROOT_PATH . '/models/classes/plateforme.class.php';

class PlateformeManager {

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
        Récupère toutes les plateformes enregistrées en base.

        Cette méthode servira notamment au futur back-office :
        affichage de la liste complète des plateformes, formulaires d'ajout/modification
        de jeu, cases à cocher, listes déroulantes, etc.

        Contrairement à findByGame(), cette méthode ne filtre pas par jeu.
        Elle retourne simplement tous les objets Plateforme disponibles.
    */
    public function getAll(){
        $plateformes = [];

        $req = $this->bdd->prepare('
            SELECT
                id_plateforme AS idPlateforme,
                lib_plateforme AS libPlateforme
            FROM plateforme
            ORDER BY lib_plateforme ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $plateformes[] = new Plateforme($donnees);
        }

        return $plateformes;
    }

    /* ---------------------------------------------- */
    /* ----------- Méthode findByGame --------------- */
    /* ---------------------------------------------- */

    /*
        Récupère les plateformes associées à un jeu.

        La table plateforme ne contient pas directement id_game.
        Il faut donc passer par la table de liaison est_dispo_sur.

        Le marqueur nommé :idGame permet d'utiliser une requête préparée :
        on ne concatène pas directement l'id du jeu dans le SQL.
    */
    public function findByGame($idGame){
        $plateformes = [];

        $req = $this->bdd->prepare('
            SELECT
                p.id_plateforme AS idPlateforme,
                p.lib_plateforme AS libPlateforme
            FROM plateforme p

            INNER JOIN est_dispo_sur eds
                ON p.id_plateforme = eds.id_plateforme

            WHERE eds.id_game = :idGame

            ORDER BY p.lib_plateforme ASC
        ');

        $req->execute([
            'idGame' => $idGame
        ]);

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $plateformes[] = new Plateforme($donnees);
        }

        return $plateformes;
    }
}

?>