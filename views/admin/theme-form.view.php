<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un thème : ' . $theme->getLibTheme() : 'Ajouter un thème';
    $formAction = $isEdit ? 'updateTheme' : 'storeTheme';
    $value = $isEdit ? $theme->getLibTheme() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez le libellé du thème.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=themes">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idTheme" value="<?= htmlspecialchars($theme->getIdTheme()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="libTheme">Libellé du thème</label>
                <input type="text" id="libTheme" name="libTheme" value="<?= htmlspecialchars($value) ?>" required>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=themes">Annuler</a>
            </div>
        </form>
    </section>
</main>
