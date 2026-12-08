<?php

declare(strict_types=1);

use App\Core\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$email = trim((string) ($argv[1] ?? ''));
if (count($argv) !== 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage : php scripts/promote_admin.php adresse@example.com\n");
    exit(1);
}

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$config = require $root . '/app/Config/config.php';
Database::configure($config['db']['path']);
$pdo = Database::pdo();

$find = $pdo->prepare('SELECT id FROM users WHERE email = :email COLLATE NOCASE');
$find->execute(['email' => $email]);
$userId = $find->fetchColumn();
if ($userId === false) {
    fwrite(STDERR, "Aucun compte ne correspond à cette adresse. Crée d'abord le compte depuis l'application.\n");
    exit(1);
}

$promote = $pdo->prepare(
    'UPDATE users
     SET role = :role, auth_version = auth_version + 1, updated_at = CURRENT_TIMESTAMP
     WHERE id = :id'
);
$promote->execute(['role' => \App\Core\Auth::ROLE_ADMIN, 'id' => (int) $userId]);

fwrite(STDOUT, "Le compte {$email} est maintenant administrateur. Reconnecte-toi sur le site.\n");
