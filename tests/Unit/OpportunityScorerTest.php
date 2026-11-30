<?php

namespace Tests\Unit;

use App\Models\Interest;
use App\Models\Opportunity;
use App\Models\OpportunityMajor;
use App\Models\User;
use App\Support\OpportunityScorer;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Extends the Laravel-aware TestCase (not plain PHPUnit) so the Eloquent connection resolver
 * and Carbon are properly booted — these models are built purely in memory via setRelation(),
 * never touching the database, but Eloquent still needs the framework container initialized.
 */
class OpportunityScorerTest extends TestCase
{
    private const NOW = '2026-06-01 00:00:00';

    private function user(?string $major = null, array $interestIds = []): User
    {
        $user = new User(['major' => $major]);
        $user->setRelation('interests', collect($interestIds)->map(fn ($id) => $this->interest($id)));

        return $user;
    }

    private function interest(int $id): Interest
    {
        $interest = new Interest();
        $interest->setAttribute('id', $id);

        return $interest;
    }

    private function opportunity(array $overrides, array $majors = [], array $interestIds = []): Opportunity
    {
        // `created_at` is framework-managed, not in Opportunity's #[Fillable] list, so it must
        // be set via forceFill() here rather than the mass-assignment constructor.
        $opportunity = new Opportunity($overrides);
        $opportunity->forceFill(['created_at' => $overrides['created_at'] ?? Carbon::parse(self::NOW, 'UTC')]);
        $opportunity->setRelation('majors', collect($majors)->map(fn ($m) => new OpportunityMajor(['major' => $m])));
        $opportunity->setRelation('interests', collect($interestIds)->map(fn ($id) => $this->interest($id)));

        return $opportunity;
    }

    private function scorer(): OpportunityScorer
    {
        return new OpportunityScorer(Carbon::parse(self::NOW, 'UTC'));
    }

    public function test_explicit_major_match_scores_4(): void
    {
        $user = $this->user(major: 'Teknik Informatika');
        $opportunity = $this->opportunity(['deadline_at' => null], majors: ['Teknik Informatika']);

        $this->assertSame(4, $this->scorer()->score($user, $opportunity));
    }

    public function test_major_match_is_case_insensitive(): void
    {
        $user = $this->user(major: 'teknik informatika');
        $opportunity = $this->opportunity(['deadline_at' => null], majors: ['Teknik Informatika']);

        $this->assertSame(4, $this->scorer()->score($user, $opportunity));
    }

    public function test_open_to_all_majors_scores_3_and_does_not_stack_with_4(): void
    {
        $user = $this->user(major: 'Teknik Informatika');
        $opportunity = $this->opportunity(['deadline_at' => null], majors: []);

        $this->assertSame(3, $this->scorer()->score($user, $opportunity));
    }

    public function test_major_mismatch_against_a_restricted_list_scores_0_for_that_term(): void
    {
        $user = $this->user(major: 'Manajemen');
        $opportunity = $this->opportunity(['deadline_at' => null], majors: ['Teknik Informatika']);

        $this->assertSame(0, $this->scorer()->score($user, $opportunity));
    }

    public function test_shared_interests_score_2_each_capped_at_3(): void
    {
        // Major is deliberately restricted-and-mismatched so the +3 "open to all majors" term
        // doesn't stack in and muddy this assertion (standard spec §7: that term is separate).
        $user = $this->user(major: 'Manajemen', interestIds: [1, 2, 3, 4]);
        $opportunity = $this->opportunity(['deadline_at' => null], majors: ['Akuntansi'], interestIds: [1, 2, 3, 4]);

        // 4 shared interests, capped at 3 -> max +6, not +8.
        $this->assertSame(6, $this->scorer()->score($user, $opportunity));
    }

    public function test_urgency_bonus_3_within_7_days(): void
    {
        $user = $this->user(major: 'Manajemen');
        $opportunity = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(5)], majors: ['Akuntansi']);

        $this->assertSame(3, $this->scorer()->score($user, $opportunity));
    }

    public function test_urgency_bonus_1_within_14_days(): void
    {
        $user = $this->user(major: 'Manajemen');
        $opportunity = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(12)], majors: ['Akuntansi']);

        $this->assertSame(1, $this->scorer()->score($user, $opportunity));
    }

    public function test_no_urgency_bonus_beyond_14_days(): void
    {
        $user = $this->user(major: 'Manajemen');
        $opportunity = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(20)], majors: ['Akuntansi']);

        $this->assertSame(0, $this->scorer()->score($user, $opportunity));
    }

    public function test_rolling_opportunity_gets_no_urgency_boost(): void
    {
        $user = $this->user(major: 'Manajemen');
        $opportunity = $this->opportunity(['deadline_at' => null], majors: ['Akuntansi']);

        $this->assertSame(0, $this->scorer()->score($user, $opportunity));
    }

    public function test_expired_opportunity_is_hidden_by_default(): void
    {
        $user = $this->user();
        $opportunity = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->subDay()]);

        $this->assertNull($this->scorer()->score($user, $opportunity));
    }

    public function test_deadline_exactly_now_counts_as_expired(): void
    {
        $user = $this->user();
        $opportunity = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')]);

        $this->assertTrue($this->scorer()->isExpired($opportunity));
        $this->assertNull($this->scorer()->score($user, $opportunity));
    }

    public function test_expired_opportunity_still_scores_when_show_expired_is_true(): void
    {
        $user = $this->user(major: 'Teknik Informatika');
        $opportunity = $this->opportunity(
            ['deadline_at' => Carbon::parse(self::NOW, 'UTC')->subDay()],
            majors: ['Teknik Informatika'],
        );

        $this->assertSame(4, $this->scorer()->score($user, $opportunity, showExpired: true));
    }

    public function test_score_is_deterministic_for_the_same_inputs(): void
    {
        $user = $this->user(major: 'Teknik Informatika', interestIds: [1, 2]);
        $opportunity = $this->opportunity(
            ['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(5)],
            majors: ['Teknik Informatika'],
            interestIds: [1, 2],
        );
        $scorer = $this->scorer();

        $this->assertSame($scorer->score($user, $opportunity), $scorer->score($user, $opportunity));
    }

    public function test_reason_reports_major_match_and_shared_interests(): void
    {
        $user = $this->user(major: 'Teknik Informatika', interestIds: [1, 2]);
        $opportunity = $this->opportunity(
            ['deadline_at' => null],
            majors: ['Teknik Informatika'],
            interestIds: [1, 2, 3],
        );

        $reason = $this->scorer()->reason($user, $opportunity);

        $this->assertTrue($reason['major_match']);
        $this->assertSame(2, $reason['shared_interest_count']);
    }

    public function test_tie_break_sorts_earlier_deadline_first(): void
    {
        $a = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(5)]);
        $b = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(10)]);

        $this->assertLessThan(0, $this->scorer()->compareForDeadlineSort($a, $b));
    }

    public function test_tie_break_sorts_newer_created_at_first_when_deadlines_equal(): void
    {
        $deadline = Carbon::parse(self::NOW, 'UTC')->addDays(5);
        $a = $this->opportunity(['deadline_at' => $deadline, 'created_at' => Carbon::parse(self::NOW, 'UTC')]);
        $b = $this->opportunity(['deadline_at' => $deadline, 'created_at' => Carbon::parse(self::NOW, 'UTC')->subDay()]);

        $this->assertLessThan(0, $this->scorer()->compareForDeadlineSort($a, $b));
    }

    public function test_rolling_opportunities_sort_after_dated_ones(): void
    {
        $dated = $this->opportunity(['deadline_at' => Carbon::parse(self::NOW, 'UTC')->addDays(5)]);
        $rolling = $this->opportunity(['deadline_at' => null]);

        $this->assertLessThan(0, $this->scorer()->compareForDeadlineSort($dated, $rolling));
        $this->assertGreaterThan(0, $this->scorer()->compareForDeadlineSort($rolling, $dated));
    }
}
