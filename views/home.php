<main class="home-page">
    <section class="home-hero">
        <div class="home-hero__content">
            <p class="home-eyebrow">Game Catalog</p>

            <h1>Explorez votre catalogue de jeux vidéo.</h1>

            <p class="home-hero__text">
                Consultez les fiches détaillées, comparez les plateformes, découvrez les prix par distributeur
                et partagez votre avis grâce aux commentaires.
            </p>

            <div class="home-actions">
                <a class="home-button" href="<?= BASE_URL ?>index.php?controller=game&action=list">
                    Voir le catalogue
                </a>

                <?php if (!isset($_SESSION['user'])) { ?>
                    <a class="home-button home-button--secondary" href="<?= BASE_URL ?>index.php?controller=auth&action=register">
                        Créer un compte
                    </a>
                <?php } ?>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['admin'] == 1) { ?>
                    <a class="home-button home-button--admin" href="<?= BASE_URL ?>index.php?controller=admin&action=index">
                        Accéder au back-office
                    </a>
                <?php } ?>
            </div>
        </div>

        <div class="home-hero__panel">
            <h2>Un catalogue complet</h2>

            <ul>
                <li>Fiches détaillées des jeux</li>
                <li>Genres, thèmes et plateformes</li>
                <li>Prix par distributeur</li>
                <li>Commentaires des utilisateurs</li>
            </ul>
        </div>
    </section>

    <section class="home-section">
        <div class="home-section__header">
            <h2>Fonctionnalités principales</h2>
            <p>Une interface publique pour consulter les jeux, et un espace administrateur pour gérer le catalogue.</p>
        </div>

        <div class="home-card-grid">
            <article class="home-card">
                <h3>Catalogue public</h3>
                <p>
                    Parcourez les jeux enregistrés avec une présentation claire, des visuels et un prix minimum.
                </p>
            </article>

            <article class="home-card">
                <h3>Fiches détaillées</h3>
                <p>
                    Accédez aux informations complètes : description, éditeur, développeur, plateformes, genres et thèmes.
                </p>
            </article>

            <article class="home-card">
                <h3>Commentaires</h3>
                <p>
                    Les utilisateurs connectés peuvent publier, modifier et supprimer leur propre commentaire.
                </p>
            </article>

            <article class="home-card">
                <h3>Back-office</h3>
                <p>
                    Les administrateurs disposent d’un espace complet pour gérer les jeux et les données associées.
                </p>
            </article>
        </div>
    </section>

    <section class="home-cta">
        <h2>Commencer la visite</h2>
        <p>
            Accédez au catalogue pour découvrir les jeux disponibles et consulter leurs fiches détaillées.
        </p>

        <a class="home-button" href="<?= BASE_URL ?>index.php?controller=game&action=list">
            Ouvrir le catalogue
        </a>
    </section>
</main>