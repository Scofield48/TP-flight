<div class="page-heading">
    <div>
        <p class="eyebrow">Commandes</p>
        <h1>Nouvelle réservation</h1>
    </div>
    <a class="button button-secondary" href="/reservations">Retour</a>
</div>
<section class="panel">
    <?php if ($errors !== []): ?><ul class="error-list" role="alert">
        <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul><?php endif; ?>

    <?php if ($customers === [] || $products === []): ?>
    <p>Pour créer une réservation, il faut au moins un client actif et un véhicule en service.</p>
    <?php else: ?>

    <form action="<?= htmlspecialchars($action ?? '/reservations', ENT_QUOTES, 'UTF-8') ?>" method="post">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-grid">
            <div class="field"><label for="customer_id">Client *</label><select class="form-select" id="customer_id"
                    name="customer_id" required>
                    <option value="">Choisir un client</option><?php foreach ($customers as $customer): ?>
                    <option value="<?= (int) $customer['id'] ?>"
                        <?= (int) ($values['customer_id'] ?? 0) === (int) $customer['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($customer['first_name'] . ' ' . $customer['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                    <?php endforeach; ?>
                </select></div>
            <div class="field"><label for="product_id">Véhicule *</label><select class="form-select" id="product_id"
                    name="product_id" required>
                    <option value="">Choisir un véhicule</option><?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>"
                        <?= (int) ($values['product_id'] ?? 0) === (int) $product['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($product['registration'] . ' · ' . $product['brand'] . ' ' . $product['model'] . ' · ' . number_format((int) $product['daily_price'], 0, ',', ' ') . ' Ar/jour', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                    <?php endforeach; ?>
                </select></div>
            <div class="field"><label for="start_date">Date de départ *</label><input class="form-control"
                    id="start_date" name="start_date" type="date" required
                    value="<?= htmlspecialchars($values['start_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
            <div class="field"><label for="end_date">Date de retour prévue *</label><input class="form-control"
                    id="end_date" name="end_date" type="date" required
                    value="<?= htmlspecialchars($values['end_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
        </div>
        <p class="muted">La période inclut le départ et exclut le jour du retour. Une réservation reste en attente
            jusqu’à confirmation.</p>
        <button class="btn btn-primary"
            type="submit"><?= $title === 'Nouvelle réservation' ? 'Créer et calculer le tarif' : 'Enregistrer les modifications' ?></button>
    </form><?php endif; ?>
</section>