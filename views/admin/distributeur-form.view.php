<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un distributeur : ' . $distributeur->getLibDistrib() : 'Ajouter un distributeur';
    $formAction = $isEdit ? 'updateDistributeur' : 'storeDistributeur';
    $value = $isEdit ? $distributeur->getLibDistrib() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez le libellé du distributeur.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=distributeurs">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idDistributeur" value="<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="libDistrib">Libellé du distributeur</label>
                <input type="text" id="libDistrib" name="libDistrib" value="<?= htmlspecialchars($value) ?>" required>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=distributeurs">Annuler</a>
            </div>
        </form>
    </section>
</main>
