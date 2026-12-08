<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use PDOException;

final class Reservation extends Model
{
    protected static string $table = 'orders';

    public static function paginate(array $filters, int $page, int $perPage, ?int $userId = null): array
    {
        $where = ['1 = 1'];
        $params = [];
        if ($userId !== null) {
            $where[] = 'o.user_id = :user_id';
            $params['user_id'] = $userId;
        }
        if ($filters['status'] !== '') {
            $where[] = 'o.status = :status';
            $params['status'] = $filters['status'];
        }
        if ($filters['search'] !== '') {
            $where[] = '(c.name LIKE :search COLLATE NOCASE OR c.first_name LIKE :search COLLATE NOCASE OR p.registration LIKE :search COLLATE NOCASE)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        $condition = implode(' AND ', $where);
        $total = (int) self::query(
            "SELECT COUNT(DISTINCT o.id) FROM orders o
             JOIN customers c ON c.id = o.customer_id
             JOIN order_lines ol ON ol.order_id = o.id
             JOIN products p ON p.id = ol.product_id
             WHERE {$condition}",
            $params
        )->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT o.id, o.status, o.total, o.created_at, c.name, c.first_name,
                    p.registration, p.brand, p.model, ol.start_date, ol.end_date
             FROM orders o JOIN customers c ON c.id = o.customer_id
             JOIN order_lines ol ON ol.order_id = o.id JOIN products p ON p.id = ol.product_id
             WHERE {$condition} ORDER BY o.created_at DESC, o.id DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        )->fetchAll();

        return ['rows' => $rows, 'total' => $total];
    }

    public static function findDetailed(int $id): ?array
    {
        $stmt = self::query(
            'SELECT o.*, ol.product_id, c.name AS customer_name, c.first_name AS customer_first_name,
                    u.name AS employee_name, p.registration, p.brand, p.model, p.status AS product_status,
                    ol.start_date, ol.end_date, ol.daily_price,
                    rc.contract_number, rc.departure_mileage, rc.terms AS contract_terms,
                    r.return_date, r.mileage AS return_mileage, r.vehicle_condition, r.damages, r.extra_fee
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             JOIN users u ON u.id = o.user_id
             JOIN order_lines ol ON ol.order_id = o.id
             JOIN products p ON p.id = ol.product_id
             LEFT JOIN rental_contracts rc ON rc.order_id = o.id
             LEFT JOIN returns r ON r.order_id = o.id
             WHERE o.id = :id',
            ['id' => $id]
        );
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function create(array $data): int
    {
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');

        try {
            $available = self::query(
                "SELECT COUNT(*) FROM order_lines ol JOIN orders o ON o.id = ol.order_id
                 WHERE ol.product_id = :product_id AND o.status IN ('confirmee', 'active')
                   AND date(ol.start_date) < date(:end_date) AND date(ol.end_date) > date(:start_date)",
                [
                    'product_id' => $data['product_id'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                ]
            )->fetchColumn();
            if ((int) $available > 0) {
                throw new \DomainException('vehicle_period_conflict');
            }
            $product = self::query(
                "SELECT daily_price FROM products
                 WHERE id = :id AND status = 'disponible' AND deleted_at IS NULL",
                ['id' => $data['product_id']]
            )->fetchColumn();
            if ($product === false || (int) $product !== (int) $data['daily_price']) {
                throw new \DomainException('vehicle_unavailable');
            }
            $customerActive = self::query(
                'SELECT COUNT(*) FROM customers WHERE id = :id AND deleted_at IS NULL',
                ['id' => $data['customer_id']]
            )->fetchColumn();
            if ((int) $customerActive !== 1) {
                throw new \DomainException('customer_unavailable');
            }

            self::query(
                'INSERT INTO orders (customer_id, user_id, status, total)
                 VALUES (:customer_id, :user_id, :status, :total)',
                [
                    'customer_id' => $data['customer_id'],
                    'user_id' => $data['user_id'],
                    'status' => 'en_attente',
                    'total' => $data['total'],
                ]
            );
            $orderId = (int) $pdo->lastInsertId();
            self::query(
                'INSERT INTO order_lines (order_id, product_id, start_date, end_date, daily_price)
                 VALUES (:order_id, :product_id, :start_date, :end_date, :daily_price)',
                [
                    'order_id' => $orderId,
                    'product_id' => $data['product_id'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'daily_price' => $data['daily_price'],
                ]
            );
            $pdo->exec('COMMIT');

            return $orderId;
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    /** Motif qui empêche de confirmer ou démarrer la réservation, ou null. */
    public static function blockingReason(int $id, bool $starting = false): ?string
    {
        $row = self::query(
            "SELECT c.deleted_at AS customer_deleted, p.deleted_at AS product_deleted, p.status AS product_status,
                    EXISTS (SELECT 1 FROM order_lines x JOIN orders xo ON xo.id = x.order_id
                            WHERE x.product_id = ol.product_id AND xo.status = 'active' AND xo.id <> o.id) AS still_out
             FROM orders o JOIN customers c ON c.id = o.customer_id
             JOIN order_lines ol ON ol.order_id = o.id JOIN products p ON p.id = ol.product_id
             WHERE o.id = :id",
            ['id' => $id]
        )->fetch();
        if ($row === false) {
            return null;
        }
        if ($row['customer_deleted'] !== null) {
            return 'Ce client est dans la corbeille.';
        }
        if ($row['product_deleted'] !== null || $row['product_status'] !== 'disponible') {
            return 'Ce véhicule n’est plus en service.';
        }
        if ($starting && (int) $row['still_out'] === 1) {
            return 'Ce véhicule n’a pas encore été rendu par la location précédente.';
        }

        return null;
    }

    public static function changeStatus(int $id, array $allowed, string $next): bool
    {
        $placeholders = implode(',', array_fill(0, count($allowed), '?'));
        $params = [$next, $id, ...$allowed];
        $stmt = self::query(
            "UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP
             WHERE id = ? AND status IN ({$placeholders})",
            $params
        );

        return $stmt->rowCount() === 1;
    }

    public static function updatePending(int $id, array $data): void
    {
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $status = self::query('SELECT status FROM orders WHERE id = :id', ['id' => $id])->fetchColumn();
            if ($status !== 'en_attente') {
                throw new \DomainException('reservation_not_pending');
            }
            $product = self::query(
                "SELECT daily_price FROM products WHERE id = :id AND status = 'disponible' AND deleted_at IS NULL",
                ['id' => $data['product_id']]
            )->fetchColumn();
            if ($product === false) {
                throw new \DomainException('vehicle_unavailable');
            }
            $customerActive = self::query(
                'SELECT COUNT(*) FROM customers WHERE id = :id AND deleted_at IS NULL',
                ['id' => $data['customer_id']]
            )->fetchColumn();
            if ((int) $customerActive !== 1) {
                throw new \DomainException('customer_unavailable');
            }
            $conflict = self::query(
                "SELECT COUNT(*) FROM order_lines ol JOIN orders o ON o.id = ol.order_id
                 WHERE ol.product_id = :product_id AND o.id <> :order_id
                   AND o.status IN ('confirmee', 'active')
                   AND date(ol.start_date) < date(:end_date) AND date(ol.end_date) > date(:start_date)",
                [
                    'product_id' => $data['product_id'],
                    'order_id' => $id,
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                ]
            )->fetchColumn();
            if ((int) $conflict > 0) {
                throw new \DomainException('vehicle_period_conflict');
            }
            if ((int) $data['days'] > intdiv(PHP_INT_MAX, (int) $product)) {
                throw new \DomainException('amount_overflow');
            }
            $total = (int) $product * (int) $data['days'];
            self::query(
                'UPDATE orders SET customer_id = :customer_id, total = :total, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id',
                ['customer_id' => $data['customer_id'], 'total' => $total, 'id' => $id]
            );
            self::query(
                'UPDATE order_lines SET product_id = :product_id, start_date = :start_date,
                    end_date = :end_date, daily_price = :daily_price WHERE order_id = :order_id',
                [
                    'product_id' => $data['product_id'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'daily_price' => (int) $product,
                    'order_id' => $id,
                ]
            );
            $pdo->exec('COMMIT');
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }
}
