<?php

if (!defined('ROOT_PATH')) {
    exit;
}

switch ($action) {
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

    case 'storeGame':
        adminRequirePost();

        $titre = adminCleanTextFromPost('titre');
        $description = adminCleanTextFromPost('description');
        $releaseDate = adminCleanTextFromPost('releaseDate');
        $idEditeur = adminGetIntFromPost('idEditeur');
        $idDeveloppeur = adminGetIntFromPost('idDeveloppeur');

        if (empty($titre) || empty($description) || empty($releaseDate)) {
            adminSetFlash('error', "Titre, description et date sont obligatoires.");
            adminRedirect('createGame');
        }

        if (!adminIsValidDate($releaseDate) || $idEditeur === false || $idEditeur <= 0 || $idDeveloppeur === false || $idDeveloppeur <= 0) {
            adminSetFlash('error', "Les données principales du jeu sont invalides.");
            adminRedirect('createGame');
        }

        $imagePath = adminUploadGameImage('imageFile', adminDefaultGameImagePath());

        if ($imagePath === false) {
            adminSetFlash('error', "L'image envoyée est invalide ou trop lourde.");
            adminRedirect('createGame');
        }

        $game = new Game([
            'titre' => $titre,
            'description' => $description,
            'releaseDate' => $releaseDate,
            'idEditeur' => $idEditeur,
            'idDeveloppeur' => $idDeveloppeur,
            'imagePath' => $imagePath
        ]);

        /*
            Le jeu et ses relations doivent rester cohérents.
            Si une seule synchronisation échoue, la transaction annule aussi
            l'insertion du jeu afin d'éviter une fiche partiellement enregistrée.
        */
        try {
            $bdd->beginTransaction();

            $idGame = (int) $gameManager->add($game);
            $genreManager->syncGameGenres($idGame, adminReadIdArray('genres'));
            $themeManager->syncGameThemes($idGame, adminReadIdArray('themes'));
            $plateformeManager->syncGamePlateformes($idGame, adminReadIdArray('plateformes'));
            $venduParManager->syncGamePrices($idGame, adminReadPricesByDistributeur());

            $bdd->commit();
            adminSetFlash('success', "Le jeu a bien été ajouté.");
        } catch (Exception $e) {
            if ($bdd->inTransaction()) {
                $bdd->rollBack();
            }

            adminDeleteGameImageFile($imagePath);
            adminSetFlash('error', "Impossible d'ajouter le jeu. Vérifiez les données saisies.");
        }

        adminRedirect('games');

    case 'editGame':
        $idGame = adminGetIntFromGet('id');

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

        /*
            Le formulaire de prix a besoin d'un accès direct par distributeur.
            On transforme donc la liste d'objets VenduPar en tableau indexé
            par id_distributeur pour pré-remplir chaque ligne existante.
        */
        foreach ($venduParManager->findByGame($idGame) as $vente) {
            $ventesByDistributeurId[$vente->getIdDistributeur()] = $vente->getPrix();
        }

        require_once ROOT_PATH . '/views/admin/game-form.view.php';
        break;

    case 'updateGame':
        adminRequirePost();

        $idGame = adminGetIntFromPost('idGame');
        $titre = adminCleanTextFromPost('titre');
        $description = adminCleanTextFromPost('description');
        $releaseDate = adminCleanTextFromPost('releaseDate');
        $idEditeur = adminGetIntFromPost('idEditeur');
        $idDeveloppeur = adminGetIntFromPost('idDeveloppeur');

        if ($idGame === false || $idGame <= 0 || empty($titre) || empty($description) || empty($releaseDate)) {
            adminSetFlash('error', "Le formulaire de jeu est incomplet.");
            adminRedirect('games');
        }

        if (!adminIsValidDate($releaseDate) || $idEditeur === false || $idEditeur <= 0 || $idDeveloppeur === false || $idDeveloppeur <= 0) {
            adminSetFlash('error', "Les données principales du jeu sont invalides.");
            adminRedirect('editGame&id=' . $idGame);
        }

        $currentGame = $gameManager->getById($idGame);

        if ($currentGame === null) {
            adminSetFlash('error', "Jeu introuvable.");
            adminRedirect('games');
        }

        $imagePath = adminUploadGameImage('imageFile', $currentGame->getImagePath());

        if ($imagePath === false) {
            adminSetFlash('error', "L'image envoyée est invalide ou trop lourde.");
            adminRedirect('editGame&id=' . $idGame);
        }

        $imageWasChanged = ($imagePath !== $currentGame->getImagePath());

        $game = new Game([
            'idGame' => $idGame,
            'titre' => $titre,
            'description' => $description,
            'releaseDate' => $releaseDate,
            'idEditeur' => $idEditeur,
            'idDeveloppeur' => $idDeveloppeur,
            'imagePath' => $imagePath
        ]);

        /*
            La modification suit la même logique que la création :
            les données principales du jeu et ses tables de liaison sont
            mises à jour dans une seule transaction.
        */
        try {
            $bdd->beginTransaction();

            $gameManager->update($game);
            $genreManager->syncGameGenres($idGame, adminReadIdArray('genres'));
            $themeManager->syncGameThemes($idGame, adminReadIdArray('themes'));
            $plateformeManager->syncGamePlateformes($idGame, adminReadIdArray('plateformes'));
            $venduParManager->syncGamePrices($idGame, adminReadPricesByDistributeur());

            $bdd->commit();

            if ($imageWasChanged) {
                adminDeleteGameImageFile($currentGame->getImagePath());
            }

            adminSetFlash('success', "Le jeu a bien été modifié.");
        } catch (Exception $e) {
            if ($bdd->inTransaction()) {
                $bdd->rollBack();
            }

            if ($imageWasChanged) {
                adminDeleteGameImageFile($imagePath);
            }

            adminSetFlash('error', "Impossible de modifier le jeu. Vérifiez les données saisies.");
        }

        adminRedirect('games');

    case 'deleteGame':
        adminRequirePost();
        $idGame = adminGetIntFromPost('idGame');

        if ($idGame === false || $idGame <= 0) {
            adminSetFlash('error', "Identifiant de jeu invalide.");
            adminRedirect('games');
        }

        $game = $gameManager->getById($idGame);

        if ($game === null) {
            adminSetFlash('error', "Jeu introuvable.");
            adminRedirect('games');
        }

        try {
            $gameManager->delete($idGame);
            adminDeleteGameImageFile($game->getImagePath());
            adminSetFlash('success', "Le jeu a bien été supprimé.");
        } catch (Exception $e) {
            adminSetFlash('error', "Impossible de supprimer ce jeu.");
        }

        adminRedirect('games');

}

?>
