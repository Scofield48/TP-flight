<div class="page-heading"><div><p class="eyebrow">Catalogue</p><h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1></div>
    <a class="button button-secondary" href="/categories">Retour</a></div>
<section class="panel">
    <?php if ($errors !== []): ?><ul class="error-list" role="alert">
        <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul><?php endif; ?>
    <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="field"><label for="name">Nom *</label>
            <input class="form-control" id="name" name="name" required maxlength="100" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"></div>
        <div class="field"><label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" maxlength="1000"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea></div>
        <p><button class="btn btn-primary" type="submit">Enregistrer</button></p>
    </form>
</section>
