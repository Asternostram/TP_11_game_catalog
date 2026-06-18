<main class="auth-page">
    <section class="auth-card">
        <h1>Connexion</h1>

        <?php if (!empty($error)) { ?>
            <p class="auth-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php } ?>

        <form method="POST" action="<?= BASE_URL ?>index.php?controller=auth&action=loginPost">
            <div class="form-group">
                <label for="mail">Adresse mail</label>
                <input type="email" id="mail" name="mail" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </section>
</main>