<div class="card">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p><?= htmlspecialchars($message) ?></p>
</div>

<div class="card">
    <h2>Ontdek en deel recepten</h2>
    <p>Bewaar je favoriete recepten, voeg nieuwe gerechten toe en bekijk de creaties van anderen.</p>

    <p>
        <a class="button-link" href="/recipe">Bekijk recepten</a>
        <a class="button-link" href="/create">Nieuw recept toevoegen</a>
    </p>
</div>

<div class="card">
    <h2>Account</h2>

    <?php if ($user && !$user->isAnonymous()): ?>
        <p>Ingelogd als <strong><?= htmlspecialchars($user->getUsername()) ?></strong></p>
        <form method="post" action="/logout" class="delete-form">
            <button type="submit">Uitloggen</button>
        </form>
    <?php else: ?>
        <p>Je bent niet ingelogd.</p>
        <p>
            <a class="button-link" href="/login">Inloggen</a>
            <a class="button-link" href="/register">Registreren</a>
        </p>
    <?php endif; ?>
</div>