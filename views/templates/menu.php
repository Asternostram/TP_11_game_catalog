<nav class="main-nav">
    <div class="main-nav__left">
        <a class="main-nav__link" href="<?= BASE_URL ?>index.php?controller=home&action=index">
            Accueil
        </a>

        <a class="main-nav__link" href="<?= BASE_URL ?>index.php?controller=game&action=list">
            Catalogue
        </a>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['admin'] == 1) { ?>
            <a class="main-nav__link main-nav__link--admin" href="<?= BASE_URL ?>index.php?controller=admin&action=index">
                Back-office
            </a>
        <?php } ?>
    </div>

    <div class="main-nav__right">
        <?php if (isset($_SESSION['user'])) { ?>
            <span class="main-nav__user">
                Connecté :
                <?= htmlspecialchars($_SESSION['user']['prenom']) ?>
                <?= htmlspecialchars($_SESSION['user']['nom']) ?>
            </span>

            <a class="main-nav__button" href="<?= BASE_URL ?>index.php?controller=auth&action=logout">
                Déconnexion
            </a>
        <?php } else { ?>
            <a class="main-nav__button" href="<?= BASE_URL ?>index.php?controller=auth&action=login">
                Connexion
            </a>

            <a class="main-nav__button main-nav__button--secondary" href="<?= BASE_URL ?>index.php?controller=auth&action=register">
                Inscription
            </a>
        <?php } ?>
    </div>
</nav>