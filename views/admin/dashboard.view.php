<main class="admin-page">
    <section class="admin-header">
        <p class="admin-header__eyebrow">Administration</p>
        <h1>Back-office</h1>
        <p>Pilotez le catalogue, les référentiels, les acteurs, les utilisateurs et les avis.</p>
    </section>

    <section class="admin-dashboard">
        <article class="admin-dashboard-card">
            <p class="admin-dashboard-card__label">Catalogue</p>
            <h2>Jeux</h2>
            <p>Gérez les fiches de jeux, leurs informations principales, leurs classifications, leurs plateformes et leurs prix.</p>

            <div class="admin-dashboard-card__links">
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=games">Voir les jeux</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=createGame">Ajouter un jeu</a>
            </div>
        </article>

        <article class="admin-dashboard-card">
            <p class="admin-dashboard-card__label">Référentiels</p>
            <h2>Classifications</h2>
            <p>Gérez les genres, thèmes et plateformes proposés dans les fiches de jeux.</p>

            <div class="admin-dashboard-card__links">
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=genres">Genres</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=themes">Thèmes</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=plateformes">Plateformes</a>
            </div>
        </article>

        <article class="admin-dashboard-card">
            <p class="admin-dashboard-card__label">Acteurs</p>
            <h2>Entreprises et pays</h2>
            <p>Gérez les éditeurs, développeurs, distributeurs et pays associés au catalogue.</p>

            <div class="admin-dashboard-card__links">
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=editeurs">Éditeurs</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=developpeurs">Développeurs</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=distributeurs">Distributeurs</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=nationalites">Nationalités</a>
            </div>
        </article>

        <article class="admin-dashboard-card">
            <p class="admin-dashboard-card__label">Communauté</p>
            <h2>Utilisateurs et avis</h2>
            <p>Consultez les comptes enregistrés et modérez les commentaires publiés sur les fiches de jeux.</p>

            <div class="admin-dashboard-card__links">
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=users">Utilisateurs</a>
                <a href="<?= BASE_URL ?>index.php?controller=admin&action=commentaires">Commentaires</a>
            </div>
        </article>
    </section>
</main>
