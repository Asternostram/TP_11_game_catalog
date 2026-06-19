<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Catalogue</p>
            <h1>Genres</h1>
            <p>Gérez les entrées disponibles pour le catalogue.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createGenre">Ajouter</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste</h2>
            <span class="admin-count"><?= count($genres) ?> entrée(s)</span>
        </div>

        <?php if (!empty($genres)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Genre</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($genres as $genre) { ?>
                        <tr>
                            <td><?= htmlspecialchars($genre->getIdGenre()) ?></td>
                            <td><?= htmlspecialchars($genre->getLibGenre()) ?></td>
                            <td class="admin-table__actions">
                                <a
                                    class="admin-link admin-link--edit"
                                    href="<?= BASE_URL ?>index.php?controller=admin&action=editGenre&id=<?= htmlspecialchars($genre->getIdGenre()) ?>"
                                >
                                    Modifier
                                </a>

                                <form
                                    class="admin-inline-form"
                                    method="POST"
                                    action="<?= BASE_URL ?>index.php?controller=admin&action=deleteGenre"
                                >
                                    <input
                                        type="hidden"
                                        name="idGenre"
                                        value="<?= htmlspecialchars($genre->getIdGenre()) ?>"
                                    >

                                    <button class="admin-link admin-link--delete" type="submit">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucune entrée enregistrée.</p>
        <?php } ?>
    </section>
</main>
