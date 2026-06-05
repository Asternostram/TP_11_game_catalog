<?php

class Game
{
    private $idGame;
    private $titre;
    private $description;

    public function getIdGame()
    {
        return $this->idGame;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setIdGame($idGame)
    {
        if ($idGame > 0) {
            $this->idGame = (int) $idGame;
        }
    }

    public function setTitre($titre)
    {
        if (!empty($titre)) {
            $this->titre = $titre;
        }
    }

    public function setDescription($description)
    {
        if (!empty($description)) {
            $this->description = $description;
        }
    }

    public function hydrate(array $donnees)
    {
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    public function __construct(array $donnees = [])
    {
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    public function __toString()
    {
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>