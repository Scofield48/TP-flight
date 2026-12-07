<?php

declare(strict_types=1);

namespace App\Core;

use Flight;

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verify(): void
    {
        $submitted = $_POST['_csrf'] ?? '';
        if (!is_string($submitted) || !hash_equals(self::token(), $submitted)) {
            Flight::halt(403, 'Votre session a expiré. Rechargez la page et réessayez.');
        }
    }
}
