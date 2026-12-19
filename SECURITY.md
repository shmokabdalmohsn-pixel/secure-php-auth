# Security

## HTTP Boundary

- Only `public/` is served; `src/`, `templates/`, `database/` and `tests/` are outside the web root.
- Security headers are sent on every response: `Content-Security-Policy` (`default-src 'self'`, no inline scripts), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: same-origin`.
- All state-changing actions (register, login, logout) are POST-only and follow Post-Redirect-Get.

## Authentication

- Passwords are hashed with `password_hash(PASSWORD_DEFAULT)` (bcrypt) and checked with `password_verify()`. Hashes are upgraded automatically with `password_needs_rehash()`.
- Password policy: 10 to 72 characters, with at least one letter and one number (bcrypt ignores bytes after 72).
- Login errors are generic ("Incorrect email or password"), and a dummy hash is verified for unknown emails so response time does not reveal which accounts exist.
- Brute-force protection: 5 failed attempts per `email + IP` within 15 minutes locks that pair out. Identifiers are stored as SHA-256 hashes.

## Sessions

- Cookie flags: `HttpOnly`, `SameSite=Strict`, `Secure` when served over HTTPS; `session.use_strict_mode` and `use_only_cookies` are enabled.
- `session_regenerate_id(true)` on login prevents session fixation.
- 30-minute idle timeout; logout clears the session data, the cookie and the server-side session.

## Input Validation and Output Encoding

- Every rule is enforced on the server (`src/Validator.php`); HTML attributes are only a usability aid.
- Emails are validated with `filter_var(FILTER_VALIDATE_EMAIL)` and stored lowercase.
- All SQL uses prepared statements with `PDO::ATTR_EMULATE_PREPARES = false`.
- Every dynamic value in a template goes through `View::e()` (`htmlspecialchars` with `ENT_QUOTES`, UTF-8).

## CSRF

- One 256-bit random token per session (`random_bytes(32)`), sent in a hidden field and compared with `hash_equals()`.

## Secrets

- Database credentials come from the environment variables `DB_DSN`, `DB_USER` and `DB_PASSWORD`. `.env` files are git-ignored; only `.env.example` is committed.

## Logging and Errors

- Database connection errors are written to the server log with `error_log()`; visitors see a generic message.
- Set `APP_ENV=production` to turn off `display_errors`.

## CI/CD

- GitHub Actions lints every PHP file and runs the test suite on PHP 8.1, 8.2 and 8.3. The workflow has read-only repository permissions and uses no secrets.

## Known Limitations

- No email verification or password-reset flow yet.
- Rate limiting is per email and IP; a distributed attack from many IPs needs an extra global limit or CAPTCHA.

## Reporting a Vulnerability

Please email **shmokabdalmohsn@gmail.com** rather than opening a public issue.
