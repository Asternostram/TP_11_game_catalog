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
    Les visiteurs et utilisateurs non administrateurs ne doivent pas accéder
    aux écrans de gestion.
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

function adminSetFlash($type, $message){
    if ($type === 'success') {
        $_SESSION['flash_success'] = $message;
    } else {
        $_SESSION['flash_error'] = $message;
    }
}

function adminRedirect($action){
    header('Location: ' . BASE_URL . 'index.php?controller=admin&action=' . $action);
    exit;
}

function adminRequirePost(){
    /*
        Les actions d'écriture doivent venir d'un formulaire.
        Un accès direct depuis l'URL ne remplit pas $_POST : on bloque donc
        le traitement avant de lire les champs attendus.
    */
    if (empty($_POST)) {
        http_response_code(405);
        echo "Erreur 405 : méthode non autorisée.";
        exit;
    }
}

/*
    Fonctions de lecture des entrées.

    Elles évitent de répéter les mêmes vérifications dans chaque action :
    - isset() confirme que le champ existe ;
    - filter_var() valide les identifiants numériques ;
    - trim() nettoie les chaînes avant les contrôles métier.
*/
function adminGetIntFromGet($name){
    if (!isset($_GET[$name])) {
        return false;
    }

    return filter_var($_GET[$name], FILTER_VALIDATE_INT);
}

function adminGetIntFromPost($name){
    if (!isset($_POST[$name])) {
        return false;
    }

    return filter_var($_POST[$name], FILTER_VALIDATE_INT);
}

function adminCleanTextFromPost($name){
    if (!isset($_POST[$name])) {
        return null;
    }

    return trim($_POST[$name]);
}

/*
    Lit une liste d'identifiants envoyée par un formulaire.

    Les relations d'un jeu arrivent sous forme de tableaux : genres[],
    themes[] ou plateformes[]. Chaque valeur est validée comme entier positif,
    puis les doublons sont retirés avant l'appel aux managers.
*/
function adminReadIdArray($name){
    if (!isset($_POST[$name]) || !is_array($_POST[$name])) {
        return [];
    }

    $ids = [];

    foreach ($_POST[$name] as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT);

        if ($id !== false && $id > 0 && !in_array($id, $ids)) {
            $ids[] = $id;
        }
    }

    return $ids;
}

/*
    Reconstruit le tableau des prix à partir des champs du formulaire de jeu.

    Le formulaire envoie deux informations complémentaires :
    - distributeurs[] indique quels distributeurs sont sélectionnés ;
    - prix[idDistributeur] contient le prix associé.

    On ne conserve un prix que si le distributeur a bien été sélectionné
    et si la valeur reçue est un nombre positif ou nul.
*/
function adminReadPricesByDistributeur(){
    $distributeurIds = adminReadIdArray('distributeurs');
    $prices = [];

    if (!isset($_POST['prix']) || !is_array($_POST['prix'])) {
        return $prices;
    }

    foreach ($distributeurIds as $idDistributeur) {
        if (!isset($_POST['prix'][$idDistributeur])) {
            continue;
        }

        $prix = filter_var($_POST['prix'][$idDistributeur], FILTER_VALIDATE_FLOAT);

        if ($prix !== false && $prix >= 0) {
            $prices[$idDistributeur] = $prix;
        }
    }

    return $prices;
}

/*
    Vérifie une date au format attendu par le champ HTML type="date".

    DateTime::createFromFormat() peut accepter certaines valeurs approchées.
    On reformate donc la date obtenue pour s'assurer qu'elle correspond
    exactement à la chaîne envoyée par le formulaire.
*/
function adminIsValidDate($date){
    $dateObject = DateTime::createFromFormat('Y-m-d', $date);
    return $dateObject !== false && $dateObject->format('Y-m-d') === $date;
}

function adminDefaultGameImagePath(){
    return 'assets/img/games/default-cover.png';
}

/*
    Traite l'image envoyée depuis le formulaire de jeu.

    PHP stocke le fichier reçu dans $_FILES. On vérifie d'abord qu'un fichier
    a réellement été envoyé, puis on contrôle son format avant de le déplacer
    dans le dossier prévu avec move_uploaded_file().
*/
function adminUploadGameImage($fieldName, $currentPath = null){
    if ($currentPath === null || empty($currentPath)) {
        $currentPath = adminDefaultGameImagePath();
    }

    if (!isset($_FILES[$fieldName])) {
        return $currentPath;
    }

    if (!isset($_FILES[$fieldName]['error']) || is_array($_FILES[$fieldName]['error'])) {
        return false;
    }

    if ($_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $currentPath;
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if (!isset($_FILES[$fieldName]['tmp_name']) || !isset($_FILES[$fieldName]['size'])) {
        return false;
    }

    if ($_FILES[$fieldName]['size'] > 5 * 1024 * 1024) {
        return false;
    }

    $tmpName = $_FILES[$fieldName]['tmp_name'];

    if (!is_uploaded_file($tmpName)) {
        return false;
    }

    $imageInfo = getimagesize($tmpName);

    if ($imageInfo === false || !isset($imageInfo['mime'])) {
        return false;
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$imageInfo['mime']])) {
        return false;
    }

    $uploadDirectory = ROOT_PATH . '/assets/img/games/';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
        return false;
    }

    $extension = $allowedTypes[$imageInfo['mime']];
    $fileName = 'game_' . date('YmdHis') . '_' . uniqid() . '.' . $extension;
    $relativePath = 'assets/img/games/' . $fileName;

    if (!move_uploaded_file($tmpName, $uploadDirectory . $fileName)) {
        return false;
    }

    return $relativePath;
}

/*
    Supprime une ancienne image de jeu quand elle n'est plus utilisée.
    L'image par défaut est partagée par plusieurs fiches : elle n'est jamais supprimée.
*/
function adminDeleteGameImageFile($imagePath){
    if (empty($imagePath) || $imagePath === adminDefaultGameImagePath()) {
        return;
    }

    $imageDirectory = realpath(ROOT_PATH . '/assets/img/games');
    $imageFile = realpath(ROOT_PATH . '/' . $imagePath);

    if ($imageDirectory === false || $imageFile === false) {
        return;
    }

    $imageDirectory = rtrim($imageDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if (strpos($imageFile, $imageDirectory) !== 0) {
        return;
    }

    if (is_file($imageFile) && is_writable($imageFile)) {
        unlink($imageFile);
    }
}

/*
    Transforme une liste d'objets en liste d'identifiants.

    Cette préparation sert aux formulaires de modification : la vue reçoit
    uniquement les ids déjà associés afin de pré-sélectionner les bulles.
*/
function adminIdsFromObjects(array $items, string $getter){
    $ids = [];

    foreach ($items as $item) {
        $ids[] = $item->$getter();
    }

    return $ids;
}

$gameActions = [
    'games',
    'createGame',
    'storeGame',
    'editGame',
    'updateGame',
    'deleteGame'
];

$classificationActions = [
    'genres',
    'createGenre',
    'storeGenre',
    'editGenre',
    'updateGenre',
    'deleteGenre',
    'themes',
    'createTheme',
    'storeTheme',
    'editTheme',
    'updateTheme',
    'deleteTheme',
    'plateformes',
    'createPlateforme',
    'storePlateforme',
    'editPlateforme',
    'updatePlateforme',
    'deletePlateforme'
];

$actorActions = [
    'distributeurs',
    'createDistributeur',
    'storeDistributeur',
    'editDistributeur',
    'updateDistributeur',
    'deleteDistributeur',
    'nationalites',
    'createNationalite',
    'storeNationalite',
    'editNationalite',
    'updateNationalite',
    'deleteNationalite',
    'editeurs',
    'createEditeur',
    'storeEditeur',
    'editEditeur',
    'updateEditeur',
    'deleteEditeur',
    'developpeurs',
    'createDeveloppeur',
    'storeDeveloppeur',
    'editDeveloppeur',
    'updateDeveloppeur',
    'deleteDeveloppeur'
];

$communityActions = [
    'users',
    'createUser',
    'storeUser',
    'editUser',
    'updateUser',
    'deleteUser',
    'commentaires',
    'createCommentaire',
    'storeCommentaire',
    'editCommentaire',
    'updateCommentaire',
    'deleteCommentaire'
];

/*
    Le contrôleur admin reste le point d'entrée du back-office.
    Les actions sont ensuite réparties dans des fichiers spécialisés pour
    garder des blocs plus courts, sans modifier les routes existantes.
*/
if ($action === 'index') {
    require_once ROOT_PATH . '/views/admin/dashboard.view.php';
} elseif (in_array($action, $gameActions, true)) {
    require_once ROOT_PATH . '/controllers/admin/admin-game.controller.php';
} elseif (in_array($action, $classificationActions, true)) {
    require_once ROOT_PATH . '/controllers/admin/admin-classification.controller.php';
} elseif (in_array($action, $actorActions, true)) {
    require_once ROOT_PATH . '/controllers/admin/admin-actor.controller.php';
} elseif (in_array($action, $communityActions, true)) {
    require_once ROOT_PATH . '/controllers/admin/admin-community.controller.php';
} else {
    http_response_code(404);
    echo "Erreur 404 : action inconnue pour le back-office.";
}

?>
