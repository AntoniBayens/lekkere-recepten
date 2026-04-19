<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Hier vind je alle lekkere recepten.</p>
</div>

<?php if (!$recipes): ?>
    <div class="card">
        <p>Er zijn nog geen recepten toegevoegd.</p>
    </div>
<?php else: ?>
    <?php foreach ($recipes as $recipe): ?>
        <div class="card">
            <h2><?= htmlspecialchars($recipe->title) ?></h2>

            <?php if ($recipe->imagePath): ?>
                <img src="/uploads/<?= htmlspecialchars($recipe->imagePath) ?>" alt="<?= htmlspecialchars($recipe->title) ?>">
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($recipe->description)) ?></p>

            <?php if ($user && !$user->isAnonymous() && in_array('ROLE_ADMIN', $user->getRoles())): ?>
                <div class="recipe-actions">
                    <a class="button-link" href="/edit/<?= $recipe->id ?>">Bewerken</a>

                    <form method="post" action="/delete/<?= $recipe->id ?>" class="delete-form">
                        <button type="submit">Verwijderen</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p>
    <a class="button-link" href="/create">Nieuw recept toevoegen</a>
    <a class="button-link" href="/">Terug naar home</a>
</p>