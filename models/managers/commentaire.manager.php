<?php

require_once ROOT_PATH . '/models/classes/commentaire.class.php';

class CommentaireManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        // Le typage PDO indique que $bdd doit obligatoirement être un objet PDO.
        // Le manager reçoit donc bien une connexion à la base.
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

    /* --------------------------------------- */
    /* ------------ Méthode getAll ----------- */
    /* --------------------------------------- */

    /*
        Récupère tous les commentaires enregistrés en base.

        Cette méthode sert surtout à la liste de modération du back-office.
        Pour la fiche détail d'un jeu, on utilisera findByGame().
    */
    public function getAll(){
        $commentaires = [];

        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                id_game AS idGame,
                note,
                commentaire
            FROM commente
            ORDER BY id_game ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $commentaires[] = new Commentaire($donnees);
        }

        return $commentaires;
    }

    /* ---------------------------------------------- */
    /* ----------- Méthode findByGame --------------- */
    /* ---------------------------------------------- */

    /*
        Récupère les commentaires associés à un jeu.

        La table commente contient directement id_game, id_user, note et commentaire.
        On filtre donc sur l'id du jeu demandé.

        Le marqueur nommé :idGame permet d'utiliser une requête préparée :
        l'id du jeu n'est jamais concaténé directement dans la requête SQL.
    */
    public function findByGame($idGame){
        $commentaires = [];

        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                id_game AS idGame,
                note,
                commentaire
            FROM commente
            WHERE id_game = :idGame
            ORDER BY note DESC
        ');

        $req->execute([
            'idGame' => $idGame
        ]);

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $commentaires[] = new Commentaire($donnees);
        }

        return $commentaires;
    }


    /* ------------------------------------ */
    /* ----------- Méthode add ------------ */
    /* ------------------------------------ */

    /*
        Ajoute un commentaire en base.

        Cette méthode reçoit un objet Commentaire déjà construit par le contrôleur.
        Le manager se contente d'insérer ses données avec une requête préparée.

        Les valeurs ne sont jamais concaténées directement dans le SQL :
        elles passent par des marqueurs nommés.
    */
    public function add(Commentaire $commentaire){
        $req = $this->bdd->prepare('
            INSERT INTO commente (
                id_user,
                id_game,
                note,
                commentaire
            )
            VALUES (
                :idUser,
                :idGame,
                :note,
                :commentaire
            )
        ');

        /*
            bindValue() associe chaque marqueur nommé de la requête SQL
            à une valeur issue de l'objet Commentaire.

            On précise aussi le type attendu :
            - PDO::PARAM_INT pour les identifiants et la note ;
            - PDO::PARAM_STR pour le texte du commentaire.
        */
        $req->bindValue(':idUser', $commentaire->getIdUser(), PDO::PARAM_INT);
        $req->bindValue(':idGame', $commentaire->getIdGame(), PDO::PARAM_INT);
        $req->bindValue(':note', $commentaire->getNote(), PDO::PARAM_INT);
        $req->bindValue(':commentaire', $commentaire->getCommentaire(), PDO::PARAM_STR);

        $req->execute();
    }

    /* ---------------------------------------------------- */
    /* ----------- Méthode findByUserAndGame -------------- */
    /* ---------------------------------------------------- */

    /*
        Recherche le commentaire d'un utilisateur pour un jeu donné.

        Cette méthode sert notamment à éviter qu'un même utilisateur ajoute
        plusieurs commentaires sur le même jeu si la table commente utilise
        le couple id_user / id_game comme clé unique.

        Si aucun commentaire n'est trouvé, fetch() renvoie false et la méthode retourne null.
    */
    public function findByUserAndGame($idUser, $idGame){
        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                id_game AS idGame,
                note,
                commentaire
            FROM commente
            WHERE id_user = :idUser
            AND id_game = :idGame
        ');

        $req->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);

        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new Commentaire($donnees);
    }
    /* --------------------------------------- */
    /* ----------- Méthode update ------------ */
    /* --------------------------------------- */

    /*
        Modifie le commentaire d'un utilisateur pour un jeu donné.

        La table commente est identifiée par le couple id_user / id_game.
        On utilise donc ces deux valeurs dans le WHERE pour cibler le bon commentaire.

        Comme pour l'ajout, les valeurs passent par bindValue() afin d'éviter
        toute concaténation directe dans la requête SQL.
    */
    public function update(Commentaire $commentaire){
        $req = $this->bdd->prepare('
            UPDATE commente
            SET
                note = :note,
                commentaire = :commentaire
            WHERE id_user = :idUser
            AND id_game = :idGame
        ');

        $req->bindValue(':note', $commentaire->getNote(), PDO::PARAM_INT);
        $req->bindValue(':commentaire', $commentaire->getCommentaire(), PDO::PARAM_STR);
        $req->bindValue(':idUser', $commentaire->getIdUser(), PDO::PARAM_INT);
        $req->bindValue(':idGame', $commentaire->getIdGame(), PDO::PARAM_INT);

        $req->execute();
    }

    /* --------------------------------------- */
    /* ----------- Méthode delete ------------ */
    /* --------------------------------------- */

    /*
        Supprime le commentaire d'un utilisateur pour un jeu donné.

        Pour cette première version, la suppression est pensée pour le commentaire
        de l'utilisateur connecté. Le contrôleur vérifie donc les droits avant
        d'appeler cette méthode.
    */
    public function delete($idUser, $idGame){
        $req = $this->bdd->prepare('
            DELETE FROM commente
            WHERE id_user = :idUser
            AND id_game = :idGame
        ');

        $req->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $req->bindValue(':idGame', $idGame, PDO::PARAM_INT);

        $req->execute();
    }

}

?>
