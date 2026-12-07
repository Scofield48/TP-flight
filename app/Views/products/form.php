<div class="page-heading"><div><p class="eyebrow">Catalogue</p><h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1></div>
    <a class="button button-secondary" href="/products">Retour</a></div>
<section class="panel">
    <?php if ($errors !== []): ?><ul class="error-list" role="alert">
        <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul><?php endif; ?>
    <?php if ($categories === []): ?><p>Créez une catégorie avant d’ajouter un véhicule.</p><a href="/categories">Gérer les catégories</a>
    <?php else: ?>
    <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-grid">
            <div class="field"><label for="registration">Immatriculation *</label><input class="form-control" id="registration" name="registration" required maxlength="120" value="<?= htmlspecialchars($product['registration'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="category_id">Catégorie *</label><select class="form-select" id="category_id" name="category_id" required>
                <option value="">Choisir</option><?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?></select></div>
            <div class="field"><label for="brand">Marque *</label><input class="form-control" id="brand" name="brand" required maxlength="120" value="<?= htmlspecialchars($product['brand'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="model">Modèle *</label><input class="form-control" id="model" name="model" required maxlength="120" value="<?= htmlspecialchars($product['model'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="year">Année *</label><input class="form-control" id="year" name="year" type="number" min="1900" max="<?= (int) date('Y') + 1 ?>" required value="<?= htmlspecialchars((string) ($product['year'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="seats">Nombre de places *</label><input class="form-control" id="seats" name="seats" type="number" min="1" max="100" required value="<?= htmlspecialchars((string) ($product['seats'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="fuel_type">Carburant *</label><input class="form-control" id="fuel_type" name="fuel_type" required maxlength="120" value="<?= htmlspecialchars($product['fuel_type'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="transmission">Boîte *</label><select class="form-select" id="transmission" name="transmission"><option value="manuelle" <?= ($product['transmission'] ?? '') === 'manuelle' ? 'selected' : '' ?>>Manuelle</option><option value="automatique" <?= ($product['transmission'] ?? '') === 'automatique' ? 'selected' : '' ?>>Automatique</option></select></div>
            <div class="field"><label for="daily_price">Tarif journalier (Ar) *</label><input class="form-control" id="daily_price" name="daily_price" type="number" min="1" step="1" required value="<?= htmlspecialchars((string) ($product['daily_price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="photo">Image (chemin sous /img/)</label><input class="form-control" id="photo" name="photo" maxlength="500" placeholder="/img/voiture.jpg" value="<?= htmlspecialchars($product['photo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="status">État</label><select class="form-select" id="status" name="status"><option value="disponible" <?= ($product['status'] ?? 'disponible') === 'disponible' ? 'selected' : '' ?>>En service</option><option value="maintenance" <?= ($product['status'] ?? '') === 'maintenance' ? 'selected' : '' ?>>En maintenance</option></select></div>
        </div>
        <p><button class="btn btn-primary" type="submit">Enregistrer</button></p>
    </form><?php endif; ?>
</section>
