<?php
$statusLabels = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'active' => 'En location', 'terminee' => 'Terminée', 'annulee' => 'Annulée'];
$manager = $currentUser['role'] === \App\Core\Auth::ROLE_MANAGER;
$canManageRental = $manager;
?>
<div class="page-heading"><div><p class="eyebrow">Réservation #<?= (int) $reservation['id'] ?></p><h1><?= htmlspecialchars($statusLabels[$reservation['status']] ?? $reservation['status'], ENT_QUOTES, 'UTF-8') ?></h1></div>
    <a class="button button-secondary" href="/reservations">Retour à la liste</a></div>
<section class="panel">
    <dl class="detail-list">
        <dt>Client</dt><dd><?= htmlspecialchars($reservation['customer_first_name'] . ' ' . $reservation['customer_name'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Véhicule</dt><dd><?= htmlspecialchars($reservation['registration'] . ' · ' . $reservation['brand'] . ' ' . $reservation['model'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Départ</dt><dd><?= htmlspecialchars($reservation['start_date'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Retour prévu (exclu du calcul)</dt><dd><?= htmlspecialchars($reservation['end_date'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Tarif par jour</dt><dd><?= number_format((int) $reservation['daily_price'], 0, ',', ' ') ?> Ar</dd>
        <dt>Total prévu</dt><dd><?= number_format((int) $reservation['total'], 0, ',', ' ') ?> Ar</dd>
        <dt>Enregistrée par</dt><dd><?= htmlspecialchars($reservation['employee_name'], ENT_QUOTES, 'UTF-8') ?></dd>
        <?php if ($reservation['contract_number'] !== null): ?>
            <dt>Contrat</dt><dd><?= htmlspecialchars($reservation['contract_number'], ENT_QUOTES, 'UTF-8') ?> · kilométrage départ <?= (int) $reservation['departure_mileage'] ?> km</dd>
            <dt>Conditions</dt><dd><?= nl2br(htmlspecialchars($reservation['contract_terms'], ENT_QUOTES, 'UTF-8')) ?></dd>
        <?php endif; ?>
        <?php if ($reservation['return_date'] !== null): ?>
            <dt>Retour enregistré</dt><dd><?= htmlspecialchars($reservation['return_date'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $reservation['return_mileage'] ?> km</dd>
            <dt>État au retour</dt><dd><?= htmlspecialchars($reservation['vehicle_condition'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Dommages</dt><dd><?= nl2br(htmlspecialchars($reservation['damages'] ?? 'Aucun signalé', ENT_QUOTES, 'UTF-8')) ?></dd>
        <?php endif; ?>
    </dl>
</section>
<section class="panel rental-panel">
    <h2>Paiements</h2>
    <p>Total dû : <strong><?= number_format($paymentTotals['total_due'], 0, ',', ' ') ?> Ar</strong>
        · Payé : <strong><?= number_format($paymentTotals['paid'], 0, ',', ' ') ?> Ar</strong>
        · Reste : <strong><?= number_format($paymentTotals['balance'], 0, ',', ' ') ?> Ar</strong></p>
    <?php if ($payments !== []): ?><div class="table-wrap"><table class="table">
        <thead><tr><th>Date</th><th>Mode</th><th>Montant</th></tr></thead>
        <tbody><?php foreach ($payments as $payment): ?><tr>
            <td><?= htmlspecialchars($payment['payment_date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($payment['payment_method'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format((int) $payment['amount'], 0, ',', ' ') ?> Ar</td>
        </tr><?php endforeach; ?></tbody>
    </table></div><?php endif; ?>
    <?php if ($canManageRental && !in_array($reservation['status'], ['en_attente', 'annulee'], true) && $paymentTotals['balance'] > 0): ?>
        <form class="inline-workflow-form" action="/reservations/<?= (int) $reservation['id'] ?>/payments" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="amount">Montant à enregistrer (Ar)</label><input class="form-control" id="amount" name="amount" type="number" min="1" max="<?= (int) $paymentTotals['balance'] ?>" required></div>
            <div class="field"><label for="payment_method">Mode de paiement</label><select class="form-select" id="payment_method" name="payment_method">
                <option value="especes">Espèces</option><option value="mvola">MVola</option>
                <option value="orange_money">Orange Money</option><option value="airtel_money">Airtel Money</option>
            </select></div>
            <button class="btn btn-primary" type="submit">Enregistrer le paiement (simulation)</button>
        </form>
    <?php endif; ?>
</section>
<?php if ($manager && $reservation['contract_number'] === null && in_array($reservation['status'], ['confirmee', 'active'], true)): ?>
    <section class="panel rental-panel">
        <h2>Créer le contrat</h2>
        <form class="inline-workflow-form" action="/reservations/<?= (int) $reservation['id'] ?>/contract" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="departure_mileage">Kilométrage au départ</label><input class="form-control" id="departure_mileage" name="departure_mileage" type="number" min="0" required></div>
            <div class="field"><label for="terms">Conditions de location</label><textarea class="form-control" id="terms" name="terms" maxlength="2000"></textarea></div>
            <button class="btn btn-primary" type="submit">Générer le contrat</button>
        </form>
    </section>
<?php endif; ?>
<?php if ($canManageRental && $reservation['status'] === 'active' && $reservation['return_date'] === null): ?>
    <section class="panel rental-panel">
        <h2>Enregistrer le retour</h2>
        <form class="inline-workflow-form" action="/reservations/<?= (int) $reservation['id'] ?>/return" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="field"><label for="return_date">Date et heure</label><input class="form-control" id="return_date" name="return_date" type="datetime-local" value="<?= htmlspecialchars(date('Y-m-d\TH:i'), ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="field"><label for="mileage">Kilométrage au retour</label><input class="form-control" id="mileage" name="mileage" type="number" min="0" required></div>
            <div class="field"><label for="vehicle_condition">État du véhicule</label><select class="form-select" id="vehicle_condition" name="vehicle_condition">
                <option value="bon">Bon état</option><option value="endommage">Endommagé</option><option value="maintenance">Maintenance nécessaire</option>
            </select></div>
            <div class="field"><label for="damages">Dommages constatés</label><textarea class="form-control" id="damages" name="damages" maxlength="1000"></textarea></div>
            <div class="field"><label for="extra_fee">Frais supplémentaires (Ar)</label><input class="form-control" id="extra_fee" name="extra_fee" type="number" min="0" value="0" required></div>
            <button class="btn btn-primary" type="submit">Enregistrer le retour</button>
        </form>
    </section>
<?php endif; ?>
<div class="actions reservation-actions">
    <?php if ($reservation['status'] === 'en_attente' && ($manager || (int) $reservation['user_id'] === (int) $currentUser['id'])): ?>
        <a class="button button-secondary" href="/reservations/<?= (int) $reservation['id'] ?>/edit">Modifier</a>
    <?php endif; ?>
    <?php if ($manager && $reservation['status'] === 'en_attente'): ?>
        <form action="/reservations/<?= (int) $reservation['id'] ?>/confirm" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-primary" type="submit">Confirmer</button>
        </form>
    <?php endif; ?>
    <?php if ($manager && $reservation['status'] === 'confirmee'): ?>
        <form action="/reservations/<?= (int) $reservation['id'] ?>/start" method="post" onsubmit="return confirm('Démarrer la location ?');">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-primary" type="submit">Démarrer la location</button>
        </form>
    <?php endif; ?>
    <?php if (in_array($reservation['status'], ['en_attente', 'confirmee'], true) && ($manager || (int) $reservation['user_id'] === (int) $currentUser['id'])): ?>
        <form action="/reservations/<?= (int) $reservation['id'] ?>/cancel" method="post" onsubmit="return confirm('Annuler cette réservation ?');">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <button class="button-danger" type="submit">Annuler</button>
        </form>
    <?php endif; ?>
</div>
