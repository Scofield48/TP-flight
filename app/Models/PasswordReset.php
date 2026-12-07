<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use DateTimeImmutable;
use DateTimeZone;

final class PasswordReset extends Model
{
    protected static string $table = 'password_reset_tokens';

    public static function isValid(string $token): bool
    {
        return (int) self::query(
            'SELECT COUNT(*) FROM password_reset_tokens
             WHERE token_hash = :token_hash AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP',
            ['token_hash' => hash('sha256', $token)]
        )->fetchColumn() === 1;
    }

    public static function issue(string $email): ?array
    {
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $stmt = self::query('SELECT id, name, email FROM users WHERE email = :email', ['email' => $email]);
            $user = $stmt->fetch();
            if ($user === false) {
                $pdo->exec('COMMIT');
                return null;
            }

            $recent = self::query(
                "SELECT id FROM password_reset_tokens
                 WHERE user_id = :user_id AND created_at >= datetime('now', '-1 minute') LIMIT 1",
                ['user_id' => $user['id']]
            )->fetchColumn();
            if ($recent !== false) {
                $pdo->exec('COMMIT');
                return ['throttled' => true];
            }

            self::query('DELETE FROM password_reset_tokens WHERE user_id = :user_id', ['user_id' => $user['id']]);
            $token = bin2hex(random_bytes(32));
            $expires = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
                ->modify('+1 hour')->format('Y-m-d H:i:s');
            self::query(
                'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at)
                 VALUES (:user_id, :token_hash, :expires_at)',
                [
                    'user_id' => $user['id'],
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => $expires,
                ]
            );
            $pdo->exec('COMMIT');

            return ['token' => $token, 'email' => $user['email'], 'name' => $user['name']];
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    public static function consume(string $token, string $password): bool
    {
        $pdo = Database::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $stmt = self::query(
                "SELECT id, user_id FROM password_reset_tokens
                 WHERE token_hash = :token_hash AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP",
                ['token_hash' => hash('sha256', $token)]
            );
            $row = $stmt->fetch();
            if ($row === false) {
                $pdo->exec('COMMIT');
                return false;
            }

            self::query(
                'UPDATE users SET password_hash = :password_hash, auth_version = auth_version + 1,
                    updated_at = CURRENT_TIMESTAMP WHERE id = :id',
                ['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $row['user_id']]
            );
            self::query(
                'UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP WHERE id = :id',
                ['id' => $row['id']]
            );
            self::query(
                'DELETE FROM password_reset_tokens WHERE user_id = :user_id AND id <> :id',
                ['user_id' => $row['user_id'], 'id' => $row['id']]
            );
            $pdo->exec('COMMIT');

            return true;
        } catch (\Throwable $exception) {
            $pdo->exec('ROLLBACK');
            throw $exception;
        }
    }

    public static function revoke(string $token): void
    {
        self::query('DELETE FROM password_reset_tokens WHERE token_hash = :token_hash', [
            'token_hash' => hash('sha256', $token),
        ]);
    }
}
