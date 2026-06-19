<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Catalogue</p>
            <h1>Jeux</h1>
            <p>Liste des jeux enregistrés dans le catalogue.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createGame">Ajouter un jeu</a>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel__header">
            <h2>Liste des jeux</h2>
            <span class="admin-count"><?= count($games) ?> entrée(s)</span>
        </div>

        <?php if (!empty($games)) { ?>
            <table class="admin-table admin-table--games">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Éditeur</th>
                        <th>Développeur</th>
                        <th>Prix min.</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($games as $game) { ?>
                        <?php
                            $editeurLabel = 'Non renseigné';
                            $developpeurLabel = 'Non renseigné';
                            $prixLabel = 'Non renseigné';

                            if (isset($editeursById[$game->getIdEditeur()])) {
                                $editeurLabel = htmlspecialchars($editeursById[$game->getIdEditeur()]->getNomEditeur());
                            }

                            if (isset($developpeursById[$game->getIdDeveloppeur()])) {
                                $developpeurLabel = htmlspecialchars($developpeursById[$game->getIdDeveloppeur()]->getNomDeveloppeur());
                            }

                            if (isset($prixMinByGameId[$game->getIdGame()])) {
                                $prixLabel = number_format($prixMinByGameId[$game->getIdGame()], 2, ',', ' ') . ' €';
                            }
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($game->getIdGame()) ?></td>
                            <td>
                                <img class="admin-thumbnail" src="<?= BASE_URL . htmlspecialchars($game->getImagePath()) ?>" alt="Jaquette de <?= htmlspecialchars($game->getTitre()) ?>">
                            </td>
                            <td><?= htmlspecialchars($game->getTitre()) ?></td>
                            <td><?= htmlspecialchars($game->getReleaseDate()) ?></td>
                            <td><?= $editeurLabel ?></td>
                            <td><?= $developpeurLabel ?></td>
                            <td><?= htmlspecialchars($prixLabel) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editGame&id=<?= htmlspecialchars($game->getIdGame()) ?>">Modifier</a>

                                <form class="admin-inline-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=deleteGame">
                                    <input type="hidden" name="idGame" value="<?= htmlspecialchars($game->getIdGame()) ?>">
                                    <button class="admin-link admin-link--delete" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucun jeu enregistré.</p>
        <?php } ?>
    </section>
</main>
