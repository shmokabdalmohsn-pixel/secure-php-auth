<?php

declare(strict_types=1);

use App\Database;

abstract class TestCase
{
    protected PDO $pdo;

    /** Each test gets a fresh in-memory SQLite database, so tests never touch real data. */
    public function setUp(): void
    {
        $this->pdo = Database::connect('sqlite::memory:', null, null);
        Database::migrateSqlite($this->pdo);
    }

    protected function assertTrue(bool $condition, string $message = 'Expected true'): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    protected function assertFalse(bool $condition, string $message = 'Expected false'): void
    {
        $this->assertTrue(!$condition, $message);
    }

    protected function assertSame(mixed $expected, mixed $actual, string $message = ''): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException(
                ($message !== '' ? $message . ': ' : '') .
                'expected ' . var_export($expected, true) . ', got ' . var_export($actual, true)
            );
        }
    }

    protected function assertArrayHasKey(string $key, array $array): void
    {
        $this->assertTrue(array_key_exists($key, $array), "Expected key '{$key}' in " . json_encode($array));
    }
}
