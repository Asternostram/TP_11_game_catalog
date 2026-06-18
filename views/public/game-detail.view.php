<main class="game-detail-page">
    <?php if (isset($_SESSION['flash_error']) || isset($_SESSION['flash_success'])) { ?>
        <div class="flash-popup">
            <?php if (isset($_SESSION['flash_error'])) { ?>
                <div class="flash-popup__message flash-popup__message--error">
                    <p><?= htmlspecialchars($_SESSION['flash_error']) ?></p>

                    <button class="flash-popup__close" type="button">
                        ×
                    </button>
                </div>

                <?php unset($_SESSION['flash_error']); ?>
            <?php } ?>

            <?php if (isset($_SESSION['flash_success'])) { ?>
                <div class="flash-popup__message flash-popup__message--success">
                    <p><?= htmlspecialchars($_SESSION['flash_success']) ?></p>

                    <button class="flash-popup__close" type="button">
                        ×
                    </button>
                </div>

                <?php unset($_SESSION['flash_success']); ?>
            <?php } ?>
        </div>
    <?php } ?>

    <a class="back-link" href="<?= BASE_URL ?>index.php?controller=game&action=list">
        ← Retour au catalogue
    </a>

    <article class="game-detail-hero">
        <div class="game-detail-cover">
            <img
                class="game-detail-cover__image"
                src="<?= BASE_URL . htmlspecialchars($game->getImagePath()) ?>"
                alt="Jaquette de <?= htmlspecialchars($game->getTitre()) ?>"
            >
        </div>

        <div class="game-detail-summary">
            <p class="game-detail-summary__eyebrow">Fiche jeu</p>
            <h1><?= htmlspecialchars($game->getTitre()) ?></h1>

            <p class="game-detail-summary__date">
                Sortie : <?= htmlspecialchars($game->getReleaseDate()) ?>
            </p>

            <p class="game-detail-summary__description">
                <?= htmlspecialchars($game->getDescription()) ?>
            </p>

            <div class="game-detail-meta-grid">
                <div class="game-detail-meta-card">
                    <span>Éditeur</span>

                    <strong>
                        <?php if ($editeur !== null) { ?>
                            <?= htmlspecialchars($editeur->getNomEditeur()) ?>

                            <?php if ($paysEditeur !== null) { ?>
                                <small><?= htmlspecialchars($paysEditeur->getPays()) ?></small>
                            <?php } ?>
                        <?php } else { ?>
                            Non renseigné
                        <?php } ?>
                    </strong>
                </div>

                <div class="game-detail-meta-card">
                    <span>Développeur</span>

                    <strong>
                        <?php if ($developpeur !== null) { ?>
                            <?= htmlspecialchars($developpeur->getNomDeveloppeur()) ?>

                            <?php if ($paysDeveloppeur !== null) { ?>
                                <small><?= htmlspecialchars($paysDeveloppeur->getPays()) ?></small>
                            <?php } ?>
                        <?php } else { ?>
                            Non renseigné
                        <?php } ?>
                    </strong>
                </div>
            </div>
        </div>
    </article>

    <div class="game-detail-layout">
        <section class="detail-panel">
            <h2>Genres</h2>

            <?php if (!empty($genres)) { ?>
                <ul class="tag-list">
                    <?php foreach ($genres as $genre) { ?>
                        <li><?= htmlspecialchars($genre->getLibGenre()) ?></li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="empty-state">Aucun genre renseigné.</p>
            <?php } ?>
        </section>

        <section class="detail-panel">
            <h2>Thèmes</h2>

            <?php if (!empty($themes)) { ?>
                <ul class="tag-list">
                    <?php foreach ($themes as $theme) { ?>
                        <li><?= htmlspecialchars($theme->getLibTheme()) ?></li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="empty-state">Aucun thème renseigné.</p>
            <?php } ?>
        </section>

        <section class="detail-panel">
            <h2>Plateformes</h2>

            <?php if (!empty($plateformes)) { ?>
                <ul class="tag-list">
                    <?php foreach ($plateformes as $plateforme) { ?>
                        <li><?= htmlspecialchars($plateforme->getLibPlateforme()) ?></li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="empty-state">Aucune plateforme renseignée.</p>
            <?php } ?>
        </section>

        <section class="detail-panel detail-panel--wide">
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
                <p class="empty-state">Aucun prix renseigné.</p>
            <?php } ?>
        </section>

        <section class="detail-panel detail-panel--comments">
            <div class="comment-section__header">
                <div>
                    <h2>Commentaires</h2>
                    <p>Consultez les avis des utilisateurs enregistrés.</p>
                </div>
            </div>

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

                            /*
                                Un utilisateur connecté peut modifier ou supprimer son propre commentaire.
                                Le contrôleur refait cette vérification avant toute modification en base.
                            */
                            $canManageComment = isset($_SESSION['user'])
                                && $_SESSION['user']['idUser'] == $commentaire->getIdUser();

                            $commentCardClass = 'comment-card';

                            if ($canManageComment) {
                                $commentCardClass .= ' comment-card--own';
                            }
                        ?>

                        <article class="<?= $commentCardClass ?>">
                            <div class="comment-card__header">
                                <div class="comment-card__author">
                                    <h3><?= $authorLabel ?></h3>

                                    <?php if ($canManageComment) { ?>
                                        <span class="comment-card__badge">Votre commentaire</span>
                                    <?php } ?>
                                </div>

                                <span class="comment-card__rating">
                                    <?= htmlspecialchars($commentaire->getNote()) ?>/20
                                </span>
                            </div>

                            <p class="comment-card__text">
                                <?= htmlspecialchars($commentaire->getCommentaire()) ?>
                            </p>

                            <?php if ($canManageComment) { ?>
                                <div class="comment-actions">
                                    <details class="comment-edit">
                                        <summary>Modifier mon commentaire</summary>

                                        <form
                                            class="comment-form comment-form--edit"
                                            method="POST"
                                            action="<?= BASE_URL ?>index.php?controller=commentaire&action=update"
                                        >
                                            <input
                                                type="hidden"
                                                name="idGame"
                                                value="<?= htmlspecialchars($game->getIdGame()) ?>"
                                            >

                                            <div class="form-group">
                                                <label for="edit-note-<?= htmlspecialchars($commentaire->getIdUser()) ?>">
                                                    Note sur 20
                                                </label>
                                                <input
                                                    type="number"
                                                    id="edit-note-<?= htmlspecialchars($commentaire->getIdUser()) ?>"
                                                    name="note"
                                                    min="0"
                                                    max="20"
                                                    value="<?= htmlspecialchars($commentaire->getNote()) ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="form-group">
                                                <label for="edit-commentaire-<?= htmlspecialchars($commentaire->getIdUser()) ?>">
                                                    Commentaire
                                                </label>
                                                <textarea
                                                    id="edit-commentaire-<?= htmlspecialchars($commentaire->getIdUser()) ?>"
                                                    name="commentaire"
                                                    rows="4"
                                                    required
                                                ><?= htmlspecialchars($commentaire->getCommentaire()) ?></textarea>
                                            </div>

                                            <button class="comment-form__button" type="submit">
                                                Enregistrer la modification
                                            </button>
                                        </form>
                                    </details>

                                    <form
                                        class="comment-delete"
                                        method="POST"
                                        action="<?= BASE_URL ?>index.php?controller=commentaire&action=delete"
                                    >
                                        <input
                                            type="hidden"
                                            name="idGame"
                                            value="<?= htmlspecialchars($game->getIdGame()) ?>"
                                        >

                                        <button class="comment-delete__button" type="submit">
                                            Supprimer mon commentaire
                                        </button>
                                    </form>
                                </div>
                            <?php } ?>
                        </article>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p class="empty-state">Aucun commentaire pour le moment.</p>
            <?php } ?>

            <?php if (isset($_SESSION['user']) && $currentUserCommentaire === null) { ?>
                <form
                    class="comment-form comment-form--add"
                    method="POST"
                    action="<?= BASE_URL ?>index.php?controller=commentaire&action=store"
                >
                    <h3>Ajouter un commentaire</h3>

                    <input
                        type="hidden"
                        name="idGame"
                        value="<?= htmlspecialchars($game->getIdGame()) ?>"
                    >

                    <div class="form-group">
                        <label for="note">Note sur 20</label>
                        <input
                            type="number"
                            id="note"
                            name="note"
                            min="0"
                            max="20"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="commentaire">Commentaire</label>
                        <textarea
                            id="commentaire"
                            name="commentaire"
                            rows="4"
                            required
                        ></textarea>
                    </div>

                    <button class="comment-form__button" type="submit">
                        Publier le commentaire
                    </button>
                </form>
            <?php } elseif (isset($_SESSION['user'])) { ?>
                <p class="comment-info">
                    Vous avez déjà commenté ce jeu. Vous pouvez modifier ou supprimer votre commentaire depuis sa carte.
                </p>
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
</main>
