<?php

require_once ROOT_PATH . '/models/managers/game.manager.php';
require_once ROOT_PATH . '/models/managers/editeur.manager.php';
require_once ROOT_PATH . '/models/managers/developpeur.manager.php';
require_once ROOT_PATH . '/models/managers/nationalite.manager.php';

/*
    Contrôleur public des jeux.

    Son rôle n'est pas d'exécuter directement du SQL, ni d'afficher du HTML.
    Il coordonne les managers, prépare les données nécessaires,
    puis charge la vue adaptée à l'action demandée.
*/

$gameManager = new GameManager($bdd);
$editeurManager = new EditeurManager($bdd);
$developpeurManager = new DeveloppeurManager($bdd);
$nationaliteManager = new NationaliteManager($bdd);

switch ($action) {
    case 'list':

        /*
            On récupère les jeux sous forme d'objets Game.
            Chaque Game contient encore seulement ses identifiants techniques
            pour l'éditeur et le développeur : idEditeur et idDeveloppeur.
        */
        $games = $gameManager->findAll();

        /*
            On récupère les éditeurs, développeurs et nationalités
            dans des tableaux indexés par identifiant.

            Cette organisation permet de retrouver rapidement un objet
            à partir d'un id sans reparcourir toute la liste avec un foreach.
        */
        $editeursById = $editeurManager->findAllById();
        $developpeursById = $developpeurManager->findAllById();
        $nationalitesById = $nationaliteManager->findAllById();

        /*
            $catalogGames est un tableau préparé pour la vue.

            Chaque élément regroupe :
            - le jeu ;
            - son éditeur ;
            - son développeur ;
            - le pays de l'éditeur ;
            - le pays du développeur.

            On évite ainsi de placer trop de logique de recherche dans la vue.
            La vue pourra se concentrer sur l'affichage.
        */
        $catalogGames = [];

        foreach ($games as $game) {
            $editeur = null;
            $developpeur = null;
            $paysEditeur = null;
            $paysDeveloppeur = null;

            if (isset($editeursById[$game->getIdEditeur()])) {
                $editeur = $editeursById[$game->getIdEditeur()];

                if (isset($nationalitesById[$editeur->getIdPays()])) {
                    $paysEditeur = $nationalitesById[$editeur->getIdPays()];
                }
            }

            if (isset($developpeursById[$game->getIdDeveloppeur()])) {
                $developpeur = $developpeursById[$game->getIdDeveloppeur()];

                if (isset($nationalitesById[$developpeur->getIdPays()])) {
                    $paysDeveloppeur = $nationalitesById[$developpeur->getIdPays()];
                }
            }

            $catalogGames[] = [
                'game' => $game,
                'editeur' => $editeur,
                'developpeur' => $developpeur,
                'paysEditeur' => $paysEditeur,
                'paysDeveloppeur' => $paysDeveloppeur
            ];
        }

        require_once ROOT_PATH . '/views/public/game.view.php';
        break;

    default:
        http_response_code(404);
        echo "Erreur 404 : action inconnue pour le catalogue.";
        break;
}

?>