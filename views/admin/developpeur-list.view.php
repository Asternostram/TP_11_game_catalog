<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Acteurs</p>
            <h1>Développeurs</h1>
            <p>Liste des développeurs référencés dans le catalogue.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createDeveloppeur">Ajouter un développeur</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <div class="admin-panel__header">
            <h2>Liste des développeurs</h2>
            <span class="admin-count"><?= count($developpeurs) ?> entrée(s)</span>
        </div>

        <?php if (!empty($developpeurs)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Développeur</th>
                        <th>Pays</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($developpeurs as $developpeur) { ?>
                        <?php
                            $paysLabel = 'Pays inconnu';

                            if (isset($nationalitesById[$developpeur->getIdPays()])) {
                                $paysLabel = htmlspecialchars($nationalitesById[$developpeur->getIdPays()]->getPays());
                            }
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($developpeur->getIdDeveloppeur()) ?></td>
                            <td><?= htmlspecialchars($developpeur->getNomDeveloppeur()) ?></td>
                            <td><?= $paysLabel ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editDeveloppeur&id=<?= htmlspecialchars($developpeur->getIdDeveloppeur()) ?>">Modifier</a>
                                <a class="admin-link admin-link--delete" href="<?= BASE_URL ?>index.php?controller=admin&action=deleteDeveloppeur&id=<?= htmlspecialchars($developpeur->getIdDeveloppeur()) ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucun développeur enregistré.</p>
        <?php } ?>
    </section>
</main>
