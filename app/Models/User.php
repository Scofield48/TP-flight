<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    protected static string $table = 'users';

    public static function count(): int
    {
        return (int) self::query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public static function listForAdministration(): array
    {
        return self::query('SELECT id, name, email, role, created_at FROM users ORDER BY name COLLATE NOCASE')->fetchAll();
    }

    public static function changeRole(int $id, string $role): void
    {
        self::query('UPDATE users SET role = :role, updated_at = CURRENT_TIMESTAMP WHERE id = :id', [
            'role' => $role,
            'id' => $id,
        ]);
    }

    public static function updateProfile(int $id, string $name, string $email): void
    {
        self::query(
            'UPDATE users SET name = :name, email = :email, updated_at = CURRENT_TIMESTAMP WHERE id = :id',
            ['name' => $name, 'email' => strtolower($email), 'id' => $id]
        );
    }

    public static function changePassword(int $id, string $currentPassword, string $newPassword): int|false
    {
        $stmt = self::query('SELECT password_hash FROM users WHERE id = :id', ['id' => $id]);
        $hash = $stmt->fetchColumn();
        if (!is_string($hash) || !password_verify($currentPassword, $hash)) {
            return false;
        }
        self::query(
            'UPDATE users SET password_hash = :password_hash, auth_version = auth_version + 1,
                updated_at = CURRENT_TIMESTAMP WHERE id = :id',
            ['password_hash' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => $id]
        );

        return (int) self::query('SELECT auth_version FROM users WHERE id = :id', ['id' => $id])->fetchColumn();
    }
}
