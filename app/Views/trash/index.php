<div class="page-heading">
    <div><p class="eyebrow">Niveau 3 · Récupération</p><h1>Corbeille</h1></div>
</div>
<section class="panel">
    <h2>Clients archivés <span class="muted">(<?= (int) $customerTotal ?>)</span></h2>
    <?php if ($customers === []): ?>
        <p class="empty-state">Aucun client archivé.</p>
    <?php else: ?>
        <div class="table-wrap"><table class="table table-hover">
            <thead><tr><th>Client</th><th>Téléphone</th><th>Archivé le</th><th></th></tr></thead>
            <tbody><?php foreach ($customers as $customer): ?><tr>
                <td><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($customer['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><form method="post" action="/trash/customers/<?= (int) $customer['id'] ?>/restore">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-outline-primary btn-sm" type="submit">Restaurer</button>
                </form></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<section class="panel mt-4">
    <h2>Véhicules archivés <span class="muted">(<?= (int) $productTotal ?>)</span></h2>
    <?php if ($products === []): ?>
        <p class="empty-state">Aucun véhicule archivé.</p>
    <?php else: ?>
        <div class="table-wrap"><table class="table table-hover">
            <thead><tr><th>Immatriculation</th><th>Véhicule</th><th>Catégorie</th><th>Archivé le</th><th></th></tr></thead>
            <tbody><?php foreach ($products as $product): ?><tr>
                <td><?= htmlspecialchars($product['registration'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($product['brand'] . ' ' . $product['model'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($product['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><form method="post" action="/trash/products/<?= (int) $product['id'] ?>/restore">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-outline-primary btn-sm" type="submit">Restaurer</button>
                </form></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php if ($pages > 1): ?><nav class="pagination" aria-label="Pagination">
    <?php for ($number = 1; $number <= $pages; $number++): ?>
        <a href="/trash?page=<?= $number ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
    <?php endfor; ?>
</nav><?php endif; ?>
