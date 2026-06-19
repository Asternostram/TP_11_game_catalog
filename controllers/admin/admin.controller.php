<?php

require_once ROOT_PATH . '/models/managers/commentaire.manager.php';
require_once ROOT_PATH . '/models/managers/developpeur.manager.php';
require_once ROOT_PATH . '/models/managers/distributeur.manager.php';
require_once ROOT_PATH . '/models/managers/editeur.manager.php';
require_once ROOT_PATH . '/models/managers/game.manager.php';
require_once ROOT_PATH . '/models/managers/genre.manager.php';
require_once ROOT_PATH . '/models/managers/nationalite.manager.php';
require_once ROOT_PATH . '/models/managers/plateforme.manager.php';
require_once ROOT_PATH . '/models/managers/theme.manager.php';
require_once ROOT_PATH . '/models/managers/user.manager.php';
require_once ROOT_PATH . '/models/managers/venduPar.manager.php';

/*
    Contrôleur du back-office.

    Toute la zone d'administration est protégée ici.
    Un visiteur ou un utilisateur connecté non administrateur ne doit pas pouvoir
    accéder aux écrans de gestion.
*/
if (!isset($_SESSION['user']) || $_SESSION['user']['admin'] != 1) {
    http_response_code(403);
    echo "Erreur 403 : accès réservé aux administrateurs.";
    exit;
}

$commentaireManager = new CommentaireManager($bdd);
$developpeurManager = new DeveloppeurManager($bdd);
$distributeurManager = new DistributeurManager($bdd);
$editeurManager = new EditeurManager($bdd);
$gameManager = new GameManager($bdd);
$genreManager = new GenreManager($bdd);
$nationaliteManager = new NationaliteManager($bdd);
$plateformeManager = new PlateformeManager($bdd);
$themeManager = new ThemeManager($bdd);
$userManager = new UserManager($bdd);
$venduParManager = new VenduParManager($bdd);

/*
    Petite fonction de confort pour les vues de modification.
    Elle recherche un objet dans une collection déjà chargée, à partir du nom
    du getter qui retourne son identifiant.
*/
function adminFindObjectById(array $items, string $getter, int $id){
    foreach ($items as $item) {
        if ($item->$getter() == $id) {
            return $item;
        }
    }

    return null;
}

function adminIdsFromObjects(array $items, string $getter){
    $ids = [];

    foreach ($items as $item) {
        $ids[] = $item->$getter();
    }

    return $ids;
}

switch ($action) {
    case 'index':
        require_once ROOT_PATH . '/views/admin/dashboard.view.php';
        break;

    case 'games':
        $games = $gameManager->getAll();
        $editeursById = $editeurManager->getAllById();
        $developpeursById = $developpeurManager->getAllById();
        $prixMinByGameId = $venduParManager->getMinPricesByGameId();

        require_once ROOT_PATH . '/views/admin/game-list.view.php';
        break;

    case 'createGame':
        $formMode = 'create';
        $game = null;
        $editeurs = $editeurManager->getAll();
        $developpeurs = $developpeurManager->getAll();
        $genres = $genreManager->getAll();
        $themes = $themeManager->getAll();
        $plateformes = $plateformeManager->getAll();
        $distributeurs = $distributeurManager->getAll();
        $selectedGenreIds = [];
        $selectedThemeIds = [];
        $selectedPlateformeIds = [];
        $ventesByDistributeurId = [];

        require_once ROOT_PATH . '/views/admin/game-form.view.php';
        break;

    case 'editGame':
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

        $formMode = 'edit';
        $editeurs = $editeurManager->getAll();
        $developpeurs = $developpeurManager->getAll();
        $genres = $genreManager->getAll();
        $themes = $themeManager->getAll();
        $plateformes = $plateformeManager->getAll();
        $distributeurs = $distributeurManager->getAll();
        $selectedGenreIds = adminIdsFromObjects($genreManager->findByGame($idGame), 'getIdGenre');
        $selectedThemeIds = adminIdsFromObjects($themeManager->findByGame($idGame), 'getIdTheme');
        $selectedPlateformeIds = adminIdsFromObjects($plateformeManager->findByGame($idGame), 'getIdPlateforme');
        $ventesByDistributeurId = [];

        foreach ($venduParManager->findByGame($idGame) as $vente) {
            $ventesByDistributeurId[$vente->getIdDistributeur()] = $vente->getPrix();
        }

        require_once ROOT_PATH . '/views/admin/game-form.view.php';
        break;

    case 'genres':
        $genres = $genreManager->getAll();
        require_once ROOT_PATH . '/views/admin/genre-list.view.php';
        break;

    case 'createGenre':
        $formMode = 'create';
        $genre = null;
        require_once ROOT_PATH . '/views/admin/genre-form.view.php';
        break;

    case 'editGenre':
        $idGenre = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $genre = ($idGenre !== false && $idGenre > 0) ? adminFindObjectById($genreManager->getAll(), 'getIdGenre', $idGenre) : null;

        if ($genre === null) {
            http_response_code(404);
            echo "Erreur 404 : genre introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/genre-form.view.php';
        break;

    case 'themes':
        $themes = $themeManager->getAll();
        require_once ROOT_PATH . '/views/admin/theme-list.view.php';
        break;

    case 'createTheme':
        $formMode = 'create';
        $theme = null;
        require_once ROOT_PATH . '/views/admin/theme-form.view.php';
        break;

    case 'editTheme':
        $idTheme = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $theme = ($idTheme !== false && $idTheme > 0) ? adminFindObjectById($themeManager->getAll(), 'getIdTheme', $idTheme) : null;

        if ($theme === null) {
            http_response_code(404);
            echo "Erreur 404 : thème introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/theme-form.view.php';
        break;

    case 'plateformes':
        $plateformes = $plateformeManager->getAll();
        require_once ROOT_PATH . '/views/admin/plateforme-list.view.php';
        break;

    case 'createPlateforme':
        $formMode = 'create';
        $plateforme = null;
        require_once ROOT_PATH . '/views/admin/plateforme-form.view.php';
        break;

    case 'editPlateforme':
        $idPlateforme = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $plateforme = ($idPlateforme !== false && $idPlateforme > 0) ? adminFindObjectById($plateformeManager->getAll(), 'getIdPlateforme', $idPlateforme) : null;

        if ($plateforme === null) {
            http_response_code(404);
            echo "Erreur 404 : plateforme introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/plateforme-form.view.php';
        break;

    case 'distributeurs':
        $distributeurs = $distributeurManager->getAll();
        require_once ROOT_PATH . '/views/admin/distributeur-list.view.php';
        break;

    case 'createDistributeur':
        $formMode = 'create';
        $distributeur = null;
        require_once ROOT_PATH . '/views/admin/distributeur-form.view.php';
        break;

    case 'editDistributeur':
        $idDistributeur = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $distributeur = ($idDistributeur !== false && $idDistributeur > 0) ? adminFindObjectById($distributeurManager->getAll(), 'getIdDistributeur', $idDistributeur) : null;

        if ($distributeur === null) {
            http_response_code(404);
            echo "Erreur 404 : distributeur introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/distributeur-form.view.php';
        break;

    case 'editeurs':
        $editeurs = $editeurManager->getAll();
        $nationalitesById = $nationaliteManager->getAllById();
        require_once ROOT_PATH . '/views/admin/editeur-list.view.php';
        break;

    case 'createEditeur':
        $formMode = 'create';
        $editeur = null;
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/editeur-form.view.php';
        break;

    case 'editEditeur':
        $idEditeur = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $editeur = ($idEditeur !== false && $idEditeur > 0) ? adminFindObjectById($editeurManager->getAll(), 'getIdEditeur', $idEditeur) : null;

        if ($editeur === null) {
            http_response_code(404);
            echo "Erreur 404 : éditeur introuvable.";
            break;
        }

        $formMode = 'edit';
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/editeur-form.view.php';
        break;

    case 'developpeurs':
        $developpeurs = $developpeurManager->getAll();
        $nationalitesById = $nationaliteManager->getAllById();
        require_once ROOT_PATH . '/views/admin/developpeur-list.view.php';
        break;

    case 'createDeveloppeur':
        $formMode = 'create';
        $developpeur = null;
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/developpeur-form.view.php';
        break;

    case 'editDeveloppeur':
        $idDeveloppeur = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $developpeur = ($idDeveloppeur !== false && $idDeveloppeur > 0) ? adminFindObjectById($developpeurManager->getAll(), 'getIdDeveloppeur', $idDeveloppeur) : null;

        if ($developpeur === null) {
            http_response_code(404);
            echo "Erreur 404 : développeur introuvable.";
            break;
        }

        $formMode = 'edit';
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/developpeur-form.view.php';
        break;

    case 'nationalites':
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/nationalite-list.view.php';
        break;

    case 'createNationalite':
        $formMode = 'create';
        $nationalite = null;
        require_once ROOT_PATH . '/views/admin/nationalite-form.view.php';
        break;

    case 'editNationalite':
        $idPays = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $nationalite = ($idPays !== false && $idPays > 0) ? adminFindObjectById($nationaliteManager->getAll(), 'getIdPays', $idPays) : null;

        if ($nationalite === null) {
            http_response_code(404);
            echo "Erreur 404 : nationalité introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/nationalite-form.view.php';
        break;

    case 'users':
        $users = $userManager->getAll();
        require_once ROOT_PATH . '/views/admin/user-list.view.php';
        break;

    case 'createUser':
        $formMode = 'create';
        $user = null;
        require_once ROOT_PATH . '/views/admin/user-form.view.php';
        break;

    case 'editUser':
        $idUser = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
        $user = ($idUser !== false && $idUser > 0) ? adminFindObjectById($userManager->getAll(), 'getIdUser', $idUser) : null;

        if ($user === null) {
            http_response_code(404);
            echo "Erreur 404 : utilisateur introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/user-form.view.php';
        break;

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

    case 'editCommentaire':
        $idUser = isset($_GET['idUser']) ? filter_var($_GET['idUser'], FILTER_VALIDATE_INT) : false;
        $idGame = isset($_GET['idGame']) ? filter_var($_GET['idGame'], FILTER_VALIDATE_INT) : false;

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
    case 'storeGenre':
        /*
            L'ajout d'un genre doit venir d'un formulaire envoyé en POST.
        */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Erreur 405 : méthode non autorisée.";
            break;
        }

        if (!isset($_POST['libGenre'])) {
            http_response_code(400);
            echo "Erreur 400 : formulaire incomplet.";
            break;
        }

        $libGenre = trim($_POST['libGenre']);

        if (empty($libGenre)) {
            http_response_code(400);
            echo "Erreur 400 : le libellé du genre est obligatoire.";
            break;
        }

        $genre = new Genre([
            'libGenre' => $libGenre
        ]);

        $genreManager->add($genre);

        header('Location: ' . BASE_URL . 'index.php?controller=admin&action=genres');
        exit;
    case 'updateGenre':
        /*
            Modifie un genre existant.
        */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Erreur 405 : méthode non autorisée.";
            break;
        }

        if (!isset($_POST['idGenre']) || !isset($_POST['libGenre'])) {
            http_response_code(400);
            echo "Erreur 400 : formulaire incomplet.";
            break;
        }

        $idGenre = filter_var($_POST['idGenre'], FILTER_VALIDATE_INT);
        $libGenre = trim($_POST['libGenre']);

        if ($idGenre === false || $idGenre <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de genre invalide.";
            break;
        }

        if (empty($libGenre)) {
            http_response_code(400);
            echo "Erreur 400 : le libellé du genre est obligatoire.";
            break;
        }

        $genre = new Genre([
            'idGenre' => $idGenre,
            'libGenre' => $libGenre
        ]);

        $genreManager->update($genre);

        header('Location: ' . BASE_URL . 'index.php?controller=admin&action=genres');
        exit;

    case 'deleteGenre':
        /*
            La suppression doit venir d'un formulaire POST.
            On évite ainsi qu'un simple lien ou une URL déclenche une suppression.
        */
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Erreur 405 : méthode non autorisée.";
            break;
        }

        if (!isset($_POST['idGenre'])) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de genre manquant.";
            break;
        }

        $idGenre = filter_var($_POST['idGenre'], FILTER_VALIDATE_INT);

        if ($idGenre === false || $idGenre <= 0) {
            http_response_code(400);
            echo "Erreur 400 : identifiant de genre invalide.";
            break;
        }

        $genreManager->delete($idGenre);

        header('Location: ' . BASE_URL . 'index.php?controller=admin&action=genres');
        exit;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le back-office.";
        break;
}

?>
