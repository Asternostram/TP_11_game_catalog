<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un commentaire' : 'Ajouter un commentaire';
    $formAction = $isEdit ? 'updateCommentaire' : 'storeCommentaire';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Communauté</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Associez un avis à un utilisateur et à un jeu.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=commentaires">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= $formAction ?>">
            <div class="admin-form-grid">
                <div class="form-group">
                    <label for="idUser">Utilisateur</label>
                    <select id="idUser" name="idUser" required <?= $isEdit ? 'disabled' : '' ?>>
                        <option value="">Choisir un utilisateur</option>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?= htmlspecialchars($user->getIdUser()) ?>" <?= ($isEdit && $commentaire->getIdUser() == $user->getIdUser()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($user->getPrenom()) ?> <?= htmlspecialchars($user->getNom()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="idGame">Jeu</label>
                    <select id="idGame" name="idGame" required <?= $isEdit ? 'disabled' : '' ?>>
                        <option value="">Choisir un jeu</option>
                        <?php foreach ($games as $game) { ?>
                            <option value="<?= htmlspecialchars($game->getIdGame()) ?>" <?= ($isEdit && $commentaire->getIdGame() == $game->getIdGame()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($game->getTitre()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <?php if ($isEdit) { ?>
                    <input type="hidden" name="idUser" value="<?= htmlspecialchars($commentaire->getIdUser()) ?>">
                    <input type="hidden" name="idGame" value="<?= htmlspecialchars($commentaire->getIdGame()) ?>">
                <?php } ?>

                <div class="form-group admin-field--full">
                    <label for="note">Note sur 20</label>
                    <input type="number" id="note" name="note" min="0" max="20" value="<?= $isEdit ? htmlspecialchars($commentaire->getNote()) : '' ?>" required>
                </div>

                <div class="form-group admin-field--full">
                    <label for="commentaire">Commentaire</label>
                    <textarea id="commentaire" name="commentaire" rows="5" required><?= $isEdit ? htmlspecialchars($commentaire->getCommentaire()) : '' ?></textarea>
                </div>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=commentaires">Annuler</a>
            </div>
        </form>
    </section>
</main>
