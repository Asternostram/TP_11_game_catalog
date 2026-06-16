<?php

class Game
{
    /*
        Classe métier Game.

        Elle représente une ligne de la table game côté PHP.
        Elle ne contient aucune requête SQL : l'accès à la base appartient au manager.
    */
    private $idGame;
    private $releaseDate;
    private $description;
    private $titre;
    private $idEditeur;
    private $idDeveloppeur;
    private $imagePath;

    /*
        Getters, aussi appelés accesseurs.
        Ils permettent de consulter les propriétés privées sans les modifier.
    */
    public function getIdGame(){
        return $this->idGame;
    }

    public function getReleaseDate(){
        return $this->releaseDate;
    }

    public function getDescription(){
        return $this->description;
    }

    public function getTitre(){
        return $this->titre;
    }

    public function getIdEditeur(){
        return $this->idEditeur;
    }

    public function getIdDeveloppeur(){
        return $this->idDeveloppeur;
    }

    public function getImagePath(){
        return $this->imagePath;
    }

    /*
        Setters, aussi appelés mutateurs.
        Ils reçoivent une valeur extérieure, la vérifient si nécessaire,
        puis la stockent dans la propriété correspondante.
    */
    public function setIdGame($idGame){
        if ($idGame > 0) {
            // Cast en int : on force le stockage de l'identifiant sous forme d'entier.
            $this->idGame = (int) $idGame;
        }
    }

    public function setReleaseDate($releaseDate){
        $releaseDate = trim($releaseDate);

        if (!empty($releaseDate)) {
            /*
                DateTime::createFromFormat() tente de créer une date à partir du format donné.
                Y-m-d correspond au format SQL DATE attendu : 2026-06-16.
                On compare ensuite la date reformattée avec la valeur reçue afin de refuser
                les dates invalides ou corrigées automatiquement par PHP.
            */
            $date = DateTime::createFromFormat('Y-m-d', $releaseDate);

            if ($date !== false && $date->format('Y-m-d') === $releaseDate) {
                $this->releaseDate = $releaseDate;
            }
        }
    }

    public function setDescription($description){
        // trim() supprime les espaces en début/fin afin de refuser les chaînes uniquement composées d'espaces.
        $description = trim($description);

        if (!empty($description)) {
            $this->description = $description;
        }
    }

    public function setTitre($titre){
        $titre = trim($titre);

        if (!empty($titre)) {
            $this->titre = $titre;
        }
    }

    public function setIdEditeur($idEditeur){
        if ($idEditeur > 0) {
            $this->idEditeur = (int) $idEditeur;
        }
    }

    public function setIdDeveloppeur($idDeveloppeur){
        if ($idDeveloppeur > 0) {
            $this->idDeveloppeur = (int) $idDeveloppeur;
        }
    }

    public function setImagePath($imagePath){
        $imagePath = trim($imagePath);

        if (!empty($imagePath)) {
            $this->imagePath = $imagePath;
        }
    }

    /*
        Hydratation de l'objet.

        hydrate() reçoit un tableau associatif représentant un jeu.
        Les clés du tableau servent à construire dynamiquement les noms des setters.

        Exemple :
        'titre'     -> setTitre()
        'idGame'    -> setIdGame()
        'imagePath' -> setImagePath()

        Cette logique impose d'utiliser des alias SQL lorsque les colonnes sont en snake_case :
        id_game AS idGame, image_path AS imagePath, etc.
    */
    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            // is_callable vérifie que le setter construit existe avant de tenter de l'appeler.
            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    /*
        Constructeur.

        new Game($donnees) appelle automatiquement __construct($donnees).
        Le paramètre vaut [] par défaut pour permettre aussi : new Game() sans paramètre en entrée.
        Si un tableau est fourni, il est transmis à hydrate().
    */
    public function __construct(array $donnees = []){
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    /*
        Méthode magique de debug.

        echo $game appelle automatiquement __toString().
        print_r($this, true) retourne une chaîne lisible au lieu d'afficher directement.
        Cette méthode sert aux étapes de test, pas à l'affichage final des vues.
    */
    public function __toString(){
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>
