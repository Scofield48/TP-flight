<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Auth;
use App\Core\Model;
use InvalidArgumentException;

final class Audit extends Model
{
    protected static string $table = 'audit_logs';

    public static function record(string $action, ?int $userId = null): void
    {
        if (!preg_match('/^[a-z][a-z0-9_.:-]{1,79}$/D', $action)) {
            throw new InvalidArgumentException('Invalid audit action.');
        }

        $user = $userId === null ? Auth::user() : null;
        $userId = $userId ?? ($user === null ? null : (int) $user['id']);
        self::query(
            'INSERT INTO audit_logs (user_id, action) VALUES (:user_id, :action)',
            ['user_id' => $userId, 'action' => $action]
        );
    }

    public static function paginate(int $page, int $perPage): array
    {
        $total = (int) self::query('SELECT COUNT(*) FROM audit_logs')->fetchColumn();
        $offset = ($page - 1) * $perPage;
        $rows = self::query(
            "SELECT a.id, a.action, a.created_at, u.name AS actor_name
             FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.created_at DESC, a.id DESC LIMIT {$perPage} OFFSET {$offset}"
        )->fetchAll();

        return ['rows' => $rows, 'total' => $total];
    }
}
