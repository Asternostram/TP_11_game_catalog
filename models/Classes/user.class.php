<?php

class User {

    // Propriétés correspondant à la table users.
    // passHash contient le mot de passe déjà hashé en base.
    // Il ne doit jamais contenir le mot de passe saisi en clair.
    private $idUser;
    private $mail;
    private $nom;
    private $prenom;
    private $passHash;
    private $admin;

    public function getIdUser(){
        return $this->idUser;
    }

    public function getMail(){
        return $this->mail;
    }

    public function getNom(){
        return $this->nom;
    }

    public function getPrenom(){
        return $this->prenom;
    }

    public function getPassHash(){
        return $this->passHash;
    }

    public function getAdmin(){
        return $this->admin;
    }

    public function setIdUser($idUser){
        if ($idUser > 0) {
            $this->idUser = (int) $idUser;
        }
    }

    public function setMail($mail){
        $mail = trim($mail);

        if (!empty($mail)) {
            $this->mail = $mail;
        }
    }

    public function setNom($nom){
        $nom = trim($nom);

        if (!empty($nom)) {
            $this->nom = $nom;
        }
    }

    public function setPrenom($prenom){
        $prenom = trim($prenom);

        if (!empty($prenom)) {
            $this->prenom = $prenom;
        }
    }

    public function setPassHash($passHash){
        $passHash = trim($passHash);

        if (!empty($passHash)) {
            $this->passHash = $passHash;
        }
    }

    public function setAdmin($admin){
        /*
            La colonne admin sert à distinguer un utilisateur classique d'un administrateur.
            On caste en int afin de travailler avec 0 ou 1 côté PHP.
        */
        $this->admin = (int) $admin;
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