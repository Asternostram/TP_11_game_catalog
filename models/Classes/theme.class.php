<?php

class Theme {

    // Propriétés correspondant à la table theme.
    private $idTheme;
    private $libTheme;

    public function getIdTheme(){
        return $this->idTheme;
    }

    public function getLibTheme(){
        return $this->libTheme;
    }

    public function setIdTheme($idTheme){
        if ($idTheme > 0) {
            $this->idTheme = (int) $idTheme;
        }
    }

    public function setLibTheme($libTheme){
        $libTheme = trim($libTheme);

        if (!empty($libTheme)) {
            $this->libTheme = $libTheme;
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