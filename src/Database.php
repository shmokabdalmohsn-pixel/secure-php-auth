<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Database
{
    /**
     * Creates a PDO connection with safe defaults:
     * exceptions on error, associative fetches and real (non-emulated) prepared statements.
     */
    public static function connect(?string $dsn = null, ?string $user = null, ?string $password = null): PDO
    {
        $pdo = new PDO(
            $dsn ?? Config::dsn(),
            $user ?? Config::dbUser(),
            $password ?? Config::dbPassword(),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return $pdo;
    }

    /**
     * Creates the tables in an SQLite database (used by the test suite).
     */
    public static function migrateSqlite(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS login_attempts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                identifier TEXT NOT NULL,
                attempted_at INTEGER NOT NULL
            )'
        );
    }
}
