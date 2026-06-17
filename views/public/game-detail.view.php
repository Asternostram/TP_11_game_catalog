<main class="game-detail-page">
    <a class="back-link" href="<?= BASE_URL ?>index.php?controller=game&action=list">
        ← Retour au catalogue
    </a>

    <article class="game-detail">
        <img
            class="game-detail__image"
            src="<?= BASE_URL . htmlspecialchars($catalogGame->getImagePath()) ?>"
            alt="Jaquette de <?= htmlspecialchars($catalogGame->getTitre()) ?>"
        >

        <div class="game-detail__content">
            <h1><?= htmlspecialchars($catalogGame->getTitre()) ?></h1>

            <p class="game-detail__date">
                Sortie : <?= htmlspecialchars($catalogGame->getReleaseDate()) ?>
            </p>

            <p>
                <?= htmlspecialchars($catalogGame->getDescription()) ?>
            </p>

            <p class="game-detail__meta">
                Éditeur :
                <?= htmlspecialchars($catalogGame->getNomEditeur()) ?>
                (<?= htmlspecialchars($catalogGame->getPaysEditeur()) ?>)
            </p>

            <p class="game-detail__meta">
                Développeur :
                <?= htmlspecialchars($catalogGame->getNomDeveloppeur()) ?>
                (<?= htmlspecialchars($catalogGame->getPaysDeveloppeur()) ?>)
            </p>
        </div>
    </article>
</main>