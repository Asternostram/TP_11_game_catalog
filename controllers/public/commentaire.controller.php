<?php

require_once ROOT_PATH . '/models/managers/commentaire.manager.php';

$commentaireManager = new CommentaireManager($bdd);

switch ($action) {
    case 'store':
        /*
            L'ajout d'un commentaire doit venir d'un formulaire envoyé en POST.
            On refuse donc l'accès si l'action est appelée directement depuis l'URL.
        */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Erreur 405 : méthode non autorisée.";
            break;
        }

        /*
            Seuls les utilisateurs connectés peuvent écrire un commentaire.
            Les visiteurs peuvent lire les commentaires, mais pas en ajouter.
        */
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
            exit;
        }

        /*
            On vérifie que les champs attendus existent bien dans $_POST.
            Cette étape évite de traiter un formulaire incomplet avant même la validation.
        */
        if (
            !isset($_POST['idGame']) ||
            !isset($_POST['note']) ||
            !isset($_POST['commentaire'])
        ) {
            http_response_code(400);
            echo "Erreur 400 : formulaire de commentaire incomplet.";
            break;
        }

        /*
            Les données viennent du formulaire.
            On vérifie l'id du jeu et la note avec filter_var().
            Le texte du commentaire est nettoyé avec trim() pour éviter les messages vides.
        */
        $idGame = filter_var($_POST['idGame'], FILTER_VALIDATE_INT);
        $note = filter_var($_POST['note'], FILTER_VALIDATE_INT);
        $commentaireText = trim($_POST['commentaire']);

        if ($idGame === false || $idGame <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de jeu invalide.";
            break;
        }

        if ($note === false || $note < 0 || $note > 20) {
            http_response_code(400);
            echo "Erreur 400 : la note doit être comprise entre 0 et 20.";
            break;
        }

        if (empty($commentaireText)) {
            http_response_code(400);
            echo "Erreur 400 : le commentaire ne peut pas être vide.";
            break;
        }

        $existingCommentaire = $commentaireManager->findByUserAndGame($_SESSION['user']['idUser'], $idGame);

        if ($existingCommentaire !== null) {
            http_response_code(400);
            echo "Erreur 400 : vous avez déjà commenté ce jeu.";
            break;
        }

        /*
            On construit un objet Commentaire avec les données validées.
            Le manager s'occupera ensuite de l'insertion SQL.
        */
        $commentaire = new Commentaire([
            'idUser' => $_SESSION['user']['idUser'],
            'idGame' => $idGame,
            'note' => $note,
            'commentaire' => $commentaireText
        ]);

        $commentaireManager->add($commentaire);

        /*
            Après insertion, on redirige vers la fiche du jeu.
            Cela évite de renvoyer le formulaire si l'utilisateur actualise la page.
        */
        header('Location: ' . BASE_URL . 'index.php?controller=game&action=show&id=' . $idGame);
        exit;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour les commentaires.";
        break;
}

?>
