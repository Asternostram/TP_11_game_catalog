<main class="auth-page">
    <section class="auth-card">
        <h1>Connexion</h1>

        <p class="auth-intro">
            Connectez-vous pour accéder aux fonctionnalités réservées aux utilisateurs enregistrés.
        </p>

        <?php if (!empty($error)) { ?>
            <p class="auth-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php } ?>

        <form method="POST" action="<?= BASE_URL ?>index.php?controller=auth&action=loginPost">
            <div class="form-group">
                <label for="mail">Adresse mail</label>
                <input
                    type="email"
                    id="mail"
                    name="mail"
                    placeholder="exemple@mail.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    required
                >
            </div>

            <button type="submit">Se connecter</button>
        </form>
        <p class="auth-link">
            Pas encore de compte ?
            <a href="<?= BASE_URL ?>index.php?controller=auth&action=register">
                Créer un compte
            </a>
        </p>
    </section>
</main>