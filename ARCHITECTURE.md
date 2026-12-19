# Architecture

## Purpose

A small, dependency-free authentication module that shows how to build login and registration in PHP correctly, and that can be reused as a starting point for other PHP/MySQL projects.

## Primary Use Cases

1. A visitor creates an account (name, email, password).
2. A registered user logs in and reaches a protected dashboard.
3. A logged-in user logs out, which ends the session completely.

## Runtime Environment

- PHP 8.1+ with `pdo_mysql` (production) or `pdo_sqlite` (tests)
- Apache (XAMPP) or PHP's built-in server, with `public/` as the web root
- MySQL / MariaDB 10+

## Components

| Layer | Files | Responsibility |
|---|---|---|
| Front controller | `public/index.php` | Routing (`?page=`), CSRF check, calls services, renders views |
| Services | `src/AuthService.php`, `src/Validator.php` | Business rules, independent of HTTP |
| Data access | `src/UserRepository.php`, `src/RateLimiter.php`, `src/Database.php` | All SQL, prepared statements only |
| HTTP helpers | `src/Session.php`, `src/Csrf.php`, `src/View.php` | Session hardening, tokens, escaping, security headers |
| Views | `templates/*.php` | HTML output, always escaped |

## Data Flow: Login

```
Browser ──POST email, password, csrf_token──▶ public/index.php
   │                                             │ 1. Csrf::isValid()       (reject → 303 + message)
   │                                             │ 2. AuthService::login()
   │                                             │      ├─ RateLimiter::tooManyAttempts()
   │                                             │      ├─ UserRepository::findByEmail()   (prepared statement)
   │                                             │      └─ password_verify()
   │                                             │ 3. Session::login() → session_regenerate_id()
   ◀──────────── 303 Redirect to dashboard ──────┘
```

## Data Model

- `users(id, full_name, email UNIQUE, password_hash, created_at)`
- `login_attempts(id, identifier CHAR(64), attempted_at)`: identifier is `sha256(email|ip)`

## Design Decisions

- **No framework, no Composer packages:** runs on any XAMPP install and keeps every security control visible in the code.
- **Services take a `PDO` instance:** the tests inject an in-memory SQLite database.
- **POST-Redirect-GET:** every successful form post redirects with `303`, so refreshing never re-submits a form.
