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

Page de connexion :
http://localhost/TP_11_game_catalog/index.php?controller=auth&action=login

Back-office :
http://localhost/TP_11_game_catalog/index.php?controller=admin&action=index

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

models/classes/ : contient les classes métier du projet : `Game`, `Editeur`, `Developpeur`, `Nationalite`, `Genre`, `Theme`, `Plateforme`, `Distributeur`, `VenduPar`, `User` et `Commentaire`.

models/managers/ : contient les managers chargés d'accéder à la base avec PDO.

controllers/public/game.controller.php : contrôleur public du catalogue et de la page détail.

controllers/public/auth.controller.php : contrôleur de connexion et déconnexion.

controllers/public/commentaire.controller.php : contrôleur d'ajout, modification et suppression des commentaires des utilisateurs connectés.

controllers/admin/admin.controller.php : contrôleur minimal du back-office, réservé aux administrateurs.

views/public/game.view.php : vue du catalogue public.

views/public/game-detail.view.php : vue de détail d'un jeu, organisée en blocs : fiche principale, informations liées, prix et commentaires.

views/public/login.view.php : vue du formulaire de connexion.

views/admin/dashboard.view.php : vue simplifiée du back-office.

## État actuel

Fonctionnalités présentes :

- connexion PDO ;
- classes métier avec hydratation ;
- managers dédiés aux principales tables ;
- catalogue public avec cards ;
- prix minimum affiché sur les cards ;
- page détail avec description complète, éditeur, développeur, genres, thèmes, plateformes, prix par distributeur et commentaires ;
- image par défaut pour les jeux ;
- authentification avec `password_verify()` ;
- session utilisateur ;
- affichage dynamique du menu selon l'état connecté/admin ;
- route back-office minimale réservée aux admins ;
- ajout, modification et suppression de son propre commentaire pour les utilisateurs connectés ;
- messages flash affichés sous forme de popup avec disparition automatique ;
- données de test SQL.

Choix d'accès retenu :

- visiteur non connecté : catalogue et fiches détaillées ;
- utilisateur connecté : catalogue, fiches détaillées, consultation et ajout de commentaires ;
- administrateur : droits utilisateur + accès au back-office.

Des fichiers temporaires de test peuvent être présents pendant le développement. Ils servent au debug et ne représentent pas des pages finales de l'application.

## Git, configuration et logs

Dans un vrai projet, les fichiers sensibles, fichiers `.log` et fichiers d'environnement seraient généralement exclus du dépôt.

Dans ce TP privé, une entorse volontaire est faite : le projet doit pouvoir être cloné et testé directement par le formateur. Les informations utiles à la correction peuvent donc rester dans le dépôt.

Les fichiers `.log`, s'ils sont présents, servent uniquement à conserver des traces techniques ou des étapes de debug : erreurs PHP, erreurs SQL, messages de test ou détails d'exécution.

## Prochaines améliorations possibles

- préparer le CRUD des principales tables ;
- ajouter l'upload d'images ;
- compléter le back-office ;
- améliorer la gestion d'erreurs avec `try/catch` et `throw new Exception(...)`.
