# Codex Tasks — Health PWA

> **Before each task, post a short `Task Brief & Execution Plan` and wait for my thumbs-up if I respond.**

## 0. Initial repo scan
- [x] Read `composer.json`, `package.json`, `vite.config.*`, `tailwind.config.*`, `resources/js/app.*`, `routes/*`, `config/*`.
- [x] Confirm Laravel 12+, Inertia 2+, Vue 3.5+, Postgres connection.
- [x] Verify session-based auth (no Sanctum).

## 1. Add core packages
**Composer**
- [x] `composer require laravel-notification-channels/webpush`
- [x] `php artisan vendor:publish --provider="NotificationChannels\WebPush\WebPushServiceProvider" --tag="migrations"`
 - [x] `php artisan migrate`

**NPM**
- [x] `npm i -D vite-plugin-pwa workbox-window`
- [x] `npm i vue-chartjs chart.js dexie date-fns date-fns-tz`

## 1.a Code Quality Tooling
- [x] Ensure `laravel/pint` is available; add **.pint.json** (see `rules.md`).
- [x] `composer require --dev larastan/larastan:^3.0`
- [x] Add **phpstan.neon** with Larastan + Carbon includes.
- [x] Add composer scripts: `"lint": "pint -v"`, `"stan": "phpstan analyse --level=max --configuration=phpstan.neon --memory-limit=2G"`.
- [x] ESLint: add `brace-style: allman`, `no-nested-ternary`, `camelcase` rule.

## 2. PWA bootstrap
- [x] Configure Vite PWA plugin (manifest + autoUpdate).
- [x] Register SW in `resources/js/app.ts`.
- [x] Workbox runtime caching: app-shell `staleWhileRevalidate`, API GET `networkFirst` (~30‑day cache).

## 3. Web Push plumbing
- [x] Add `HasPushSubscriptions` trait to `User`; run migrations.
- [x] `/push/subscribe` endpoint to save subscription.
- [x] SW: handle `push` → `showNotification(...)`; `notificationclick` actions (`taken|snooze|skip`). No PII in payload.
- [ ] Request permission only after first reminder is created.

## 4. Scheduler + queues
- [x] Add cron: `* * * * * php artisan schedule:run >> /dev/null 2>&1`. (documented in production_steps.md; added `schedule:work` to dev script)
- [x] Create `ReminderDispatchJob` and `RemindersKernel` service for due scanning.

## 5. Database migrations (UTC)
- [x] Users: add `tz` (`Asia/Kolkata` default).
- [x] Labs: `lab_params`, `lab_panels`, `lab_panel_params`, `lab_runs`, `lab_values`.
- [x] Measurements: `measurements` (incl. photos ≤10MB).
- [x] Nutrition/Meds: `items`, `schedules`, `instances`, `logs`.
- [x] Workouts: `exercises`, `session_templates`, `session_template_items`, `plan_assignments`, `session_instances`, `set_logs`.
- [x] Diet: `meal_templates`, `meal_week_templates`, `meal_week_items`, `meal_instances`, `meal_logs`.

## 6. Seeders
- [ ] `exercises` (exhaustive; categories/equipment/unilateral/rest_s).
- [ ] `lab_params` (CBC/CMP/Lipids/A1c/TSH/25OHD/B12/etc.).
- [ ] Dev seeds for Plan A/B.

## 7. Feature: Labs
- [x] Runs list
- [x] Add run (panel required + create/search in-place)
- [ ] Run detail (values + flags + pdf)
- [ ] Trends (vue-chartjs)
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
