<?php

declare(strict_types=1);

namespace App;

/**
 * Synchronizer-token CSRF protection: one random token per session,
 * compared in constant time on every state-changing request.
 */
final class Csrf
{
    private const KEY = '_csrf_token';

    /** @param array<string, mixed> $session */
    public static function token(array &$session): string
    {
        if (empty($session[self::KEY]) || !is_string($session[self::KEY])) {
            $session[self::KEY] = bin2hex(random_bytes(32));
        }
        return $session[self::KEY];
    }

    /** @param array<string, mixed> $session */
    public static function isValid(array $session, mixed $submitted): bool
    {
        return isset($session[self::KEY])
            && is_string($session[self::KEY])
            && is_string($submitted)
            && hash_equals($session[self::KEY], $submitted);
    }
}
