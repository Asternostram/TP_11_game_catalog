# Game Catalog Manager

Projet pédagogique PHP POO / MVC simplifié réalisé dans le cadre du TP 11.

Le dépôt est prévu pour être cloné directement par le formateur. Pour simplifier la correction, certaines informations qui seraient normalement séparées dans un fichier local ou exclues par `.gitignore` restent volontairement visibles dans le projet.

## Installation rapide

1. Cloner le dépôt dans le dossier local de WAMP, par exemple :
C:/wamp64/www/TP_11_game_catalog/

2. Créer une base MySQL nommée :
game_catalog

3. Importer le fichier SQL :
database/game_catalog.sql

4. Vérifier si besoin les identifiants de connexion dans :
config/connexion.php

5. Lancer le projet :
http://localhost/TP_11_game_catalog/

Catalogue public :
http://localhost/TP_11_game_catalog/index.php?controller=game&action=list

## Comptes de test

Mot de passe commun aux comptes de test :
Azerty123!

Comptes disponibles :
admin@gamecatalog.local
user1@gamecatalog.local
user2@gamecatalog.local
user3@gamecatalog.local

Compte administrateur :
admin@gamecatalog.local

## Base de données et images

Nom de la base : game_catalog

Fichier SQL : database/game_catalog.sql

Modification ajoutée pour la gestion des images : la table `game` contient un champ `image_path`.

Image par défaut attendue : assets/img/games/default-cover.png

Le chemin de l'image est stocké en base. Le fichier image reste dans le dossier `assets/img/games/`.

## Fichiers principaux

index.php : point d'entrée et routeur principal.

config/config.php : définit `BASE_URL` et `ROOT_PATH`.

config/connexion.php : crée l'objet PDO `$bdd`.

models/classes/game.class.php : classe métier `Game`, utilisée pour représenter une ligne simple de la table `game`.

models/classes/gameCatalog.class.php : classe dédiée au catalogue public et à la page détail. Elle regroupe les informations issues des jointures SQL : jeu, éditeur, développeur et pays associés.

models/managers/game.manager.php : manager chargé des requêtes SQL liées aux jeux. Il contient notamment `getAll()` pour l'hydratation simple, `getAllFull()` pour le catalogue public et `getOneFull()` pour la page détail.

controllers/public/game.controller.php : contrôleur public du catalogue et de la page détail.

views/public/game.view.php : vue du catalogue public.

views/public/game-detail.view.php : vue de détail d'un jeu.

## État actuel

Fonctionnalités présentes :

- connexion PDO ;
- classes métier avec hydratation ;
- classe `GameCatalog` pour éviter de manipuler dans les vues un tableau de tableaux issu des jointures ;
- `GameManager::getAll()` pour récupérer des objets `Game` simples ;
- `GameManager::getAllFull()` avec `JOIN` pour récupérer les objets `GameCatalog` du catalogue ;
- `GameManager::getOneFull()` pour récupérer un jeu complet sur la page détail ;
- route publique du catalogue ;
- route de détail d'un jeu ;
- affichage des jeux sous forme de cards ;
- affichage du prix minimum sur les cards ;
- page détail avec description complète, éditeur, développeur, genres, thèmes, plateformes et prix par distributeur ;
- image par défaut pour les jeux ;
- données de test SQL.

Des fichiers temporaires de test peuvent être présents pendant le développement. Ils servent au debug et ne représentent pas des pages finales de l'application.

## Git, configuration et logs

Dans un vrai projet, les fichiers sensibles, fichiers `.log` et fichiers d'environnement seraient généralement exclus du dépôt.

Dans ce TP privé, une entorse volontaire est faite : le projet doit pouvoir être cloné et testé directement par le formateur. Les informations utiles à la correction peuvent donc rester dans le dépôt.

Les fichiers `.log`, s'ils sont présents, servent uniquement à conserver des traces techniques ou des étapes de debug : erreurs PHP, erreurs SQL, messages de test ou détails d'exécution.

## Prochaines améliorations possibles

- ajouter l'authentification ;
- ajouter un back-office ;
- préparer le CRUD des principales tables ;
- gérer les commentaires ;
- ajouter l'upload d'images ;
- améliorer la gestion d'erreurs avec `try/catch` et `throw new Exception(...)`.
