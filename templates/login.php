<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Log in om recepten toe te voegen.</p>
</div>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/login">
    <label>Gebruikersnaam</label>
    <input type="text" name="username">

    <label>Wachtwoord</label>
    <input type="password" name="password">

    <button type="submit">Inloggen</button>
</form>

<p>
    <a class="button-link" href="/">Terug naar home</a>
</p>