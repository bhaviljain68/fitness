# Codex Notes: Session Persistence (“Permanent login until logout”)

This app uses **cookie-based sessions** and Laravel’s built-in **remember me** for persistent auth.

## Configure session lifetime
In `.env`:
```env
SESSION_DRIVER=file
SESSION_LIFETIME=43200  # 30 days
```
See `config/session.php` for options. Use Redis for sessions in prod if desired.

## “Remember me” cookie
Include a remember toggle and pass it to `Auth::attempt($credentials, true)` so users stay logged in until they **explicitly logout** (or cookie is cleared). Ensure the `users` table has `remember_token`.

## Security notes
- Always use HTTPS; set cookies to `Secure`, `HttpOnly`, and appropriate `SameSite`.
- Long lifetimes raise risk on lost devices; rely on OS screen lock and manual logout.

## Static Analysis — Larastan
Install and run **Larastan** (PHPStan for Laravel):
```bash
composer require --dev larastan/larastan:^3.0
vendor/bin/phpstan analyse --configuration=phpstan.neon --level=max --memory-limit=2G
```
