# Game Catalog Manager

## Présentation

Game Catalog Manager est un projet pédagogique réalisé en PHP orienté objet, avec une architecture MVC simplifiée. L’objectif est de construire une application de gestion et de consultation d’un catalogue de jeux vidéo.

Le projet doit progressivement intégrer :
- un front-office public pour consulter les jeux ;
- un back-office sécurisé pour administrer le catalogue ;
- une gestion des utilisateurs avec rôle utilisateur/admin ;
- des managers chargés d’encapsuler les requêtes SQL ;
- des vues chargées uniquement de l’affichage ;
- des contrôleurs chargés de coordonner les managers et les vues.

Ce README doit être mis à jour régulièrement au fil de l’avancement du projet.

## Technologies utilisées

- HTML
- CSS
- JavaScript
- PHP
- PHP orienté objet
- Architecture MVC simplifiée
- PDO
- MySQL / MariaDB
- phpMyAdmin
- WAMP en environnement local

## Base de données

Nom prévu de la base :

```sql
game_catalog
```

Le fichier SQL principal se trouve dans le dossier :

```text
database/game_catalog.sql
```

La base contient notamment les tables suivantes :

```text
users
game
plateforme
genre
theme
nationalite
distributeur
developpeur
editeur
est_dispo_sur
est_de_genre
est_de_theme
vendu_par
commente
```

Les tables de liaison permettent de gérer les relations plusieurs-à-plusieurs entre les jeux, les genres, les thèmes, les plateformes et les distributeurs.

## Données de test

Un jeu de données de test peut être inséré dans la base afin de rendre le projet exploitable pendant le développement.

Les comptes utilisateurs de test utilisent actuellement le même mot de passe :

```text
Azerty123!
```

Comptes prévus dans les données de test :

```text
admin@gamecatalog.local
user1@gamecatalog.local
user2@gamecatalog.local
user3@gamecatalog.local
```

Le compte administrateur est :

```text
admin@gamecatalog.local
```

Ces identifiants sont destinés à un usage local et pédagogique uniquement. Ils ne doivent pas être utilisés en production.

## Architecture actuelle du projet

Arborescence générale :

```text
TP_11_game_catalog/
│
├── assets/
│   ├── font/
│   ├── img/
│   ├── script/
│   └── style/
│
├── config/
│   ├── config.php
│   └── connexion.php
│
├── controllers/
│   ├── admin/
│   └── public/
│
├── database/
│   └── game_catalog.sql
│
├── models/
│   ├── classes/
│   │   └── game.class.php
│   └── managers/
│       └── game.manager.php
│
├── views/
│   ├── admin/
│   ├── public/
│   └── templates/
│
├── index.php
├── test_game.php
└── test_manager.php
```

Les fichiers `test_game.php` et `test_manager.php` sont des fichiers temporaires de développement. Ils servent à tester séparément la classe `Game` et le manager `GameManager`. Ils ne sont pas destinés à rester dans le livrable final.

## Rôle des principaux fichiers

### `config/config.php`

Définit les constantes globales du projet :

```php
BASE_URL
ROOT_PATH
```

`BASE_URL` sert côté navigateur pour construire les liens HTML, CSS et JS.

`ROOT_PATH` sert côté serveur pour construire des chemins fiables dans les `require_once`.

### `config/connexion.php`

Crée l’objet PDO `$bdd`, qui représente la connexion à la base de données MySQL.

### `models/classes/game.class.php`

Définit la classe métier `Game`.

Cette classe représente un jeu vidéo côté PHP. Elle contient :
- des propriétés privées ;
- des getters ;
- des setters ;
- une méthode `hydrate()` ;
- un constructeur ;
- une méthode `__toString()` utilisée pour le debug.

La classe `Game` ne doit pas contenir de requête SQL.

### `models/managers/game.manager.php`

Définit la classe `GameManager`.

Cette classe est responsable de l’accès aux données liées aux jeux. Elle reçoit l’objet PDO `$bdd`, prépare les requêtes SQL, exécute les requêtes, récupère les résultats, puis transforme les lignes SQL en objets `Game`.

Le manager ne doit pas faire d’affichage direct avec `echo`.

### `index.php`

Sert de point d’entrée unique du projet. Il charge la configuration, la connexion, le menu, puis oriente la requête vers la bonne vue ou le bon contrôleur selon les paramètres de route.

## Principes de développement retenus

### Séparation des responsabilités

Le projet suit une logique MVC simplifiée :

```text
Contrôleur
→ coordonne les traitements

Manager
→ interagit avec la base de données

Classe métier
→ représente un objet du domaine

Vue
→ affiche les données
```

Une vue ne doit pas contenir de requête SQL.

Un manager ne doit pas contenir de HTML d’affichage.

### Accès aux données

Les requêtes SQL doivent être centralisées dans les managers.

L’objet PDO `$bdd` est transmis au manager, puis stocké dans une propriété privée :

```php
private $bdd;
```

Les méthodes du manager utilisent ensuite :

```php
$this->bdd->prepare(...)
```

### Hydratation

La méthode `hydrate()` permet de remplir un objet à partir d’un tableau associatif.

Exemple de tableau attendu :

```php
[
    'idGame' => 1,
    'releaseDate' => '2017-03-03',
    'description' => 'Jeu d’aventure',
    'titre' => 'Zelda',
    'idEditeur' => 1,
    'idDeveloppeur' => 1
]
```

Les clés du tableau servent à construire dynamiquement les noms des setters :

```text
idGame → setIdGame
titre → setTitre
idEditeur → setIdEditeur
```

Pour cette raison, les requêtes SQL devront utiliser des alias lorsque les colonnes SQL sont en snake_case :

```sql
id_game AS idGame,
id_editeur AS idEditeur,
id_developpeur AS idDeveloppeur
```

## Tests temporaires

### Test de la classe `Game`

Le fichier temporaire `test_game.php` sert à vérifier :
- l’instanciation d’un objet `Game` ;
- l’hydratation ;
- le fonctionnement des getters ;
- le filtrage des setters ;
- le cast des identifiants en `int` ;
- la validation simple de la date.

### Test du manager `GameManager`

Le fichier temporaire `test_manager.php` sert à vérifier :
- le chargement de la configuration ;
- le chargement de la connexion PDO ;
- l’instanciation du manager ;
- l’appel de `findAll()` ;
- le retour d’un tableau d’objets `Game`.

Exemple de résultat attendu après insertion des données de test :

```text
array(...)
```

contenant plusieurs objets `Game`.

Si le résultat est :

```text
array(0) {
}
```

cela signifie probablement que la table `game` est vide.

## Points de vigilance actuels

- Ne pas mélanger les chemins `models/classes` et `models/class`.
- Ne pas mélanger les chemins `models/managers` et `models/manager`.
- Ne pas écrire de requêtes SQL dans les vues.
- Ne pas afficher directement depuis les managers.
- Ne pas oublier les alias SQL nécessaires à l’hydratation.
- Ne pas conserver les fichiers de test dans le livrable final sans justification.
- Ne pas envoyer le dossier `.git` dans une archive ZIP finale.
- Penser à ajouter progressivement une vraie gestion des erreurs avec `try/catch` et `throw new Exception(...)`.

## À faire prochainement

- Tester `GameManager::findAll()` avec une base remplie.
- Créer le contrôleur public des jeux.
- Créer la vue publique du catalogue.
- Afficher les jeux sans montrer les identifiants techniques.
- Créer une méthode avec jointures pour afficher les noms des éditeurs et développeurs.
- Préparer progressivement le back-office.
- Ajouter l’authentification utilisateur/admin.
- Ajouter la gestion des commentaires.
- Ajouter la recherche AJAX.
- Améliorer la gestion des erreurs.
- Mettre à jour ce README à chaque étape importante.
