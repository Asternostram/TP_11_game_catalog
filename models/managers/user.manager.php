<?php

require_once ROOT_PATH . '/models/classes/user.class.php';

class UserManager {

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
        Récupère tous les utilisateurs enregistrés en base.

        Cette méthode servira surtout au futur back-office.
        Elle ne sera pas utilisée directement pour connecter un utilisateur.
    */
    public function getAll(){
        $users = [];

        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                mail,
                nom,
                prenom,
                pass_hash AS passHash,
                admin
            FROM users
            ORDER BY nom ASC
        ');

        $req->execute();

        while ($donnees = $req->fetch(PDO::FETCH_ASSOC)) {
            $users[] = new User($donnees);
        }

        return $users;
    }

    /* -------------------------------------------- */
    /* ----------- Méthode findByMail ------------- */
    /* -------------------------------------------- */

    /*
        Recherche un utilisateur à partir de son adresse mail.

        Cette méthode sera utilisée lors de la connexion :
        on récupère l'utilisateur correspondant au mail saisi,
        puis le contrôleur comparera le mot de passe saisi avec le hash stocké.

        Le mail vient d'un formulaire, donc il est transmis à la requête
        avec un marqueur nommé pour éviter toute concaténation directe dans le SQL.
    */
    public function findByMail($mail){
        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                mail,
                nom,
                prenom,
                pass_hash AS passHash,
                admin
            FROM users
            WHERE mail = :mail
        ');

        $req->execute([
            'mail' => $mail
        ]);

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new User($donnees);
    }

    /* ------------------------------------------ */
    /* ----------- Méthode getAllById ----------- */
    /* ------------------------------------------ */

    /*
        Récupère tous les utilisateurs dans un tableau indexé par idUser.

        Cette structure permet de retrouver rapidement l'auteur d'un commentaire
        à partir de son identifiant, sans reparcourir toute la liste des utilisateurs.
    */
    public function getAllById(){
        $usersById = [];

        $users = $this->getAll();

        foreach ($users as $user) {
            $usersById[$user->getIdUser()] = $user;
        }

        return $usersById;
    }
}

?>