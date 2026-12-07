<section class="auth-card">
    <h1>Connexion</h1>
    <p class="muted">Connectez-vous à votre espace de gestion RMC.</p>
    <?php if (!empty($errors)): ?>
        <ul class="error-list" role="alert">
            <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="/login" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input class="form-control" id="email" name="email" type="email" required maxlength="254" autocomplete="email"
                   value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button class="btn btn-primary" type="submit">Se connecter</button>
    </form>
    <p><a href="/forgot-password">Mot de passe oublié ?</a></p>
    <p class="muted">Pas encore de compte ? <a href="/register">Créer un compte</a>.</p>
</section>
