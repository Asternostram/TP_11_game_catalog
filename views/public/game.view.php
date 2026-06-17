<main class="catalog-page">
    <section class="catalog-header">
        <h1>Catalogue des jeux</h1>
        <p>Découvrez les jeux enregistrés dans le catalogue.</p>
    </section>

    <section class="game-grid">
        <?php
            if (!empty($catalogGames)) {
                foreach ($catalogGames as $catalogGame) {
                    /*
                        Chaque $catalogGame est un objet GameCatalog préparé par le manager.
                        La vue ne fait donc aucune requête SQL : elle prépare seulement
                        quelques libellés d'affichage puis produit le HTML.

                        htmlspecialchars() est utilisé avant l'affichage afin d'éviter
                        qu'une donnée issue de la base soit interprétée comme du code HTML.
                    */
                    $editeurLabel = htmlspecialchars($catalogGame->getNomEditeur());
                    $editeurLabel .= ' (' . htmlspecialchars($catalogGame->getPaysEditeur()) . ')';

                    $developpeurLabel = htmlspecialchars($catalogGame->getNomDeveloppeur());
                    $developpeurLabel .= ' (' . htmlspecialchars($catalogGame->getPaysDeveloppeur()) . ')';
        ?>
                    <article class="game-card">
                        <img
                            class="game-card__image"
                            src="<?= BASE_URL . htmlspecialchars($catalogGame->getImagePath()) ?>"
                            alt="Jaquette de <?= htmlspecialchars($catalogGame->getTitre()) ?>"
                        >

                        <div class="game-card__content">
                            <h2><?= htmlspecialchars($catalogGame->getTitre()) ?></h2>

                            <p class="game-card__date">
                                Sortie : <?= htmlspecialchars($catalogGame->getReleaseDate()) ?>
                            </p>

                            <p>
                                <?= htmlspecialchars($catalogGame->getDescription()) ?>
                            </p>

                            <p class="game-card__meta">
                                Éditeur : <?= $editeurLabel ?>
                            </p>

                            <p class="game-card__meta">
                                Développeur : <?= $developpeurLabel ?>
                            </p>
                            <a class="game-card__link" href="<?= BASE_URL ?>index.php?controller=game&action=show&id=<?= htmlspecialchars($catalogGame->getIdGame()) ?>">
                                Voir le détail
                            </a>
                        </div>
                    </article>
        <?php
                }
            } else {
        ?>
                <p>Aucun jeu n'est disponible pour le moment.</p>
        <?php
            }
        ?>
    </section>
</main>
