<?php

require_once ROOT_PATH . '/models/classes/plateforme.class.php';

class PlateformeManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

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

    public function getById($idPlateforme){
        $req = $this->bdd->prepare('
            SELECT
                id_plateforme AS idPlateforme,
                lib_plateforme AS libPlateforme
            FROM plateforme
            WHERE id_plateforme = :idPlateforme
        ');

        $req->bindValue(':idPlateforme', $idPlateforme, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Plateforme($donnees);
    }

    public function add(Plateforme $plateforme){
        $req = $this->bdd->prepare('
            INSERT INTO plateforme (lib_plateforme)
            VALUES (:libPlateforme)
        ');

        $req->bindValue(':libPlateforme', $plateforme->getLibPlateforme(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Plateforme $plateforme){
        $req = $this->bdd->prepare('
            UPDATE plateforme
            SET lib_plateforme = :libPlateforme
            WHERE id_plateforme = :idPlateforme
        ');

        $req->bindValue(':libPlateforme', $plateforme->getLibPlateforme(), PDO::PARAM_STR);
        $req->bindValue(':idPlateforme', $plateforme->getIdPlateforme(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByPlateforme($idPlateforme){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM est_dispo_sur
            WHERE id_plateforme = :idPlateforme
        ');

        $req->bindValue(':idPlateforme', $idPlateforme, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idPlateforme){
        $req = $this->bdd->prepare('
            DELETE FROM plateforme
            WHERE id_plateforme = :idPlateforme
        ');

        $req->bindValue(':idPlateforme', $idPlateforme, PDO::PARAM_INT);
        $req->execute();
    }

    public function findByGame($idGame){
        $plateformes = [];

        /*
            La relation entre un jeu et ses plateformes passe par est_dispo_sur.
            La jointure permet de retourner des objets Plateforme complets plutôt
            que de laisser le contrôleur manipuler directement la table de liaison.
        */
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

        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $plateformes[] = new Plateforme($donnees);
        }

        return $plateformes;
    }

    public function syncGamePlateformes($idGame, array $plateformeIds){
        /*
            Synchronisation complète des plateformes d'un jeu.

            On supprime d'abord les anciennes liaisons, puis on insère la liste
            validée par le contrôleur. Cette méthode évite de comparer une par
            une les anciennes et nouvelles sélections du formulaire.
        */
        $deleteReq = $this->bdd->prepare('
            DELETE FROM est_dispo_sur
            WHERE id_game = :idGame
        ');

        $deleteReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
        $deleteReq->execute();

        $insertReq = $this->bdd->prepare('
            INSERT INTO est_dispo_sur (id_game, id_plateforme)
            VALUES (:idGame, :idPlateforme)
        ');

        foreach ($plateformeIds as $idPlateforme) {
            $insertReq->bindValue(':idGame', $idGame, PDO::PARAM_INT);
            $insertReq->bindValue(':idPlateforme', $idPlateforme, PDO::PARAM_INT);
            $insertReq->execute();
        }
    }
}

?>
