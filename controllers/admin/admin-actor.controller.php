<?php

if (!defined('ROOT_PATH')) {
    exit;
}

switch ($action) {
    case 'distributeurs':
        $distributeurs = $distributeurManager->getAll();
        require_once ROOT_PATH . '/views/admin/distributeur-list.view.php';
        break;

    case 'createDistributeur':
        $formMode = 'create';
        $distributeur = null;
        require_once ROOT_PATH . '/views/admin/distributeur-form.view.php';
        break;

    case 'storeDistributeur':
        adminRequirePost();
        $libDistrib = adminCleanTextFromPost('libDistrib');

        if (empty($libDistrib)) {
            adminSetFlash('error', "Le libellé du distributeur est obligatoire.");
            adminRedirect('createDistributeur');
        }

        $distributeurManager->add(new Distributeur(['libDistrib' => $libDistrib]));
        adminSetFlash('success', "Le distributeur a bien été ajouté.");
        adminRedirect('distributeurs');

    case 'editDistributeur':
        $idDistributeur = adminGetIntFromGet('id');
        $distributeur = ($idDistributeur !== false && $idDistributeur > 0) ? $distributeurManager->getById($idDistributeur) : null;

        if ($distributeur === null) {
            http_response_code(404);
            echo "Erreur 404 : distributeur introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/distributeur-form.view.php';
        break;

    case 'updateDistributeur':
        adminRequirePost();
        $idDistributeur = adminGetIntFromPost('idDistributeur');
        $libDistrib = adminCleanTextFromPost('libDistrib');

        if ($idDistributeur === false || $idDistributeur <= 0 || empty($libDistrib)) {
            adminSetFlash('error', "Le formulaire du distributeur est incomplet.");
            adminRedirect('distributeurs');
        }

        $distributeurManager->update(new Distributeur(['idDistributeur' => $idDistributeur, 'libDistrib' => $libDistrib]));
        adminSetFlash('success', "Le distributeur a bien été modifié.");
        adminRedirect('distributeurs');

    case 'deleteDistributeur':
        adminRequirePost();
        $idDistributeur = adminGetIntFromPost('idDistributeur');

        if ($idDistributeur === false || $idDistributeur <= 0) {
            adminSetFlash('error', "Identifiant de distributeur invalide.");
            adminRedirect('distributeurs');
        }

        if ($distributeurManager->countGamesByDistributeur($idDistributeur) > 0) {
            adminSetFlash('error', "Impossible de supprimer ce distributeur : il est encore utilisé par un ou plusieurs prix.");
            adminRedirect('distributeurs');
        }

        $distributeurManager->delete($idDistributeur);
        adminSetFlash('success', "Le distributeur a bien été supprimé.");
        adminRedirect('distributeurs');

    case 'nationalites':
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/nationalite-list.view.php';
        break;

    case 'createNationalite':
        $formMode = 'create';
        $nationalite = null;
        require_once ROOT_PATH . '/views/admin/nationalite-form.view.php';
        break;

    case 'storeNationalite':
        adminRequirePost();
        $pays = adminCleanTextFromPost('pays');

        if (empty($pays)) {
            adminSetFlash('error', "Le pays est obligatoire.");
            adminRedirect('createNationalite');
        }

        $nationaliteManager->add(new Nationalite(['pays' => $pays]));
        adminSetFlash('success', "La nationalité a bien été ajoutée.");
        adminRedirect('nationalites');

    case 'editNationalite':
        $idPays = adminGetIntFromGet('id');
        $nationalite = ($idPays !== false && $idPays > 0) ? $nationaliteManager->getById($idPays) : null;

        if ($nationalite === null) {
            http_response_code(404);
            echo "Erreur 404 : nationalité introuvable.";
            break;
        }

        $formMode = 'edit';
        require_once ROOT_PATH . '/views/admin/nationalite-form.view.php';
        break;

    case 'updateNationalite':
        adminRequirePost();
        $idPays = adminGetIntFromPost('idPays');
        $pays = adminCleanTextFromPost('pays');

        if ($idPays === false || $idPays <= 0 || empty($pays)) {
            adminSetFlash('error', "Le formulaire de nationalité est incomplet.");
            adminRedirect('nationalites');
        }

        $nationaliteManager->update(new Nationalite(['idPays' => $idPays, 'pays' => $pays]));
        adminSetFlash('success', "La nationalité a bien été modifiée.");
        adminRedirect('nationalites');

    case 'deleteNationalite':
        adminRequirePost();
        $idPays = adminGetIntFromPost('idPays');

        if ($idPays === false || $idPays <= 0) {
            adminSetFlash('error', "Identifiant de nationalité invalide.");
            adminRedirect('nationalites');
        }

        if ($nationaliteManager->countUsesByNationalite($idPays) > 0) {
            adminSetFlash('error', "Impossible de supprimer ce pays : il est encore utilisé par un éditeur ou un développeur.");
            adminRedirect('nationalites');
        }

        $nationaliteManager->delete($idPays);
        adminSetFlash('success', "La nationalité a bien été supprimée.");
        adminRedirect('nationalites');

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

    case 'storeEditeur':
        adminRequirePost();
        $nomEditeur = adminCleanTextFromPost('nomEditeur');
        $idPays = adminGetIntFromPost('idPays');

        if (empty($nomEditeur) || $idPays === false || $idPays <= 0) {
            adminSetFlash('error', "Le formulaire de l'éditeur est incomplet.");
            adminRedirect('createEditeur');
        }

        $editeurManager->add(new Editeur(['nomEditeur' => $nomEditeur, 'idPays' => $idPays]));
        adminSetFlash('success', "L'éditeur a bien été ajouté.");
        adminRedirect('editeurs');

    case 'editEditeur':
        $idEditeur = adminGetIntFromGet('id');
        $editeur = ($idEditeur !== false && $idEditeur > 0) ? $editeurManager->getById($idEditeur) : null;

        if ($editeur === null) {
            http_response_code(404);
            echo "Erreur 404 : éditeur introuvable.";
            break;
        }

        $formMode = 'edit';
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/editeur-form.view.php';
        break;

    case 'updateEditeur':
        adminRequirePost();
        $idEditeur = adminGetIntFromPost('idEditeur');
        $nomEditeur = adminCleanTextFromPost('nomEditeur');
        $idPays = adminGetIntFromPost('idPays');

        if ($idEditeur === false || $idEditeur <= 0 || empty($nomEditeur) || $idPays === false || $idPays <= 0) {
            adminSetFlash('error', "Le formulaire de l'éditeur est incomplet.");
            adminRedirect('editeurs');
        }

        $editeurManager->update(new Editeur(['idEditeur' => $idEditeur, 'nomEditeur' => $nomEditeur, 'idPays' => $idPays]));
        adminSetFlash('success', "L'éditeur a bien été modifié.");
        adminRedirect('editeurs');

    case 'deleteEditeur':
        adminRequirePost();
        $idEditeur = adminGetIntFromPost('idEditeur');

        if ($idEditeur === false || $idEditeur <= 0) {
            adminSetFlash('error', "Identifiant d'éditeur invalide.");
            adminRedirect('editeurs');
        }

        if ($editeurManager->countGamesByEditeur($idEditeur) > 0) {
            adminSetFlash('error', "Impossible de supprimer cet éditeur : il est encore utilisé par un ou plusieurs jeux.");
            adminRedirect('editeurs');
        }

        $editeurManager->delete($idEditeur);
        adminSetFlash('success', "L'éditeur a bien été supprimé.");
        adminRedirect('editeurs');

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

    case 'storeDeveloppeur':
        adminRequirePost();
        $nomDeveloppeur = adminCleanTextFromPost('nomDeveloppeur');
        $idPays = adminGetIntFromPost('idPays');

        if (empty($nomDeveloppeur) || $idPays === false || $idPays <= 0) {
            adminSetFlash('error', "Le formulaire du développeur est incomplet.");
            adminRedirect('createDeveloppeur');
        }

        $developpeurManager->add(new Developpeur(['nomDeveloppeur' => $nomDeveloppeur, 'idPays' => $idPays]));
        adminSetFlash('success', "Le développeur a bien été ajouté.");
        adminRedirect('developpeurs');

    case 'editDeveloppeur':
        $idDeveloppeur = adminGetIntFromGet('id');
        $developpeur = ($idDeveloppeur !== false && $idDeveloppeur > 0) ? $developpeurManager->getById($idDeveloppeur) : null;

        if ($developpeur === null) {
            http_response_code(404);
            echo "Erreur 404 : développeur introuvable.";
            break;
        }

        $formMode = 'edit';
        $nationalites = $nationaliteManager->getAll();
        require_once ROOT_PATH . '/views/admin/developpeur-form.view.php';
        break;

    case 'updateDeveloppeur':
        adminRequirePost();
        $idDeveloppeur = adminGetIntFromPost('idDeveloppeur');
        $nomDeveloppeur = adminCleanTextFromPost('nomDeveloppeur');
        $idPays = adminGetIntFromPost('idPays');

        if ($idDeveloppeur === false || $idDeveloppeur <= 0 || empty($nomDeveloppeur) || $idPays === false || $idPays <= 0) {
            adminSetFlash('error', "Le formulaire du développeur est incomplet.");
            adminRedirect('developpeurs');
        }

        $developpeurManager->update(new Developpeur(['idDeveloppeur' => $idDeveloppeur, 'nomDeveloppeur' => $nomDeveloppeur, 'idPays' => $idPays]));
        adminSetFlash('success', "Le développeur a bien été modifié.");
        adminRedirect('developpeurs');

    case 'deleteDeveloppeur':
        adminRequirePost();
        $idDeveloppeur = adminGetIntFromPost('idDeveloppeur');

        if ($idDeveloppeur === false || $idDeveloppeur <= 0) {
            adminSetFlash('error', "Identifiant de développeur invalide.");
            adminRedirect('developpeurs');
        }

        if ($developpeurManager->countGamesByDeveloppeur($idDeveloppeur) > 0) {
            adminSetFlash('error', "Impossible de supprimer ce développeur : il est encore utilisé par un ou plusieurs jeux.");
            adminRedirect('developpeurs');
        }

        $developpeurManager->delete($idDeveloppeur);
        adminSetFlash('success', "Le développeur a bien été supprimé.");
        adminRedirect('developpeurs');

}

?>
