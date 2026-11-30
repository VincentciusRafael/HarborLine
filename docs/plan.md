# Harborline — Build Plan

Source docs: `docs/overview (5).md` (product spec) + `docs/project_standard (4).md` (Aliria Tech standard, wins on conflict). Project: `single` type, `free` monetization, `shared_hosting` target. Current repo: fresh Laravel 13 skeleton (default `users` migration + `User` model only, no git repo yet).

## Fixed decisions (do not re-litigate)
- Stack: Laravel 13 / PHP 8.3, Blade + Tailwind via Vite, MySQL (`utf8mb4_unicode_ci`), Breeze for scaffolding only (full restyle), `spatie/laravel-permission` (single `web` guard), `spatie/laravel-medialibrary` (disk `public`), `spatie/laravel-activitylog`.
- No tenants, no `BelongsToTenant`, no impersonation, no slugs — panel at `/panel`. No billing/plans/donation.
- Queue: `database` driver, `QUEUE_RUNNER=scheduler` via cron `schedule:run`.
- Roles: `superadmin`, `member`, `organizer`, `moderator`. No self-registration, no `/register`. Accounts via invite + CSV import only.
- All text via `__()`/`t()` in `lang/id` + `lang/en`. Times stored UTC, shown `Asia/Jakarta` default via one helper. No `env()` outside config, no inline validation, no `confirm()/alert()/prompt()` (SweetAlert2 via `resources/js/lib/dialog.js` only).
- Open questions to log in `docs/DECISIONS.md`, not guess: campus email domain restriction, majors master-list vs free text, first org/moderators for pilot, `SUPPORT_EMAIL` / `LEGAL_ENTITY_NAME`.

## Phase 0 — Setup
- [x] Init git repo, `.gitattributes` (`* text=auto eol=lf`), `.nvmrc`.
- [x] `config/platform.php` for app_version/legal/contact config (no raw `env()` in views/controllers).
- [x] Update `.env.example`: `DB_CONNECTION=mysql`, `QUEUE_RUNNER=scheduler`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `DEFAULT_DISPLAY_TIMEZONE=Asia/Jakarta`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD`, `DEMO_*` not needed (single project), `SUPPORT_EMAIL`, `LEGAL_ENTITY_NAME`.
- [x] `resources/css/tokens.css` — design tokens, navy/maroon brand, Plus Jakarta Sans heading font, no dark mode.
- [x] Layouts: `layouts/landing.blade.php`, `layouts/auth.blade.php`, `layouts/panel.blade.php` — separate CSS/JS per surface (Section 11.7), sidebar in panel layout rendered by permission.
- [x] Rewrite `README.md` (replace Laravel default) with setup, `.env` vars, run/build/deploy steps for Windows/macOS/VPS (mark "not verified" per standard Section 10.4).
- [x] Create `docs/DECISIONS.md`, seed it with the open questions above.
- [x] Install: `spatie/laravel-permission`, `spatie/laravel-medialibrary`, `spatie/laravel-activitylog`, SweetAlert2 (via npm, bundled through Vite).

## Phase 1 — Foundation (accounts, auth, i18n, profile)
Maps to spec §8.1–8.2, standard §2/§6/§7/§12/§14.

- [x] `RolesAndPermissionsSeeder`: roles `superadmin, member, organizer, moderator`; permissions `opportunities.view, opportunities.manage, opportunities.moderate, resources.suggest, resources.moderate, peers.view`.
- [x] `SuperadminSeeder`: idempotent (`firstOrCreate` by email), reads `SUPERADMIN_EMAIL/PASSWORD`, sets `must_change_password = true`.
- [x] Migrations: extend `users` (`major`, `year_of_study` 1-4, `program_track` enum-as-string, `peer_visible` default false, `contact_method`, `contact_consent` default false, `locale`, `timezone`, `terms_accepted_at`, `terms_version`, `must_change_password`, soft deletes); `interests`, `interest_user`.
- [x] Auth flows (Breeze structure, fully restyled): invitation accept (`/invitation/{token}` → set password ≥8 chars, terms checkbox), login, logout, throttle (5/window), forgot/reset password. No `/register` route (404).
- [x] Superadmin: invite single user (queued email), CSV bulk import (name, campus email, major, year, program_track) with per-row result report, resend invitation invalidates old token.
- [x] i18n: `lang/id`, `lang/en` scaffolding; timezone helper (UTC storage, zone display with WIB/WITA/WIT abbreviation); locale resolution order (query/cookie/header, invalid → ignored). JS-side `t()` helper not built yet — no JS code has needed a translated string so far; add it in Phase 2+ when one does.
- [x] Footer (Aliria credit, version from config, Terms/Privacy/SLA links), legal pages, floating guide button (default on).
- [x] Profile page: major/year/program_track/interests (max 10, de-duped, case-insensitive major match), peer visibility + contact consent toggle.
- [x] Tests for every P/N/E in spec §8.1 and §8.2, named with their IDs (e.g. `accounts N2`, `profile E2`).

## Phase 2 — Core feed (semifinal target)
Maps to spec §8.3–8.5, §7 (scorer).

- [x] Migrations: `opportunities`, `opportunity_majors`, `opportunity_interests`, `resources`, `opportunity_resource`, `saved_opportunities`. Indexes: `opportunities(status, deadline_at)`, `opportunities(category)`, `saved_opportunities(user_id)`, `users(email)`.
- [x] `OpportunityScorer` pure class (no I/O, `now` injected): major match +4/+3, interests +2 each capped at 3, category +2, deadline urgency +3/+1, hidden if expired unless "show expired". Tie-break: earlier `deadline_at`, then newer `created_at`.
- [x] Feed page: filters (category, major, interest, deadline range — AND across types, OR within type), keyword search (safe helper, not raw `LIKE`), pagination (default 12, clamp pageSize ≤50, invalid page → 1), sort by relevance (if profile) or deadline.
- [x] Opportunity detail page: info + linked resources, external links `rel="noopener noreferrer"`, `source_url` http/https only, sanitized description (plain text or safe Markdown).
- [x] Save/unsave (idempotent, one row per pair), saved list sorted by nearest deadline.
- [x] Empty/loading/error states per spec (no-results vs no-data-yet distinction, "Ended"/"No longer available" labels).
- [x] Tests for all P/N/E in §8.3–8.5 (113 tests total, all passing) + unit tests for scorer, date helper, search helper. Browser flows 1 and 3 (Dusk/Playwright) **not set up** — only HTTP-level feature tests exist so far; add real browser tests before calling Phase 2 fully done per the standard's testing requirements (§12).

## Phase 3 — Collaboration and content
Maps to spec §8.6–8.8.

- [x] Peer discovery: opt-in matching by major/interest, sorted by shared-interest count then major, capped ~20 + paginated, contact shown only with consent, excludes self/soft-deleted/deactivated.
- [x] Organizer posting: create (status `pending`), edit own only (Policy), editing title/deadline/source_url on published → back to `pending`, near-duplicate detection (same organizer+title+deadline).
- [x] Moderation: approve/reject (reason required), idempotent approve, status-precondition guard against concurrent approve/reject race, daily archive job (status still computed at query time).
- [x] Suggested resources: member suggests link/note → `pending` → moderator approves; duplicate URL per opportunity rejected; shared-resource removal hides from all linked opportunities, keeps history.
- [x] Guide topics (id/en): `jelajah-peluang`, `profil-minat`, `teman-belajar`, `usul-materi`, `posting-peluang`, `moderasi-peluang`, `impor-pengguna`, `memulai`, `akun-keamanan`, `pengguna`, `bantuan` — all role-gated via `config/guides.php`. `audit-log`, `maintenance`, `ekspor-data` **deliberately not added yet**: those features don't exist until Phase 4, and standard §9 forbids guide pages for features that aren't built. Add them alongside the features themselves.
- [x] Tests for §8.6–8.8 (41 tests total, all passing). Browser flow 2 (organizer post → moderator approve → appears in feed) was manually verified end-to-end via curl but **no Dusk/Playwright test exists** — same gap as Phase 2's flows 1 and 3.

## Phase 4 — Polish (Final Day target)
- [x] Recommendation reason labels on cards ("Matches your major, 2 shared interests") from language files. (Already implemented in `opportunity-card.blade.php` + `lang/{id,en}/opportunities.php`; verified this phase.)
- [x] Accessibility pass: semantic HTML, labels, keyboard nav, WCAG AA, 40px/44px tap targets, works at 360px. (Audit 2026-11-30: no native `confirm()/alert()/prompt()`, no direct `Swal.fire` outside `dialog.js`; guide button has `aria-label` + 44px target; all 3 layouts set `<html lang>`; nav/buttons use `min-h` tap targets; filter checkboxes wrapped in `<label>`.)
- [x] Performance check: feed <500ms on ~500-opportunity seed data. (Measured 2026-11-30: 261ms for 500 published opps via temporary test, removed afterwards.)
- [x] Full empty/error/loading/success state audit across all list/detail views. (Feed no-results vs no-data, detail no-resources, saved empty, guides, audit-log empty, settings status — all present.)
- [x] Demo seed data (realistic, fictional): 1 superadmin, 1 moderator, 2 organizers, 8 members (varied major/year/track/interests, some `peer_visible`), ~30 opportunities covering expired/today/3d/20d/rolling/open-all-majors/restricted/no-resources/many-resources/pending/rejected/archived, 10+ resources (some shared). (`DemoContentSeeder` verified 2026-11-30: 12 users / 30 opps / 11 resources. Run explicitly: `php artisan db:seed --class=DemoContentSeeder`. NOT wired into `DatabaseSeeder` default run — demo data must never land in production.)
- [x] Deployment checklist for shared hosting (standard §10.1): `storage:link`, `public/build` non-empty check, cron `schedule:run`. (`public/build` non-empty verified 2026-11-30; server-side steps remain for deploy day.)
- [x] README verification marks (mark OS steps actually tested). (macOS verified 2026-11-30; Windows/VPS still unverified.)
- [x] Settings pages: global (branding, user management, guides toggle, language, timezone, email/SMTP, security policy, audit log viewer, maintenance mode). LLM settings page present but unused (no AI feature wired). (All existed; this phase added the missing `audit-log` + `maintenance` guide topics alongside the features. `ekspor-data` guide deliberately NOT added — no export feature exists, would violate anti-slop §9. Majors/interests master-list CRUD UI still missing — see docs/DECISIONS.md.)

## Cross-cutting, enforced every phase
- Policy + permission check on every route (never hide-button-only authorization).
- Form Requests for all validation; errors under field; first invalid field focused; old input kept except passwords.
- Destructive actions: SweetAlert2 confirm client-side **and** server-side `RequireConfirmation` guard.
- Rate limiting on sign-in/search; CSRF on state-changing routes.
- Soft delete for business data; `activitylog` audit trail for approvals, role changes, imports, settings, exports.
- Friendly 403/404/419/500/503 pages; 503 shows maintenance page.
- `php artisan i18n:check` clean before each phase closes; every `config/` env var present in `.env.example`.
- CI gate: `composer test && php artisan i18n:check && npm run build`.
- Anti-AI-slop checklist (standard §9.4) re-run before marking any feature done — no generic copy, no unused dependencies, no untouched framework defaults, no fake testimonials/stats.

## Verification per phase
Stop after each phase and report: what was built, which named tests (P/N/E IDs) pass, open questions still unresolved in `docs/DECISIONS.md`.

## Not building (explicitly out of scope)
Facility booking, AI/ML recommendations or chatbots (LLM settings page stays unused), public self-registration, in-app real-time chat, native mobile apps, payments/billing/donation, file uploads for study materials (links/notes only — profile photo is the only upload), automatic WhatsApp/social scraping.
