<section class="auth-card">
    <h1>Réinitialiser le mot de passe</h1>
    <?php if (!empty($invalidToken)): ?>
        <p class="alert alert-error" role="alert">Ce lien est invalide, expiré ou déjà utilisé.</p>
        <a href="/forgot-password">Demander un nouveau lien</a>
    <?php else: ?>
        <?php if (!empty($errors)): ?><ul class="error-list" role="alert"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form action="/reset-password/<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="password">Nouveau mot de passe (15 caractères minimum)</label>
                <input class="form-control" id="password" name="password" type="password" minlength="15" required autocomplete="new-password"></div>
            <div class="field"><label for="password_confirmation">Confirmer le mot de passe</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="15" required autocomplete="new-password"></div>
            <button class="btn btn-primary" type="submit">Enregistrer le nouveau mot de passe</button>
        </form>
    <?php endif; ?>
</section>
