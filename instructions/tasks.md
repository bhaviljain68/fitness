# Codex Tasks — Health PWA

> **Before each task, post a short `Task Brief & Execution Plan` and wait for my thumbs-up if I respond.**

## 0. Initial repo scan
- [ ] Read `composer.json`, `package.json`, `vite.config.*`, `tailwind.config.*`, `resources/js/app.*`, `routes/*`, `config/*`.
- [ ] Confirm Laravel 12+, Inertia 2+, Vue 3.5+, Postgres connection.
- [ ] Verify session-based auth (no Sanctum).

## 1. Add core packages
**Composer**
- [ ] `composer require laravel-notification-channels/webpush`
- [ ] `composer require laravel/horizon`
- [ ] `php artisan vendor:publish --provider="NotificationChannels\WebPush\WebPushServiceProvider" --tag="migrations"`
- [ ] `php artisan migrate`

**NPM**
- [ ] `npm i -D vite-plugin-pwa workbox-window`
- [ ] `npm i vue-chartjs chart.js dexie date-fns date-fns-tz`

## 1.a Code Quality Tooling
- [ ] Ensure `laravel/pint` is available; add **.pint.json** (see `rules.md`).
- [ ] `composer require --dev larastan/larastan:^3.0`
- [ ] Add **phpstan.neon** with Larastan + Carbon includes.
- [ ] Add composer scripts: `"lint": "pint -v"`, `"stan": "phpstan analyse --level=max --configuration=phpstan.neon --memory-limit=2G"`.
- [ ] ESLint: add `brace-style: allman`, `no-nested-ternary`, `camelcase` rule.

## 2. PWA bootstrap
- [ ] Configure Vite PWA plugin (manifest + autoUpdate).
- [ ] Register SW in `resources/js/app.ts`.
- [ ] Workbox runtime caching: app-shell `staleWhileRevalidate`, API GET `networkFirst` (~30‑day cache).

## 3. Web Push plumbing
- [ ] Add `HasPushSubscriptions` trait to `User`; run migrations.
- [ ] `/push/subscribe` endpoint to save subscription.
- [ ] SW: handle `push` → `showNotification(...)`; `notificationclick` actions (`taken|snooze|skip`). No PII in payload.
- [ ] Request permission only after first reminder is created.

## 4. Scheduler + queues
- [ ] Add cron: `* * * * * php artisan schedule:run >> /dev/null 2>&1`.
- [ ] Install & configure Horizon; protect `/horizon` with auth.
- [ ] Create `ReminderDispatchJob` and `RemindersKernel` service for due scanning.

## 5. Database migrations (UTC)
- [ ] Users: add `tz` (`Asia/Kolkata` default).
- [ ] Labs: `lab_params`, `lab_panels`, `lab_panel_params`, `lab_runs`, `lab_values`.
- [ ] Measurements: `measurements` (incl. photos ≤10MB).
- [ ] Nutrition/Meds: `items`, `schedules`, `instances`, `logs`.
- [ ] Workouts: `exercises`, `session_templates`, `session_template_items`, `plan_assignments`, `session_instances`, `set_logs`.
- [ ] Diet: `meal_templates`, `meal_week_templates`, `meal_week_items`, `meal_instances`, `meal_logs`.

## 6. Seeders
- [ ] `exercises` (exhaustive; categories/equipment/unilateral/rest_s).
- [ ] `lab_params` (CBC/CMP/Lipids/A1c/TSH/25OHD/B12/etc.).
- [ ] Dev seeds for Plan A/B.

## 7. Feature: Labs
- [ ] Runs list, Run detail (values + flags + pdf), Add run, Trends (vue-chartjs).
- [ ] Tests: CRUD, flagging, chart API.

## 8. Feature: Measurements
- [ ] Quick add + full form; photo upload with size cap.
- [ ] Charts: weight & waist sparks.
- [ ] Tests.

## 9. Feature: Nutrition/Meds + reminders
- [ ] Item list (adherence %, streaks), item create/edit.
- [ ] Rolling `instances` (28‑day horizon), status transitions.
- [ ] Push: snooze 10/20/30; one nudge → skip.
- [ ] Tests: schedule math; transitions.

## 10. Feature: Workout plan builder
- [ ] Template CRUD, pick exercises, sets/reps/weight/rest, DOW assignment.
- [ ] Rolling `session_instances` generation.
- [ ] Tests.

## 11. Feature: Session runner
- [ ] Single active card; Start → Finish/Partial → auto rest; quick weight chips; undo; skip; “Update template default?” prompt.
- [ ] Session summary (volume, time).
- [ ] Tests.

## 12. Feature: Diet plan
- [ ] 7‑day template; day view with Success/Skip/Cheat.
- [ ] Rolling `meal_instances`; future‑only edits.
- [ ] Optional reminders reuse the same pipeline.
- [ ] Tests.

## 13. Export / Import
- [ ] Per‑module JSON export/import; all‑data export.
- [ ] Import rule: append new; replace on timestamp collision if changed.
- [ ] Tests.

## 14. Local‑first (Dexie)
- [ ] IndexedDB schema; queue writes offline; “Sync pending” banner.
- [ ] Tests (offline → online).

## Deliverable for each task
- Short **Task Brief & Execution Plan** → approval (if I reply).  
- Commits with clear messages, updated docs/tests.  
- Demo GIF or screenshots where UI is affected.
