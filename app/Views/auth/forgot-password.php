<section class="auth-card">
    <h1>Mot de passe oublié</h1>
    <p class="muted">Saisissez l’adresse e-mail de votre compte. Si elle est reconnue, un lien temporaire sera envoyé.</p>
    <?php if (!empty($errors)): ?><ul class="error-list" role="alert"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form action="/forgot-password" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="field"><label for="email">Adresse e-mail</label>
            <input class="form-control" id="email" name="email" type="email" required maxlength="254" autocomplete="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
        <button class="btn btn-primary" type="submit">Envoyer le lien</button>
    </form>
    <p><a href="/login">Retour à la connexion</a></p>
</section>
