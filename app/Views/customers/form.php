<div class="page-heading">
    <div>
        <p class="eyebrow">Gestion des clients</p>
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <a class="button button-secondary" href="/customers">Retour à la liste</a>
</div>

<section class="panel">
    <?php if (!empty($errors)): ?>
        <ul class="error-list" role="alert">
            <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-grid">
            <div class="field">
                <label for="first_name">Prénom *</label>
                <input class="form-control" id="first_name" name="first_name" required maxlength="120"
                       value="<?= htmlspecialchars($customer['first_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="name">Nom *</label>
                <input class="form-control" id="name" name="name" required maxlength="120"
                       value="<?= htmlspecialchars($customer['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="phone">Téléphone *</label>
                <input class="form-control" id="phone" name="phone" type="tel" required maxlength="40"
                       value="<?= htmlspecialchars($customer['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input class="form-control" id="email" name="email" type="email" maxlength="254"
                       value="<?= htmlspecialchars($customer['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label for="cin_number">Numéro CIN</label>
                <input class="form-control" id="cin_number" name="cin_number" maxlength="80"
                       value="<?= htmlspecialchars($customer['cin_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field field-full">
                <label for="address">Adresse</label>
                <textarea class="form-control" id="address" name="address"><?= htmlspecialchars($customer['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
        </div>
        <p class="actions">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
            <a class="button button-secondary" href="/customers">Annuler</a>
        </p>
    </form>
</section>
