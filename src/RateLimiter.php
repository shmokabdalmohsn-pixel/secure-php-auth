<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Slows down brute-force attacks by limiting failed login attempts
 * per identifier (email + IP) inside a sliding time window.
 */
final class RateLimiter
{
    public function __construct(
        private PDO $pdo,
        private int $maxAttempts = 5,
        private int $windowSeconds = 900
    ) {
    }

    public function tooManyAttempts(string $identifier, ?int $now = null): bool
    {
        $now ??= time();
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE identifier = ? AND attempted_at > ?'
        );
        $stmt->execute([$this->key($identifier), $now - $this->windowSeconds]);

        return (int) $stmt->fetchColumn() >= $this->maxAttempts;
    }

    public function hit(string $identifier, ?int $now = null): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO login_attempts (identifier, attempted_at) VALUES (?, ?)'
        );
        $stmt->execute([$this->key($identifier), $now ?? time()]);
    }

    public function clear(string $identifier): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM login_attempts WHERE identifier = ?');
        $stmt->execute([$this->key($identifier)]);
    }

    /** Stores a hash, not the raw email/IP, to avoid keeping personal data in this table. */
    private function key(string $identifier): string
    {
        return hash('sha256', strtolower($identifier));
    }
}
