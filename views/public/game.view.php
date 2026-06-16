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
                        Le contrôleur prépare les objets nécessaires à l'affichage.
                        La vue se contente ici de récupérer ces objets et de préparer
                        quelques variables d'affichage pour alléger le HTML.

                        htmlspecialchars() est utilisé avant l'affichage afin d'éviter
                        qu'une donnée issue de la base soit interprétée comme du code HTML.
                    */
                    $game = $catalogGame['game'];
                    $editeur = $catalogGame['editeur'];
                    $developpeur = $catalogGame['developpeur'];
                    $paysEditeur = $catalogGame['paysEditeur'];
                    $paysDeveloppeur = $catalogGame['paysDeveloppeur'];

                    $editeurLabel = 'Non renseigné';
                    $developpeurLabel = 'Non renseigné';

                    if ($editeur !== null) {
                        $editeurLabel = htmlspecialchars($editeur->getNomEditeur());

                        if ($paysEditeur !== null) {
                            $editeurLabel .= ' (' . htmlspecialchars($paysEditeur->getPays()) . ')';
                        }
                    }

                    if ($developpeur !== null) {
                        $developpeurLabel = htmlspecialchars($developpeur->getNomDeveloppeur());

                        if ($paysDeveloppeur !== null) {
                            $developpeurLabel .= ' (' . htmlspecialchars($paysDeveloppeur->getPays()) . ')';
                        }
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

                            <p>
                                <?= htmlspecialchars($game->getDescription()) ?>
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