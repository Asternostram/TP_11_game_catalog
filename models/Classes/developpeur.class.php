<?php

class Developpeur {

    // Propriétés correspondant à la table developpeur.
    // Le développeur possède son propre identifiant, son nom et l'id du pays associé.
    // Le nom du pays sera récupéré via NationaliteManager, pas stocké directement ici.
    private $idDeveloppeur;
    private $nomDeveloppeur;
    private $idPays;

    /* ----------------------------- */
    /* ----------- Getters ---------- */
    /* ----------------------------- */

    public function getIdDeveloppeur(){
        return $this->idDeveloppeur;
    }

    public function getNomDeveloppeur(){
        return $this->nomDeveloppeur;
    }

    public function getIdPays(){
        return $this->idPays;
    }

    /* ----------------------------- */
    /* ----------- Setters ---------- */
    /* ----------------------------- */

    public function setIdDeveloppeur($idDeveloppeur){
        if ($idDeveloppeur > 0) {
            $this->idDeveloppeur = (int) $idDeveloppeur;
        }
    }

    public function setNomDeveloppeur($nomDeveloppeur){
        $nomDeveloppeur = trim($nomDeveloppeur);

        if (!empty($nomDeveloppeur)) {
            $this->nomDeveloppeur = $nomDeveloppeur;
        }
    }

    public function setIdPays($idPays){
        if ($idPays > 0) {
            $this->idPays = (int) $idPays;
        }
    }

    /* -------------------------------- */
    /* ----------- Hydratation -------- */
    /* -------------------------------- */

    // Hydrate l'objet à partir d'un tableau associatif.
    // Exemple : idDeveloppeur déclenche automatiquement setIdDeveloppeur().
    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    // Permet d'instancier un développeur vide ou directement hydraté.
    public function __construct(array $donnees = []){
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    // Affichage rapide de l'objet lors des contrôles pendant le développement.
    public function __toString(){
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>
