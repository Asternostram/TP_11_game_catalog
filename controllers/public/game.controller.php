<?php

require_once ROOT_PATH . '/models/managers/game.manager.php';
require_once ROOT_PATH . '/models/managers/editeur.manager.php';
require_once ROOT_PATH . '/models/managers/developpeur.manager.php';
require_once ROOT_PATH . '/models/managers/nationalite.manager.php';
require_once ROOT_PATH . '/models/managers/genre.manager.php';
require_once ROOT_PATH . '/models/managers/theme.manager.php';
require_once ROOT_PATH . '/models/managers/plateforme.manager.php';
require_once ROOT_PATH . '/models/managers/distributeur.manager.php';
require_once ROOT_PATH . '/models/managers/venduPar.manager.php';
require_once ROOT_PATH . '/models/managers/commentaire.manager.php';
require_once ROOT_PATH . '/models/managers/user.manager.php';

/*
    Contrôleur public des jeux.

    Son rôle n'est pas d'exécuter directement du SQL, ni d'afficher du HTML.
    Il appelle les managers adaptés, récupère les données nécessaires,
    puis charge la vue correspondant à l'action demandée.
*/

$gameManager = new GameManager($bdd);
$editeurManager = new EditeurManager($bdd);
$developpeurManager = new DeveloppeurManager($bdd);
$nationaliteManager = new NationaliteManager($bdd);
$genreManager = new GenreManager($bdd);
$themeManager = new ThemeManager($bdd);
$plateformeManager = new PlateformeManager($bdd);
$distributeurManager = new DistributeurManager($bdd);
$venduParManager = new VenduParManager($bdd);
$commentaireManager = new CommentaireManager($bdd);
$userManager = new UserManager($bdd);

switch ($action) {
    case 'index':
    case 'list':
        /*
            Le catalogue affiche des objets Game simples.
            Le prix minimum est récupéré séparément, car il vient de la table vendu_par
            et ne fait pas partie des propriétés directes de la table game.
        */
        $games = $gameManager->getAll();
        $prixMinByGameId = $venduParManager->getMinPricesByGameId();

        require_once ROOT_PATH . '/views/public/game.view.php';
        break;

    case 'show':
        /*
            L'id du jeu vient de l'URL via $_GET.
            On vérifie d'abord que le paramètre existe avec isset().
            Ensuite, filter_var() vérifie que la valeur reçue correspond bien à un entier.
            Enfin, on refuse les valeurs inférieures ou égales à 0.
        */
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de jeu manquant.";
            break;
        }

        $idGame = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        if ($idGame === false || $idGame <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de jeu invalide.";
            break;
        }

        $game = $gameManager->getById($idGame);

        if ($game === null) {
            http_response_code(404);
            echo "Erreur 404 : jeu introuvable.";
            break;
        }

        /*
            La fiche détail rassemble plusieurs informations liées au jeu.
            Le contrôleur récupère ces données auprès des managers concernés,
            puis les transmet à la vue.
        */
        $editeursById = $editeurManager->getAllById();
        $developpeursById = $developpeurManager->getAllById();
        $nationalitesById = $nationaliteManager->getAllById();

        $editeur = $editeursById[$game->getIdEditeur()] ?? null;
        $developpeur = $developpeursById[$game->getIdDeveloppeur()] ?? null;

        $paysEditeur = null;
        $paysDeveloppeur = null;

        if ($editeur !== null && isset($nationalitesById[$editeur->getIdPays()])) {
            $paysEditeur = $nationalitesById[$editeur->getIdPays()];
        }

        if ($developpeur !== null && isset($nationalitesById[$developpeur->getIdPays()])) {
            $paysDeveloppeur = $nationalitesById[$developpeur->getIdPays()];
        }

        $genres = $genreManager->findByGame($idGame);
        $themes = $themeManager->findByGame($idGame);
        $plateformes = $plateformeManager->findByGame($idGame);

        $ventes = $venduParManager->findByGame($idGame);
        $distributeursById = $distributeurManager->getAllById();

        /*
            Les commentaires sont visibles sur la fiche détail.
            On récupère les commentaires liés au jeu, puis les utilisateurs indexés par id
            afin d'afficher le nom de l'auteur de chaque commentaire.
        */
        $commentaires = $commentaireManager->findByGame($idGame);
        $usersById = $userManager->getAllById();

        /*
            Si un utilisateur est connecté, on récupère éventuellement son commentaire
            pour ce jeu. La vue pourra ainsi afficher soit le formulaire d'ajout,
            soit les actions de modification/suppression sur son commentaire existant.
        */
        $currentUserCommentaire = null;

        if (isset($_SESSION['user'])) {
            $currentUserCommentaire = $commentaireManager->findByUserAndGame($_SESSION['user']['idUser'], $idGame);
        }

        require_once ROOT_PATH . '/views/public/game-detail.view.php';
        break;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le catalogue.";
        break;
}

?>
