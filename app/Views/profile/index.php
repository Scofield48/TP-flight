<div class="page-heading"><div><p class="eyebrow">Compte</p><h1>Mon profil</h1></div></div>
<div class="profile-grid">
    <section class="panel">
        <h2>Informations personnelles</h2>
        <?php if (!empty($errors)): ?><ul class="error-list" role="alert"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form action="/profile" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="name">Nom complet</label><input class="form-control" id="name" name="name" required maxlength="120" value="<?= htmlspecialchars($formName ?? $currentUser['name'], ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" required maxlength="254" value="<?= htmlspecialchars($formEmail ?? $currentUser['email'], ENT_QUOTES, 'UTF-8') ?>"></div>
            <button class="btn btn-primary" type="submit">Enregistrer le profil</button>
        </form>
    </section>
    <section class="panel">
        <h2>Modifier le mot de passe</h2>
        <?php if (!empty($passwordErrors)): ?><ul class="error-list" role="alert"><?php foreach ($passwordErrors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form action="/profile/password" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="current_password">Mot de passe actuel</label><input class="form-control" id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
            <div class="field"><label for="new_password">Nouveau mot de passe (15 caractères minimum)</label><input class="form-control" id="new_password" name="new_password" type="password" minlength="15" required autocomplete="new-password"></div>
            <div class="field"><label for="new_password_confirmation">Confirmer le nouveau mot de passe</label><input class="form-control" id="new_password_confirmation" name="new_password_confirmation" type="password" minlength="15" required autocomplete="new-password"></div>
            <button class="btn btn-primary" type="submit">Modifier le mot de passe</button>
        </form>
    </section>
</div>
