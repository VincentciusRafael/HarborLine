# Harborline: Project Overview and Build Spec

> Instruction for the AI CLI: read this file fully, then read `PROJECT_STANDARD.md` (Aliria Tech standard). **`PROJECT_STANDARD.md` wins on any conflict**, especially Section 15 (project-specific) and the core sections for stack, roles, UI, i18n, time, dialogs, footer, legal, and deployment. This file adds the product behavior and the test cases. Build in the order of section 14. After each phase, run the tests listed for it. Do not add features marked out of scope. If something is ambiguous, pick the simplest option that satisfies the acceptance criteria and record it in `docs/DECISIONS.md`.

---

## 1. Summary

**Harborline** is a centralized, mobile-friendly web application for university students. It brings three things into one place:

1. **Opportunities**: scholarships, competitions, and campus events.
2. **Study resources**: learning materials linked to each opportunity.
3. **Peer collaboration**: discovering students with similar majors and interests.

Core idea: a student should move from *finding* an opportunity to *preparing* for it on one platform, without checking WhatsApp groups, student organization social media, cloud storage, and campus portals separately.

Team: Dukun Debug. Case: Smarter Campus and Learning.

## 2. Problem and Users

**Problem.** Information is scattered across WhatsApp groups, social media, cloud storage, and campus portals. Students miss deadlines. The impact is larger for accelerated-program students (for example Universitas Dinamika Xcel 3+1: three years of coursework, then a mandatory year of professional work or internship).

**Primary users:** students in accelerated programs (Xcel 3+1), and first- to third-year university students.
**Secondary users:** student organizations that post announcements.

**Roles** (`project_type: single`, so all users are created and managed by the superadmin; there is no self-registration and no `admin` role)

| Role | Can do |
|---|---|
| `superadmin` | Manage accounts (invite, CSV import, change role, deactivate), global settings, audit log, maintenance, master lists (majors, interests) |
| `member` | Browse, filter, save, open resources, suggest resources, manage own profile and peer visibility |
| `organizer` | Everything a member can, plus create and edit **own** opportunities (moderated) |
| `moderator` | Approve or reject opportunities and suggested resources. Cannot manage users |

Permissions: `opportunities.view`, `opportunities.manage` (own only, enforced by Policy), `opportunities.moderate`, `resources.suggest`, `resources.moderate`, `peers.view`. Custom roles must never include `users.manage` or `settings.manage`.

## 3. Scope

### In scope (MVP)
- Invitation-based accounts, CSV bulk import, sign in and out, profile (major, year, program track, interests).
- Opportunity feed with categories: `scholarship`, `competition`, `event`.
- Filters: major, interest, category, deadline range. Keyword search. Sort by deadline or relevance.
- Opportunity detail page with linked study resources.
- Rule-based recommendation (no AI).
- Peer discovery (opt-in) based on shared major and interests.
- Save and unsave opportunities.
- Organizer posting with moderator approval. Resource suggestions with moderation.
- Mobile-first responsive layout. Indonesian and English. Footer, legal pages, and floating guide button as required by the standard.

### Out of scope (do NOT build)
- Facility booking (future development).
- AI or machine-learning recommendations, chatbots. (The LLM settings page from the standard stays, but no feature uses it.)
- Public self-registration.
- In-app real-time chat (peer discovery shows a contact method only if the user consents).
- Native mobile apps, payments, any billing or donation module.
- File uploads of study materials (links and notes only). The only upload is the profile photo.
- Automatic scraping of WhatsApp or social media.

## 4. Stack (fixed by the standard, do not change)

- Laravel 13, PHP ^8.3, Breeze used only for route/controller/request structure (all Breeze views and components replaced).
- Blade + Tailwind via Vite. Assets built locally (`npm run build`), `public/build` deployed.
- MySQL/MariaDB (`utf8mb4_unicode_ci`). SQLite only for quick local dev, never production. Tests run on MySQL.
- `spatie/laravel-permission` (single `web` guard), `spatie/laravel-medialibrary` (disk `public`), `spatie/laravel-activitylog`.
- Queue: `database` driver with `QUEUE_RUNNER=scheduler`. Cache and session: file or database. No Redis.
- SweetAlert2 through `resources/js/lib/dialog.js` only. No `confirm()`, `alert()`, `prompt()`.
- All text through `__()` and `t()` in `lang/id` and `lang/en`. Times stored in UTC, shown in the user's zone (default `Asia/Jakarta`) through one helper.
- Validation through Form Requests. Errors shown under each field with `<x-ui.field>`.
- Deploy target: shared hosting (Niagahoster/cPanel), checklist in the standard Section 10.1.
- Tests: PHPUnit or Pest for unit and feature tests. Browser tests (Laravel Dusk or Playwright) for a few flows.

## 5. Data Model

No `tenant_id`, no tenant tables. Statuses and categories are strings validated in the application, not DB `enum`.

```
users
  id, name, email (unique, normalized lowercase), password, 
  major (nullable), year_of_study (1-4, nullable), program_track (regular|xcel_3_1, nullable),
  peer_visible (bool, default false), contact_method (nullable, max 200), contact_consent (bool, default false),
  locale, timezone (nullable), terms_accepted_at, terms_version, must_change_password,
  deactivated_at (nullable), deleted_at (soft delete), timestamps

interests              id, slug (unique), label_key or label
interest_user          user_id, interest_id (unique pair)

opportunities
  id, title, description, category (scholarship|competition|event),
  organizer_id, source_url (nullable, http/https only),
  deadline_at (nullable, UTC; null = rolling / no deadline),
  event_start_at (nullable), location (nullable),
  status (pending|published|rejected|archived), rejection_reason (nullable),
  deleted_at, timestamps

opportunity_majors     opportunity_id, major        (empty set = open to all majors)
opportunity_interests  opportunity_id, interest_id

resources
  id, title, type (link|note), url (nullable), body (nullable),
  status (pending|published|removed), added_by_id, deleted_at, timestamps

opportunity_resource   opportunity_id, resource_id (unique pair)

saved_opportunities    user_id, opportunity_id (unique pair), created_at
```

Roles and permissions come from Spatie. Indexes: `opportunities(status, deadline_at)`, `opportunities(category)`, `saved_opportunities(user_id)`, `users(email)`.

## 6. Core User Flow

1. Superadmin invites a student (or imports a CSV). The student opens the email link, sets a password, accepts the terms.
2. Student completes the profile (major, year, interests). Skippable; the feed still works with reduced personalization.
3. Student opens the feed (published and not expired by default).
4. Student filters by major, interest, category, or deadline, and optionally searches.
5. Student opens an opportunity and sees details plus linked study resources.
6. Student sees "Peers with similar interests" (opted-in users only).
7. Student saves the opportunity to return later.

Organizer flow: sign in, create an opportunity (status `pending`), moderator approves (status `published`).

## 7. Rule-Based Recommendation

Implement as a pure class `OpportunityScorer` (no I/O, `now` injected) so it is easy to unit test.

```
score = 0
+ 4   if user.major is in the opportunity's majors (explicit match)
+ 3   else if the opportunity has no major restriction  (do not stack with +4)
+ 2   per shared interest (cap at 3 shared interests, so max +6)
+ 2   if category is in the user's preferred categories (if any)
+ 3   if deadline within 7 days, else +1 if within 14 days
hidden  if deadline has passed (unless "show expired" is on)
```

- Ties: earlier `deadline_at` first, then newer `created_at`.
- `deadline_at = null` gets no urgency boost and sorts after dated items when sorting by deadline.
- Deterministic: same inputs, same output.
- Each card shows a short reason ("Matches your major, 2 shared interests") from the language files.
- "Expired" is computed at query time from `deadline_at`, never from a job. A late cron must not make old items look active.

## 8. Features and Acceptance Criteria

Each feature lists positive (P), negative (N), and edge (E) cases. **Every item must be covered by at least one automated test**, named with its ID, for example `feed E3 rolling opportunities always show`.

### 8.1 Accounts, Invitations, and Sign-in

**P**
- P1: Superadmin invites a user by email. The user opens the valid link, sets a password (min 8), ticks the terms checkbox, and is signed in.
- P2: Correct credentials sign in. P3: Sign out ends the session.
- P4: Superadmin CSV import (name, campus email, major, year, program track) creates users and queues invitations. A per-row result report is shown.
- P5: The seeded superadmin is forced to change the password on first login.

**N**
- N1: `/register` does not exist (404). There is no self-registration route.
- N2: Expired, already-used, or tampered invitation link is rejected with a specific message; status unchanged; the superadmin can resend (the old token stops working).
- N3: Terms checkbox missing or unticked is rejected on the server, with the message under the checkbox.
- N4: Password shorter than 8 is rejected under the field.
- N5: Wrong password, unknown email, or deactivated account shows the same generic message under `email` (no enumeration).
- N6: More than 5 failed sign-ins per email or IP in the throttle window shows "try again in N seconds".
- N7: A non-superadmin calling user-management or import routes gets 403.
- N8: Protected pages without a session redirect to login. A tampered or expired session is treated as signed out.

**E**
- E1: Email is trimmed and lowercased before storing and checking. `A@x.id` and `a@x.id` are duplicates.
- E2: Inviting an email that already has an account is rejected with a clear message.
- E3: The last superadmin cannot be deleted, deactivated, or demoted (rejected on the backend).
- E4: A deactivated or soft-deleted user cannot sign in but can still open the legal pages and sign out.
- E5: CSV edge cases: duplicate emails in the file, invalid email format, unknown major, missing columns, empty file, wrong delimiter, UTF-8 BOM, a very large file, names with diacritics or emoji. Bad rows are reported by row number and do not block good rows. Large imports are processed through the queue and may be delayed a few minutes.
- E6: Resending an invitation invalidates the previous token. Double-clicking "accept" creates exactly one activation.
- E7: Raising `LEGAL_VERSION` shows a consent screen on the next request (the user can still read the documents, export data, and sign out). Not a forced logout.
- E8: Inputs over limits (email 254, password 128, name 100) return validation errors, not 500.
- E9: Locale from query, cookie, or header outside `id` or `en` is ignored.

### 8.2 Profile

**P**
- P1: A member sets major, year, program track, and interests; values persist. P2: Any value can be edited or cleared.

**N**
- N1: Year outside 1-4 is rejected. N2: Unknown interest is rejected. N3: Editing another user's profile gets 403.

**E**
- E1: An empty profile is valid; the feed falls back to deadline ordering with no recommendation label.
- E2: More than 10 interests is rejected with a clear message. E3: Duplicate interests are de-duplicated.
- E4: Major is chosen from the master list (managed by the superadmin); comparison is case-insensitive.
- E5: Profile photo larger than the server limit shows the limit under the field, not a 500.

### 8.3 Opportunity Feed, Filters, Search

**P**
- P1: The default feed shows only `published` and not-expired opportunities, by relevance when the user has a profile, otherwise by nearest deadline.
- P2: Filters by category, major, interest, and deadline range work alone and combined (AND between filter types, OR within one type).
- P3: Keyword search matches title and description, case-insensitive, through the standard search helper.
- P4: Pagination (default 12) is stable and the totals are correct.

**N**
- N1: `pending`, `rejected`, and `archived` never appear in the feed.
- N2: Unknown filter values or a malformed date are rejected, not shown as an empty page. N3: Invalid `page` falls back to 1; `pageSize` above 50 is clamped.
- N4: Deadline `from` after `to` is rejected under the field.

**E**
- E1: Zero results shows the "no results" empty state with a "Clear filters" action, different from the "no data yet" state.
- E2: A deadline exactly at `now` counts as expired. A deadline later today (platform zone) shows a "Today" label.
- E3: Rolling opportunities (`deadline_at = null`) always show with "No deadline" and are never hidden by the expiry rule.
- E4: Special characters in search (`%`, `_`, quotes, `<script>`) are safe: no SQL error, no XSS.
- E5: Whitespace-only search behaves like no search.
- E6: Filtering by a major no opportunity lists still returns opportunities open to all majors.
- E7: A page beyond the last returns an empty list with correct metadata.
- E8: Equal deadlines keep a stable order (tie-break rule in section 7).
- E9: "Show expired" reveals expired items, clearly marked and sorted last.
- E10: Deadlines display in the user's zone with the zone abbreviation (WIB/WITA/WIT).

### 8.4 Opportunity Detail and Study Resources

**P**
- P1: Detail shows title, description, category, deadline (user zone), source link, organizer, and linked resources.
- P2: External links open in a new tab with `rel="noopener noreferrer"`.

**N**
- N1: Unknown id returns 404. N2: A non-published opportunity returns 404 except for its organizer and moderators.
- N3: `pending` or `removed` resources are hidden from members.

**E**
- E1: No resources shows "No study materials yet" with a call to suggest one.
- E2: `source_url` allows only `http` and `https` (`javascript:` is rejected). A broken URL is never rendered as a link.
- E3: Long descriptions wrap without breaking layout; HTML is sanitized (plain text or safe Markdown only).
- E4: A resource linked to many opportunities appears under each, without duplication.
- E5: An opportunity that expires while the page is open shows an "Ended" banner on the next load.

### 8.5 Save / Unsave

**P**: P1: Save and unsave work. P2: The saved list is sorted by nearest deadline.
**N**: N1: Saving a missing or non-published opportunity returns 404. N2: Without a session, redirect to login.
**E**
- E1: Saving twice is idempotent (one row). Unsaving something not saved is not an error.
- E2: A saved opportunity that expires stays listed as "Ended". If it becomes `archived` or `rejected`, it shows "No longer available".
- E3: Rapid double-click ends in a consistent state with no duplicate rows.

### 8.6 Peer Discovery

Privacy first: opt-in (`peer_visible = true`). Contact shown only when `contact_consent = true`.

**P**
- P1: Users with `peer_visible = true` appear for others who share the major or at least one interest.
- P2: Cards show name, major, year, shared interests. Contact appears only with consent.
- P3: Sorted by shared-interest count, then same major.

**N**
- N1: `peer_visible = false` users never appear, including via direct requests.
- N2: A user never sees themselves. N3: Responses never include other users' email or credentials.
- N4: A user without `peers.view` gets 403.

**E**
- E1: No matches shows an empty state inviting the user to enable visibility or add interests.
- E2: A user with no major and no interests is asked to complete the profile, not shown random users.
- E3: Turning visibility off removes the user immediately (no stale cache).
- E4: The list is capped (about 20) and paginated.
- E5: Soft-deleted and deactivated users never appear.
- E6: `contact_method` is plain text, max 200, rendered as text only.
- E7: The privacy policy page describes this opt-in processing (UU PDP).

### 8.7 Organizer Posting and Moderation

**P**
- P1: An organizer creates an opportunity with the required fields; status `pending`.
- P2: A moderator approves; status `published` and it appears in the feed.
- P3: Editing title, deadline, or source URL on a published post returns it to `pending`.

**N**
- N1: A `member` creating gets 403. N2: An organizer editing another organizer's post gets 403 (Policy).
- N3: Missing required fields (title, description, category) are rejected under the fields. N4: Title over 150 or description over 5000 is rejected.
- N5: Rejection requires a reason; empty reason is rejected under the field.
- N6: A non-moderator approving or rejecting gets 403.

**E**
- E1: A deadline in the past on creation is rejected.
- E2: Scholarship and competition require `deadline_at`; an event may omit it and may have `event_start_at` after the registration deadline.
- E3: A near-duplicate (same organizer, title, deadline) is rejected with a link to the existing one.
- E4: Approving an already published post is idempotent. Approving a rejected post requires an edit first (conflict message).
- E5: Concurrent approve and reject: the later one is refused using a status precondition in the update query.
- E6: If the organizer's account is deleted, published posts stay published and show "Organizer unavailable".
- E7: A daily job archives expired posts, and correctness does not depend on it (status computed at query time).
- E8: Destructive actions (reject, remove) use the SweetAlert2 confirmation and are also guarded on the server (`RequireConfirmation`).

### 8.8 Suggested Resources

**P**: P1: A member suggests a link or note, status `pending`; a moderator approves and it shows.
**N**: N1: A URL that is not `http`/`https`, or an empty note, is rejected. N2: Without `resources.suggest`, 403.
**E**: E1: The same URL on the same opportunity is rejected as a duplicate. E2: Removing a shared resource hides it from all linked opportunities while keeping history.

### 8.9 Cross-cutting (from the standard)

- Authorization on the server for every route (Policy plus permission), never only hidden buttons.
- Validation through Form Requests; messages under the field; first invalid field gets focus; old input kept except passwords.
- Destructive actions guarded server-side by `RequireConfirmation`.
- Rate limiting on sign-in and search. CSRF on state-changing routes (Laravel default).
- Escape or sanitize all user text. No raw HTML.
- Soft delete for business data. Audit log (activitylog) for approvals, role changes, imports, settings, exports.
- Friendly 403, 404, 419, 500, 503 pages in the right layout. A 503 shows the brand maintenance page.
- Loading, empty, error, and success states for every list and detail view.
- Accessibility: semantic HTML, labels, keyboard navigation, WCAG AA contrast, tap targets of at least 40px (44px for primary mobile actions), works at 360px.
- Performance: feed under 500 ms on seed data (about 500 opportunities), using indexes and pagination.
- Time: stored in UTC; "today" and urgency labels use the platform zone; every time shows its zone abbreviation.
- i18n: every text in `id` and `en`; `php artisan i18n:check` is clean.

## 9. Routes Sketch

Panel prefix `/panel` (single project, no slug). Public: landing, legal, auth.

```
GET  /                       landing (also /en)
GET  /terms /privacy /sla    legal (also /en/...)
GET  /login   POST /login   POST /logout
GET  /forgot-password ... reset password
GET  /invitation/{token}     accept invitation (set password, terms)
     (no /register)

GET  /panel                              dashboard / feed entry
GET  /panel/opportunities                feed (filters, search, sort, page)
GET  /panel/opportunities/{id}           detail (+ resources)
GET  /panel/opportunities/{id}/peers     peers for this opportunity
POST /panel/opportunities                create (organizer)
PUT  /panel/opportunities/{id}           update (owner)
POST /panel/opportunities/{id}/approve   (moderator)
POST /panel/opportunities/{id}/reject    (moderator, reason, confirmation)
POST /panel/opportunities/{id}/resources suggest resource
GET  /panel/saved   PUT/DELETE /panel/saved/{opportunity}
GET  /panel/profile PUT /panel/profile
GET  /panel/moderation
GET  /panel/users   POST /panel/users/invite   POST /panel/users/import   (superadmin)
GET  /panel/settings/...                 global settings, LLM (unused), master lists
GET  /panel/guides  GET /panel/guides/{key}
```

JSON responses for AJAX use `{ "data": ..., "meta": { "page", "pageSize", "total" } }` or `{ "error": { "code", "message", "fields?" } }` with 422 mapped to fields.

## 10. Pages

Landing (`free` profile page: about, purpose, features, FAQ, CTA "Masuk" and "Hubungi Admin"), auth pages, then panel pages using the standard templates: Feed (List), Opportunity (Detail), Saved (List), Profile (Form/Settings), My Opportunities and New Opportunity (organizer), Moderation (moderator), Users and Import (superadmin), Settings, Guides. Each has loading, empty, and error states.

## 11. Seed Data

`DatabaseSeeder` order follows the standard (roles, then superadmin, then module seeders) and is idempotent.

Fictional but realistic data only (no real names, numbers, or links):
- 1 superadmin, 1 moderator, 2 organizers, 8 members with varied majors, years, tracks, and interests; some with `peer_visible = true`.
- About 30 opportunities covering all categories and these situations: expired, due today, due in 3 days, due in 20 days, rolling, open to all majors, major-restricted, no resources, many resources, `pending`, `rejected`, `archived`.
- At least 10 resources, some shared across opportunities.
- Master lists for majors and interests.

## 12. Testing Requirements

- Unit: `OpportunityScorer` (all rules, ties, null deadline, expired), date helper (UTC to zone, today boundaries, WIB/WITA/WIT), search helper, CSV row parser.
- Feature (HTTP): every P, N, E case in section 8 maps to a test named with its ID. Use the same MySQL engine as production.
- Authorization tests: each role can and cannot reach each route.
- Browser tests (minimum 3):
  1. Accept invitation, complete profile, filter feed, open detail, save.
  2. Organizer posts, moderator approves, post appears in the feed.
  3. A signed-out visitor sees landing and login only; panel redirects to login.
- Inject `now` into time logic; never read the clock inside logic.
- Checks required by the standard: `php artisan i18n:check`, hardcoded-text scan, every `config/` env variable present in `.env.example`, reserved routes, and a check that `public/build` assets are non-empty.
- CI command: `composer test && php artisan i18n:check && npm run build`.

## 13. Definition of Done (per feature)

1. Code merged, tests for all P, N, E cases of the feature pass.
2. Page uses a standard template and only design tokens; loading, empty, error, success, and disabled states exist.
3. Works at 360px, 768px, and 1280px, and by keyboard only.
4. Text exists in `id` and `en`; a guide topic exists in both languages (standard Section 13.10).
5. Destructive actions use SweetAlert2 and the server guard; errors show under the field.
6. No secrets committed; `.env.example` and `README.md` updated in the same commit.

## 14. Build Order

**Phase 0: Setup.** Laravel 13 project, `.gitattributes`, `.nvmrc`, `config.platform.php`, `.env.example`, `tokens.css`, layouts (landing, auth, panel), `README.md` (replace the Laravel default), `docs/DECISIONS.md`.

**Phase 1: Foundation.** Roles and permissions, superadmin seeder, auth (invitation, login, throttle, consent), i18n, timezone helper, footer, legal pages, user management and CSV import, profile. Tests for 8.1 and 8.2.

**Phase 2: Core feed (semifinal target).** Feed, filters, search, pagination (8.3), detail and resources (8.4), save (8.5), `OpportunityScorer`. Tests plus browser flows 1 and 3.

**Phase 3: Collaboration and content.** Peer discovery (8.6), organizer posting and moderation (8.7), suggested resources (8.8), guide topics. Tests plus browser flow 2.

**Phase 4: Polish (Final Day target).** Recommendation labels, accessibility pass, performance check, empty and error states, demo seed data, deployment checklist for shared hosting, README verification marks.

Stop after each phase and print: what was built, which tests pass, and open questions.

## 15. Validation Plan (non-code, for the team)

The problem is not yet validated. Use student interviews and prototype testing:

- Interview questions: "How do you find scholarships or competitions today?" and "When did you last miss one, and why?"
- Task script for testing: "Find a scholarship for your major closing within 30 days, then find a study resource for it." Compare time against the student's usual method.
- Minimal server-side counts only (feed visits, filters used, opportunities opened, saves), with no third-party trackers.
- Use the results to adjust Phase 4.

## 16. Conventions

- Follow `PROJECT_STANDARD.md` Section 8: snake_case plural tables, PascalCase classes, Policies on every important resource, Form Requests for validation, Eloquent and Schema Builder only, file names with exact case (Linux is case-sensitive).
- No `env()` outside `config/`. No design values outside `tokens.css`. No text outside language files. No time formatting outside the helper.
- Commit messages: imperative, short, one concern per commit.

## 17. Open Questions (record answers in `docs/DECISIONS.md`)

1. Are accounts limited to a campus email domain? Which domain?
2. Majors: a master list managed by the superadmin (default) or free text?
3. Who are the first organizations and moderators for the pilot?
4. `SUPPORT_EMAIL` and `LEGAL_ENTITY_NAME` (required before publishing).
5. If the campus wants open registration, that deviates from the `single` standard and must be decided explicitly (see Section 15 of the standard).
