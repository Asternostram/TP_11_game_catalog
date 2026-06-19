<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier une plateforme : ' . $plateforme->getLibPlateforme() : 'Ajouter une plateforme';
    $formAction = $isEdit ? 'updatePlateforme' : 'storePlateforme';
    $value = $isEdit ? $plateforme->getLibPlateforme() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez le libellé de la plateforme.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=plateformes">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idPlateforme" value="<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="libPlateforme">Libellé de la plateforme</label>
                <input type="text" id="libPlateforme" name="libPlateforme" value="<?= htmlspecialchars($value) ?>" required>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=plateformes">Annuler</a>
            </div>
        </form>
    </section>
</main>
