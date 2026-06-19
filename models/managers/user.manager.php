<?php

require_once ROOT_PATH . '/models/classes/user.class.php';

class UserManager {

    private $bdd;

    public function setBdd(PDO $bdd){
        $this->bdd = $bdd;
    }

    public function __construct(PDO $bdd){
        $this->setBdd($bdd);
    }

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

    public function getAllById(){
        $usersById = [];

        foreach ($this->getAll() as $user) {
            $usersById[$user->getIdUser()] = $user;
        }

        return $usersById;
    }

    public function getById($idUser){
        $req = $this->bdd->prepare('
            SELECT
                id_user AS idUser,
                mail,
                nom,
                prenom,
                pass_hash AS passHash,
                admin
            FROM users
            WHERE id_user = :idUser
        ');

        $req->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new User($donnees);
    }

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

        $req->bindValue(':mail', $mail, PDO::PARAM_STR);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        return new User($donnees);
    }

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

    public function update(User $user, $updatePassword){
        if ($updatePassword) {
            $req = $this->bdd->prepare('
                UPDATE users
                SET
                    mail = :mail,
                    nom = :nom,
                    prenom = :prenom,
                    pass_hash = :passHash,
                    admin = :admin
                WHERE id_user = :idUser
            ');

            $req->bindValue(':passHash', $user->getPassHash(), PDO::PARAM_STR);
        } else {
            $req = $this->bdd->prepare('
                UPDATE users
                SET
                    mail = :mail,
                    nom = :nom,
                    prenom = :prenom,
                    admin = :admin
                WHERE id_user = :idUser
            ');
        }

        $req->bindValue(':mail', $user->getMail(), PDO::PARAM_STR);
        $req->bindValue(':nom', $user->getNom(), PDO::PARAM_STR);
        $req->bindValue(':prenom', $user->getPrenom(), PDO::PARAM_STR);
        $req->bindValue(':admin', $user->getAdmin(), PDO::PARAM_INT);
        $req->bindValue(':idUser', $user->getIdUser(), PDO::PARAM_INT);
        $req->execute();
    }

    public function countCommentairesByUser($idUser){
        $req = $this->bdd->prepare('
            SELECT COUNT(*) AS nbCommentaires
            FROM commente
            WHERE id_user = :idUser
        ');

        $req->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $req->execute();

        $donnees = $req->fetch(PDO::FETCH_ASSOC);
        return (int) $donnees['nbCommentaires'];
    }

    public function delete($idUser){
        $req = $this->bdd->prepare('
            DELETE FROM users
            WHERE id_user = :idUser
        ');

        $req->bindValue(':idUser', $idUser, PDO::PARAM_INT);
        $req->execute();
    }
}

?>
