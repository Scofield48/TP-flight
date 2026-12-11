<div class="page-heading">
    <div>
        <p class="eyebrow">Fiche véhicule</p>
        <h1><?= htmlspecialchars($product['brand'] . ' ' . $product['model'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="actions"><a class="button button-secondary" href="/products">Retour</a>
        <?php if (!empty($currentUser) && $currentUser['role'] === \App\Core\Auth::ROLE_MANAGER): ?>
        <a class="button" href="/products/<?= (int) $product['id'] ?>/edit">Modifier</a>
        <?php endif; ?>
    </div>
</div>
<?php $vehicleImage = \App\Core\VehicleImages::forProduct($product); ?>
<section class="vehicle-detail-panel">
    <figure class="vehicle-detail-photo">
        <img src="<?= htmlspecialchars($vehicleImage['src'], ENT_QUOTES, 'UTF-8') ?>"
            <?= $vehicleImage['srcset'] !== '' ? 'srcset="' . htmlspecialchars($vehicleImage['srcset'], ENT_QUOTES, 'UTF-8') . '" sizes="(max-width: 760px) 100vw, 60vw"' : '' ?>
            alt="<?= htmlspecialchars($vehicleImage['alt'], ENT_QUOTES, 'UTF-8') ?>" width="600" height="267"
            fetchpriority="high"
            data-fallback-src="<?= htmlspecialchars(\App\Core\VehicleImages::fallback(), ENT_QUOTES, 'UTF-8') ?>">
        <figcaption>
            <?= !empty($product['photo']) ? 'Photo enregistrée pour ce véhicule' : 'Photo de démonstration · Unsplash' ?>
        </figcaption>
    </figure>
    <div class="vehicle-detail-info">
        <p class="eyebrow"><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?> ·
            <?= (int) $product['year'] ?></p>
        <h2><?= htmlspecialchars($product['brand'] . ' ' . $product['model'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="detail-price"><?= number_format((int) $product['daily_price'], 0, ',', ' ') ?> <span>Ar / jour</span>
        </p>
        <dl class="detail-list">
            <dt>Immatriculation</dt>
            <dd><?= htmlspecialchars($product['registration'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Places</dt>
            <dd><?= (int) $product['seats'] ?></dd>
            <dt>Carburant</dt>
            <dd><?= htmlspecialchars($product['fuel_type'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Boîte</dt>
            <dd><?= htmlspecialchars(ucfirst($product['transmission']), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>État</dt>
            <dd><?= $product['status'] === 'maintenance' ? 'En maintenance' : 'En service' ?></dd>
        </dl>
        <?php if (!empty($currentUser) && in_array($currentUser['role'], [\App\Core\Auth::ROLE_USER, \App\Core\Auth::ROLE_MANAGER], true)): ?>
        <a class="button" href="/reservations/new">Réserver ce véhicule</a>
        <?php elseif (empty($currentUser)): ?>
        <a class="button" href="/login">Contacter l’agence pour réserver</a>
        <?php endif; ?>
    </div>
</section>
<?php if (!empty($currentUser) && $currentUser['role'] === \App\Core\Auth::ROLE_MANAGER): ?>
<form class="confirm-delete" action="/products/<?= (int) $product['id'] ?>/delete" method="post"
    onsubmit="return confirm('Archiver ce véhicule ?');">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <button class="button-danger" type="submit">Archiver</button>
</form>
<?php endif; ?>