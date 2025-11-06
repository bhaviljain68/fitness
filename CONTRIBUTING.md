# Contributing & Codex Workflow

_Last updated: 2025-11-06 (IST)_

This project uses **Laravel 12+ (monolith) + Inertia 2 + Vue 3.5 + PostgreSQL**. Development is assisted by an IDE agent (“Codex”).

## Ground Rules
- **Before every task**, Codex must post a short **Task Brief & Execution Plan**:
  - **Summary** — What problem / feature?
  - **Files** — Which files will be touched/created?
  - **Plan** — Step-by-step approach + edge cases.
  - **Tests** — How we’ll verify (manual or automated).
  - **Risks & rollback** — What could break; how to revert.
  - **Checklist** — `composer lint`, `composer stan`, `npm run lint` are clean.
- No force-push to `main`; use feature branches: `feat/<scope>`, `chore/<scope>`, `fix/<scope>`.
- Conventional commits: `feat:`, `fix:`, `docs:`, `chore:`, `refactor:`, `test:`.

## Local Setup
```bash
cp .env.example .env
composer install
php artisan key:generate
npm i
npm run dev
php artisan migrate
```
Requirements: **PHP 8.2+**, **Node 20+**, **Postgres 14+**, **Redis** (queues), **OpenSSL**.

## Coding Standards (see `rules.md` for details)
- **PHP**: `declare(strict_types=1);` in all PHP. **No nested ternary**. **Allman braces** for classes/functions (control structures remain PSR‑12 due to tool limits).
- **JS/TS**: TypeScript in `resources/js`. **No nested ternary**. **Allman** via ESLint.
- **DB**: `snake_case` columns, plural `snake_case` tables, descriptive column names (avoid abbreviations). FKs: `<singular>_id`.

## Quality Gates (Larastan + Pint + ESLint)
- **Laravel Pint** with Allman config for classes/functions.
- **Larastan (PHPStan)** at **--level=max** using `phpstan.neon`.
- **ESLint** with `brace-style: "allman"`, `no-nested-ternary: "error"`, and `camelcase` (allow quoted props).
- Run after **each edit session**:
```bash
composer lint && composer stan
npm run lint
```

## Composer scripts (add to `composer.json`)
```json
{
  "scripts": {
    "lint": "pint -v",
    "stan": "phpstan analyse --level=max --configuration=phpstan.neon --memory-limit=2G"
  }
}
```

## Laravel Boost (optional, for AI-assisted dev)
If your IDE agent supports MCP, **Laravel Boost** gives Laravel-aware tools (routes/models/controllers introspection, docs search). After installing, Codex should prefer Boost tools and mention them in Task Briefs.
