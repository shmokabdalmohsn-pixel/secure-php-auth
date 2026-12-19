<?php

declare(strict_types=1);

namespace App;

/**
 * Registration and login logic, kept free of HTTP details so it can be unit tested.
 */
final class AuthService
{
    /** Generic message so attackers cannot tell which emails are registered. */
    public const LOGIN_FAILED = 'Incorrect email or password.';
    public const LOCKED_OUT = 'Too many failed attempts. Please try again in 15 minutes.';

    private string $dummyHash;

    public function __construct(
        private UserRepository $users,
        private RateLimiter $limiter
    ) {
        // Used to keep response time similar whether or not the email exists.
        $this->dummyHash = password_hash('timing-safe-placeholder', PASSWORD_DEFAULT);
    }

    /**
     * @return array{ok:bool, errors:array<string,string>, user_id?:int}
     */
    public function register(string $fullName, string $email, string $password, string $confirm): array
    {
        $errors = Validator::registration($fullName, $email, $password, $confirm);
        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors];
        }

        if ($this->users->findByEmail($email) !== null) {
            return ['ok' => false, 'errors' => ['email' => 'An account with this email already exists.']];
        }

        $id = $this->users->create($fullName, $email, password_hash($password, PASSWORD_DEFAULT));

        return ['ok' => true, 'errors' => [], 'user_id' => $id];
    }

    /**
     * @return array{ok:bool, error?:string, user?:array{id:int, full_name:string, email:string}}
     */
    public function login(string $email, string $password, string $clientIp): array
    {
        $identifier = UserRepository::normalizeEmail($email) . '|' . $clientIp;

        if ($this->limiter->tooManyAttempts($identifier)) {
            return ['ok' => false, 'error' => self::LOCKED_OUT];
        }

        $user = $this->users->findByEmail($email);
        $hash = $user['password_hash'] ?? $this->dummyHash;
        $valid = password_verify($password, $hash) && $user !== null;

        if (!$valid) {
            $this->limiter->hit($identifier);
            return ['ok' => false, 'error' => self::LOGIN_FAILED];
        }

        $this->limiter->clear($identifier);

        // Upgrade the hash automatically if PHP's default algorithm or cost changes.
        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $this->users->updatePasswordHash($user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        return [
            'ok' => true,
            'user' => ['id' => $user['id'], 'full_name' => $user['full_name'], 'email' => $user['email']],
        ];
    }
}
