<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Hier vind je alle recepten.</p>
</div>

<?php if (empty($recipes)): ?>
    <div class="card">
        <p>Er zijn nog geen recepten toegevoegd.</p>
    </div>
<?php else: ?>
    <ul class="recipe-list">
        <?php foreach ($recipes as $recipe): ?>
            <li>
                <h2><?= htmlspecialchars($recipe->title) ?></h2>
                <p><?= nl2br(htmlspecialchars($recipe->description)) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>
    <a class="button-link" href="/create">Nieuw recept toevoegen</a>
    <a class="button-link" href="/">Terug naar home</a>
</p>