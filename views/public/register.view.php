<main class="auth-page">
    <section class="auth-card">
        <h1>Inscription</h1>

        <p class="auth-intro">
            Créez un compte pour pouvoir publier des commentaires sur les jeux.
        </p>

        <?php if (!empty($error)) { ?>
            <p class="auth-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php } ?>

        <form method="POST" action="<?= BASE_URL ?>index.php?controller=auth&action=registerPost">
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required
                >
            </div>

            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required
                >
            </div>

            <div class="form-group">
                <label for="mail">Adresse mail</label>
                <input type="email" id="mail" name="mail" required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required
                >
            </div>

            <div class="form-group">
                <label for="passwordConfirm">Confirmer le mot de passe</label>
                <input type="password" id="passwordConfirm" name="passwordConfirm" required
                >
            </div>

            <button type="submit">Créer mon compte</button>
        </form>

        <p class="auth-link">
            Déjà un compte ?
            <a href="<?= BASE_URL ?>index.php?controller=auth&action=login">
                Se connecter
            </a>
        </p>
    </section>
</main>