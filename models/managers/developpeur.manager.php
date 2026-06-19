<?php

require_once ROOT_PATH . '/models/classes/developpeur.class.php';

class DeveloppeurManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    public function getAll(){
        $developpeurs = [];

        $req = $this->bdd->prepare('
            SELECT
                id_developpeur AS idDeveloppeur,
                nom_developpeur AS nomDeveloppeur,
                id_pays AS idPays
            FROM developpeur
            ORDER BY nom_developpeur ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $developpeurs[] = new Developpeur($donnees);
        }

        return $developpeurs;
    }

    public function getAllById(){
        $developpeursById = [];

        foreach ($this->getAll() as $developpeur) {
            $developpeursById[$developpeur->getIdDeveloppeur()] = $developpeur;
        }

        return $developpeursById;
    }

    public function getById($idDeveloppeur){
        $req = $this->bdd->prepare('
            SELECT
                id_developpeur AS idDeveloppeur,
                nom_developpeur AS nomDeveloppeur,
                id_pays AS idPays
            FROM developpeur
            WHERE id_developpeur = :idDeveloppeur
        ');

        $req->bindValue(':idDeveloppeur', $idDeveloppeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Developpeur($donnees);
    }

    public function add(Developpeur $developpeur){
        $req = $this->bdd->prepare('
            INSERT INTO developpeur (nom_developpeur, id_pays)
            VALUES (:nomDeveloppeur, :idPays)
        ');

        $req->bindValue(':nomDeveloppeur', $developpeur->getNomDeveloppeur(), PDO::PARAM_STR);
        $req->bindValue(':idPays', $developpeur->getIdPays(), PDO::PARAM_INT);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Developpeur $developpeur){
        $req = $this->bdd->prepare('
            UPDATE developpeur
            SET
                nom_developpeur = :nomDeveloppeur,
                id_pays = :idPays
            WHERE id_developpeur = :idDeveloppeur
        ');

        $req->bindValue(':nomDeveloppeur', $developpeur->getNomDeveloppeur(), PDO::PARAM_STR);
        $req->bindValue(':idPays', $developpeur->getIdPays(), PDO::PARAM_INT);
        $req->bindValue(':idDeveloppeur', $developpeur->getIdDeveloppeur(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByDeveloppeur($idDeveloppeur){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM game
            WHERE id_developpeur = :idDeveloppeur
        ');

        $req->bindValue(':idDeveloppeur', $idDeveloppeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idDeveloppeur){
        $req = $this->bdd->prepare('
            DELETE FROM developpeur
            WHERE id_developpeur = :idDeveloppeur
        ');

        $req->bindValue(':idDeveloppeur', $idDeveloppeur, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
