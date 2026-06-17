<?php

class Genre {

    // Propriétés correspondant à la table genre.
    private $idGenre;
    private $libGenre;

    public function getIdGenre(){
        return $this->idGenre;
    }

    public function getLibGenre(){
        return $this->libGenre;
    }

    public function setIdGenre($idGenre){
        if ($idGenre > 0) {
            $this->idGenre = (int) $idGenre;
        }
    }

    public function setLibGenre($libGenre){
        $libGenre = trim($libGenre);

        if (!empty($libGenre)) {
            $this->libGenre = $libGenre;
        }
    }

    // Hydrate l'objet à partir d'un tableau associatif.
    // Les clés du tableau doivent correspondre aux noms attendus par les setters.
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