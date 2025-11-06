# Codex Plan — Health PWA (Laravel + Inertia + Vue + Postgres)

_Last updated: 2025-11-06 (IST)_

## Scope & Goal
Build a personal **installable PWA** to track labs, body measurements, nutrition/supplement reminders, workouts (plan + logging), and a weekly diet template. Stack is a **single Laravel 12+ monolith** with **Inertia 2+ / Vue 3.5+** and **PostgreSQL**. Auth is **Laravel session cookies only** (no Sanctum).

## Architecture
- **Monolith:** Laravel 12, Inertia 2, Vue 3.5, Vite.
- **PWA:** `vite-plugin-pwa` + Workbox; offline shell + GET API caching.
- **Push reminders:** `laravel-notification-channels/webpush` (VAPID) + Service Worker Notifications.
- **Queues / Scheduler:** Laravel Scheduler + Redis queues with Horizon.
- **Charts:** `vue-chartjs` + Chart.js.
- **Local-first:** IndexedDB (Dexie) for pending logs + a “Sync pending” banner.
- **Time:** Store all instants in **UTC** (`timestamptz`) and keep user **IANA tz** for compute/render.

## Modules
- **Labs:** Panels, runs (PDF), parameter values with age-aware ref-ranges, trends.
- **Measurements:** Full body tape list + photos; trend sparks.
- **Nutrition / Meds / Supplements:** Items → schedules (daily / every_n_days / weekdays) → instances (UTC) → logs; adherence %, streaks, one nudge then skip.
- **Workout Plans & Session Runner:** Templates with sets/reps/weight/rest; DOW assignments; runner with **Start → Finish/Partial → auto-rest** and “update template default?” prompt on weight change.
- **Diet Plan:** Weekly template → daily instances; Success/Skip/Cheat logging; optional reminders reusing pipeline.

## Reminders pipeline
1) Create schedule in user tz → compute first **UTC** instant → `instance(status=pending)`  
2) Scheduler finds due instances every minute → push job → SW `showNotification()`  
3) Actions: `taken|snooze(10/20/30)|skip` → one nudge then auto-skip.

## Data model (high level)
- **Users**: `tz` (default `Asia/Kolkata`); **push_subscriptions** table from WebPush pkg.
- **Labs**: `lab_params`, `lab_panels`, `lab_panel_params`, `lab_runs`, `lab_values`
- **Measurements**: `measurements` (weight/waists/neck/chest/hips/shoulders/bicep/forearm/wrist/thigh/calf/photo)
- **Nutrition/Meds**: `items`, `schedules`, `instances`, `logs`
- **Workouts**: `exercises`, `session_templates`, `session_template_items`, `plan_assignments`, `session_instances`, `set_logs`
- **Diet**: `meal_templates`, `meal_week_templates`, `meal_week_items`, `meal_instances`, `meal_logs`

## Packages
**Composer**: `laravel-notification-channels/webpush`, `laravel/horizon`  
**NPM**: `vite-plugin-pwa`, `workbox-window`, `vue-chartjs`, `chart.js`, `dexie`, `date-fns`, `date-fns-tz`

## Code Quality & Tooling (Larastan)
- **Pint**: enforce Allman braces for classes/functions via `.pint.json`.
- **Larastan (PHPStan)**: `composer require --dev larastan/larastan:^3.0`; run `vendor/bin/phpstan analyse --configuration=phpstan.neon --level=max`.
- **ESLint/TS**: `brace-style: allman`, `no-nested-ternary`, TS strict.
- **Agent policy**: Codex must run `composer lint && composer stan && npm run lint` after each edit session and fix issues.

## Branching & DoD
- Conventional commits; feature branches `feat/<scope>`.
- DoD: tests green, E2E happy path works, PWA installable, push reminders close-app, JSON export/import works.
