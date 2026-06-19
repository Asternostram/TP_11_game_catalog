<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Catalogue</p>
            <h1>Thèmes</h1>
            <p>Gérez les entrées disponibles pour le catalogue.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createTheme">Ajouter</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste</h2>
            <span class="admin-count"><?= count($themes) ?> entrée(s)</span>
        </div>

        <?php if (!empty($themes)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thème</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($themes as $theme) { ?>
                        <tr>
                            <td><?= htmlspecialchars($theme->getIdTheme()) ?></td>
                            <td><?= htmlspecialchars($theme->getLibTheme()) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editTheme&id=<?= htmlspecialchars($theme->getIdTheme()) ?>">Modifier</a>
                                <a class="admin-link admin-link--delete" href="<?= BASE_URL ?>index.php?controller=admin&action=deleteTheme&id=<?= htmlspecialchars($theme->getIdTheme()) ?>">Supprimer</a>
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
