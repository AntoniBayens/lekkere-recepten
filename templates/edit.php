<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Pas hier een recept aan.</p>
</div>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/edit/<?= $recipe->id ?>">
    <label>Receptnaam</label>
    <input type="text" name="title" value="<?= htmlspecialchars($recipe->title) ?>">

    <label>Ingrediënten en bereidingswijze</label>
    <textarea name="description"><?= htmlspecialchars($recipe->description) ?></textarea>

    <button type="submit">Opslaan</button>
</form>

<p>
    <a class="button-link" href="/recipe">Terug naar recepten</a>
</p>