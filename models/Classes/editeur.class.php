<?php

class Editeur {

    // Propriétés correspondant à la table editeur.
    // On conserve uniquement les données propres à l'éditeur.
    // Le nom du pays ne se trouve pas ici : l'éditeur possède seulement idPays.
    private $idEditeur;
    private $nomEditeur;
    private $idPays;

    /* ----------------------------- */
    /* ----------- Getters ---------- */
    /* ----------------------------- */

    public function getIdEditeur(){
        return $this->idEditeur;
    }

    public function getNomEditeur(){
        return $this->nomEditeur;
    }

    public function getIdPays(){
        return $this->idPays;
    }

    /* ----------------------------- */
    /* ----------- Setters ---------- */
    /* ----------------------------- */

    public function setIdEditeur($idEditeur){
        if ($idEditeur > 0) {
            $this->idEditeur = (int) $idEditeur;
        }
    }

    public function setNomEditeur($nomEditeur){
        $nomEditeur = trim($nomEditeur);

        if (!empty($nomEditeur)) {
            $this->nomEditeur = $nomEditeur;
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
    // Les clés du tableau doivent correspondre aux noms attendus par les setters.
    // Exemple : idEditeur déclenche setIdEditeur().
    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])){
                $this->$methode($value);
            }
        }
    }

    // Permet de créer un éditeur vide ou directement hydraté.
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
