# TP 11 - Game Catalog

Projet pédagogique de BTS SIO option SLAM : catalogue de jeux vidéo réalisé en PHP POO avec PDO, MySQL/MariaDB et une architecture MVC maison.

L'application permet de consulter un catalogue public, d'accéder aux fiches détaillées des jeux, de gérer des comptes utilisateurs, de publier des commentaires et d'administrer les données depuis un back-office réservé aux administrateurs.

## Technologies utilisées

- PHP POO
- PDO
- MySQL / MariaDB
- HTML / CSS
- JavaScript
- Architecture MVC maison
- WAMP ou environnement local équivalent

## Installation rapide

1. Placer le projet dans le dossier web local, par exemple `C:/wamp64/www/TP_11_game_catalog/`.
2. Créer une base de données nommée `game_catalog`.
3. Importer le fichier SQL fourni dans `database/game_catalog.sql`.
4. Vérifier les paramètres de connexion dans `config/connexion.php`.
5. Lancer l'application depuis `http://localhost/TP_11_game_catalog/index.php`.

Accès utiles :

- catalogue : `http://localhost/TP_11_game_catalog/index.php?controller=game&action=list`
- back-office : `http://localhost/TP_11_game_catalog/index.php?controller=admin&action=index`

## Comptes de test

Mot de passe commun aux comptes fournis : `Azerty123!`

Compte administrateur :

- `admin@gamecatalog.local`

Comptes utilisateurs :

- `user1@gamecatalog.local`
- `user2@gamecatalog.local`
- `user3@gamecatalog.local`

Ces informations sont volontairement présentes pour faciliter la correction du projet. Le projet est destiné à un dépôt GitHub privé et à une évaluation pédagogique. Dans un contexte réel, les identifiants, fichiers sensibles et données de test seraient gérés différemment.

## Fonctionnalités publiques

- consultation du catalogue des jeux ;
- consultation des fiches détaillées ;
- affichage des genres, thèmes, plateformes et prix par distributeur ;
- consultation des commentaires ;
- inscription publique ;
- connexion et déconnexion ;
- ajout, modification et suppression de son propre commentaire pour un utilisateur connecté.

Un visiteur non connecté peut consulter le catalogue, les fiches détaillées et les commentaires. L'écriture d'un commentaire nécessite un compte utilisateur.

## Fonctionnalités administrateur

Le back-office est réservé aux comptes administrateurs. Il permet de gérer les données principales du catalogue :

- jeux ;
- genres ;
- thèmes ;
- plateformes ;
- distributeurs ;
- nationalités ;
- éditeurs ;
- développeurs ;
- utilisateurs ;
- commentaires.

Les suppressions passent par des formulaires `POST` et une confirmation visuelle.

## Gestion des relations du jeu

Les tables d'association ne sont pas affichées comme des pages autonomes du back-office. L'administrateur ne manipule donc pas directement les tables techniques telles que `est_de_genre`, `est_de_theme`, `est_dispo_sur` ou `vendu_par`.

Les relations sont gérées depuis le formulaire métier du jeu :

- sélection des genres ;
- sélection des thèmes ;
- sélection des plateformes ;
- choix de l'éditeur ;
- choix du développeur ;
- ajout des prix par distributeur.

L'interface affiche des libellés lisibles. Les clés étrangères sont traitées en interne par les contrôleurs et les managers.

## Gestion des images

La table `game` contient un champ `image_path`.

Le formulaire administrateur d'un jeu permet d'envoyer une image depuis l'ordinateur. Le fichier est enregistré dans `assets/img/games/`, puis son chemin est stocké en base de données.

Formats acceptés :

- JPG ;
- PNG ;
- WEBP.

Une image par défaut est utilisée lorsque le jeu n'a pas d'image spécifique : `assets/img/games/default-cover.png`.

## Sécurité et validations

Les protections attendues dans le cadre du TP ont été intégrées sur les parties développées :

- requêtes préparées PDO ;
- utilisation de `bindValue()` pour les insertions, modifications et suppressions ;
- vérification de présence des champs avec `isset()` ;
- validation des entrées avec `filter_var()` quand pertinent ;
- échappement HTML avec `htmlspecialchars()` dans les vues ;
- mots de passe hashés avec `password_hash()` ;
- connexion vérifiée avec `password_verify()` ;
- suppression via formulaires `POST` ;
- contrôle des droits administrateur ;
- contrôle des droits sur les commentaires utilisateur ;
- vérification du type, de la taille et du nom des fichiers image envoyés.

Les mots de passe ne sont pas stockés en clair en base de données. Les comptes de test sont documentés dans ce README uniquement pour permettre au formateur de tester rapidement le projet.

## Arborescence courte

- `config/` : configuration générale et connexion à la base ;
- `models/classes/` : classes métier ;
- `models/managers/` : accès aux données avec PDO ;
- `controllers/public/` : contrôleurs publics ;
- `controllers/admin/` : contrôleurs du back-office ;
- `views/public/` : vues publiques ;
- `views/admin/` : vues du back-office ;
- `views/templates/` : éléments communs ;
- `assets/style/` : feuille de style principale ;
- `assets/script/` : scripts JavaScript ;
- `assets/img/` : images du projet ;
- `database/` : script SQL du projet.

## Organisation du back-office

Le contrôleur admin principal s'appuie sur plusieurs fichiers spécialisés afin de garder une structure lisible :

- `admin-game.controller.php` : gestion des jeux et de leurs relations ;
- `admin-classification.controller.php` : genres, thèmes, plateformes ;
- `admin-actor.controller.php` : éditeurs, développeurs, distributeurs, nationalités ;
- `admin-community.controller.php` : utilisateurs et commentaires.

Cette organisation évite d'avoir un contrôleur unique trop volumineux tout en restant proche d'une architecture MVC maison.

## JavaScript et interface

Les scripts JavaScript sont séparés du HTML :

- `assets/script/flash.js` : messages flash ;
- `assets/script/admin-relations.js` : sélection progressive des relations dans le formulaire de jeu ;
- `assets/script/delete-confirm.js` : confirmation visuelle avant suppression.

## Fichiers de test et logs

Certains fichiers de test ou fichiers `.log` peuvent exister pendant le développement. Ils servent au debug ou à la conservation de traces techniques.

Ils ne constituent pas des pages finales de l'application.

## pistes d'amélioration

- intégrer de l'AJAX pour certaines interactions afin d'éviter des rechargements complets de page ;
- ajouter un système de tri dynamique par en-tête de colonne dans les tableaux du back-office ;
- ajouter des filtres et options de tri dans le catalogue public, par exemple par genre, thème, plateforme, prix ou date de sortie ;
- mettre en place une pagination pour le catalogue public afin d'éviter un affichage trop long si le nombre de jeux augmente ;
- ajouter une pagination dans les tableaux du back-office pour améliorer la lisibilité et le confort d'administration ;
