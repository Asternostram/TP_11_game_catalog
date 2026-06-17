<?php

require_once ROOT_PATH . '/models/classes/theme.class.php';

class ThemeManager {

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
        Récupère tous les thèmes enregistrés en base.

        Cette méthode servira notamment au futur back-office :
        affichage de la liste complète des thèmes, formulaires d'ajout/modification
        de jeu, cases à cocher, listes déroulantes, etc.

        Contrairement à findByGame(), cette méthode ne filtre pas par jeu.
        Elle retourne simplement tous les objets Theme disponibles.
    */
    public function getAll(){
        $themes = [];

        $req = $this->bdd->prepare('
            SELECT
                id_theme AS idTheme,
                lib_theme AS libTheme
            FROM theme
            ORDER BY lib_theme ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $themes[] = new Theme($donnees);
        }

        return $themes;
    }

    /* ---------------------------------------------- */
    /* ----------- Méthode findByGame --------------- */
    /* ---------------------------------------------- */

    /*
        Récupère les thèmes associés à un jeu.

        La table theme ne contient pas directement id_game.
        Il faut donc passer par la table de liaison est_de_theme.

        Le marqueur nommé :idGame permet d'utiliser une requête préparée :
        on ne concatène pas directement l'id du jeu dans le SQL.
    */
    public function findByGame($idGame){
        $themes = [];

        $req = $this->bdd->prepare('
            SELECT
                t.id_theme AS idTheme,
                t.lib_theme AS libTheme
            FROM theme t

            INNER JOIN est_de_theme et
                ON t.id_theme = et.id_theme

            WHERE et.id_game = :idGame

            ORDER BY t.lib_theme ASC
        ');

        $req->execute([
            'idGame' => $idGame
        ]);

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $themes[] = new Theme($donnees);
        }

        return $themes;
    }
}

?>