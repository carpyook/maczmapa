<?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH); ?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> · Gdzie Macza</title>
    <script>
        (function () {
            let savedTheme = null;
            try {
                savedTheme = localStorage.getItem('theme');
            } catch (error) {
                savedTheme = null;
            }
            const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme = hasSavedTheme
                ? savedTheme
                : (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="logo" href="/">gdzie<span>macza</span></a>
        <nav aria-label="Główna nawigacja">
            <ul class="nav-list">
                <li><a href="/" <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>>Mapa</a></li>
                <li><a href="/places" <?= str_starts_with($currentPath, '/places') ? 'aria-current="page"' : '' ?>>Ranking</a></li>
                <?php if ($currentUserName !== null): ?>
                    <li><a href="/prices/new" <?= $currentPath === '/prices/new' ? 'aria-current="page"' : '' ?>>Dodaj cenę</a></li>
                    <?php if ($currentUserRole === 'admin'): ?>
                        <li><a href="/admin/prices" <?= $currentPath === '/admin/prices' ? 'aria-current="page"' : '' ?>>Weryfikacja</a></li>
                    <?php endif; ?>
                    <li>
                        <form method="post" action="/logout">
                            <input type="hidden" name="csrfToken" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="link-button" type="submit">Wyloguj (<?= htmlspecialchars($currentUserName) ?>)</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="/login" <?= $currentPath === '/login' ? 'aria-current="page"' : '' ?>>Zaloguj</a></li>
                <?php endif; ?>
                <li>
                    <button class="theme-toggle" type="button" aria-label="Włącz ciemny motyw" aria-pressed="false" title="Zmień motyw">
                        <span class="theme-icon" aria-hidden="true">☾</span>
                    </button>
                </li>
            </ul>
        </nav>
    </header>
    <main class="page">
