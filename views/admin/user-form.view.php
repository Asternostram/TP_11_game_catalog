<?php
    $isEdit = ($formMode === 'edit');
    $pageTitle = $isEdit ? 'Modifier : ' . $user->getPrenom() . ' ' . $user->getNom() : 'Ajouter un utilisateur';
    $formAction = $isEdit ? 'updateUser' : 'storeUser';
?>

<main class="admin-page">
    <section class="admin-header admin-header--with-actions">
        <div>
            <p class="admin-header__eyebrow">Communauté</p>
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p>Gérez l'identité du compte et son rôle.</p>
        </div>

        <div class="admin-header__actions">
            <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=users">Retour</a>
        </div>
    </section>

    <section class="admin-panel admin-panel--narrow">
        <form class="admin-form" method="POST" action="<?= BASE_URL ?>index.php?controller=admin&action=<?= $formAction ?>">
            <?php if ($isEdit) { ?>
                <input type="hidden" name="idUser" value="<?= htmlspecialchars($user->getIdUser()) ?>">
            <?php } ?>

            <div class="admin-form-grid">
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= $isEdit ? htmlspecialchars($user->getPrenom()) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= $isEdit ? htmlspecialchars($user->getNom()) : '' ?>" required>
                </div>

                <div class="form-group admin-field--full">
                    <label for="mail">Adresse mail</label>
                    <input type="email" id="mail" name="mail" value="<?= $isEdit ? htmlspecialchars($user->getMail()) : '' ?>" required>
                </div>

                <div class="form-group admin-field--full">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" <?= $isEdit ? '' : 'required' ?>>
                </div>

                <div class="form-group admin-field--full">
                    <label for="admin">Rôle</label>
                    <select id="admin" name="admin" required>
                        <option value="0" <?= ($isEdit && $user->getAdmin() == 0) ? 'selected' : '' ?>>Utilisateur</option>
                        <option value="1" <?= ($isEdit && $user->getAdmin() == 1) ? 'selected' : '' ?>>Administrateur</option>
                    </select>
                </div>
            </div>

            <div class="admin-form-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button admin-button--secondary" href="<?= BASE_URL ?>index.php?controller=admin&action=users">Annuler</a>
            </div>
        </form>
    </section>
</main>
