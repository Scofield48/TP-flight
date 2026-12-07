<div class="page-heading">
    <div><p class="eyebrow">Administration · Niveau 3</p><h1>Journal des actions</h1>
        <p class="muted"><?= (int) $total ?> événement<?= $total === 1 ? '' : 's' ?> conservé<?= $total === 1 ? '' : 's' ?></p>
    </div>
</div>
<section class="panel">
    <?php if ($entries === []): ?>
        <p class="empty-state">Aucune action enregistrée.</p>
    <?php else: ?>
        <div class="table-wrap"><table class="table table-hover">
            <thead><tr><th>Date</th><th>Compte</th><th>Action</th></tr></thead>
            <tbody><?php foreach ($entries as $entry): ?><tr>
                <td><?= htmlspecialchars($entry['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($entry['actor_name'] ?? 'Compte supprimé', ENT_QUOTES, 'UTF-8') ?></td>
                <td><code><?= htmlspecialchars($entry['action'], ENT_QUOTES, 'UTF-8') ?></code></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php if ($pages > 1): ?><nav class="pagination" aria-label="Pagination">
    <?php for ($number = 1; $number <= $pages; $number++): ?>
        <a href="/audit-logs?page=<?= $number ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
    <?php endfor; ?>
</nav><?php endif; ?>
