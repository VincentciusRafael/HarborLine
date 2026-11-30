# Harborline

Centralized web app for university students: opportunities (scholarships, competitions, campus events), linked study resources, and peer discovery — in one place instead of scattered WhatsApp groups, social media, cloud storage, and campus portals.

Built by **Tim Dukun Debug** for the Case 1 ("Smarter Campus and Learning") competition. Full product spec: `docs/overview (5).md`. Technical/architecture standard (wins on conflict): `docs/project_standard (4).md`. Build plan and phase tracker: `docs/plan.md`. Ambiguous calls and their reasoning: `docs/DECISIONS.md`.

## Stack

Laravel 13 (PHP ^8.3) · Blade + Tailwind via Vite · MySQL/MariaDB · `spatie/laravel-permission`, `spatie/laravel-medialibrary`, `spatie/laravel-activitylog` · SweetAlert2 · Queue via `database` driver, cron-driven (`QUEUE_RUNNER=scheduler`) — no Redis, no daemon process. Target deploy: shared hosting (Niagahoster/cPanel).

## Requirements

- PHP 8.3+, Composer 2
- Node 20+ (pinned in `.nvmrc`; some devDependencies warn above this but are non-blocking)
- MySQL or MariaDB (`utf8mb4_unicode_ci`). SQLite is for quick local smoke-testing only — never use it for the real app, tests run against MySQL.

## Setup

> **OS verification status: macOS verified 2026-11-30 (PHP 8.4, MySQL 8, Node 20). Windows and VPS steps below are still unverified.**

1. Clone the repo, then:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Edit `.env`: set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` for your local MySQL/MariaDB, and `SUPERADMIN_EMAIL`/`SUPERADMIN_PASSWORD` for the seeded first account (must be changed on first login — `must_change_password` flag).
3. Create the database (`harborline` or whatever you set `DB_DATABASE` to), then:
   ```bash
   php artisan migrate --seed
   ```
4. Frontend assets:
   ```bash
   npm install
   npm run build    # production build, outputs to public/build
   npm run dev       # or: local dev server with hot reload
   ```
5. Serve the app:
   ```bash
   php artisan serve
   ```

### Windows

Not yet verified.

### macOS

Verified 2026-11-30 (PHP 8.4 via Herd, MySQL running locally, Node 20). Steps in "Setup" above work as written.

Demo/pilot content (local only, never production): `php artisan db:seed --class=DemoContentSeeder` — creates 1 moderator, 2 organizers, 8 members, ~30 opportunities covering all spec situations, and 11 shared resources. Idempotent; requires base seed first.

### VPS (Ubuntu LTS, root access)

Not yet verified. See `docs/project_standard (4).md` §10.2 for the Nginx/PHP-FPM/Supervisor-based target when this project ever moves off shared hosting.

## Running tests

```bash
composer test              # runs php artisan config:clear, then the full suite
php artisan i18n:check     # must be clean — every text string needs an id/en translation
npm run build               # must succeed and produce non-empty public/build
```

Tests run against the same MySQL engine as production (not SQLite in-memory) — see `docs/project_standard (4).md` §8. Run the suite sequentially with `vendor/bin/phpunit`: `composer test` (`php artisan test`) fans out to parallel workers that share one `harborline_test` database and drop each other's tables mid-run — see `docs/DECISIONS.md` Phase 4.

## Deployment (shared hosting default)

Full checklist: `docs/project_standard (4).md` §10.1. Minimum steps:

1. Upload code (Git deploy, FTP, or zip) excluding `node_modules`, `.env`.
2. `composer install --no-dev --optimize-autoloader`
3. Copy `.env.example` → `.env` on the server, fill real values, `php artisan key:generate --force`
4. `php artisan migrate --force`
5. `php artisan storage:link`
6. Build assets **locally** (`npm run build`) and upload `public/build` — the shared host has no Node.
7. Cron entry: `* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1` (drives the queue via `QUEUE_RUNNER=scheduler`, and the daily archive job for expired opportunities).

Backups are not automated in-app on shared hosting — use cPanel's manual backup tools; confirm what your hosting package actually provides before assuming otherwise.

## Project conventions

- No feature ships without automated tests for its documented P/N/E (positive/negative/edge) cases — see `docs/overview (5).md` §8 and §12.
- No raw text in views/controllers/JS — everything through `__()` / `t()` with both `id` and `en` entries.
- No native `confirm()`/`alert()`/`prompt()` — all dialogs through `resources/js/lib/dialog.js` (SweetAlert2), and destructive actions are also guarded server-side.
- No `env()` outside `config/` — read config through `config('platform.*')` / helpers in `app/Support/helpers.php`.
- Full conventions: `docs/project_standard (4).md` §8–§9 (code conventions and anti-"AI slop" checklist).

## Out of scope for this project (do not build)

Facility booking, AI/ML recommendations or chatbots (the LLM settings page stays as unused platform capability), public self-registration, in-app real-time chat, native mobile apps, payments/billing/donation, study-material file uploads (links/notes only — the only upload is the profile photo), automatic scraping of WhatsApp/social media. Full list: `docs/overview (5).md` §3 and `docs/plan.md`.

## License

Internal competition project — not yet licensed for external reuse.

## AI assistance disclosure (STACK 2026 compliance)

Built with material AI assistance from OpenCode (Muse Spark 1.3 Contributor model) for code scaffolding, test generation, and documentation drafting. All architecture decisions, product behavior, and code were reviewed, tested (167 automated tests), and corrected by the team — Tim Dukun Debug remains fully responsible for understanding, testing, and correcting this work. No AI-generated content is presented as user research or test evidence; all demo data is explicitly synthetic and fictional (`database/seeders/DemoContentSeeder.php`).
