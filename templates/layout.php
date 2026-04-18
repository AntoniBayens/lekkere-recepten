<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Lekkere Recepten') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1 class="site-title">Lekkere Recepten</h1>
            <nav>
                <a href="/">Home</a>
                <a href="/recipe">Recepten</a>
                <a href="/create">Nieuw recept</a>
                <a href="/login">Login</a>
                <a href="/register">Registreren</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer>
        <div class="container">
            <p>Een eenvoudige receptenwebsite met lekkere gerechten.</p>
        </div>
    </footer>
</body>
</html>