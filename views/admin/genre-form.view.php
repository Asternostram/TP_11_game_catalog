<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier : ' . $genre->getLibGenre() : 'Ajouter un genre';
    $formAction = $isEdit ? 'updateGenre' : 'storeGenre';
    $value = $isEdit ? $genre->getLibGenre() : '';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <?php if ($genre === null) { ?>
                <h1>Ajouter un genre</h1>
                <p>Créer un nouveau genre pour classer les jeux.</p>
            <?php } else { ?>
                <h1>Modifier un genre</h1>
                <p>Mettre à jour le libellé du genre sélectionné.</p>
            <?php } ?>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=genres">
                Retour
            </a>
        </div>
    </section>

    <section class="admin-panel admin-form-panel">
        <form
            class="admin-form"
            method="POST"
            action="<?= BASE_URL ?>index.php?controller=admin&action=<?= htmlspecialchars($formAction) ?>"
        >
            <?php if ($genre !== null) { ?>
                <input
                    type="hidden"
                    name="idGenre"
                    value="<?= htmlspecialchars($genre->getIdGenre()) ?>"
                >
            <?php } ?>

            <div class="form-group">
                <label for="libGenre">Libellé du genre</label>
                <input
                    type="text"
                    id="libGenre"
                    name="libGenre"
                    value="<?php if ($genre !== null) { echo htmlspecialchars($genre->getLibGenre()); } ?>"
                    required
                >
            </div>

            <div class="admin-form__actions">
                <button class="admin-button" type="submit">
                    <?php if ($genre === null) { ?>
                        Ajouter le genre
                    <?php } else { ?>
                        Enregistrer les modifications
                    <?php } ?>
                </button>

                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=genres">
                    Annuler
                </a>
            </div>
        </form>
    </section>
</main>