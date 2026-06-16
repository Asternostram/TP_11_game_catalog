<?php

require_once ROOT_PATH . '/models/classes/editeur.class.php';

class EditeurManager {

    // Connexion PDO utilisée par le manager pour communiquer avec la base.
    private $bdd;

    // Le typage PDO force $bdd à être une vraie connexion PDO.
    // Cela permet ensuite d'utiliser $this->bdd->prepare() de manière fiable.
    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------- */
    /* ----------- Méthode findAll ----------- */
    /* --------------------------------------- */

    // Récupère tous les éditeurs sous forme de liste classique.
    // Utile pour afficher tous les éditeurs dans une page ou un select.
    public function findAll(){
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

    /* ------------------------------------------ */
    /* ----------- Méthode findAllById ---------- */
    /* ------------------------------------------ */

    // Récupère tous les éditeurs dans un tableau indexé par idEditeur.
    // Cette structure permet de retrouver directement un éditeur à partir de son identifiant,
    // sans devoir reparcourir toute la liste à chaque recherche.
    public function findAllById(){
        $editeursById = [];

        $editeurs = $this->findAll();

        foreach ($editeurs as $editeur) {
            $editeursById[$editeur->getIdEditeur()] = $editeur;
        }

        return $editeursById;
    }
}

?>