<?php

class Plateforme {

    // Propriétés correspondant à la table plateforme.
    private $idPlateforme;
    private $libPlateforme;

    public function getIdPlateforme(){
        return $this->idPlateforme;
    }

    public function getLibPlateforme(){
        return $this->libPlateforme;
    }

    public function setIdPlateforme($idPlateforme){
        if ($idPlateforme > 0) {
            $this->idPlateforme = (int) $idPlateforme;
        }
    }

    public function setLibPlateforme($libPlateforme){
        $libPlateforme = trim($libPlateforme);

        if (!empty($libPlateforme)) {
            $this->libPlateforme = $libPlateforme;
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