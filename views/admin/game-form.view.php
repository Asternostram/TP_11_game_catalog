<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier un jeu' : 'Ajouter un jeu';
    $formAction = $isEdit ? 'updateGame' : 'storeGame';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Catalogue</p>
            <h1><?= $pageTitle ?></h1>
            <p>Composez la fiche du jeu, ses classifications, ses plateformes et ses prix de vente.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=games">Retour aux jeux</a>
        </div>
    </section>

    <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= $formAction ?>" enctype="multipart/form-data">
        <?php if ($isEdit) { ?>
            <input type="hidden" name="idGame" value="<?= htmlspecialchars($game->getIdGame()) ?>">
        <?php } ?>

        <section class="admin-panel admin-form-section">
            <div class="admin-panel__header">
                <h2>Informations générales</h2>
            </div>

            <div class="admin-form-grid">
                <div class="form-group">
                    <label for="titre">Titre</label>
                    <input type="text" id="titre" name="titre" value="<?= $isEdit ? htmlspecialchars($game->getTitre()) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="releaseDate">Date de sortie</label>
                    <input type="date" id="releaseDate" name="releaseDate" value="<?= $isEdit ? htmlspecialchars($game->getReleaseDate()) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="idEditeur">Éditeur</label>
                    <select id="idEditeur" name="idEditeur" required>
                        <option value="">Choisir un éditeur</option>
                        <?php foreach ($editeurs as $editeur) { ?>
                            <option value="<?= htmlspecialchars($editeur->getIdEditeur()) ?>" <?= ($isEdit && $game->getIdEditeur() == $editeur->getIdEditeur()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($editeur->getNomEditeur()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="idDeveloppeur">Développeur</label>
                    <select id="idDeveloppeur" name="idDeveloppeur" required>
                        <option value="">Choisir un développeur</option>
                        <?php foreach ($developpeurs as $developpeur) { ?>
                            <option value="<?= htmlspecialchars($developpeur->getIdDeveloppeur()) ?>" <?= ($isEdit && $game->getIdDeveloppeur() == $developpeur->getIdDeveloppeur()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($developpeur->getNomDeveloppeur()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group admin-field--full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required><?= $isEdit ? htmlspecialchars($game->getDescription()) : '' ?></textarea>
                </div>

                <div class="form-group admin-field--full">
                    <label for="imageFile"><?= $isEdit ? 'Nouvelle image' : 'Image du jeu' ?></label>

                    <?php if ($isEdit && !empty($game->getImagePath())) { ?>
                        <div class="admin-current-image">
                            <img class="admin-current-image__preview" src="<?= BASE_URL . htmlspecialchars($game->getImagePath()) ?>" alt="Image actuelle de <?= htmlspecialchars($game->getTitre()) ?>">
                            <span>Image actuelle</span>
                        </div>
                    <?php } ?>

                    <input type="file" id="imageFile" name="imageFile" accept="image/jpeg,image/png,image/webp">
                    <small>Formats acceptés : JPG, PNG ou WEBP, 5 Mo maximum.</small>
                </div>
            </div>
        </section>

        <section class="admin-panel admin-form-section admin-relation-builder" data-relation-builder data-hidden-name="genres[]">
            <div class="admin-panel__header">
                <h2>Genres</h2>
            </div>

            <div class="admin-relation-picker">
                <div class="form-group">
                    <label for="genrePicker">Ajouter un genre</label>
                    <select id="genrePicker" data-relation-select>
                        <option value="">Choisir un genre</option>
                        <?php foreach ($genres as $genre) { ?>
                            <option value="<?= htmlspecialchars($genre->getIdGenre()) ?>">
                                <?= htmlspecialchars($genre->getLibGenre()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button class="admin-button" type="button" data-relation-add>Ajouter</button>
            </div>

            <div class="admin-pill-list" data-relation-list>
                <?php foreach ($genres as $genre) { ?>
                    <?php if (in_array($genre->getIdGenre(), $selectedGenreIds)) { ?>
                        <span class="admin-pill" data-relation-pill-value="<?= htmlspecialchars($genre->getIdGenre()) ?>">
                            <?= htmlspecialchars($genre->getLibGenre()) ?>
                            <input type="hidden" name="genres[]" value="<?= htmlspecialchars($genre->getIdGenre()) ?>">
                            <button class="admin-pill__remove" type="button" data-relation-remove>×</button>
                        </span>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>

        <section class="admin-panel admin-form-section admin-relation-builder" data-relation-builder data-hidden-name="themes[]">
            <div class="admin-panel__header">
                <h2>Thèmes</h2>
            </div>

            <div class="admin-relation-picker">
                <div class="form-group">
                    <label for="themePicker">Ajouter un thème</label>
                    <select id="themePicker" data-relation-select>
                        <option value="">Choisir un thème</option>
                        <?php foreach ($themes as $theme) { ?>
                            <option value="<?= htmlspecialchars($theme->getIdTheme()) ?>">
                                <?= htmlspecialchars($theme->getLibTheme()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button class="admin-button" type="button" data-relation-add>Ajouter</button>
            </div>

            <div class="admin-pill-list" data-relation-list>
                <?php foreach ($themes as $theme) { ?>
                    <?php if (in_array($theme->getIdTheme(), $selectedThemeIds)) { ?>
                        <span class="admin-pill" data-relation-pill-value="<?= htmlspecialchars($theme->getIdTheme()) ?>">
                            <?= htmlspecialchars($theme->getLibTheme()) ?>
                            <input type="hidden" name="themes[]" value="<?= htmlspecialchars($theme->getIdTheme()) ?>">
                            <button class="admin-pill__remove" type="button" data-relation-remove>×</button>
                        </span>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>

        <section class="admin-panel admin-form-section admin-relation-builder" data-relation-builder data-hidden-name="plateformes[]">
            <div class="admin-panel__header">
                <h2>Plateformes</h2>
            </div>

            <div class="admin-relation-picker">
                <div class="form-group">
                    <label for="plateformePicker">Ajouter une plateforme</label>
                    <select id="plateformePicker" data-relation-select>
                        <option value="">Choisir une plateforme</option>
                        <?php foreach ($plateformes as $plateforme) { ?>
                            <option value="<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">
                                <?= htmlspecialchars($plateforme->getLibPlateforme()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button class="admin-button" type="button" data-relation-add>Ajouter</button>
            </div>

            <div class="admin-pill-list" data-relation-list>
                <?php foreach ($plateformes as $plateforme) { ?>
                    <?php if (in_array($plateforme->getIdPlateforme(), $selectedPlateformeIds)) { ?>
                        <span class="admin-pill" data-relation-pill-value="<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">
                            <?= htmlspecialchars($plateforme->getLibPlateforme()) ?>
                            <input type="hidden" name="plateformes[]" value="<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">
                            <button class="admin-pill__remove" type="button" data-relation-remove>×</button>
                        </span>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>

        <section class="admin-panel admin-form-section admin-price-builder" data-price-builder>
            <div class="admin-panel__header">
                <h2>Prix par distributeur</h2>
            </div>

            <div class="admin-relation-picker admin-relation-picker--price">
                <div class="form-group">
                    <label for="distributeurPicker">Ajouter un distributeur</label>
                    <select id="distributeurPicker" data-price-select>
                        <option value="">Choisir un distributeur</option>
                        <?php foreach ($distributeurs as $distributeur) { ?>
                            <option value="<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">
                                <?= htmlspecialchars($distributeur->getLibDistrib()) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pricePicker">Prix</label>
                    <input type="number" step="0.01" min="0" id="pricePicker" data-price-input placeholder="Ex. 59.99">
                </div>

                <button class="admin-button" type="button" data-price-add>Ajouter</button>
            </div>

            <div class="admin-price-list" data-price-list>
                <?php foreach ($distributeurs as $distributeur) { ?>
                    <?php if (isset($ventesByDistributeurId[$distributeur->getIdDistributeur()])) { ?>
                        <div class="admin-price-pill" data-price-row-value="<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">
                            <input type="hidden" name="distributeurs[]" value="<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">

                            <span class="admin-price-pill__label">
                                <?= htmlspecialchars($distributeur->getLibDistrib()) ?>
                            </span>

                            <input
                                class="admin-price-pill__input"
                                type="number"
                                step="0.01"
                                min="0"
                                name="prix[<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>]"
                                value="<?= htmlspecialchars($ventesByDistributeurId[$distributeur->getIdDistributeur()]) ?>"
                                required
                            >

                            <button class="admin-pill__remove" type="button" data-price-remove>×</button>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>

        <div class="admin-form-actions">
            <button class="admin-button" type="submit">Enregistrer</button>
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=games">Annuler</a>
        </div>
    </form>
</main>
