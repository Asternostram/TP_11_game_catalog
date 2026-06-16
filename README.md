# Game Catalog Manager

Projet pédagogique PHP POO / MVC simplifié réalisé dans le cadre du TP 11.

Le dépôt est prévu pour être cloné directement par le formateur. Certaines informations qui seraient normalement séparées dans un fichier `.env`, un fichier local ou exclues par `.gitignore` sont volontairement laissées visibles afin de faciliter l'installation, le test et la correction du projet.

## Installation rapide

1. Cloner le dépôt dans le dossier local de WAMP :

```text
C:/wamp64/www/TP_11_game_catalog/
```

2. Créer une base MySQL nommée :

```sql
game_catalog
```

3. Importer le fichier SQL :

```text
database/game_catalog.sql
```

4. Vérifier les informations de connexion dans :

```text
config/connexion.php
```

5. Lancer le projet :

```text
http://localhost/TP_11_game_catalog/
```

Catalogue public :

```text
http://localhost/TP_11_game_catalog/index.php?controller=game&action=list
```

## Comptes de test

Mot de passe commun aux comptes de test :

```text
Azerty123!
```

Comptes disponibles :

```text
admin@gamecatalog.local
user1@gamecatalog.local
user2@gamecatalog.local
user3@gamecatalog.local
```

Compte administrateur :

```text
admin@gamecatalog.local
```

## Base de données

Nom de la base :

```sql
game_catalog
```

Fichier SQL :

```text
database/game_catalog.sql
```

Le projet utilise notamment les tables suivantes : `users`, `game`, `editeur`, `developpeur`, `genre`, `theme`, `plateforme`, `distributeur` et les tables de liaison associées.

Le champ image des jeux est :

```sql
image_path
```

Image par défaut attendue :

```text
assets/img/games/default-cover.png
```

## Fichiers importants

`index.php` : point d’entrée du projet. Il charge la configuration, la connexion, le menu, puis oriente vers la bonne vue ou le bon contrôleur.

`config/config.php` : contient `BASE_URL` et `ROOT_PATH`.

`config/connexion.php` : crée l’objet PDO `$bdd`.

`models/classes/game.class.php` : classe métier `Game`.

`models/managers/game.manager.php` : manager chargé des requêtes SQL liées aux jeux.

`controllers/public/game.controller.php` : contrôleur public du catalogue.

`views/public/game.view.php` : vue du catalogue public.

## État actuel

Fonctionnalités déjà présentes :

- connexion PDO ;
- classe `Game` avec hydratation ;
- `GameManager::findAll()` ;
- route publique du catalogue ;
- affichage des jeux sous forme de cards ;
- image par défaut pour les jeux ;
- données de test SQL.

Les fichiers temporaires suivants peuvent être présents pendant le développement :

```text
test_game.php
test_manager.php
```

Ils servent uniquement aux tests et au debug.

## Notes sur `.gitignore` et les fichiers `.log`

Dans un vrai projet, les fichiers `.log`, fichiers d'environnement et informations sensibles sont généralement exclus du dépôt avec `.gitignore`.

Dans ce TP, une entorse volontaire est faite pour faciliter la correction : le projet doit pouvoir être cloné et testé directement par le formateur, sans configuration trop dispersée.

Les fichiers `.log`, s’ils sont présents, servent uniquement à documenter des traces techniques ou des étapes de debug : erreurs PHP, erreurs SQL, messages de test, chemins locaux ou détails d’exécution.

Ils ne sont pas indispensables au fonctionnement normal de l’application.

## Prochaines améliorations prévues

- remplacer les IDs éditeur/développeur par les noms réels avec des `JOIN` ;
- créer une page détail d’un jeu ;
- ajouter l’authentification ;
- ajouter un back-office ;
- gérer les commentaires ;
- ajouter l’upload d’images ;
- améliorer la gestion d’erreurs avec `try/catch` et `throw new Exception(...)`.
