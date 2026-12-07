<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Connexion unique à la base SQLite (PDO).
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static string $path = '';

    public static function configure(string $path): void
    {
        self::$path = $path;
    }

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $directory = dirname(self::$path);
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new \RuntimeException('Impossible de créer le dossier de stockage.');
            }

            self::$pdo = new PDO('sqlite:' . self::$path);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            self::$pdo->exec('PRAGMA busy_timeout = 5000');
        }

        return self::$pdo;
    }
}
