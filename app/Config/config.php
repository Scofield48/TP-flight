<?php

declare(strict_types=1);

// Configuration centrale de l'application RMC.
return [
    'app' => [
        'name'  => 'RMC',
        'tagline' => 'Rent My Car',
        'debug' => true, // passer à false en production
    ],
    'db' => [
        // Fichier SQLite créé à partir de database/schema.sql et database/seed.sql
        'path' => dirname(__DIR__, 2) . '/storage/rmc.sqlite',
    ],
    'paths' => [
        'views' => dirname(__DIR__) . '/Views',
    ],
];
