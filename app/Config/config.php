<?php

declare(strict_types=1);

// Configuration centrale de l'application RMC.
return [
    'app' => [
        'name'  => 'RMC',
        'tagline' => 'Rent My Car',
        'debug' => false,
        'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
    ],
    'db' => [
        // Fichier SQLite créé à partir de database/schema.sql et database/seed.sql
        'path' => dirname(__DIR__, 2) . '/storage/rmc.sqlite',
    ],
    'paths' => [
        'views' => dirname(__DIR__) . '/Views',
    ],
    'mail' => [
        'host' => $_ENV['MAIL_HOST'] ?? '',
        'port' => (int) ($_ENV['MAIL_PORT'] ?? 587),
        'username' => $_ENV['MAIL_USERNAME'] ?? '',
        'password' => $_ENV['MAIL_PASSWORD'] ?? '',
        'encryption' => $_ENV['MAIL_ENCRYPTION'] ?? 'tls',
        'from_address' => $_ENV['MAIL_FROM_ADDRESS'] ?? '',
        'from_name' => $_ENV['MAIL_FROM_NAME'] ?? 'RMC - Rent My Car',
    ],
];
