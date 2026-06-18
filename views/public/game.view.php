<main class="catalog-page">
    <section class="catalog-header">
        <h1>Catalogue des jeux</h1>
        <p>Découvrez les jeux enregistrés dans le catalogue.</p>
    </section>

    <section class="game-grid">
        <?php
            if (!empty($games)) {
                foreach ($games as $game) {
                    /*
                        Chaque $game est un objet Game préparé par le manager.
                        La vue ne fait aucune requête SQL : elle affiche les données reçues.

                        htmlspecialchars() est utilisé avant l'affichage afin d'éviter
                        qu'une donnée issue de la base soit interprétée comme du code HTML.

                        La card reste volontairement synthétique.
                        Les informations complètes sont réservées à la page détail.
                    */
                    $prixLabel = 'Prix non renseigné';

                    if (isset($prixMinByGameId[$game->getIdGame()])) {
                        // number_format() sert uniquement à formater le prix pour l'affichage :
                        // deux décimales, une virgule comme séparateur décimal, puis le symbole €.
                        $prixLabel = 'À partir de ' . number_format($prixMinByGameId[$game->getIdGame()], 2, ',', ' ') . ' €';
                    }
        ?>
                    <article class="game-card">
                        <img
                            class="game-card__image"
                            src="<?= BASE_URL . htmlspecialchars($game->getImagePath()) ?>"
                            alt="Jaquette de <?= htmlspecialchars($game->getTitre()) ?>"
                        >

                        <div class="game-card__content">
                            <h2><?= htmlspecialchars($game->getTitre()) ?></h2>

                            <p class="game-card__date">
                                Sortie : <?= htmlspecialchars($game->getReleaseDate()) ?>
                            </p>

                            <p class="game-card__price">
                                <?= htmlspecialchars($prixLabel) ?>
                            </p>

                            <a class="game-card__link" href="<?= BASE_URL ?>index.php?controller=game&action=show&id=<?= htmlspecialchars($game->getIdGame()) ?>">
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
