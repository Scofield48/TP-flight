<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use DomainException;

final class RentalService extends Model
{
    protected static string $table = 'orders';

    public static function createContract(int $orderId, int $mileage, string $terms): void
    {
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $status = self::query('SELECT status FROM orders WHERE id = :id', ['id' => $orderId])->fetchColumn();
            if (!in_array($status, ['confirmee', 'active'], true)) {
                throw new DomainException('contract_status');
            }
            $exists = self::query('SELECT id FROM rental_contracts WHERE order_id = :id', ['id' => $orderId])->fetchColumn();
            if ($exists !== false) {
                throw new DomainException('contract_exists');
            }
            $number = sprintf('RMC-%s-%06d', date('Y'), $orderId);
            self::query(
                'INSERT INTO rental_contracts (order_id, contract_number, departure_mileage, terms)
                 VALUES (:order_id, :contract_number, :mileage, :terms)',
                ['order_id' => $orderId, 'contract_number' => $number, 'mileage' => $mileage, 'terms' => $terms]
            );
            $pdo->exec('COMMIT');
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    public static function addPayment(int $orderId, int $amount, string $method): void
    {
        if ($amount <= 0 || !in_array($method, ['especes', 'mvola', 'orange_money', 'airtel_money'], true)) {
            throw new DomainException('payment_invalid');
        }
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $status = self::query('SELECT status FROM orders WHERE id = :id', ['id' => $orderId])->fetchColumn();
            if (!in_array($status, ['confirmee', 'active', 'terminee'], true)) {
                throw new DomainException('payment_status');
            }
            $balance = (int) self::query(
                'SELECT o.total + COALESCE(r.extra_fee, 0) - COALESCE(SUM(p.amount), 0)
                 FROM orders o LEFT JOIN returns r ON r.order_id = o.id
                 LEFT JOIN payments p ON p.order_id = o.id
                 WHERE o.id = :id GROUP BY o.id',
                ['id' => $orderId]
            )->fetchColumn();
            if ($balance < 0 || $amount > $balance) {
                throw new DomainException('payment_exceeds_balance');
            }
            self::query(
                'INSERT INTO payments (order_id, amount, payment_method) VALUES (:order_id, :amount, :method)',
                ['order_id' => $orderId, 'amount' => $amount, 'method' => $method]
            );
            $pdo->exec('COMMIT');
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    public static function recordReturn(int $orderId, string $date, int $mileage, string $condition, ?string $damages, int $extraFee): void
    {
        if ($mileage < 0 || $extraFee < 0 || !in_array($condition, ['bon', 'endommage', 'maintenance'], true)) {
            throw new DomainException('return_invalid');
        }
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $stmt = self::query(
                "SELECT o.status, ol.product_id, ol.start_date, rc.departure_mileage
                 FROM orders o JOIN order_lines ol ON ol.order_id = o.id
                 LEFT JOIN rental_contracts rc ON rc.order_id = o.id
                 WHERE o.id = :id",
                ['id' => $orderId]
            );
            $order = $stmt->fetch();
            if ($order === false) {
                throw new DomainException('order_missing');
            }
            if ($order['status'] !== 'active') {
                throw new DomainException('return_status');
            }
            if (date('Y-m-d', strtotime($date)) < $order['start_date']
                || ($order['departure_mileage'] !== null && $mileage < (int) $order['departure_mileage'])) {
                throw new DomainException('return_date_or_mileage');
            }
            self::query(
                'INSERT INTO returns (order_id, return_date, mileage, vehicle_condition, damages, extra_fee)
                 VALUES (:order_id, :return_date, :mileage, :condition, :damages, :extra_fee)',
                [
                    'order_id' => $orderId,
                    'return_date' => $date,
                    'mileage' => $mileage,
                    'condition' => $condition,
                    'damages' => $damages,
                    'extra_fee' => $extraFee,
                ]
            );
            self::query("UPDATE orders SET status = 'terminee', updated_at = CURRENT_TIMESTAMP WHERE id = :id", ['id' => $orderId]);
            if ($condition !== 'bon' || ($damages !== null && $damages !== '')) {
                self::query("UPDATE products SET status = 'maintenance' WHERE id = :id", ['id' => $order['product_id']]);
            }
            $pdo->exec('COMMIT');
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    public static function paymentsForOrder(int $orderId): array
    {
        return self::query(
            'SELECT id, amount, payment_method, payment_date FROM payments WHERE order_id = :id ORDER BY payment_date DESC, id DESC',
            ['id' => $orderId]
        )->fetchAll();
    }

    public static function paymentTotals(int $orderId): array
    {
        $stmt = self::query(
            'SELECT o.total + COALESCE(r.extra_fee, 0) AS total_due,
                    COALESCE(SUM(p.amount), 0) AS paid
             FROM orders o LEFT JOIN returns r ON r.order_id = o.id
             LEFT JOIN payments p ON p.order_id = o.id
             WHERE o.id = :id GROUP BY o.id',
            ['id' => $orderId]
        );
        $row = $stmt->fetch();

        return $row === false ? ['total_due' => 0, 'paid' => 0, 'balance' => 0] : [
            'total_due' => (int) $row['total_due'],
            'paid' => (int) $row['paid'],
            'balance' => (int) $row['total_due'] - (int) $row['paid'],
        ];
    }

    public static function allPayments(): array
    {
        return self::query(
            'SELECT p.*, o.id AS order_id, c.name, c.first_name
             FROM payments p JOIN orders o ON o.id = p.order_id
             JOIN customers c ON c.id = o.customer_id
             ORDER BY p.payment_date DESC, p.id DESC'
        )->fetchAll();
    }
}
