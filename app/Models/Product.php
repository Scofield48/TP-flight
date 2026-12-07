<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Product extends Model
{
    protected static string $table = 'products';

    public static function paginate(array $filters, int $page, int $perPage): array
    {
        $where = ['p.deleted_at IS NULL'];
        $params = [];
        if ($filters['search'] !== '') {
            $where[] = '(p.registration LIKE :search COLLATE NOCASE OR p.brand LIKE :search COLLATE NOCASE OR p.model LIKE :search COLLATE NOCASE)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if ($filters['category'] > 0) {
            $where[] = 'p.category_id = :category';
            $params['category'] = $filters['category'];
        }
        if ($filters['status'] !== '') {
            $where[] = 'p.status = :status';
            $params['status'] = $filters['status'];
        }
        $condition = implode(' AND ', $where);
        $total = (int) self::query(
            "SELECT COUNT(*) FROM products p WHERE {$condition}",
            $params
        )->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT p.*, c.name AS category_name FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE {$condition} ORDER BY p.{$filters['sort']} {$filters['direction']}
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        )->fetchAll();

        return ['rows' => $rows, 'total' => $total];
    }

    public static function create(array $data): int
    {
        self::query(
            'INSERT INTO products
                (category_id, registration, brand, model, year, seats, fuel_type, transmission, daily_price, photo, status)
             VALUES
                (:category_id, :registration, :brand, :model, :year, :seats, :fuel_type, :transmission, :daily_price, :photo, :status)',
            $data
        );

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        self::query(
            'UPDATE products SET category_id = :category_id, registration = :registration, brand = :brand,
                model = :model, year = :year, seats = :seats, fuel_type = :fuel_type,
                transmission = :transmission, daily_price = :daily_price, photo = :photo,
                status = :status, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL',
            $data + ['id' => $id]
        );
    }

    public static function archive(int $id): void
    {
        self::query(
            "UPDATE products SET archived_status = status, status = 'archive', deleted_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL",
            ['id' => $id]
        );
    }

    public static function paginateArchived(int $page, int $perPage): array
    {
        $total = (int) self::query('SELECT COUNT(*) FROM products WHERE deleted_at IS NOT NULL')->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT p.id, p.registration, p.brand, p.model, p.deleted_at, c.name AS category_name
             FROM products p JOIN categories c ON c.id = p.category_id
             WHERE p.deleted_at IS NOT NULL
             ORDER BY p.deleted_at DESC, p.id DESC LIMIT {$perPage} OFFSET {$offset}"
        )->fetchAll();

        return ['rows' => $rows, 'total' => $total];
    }

    public static function restore(int $id): void
    {
        self::query(
            "UPDATE products SET status = COALESCE(archived_status, 'disponible'),
                archived_status = NULL, deleted_at = NULL, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NOT NULL",
            ['id' => $id]
        );
    }

    public static function findActive(int $id): ?array
    {
        $stmt = self::query(
            'SELECT p.*, c.name AS category_name FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id AND p.deleted_at IS NULL',
            ['id' => $id]
        );
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function hasUpcomingOrActiveOrders(int $id): bool
    {
        return (int) self::query(
            "SELECT COUNT(*) FROM order_lines ol
             JOIN orders o ON o.id = ol.order_id
             WHERE ol.product_id = :id AND o.status IN ('confirmee', 'active')
               AND (o.status = 'active' OR date(ol.end_date) >= date('now'))",
            ['id' => $id]
        )->fetchColumn() > 0;
    }

    public static function reservationOptions(): array
    {
        return self::query(
            "SELECT id, registration, brand, model, daily_price FROM products
             WHERE deleted_at IS NULL AND status = 'disponible' ORDER BY registration"
        )->fetchAll();
    }
}
