<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Maak een account aan om zelf lekkere recepten toe te voegen.</p>
</div>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/register">
    <label>Gebruikersnaam</label>
    <input type="text" name="username">

    <label>Wachtwoord</label>
    <input type="password" name="password">

    <button type="submit">Registreren</button>
</form>

<p>
    <a class="button-link" href="/">Terug naar home</a>
</p>