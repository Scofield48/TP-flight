<div class="page-heading">
    <div><p class="eyebrow">Commandes · Réservations et locations</p><h1>Réservations</h1>
        <p class="muted"><?= (int) $total ?> résultat<?= $total === 1 ? '' : 's' ?></p></div>
    <a class="button" href="/reservations/new">Créer une réservation</a>
</div>
<section class="panel">
    <form class="search-form" method="get" action="/reservations">
        <label class="sr-only" for="search">Rechercher</label>
        <input class="form-control" id="search" name="search" placeholder="Nom du client ou immatriculation" value="<?= htmlspecialchars($filters['search'], ENT_QUOTES, 'UTF-8') ?>">
        <select class="form-select" name="status" aria-label="Filtrer par statut">
            <option value="">Tous les statuts</option>
            <?php foreach (['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'active' => 'En location', 'terminee' => 'Terminée', 'annulee' => 'Annulée'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>
    <?php if ($reservations === []): ?><p class="empty-state">Aucune réservation pour ces critères.</p>
    <?php else: ?><div class="table-wrap"><table class="table table-hover">
        <thead><tr><th>Client</th><th>Véhicule</th><th>Période</th><th>Statut</th><th>Total</th></tr></thead>
        <tbody><?php foreach ($reservations as $reservation): ?><tr>
            <td><a href="/reservations/<?= (int) $reservation['id'] ?>"><?= htmlspecialchars($reservation['first_name'] . ' ' . $reservation['name'], ENT_QUOTES, 'UTF-8') ?></a></td>
            <td><?= htmlspecialchars($reservation['registration'] . ' · ' . $reservation['brand'] . ' ' . $reservation['model'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($reservation['start_date'] . ' → ' . $reservation['end_date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars(match ($reservation['status']) {
                'en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'active' => 'En location',
                'terminee' => 'Terminée', 'annulee' => 'Annulée', default => $reservation['status'],
            }, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((int) $reservation['total'], 0, ',', ' ') ?> Ar</td>
        </tr><?php endforeach; ?></tbody>
    </table></div><?php endif; ?>
    <?php if ($pages > 1): ?><nav class="pagination" aria-label="Pagination">
        <?php for ($number = 1; $number <= $pages; $number++): ?>
            <a href="/reservations?<?= http_build_query($filters + ['page' => $number]) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
        <?php endfor; ?>
    </nav><?php endif; ?>
</section>
