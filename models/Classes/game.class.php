<?php

class Game
{
    // Déclaration des propriétés privées de la classe.
    private $idGame;
    private $releaseDate;
    private $description;
    private $titre;
    private $idEditeur;
    private $idDeveloppeur;
    private $imagePath;

    // Déclaration des getter (aussi appelés accesseurs).
    // Pas de vérification à faire car on ne fait que consulter la donnée stockée.
    // $this = variable spéciale qui désigne l'objet dans lequel on se trouve.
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

    // Déclaration des setters (aussi appelés mutateurs).
    // On utilise souvent des if pour vérifier si la nouvelle valeur est conforme.
    // Elle doit avoir le bon format et respecter les logiques métier.
    // Une fois les vérifs faites, on stocke la valeur en paramètre dans la propriété de l'objet.
    public function setIdGame($idGame){
        if ($idGame > 0) {
            // Ici, (int) force le passage de $idGame au format nombre.
            // On dit qu'on cast en int.
            $this->idGame = (int) $idGame;
        }
    }

    public function setReleaseDate($releaseDate){
        // Suppression des espace en début/fin de variable.
        // Cela évite aussi de retenir des entrées non valides du style "   ".
        $releaseDate = trim($releaseDate);
        if(!empty($releaseDate)){
            // Utilisation de la classe native DateTime et de la méthode statique createFromFormat.
            // On vérifie que le format de la valeur entrée en paramètre est assimilable à un format DATE attendu en BDD.
            $date = DateTime::createFromFormat('Y-m-d', $releaseDate);
            if ($date !== false && $date->format('Y-m-d') === $releaseDate){
                $this->releaseDate = $releaseDate;
            }
        }
    }
    
    public function setDescription($description){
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
        if ($idEditeur > 0){
            $this->idEditeur = (int) $idEditeur;
        }
    }
                    
    public function setIdDeveloppeur($idDeveloppeur){
        if($idDeveloppeur > 0){
            $this->idDeveloppeur = (int) $idDeveloppeur;
        }
    }
                
    public function setImagePath($imagePath){
        $imagePath = trim($imagePath);
        if (!empty($imagePath)) {
            $this->imagePath = $imagePath;
        }
    }

    // Mécanisme d'hydratation de l'objet. Remarque : 1 objet = une ligne de BDD
    // hydrate() remplit les propriétés de l'objet à partir d'un tableau associatif.
    // Les clés du tableau servent à construire dynamiquement les noms des setters à appeler.
    // __construct() pourra appeler hydrate() automatiquement lors de l'instanciation si des données sont fournies.

    public function hydrate(array $donnees){
        foreach ($donnees as $key => $value) {
            $methode = 'set' . ucfirst($key);

            if (is_callable([$this, $methode])) {
                $this->$methode($value);
            }
        }
    }

    // L'instanciation se fait pas le biais du mot-clé new.
    // New appelle automatiquement la méthode magique __construct lors de l'instanciation.
    // Le = [] signifie : Si aucun tableau n’est fourni, utilise un tableau vide par défaut.
    // Toute valeur par défaut peut être définie grâce à cette syntaxe.
    public function __construct(array $donnees = []){
        if (!empty($donnees)) {
            $this->hydrate($donnees);
        }
    }

    // Fonction de debuggage pour afficher un objet afin de vérifier son contenu.
    // La méthode magique __toString et appellée automatiquement lors de toute utilisation de la fonction echo.
    public function __toString(){
        // Rappel : print_r() sert à afficher une structure comme un tableau ou un objet.
        // Le deuxième paramètre true signifie : Ne l’affiche pas directement, retourne le résultat sous forme de chaîne.
        // Les balises <pre> rendent l’affichage lisible dans le navigateur.
        return '<pre>' . print_r($this, true) . '</pre>';
    }
}

?>