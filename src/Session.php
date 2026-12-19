<?php

declare(strict_types=1);

namespace App;

/**
 * Hardened session handling: secure cookie flags, ID regeneration on login,
 * idle timeout and full destruction on logout.
 */
final class Session
{
    private const IDLE_TIMEOUT = 1800; // 30 minutes

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_name('SECURE_AUTH_SID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $https,
            'httponly' => true,     // JavaScript cannot read the cookie (limits XSS impact)
            'samesite' => 'Strict', // cookie is not sent on cross-site requests (CSRF defence in depth)
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_start();

        $last = $_SESSION['_last_activity'] ?? null;
        if (is_int($last) && time() - $last > self::IDLE_TIMEOUT) {
            self::destroy();
            session_start();
        }
        $_SESSION['_last_activity'] = time();
    }

    /** @param array{id:int, full_name:string, email:string} $user */
    public static function login(array $user): void
    {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['user'] = $user;
    }

    /** @return array{id:int, full_name:string, email:string}|null */
    public static function user(): ?array
    {
        $user = $_SESSION['user'] ?? null;
        return is_array($user) ? $user : null;
    }

    public static function flash(string $message): void
    {
        $_SESSION['_flash'] = $message;
    }

    public static function takeFlash(): ?string
    {
        $message = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return is_string($message) ? $message : null;
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }
        session_destroy();
    }
}
