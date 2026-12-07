<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Category extends Model
{
    protected static string $table = 'categories';

    public static function listWithCounts(): array
    {
        return self::query(
            'SELECT c.id, c.name, c.description, COUNT(p.id) AS vehicle_count
             FROM categories c LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id ORDER BY c.name COLLATE NOCASE'
        )->fetchAll();
    }

    public static function create(string $name, ?string $description): int
    {
        self::query('INSERT INTO categories (name, description) VALUES (:name, :description)', [
            'name' => $name,
            'description' => $description,
        ]);

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, string $name, ?string $description): void
    {
        self::query(
            'UPDATE categories SET name = :name, description = :description WHERE id = :id',
            ['name' => $name, 'description' => $description, 'id' => $id]
        );
    }

    public static function delete(int $id): void
    {
        self::query('DELETE FROM categories WHERE id = :id', ['id' => $id]);
    }

    public static function vehicleCount(int $id): int
    {
        return (int) self::query(
            'SELECT COUNT(*) FROM products WHERE category_id = :id',
            ['id' => $id]
        )->fetchColumn();
    }
}
