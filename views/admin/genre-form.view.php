<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un genre : ' . $genre->getLibGenre() : 'Ajouter un genre';
    $formAction = $isEdit ? 'updateGenre' : 'storeGenre';
    $value = $isEdit ? $genre->getLibGenre() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez le libellé du genre.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=genres">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idGenre" value="<?= htmlspecialchars($genre->getIdGenre()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="libGenre">Libellé du genre</label>
                <input type="text" id="libGenre" name="libGenre" value="<?= htmlspecialchars($value) ?>" required>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=genres">Annuler</a>
            </div>
        </form>
    </section>
</main>
