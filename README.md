# 🔐 Secure PHP Auth

![CI](https://github.com/shmokabdalmohsn-pixel/secure-php-auth/actions/workflows/ci.yml/badge.svg)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

A user registration and login system in **plain PHP and MySQL**, built with security as the first requirement. It runs on a standard XAMPP setup, has **no external dependencies**, and every security rule is covered by an automated test.

> Built to practice the secure-coding topics from my Web Development diploma: SQL injection, XSS, CSRF, password storage, brute-force protection and session security.

| Server-side validation | Protected dashboard |
|---|---|
| ![Registration with validation errors](docs/register-validation.png) | ![Dashboard after login](docs/dashboard.png) |

## ✨ Features

- Registration with server-side validation (name, email, password strength, confirmation)
- Login, dashboard (protected page) and logout
- Flash messages and friendly, non-revealing error messages

## 🛡️ Security Controls

| Threat | Defence | Where |
|---|---|---|
| SQL injection | Prepared statements only (PDO, emulation off) | `src/UserRepository.php` |
| Password theft | `password_hash()` / `password_verify()`, automatic rehash | `src/AuthService.php` |
| Brute force | 5 failed attempts per email + IP → 15-minute lockout | `src/RateLimiter.php` |
| User enumeration | Same error message and similar timing for unknown emails | `src/AuthService.php` |
| XSS | Every output escaped with `htmlspecialchars()` + strict Content-Security-Policy | `src/View.php` |
| CSRF | Per-session token checked with `hash_equals()` on every POST (logout included) | `src/Csrf.php` |
| Session hijacking / fixation | `HttpOnly`, `SameSite=Strict`, `Secure` on HTTPS, ID regenerated on login, 30-min idle timeout | `src/Session.php` |
| Clickjacking | `X-Frame-Options: DENY`, `frame-ancestors 'none'` | `src/View.php` |
| Secret leaks | DB credentials from environment variables, `.env` git-ignored | `src/Config.php` |

Full details: [SECURITY.md](SECURITY.md) · Design: [ARCHITECTURE.md](ARCHITECTURE.md)

## 🚀 Quick Start (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Import the schema in phpMyAdmin, or run:
   ```bash
   mysql -u root < database/schema.sql
   ```
3. Run the built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open <http://localhost:8000> and create an account.

To use other database credentials, set environment variables (see `.env.example`):

```bash
DB_DSN="mysql:host=127.0.0.1;dbname=secure_auth;charset=utf8mb4" DB_USER=app DB_PASSWORD=secret php -S localhost:8000 -t public
```

## 🧪 Tests

```bash
php tests/run.php
```

19 tests run against an in-memory SQLite database. They cover validation, hashed password storage, login success and failure, lockout, user enumeration, SQL-injection attempts, CSRF and output escaping. GitHub Actions runs them on every push, on PHP 8.1 to 8.3.

## 🛠️ Tech Stack

- **Back end:** PHP 8.1+ (PDO, strict types)
- **Database:** MySQL / MariaDB (SQLite for tests)
- **Front end:** HTML5, CSS3
- **CI:** GitHub Actions

## 📁 Project Structure

```
public/      Web root: front controller (index.php) and CSS
src/         Application classes (auth, validation, sessions, CSRF, rate limiting)
templates/   HTML views (all output escaped)
database/    MySQL schema
tests/       Test runner and test cases
```

## 📄 License

[MIT](LICENSE) © 2026 Shumukh Alrashidi
