<main class="catalog-page">
    <section class="catalog-header">
        <h1>Catalogue des jeux</h1>
        <p>Découvrez les jeux enregistrés dans le catalogue.</p>
    </section>

    <section class="game-grid">
        <?php if (!empty($games)) { ?>
            <?php foreach ($games as $game) { ?>
                <article class="game-card">
                    <img 
                        class="game-card__image"
                        src="<?= BASE_URL . htmlspecialchars($game->getImagePath(), ENT_QUOTES, 'UTF-8') ?>"
                        alt="Jaquette de <?= htmlspecialchars($game->getTitre(), ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="game-card__content">
                        <h2><?= htmlspecialchars($game->getTitre(), ENT_QUOTES, 'UTF-8') ?></h2>

                        <p class="game-card__date">
                            Sortie : <?= htmlspecialchars($game->getReleaseDate(), ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($game->getDescription(), ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="game-card__meta">
                            Éditeur #<?= htmlspecialchars($game->getIdEditeur(), ENT_QUOTES, 'UTF-8') ?> |
                            Développeur #<?= htmlspecialchars($game->getIdDeveloppeur(), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </article>
            <?php } ?>
        <?php } else { ?>
            <p>Aucun jeu n'est disponible pour le moment.</p>
        <?php } ?>
    </section>
</main>