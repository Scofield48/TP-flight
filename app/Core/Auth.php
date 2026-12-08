<?php

declare(strict_types=1);

namespace App\Core;

use Flight;

final class Auth
{
    public const ROLE_USER = 'utilisateur';
    public const ROLE_MANAGER = 'gestionnaire';
    public const ROLE_ADMIN = 'administrateur';

    private static bool $userResolved = false;
    private static ?array $resolvedUser = null;

    public static function user(): ?array
    {
        if (self::$userResolved) {
            return self::$resolvedUser;
        }
        self::$userResolved = true;
        $sessionUser = $_SESSION['user'] ?? null;
        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            return null;
        }

        $stmt = Database::pdo()->prepare('SELECT id, name, email, role, auth_version FROM users WHERE id = :id');
        $stmt->execute(['id' => (int) $sessionUser['id']]);
        $user = $stmt->fetch();
        if ($user === false) {
            unset($_SESSION['user']);
            return null;
        }
        if (!isset($sessionUser['auth_version']) || (int) $sessionUser['auth_version'] !== (int) $user['auth_version']) {
            unset($_SESSION['user']);
            session_regenerate_id(true);
            return null;
        }

        $_SESSION['user'] = $user;
        self::$resolvedUser = $user;

        return $user;
    }

    public static function attempt(string $email, string $password): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, name, email, password_hash, role, auth_version FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => trim($email)]);
        $user = $stmt->fetch();

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        self::$resolvedUser = $user;
        self::$userResolved = true;

        return true;
    }

    public static function register(string $name, string $email, string $password): string
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => self::ROLE_USER,
        ]);

        return self::ROLE_USER;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$resolvedUser = null;
        self::$userResolved = true;
    }

    public static function requireLogin(): void
    {
        if (self::user() === null) {
            self::flash('error', 'Connectez-vous pour accéder à cette page.');
            Flight::redirect('/login');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        if (!in_array(self::user()['role'], $roles, true)) {
            self::forbidden();
        }
    }

    public static function homePath(): string
    {
        return match (self::user()['role'] ?? null) {
            self::ROLE_ADMIN => '/users',
            self::ROLE_MANAGER => '/dashboard',
            self::ROLE_USER => '/products',
            default => '/',
        };
    }

    public static function requireReservationAccess(array $reservation): void
    {
        if (!self::canManageReservation($reservation)) {
            self::forbidden();
        }
    }

    public static function canManageReservation(array $reservation): bool
    {
        $user = self::user();
        if ($user === null) {
            return false;
        }

        return $user['role'] === self::ROLE_MANAGER
            || (int) ($reservation['user_id'] ?? 0) === (int) $user['id'];
    }

    public static function forbidden(): never
    {
        http_response_code(403);
        Flight::response()->status(403);
        Flight::render('errors/403', ['title' => 'Accès refusé'], 'content');
        Flight::render('layouts/main', [
            'title' => 'Accès refusé',
            'appName' => Flight::get('config')['app']['name'],
            'tagline' => Flight::get('config')['app']['tagline'],
            'currentUser' => self::user(),
            'flash' => self::consumeFlash(),
        ]);
        exit;
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function consumeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $flash;
    }
}
