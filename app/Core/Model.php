<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Modèle de base : le modèle parle à la base de données, jamais à l'écran.
 * Chaque modèle (Customer, Car, Rental...) hérite de cette classe et définit sa table.
 */
abstract class Model
{
    /** Nom de la table, défini dans chaque modèle. */
    protected static string $table = '';

    protected static function db(): PDO
    {
        return Database::pdo();
    }

    /** Exécute une requête préparée et renvoie le statement. */
    protected static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = static::db()->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /** Renvoie une ligne par identifiant, ou null si elle n'existe pas. */
    public static function find(int $id): ?array
    {
        $stmt = static::query('SELECT * FROM ' . static::$table . ' WHERE id = :id', ['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** Renvoie toutes les lignes de la table. */
    public static function all(): array
    {
        return static::query('SELECT * FROM ' . static::$table)->fetchAll();
    }
}
