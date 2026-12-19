<?php

declare(strict_types=1);

namespace App;

/**
 * Server-side validation for the registration form.
 * Client-side checks can be bypassed, so every rule is enforced here.
 */
final class Validator
{
    public const MIN_PASSWORD_LENGTH = 10;

    /**
     * @return array<string, string> field => error message (empty when valid)
     */
    public static function registration(string $fullName, string $email, string $password, string $confirm): array
    {
        $errors = [];

        $fullName = trim($fullName);
        $nameLength = mb_strlen($fullName);
        if ($nameLength < 2 || $nameLength > 100) {
            $errors['full_name'] = 'Name must be between 2 and 100 characters.';
        }

        if (filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        $passwordError = self::password($password);
        if ($passwordError !== null) {
            $errors['password'] = $passwordError;
        }

        if (!hash_equals($password, $confirm)) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return $errors;
    }

    public static function password(string $password): ?string
    {
        if (strlen($password) < self::MIN_PASSWORD_LENGTH) {
            return 'Password must be at least ' . self::MIN_PASSWORD_LENGTH . ' characters.';
        }
        if (strlen($password) > 72) {
            // bcrypt only uses the first 72 bytes.
            return 'Password must be at most 72 characters.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return 'Password must contain at least one letter and one number.';
        }
        return null;
    }
}
