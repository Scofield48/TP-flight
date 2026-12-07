<?php

declare(strict_types=1);

use App\Core\Database;

$root = dirname(__DIR__);

require $root . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable($root)->safeLoad();

// Configuration
$config = require $root . '/app/Config/config.php';
Flight::set('config', $config);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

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
    Flight::render('layouts/main', [
        'title' => 'Page introuvable',
        'appName' => Flight::get('config')['app']['name'],
        'tagline' => Flight::get('config')['app']['tagline'],
        'currentUser' => \App\Core\Auth::user(),
        'flash' => \App\Core\Auth::consumeFlash(),
    ]);
});

Flight::map('error', function (Throwable $exception): void {
    error_log((string) $exception);
    Flight::response()->status(500);
    Flight::render('errors/500', ['title' => 'Erreur serveur'], 'content');
    Flight::render('layouts/main', [
        'title' => 'Erreur serveur',
        'appName' => Flight::get('config')['app']['name'],
        'tagline' => Flight::get('config')['app']['tagline'],
        'currentUser' => \App\Core\Auth::user(),
        'flash' => null,
    ]);
});

// Routes
require $root . '/app/routes.php';
