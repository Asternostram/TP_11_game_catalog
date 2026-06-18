<?php

require_once ROOT_PATH . '/models/managers/user.manager.php';

$userManager = new UserManager($bdd);

// Variable utilisée par la vue de connexion pour afficher un message d'erreur si besoin.
$error = null;

switch ($action) {
    case 'index':
    case 'login':
        require_once ROOT_PATH . '/views/public/login.view.php';
        break;

    case 'loginPost':
        /*
            Le formulaire de connexion envoie les données en POST.
            On vérifie donc que l'action est bien appelée via une requête POST,
            afin d'éviter de traiter une connexion depuis une simple URL.
        */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Erreur 405 : méthode non autorisée.";
            break;
        }

        /*
            On vérifie que les champs attendus existent bien dans $_POST.
            isset() ne valide pas leur contenu : il confirme seulement que le formulaire
            a bien envoyé les données nécessaires.
        */
        if (!isset($_POST['mail']) || !isset($_POST['password'])) {
            $error = "Adresse mail ou mot de passe invalide.";
            require_once ROOT_PATH . '/views/public/login.view.php';
            break;
        }

        /*
            On récupère les données envoyées par le formulaire.
            Le mail est nettoyé avec trim(), car les espaces en début/fin
            ne doivent pas empêcher une connexion valide.
        */
        $mail = trim($_POST['mail']);
        $password = $_POST['password'];

        /*
            FILTER_VALIDATE_EMAIL vérifie que le mail possède un format valide.
            On vérifie aussi que le mot de passe n'est pas vide avant de chercher
            l'utilisateur en base.
        */
        if (!filter_var($mail, FILTER_VALIDATE_EMAIL) || empty($password)) {
            $error = "Adresse mail ou mot de passe invalide.";
            require_once ROOT_PATH . '/views/public/login.view.php';
            break;
        }

        /*
            On recherche l'utilisateur correspondant au mail saisi.
            La méthode findByMail() utilise une requête préparée : le mail n'est
            pas concaténé directement dans le SQL.
        */
        $user = $userManager->findByMail($mail);

        /*
            Pour des raisons de sécurité, on garde le même message d'erreur
            que le mail soit inconnu ou que le mot de passe soit incorrect.
            Cela évite de donner une indication sur l'existence d'un compte.
        */
        if ($user === null || !password_verify($password, $user->getPassHash())) {
            $error = "Adresse mail ou mot de passe invalide.";
            require_once ROOT_PATH . '/views/public/login.view.php';
            break;
        }

        /*
            Régénère l'identifiant de session après connexion.
            C'est une sécurité contre la fixation de session.
        */
        session_regenerate_id(true);

        /*
            On stocke uniquement les informations utiles dans la session.
            On ne stocke jamais le mot de passe, ni le hash du mot de passe.
        */
        $_SESSION['user'] = [
            'idUser' => $user->getIdUser(),
            'mail' => $user->getMail(),
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'admin' => $user->getAdmin()
        ];

        header('Location: ' . BASE_URL . 'index.php?controller=game&action=list');
        exit;

    case 'logout':
        /*
            Déconnexion : on supprime les informations utilisateur de la session.
            Le reste de la session peut continuer d'exister si d'autres données
            y sont ajoutées plus tard.
        */
        unset($_SESSION['user']);

        header('Location: ' . BASE_URL . 'index.php?controller=home&action=index');
        exit;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour l'authentification.";
        break;
}

?>
