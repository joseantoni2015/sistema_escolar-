<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'MiSistema') ?> | <?= e(env('APP_NAME', 'MiSistema')) ?></title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/"><?= e(env('APP_NAME', 'MiSistema')) ?></a>
        <nav aria-label="Navegación principal">
            <a href="/">Inicio</a>
            <?php if (isset($_SESSION['user'])): ?>
                <span><?= e($_SESSION['user']['name']) ?></span>
                <form class="inline-form" method="post" action="/logout">
                    <input type="hidden" name="_token" value="<?= e($_SESSION['_token'] ?? '') ?>">
                    <button class="nav-button" type="submit">Cerrar sesión</button>
                </form>
            <?php else: ?>
                <a href="/login">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?= $content ?>
    </main>
    <script src="/js/app.js" defer></script>
</body>
</html>
