<?php

class Commentaire {

    // Propriétés correspondant à la table commente.
    // Cette table relie un utilisateur à un jeu et contient une note ainsi qu'un commentaire.
    private $idUser;
    private $idGame;
    private $note;
    private $commentaire;

    public function getIdUser(){
        return $this->idUser;
    }

    public function getIdGame(){
        return $this->idGame;
    }

    public function getNote(){
        return $this->note;
    }

    public function getCommentaire(){
        return $this->commentaire;
    }

    public function setIdUser($idUser){
        if ($idUser > 0) {
            $this->idUser = (int) $idUser;
        }
    }

    public function setIdGame($idGame){
        if ($idGame > 0) {
            $this->idGame = (int) $idGame;
        }
    }

    public function setNote($note){
        if ($note >= 0 && $note <= 20) {
            $this->note = (int) $note;
        }
    }

    public function setCommentaire($commentaire){
        $commentaire = trim($commentaire);

        if (!empty($commentaire)) {
            $this->commentaire = $commentaire;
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