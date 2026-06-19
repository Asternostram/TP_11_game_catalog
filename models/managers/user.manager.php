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

    
    /* ------------------------------------ */
    /* ----------- Méthode add ------------ */
    /* ------------------------------------ */

    /*
        Ajoute un utilisateur en base.

        Le contrôleur prépare d'abord un objet User avec des données validées.
        Le mot de passe doit déjà être hashé avant d'arriver ici.

        L'inscription publique crée uniquement des utilisateurs classiques :
        admin vaut donc 0 dans le contrôleur public.
    */
    public function add(User $user){
        $req = $this->bdd->prepare('
            INSERT INTO users (
                mail,
                nom,
                prenom,
                pass_hash,
                admin
            )
            VALUES (
                :mail,
                :nom,
                :prenom,
                :passHash,
                :admin
            )
        ');

        $req->bindValue(':mail', $user->getMail(), PDO::PARAM_STR);
        $req->bindValue(':nom', $user->getNom(), PDO::PARAM_STR);
        $req->bindValue(':prenom', $user->getPrenom(), PDO::PARAM_STR);
        $req->bindValue(':passHash', $user->getPassHash(), PDO::PARAM_STR);
        $req->bindValue(':admin', $user->getAdmin(), PDO::PARAM_INT);

        $req->execute();

        return $this->bdd->lastInsertId();
    }
}

?>