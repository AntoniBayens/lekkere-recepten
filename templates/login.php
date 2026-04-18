<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Log in om recepten toe te voegen en je account te gebruiken.</p>
</div>

<?php if (!empty($message)): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="post" action="/login">
    <label for="username">Gebruikersnaam</label>
    <input type="text" id="username" name="username">

    <label for="password">Wachtwoord</label>
    <input type="password" id="password" name="password">

    <button type="submit">Inloggen</button>
</form>

<p>
    <a class="button-link" href="/">Terug naar home</a>
</p>