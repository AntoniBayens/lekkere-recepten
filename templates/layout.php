<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Lekkere Recepten') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<header>
    <div class="container">
        <h1>Lekkere Recepten</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/recipe">Recepten</a>
            <a href="/create">Nieuw recept</a>
            <a href="/login">Inloggen</a>
            <a href="/register">Registreren</a>
        </nav>
    </div>
</header>

<main class="container">
    <?= $content ?>
</main>

<footer>
    <div class="container">
        <p>De website met de lekkerste gerechten</p>
    </div>
</footer>

</body>
</html>