<?php

/*
    Contrôleur du back-office.

    Pour le moment, le back-office sert surtout à vérifier la logique des droits.
    Seuls les utilisateurs connectés avec admin = 1 peuvent accéder à cette page.
*/

if (!isset($_SESSION['user']) || $_SESSION['user']['admin'] != 1) {
    http_response_code(403);
    echo "Erreur 403 : accès réservé aux administrateurs.";
    exit;
}

switch ($action) {
    case 'index':
        require_once ROOT_PATH . '/views/admin/dashboard.view.php';
        break;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le back-office.";
        break;
}

?>
