<?php

require_once ROOT_PATH . '/models/classes/developpeur.class.php';

class DeveloppeurManager {

    // Connexion PDO utilisée par le manager pour communiquer avec la base.
    private $bdd;

    // Le typage PDO impose que $bdd soit bien une connexion PDO valide.
    // Le manager pourra ensuite utiliser $this->bdd->prepare().
    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------- */
    /* ----------- Méthode findAll ----------- */
    /* --------------------------------------- */

    // Récupère tous les développeurs sous forme de liste classique.
    // Utile pour afficher une liste complète ou alimenter un futur formulaire.
    public function findAll(){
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

    /* ------------------------------------------ */
    /* ----------- Méthode findAllById ---------- */
    /* ------------------------------------------ */

    // Récupère tous les développeurs dans un tableau indexé par idDeveloppeur.
    // Cette structure permet de retrouver directement un développeur à partir de son identifiant,
    // sans devoir reparcourir toute la liste à chaque recherche.
    public function findAllById(){
        $developpeursById = [];

        $developpeurs = $this->findAll();

        foreach ($developpeurs as $developpeur) {
            $developpeursById[$developpeur->getIdDeveloppeur()] = $developpeur;
        }

        return $developpeursById;
    }
}

?>