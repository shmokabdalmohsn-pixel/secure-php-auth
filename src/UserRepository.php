<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * All SQL lives here and uses prepared statements only,
 * so user input never becomes part of a query string.
 */
final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array{id:int, full_name:string, email:string, password_hash:string}|null */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, full_name, email, password_hash FROM users WHERE email = ?'
        );
        $stmt->execute([self::normalizeEmail($email)]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }
        $row['id'] = (int) $row['id'];
        return $row;
    }

    public function create(string $fullName, string $email, string $passwordHash): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([trim($fullName), self::normalizeEmail($email), $passwordHash]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePasswordHash(int $userId, string $passwordHash): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$passwordHash, $userId]);
    }

    public static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }
}
