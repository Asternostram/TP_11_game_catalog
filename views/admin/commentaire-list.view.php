<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Communauté</p>
            <h1>Commentaires</h1>
            <p>Liste des avis publiés sur les fiches de jeux.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createCommentaire">Ajouter un commentaire</a>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel__header">
            <h2>Liste des commentaires</h2>
            <span class="admin-count"><?= count($commentaires) ?> entrée(s)</span>
        </div>

        <?php if (!empty($commentaires)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Auteur</th>
                        <th>Jeu</th>
                        <th>Note</th>
                        <th>Commentaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($commentaires as $commentaire) { ?>
                        <?php
                            $authorLabel = 'Utilisateur inconnu';
                            $gameLabel = 'Jeu inconnu';

                            if (isset($usersById[$commentaire->getIdUser()])) {
                                $user = $usersById[$commentaire->getIdUser()];
                                $authorLabel = htmlspecialchars($user->getPrenom()) . ' ' . htmlspecialchars($user->getNom());
                            }

                            if (isset($gamesById[$commentaire->getIdGame()])) {
                                $gameLabel = htmlspecialchars($gamesById[$commentaire->getIdGame()]->getTitre());
                            }
                        ?>

                        <tr>
                            <td><?= $authorLabel ?></td>
                            <td><?= $gameLabel ?></td>
                            <td><span class="admin-badge"><?= htmlspecialchars($commentaire->getNote()) ?>/20</span></td>
                            <td class="admin-table__comment"><?= htmlspecialchars($commentaire->getCommentaire()) ?></td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editCommentaire&idUser=<?= htmlspecialchars($commentaire->getIdUser()) ?>&idGame=<?= htmlspecialchars($commentaire->getIdGame()) ?>">Modifier</a>
                                <a class="admin-link admin-link--delete" href="<?= BASE_URL ?>index.php?controller=admin&action=deleteCommentaire&idUser=<?= htmlspecialchars($commentaire->getIdUser()) ?>&idGame=<?= htmlspecialchars($commentaire->getIdGame()) ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucun commentaire enregistré.</p>
        <?php } ?>
    </section>
</main>
