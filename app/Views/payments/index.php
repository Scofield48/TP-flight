<div class="page-heading"><div><p class="eyebrow">Suivi financier · simulation</p><h1>Historique des paiements</h1></div></div>
<section class="panel">
    <?php if ($payments === []): ?><p class="empty-state">Aucun paiement n’a été enregistré.</p>
    <?php else: ?><div class="table-wrap"><table class="table table-hover">
        <thead><tr><th>Date</th><th>Commande</th><th>Client</th><th>Montant</th><th>Mode</th></tr></thead>
        <tbody><?php foreach ($payments as $payment): ?><tr>
            <td><?= htmlspecialchars($payment['payment_date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><a href="/reservations/<?= (int) $payment['order_id'] ?>">#<?= (int) $payment['order_id'] ?></a></td>
            <td><?= htmlspecialchars($payment['first_name'] . ' ' . $payment['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((int) $payment['amount'], 0, ',', ' ') ?> Ar</td>
            <td><?= htmlspecialchars($payment['payment_method'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr><?php endforeach; ?></tbody>
    </table></div><?php endif; ?>
</section>
