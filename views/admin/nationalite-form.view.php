<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier une nationalité : ' . $nationalite->getPays() : 'Ajouter une nationalité';
    $formAction = $isEdit ? 'updateNationalite' : 'storeNationalite';
    $value = $isEdit ? $nationalite->getPays() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez le pays.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=nationalites">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idPays" value="<?= htmlspecialchars($nationalite->getIdPays()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="pays">Pays</label>
                <input type="text" id="pays" name="pays" value="<?= htmlspecialchars($value) ?>" required>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=nationalites">Annuler</a>
            </div>
        </form>
    </section>
</main>
