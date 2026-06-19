<?php

if (!defined('ROOT_PATH')) {
    exit;
}

switch ($action) {
    case 'users':
        $users = $userManager->getAll();
        require_once ROOT_PATH . '/views/admin/user-list.view.php';
        break;

    case 'createUser':
        $formMode = 'create';
        $user = null;
        require_once ROOT_PATH . '/views/admin/user-form.view.php';
        break;

    case 'storeUser':
        adminRequirePost();
        $prenom = adminCleanTextFromPost('prenom');
        $nom = adminCleanTextFromPost('nom');
        $mail = adminCleanTextFromPost('mail');
        $password = $_POST['password'] ?? '';
        $admin = adminGetIntFromPost('admin');

        if (empty($prenom) || empty($nom) || !filter_var($mail, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || ($admin !== 0 && $admin !== 1)) {
            adminSetFlash('error', "Le formulaire utilisateur est incomplet ou invalide.");
            adminRedirect('createUser');
        }

        if ($userManager->findByMail($mail) !== null) {
            adminSetFlash('error', "Cette adresse mail est déjà utilisée.");
            adminRedirect('createUser');
        }

        $userManager->add(new User([
            'prenom' => $prenom,
            'nom' => $nom,
            'mail' => $mail,
            'passHash' => password_hash($password, PASSWORD_DEFAULT),
            'admin' => $admin
        ]));

        adminSetFlash('success', "L'utilisateur a bien été ajouté.");
        adminRedirect('users');

    case 'editUser':
        $idUser = adminGetIntFromGet('id');
        $user = ($idUser !== false && $idUser > 0) ? $userManager->getById($idUser) : null;

        if ($user === null) {
            http_response_code(404);
            echo "Erreur 404 : utilisateur introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/user-form.view.php';
        break;

    case 'updateUser':
        adminRequirePost();
        $idUser = adminGetIntFromPost('idUser');
        $prenom = adminCleanTextFromPost('prenom');
        $nom = adminCleanTextFromPost('nom');
        $mail = adminCleanTextFromPost('mail');
        $password = $_POST['password'] ?? '';
        $admin = adminGetIntFromPost('admin');

        if ($idUser === false || $idUser <= 0 || empty($prenom) || empty($nom) || !filter_var($mail, FILTER_VALIDATE_EMAIL) || ($admin !== 0 && $admin !== 1)) {
            adminSetFlash('error', "Le formulaire utilisateur est incomplet ou invalide.");
            adminRedirect('users');
        }

        $existingUser = $userManager->findByMail($mail);

        if ($existingUser !== null && $existingUser->getIdUser() != $idUser) {
            adminSetFlash('error', "Cette adresse mail est déjà utilisée.");
            adminRedirect('editUser&id=' . $idUser);
        }

        $data = [
            'idUser' => $idUser,
            'prenom' => $prenom,
            'nom' => $nom,
            'mail' => $mail,
            'admin' => $admin
        ];

        $updatePassword = !empty($password);

        if ($updatePassword) {
            if (strlen($password) < 8) {
                adminSetFlash('error', "Le mot de passe doit contenir au moins 8 caractères.");
                adminRedirect('editUser&id=' . $idUser);
            }

            $data['passHash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userManager->update(new User($data), $updatePassword);
        adminSetFlash('success', "L'utilisateur a bien été modifié.");
        adminRedirect('users');

    case 'deleteUser':
        adminRequirePost();
        $idUser = adminGetIntFromPost('idUser');

        if ($idUser === false || $idUser <= 0) {
            adminSetFlash('error', "Identifiant utilisateur invalide.");
            adminRedirect('users');
        }

        if ($idUser == $_SESSION['user']['idUser']) {
            adminSetFlash('error', "Vous ne pouvez pas supprimer votre propre compte administrateur.");
            adminRedirect('users');
        }

        if ($userManager->countCommentairesByUser($idUser) > 0) {
            adminSetFlash('error', "Impossible de supprimer cet utilisateur : il possède encore des commentaires.");
            adminRedirect('users');
        }

        $userManager->delete($idUser);
        adminSetFlash('success', "L'utilisateur a bien été supprimé.");
        adminRedirect('users');

    case 'commentaires':
        $commentaires = $commentaireManager->getAll();
        $usersById = $userManager->getAllById();
        $gamesById = $gameManager->getAllById();
        require_once ROOT_PATH . '/views/admin/commentaire-list.view.php';
        break;

    case 'createCommentaire':
        $formMode = 'create';
        $commentaire = null;
        $users = $userManager->getAll();
        $games = $gameManager->getAll();
        require_once ROOT_PATH . '/views/admin/commentaire-form.view.php';
        break;

    case 'storeCommentaire':
        adminRequirePost();
        $idUser = adminGetIntFromPost('idUser');
        $idGame = adminGetIntFromPost('idGame');
        $note = adminGetIntFromPost('note');
        $commentaireText = adminCleanTextFromPost('commentaire');

        if ($idUser === false || $idUser <= 0 || $idGame === false || $idGame <= 0 || $note === false || $note < 0 || $note > 20 || empty($commentaireText)) {
            adminSetFlash('error', "Le formulaire de commentaire est incomplet ou invalide.");
            adminRedirect('createCommentaire');
        }

        if ($commentaireManager->findByUserAndGame($idUser, $idGame) !== null) {
            adminSetFlash('error', "Cet utilisateur a déjà commenté ce jeu.");
            adminRedirect('createCommentaire');
        }

        $commentaireManager->add(new Commentaire([
            'idUser' => $idUser,
            'idGame' => $idGame,
            'note' => $note,
            'commentaire' => $commentaireText
        ]));

        adminSetFlash('success', "Le commentaire a bien été ajouté.");
        adminRedirect('commentaires');

    case 'editCommentaire':
        $idUser = adminGetIntFromGet('idUser');
        $idGame = adminGetIntFromGet('idGame');

        if ($idUser === false || $idUser <= 0 || $idGame === false || $idGame <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiants de commentaire invalides.";
            break;
        }

        $commentaire = $commentaireManager->findByUserAndGame($idUser, $idGame);

        if ($commentaire === null) {
            http_response_code(404);
            echo "Erreur 404 : commentaire introuvable.";
            break;
        }

        $formMode = 'edit';
        $users = $userManager->getAll();
        $games = $gameManager->getAll();
        require_once ROOT_PATH . '/views/admin/commentaire-form.view.php';
        break;

    case 'updateCommentaire':
        adminRequirePost();
        $idUser = adminGetIntFromPost('idUser');
        $idGame = adminGetIntFromPost('idGame');
        $note = adminGetIntFromPost('note');
        $commentaireText = adminCleanTextFromPost('commentaire');

        if ($idUser === false || $idUser <= 0 || $idGame === false || $idGame <= 0 || $note === false || $note < 0 || $note > 20 || empty($commentaireText)) {
            adminSetFlash('error', "Le formulaire de commentaire est incomplet ou invalide.");
            adminRedirect('commentaires');
        }

        $commentaireManager->update(new Commentaire([
            'idUser' => $idUser,
            'idGame' => $idGame,
            'note' => $note,
            'commentaire' => $commentaireText
        ]));

        adminSetFlash('success', "Le commentaire a bien été modifié.");
        adminRedirect('commentaires');

    case 'deleteCommentaire':
        adminRequirePost();
        $idUser = adminGetIntFromPost('idUser');
        $idGame = adminGetIntFromPost('idGame');

        if ($idUser === false || $idUser <= 0 || $idGame === false || $idGame <= 0) {
            adminSetFlash('error', "Identifiants de commentaire invalides.");
            adminRedirect('commentaires');
        }

        $commentaireManager->delete($idUser, $idGame);
        adminSetFlash('success', "Le commentaire a bien été supprimé.");
        adminRedirect('commentaires');

}

?>
