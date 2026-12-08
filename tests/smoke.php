<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Database;
use App\Core\VehicleImages;
use App\Models\Customer;
use App\Models\Dashboard;
use App\Models\Reservation;
use App\Models\RentalService;
use App\Models\PasswordReset;
use App\Models\Product;
use App\Models\Audit;

require dirname(__DIR__) . '/vendor/autoload.php';

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

Database::configure(':memory:');
$pdo = Database::pdo();
$pdo->exec(file_get_contents(dirname(__DIR__) . '/database/schema.sql'));
$pdo->exec(file_get_contents(dirname(__DIR__) . '/database/seed.sql'));
// Repartir sans comptes ni commandes de démonstration pour les assertions ci-dessous.
$pdo->exec('DELETE FROM audit_logs; DELETE FROM payments; DELETE FROM returns; DELETE FROM rental_contracts; DELETE FROM orders; DELETE FROM users; UPDATE customers SET deleted_at = NULL; UPDATE products SET deleted_at = NULL, status = COALESCE(archived_status, status), archived_status = NULL;');
session_start();

expect(
    VehicleImages::forProduct(['brand' => 'Exemple', 'model' => 'SUV', 'category_name' => 'SUV', 'photo' => null])['is_demo'],
    'Vehicles without a stored photo must receive a demonstration image.'
);
$pageVisual = VehicleImages::forPage('/reservations/new');
expect($pageVisual !== null && str_contains($pageVisual['src'], 'images.unsplash.com'), 'Management pages must receive a demonstration photo banner.');
expect(VehicleImages::forPage('/') === null, 'The homepage must retain its dedicated hero instead of a duplicate page banner.');
$storedPhoto = VehicleImages::forProduct([
    'brand' => 'Exemple',
    'model' => 'Réel',
    'category_name' => 'SUV',
    'photo' => '/img/vehicle-real.jpg',
]);
expect($storedPhoto['src'] === '/img/vehicle-real.jpg' && !$storedPhoto['is_demo'], 'Stored vehicle photos must take precedence over demo images.');

expect(Auth::register('First User Test', 'first@example.test', 'CorrectHorseBattery9') === Auth::ROLE_USER, 'First public signup must never grant administrator privileges.');
expect(
    $pdo->query("SELECT role FROM users WHERE email = 'first@example.test'")->fetchColumn() === Auth::ROLE_USER,
    'The first public signup must be stored as a regular user.'
);
expect(Auth::register('User Test', 'user@example.test', 'CorrectHorseBattery9') === Auth::ROLE_USER, 'Later signup must be a regular user.');
expect(Auth::attempt('first@example.test', 'CorrectHorseBattery9'), 'Valid login must succeed.');
expect(Auth::homePath() === '/products', 'Users must be redirected to the vehicle catalogue after authentication.');
expect(!Auth::attempt('first@example.test', 'incorrect-password'), 'Invalid login must fail.');
$reset = PasswordReset::issue('first@example.test');
expect(is_array($reset) && isset($reset['token']) && PasswordReset::isValid($reset['token']), 'Reset token must be issued and valid.');
expect(PasswordReset::issue('first@example.test') === ['throttled' => true], 'Reset requests must be throttled per account.');
expect(PasswordReset::consume($reset['token'], 'NewPasswordForRMC2026'), 'Valid reset token must update the password.');
expect(!PasswordReset::isValid($reset['token']), 'Consumed reset token must not be reusable.');
$pdo->prepare(
    'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)'
)->execute([
    (int) $pdo->query("SELECT id FROM users WHERE email = 'first@example.test'")->fetchColumn(),
    hash('sha256', 'expired-test-token'),
    '2000-01-01 00:00:00',
]);
expect(!PasswordReset::isValid('expired-test-token'), 'Expired reset tokens must not be accepted.');
Auth::logout();
expect(!Auth::attempt('first@example.test', 'CorrectHorseBattery9'), 'Reset must invalidate the old password.');
expect(Auth::attempt('first@example.test', 'NewPasswordForRMC2026'), 'Reset must accept the new password.');

$customerData = [
    'name' => 'Test',
    'first_name' => 'Client',
    'phone' => '0340000001',
    'email' => 'first@example.test',
    'address' => null,
    'cin_number' => 'TEST-CIN-001',
];
$customerId = Customer::create($customerData);
expect(Customer::findActive($customerId) !== null, 'Created customer must be available.');
expect(count(Customer::optionsForEmail('first@example.test')) === 1, 'Users must see only their own customer record when reserving.');
expect(Customer::optionsForEmail('user@example.test') === [], 'Users must not receive customer choices belonging to another account.');
expect(Customer::paginate('TEST-CIN-001', 1, 10)['total'] === 1, 'Customer search must find the CIN.');

try {
    Customer::create($customerData);
    throw new RuntimeException('Duplicate CIN must be rejected.');
} catch (PDOException $exception) {
    expect(str_contains($exception->getMessage(), 'UNIQUE'), 'Duplicate CIN must fail due to uniqueness.');
}

$userId = (int) $pdo->query("SELECT id FROM users WHERE email = 'first@example.test'")->fetchColumn();
$otherUserId = (int) $pdo->query("SELECT id FROM users WHERE email = 'user@example.test'")->fetchColumn();
$productId = (int) $pdo->query("SELECT id FROM products WHERE registration = 'DEMO-001'")->fetchColumn();
$secondProductId = (int) $pdo->query("SELECT id FROM products WHERE registration = 'DEMO-002'")->fetchColumn();
$rentalStart = date('Y-m-d', strtotime('-1 day'));
$rentalEnd = date('Y-m-d', strtotime('+2 days'));
$overlapStart = date('Y-m-d');
$overlapEnd = date('Y-m-d', strtotime('+3 days'));
$pendingA = Reservation::create([
    'customer_id' => $customerId,
    'user_id' => $userId,
    'product_id' => $secondProductId,
    'start_date' => $rentalStart,
    'end_date' => $rentalEnd,
    'daily_price' => 180000,
    'total' => 540000,
]);
expect(Auth::canManageReservation(['user_id' => $userId]), 'A user must be allowed to manage their own reservation.');
Auth::logout();
expect(Auth::attempt('user@example.test', 'CorrectHorseBattery9'), 'Second user login must succeed.');
expect(!Auth::canManageReservation(['user_id' => $userId]), 'A regular user must not manage another user reservation.');
$pdo->prepare('UPDATE users SET role = :role WHERE id = :id')->execute(['role' => Auth::ROLE_MANAGER, 'id' => $otherUserId]);
Auth::logout();
expect(Auth::attempt('user@example.test', 'CorrectHorseBattery9'), 'Manager login must succeed.');
expect(Auth::homePath() === '/dashboard', 'Managers must be redirected to the dashboard after authentication.');
expect(Auth::canManageReservation(['user_id' => $userId]), 'A manager must be allowed to manage another user reservation.');
$pdo->prepare('UPDATE users SET role = :role WHERE id = :id')->execute(['role' => Auth::ROLE_ADMIN, 'id' => $otherUserId]);
Auth::logout();
expect(Auth::attempt('user@example.test', 'CorrectHorseBattery9'), 'Administrator login must succeed.');
expect(Auth::homePath() === '/users', 'Administrators must be redirected to account management after authentication.');
expect(!Auth::canManageReservation(['user_id' => $userId]), 'Administrators must not inherit manager access to reservations.');
$pdo->prepare('UPDATE users SET role = :role WHERE id = :id')->execute(['role' => Auth::ROLE_USER, 'id' => $otherUserId]);
Auth::logout();
expect(Auth::attempt('first@example.test', 'NewPasswordForRMC2026'), 'Reservation owner login must succeed.');
$pendingB = Reservation::create([
    'customer_id' => $customerId,
    'user_id' => $userId,
    'product_id' => $secondProductId,
    'start_date' => $overlapStart,
    'end_date' => $overlapEnd,
    'daily_price' => 180000,
    'total' => 540000,
]);
$otherReservationId = Reservation::create([
    'customer_id' => $customerId,
    'user_id' => $otherUserId,
    'product_id' => $productId,
    'start_date' => $rentalStart,
    'end_date' => $rentalEnd,
    'daily_price' => 100000,
    'total' => 300000,
]);
$userReservations = Reservation::paginate(['status' => '', 'search' => ''], 1, 10, $userId);
expect(
    count(array_filter($userReservations['rows'], static fn (array $row): bool => (int) $row['id'] === $otherReservationId)) === 0,
    'A user reservation list must not include another user reservation.'
);
expect(
    count(array_filter($userReservations['rows'], static fn (array $row): bool => (int) $row['id'] === $pendingA)) === 1,
    'A user reservation list must include their own reservation.'
);
expect(Reservation::changeStatus($pendingA, ['en_attente'], 'confirmee'), 'An available pending reservation must be confirmable.');
expect(Reservation::changeStatus($pendingA, ['confirmee'], 'active'), 'A confirmed reservation must start as a rental.');
try {
    Reservation::changeStatus($pendingB, ['en_attente'], 'confirmee');
    throw new RuntimeException('An overlapping pending reservation must not be confirmable.');
} catch (PDOException $exception) {
    expect(str_contains($exception->getMessage(), 'vehicle_period_conflict'), 'Confirmation must recheck the vehicle period.');
}
Reservation::updatePending($pendingB, [
    'customer_id' => $customerId,
    'product_id' => $secondProductId,
    'start_date' => $rentalEnd,
    'end_date' => date('Y-m-d', strtotime('+5 days')),
    'days' => 3,
]);
expect(Reservation::changeStatus($pendingB, ['en_attente'], 'confirmee'), 'An edited, non-overlapping reservation must be confirmable.');
try {
    Reservation::create([
        'customer_id' => $customerId,
        'user_id' => $userId,
        'product_id' => $secondProductId,
        'start_date' => $rentalStart,
        'end_date' => $rentalEnd,
        'daily_price' => 180000,
        'total' => 540000,
    ]);
    throw new RuntimeException('A new reservation must not overlap a confirmed one.');
} catch (DomainException $exception) {
    expect($exception->getMessage() === 'vehicle_period_conflict', 'Confirmed periods must be blocked at reservation creation.');
}
RentalService::createContract($pendingA, 1000, 'Conditions de démonstration');
RentalService::addPayment($pendingA, 100000, 'mvola');
RentalService::recordReturn($pendingA, date('Y-m-d H:i:s'), 2000, 'bon', null, 50000);
$totals = RentalService::paymentTotals($pendingA);
expect($totals['total_due'] === 590000 && $totals['paid'] === 100000 && $totals['balance'] === 490000, 'Payment balance must include return fees.');
RentalService::addPayment($pendingA, $totals['balance'], 'especes');
expect(RentalService::paymentTotals($pendingA)['balance'] === 0, 'Remaining balance must reach zero.');
expect($pdo->query("SELECT status FROM products WHERE id = {$secondProductId}")->fetchColumn() === 'disponible', 'A returned vehicle in good condition must remain available.');
expect(Dashboard::metrics()['revenue'] >= 590000, 'Dashboard revenue must use recorded payments.');
$insertOrder = $pdo->prepare('INSERT INTO orders (customer_id, user_id, status, total) VALUES (?, ?, ?, 100000)');
$insertLine = $pdo->prepare(
    'INSERT INTO order_lines (order_id, product_id, start_date, end_date, daily_price) VALUES (?, ?, ?, ?, 100000)'
);

$insertOrder->execute([$customerId, $userId, 'confirmee']);
$firstOrderId = (int) $pdo->lastInsertId();
$insertLine->execute([$firstOrderId, $productId, '2026-12-10', '2026-12-13']);

$insertOrder->execute([$customerId, $userId, 'en_attente']);
$pendingOrderId = (int) $pdo->lastInsertId();
$insertLine->execute([$pendingOrderId, $productId, '2026-12-12', '2026-12-14']);

try {
    $pdo->prepare("UPDATE orders SET status = 'confirmee' WHERE id = ?")->execute([$pendingOrderId]);
    throw new RuntimeException('Overlapping pending reservation must not be confirmable.');
} catch (PDOException $exception) {
    expect(str_contains($exception->getMessage(), 'vehicle_period_conflict'), 'Confirmation must recheck the vehicle period.');
}

$insertOrder->execute([$customerId, $userId, 'en_attente']);
$adjacentOrderId = (int) $pdo->lastInsertId();
$insertLine->execute([$adjacentOrderId, $productId, '2026-12-13', '2026-12-15']);

$insertOrder->execute([$customerId, $userId, 'annulee']);
$cancelledOrderId = (int) $pdo->lastInsertId();
$insertLine->execute([$cancelledOrderId, $productId, '2026-12-12', '2026-12-14']);

try {
    $pdo->prepare("UPDATE orders SET status = 'confirmee' WHERE id = ?")->execute([$cancelledOrderId]);
    throw new RuntimeException('Overlapping reservation must not be confirmable.');
} catch (PDOException $exception) {
    expect(str_contains($exception->getMessage(), 'vehicle_period_conflict'), 'Conflict must be blocked by the database trigger.');
}

Customer::archive($customerId);
expect(Customer::findActive($customerId) === null, 'Archived customers must not appear in active details.');
expect(Customer::paginateArchived(1, 10)['total'] === 1, 'Archived customers must appear in the trash.');
Customer::restore($customerId);
expect(Customer::findActive($customerId) !== null, 'A customer must be restorable from the trash.');

$pdo->prepare("UPDATE products SET status = 'maintenance' WHERE id = ?")->execute([$productId]);
Product::archive($productId);
expect(Product::findActive($productId) === null, 'Archived products must be hidden from active details.');
expect(Product::paginateArchived(1, 10)['total'] === 1, 'Archived products must appear in the trash.');
Product::restore($productId);
expect(Product::findActive($productId)['status'] === 'maintenance', 'Restoring a product must preserve its prior service status.');

Audit::record('test.audit_entry', $userId);
expect(Audit::paginate(1, 10)['total'] === 1, 'Audit entries must be queryable for the administration log.');

echo "All SQLite smoke checks passed.\n";
