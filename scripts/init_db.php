<?php

declare(strict_types=1);

use App\Core\Database;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$config = require $root . '/app/Config/config.php';
Database::configure($config['db']['path']);
$pdo = Database::pdo();

foreach (['schema.sql', 'seed.sql'] as $file) {
    $path = $root . '/database/' . $file;
    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException('Impossible de lire le fichier SQL : ' . $file);
    }

    $pdo->beginTransaction();
    $pdo->exec($sql);
    $pdo->commit();
}

$userColumns = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(), 'name');
if (!in_array('auth_version', $userColumns, true)) {
    $pdo->exec('ALTER TABLE users ADD COLUMN auth_version INTEGER NOT NULL DEFAULT 0 CHECK (auth_version >= 0)');
}

$productColumns = array_column($pdo->query('PRAGMA table_info(products)')->fetchAll(), 'name');
if (!in_array('archived_status', $productColumns, true)) {
    $pdo->exec(
        "ALTER TABLE products ADD COLUMN archived_status TEXT
         CHECK (archived_status IS NULL OR archived_status IN ('disponible', 'maintenance'))"
    );
}

fwrite(STDOUT, "Base SQLite initialisée : {$config['db']['path']}\n");
