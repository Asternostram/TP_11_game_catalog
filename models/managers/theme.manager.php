<?php

require_once ROOT_PATH . '/models/classes/theme.class.php';

class ThemeManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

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

    public function getById($idTheme){
        $req = $this->bdd->prepare('
            SELECT
                id_theme AS idTheme,
                lib_theme AS libTheme
            FROM theme
            WHERE id_theme = :idTheme
        ');

        $req->bindValue(':idTheme', $idTheme, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Theme($donnees);
    }

    public function add(Theme $theme){
        $req = $this->bdd->prepare('
            INSERT INTO theme (lib_theme)
            VALUES (:libTheme)
        ');

        $req->bindValue(':libTheme', $theme->getLibTheme(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Theme $theme){
        $req = $this->bdd->prepare('
            UPDATE theme
            SET lib_theme = :libTheme
            WHERE id_theme = :idTheme
        ');

        $req->bindValue(':libTheme', $theme->getLibTheme(), PDO::PARAM_STR);
        $req->bindValue(':idTheme', $theme->getIdTheme(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByTheme($idTheme){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM est_de_theme
            WHERE id_theme = :idTheme
        ');

        $req->bindValue(':idTheme', $idTheme, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idTheme){
        $req = $this->bdd->prepare('
            DELETE FROM theme
            WHERE id_theme = :idTheme
        ');

        $req->bindValue(':idTheme', $idTheme, PDO::PARAM_INT);
        $req->execute();
    }

    public function findByGame($idGame){
        $themes = [];

        /*
            La relation entre un jeu et ses thèmes passe par est_de_theme.
            La jointure permet de retourner des objets Theme complets plutôt
            que de laisser le contrôleur manipuler directement la table de liaison.
        */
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

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $themes[] = new Theme($donnees);
        }

        return $themes;
    }

    public function syncGameThemes($idGame, array $themeIds){
        /*
            Synchronisation complète des thèmes d'un jeu.

            On supprime d'abord les anciennes liaisons, puis on insère la liste
            validée par le contrôleur. Cette méthode évite de comparer une par
            une les anciennes et nouvelles sélections du formulaire.
        */
        $deleteReq = $this->bdd->prepare('
            DELETE FROM est_de_theme
            WHERE id_game = :idGame
        ');

        $deleteReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $deleteReq->execute();

        $insertReq = $this->bdd->prepare('
            INSERT INTO est_de_theme (id_game, id_theme)
            VALUES (:idGame, :idTheme)
        ');

        foreach ($themeIds as $idTheme) {
            $insertReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
            $insertReq->bindValue(':idTheme', $idTheme, PDO::PARAM_INT);
            $insertReq->execute();
        }
    }
}

?>
