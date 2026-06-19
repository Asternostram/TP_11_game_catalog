<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1>Nationalités</h1>
            <p>Gérez les pays associés aux éditeurs et développeurs.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createNationalite">Ajouter</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste</h2>
            <span class="admin-count"><?= count($nationalites) ?> entrée(s)</span>
        </div>

        <?php if (!empty($nationalites)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pays</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($nationalites as $nationalite) { ?>
                        <tr>
                            <td><?= htmlspecialchars($nationalite->getIdPays()) ?></td>
                            <td><?= htmlspecialchars($nationalite->getPays()) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editNationalite&id=<?= htmlspecialchars($nationalite->getIdPays()) ?>">Modifier</a>

                                <form class="admin-inline-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=deleteNationalite">
                                    <input type="hidden" name="idPays" value="<?= htmlspecialchars($nationalite->getIdPays()) ?>">
                                    <button class="admin-link admin-link--delete" type="submit">Supprimer</button>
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
