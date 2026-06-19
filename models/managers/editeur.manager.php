<?php

require_once ROOT_PATH . '/models/classes/editeur.class.php';

class EditeurManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    public function getAll(){
        $editeurs = [];

        $req = $this->bdd->prepare('
            SELECT
                id_editeur AS idEditeur,
                nom_editeur AS nomEditeur,
                id_pays AS idPays
            FROM editeur
            ORDER BY nom_editeur ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $editeurs[] = new Editeur($donnees);
        }

        return $editeurs;
    }

    public function getAllById(){
        $editeursById = [];

        foreach ($this->getAll() as $editeur) {
            $editeursById[$editeur->getIdEditeur()] = $editeur;
        }

        return $editeursById;
    }

    public function getById($idEditeur){
        $req = $this->bdd->prepare('
            SELECT
                id_editeur AS idEditeur,
                nom_editeur AS nomEditeur,
                id_pays AS idPays
            FROM editeur
            WHERE id_editeur = :idEditeur
        ');

        $req->bindValue(':idEditeur', $idEditeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Editeur($donnees);
    }

    public function add(Editeur $editeur){
        $req = $this->bdd->prepare('
            INSERT INTO editeur (nom_editeur, id_pays)
            VALUES (:nomEditeur, :idPays)
        ');

        $req->bindValue(':nomEditeur', $editeur->getNomEditeur(), PDO::PARAM_STR);
        $req->bindValue(':idPays', $editeur->getIdPays(), PDO::PARAM_INT);
        $req->execute();

        return $this->bdd->lastInsertId();
    }

    public function update(Editeur $editeur){
        $req = $this->bdd->prepare('
            UPDATE editeur
            SET
                nom_editeur = :nomEditeur,
                id_pays = :idPays
            WHERE id_editeur = :idEditeur
        ');

        $req->bindValue(':nomEditeur', $editeur->getNomEditeur(), PDO::PARAM_STR);
        $req->bindValue(':idPays', $editeur->getIdPays(), PDO::PARAM_INT);
        $req->bindValue(':idEditeur', $editeur->getIdEditeur(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countGamesByEditeur($idEditeur){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbGames
            FROM game
            WHERE id_editeur = :idEditeur
        ');

        $req->bindValue(':idEditeur', $idEditeur, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbGames'];
    }

    public function delete($idEditeur){
        $req = $this->bdd->prepare('
            DELETE FROM editeur
            WHERE id_editeur = :idEditeur
        ');

        $req->bindValue(':idEditeur', $idEditeur, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
