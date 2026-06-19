<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Acteurs</p>
            <h1>Éditeurs</h1>
            <p>Gérez les éditeurs et leur pays.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createEditeur">Ajouter un éditeur</a>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel__header">
            <h2>Liste des éditeurs</h2>
            <span class="admin-count"><?= count($editeurs) ?> entrée(s)</span>
        </div>

        <?php if (!empty($editeurs)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Éditeur</th>
                        <th>Pays</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($editeurs as $editeur) { ?>
                        <?php
                            $paysLabel = 'Non renseigné';

                            if (isset($nationalitesById[$editeur->getIdPays()])) {
                                $paysLabel = htmlspecialchars($nationalitesById[$editeur->getIdPays()]->getPays());
                            }
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($editeur->getIdEditeur()) ?></td>
                            <td><?= htmlspecialchars($editeur->getNomEditeur()) ?></td>
                            <td><?= $paysLabel ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editEditeur&id=<?= htmlspecialchars($editeur->getIdEditeur()) ?>">Modifier</a>

                                <form class="admin-inline-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=deleteEditeur">
                                    <input type="hidden" name="idEditeur" value="<?= htmlspecialchars($editeur->getIdEditeur()) ?>">
                                    <button class="admin-link admin-link--delete" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucun éditeur enregistré.</p>
        <?php } ?>
    </section>
</main>
