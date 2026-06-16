<?php

class Nationalite {

    // Propriétés privées correspondant à la table nationalite.
    // On utilise camelCase côté PHP pour rester cohérent avec les setters/getters.
    private $idPays;
    private $pays;

    // Getters : accès en lecture aux propriétés privées.
    public function getIdPays(){
        return $this->idPays;
    }

    public function getPays(){
        return $this->pays;
    }

    // Setters : modification contrôlée des propriétés privées.
    public function setIdPays($idPays){
        if ($idPays > 0) {
            $this->idPays = (int) $idPays;
        }
    }

    public function setPays($pays){
        $pays = trim($pays);

        if (!empty($pays)) {
            $this->pays = $pays;
        }
    }

    // Hydratation : remplit l'objet à partir d'un tableau associatif, d'où le typage array.
    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    // Constructeur : permet de créer un objet vide ou directement hydraté.
    public function __construct(array $donnees = []){
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    // Méthode de debug simple.
    // Elle permet d'afficher rapidement l'objet avec echo pendant les tests.
    public function __toString(){
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>