<?php

if (!defined('ROOT_PATH')) {
    exit;
}

switch ($action) {
    case 'genres':
        $genres = $genreManager->getAll();
        require_once ROOT_PATH . '/views/admin/genre-list.view.php';
        break;

    case 'createGenre':
        $formMode = 'create';
        $genre = null;
        require_once ROOT_PATH . '/views/admin/genre-form.view.php';
        break;

    case 'storeGenre':
        adminRequirePost();
        $libGenre = adminCleanTextFromPost('libGenre');

        if (empty($libGenre)) {
            adminSetFlash('error', "Le libellé du genre est obligatoire.");
            adminRedirect('createGenre');
        }

        $genreManager->add(new Genre(['libGenre' => $libGenre]));
        adminSetFlash('success', "Le genre a bien été ajouté.");
        adminRedirect('genres');

    case 'editGenre':
        $idGenre = adminGetIntFromGet('id');
        $genre = ($idGenre !== false && $idGenre > 0) ? $genreManager->getById($idGenre) : null;

        if ($genre === null) {
            http_response_code(404);
            echo "Erreur 404 : genre introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/genre-form.view.php';
        break;

    case 'updateGenre':
        adminRequirePost();
        $idGenre = adminGetIntFromPost('idGenre');
        $libGenre = adminCleanTextFromPost('libGenre');

        if ($idGenre === false || $idGenre <= 0 || empty($libGenre)) {
            adminSetFlash('error', "Le formulaire du genre est incomplet.");
            adminRedirect('genres');
        }

        $genreManager->update(new Genre(['idGenre' => $idGenre, 'libGenre' => $libGenre]));
        adminSetFlash('success', "Le genre a bien été modifié.");
        adminRedirect('genres');

    case 'deleteGenre':
        adminRequirePost();
        $idGenre = adminGetIntFromPost('idGenre');

        if ($idGenre === false || $idGenre <= 0) {
            adminSetFlash('error', "Identifiant de genre invalide.");
            adminRedirect('genres');
        }

        if ($genreManager->countGamesByGenre($idGenre) > 0) {
            adminSetFlash('error', "Impossible de supprimer ce genre : il est encore associé à un ou plusieurs jeux.");
            adminRedirect('genres');
        }

        $genreManager->delete($idGenre);
        adminSetFlash('success', "Le genre a bien été supprimé.");
        adminRedirect('genres');

    case 'themes':
        $themes = $themeManager->getAll();
        require_once ROOT_PATH . '/views/admin/theme-list.view.php';
        break;

    case 'createTheme':
        $formMode = 'create';
        $theme = null;
        require_once ROOT_PATH . '/views/admin/theme-form.view.php';
        break;

    case 'storeTheme':
        adminRequirePost();
        $libTheme = adminCleanTextFromPost('libTheme');

        if (empty($libTheme)) {
            adminSetFlash('error', "Le libellé du thème est obligatoire.");
            adminRedirect('createTheme');
        }

        $themeManager->add(new Theme(['libTheme' => $libTheme]));
        adminSetFlash('success', "Le thème a bien été ajouté.");
        adminRedirect('themes');

    case 'editTheme':
        $idTheme = adminGetIntFromGet('id');
        $theme = ($idTheme !== false && $idTheme > 0) ? $themeManager->getById($idTheme) : null;

        if ($theme === null) {
            http_response_code(404);
            echo "Erreur 404 : thème introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/theme-form.view.php';
        break;

    case 'updateTheme':
        adminRequirePost();
        $idTheme = adminGetIntFromPost('idTheme');
        $libTheme = adminCleanTextFromPost('libTheme');

        if ($idTheme === false || $idTheme <= 0 || empty($libTheme)) {
            adminSetFlash('error', "Le formulaire du thème est incomplet.");
            adminRedirect('themes');
        }

        $themeManager->update(new Theme(['idTheme' => $idTheme, 'libTheme' => $libTheme]));
        adminSetFlash('success', "Le thème a bien été modifié.");
        adminRedirect('themes');

    case 'deleteTheme':
        adminRequirePost();
        $idTheme = adminGetIntFromPost('idTheme');

        if ($idTheme === false || $idTheme <= 0) {
            adminSetFlash('error', "Identifiant de thème invalide.");
            adminRedirect('themes');
        }

        if ($themeManager->countGamesByTheme($idTheme) > 0) {
            adminSetFlash('error', "Impossible de supprimer ce thème : il est encore associé à un ou plusieurs jeux.");
            adminRedirect('themes');
        }

        $themeManager->delete($idTheme);
        adminSetFlash('success', "Le thème a bien été supprimé.");
        adminRedirect('themes');

    case 'plateformes':
        $plateformes = $plateformeManager->getAll();
        require_once ROOT_PATH . '/views/admin/plateforme-list.view.php';
        break;

    case 'createPlateforme':
        $formMode = 'create';
        $plateforme = null;
        require_once ROOT_PATH . '/views/admin/plateforme-form.view.php';
        break;

    case 'storePlateforme':
        adminRequirePost();
        $libPlateforme = adminCleanTextFromPost('libPlateforme');

        if (empty($libPlateforme)) {
            adminSetFlash('error', "Le libellé de la plateforme est obligatoire.");
            adminRedirect('createPlateforme');
        }

        $plateformeManager->add(new Plateforme(['libPlateforme' => $libPlateforme]));
        adminSetFlash('success', "La plateforme a bien été ajoutée.");
        adminRedirect('plateformes');

    case 'editPlateforme':
        $idPlateforme = adminGetIntFromGet('id');
        $plateforme = ($idPlateforme !== false && $idPlateforme > 0) ? $plateformeManager->getById($idPlateforme) : null;

        if ($plateforme === null) {
            http_response_code(404);
            echo "Erreur 404 : plateforme introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/plateforme-form.view.php';
        break;

    case 'updatePlateforme':
        adminRequirePost();
        $idPlateforme = adminGetIntFromPost('idPlateforme');
        $libPlateforme = adminCleanTextFromPost('libPlateforme');

        if ($idPlateforme === false || $idPlateforme <= 0 || empty($libPlateforme)) {
            adminSetFlash('error', "Le formulaire de la plateforme est incomplet.");
            adminRedirect('plateformes');
        }

        $plateformeManager->update(new Plateforme(['idPlateforme' => $idPlateforme, 'libPlateforme' => $libPlateforme]));
        adminSetFlash('success', "La plateforme a bien été modifiée.");
        adminRedirect('plateformes');

    case 'deletePlateforme':
        adminRequirePost();
        $idPlateforme = adminGetIntFromPost('idPlateforme');

        if ($idPlateforme === false || $idPlateforme <= 0) {
            adminSetFlash('error', "Identifiant de plateforme invalide.");
            adminRedirect('plateformes');
        }

        if ($plateformeManager->countGamesByPlateforme($idPlateforme) > 0) {
            adminSetFlash('error', "Impossible de supprimer cette plateforme : elle est encore associée à un ou plusieurs jeux.");
            adminRedirect('plateformes');
        }

        $plateformeManager->delete($idPlateforme);
        adminSetFlash('success', "La plateforme a bien été supprimée.");
        adminRedirect('plateformes');

}

?>
