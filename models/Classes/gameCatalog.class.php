<?php

    class GameCatalog {
        /*
            Objet dédié à l'affichage du catalogue public.

            Il ne remplace pas la classe Game : Game représente uniquement la table game.
            GameCatalog regroupe les informations issues de plusieurs tables après jointure :
            jeu, éditeur, développeur et nationalités associées.

            Cette classe évite de manipuler dans la vue un tableau de tableaux trop lourd,
            tout en évitant d'ajouter dans Game des propriétés qui ne lui appartiennent pas.
        */
        private $idGame;
        private $titre;
        private $description;
        private $releaseDate;
        private $imagePath;

        private $idEditeur;
        private $nomEditeur;
        private $paysEditeur;

        private $idDeveloppeur;
        private $nomDeveloppeur;
        private $paysDeveloppeur;

        // Prix minimum trouvé parmi les distributeurs du jeu.
        // Cette donnée sert à afficher une information synthétique sur la card catalogue.
        private $prixMin;


        /* -------------------------------- */
        /* ------------- Getters ---------- */
        /* -------------------------------- */

        public function getIdGame(){
            return $this->idGame;
        }

        public function getTitre(){
            return $this->titre;
        }

        public function getDescription(){
            return $this->description;
        }

        public function getReleaseDate(){
            return $this->releaseDate;
        }

        public function getImagePath(){
            return $this->imagePath;
        }

        public function getIdEditeur(){
            return $this->idEditeur;
        }

        public function getNomEditeur(){
            return $this->nomEditeur;
        }

        public function getPaysEditeur(){
            return $this->paysEditeur;
        }

        public function getIdDeveloppeur(){
            return $this->idDeveloppeur;
        }

        public function getNomDeveloppeur(){
            return $this->nomDeveloppeur;
        }

        public function getPaysDeveloppeur(){
            return $this->paysDeveloppeur;
        }

        public function getPrixMin(){
            return $this->prixMin;
        }


        /* -------------------------------- */
        /* ------------- Setters ---------- */
        /* -------------------------------- */

        public function setIdGame($idGame){
            if ($idGame > 0) {
                $this->idGame = (int) $idGame;
            }
        }

        public function setTitre($titre){
            $titre = trim($titre);

            if (!empty($titre)) {
                $this->titre = $titre;
            }
        }

        public function setDescription($description){
            $description = trim($description);

            if (!empty($description)) {
                $this->description = $description;
            }
        }

        public function setReleaseDate($releaseDate){
            $releaseDate = trim($releaseDate);

            if (!empty($releaseDate)) {
                $this->releaseDate = $releaseDate;
            }
        }

        public function setImagePath($imagePath){
            $imagePath = trim($imagePath);

            if (!empty($imagePath)) {
                $this->imagePath = $imagePath;
            }
        }

        public function setIdEditeur($idEditeur){
            if ($idEditeur > 0) {
                $this->idEditeur = (int) $idEditeur;
            }
        }

        public function setNomEditeur($nomEditeur){
            $nomEditeur = trim($nomEditeur);

            if (!empty($nomEditeur)) {
                $this->nomEditeur = $nomEditeur;
            }
        }

        public function setPaysEditeur($paysEditeur){
            $paysEditeur = trim($paysEditeur);

            if (!empty($paysEditeur)) {
                $this->paysEditeur = $paysEditeur;
            }
        }

        public function setIdDeveloppeur($idDeveloppeur){
            if ($idDeveloppeur > 0) {
                $this->idDeveloppeur = (int) $idDeveloppeur;
            }
        }

        public function setNomDeveloppeur($nomDeveloppeur){
            $nomDeveloppeur = trim($nomDeveloppeur);

            if (!empty($nomDeveloppeur)) {
                $this->nomDeveloppeur = $nomDeveloppeur;
            }
        }

        public function setPaysDeveloppeur($paysDeveloppeur){
            $paysDeveloppeur = trim($paysDeveloppeur);

            if (!empty($paysDeveloppeur)) {
                $this->paysDeveloppeur = $paysDeveloppeur;
            }
        }

        public function setPrixMin($prixMin){
            if ($prixMin !== null && $prixMin >= 0) {
                // Le prix peut contenir des décimales, on le caste donc en float.
                $this->prixMin = (float) $prixMin;
            }
        }


        /* ----------------------------------- */
        /* ------------- Hydratation --------- */
        /* ----------------------------------- */

        // Remplit l'objet à partir d'un tableau associatif.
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
