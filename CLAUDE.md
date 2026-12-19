# CLAUDE.md

Guidance for AI coding assistants working in this repository. Read [ARCHITECTURE.md](ARCHITECTURE.md) and [SECURITY.md](SECURITY.md) first; they are the source of truth.

## Rules

- **Security first:** never weaken a control listed in SECURITY.md. All SQL uses prepared statements, all template output goes through `View::e()`, and every POST is checked with `Csrf::isValid()`.
- **No secrets in code:** configuration comes only from environment variables via `App\Config`.
- **No dependencies:** do not add Composer packages or a framework without discussing it first.
- **Tests:** every behaviour change needs a test in `tests/`. Run `php tests/run.php` before committing; it must pass.
- **Commits:** use Conventional Commits (`feat:`, `fix:`, `docs:`, `test:`, `chore:`), one logical change per commit.
- **Docs:** if you change a flow, a table or a security control, update ARCHITECTURE.md or SECURITY.md in the same commit.

## Commands

```bash
php tests/run.php                      # run tests
php -S localhost:8000 -t public        # run the app
find . -name '*.php' -exec php -l {} \;   # lint
```
