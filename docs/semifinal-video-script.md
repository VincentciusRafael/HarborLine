# Harborline — Semifinal Video Script (max 2:00, 1080p, English)

Recording setup: Chrome 1080p, `http://127.0.0.1:8000`, seed fresh
(`php artisan migrate:fresh --seed && php artisan db:seed --class=DemoContentSeeder`).
Zoom 100%. Narration OR burnt-in subtitles in English — pick one, keep the other as backup.

Demo accounts (local only, all password `password123`):
- Member: `siti.putri@harborline.test` (Informatics, Xcel 3+1, peer-visible)
- Organizer: `hmti@harborline.test`
- Moderator: `fadhil.ramadhan@harborline.test`

## Shots

### 0:00–0:15 — Team & context (rubric 15%)
ON SCREEN: landing page → scroll features → team names overlay.
NARRATE: "We are Dukun Debug. Campus opportunities are scattered across WhatsApp
groups, social media, and portals — students miss deadlines. Harborline brings
scholarships, competitions, and campus events into one place. Case 1: Smarter
Campus and Learning."

### 0:15–0:40 — Problem & solution (rubric 25%)
ON SCREEN: phone mock / quick cuts of chat-group chaos (clearly labeled
ILLUSTRATION) → Harborline feed.
NARRATE: "For accelerated-program students, one missed deadline can cost a whole
funding cycle. Harborline fixes this with three things: a personalized opportunity
feed with explainable ranking, study resources attached to every opportunity, and
opt-in study-peer discovery with contact consent."

### 0:40–1:30 — Live user flow (rubric 30%, the core of the video)
1. Login as member → feed shows ranked cards with reasons
   ("Matches your major, 1 shared interests").
2. Apply category + major filter → results narrow. Open "Lomba Hackathon
   Nasional 2026" → deadline, source link, linked study resources. Click Save.
3. New tab/incognito: login as organizer → My Opportunities → Create
   "Robotics Workshop" → status Pending.
4. Login as moderator → Moderation → Approve → it appears in the member feed.
5. Open Study Peers → cards show shared interests; contact only where consented.
NARRATE (short lines per step, e.g.): "Ranked by her major and interests — every
card explains why. Filtered, opened, saved. An organizer posts; a moderator
approves; it goes live. Peers are opt-in — invisible until she chooses."

### 1:30–1:50 — Progress honesty (rubric 20%)
ON SCREEN: checklist overlay — DONE vs NEXT.
NARRATE: "Done: accounts, feed, resources, moderation, peers — 167 automated
tests, all passing. Remaining for Final Day: shared-hosting deployment, browser
end-to-end tests, and pilot onboarding with real majors and moderators."

### 1:50–2:00 — Close
ON SCREEN: landing + tagline.
NARRATE: "Harborline: find it, prepare for it, together. Thank you."

## Compliance reminders (handbook)
- Label the chat-chaos cut as illustration; never present planned work as done.
- All demo people/data are fictional synthetics — say so if asked.
- Keep raw recording + export log; retain the exact submitted file as backup.
