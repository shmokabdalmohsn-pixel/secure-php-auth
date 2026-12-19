<?php

declare(strict_types=1);

namespace App;

/**
 * Reads configuration from environment variables so no secret is ever
 * hard-coded or committed. Falls back to safe local-development defaults.
 */
final class Config
{
    public static function get(string $key, string $default = ''): string
    {
        $value = getenv($key);
        return ($value === false || $value === '') ? $default : $value;
    }

    public static function dsn(): string
    {
        return self::get('DB_DSN', 'mysql:host=127.0.0.1;dbname=secure_auth;charset=utf8mb4');
    }

    public static function dbUser(): string
    {
        return self::get('DB_USER', 'root');
    }

    public static function dbPassword(): string
    {
        return self::get('DB_PASSWORD', '');
    }

    public static function isProduction(): bool
    {
        return self::get('APP_ENV', 'local') === 'production';
    }
}
