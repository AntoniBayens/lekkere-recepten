<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Voeg hier een nieuw recept toe aan de website.</p>
</div>

<?php if (!empty($message)): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/create">
    <label for="title">Receptnaam</label>
    <input type="text" id="title" name="title">

    <label for="description">Ingrediënten en bereidingswijze</label>
    <textarea id="description" name="description"></textarea>

    <button type="submit">Opslaan</button>
</form>

<p>
    <a class="button-link" href="/">Terug naar home</a>
</p>