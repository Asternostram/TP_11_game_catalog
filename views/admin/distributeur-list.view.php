<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Acteurs</p>
            <h1>Distributeurs</h1>
            <p>Gérez les entrées disponibles pour le catalogue.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createDistributeur">Ajouter</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste</h2>
            <span class="admin-count"><?= count($distributeurs) ?> entrée(s)</span>
        </div>

        <?php if (!empty($distributeurs)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Distributeur</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($distributeurs as $distributeur) { ?>
                        <tr>
                            <td><?= htmlspecialchars($distributeur->getIdDistributeur()) ?></td>
                            <td><?= htmlspecialchars($distributeur->getLibDistrib()) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editDistributeur&id=<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">Modifier</a>
                                <a class="admin-link admin-link--delete" href="<?= BASE_URL ?>index.php?controller=admin&action=deleteDistributeur&id=<?= htmlspecialchars($distributeur->getIdDistributeur()) ?>">Supprimer</a>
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
