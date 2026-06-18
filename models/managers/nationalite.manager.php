<?php

require_once ROOT_PATH . '/models/classes/nationalite.class.php';

class NationaliteManager{

    // Connexion PDO utilisée par le manager pour interroger la base.
    private $bdd;

    // Le typage PDO force le paramètre $bdd à être une vraie connexion PDO.
    // Cela évite d'instancier le manager avec une valeur incohérente.
    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------------- */
    /* ------------ Méthode getAll ------------------ */
    /* --------------------------------------------- */

    // Récupère toutes les nationalités sous forme de tableau d'objets Nationalite.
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

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)){
            $nationalites[] = new Nationalite($donnees);
        }

        return $nationalites;
    }

    /* ------------------------------------------------------- */
    /* ----------- Méthode getAllById ----------------- */
    /* ------------------------------------------------------- */

    // Récupère toutes les nationalités dans un tableau indexé par idPays.
    // Cette structure permet de retrouver directement un pays à partir de son identifiant,
    // sans devoir reparcourir toute la liste des nationalités à chaque recherche.
    public function getAllById(){
        $nationalitesById = [];

        $nationalites = $this->getAll();

        foreach ($nationalites as $nationalite){
            $nationalitesById[$nationalite->getIdPays()] = $nationalite;
        }

        return $nationalitesById;
    }

}

?>