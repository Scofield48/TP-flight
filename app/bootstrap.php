<?php

declare(strict_types=1);

use App\Core\Database;

$root = dirname(__DIR__);

require $root . '/vendor/autoload.php';

// Configuration
$config = require $root . '/app/Config/config.php';
Flight::set('config', $config);

// Affichage des erreurs seulement en mode debug
ini_set('display_errors', $config['app']['debug'] ? '1' : '0');
error_reporting(E_ALL);

// Dossier des vues
Flight::set('flight.views.path', $config['paths']['views']);

// Base de données : la connexion n'est ouverte qu'au premier usage
Database::configure($config['db']['path']);

// Page 404 : une adresse inexistante affiche une page propre
Flight::map('notFound', function (): void {
    Flight::response()->status(404);
    Flight::render('errors/404', ['title' => 'Page introuvable'], 'content');
    Flight::render('layouts/main', ['title' => 'Page introuvable']);
});

// Routes
require $root . '/app/routes.php';
