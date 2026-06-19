<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Communauté</p>
            <h1>Utilisateurs</h1>
            <p>Liste des comptes enregistrés.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=index">Retour</a>
            <a class="admin-button" href="<?= BASE_URL ?>index.php?controller=admin&action=createUser">Ajouter un utilisateur</a>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel__header">
            <h2>Liste des utilisateurs</h2>
            <span class="admin-count"><?= count($users) ?> entrée(s)</span>
        </div>

        <?php if (!empty($users)) { ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Mail</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($users as $user) { ?>
                        <tr>
                            <td><?= htmlspecialchars($user->getIdUser()) ?></td>
                            <td><?= htmlspecialchars($user->getNom()) ?></td>
                            <td><?= htmlspecialchars($user->getPrenom()) ?></td>
                            <td><?= htmlspecialchars($user->getMail()) ?></td>
                            <td>
                                <?php if ($user->getAdmin() == 1) { ?>
                                    <span class="admin-badge admin-badge--admin">Admin</span>
                                <?php } else { ?>
                                    <span class="admin-badge">Utilisateur</span>
                                <?php } ?>
                            </td>
                            <td class="admin-table__actions">
                                <a class="admin-link admin-link--edit" href="<?= BASE_URL ?>index.php?controller=admin&action=editUser&id=<?= htmlspecialchars($user->getIdUser()) ?>">Modifier</a>

                                <form class="admin-inline-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=deleteUser">
                                    <input type="hidden" name="idUser" value="<?= htmlspecialchars($user->getIdUser()) ?>">
                                    <button class="admin-link admin-link--delete" type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="empty-state">Aucun utilisateur enregistré.</p>
        <?php } ?>
    </section>
</main>
