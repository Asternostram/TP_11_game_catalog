<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Back-office</p>
            <h1>Plateformes</h1>
            <p>Gérez les plateformes disponibles pour les jeux.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createPlateforme">Ajouter</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste</h2>
            <span class="admin-count"><?= count($plateformes) ?> entrée(s)</span>
        </div>

        <?php if (!empty($plateformes)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plateforme</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($plateformes as $plateforme) { ?>
                        <tr>
                            <td><?= htmlspecialchars($plateforme->getIdPlateforme()) ?></td>
                            <td><?= htmlspecialchars($plateforme->getLibPlateforme()) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editPlateforme&id=<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">Modifier</a>

                                <form class="admin-inline-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=deletePlateforme">
                                    <input type="hidden" name="idPlateforme" value="<?= htmlspecialchars($plateforme->getIdPlateforme()) ?>">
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
