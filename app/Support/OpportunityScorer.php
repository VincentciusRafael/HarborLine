<?php

namespace App\Support;

use App\Models\Opportunity;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Pure rule-based scorer (spec §7) — no database queries of its own. Callers must eager-load
 * `$opportunity->majors`, `$opportunity->interests`, and `$user->interests` before calling, so
 * every method here only touches collections already in memory. `now` is injected rather than
 * read from the clock, so scoring is deterministic and testable without mocking time.
 */
class OpportunityScorer
{
    private const MAX_SHARED_INTERESTS = 3;

    private const POINTS_PER_SHARED_INTEREST = 2;

    public function __construct(private readonly CarbonInterface $now)
    {
    }

    /**
     * Null means the opportunity is hidden (expired, and "show expired" is off) — the caller
     * decides whether to include it in the feed at all; this class only computes the number.
     */
    public function score(User $user, Opportunity $opportunity, bool $showExpired = false): ?int
    {
        if (! $showExpired && $this->isExpired($opportunity)) {
            return null;
        }

        $breakdown = $this->breakdown($user, $opportunity);

        return $breakdown['total'];
    }

    /**
     * Structured facts behind the score, for the UI to turn into a translated reason string
     * ("Matches your major, 2 shared interests") via the language files — this class never
     * returns user-facing text itself (standard §14).
     */
    public function reason(User $user, Opportunity $opportunity): array
    {
        return $this->breakdown($user, $opportunity)['reasons'];
    }

    public function isExpired(Opportunity $opportunity): bool
    {
        return $opportunity->deadline_at !== null && $opportunity->deadline_at->lte($this->now);
    }

    /**
     * Tie-break: earlier `deadline_at` first, then newer `created_at` (spec §7). Opportunities
     * without a deadline sort after dated ones when comparing by deadline.
     */
    public function compareForDeadlineSort(Opportunity $a, Opportunity $b): int
    {
        if ($a->deadline_at === null && $b->deadline_at === null) {
            return $b->created_at <=> $a->created_at;
        }

        if ($a->deadline_at === null) {
            return 1;
        }

        if ($b->deadline_at === null) {
            return -1;
        }

        $byDeadline = $a->deadline_at <=> $b->deadline_at;

        return $byDeadline !== 0 ? $byDeadline : $b->created_at <=> $a->created_at;
    }

    private function breakdown(User $user, Opportunity $opportunity): array
    {
        $total = 0;
        $reasons = [];

        $majorMatch = $opportunity->matchesMajor($user->major);
        $openToAllMajors = $opportunity->isOpenToAllMajors();

        if ($majorMatch) {
            $total += 4;
            $reasons['major_match'] = true;
        } elseif ($openToAllMajors) {
            // Does not stack with the +4 explicit match (spec §7).
            $total += 3;
            $reasons['open_to_all_majors'] = true;
        }

        $sharedInterestCount = min(
            self::MAX_SHARED_INTERESTS,
            $user->interests->pluck('id')->intersect($opportunity->interests->pluck('id'))->count(),
        );

        if ($sharedInterestCount > 0) {
            $total += $sharedInterestCount * self::POINTS_PER_SHARED_INTEREST;
            $reasons['shared_interest_count'] = $sharedInterestCount;
        }

        // "+2 if category is in the user's preferred categories" (spec §7) has no home in the
        // data model yet — users don't have a stored category preference anywhere in the app.
        // Deliberately not implemented; always contributes 0 until that's decided (docs/DECISIONS.md).

        $urgency = $this->urgencyBonus($opportunity);
        if ($urgency > 0) {
            $total += $urgency;
            $reasons['urgency_days'] = $urgency === 3 ? 7 : 14;
        }

        return ['total' => $total, 'reasons' => $reasons];
    }

    private function urgencyBonus(Opportunity $opportunity): int
    {
        if ($opportunity->deadline_at === null) {
            return 0;
        }

        $daysUntil = $this->now->diffInDays($opportunity->deadline_at, false);

        if ($daysUntil < 0) {
            return 0; // already expired; isExpired() governs visibility separately
        }

        if ($daysUntil <= 7) {
            return 3;
        }

        if ($daysUntil <= 14) {
            return 1;
        }

        return 0;
    }
}
