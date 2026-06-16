<main class="catalog-page">
    <section class="catalog-header">
        <h1>Catalogue des jeux</h1>
        <p>Découvrez les jeux enregistrés dans le catalogue.</p>
    </section>

    <section class="game-grid">
        <?php
            if (!empty($catalogGames)) {
                foreach ($catalogGames as $game) {
                    /*
                        htmlspecialchars() est utilisé avant l'affichage afin d'éviter
                        qu'une donnée issue de la base soit interprétée comme du code HTML.
                    */
                    $editeurLabel = htmlspecialchars($game['editeur']['nom']);
                    $editeurLabel .= ' (' . htmlspecialchars($game['editeur']['pays']) . ')';

                    $developpeurLabel = htmlspecialchars($game['developpeur']['nom']);
                    $developpeurLabel .= ' (' . htmlspecialchars($game['developpeur']['pays']) . ')';
        ?>
                    <article class="game-card">
                        <img
                            class="game-card__image"
                            src="<?= BASE_URL . htmlspecialchars($game['imagePath']) ?>"
                            alt="Jaquette de <?= htmlspecialchars($game['titre']) ?>"
                        >

                        <div class="game-card__content">
                            <h2><?= htmlspecialchars($game['titre']) ?></h2>

                            <p class="game-card__date">
                                Sortie : <?= htmlspecialchars($game['releaseDate']) ?>
                            </p>

                            <p>
                                <?= htmlspecialchars($game['description']) ?>
                            </p>

                            <p class="game-card__meta">
                                Éditeur : <?= $editeurLabel ?>
                            </p>

                            <p class="game-card__meta">
                                Développeur : <?= $developpeurLabel ?>
                            </p>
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
