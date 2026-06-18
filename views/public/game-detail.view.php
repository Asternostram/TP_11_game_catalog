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
                                        Le nom du distributeur est retrouvé grâce au tableau
                                        $distributeursById préparé par le contrôleur.
                                    */
                                    $distributeurLabel = 'Distributeur inconnu';

                                    if (isset($distributeursById[$vente->getIdDistributeur()])) {
                                        $distributeur = $distributeursById[$vente->getIdDistributeur()];
                                        $distributeurLabel = htmlspecialchars($distributeur->getLibDistrib());
                                    }

                                    /*
                                        number_format() sert uniquement à préparer le prix
                                        pour l'affichage : deux décimales, virgule décimale
                                        et ajout du symbole euro.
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

            <section class="game-detail__section">
                <h2>Commentaires</h2>

                <?php if (!empty($commentaires)) { ?>
                    <div class="comment-list">
                        <?php foreach ($commentaires as $commentaire) { ?>
                            <?php
                                /*
                                    Commentaire contient l'id de l'utilisateur.
                                    Le nom de l'auteur est retrouvé grâce au tableau $usersById
                                    préparé par le contrôleur.
                                */
                                $authorLabel = 'Utilisateur inconnu';

                                if (isset($usersById[$commentaire->getIdUser()])) {
                                    $user = $usersById[$commentaire->getIdUser()];
                                    $authorLabel = htmlspecialchars($user->getPrenom()) . ' ' . htmlspecialchars($user->getNom());
                                }
                            ?>

                            <article class="comment-card">
                                <div class="comment-card__header">
                                    <h3><?= $authorLabel ?></h3>
                                    <span><?= htmlspecialchars($commentaire->getNote()) ?>/20</span>
                                </div>

                                <p><?= htmlspecialchars($commentaire->getCommentaire()) ?></p>
                            </article>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p>Aucun commentaire pour le moment.</p>
                <?php } ?>

                <?php if (isset($_SESSION['user'])) { ?>
                    <form class="comment-form" method="POST" action="<?= BASE_URL ?>index.php?controller=commentaire&action=store">
                        <h3>Ajouter un commentaire</h3>

                        <input type="hidden" name="idGame" value="<?= htmlspecialchars($game->getIdGame()) ?>">

                        <div class="form-group">
                            <label for="note">
                                Note sur 20
                            </label>
                            <input type="number" id="note" name="note" min="0" max="20" required>
                        </div>

                        <div class="form-group">
                            <label for="commentaire">
                                Commentaire
                            </label>
                            <textarea id="commentaire" name="commentaire" rows="4" required
                            ></textarea>
                        </div>

                        <button type="submit">Publier le commentaire</button>
                    </form>
                <?php } else { ?>
                    <p class="comment-info">
                        <a href="<?= BASE_URL ?>index.php?controller=auth&action=login">
                            Connectez-vous
                        </a>
                        pour pouvoir commenter ce jeu.
                    </p>
                <?php } ?>
            </section>
        </div>
    </article>
</main>