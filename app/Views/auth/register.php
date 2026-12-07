<section class="auth-card">
    <h1>Inscription</h1>
    <p class="muted">Le premier compte est administrateur. Les suivants sont créés comme utilisateurs.</p>
    <?php if (!empty($errors)): ?>
        <ul class="error-list" role="alert">
            <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="/register" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="field">
            <label for="name">Nom complet</label>
            <input class="form-control" id="name" name="name" required maxlength="120" autocomplete="name"
                   value="<?= htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input class="form-control" id="email" name="email" type="email" required maxlength="254" autocomplete="email"
                   value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="password">Mot de passe (15 caractères minimum)</label>
            <input class="form-control" id="password" name="password" type="password" required minlength="15" autocomplete="new-password">
        </div>
        <button class="btn btn-primary" type="submit">Créer mon compte</button>
    </form>
</section>
