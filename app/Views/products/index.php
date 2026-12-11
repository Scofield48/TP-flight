<div class="page-heading">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1>Véhicules</h1>
        <p class="muted"><?= (int) $total ?> résultat<?= $total === 1 ? '' : 's' ?></p>
    </div>
    <?php if (!empty($currentUser) && $currentUser['role'] === \App\Core\Auth::ROLE_MANAGER): ?>
    <a class="button" href="/products/new">Ajouter un véhicule</a>
    <?php endif; ?>
</div>
<section class="panel">
    <form class="form-grid" action="/products" method="get">
        <div class="field"><label for="search">Recherche</label>
            <input class="form-control" id="search" name="search"
                value="<?= htmlspecialchars($filters['search'], ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Immatriculation, marque, modèle">
        </div>
        <div class="field"><label for="category">Catégorie</label><select class="form-select" id="category"
                name="category">
                <option value="0">Toutes</option>
                <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"
                    <?= $filters['category'] === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="field"><label for="status">État du véhicule</label><select class="form-select" id="status"
                name="status">
                <option value="">Tous</option>
                <option value="disponible" <?= $filters['status'] === 'disponible' ? 'selected' : '' ?>>En service
                </option>
                <option value="maintenance" <?= $filters['status'] === 'maintenance' ? 'selected' : '' ?>>En maintenance
                </option>
            </select></div>
        <div class="field"><label for="sort">Trier par</label><select class="form-select" id="sort" name="sort">
                <?php foreach (['registration' => 'Immatriculation', 'brand' => 'Marque', 'year' => 'Année', 'daily_price' => 'Tarif journalier'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= $label ?>
                </option>
                <?php endforeach; ?>
            </select></div>
        <div class="field"><label for="direction">Ordre</label><select class="form-select" id="direction"
                name="direction">
                <option value="ASC" <?= $filters['direction'] === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                <option value="DESC" <?= $filters['direction'] === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
            </select></div>
        <div class="field"><span>&nbsp;</span><button class="btn btn-primary" type="submit">Appliquer</button></div>
    </form>
    <?php if ($products === []): ?><p class="empty-state">Aucun véhicule ne correspond à ces critères.</p>
    <?php else: ?><div class="vehicle-grid">
        <?php foreach ($products as $product): $vehicleImage = \App\Core\VehicleImages::forProduct($product); ?>
        <article class="vehicle-card">
            <a class="vehicle-card-photo" href="/products/<?= (int) $product['id'] ?>">
                <img src="<?= htmlspecialchars($vehicleImage['src'], ENT_QUOTES, 'UTF-8') ?>"
                    <?= $vehicleImage['srcset'] !== '' ? 'srcset="' . htmlspecialchars($vehicleImage['srcset'], ENT_QUOTES, 'UTF-8') . '" sizes="(max-width: 680px) 100vw, (max-width: 1050px) 50vw, 33vw"' : '' ?>
                    alt="<?= htmlspecialchars($vehicleImage['alt'], ENT_QUOTES, 'UTF-8') ?>" width="260" height="240"
                    loading="lazy" decoding="async"
                    data-fallback-src="<?= htmlspecialchars(\App\Core\VehicleImages::fallback(), ENT_QUOTES, 'UTF-8') ?>">
                <span class="vehicle-category"
                    aria-hidden="true"><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <div class="vehicle-card-body">
                <div class="vehicle-card-title">
                    <div>
                        <p class="vehicle-registration">
                            <?= htmlspecialchars($product['registration'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h2><a
                                href="/products/<?= (int) $product['id'] ?>"><?= htmlspecialchars($product['brand'] . ' ' . $product['model'], ENT_QUOTES, 'UTF-8') ?></a>
                        </h2>
                    </div>
                    <span class="vehicle-status <?= $product['status'] === 'maintenance' ? 'is-maintenance' : '' ?>">
                        <?= $product['status'] === 'maintenance' ? 'Maintenance' : 'Disponible' ?>
                    </span>
                </div>
                <div class="vehicle-card-footer">
                    <span><?= (int) $product['year'] ?> · <?= (int) $product['seats'] ?> places</span>
                    <strong><?= number_format((int) $product['daily_price'], 0, ',', ' ') ?> <small>Ar /
                            jour</small></strong>
                </div>
                <a class="vehicle-card-cta" href="/products/<?= (int) $product['id'] ?>">Découvrir le véhicule <span
                        aria-hidden="true">→</span></a>
                <?php if (!empty($product['photo'])): ?><span class="photo-source">Photo du
                    véhicule</span><?php else: ?><span class="photo-source">Photo d’illustration ·
                    Unsplash</span><?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div><?php endif; ?>
    <?php if ($pages > 1): ?><nav class="pagination" aria-label="Pagination">
        <?php for ($number = 1; $number <= $pages; $number++): ?>
        <a href="/products?<?= http_build_query($filters + ['page' => $number]) ?>"
            <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
        <?php endfor; ?>
    </nav><?php endif; ?>
</section>