<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Customer extends Model
{
    protected static string $table = 'customers';

    public static function paginate(string $search, int $page, int $perPage): array
    {
        $where = "deleted_at IS NULL";
        $params = [];

        if ($search !== '') {
            $where .= ' AND (name LIKE :search COLLATE NOCASE OR first_name LIKE :search COLLATE NOCASE'
                . ' OR phone LIKE :search OR cin_number LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $count = self::query("SELECT COUNT(*) FROM customers WHERE {$where}", $params)->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT id, name, first_name, phone, email, cin_number, created_at
             FROM customers WHERE {$where} ORDER BY name COLLATE NOCASE, first_name COLLATE NOCASE
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        )->fetchAll();

        return ['rows' => $rows, 'total' => (int) $count];
    }

    public static function create(array $data): int
    {
        self::query(
            'INSERT INTO customers (name, first_name, phone, email, address, cin_number)
             VALUES (:name, :first_name, :phone, :email, :address, :cin_number)',
            $data
        );

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        self::query(
            'UPDATE customers
             SET name = :name, first_name = :first_name, phone = :phone, email = :email,
                 address = :address, cin_number = :cin_number, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL',
            $data + ['id' => $id]
        );
    }

    public static function hasOpenRentals(int $id): bool
    {
        return (int) self::query(
            "SELECT COUNT(*) FROM orders WHERE customer_id = :id AND status IN ('confirmee', 'active')",
            ['id' => $id]
        )->fetchColumn() > 0;
    }

    public static function archive(int $id): void
    {
        self::query(
            'UPDATE customers SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL',
            ['id' => $id]
        );
    }

    public static function paginateArchived(int $page, int $perPage): array
    {
        $total = (int) self::query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NOT NULL')->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT id, name, first_name, phone, email, deleted_at
             FROM customers WHERE deleted_at IS NOT NULL
             ORDER BY deleted_at DESC, id DESC LIMIT {$perPage} OFFSET {$offset}"
        )->fetchAll();

        return ['rows' => $rows, 'total' => $total];
    }

    public static function restore(int $id): void
    {
        self::query(
            'UPDATE customers SET deleted_at = NULL, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NOT NULL',
            ['id' => $id]
        );
    }

    public static function findActive(int $id): ?array
    {
        $stmt = self::query('SELECT * FROM customers WHERE id = :id AND deleted_at IS NULL', ['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function findActiveForEmail(int $id, string $email): ?array
    {
        $stmt = self::query(
            'SELECT * FROM customers
             WHERE id = :id AND deleted_at IS NULL AND email IS NOT NULL AND email = :email COLLATE NOCASE',
            ['id' => $id, 'email' => trim($email)]
        );
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function options(): array
    {
        return self::query(
            'SELECT id, name, first_name FROM customers WHERE deleted_at IS NULL ORDER BY name, first_name'
        )->fetchAll();
    }

    public static function optionsForEmail(string $email): array
    {
        return self::query(
            'SELECT id, name, first_name FROM customers
             WHERE deleted_at IS NULL AND email IS NOT NULL AND email = :email COLLATE NOCASE
             ORDER BY name, first_name',
            ['email' => trim($email)]
        )->fetchAll();
    }
}
