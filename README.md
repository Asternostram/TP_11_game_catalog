# TP 11 - Game Catalog

Projet pédagogique réalisé en PHP POO avec PDO, MySQL et une architecture MVC maison.

L'application permet de consulter un catalogue de jeux vidéo, de gérer les commentaires côté utilisateur et d'administrer les données principales depuis un back-office réservé aux administrateurs.

Le dépôt est prévu pour être cloné et testé directement dans un environnement WAMP. Certaines informations de configuration et certains comptes de test restent donc visibles afin de faciliter la correction.

## Installation rapide

1. Placer le projet dans le dossier local de WAMP :

```text
C:/wamp64/www/TP_11_game_catalog/
```

2. Créer une base MySQL nommée :

```text
game_catalog
```

3. Importer le fichier SQL :

```text
database/game_catalog.sql
```

4. Vérifier si besoin les paramètres de connexion :

```text
config/connexion.php
```

5. Lancer le projet depuis le navigateur :

```text
http://localhost/TP_11_game_catalog/
```

Accès direct au catalogue :

```text
http://localhost/TP_11_game_catalog/index.php?controller=game&action=list
```

Accès direct au back-office :

```text
http://localhost/TP_11_game_catalog/index.php?controller=admin&action=index
```

## Comptes de test

Mot de passe commun :

```text
Azerty123!
```

Compte administrateur :

```text
admin@gamecatalog.local
```

Comptes utilisateurs :

```text
user1@gamecatalog.local
user2@gamecatalog.local
user3@gamecatalog.local
```

## Fonctionnalités principales

### Partie publique

- consultation du catalogue des jeux ;
- affichage de la fiche détaillée d'un jeu ;
- affichage des genres, thèmes, plateformes et prix par distributeur ;
- inscription publique ;
- connexion et déconnexion ;
- consultation des commentaires ;
- ajout, modification et suppression de son propre commentaire pour un utilisateur connecté.

### Back-office

- accès réservé aux administrateurs ;
- tableau de bord d'administration ;
- CRUD sur les jeux ;
- CRUD sur les genres, thèmes et plateformes ;
- CRUD sur les distributeurs, nationalités, éditeurs et développeurs ;
- CRUD sur les utilisateurs ;
- gestion des commentaires ;
- gestion des relations d'un jeu depuis le formulaire métier du jeu.

Les tables d'association ne sont pas exposées comme des pages d'administration autonomes. Elles sont manipulées depuis les formulaires métier, avec des libellés compréhensibles pour l'administrateur.

## Architecture générale

```text
index.php
config/
controllers/
models/
views/
assets/
database/
```

`index.php` sert de routeur principal.

`config/config.php` définit notamment `BASE_URL` et `ROOT_PATH`.

`config/connexion.php` crée l'objet PDO `$bdd`.

`models/classes/` contient les classes métier.

`models/managers/` contient les managers responsables des requêtes SQL.

`controllers/public/` contient les contrôleurs publics.

`controllers/admin/` contient le contrôleur principal du back-office et ses fichiers spécialisés.

`views/public/` contient les vues publiques.

`views/admin/` contient les vues du back-office.

`views/templates/` contient les éléments communs, comme le menu et les messages flash.

`assets/style/style.css` contient la mise en forme du site.

`assets/script/` contient les scripts JavaScript d'amélioration d'interface.

## Découpage du back-office

Le back-office est piloté par `controllers/admin/admin.controller.php`.

Ce contrôleur :

- protège l'accès administrateur ;
- instancie les managers nécessaires ;
- déclare les fonctions utilitaires du back-office ;
- oriente les actions vers les fichiers spécialisés.

Les actions sont ensuite réparties dans plusieurs fichiers :

- `admin-game.controller.php` pour les jeux ;
- `admin-classification.controller.php` pour les genres, thèmes et plateformes ;
- `admin-actor.controller.php` pour les distributeurs, nationalités, éditeurs et développeurs ;
- `admin-community.controller.php` pour les utilisateurs et les commentaires.

Ce découpage évite d'avoir un seul contrôleur trop volumineux, tout en conservant une architecture simple et proche du modèle MVC utilisé dans le projet.

## Gestion des relations

La classe `GameCatalog` n'est plus utilisée.

La logique retenue est la suivante :

- `GameManager` récupère les objets `Game` ;
- les relations sont récupérées avec les managers concernés ;
- le contrôleur prépare les données nécessaires ;
- la vue affiche les données déjà préparées.

Les relations d'un jeu sont synchronisées par les managers spécialisés :

- `GenreManager::syncGameGenres()` ;
- `ThemeManager::syncGameThemes()` ;
- `PlateformeManager::syncGamePlateformes()` ;
- `VenduParManager::syncGamePrices()`.

Lors de la création ou de la modification d'un jeu, les données principales et les relations sont traitées dans une transaction SQL. Si une étape échoue, la transaction est annulée.

## Sécurité et validations

Les accès sensibles vérifient l'état de session et le rôle administrateur quand c'est nécessaire.

Les données reçues depuis les formulaires sont vérifiées avec `isset()` et `filter_var()` lorsque le type attendu le nécessite.

Les requêtes SQL passent par PDO avec des requêtes préparées et `bindValue()` pour les insertions, modifications et suppressions.

Les valeurs affichées dans les vues sont protégées avec `htmlspecialchars()`.

Les mots de passe sont stockés avec `password_hash()` et vérifiés avec `password_verify()`.

Les suppressions du back-office passent par des formulaires `POST`.

Les suppressions de données encore utilisées sont bloquées avant de provoquer une erreur SQL liée aux clés étrangères.

Un utilisateur connecté ne peut modifier ou supprimer que ses propres commentaires.

## Interface et fichiers front

Le CSS principal se trouve dans :

```text
assets/style/style.css
```

Le fichier est organisé par grandes zones :

- base et menu ;
- pages publiques ;
- catalogue et détail jeu ;
- commentaires ;
- messages flash ;
- back-office ;
- règles responsive.

Les scripts JavaScript sont séparés du HTML :

```text
assets/script/flash.js
assets/script/admin-relations.js
```

Ils utilisent `querySelector` et `querySelectorAll` pour cibler les éléments de la page.

Le formulaire de jeu utilise JavaScript pour améliorer la sélection des genres, thèmes, plateformes et prix par distributeur. Le serveur revalide tout de même les données reçues.

## Base de données

Nom de la base :

```text
game_catalog
```

Fichier SQL :

```text
database/game_catalog.sql
```

La table `game` contient un champ `image_path`.

Image par défaut attendue :

```text
assets/img/games/default-cover.png
```

## Vérifications conseillées

Avant une remise ou après une modification importante, vérifier :

- l'accès au catalogue public ;
- l'accès à une fiche détaillée ;
- l'inscription et la connexion ;
- l'ajout, la modification et la suppression d'un commentaire utilisateur ;
- l'accès au back-office avec un compte administrateur ;
- la création et la modification d'un jeu avec ses relations ;
- la suppression en `POST` depuis les listes admin ;
- l'affichage mobile des pages principales.

Un contrôle de syntaxe PHP peut être lancé sur les fichiers du projet avec `php -l`.

## Note Git et configuration

Dans un projet destiné à la production, les informations sensibles, fichiers de logs et fichiers d'environnement seraient généralement exclus du dépôt.

Dans ce TP privé, le projet doit pouvoir être cloné et testé rapidement par le formateur. Les informations utiles à la correction peuvent donc rester présentes dans le dépôt.
