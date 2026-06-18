<?php

require_once ROOT_PATH . '/models/classes/distributeur.class.php';

class DistributeurManager {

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
        Récupère tous les distributeurs enregistrés en base.

        Cette méthode servira notamment au futur back-office :
        affichage de la liste complète des distributeurs, formulaires,
        listes déroulantes, etc.
    */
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

    /* ------------------------------------------ */
    /* ----------- Méthode getAllById ----------- */
    /* ------------------------------------------ */

    /*
        Récupère tous les distributeurs dans un tableau indexé par idDistributeur.

        Cette structure permet de retrouver directement un distributeur à partir
        de son identifiant, sans reparcourir toute la liste à chaque recherche.
    */
    public function getAllById(){
        $distributeursById = [];

        $distributeurs = $this->getAll();

        foreach ($distributeurs as $distributeur) {
            $distributeursById[$distributeur->getIdDistributeur()] = $distributeur;
        }

        return $distributeursById;
    }
}

?>