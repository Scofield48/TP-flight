<?php
/** @var string $title */
/** @var string $appName */
/** @var string $tagline */
/** @var string $content */
/** @var array|null $currentUser */
/** @var array|null $flash */

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) ? $requestPath : '/';
$isCurrentPage = static function (string $href) use ($requestPath): bool {
    return $requestPath === $href || ($href !== '/' && str_starts_with($requestPath, $href . '/'));
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-light">
    <header class="site-header navbar">
        <a class="brand" href="/">
            <strong><?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?></strong>
            <span><?= htmlspecialchars($tagline ?? '', ENT_QUOTES, 'UTF-8') ?></span>
        </a>
        <nav class="site-navigation" aria-label="Navigation principale">
            <div class="nav-links">
                <?php if (!empty($currentUser)): ?>
                    <?php if ($currentUser['role'] === \App\Core\Auth::ROLE_USER): ?>
                        <a class="site-nav-link<?= $isCurrentPage('/products') ? ' is-active' : '' ?>" href="/products" <?= $isCurrentPage('/products') ? 'aria-current="page"' : '' ?>>Véhicules</a>
                        <a class="site-nav-link<?= $isCurrentPage('/categories') ? ' is-active' : '' ?>" href="/categories" <?= $isCurrentPage('/categories') ? 'aria-current="page"' : '' ?>>Catégories</a>
                        <a class="site-nav-link<?= $isCurrentPage('/reservations') ? ' is-active' : '' ?>" href="/reservations" <?= $isCurrentPage('/reservations') ? 'aria-current="page"' : '' ?>>Mes réservations</a>
                        <a class="site-nav-link<?= $isCurrentPage('/profile') ? ' is-active' : '' ?>" href="/profile" <?= $isCurrentPage('/profile') ? 'aria-current="page"' : '' ?>>Mon profil</a>
                    <?php elseif ($currentUser['role'] === \App\Core\Auth::ROLE_MANAGER): ?>
                        <a class="site-nav-link<?= $isCurrentPage('/dashboard') ? ' is-active' : '' ?>" href="/dashboard" <?= $isCurrentPage('/dashboard') ? 'aria-current="page"' : '' ?>>Tableau de bord</a>
                        <a class="site-nav-link<?= $isCurrentPage('/customers') ? ' is-active' : '' ?>" href="/customers" <?= $isCurrentPage('/customers') ? 'aria-current="page"' : '' ?>>Clients</a>
                        <a class="site-nav-link<?= $isCurrentPage('/products') ? ' is-active' : '' ?>" href="/products" <?= $isCurrentPage('/products') ? 'aria-current="page"' : '' ?>>Véhicules</a>
                        <a class="site-nav-link<?= $isCurrentPage('/categories') ? ' is-active' : '' ?>" href="/categories" <?= $isCurrentPage('/categories') ? 'aria-current="page"' : '' ?>>Catégories</a>
                        <a class="site-nav-link<?= $isCurrentPage('/reservations') ? ' is-active' : '' ?>" href="/reservations" <?= $isCurrentPage('/reservations') ? 'aria-current="page"' : '' ?>>Réservations</a>
                        <a class="site-nav-link<?= $isCurrentPage('/payments') ? ' is-active' : '' ?>" href="/payments" <?= $isCurrentPage('/payments') ? 'aria-current="page"' : '' ?>>Paiements</a>
                        <a class="site-nav-link<?= $isCurrentPage('/trash') ? ' is-active' : '' ?>" href="/trash" <?= $isCurrentPage('/trash') ? 'aria-current="page"' : '' ?>>Corbeille</a>
                    <?php elseif ($currentUser['role'] === \App\Core\Auth::ROLE_ADMIN): ?>
                        <a class="site-nav-link<?= $isCurrentPage('/users') ? ' is-active' : '' ?>" href="/users" <?= $isCurrentPage('/users') ? 'aria-current="page"' : '' ?>>Utilisateurs</a>
                        <a class="site-nav-link<?= $isCurrentPage('/audit-logs') ? ' is-active' : '' ?>" href="/audit-logs" <?= $isCurrentPage('/audit-logs') ? 'aria-current="page"' : '' ?>>Journal</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="site-nav-link<?= $isCurrentPage('/products') ? ' is-active' : '' ?>" href="/products" <?= $isCurrentPage('/products') ? 'aria-current="page"' : '' ?>>Véhicules</a>
                    <a class="site-nav-link<?= $isCurrentPage('/login') ? ' is-active' : '' ?>" href="/login" <?= $isCurrentPage('/login') ? 'aria-current="page"' : '' ?>>Connexion</a>
                    <a class="site-nav-link site-nav-cta<?= $isCurrentPage('/register') ? ' is-active' : '' ?>" href="/register" <?= $isCurrentPage('/register') ? 'aria-current="page"' : '' ?>>Créer un compte</a>
                <?php endif; ?>
            </div>
            <?php if (!empty($currentUser)): ?>
                <div class="nav-account">
                    <span class="user-label"><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
                        <span><?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?></span>
                    </span>
                    <form class="inline-form" action="/logout" method="post">
                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                        <button class="nav-button" type="submit">Déconnexion</button>
                    </form>
                </div>
            <?php endif; ?>
        </nav>
    </header>

    <?php
    $pageVisual = \App\Core\VehicleImages::forPage($requestPath);
    ?>
    <?php if ($pageVisual !== null): ?>
        <section class="page-photo-band" aria-label="Présentation de la page">
            <img class="page-photo-band-image"
                 src="<?= htmlspecialchars($pageVisual['src'], ENT_QUOTES, 'UTF-8') ?>"
                 srcset="<?= htmlspecialchars($pageVisual['srcset'], ENT_QUOTES, 'UTF-8') ?>"
                 sizes="100vw"
                 alt="<?= htmlspecialchars($pageVisual['alt'], ENT_QUOTES, 'UTF-8') ?>"
                 loading="eager"
                 decoding="async"
                 data-fallback-src="<?= htmlspecialchars(\App\Core\VehicleImages::fallback(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="page-photo-band-shade"></div>
            <div class="page-photo-band-content">
                <span>RMC · RENT MY CAR</span>
                <p><?= htmlspecialchars($pageVisual['headline'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </section>
    <?php endif; ?>

    <main class="container py-4">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <?= htmlspecialchars($appName ?? 'RMC', ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($tagline ?? '', ENT_QUOTES, 'UTF-8') ?>
    </footer>
    <script>
        document.addEventListener('error', function (event) {
            const image = event.target;
            if (!(image instanceof HTMLImageElement) || !image.dataset.fallbackSrc || image.dataset.fallbackApplied === 'true') {
                return;
            }
            image.dataset.fallbackApplied = 'true';
            image.removeAttribute('srcset');
            image.removeAttribute('sizes');
            image.src = image.dataset.fallbackSrc;
        }, true);

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() !== 'post' || event.defaultPrevented) {
                return;
            }
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = 'true';
            const button = form.querySelector('button[type="submit"], input[type="submit"]');
            if (button) {
                button.disabled = true;
                if (button instanceof HTMLButtonElement) {
                    button.dataset.originalText = button.textContent;
                    button.textContent = 'Traitement…';
                }
            }
        });
    </script>
</body>
</html>
