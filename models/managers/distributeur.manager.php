<?php

require_once ROOT_PATH . '/models/classes/distributeur.class.php';

class DistributeurManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    public function getAll(){
        $distributeurs = [];

        $req = $this->bdd->prepare('
            SELECT
                id_distributeur AS idDistributeur,
                lib_distrib AS libDistrib
            FROM distributeur
            ORDER BY lib_distrib ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $distributeurs[] = new Distributeur($donnees);
        }

        return $distributeurs;
    }

    public function getAllById(){
        $distributeursById = [];

        foreach ($this->getAll() as $distributeur) {
            $distributeursById[$distributeur->getIdDistributeur()] = $distributeur;
        }

        return $distributeursById;
    }

    public function getById($idDistributeur){
        $req = $this->bdd->prepare('
            SELECT
                id_distributeur AS idDistributeur,
                lib_distrib AS libDistrib
            FROM distributeur
            WHERE id_distributeur = :idDistributeur
        ');

        $req->bindValue(':idDistributeur', $idDistributeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Distributeur($donnees);
    }

    public function add(Distributeur $distributeur){
        $req = $this->bdd->prepare('
            INSERT INTO distributeur (lib_distrib)
            VALUES (:libDistrib)
        ');

        $req->bindValue(':libDistrib', $distributeur->getLibDistrib(), PDO::PARAM_STR);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Distributeur $distributeur){
        $req = $this->bdd->prepare('
            UPDATE distributeur
            SET lib_distrib = :libDistrib
            WHERE id_distributeur = :idDistributeur
        ');

        $req->bindValue(':libDistrib', $distributeur->getLibDistrib(), PDO::PARAM_STR);
        $req->bindValue(':idDistributeur', $distributeur->getIdDistributeur(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByDistributeur($idDistributeur){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM vendu_par
            WHERE id_distributeur = :idDistributeur
        ');

        $req->bindValue(':idDistributeur', $idDistributeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idDistributeur){
        $req = $this->bdd->prepare('
            DELETE FROM distributeur
            WHERE id_distributeur = :idDistributeur
        ');

        $req->bindValue(':idDistributeur', $idDistributeur, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
