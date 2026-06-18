<?php

class VenduPar {

    // Propriétés correspondant à la table de liaison vendu_par.
    // Cette table relie un jeu à un distributeur et ajoute une information propre : le prix.
    private $idDistributeur;
    private $idGame;
    private $prix;

    public function getIdDistributeur(){
        return $this->idDistributeur;
    }

    public function getIdGame(){
        return $this->idGame;
    }

    public function getPrix(){
        return $this->prix;
    }

    public function setIdDistributeur($idDistributeur){
        if ($idDistributeur > 0) {
            $this->idDistributeur = (int) $idDistributeur;
        }
    }

    public function setIdGame($idGame){
        if ($idGame > 0) {
            $this->idGame = (int) $idGame;
        }
    }

    public function setPrix($prix){
        if ($prix !== null && $prix >= 0) {
            // Le prix peut contenir des décimales, on le caste donc en float.
            $this->prix = (float) $prix;
        }
    }

    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    public function __construct(array $donnees = []){
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    public function __toString(){
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>