<?php
/** @var string $title */
/** @var string $appName */
/** @var string $tagline */
/** @var string $content */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/">
            <strong><?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?></strong>
            <span><?= htmlspecialchars($tagline ?? '', ENT_QUOTES, 'UTF-8') ?></span>
        </a>
        <nav>
            <a href="/">Accueil</a>
        </nav>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($tagline ?? '', ENT_QUOTES, 'UTF-8') ?>
    </footer>
</body>
</html>
