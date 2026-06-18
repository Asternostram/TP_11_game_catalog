<main class="game-detail-page">
    <a class="back-link" href="<?= BASE_URL ?>index.php?controller=game&action=list">
        ← Retour au catalogue
    </a>

    <article class="game-detail">
        <img
            class="game-detail__image"
            src="<?= BASE_URL . htmlspecialchars($game->getImagePath()) ?>"
            alt="Jaquette de <?= htmlspecialchars($game->getTitre()) ?>"
        >

        <div class="game-detail__content">
            <h1><?= htmlspecialchars($game->getTitre()) ?></h1>

            <p class="game-detail__date">
                Sortie : <?= htmlspecialchars($game->getReleaseDate()) ?>
            </p>

            <p>
                <?= htmlspecialchars($game->getDescription()) ?>
            </p>

            <p class="game-detail__meta">
                Éditeur :
                <?php if ($editeur !== null) { ?>
                    <?= htmlspecialchars($editeur->getNomEditeur()) ?>

                    <?php if ($paysEditeur !== null) { ?>
                        (<?= htmlspecialchars($paysEditeur->getPays()) ?>)
                    <?php } ?>
                <?php } else { ?>
                    Non renseigné
                <?php } ?>
            </p>

            <p class="game-detail__meta">
                Développeur :
                <?php if ($developpeur !== null) { ?>
                    <?= htmlspecialchars($developpeur->getNomDeveloppeur()) ?>

                    <?php if ($paysDeveloppeur !== null) { ?>
                        (<?= htmlspecialchars($paysDeveloppeur->getPays()) ?>)
                    <?php } ?>
                <?php } else { ?>
                    Non renseigné
                <?php } ?>
            </p>

            <section class="game-detail__section">
                <h2>Genres</h2>

                <?php if (!empty($genres)) { ?>
                    <ul class="tag-list">
                        <?php foreach ($genres as $genre) { ?>
                            <li><?= htmlspecialchars($genre->getLibGenre()) ?></li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>Aucun genre renseigné.</p>
                <?php } ?>
            </section>

            <section class="game-detail__section">
                <h2>Thèmes</h2>

                <?php if (!empty($themes)) { ?>
                    <ul class="tag-list">
                        <?php foreach ($themes as $theme) { ?>
                            <li><?= htmlspecialchars($theme->getLibTheme()) ?></li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>Aucun thème renseigné.</p>
                <?php } ?>
            </section>

            <section class="game-detail__section">
                <h2>Plateformes</h2>

                <?php if (!empty($plateformes)) { ?>
                    <ul class="tag-list">
                        <?php foreach ($plateformes as $plateforme) { ?>
                            <li><?= htmlspecialchars($plateforme->getLibPlateforme()) ?></li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>Aucune plateforme renseignée.</p>
                <?php } ?>
            </section>

            <section class="game-detail__section">
                <h2>Prix par distributeur</h2>

                <?php if (!empty($ventes)) { ?>
                    <table class="price-table">
                        <thead>
                            <tr>
                                <th>Distributeur</th>
                                <th>Prix</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($ventes as $vente) { ?>
                                <?php
                                    /*
                                        VenduPar contient l'id du distributeur et le prix.
                                        Le nom du distributeur est récupéré grâce au tableau
                                        $distributeursById préparé par le contrôleur.
                                    */
                                    $distributeurLabel = 'Distributeur inconnu';

                                    if (isset($distributeursById[$vente->getIdDistributeur()])) {
                                        $distributeur = $distributeursById[$vente->getIdDistributeur()];
                                        $distributeurLabel = htmlspecialchars($distributeur->getLibDistrib());
                                    }

                                    /*
                                        number_format() sert uniquement à formater le prix pour l'affichage.
                                        La valeur reste numérique dans l'objet VenduPar.
                                    */
                                    $prixLabel = number_format($vente->getPrix(), 2, ',', ' ') . ' €';
                                ?>

                                <tr>
                                    <td><?= $distributeurLabel ?></td>
                                    <td><?= htmlspecialchars($prixLabel) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>Aucun prix renseigné.</p>
                <?php } ?>
            </section>
        </div>
    </article>
</main>
