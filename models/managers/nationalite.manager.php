<?php

require_once ROOT_PATH . '/models/classes/nationalite.class.php';

class NationaliteManager{

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    public function getAll(){
        $nationalites = [];

        $req = $this->bdd->prepare('
            SELECT
                id_pays AS idPays,
                pays
            FROM nationalite
            ORDER BY pays ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $nationalites[] = new Nationalite($donnees);
        }

        return $nationalites;
    }

    public function getAllById(){
        $nationalitesById = [];

        foreach ($this->getAll() as $nationalite) {
            $nationalitesById[$nationalite->getIdPays()] = $nationalite;
        }

        return $nationalitesById;
    }

    public function getById($idPays){
        $req = $this->bdd->prepare('
            SELECT
                id_pays AS idPays,
                pays
            FROM nationalite
            WHERE id_pays = :idPays
        ');

        $req->bindValue(':idPays', $idPays, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Nationalite($donnees);
    }

    public function add(Nationalite $nationalite){
        $req = $this->bdd->prepare('
            INSERT INTO nationalite (pays)
            VALUES (:pays)
        ');

        $req->bindValue(':pays', $nationalite->getPays(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Nationalite $nationalite){
        $req = $this->bdd->prepare('
            UPDATE nationalite
            SET pays = :pays
            WHERE id_pays = :idPays
        ');

        $req->bindValue(':pays', $nationalite->getPays(), PDO::PARAM_STR);
        $req->bindValue(':idPays', $nationalite->getIdPays(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countUsesByNationalite($idPays){
        $req = $this->bdd->prepare('
            SELECT
                (
                    SELECT COUNT(*)
                    FROM editeur
                    WHERE id_pays = :idPaysEditeur
                )
                +
                (
                    SELECT COUNT(*)
                    FROM developpeur
                    WHERE id_pays = :idPaysDeveloppeur
                ) AS nbUses
        ');

        $req->bindValue(':idPaysEditeur', $idPays, PDO::PARAM_INT);
        $req->bindValue(':idPaysDeveloppeur', $idPays, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbUses'];
    }

    public function delete($idPays){
        $req = $this->bdd->prepare('
            DELETE FROM nationalite
            WHERE id_pays = :idPays
        ');

        $req->bindValue(':idPays', $idPays, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
