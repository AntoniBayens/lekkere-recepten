<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Voeg een nieuw recept toe.</p>
</div>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/create" enctype="multipart/form-data">
    <label>Receptnaam</label>
    <input type="text" name="title">

    <label>Ingrediënten en bereidingswijze</label>
    <textarea name="description"></textarea>

    <label>Afbeelding</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">Opslaan</button>
</form>

<p>
    <a class="button-link" href="/">Terug naar home</a>
</p>