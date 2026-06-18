<?php

class Distributeur {

    // Propriétés correspondant à la table distributeur.
    private $idDistributeur;
    private $libDistrib;

    public function getIdDistributeur(){
        return $this->idDistributeur;
    }

    public function getLibDistrib(){
        return $this->libDistrib;
    }

    public function setIdDistributeur($idDistributeur){
        if ($idDistributeur > 0) {
            $this->idDistributeur = (int) $idDistributeur;
        }
    }

    public function setLibDistrib($libDistrib){
        $libDistrib = trim($libDistrib);

        if (!empty($libDistrib)) {
            $this->libDistrib = $libDistrib;
        }
    }

    // Hydrate l'objet à partir d'un tableau associatif.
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