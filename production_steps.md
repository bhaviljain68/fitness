# Production Setup Checklist — Health PWA (Laravel 12 + Inertia + Vue + Postgres)

Use this as a pragmatic task list when taking the app live. Update it as infra changes.

## 1) Server Prereqs
- OS: Linux (Ubuntu 22.04+ recommended) or macOS/Linux container
- PHP: 8.2+ (8.4 recommended) with extensions: openssl, pdo_pgsql, mbstring, tokenizer, xml, ctype, json, fileinfo, curl, bcmath
- Composer: latest stable
- Node.js: 20+ (LTS) + npm 10+
- PostgreSQL: 14+; user/db created with UTF-8
- Redis (optional for queues; can start with database sync queue)

## 2) Clone + .env
- Clone repo into `/var/www/fitness` (or your deploy path)
- Copy `.env.example` to `.env`
- Set:
  - `APP_NAME="Health PWA"`
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `APP_URL=https://your-domain.example`
  - `SESSION_DOMAIN=your-domain.example`
  - `DB_CONNECTION=pgsql`
  - `DB_HOST=localhost`
  - `DB_PORT=5432`
  - `DB_DATABASE=fitness`
  - `DB_USERNAME=fitness`
  - `DB_PASSWORD=********`
  - `APP_TIMEZONE=UTC` (Laravel’s default is UTC; keep it)
  - `VAPID_PUBLIC_KEY=...`
  - `VAPID_PRIVATE_KEY=...`
  - `VAPID_SUBJECT=mailto:you@example.com`
  - `VITE_VAPID_PUBLIC_KEY=...` (same as `VAPID_PUBLIC_KEY`)

Notes:
- Generate an app key after installing composer (see step 4) if not set.
- Users have a `tz` column (IANA, default Asia/Kolkata). Storage stays UTC.

## 3) System Services (optional but recommended)
- Install and enable PHP-FPM
- Nginx/Apache configured to serve `public/` as web root
- Ensure HTTPS (TLS) via Let’s Encrypt or your CA

## 4) Install Dependencies
```bash
cd /var/www/fitness
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
npm ci
npm run build
```

## 5) Configure Scheduler
- Add a cron entry for the app user (e.g., `www-data`):
```
* * * * * php /var/www/fitness/artisan schedule:run >> /dev/null 2>&1
```

- Alternative (no cron): use the built-in long-running scheduler worker (Laravel 11/12):
```bash
php artisan schedule:work
```
Supervise with systemd or Supervisor similarly to a queue worker.

## 6) Queues (optional now; add when needed)
- Start with `sync` driver (default)
- For higher volume: install Redis; set `QUEUE_CONNECTION=redis` and supervise a worker:
```bash
php artisan queue:work --sleep=1 --tries=3 --max-time=3600
```
Use Supervisor/systemd to keep it running.

### Supervisor examples (Ubuntu)
Supervisor program for queue and scheduler workers:
```
[program:fitness-queue]
command=php /var/www/fitness/artisan queue:work --sleep=1 --tries=3 --max-time=3600
directory=/var/www/fitness
autostart=true
autorestart=true
stderr_logfile=/var/log/fitness-queue.err.log
stdout_logfile=/var/log/fitness-queue.out.log
user=www-data

[program:fitness-schedule]
command=php /var/www/fitness/artisan schedule:work
directory=/var/www/fitness
autostart=true
autorestart=true
stderr_logfile=/var/log/fitness-schedule.err.log
stdout_logfile=/var/log/fitness-schedule.out.log
user=www-data
```
Reload Supervisor after changes:
```bash
sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl restart all
```

### Horizon (Linux only, optional)
- Horizon is not reliable on Windows. On Linux you can enable it:
  - Install: `composer require laravel/horizon`
  - Publish config: `php artisan vendor:publish --provider="Laravel\Horizon\HorizonServiceProvider"`
  - Configure auth (protect /horizon) and queues in `config/horizon.php`
  - Run with Supervisor: `php artisan horizon`
  - In production, prefer Horizon over `queue:work` if you need metrics and nicer management.

## 7) Web Push (VAPID) — One-Time
- If you haven’t already, generate keys locally (Windows-friendly):
```bash
npx web-push generate-vapid-keys
```
- Put the values into `.env`:
```
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
VAPID_SUBJECT=mailto:you@example.com
VITE_VAPID_PUBLIC_KEY=...
```
- Rebuild assets when VITE_* envs change:
```bash
npm run build
```

## 8) PWA Assets + SW
- Ensure favicon(s) and icons in `public/` (e.g., `favicon.ico`, `favicon.svg`, `apple-touch-icon.png`)
- Build emits the production service worker (scope is `/build/`); verify:
  - Open the site → DevTools → Application → Service Workers → onRegistered scope is `https://your-domain/build/`

## 9) App Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 10) Web Server Config (Nginx sample)
```
server {
  listen 80;
  listen 443 ssl http2;
  server_name your-domain.example;

  root /var/www/fitness/public;
  index index.php;

  # SSL certs here...

  location / {
    try_files $uri $uri/ /index.php?$query_string;
  }

  location ~ \.(php)$ {
    include fastcgi_params;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_param PATH_INFO $fastcgi_path_info;
    fastcgi_read_timeout 60;
  }

  location ~* \.(?:css|js|jpg|jpeg|gif|png|svg|webp|ico)$ {
    add_header Cache-Control "public, max-age=31536000, immutable";
  }
}
```

## 11) First-Run Validation
- Visit the site over HTTPS
- Settings → Notifications → Enable → confirm success toast and DB row
- DevTools → Application → Service Workers → confirm registered SW (`/build/` scope)
- Click “Test Notification” → confirm OS notification with actions

## 12) Troubleshooting
- CSRF 419 on `/push/subscribe`:
  - In this build, routes are auth-protected and CSRF-exempt to unblock JSON fetch in certain environments. If you re-enable CSRF, ensure the client sends a consistent token via meta tag and that session cookie domain matches.
- SW duplicates in DevTools:
  - Clean via Chrome settings: `chrome://settings/content/all` → search domain → Clear storage. Multiple SWs across different scopes are harmless.
- OpenSSL EC key generation issues (Windows):
  - Use `npx web-push generate-vapid-keys` locally; copy to server `.env`.
- Dev vs Prod SW behavior:
  - Dev: a minimal `public/sw-dev.js` is registered on same-origin to enable push while using Herd.
  - Prod: VitePWA injectManifest SW under `/build/` is used.

## 14) Windows Notes (Dev/Local)
- No system cron: run `php artisan schedule:work` in a terminal (added to `composer dev` script).
- Horizon: not supported on Windows; stick with `queue:work` locally.

## 13) Backups & Monitoring
- Back up Postgres regularly (pg_dump + retention policy)
- Log rotation for web server and Laravel logs
- Optional: uptime and certificate expiry monitors
