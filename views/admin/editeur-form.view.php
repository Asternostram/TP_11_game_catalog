<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un éditeur : ' . $editeur->getNomEditeur() : 'Ajouter un éditeur';
    $formAction = $isEdit ? 'updateEditeur' : 'storeEditeur';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Acteurs</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Renseignez l'identité et le pays associé.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=editeurs">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idEditeur" value="<?= htmlspecialchars($editeur->getIdEditeur()) ?>">
            <?php } ?>

            <div class="form-group">
                <label for="nomEditeur">Nom de l'éditeur</label>
                <input type="text" id="nomEditeur" name="nomEditeur" value="<?= $isEdit ? htmlspecialchars($editeur->getNomEditeur()) : '' ?>" required>
            </div>

            <div class="form-group">
                <label for="idPays">Pays</label>
                <select id="idPays" name="idPays" required>
                    <option value="">Choisir un pays</option>
                    <?php foreach ($nationalites as $nationalite) { ?>
                        <option value="<?= htmlspecialchars($nationalite->getIdPays()) ?>" <?= ($isEdit && $editeur->getIdPays() == $nationalite->getIdPays()) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($nationalite->getPays()) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=editeurs">Annuler</a>
            </div>
        </form>
    </section>
</main>
