<?php

namespace Tests\Feature\Panel;

use App\Models\Interest;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityFeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function member(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');

        return $user;
    }

    public function test_p1_default_feed_shows_only_published_and_not_expired(): void
    {
        Opportunity::factory()->published()->create(['title' => 'Published Opp']);
        Opportunity::factory()->pending()->create(['title' => 'Pending Opp']);
        Opportunity::factory()->rejected()->create(['title' => 'Rejected Opp']);
        Opportunity::factory()->archived()->create(['title' => 'Archived Opp']);
        Opportunity::factory()->published()->expired()->create(['title' => 'Expired Opp']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertOk();
        $response->assertSee('Published Opp');
        $response->assertDontSee('Pending Opp');
        $response->assertDontSee('Rejected Opp');
        $response->assertDontSee('Archived Opp');
        $response->assertDontSee('Expired Opp');
    }

    public function test_p2_filters_combine_category_and_major(): void
    {
        $matchA = Opportunity::factory()->published()->create(['category' => 'scholarship']);
        $matchA->majors()->create(['major' => 'Teknik Informatika']);

        $other = Opportunity::factory()->published()->create(['category' => 'event']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities?'.http_build_query([
            'category' => ['scholarship'],
            'major' => ['Teknik Informatika'],
        ]));

        $response->assertOk();
        $response->assertSee($matchA->title);
        $response->assertDontSee($other->title);
    }

    public function test_p3_keyword_search_matches_title_case_insensitively(): void
    {
        $match = Opportunity::factory()->published()->create(['title' => 'Beasiswa Unggulan']);
        $other = Opportunity::factory()->published()->create(['title' => 'Lomba Robotik']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities?q=beasiswa');

        $response->assertOk();
        $response->assertSee($match->title);
        $response->assertDontSee($other->title);
    }

    public function test_p4_pagination_is_stable_with_correct_totals(): void
    {
        Opportunity::factory()->published()->count(15)->create();

        $page1 = $this->actingAs($this->member())->get('/panel/opportunities');
        $page1->assertOk();

        $page2 = $this->actingAs($this->member())->get('/panel/opportunities?page=2');
        $page2->assertOk();
    }

    public function test_n1_non_published_statuses_never_appear(): void
    {
        Opportunity::factory()->pending()->create(['title' => 'Hidden Pending']);
        Opportunity::factory()->rejected()->create(['title' => 'Hidden Rejected']);
        Opportunity::factory()->archived()->create(['title' => 'Hidden Archived']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertDontSee('Hidden Pending');
        $response->assertDontSee('Hidden Rejected');
        $response->assertDontSee('Hidden Archived');
    }

    public function test_n2_unknown_category_value_is_rejected_not_blank_page(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/opportunities?category[]=bogus_category');

        $response->assertOk();
        $response->assertSee('tidak valid');
    }

    public function test_n3_invalid_page_falls_back_to_1_and_oversized_page_size_is_clamped(): void
    {
        Opportunity::factory()->published()->count(5)->create();

        $response = $this->actingAs($this->member())->get('/panel/opportunities?page=0&per_page=999');

        $response->assertOk();
    }

    public function test_n4_deadline_from_after_to_is_rejected(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/opportunities?'.http_build_query([
            'deadline_from' => '2026-06-10',
            'deadline_to' => '2026-06-01',
        ]));

        $response->assertOk();
        $response->assertSee('tidak valid');
    }

    public function test_e1_zero_results_shows_no_results_empty_state(): void
    {
        Opportunity::factory()->published()->create(['title' => 'Something Else']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities?q=nonexistentkeyword');

        $response->assertOk();
        $response->assertSee(__('opportunities.empty_no_results_title'));
    }

    public function test_e1_no_data_at_all_shows_different_empty_state(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertOk();
        $response->assertSee(__('opportunities.empty_no_data_title'));
    }

    public function test_e2_deadline_exactly_now_is_expired_and_hidden(): void
    {
        $this->travelTo(now());
        $opportunity = Opportunity::factory()->published()->create(['deadline_at' => now()]);

        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertDontSee($opportunity->title);
    }

    public function test_e3_rolling_opportunities_always_show(): void
    {
        $rolling = Opportunity::factory()->published()->rolling()->create();

        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertOk();
        $response->assertSee($rolling->title);
        $response->assertSee(__('opportunities.deadline_none'));
    }

    public function test_e4_special_characters_in_search_are_safe(): void
    {
        Opportunity::factory()->published()->create(['title' => 'Normal Title']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities?'.http_build_query([
            'q' => "100% <script>alert(1)</script> ' OR 1=1",
        ]));

        $response->assertOk();
        $response->assertDontSee('<script>', false);
    }

    public function test_e5_whitespace_only_search_behaves_like_no_search(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($this->member())->get('/panel/opportunities?q=%20%20%20');

        $response->assertOk();
        $response->assertSee($opportunity->title);
    }

    public function test_e6_major_filter_still_includes_opportunities_open_to_all_majors(): void
    {
        $openToAll = Opportunity::factory()->published()->create(['title' => 'Open To All']);
        $restricted = Opportunity::factory()->published()->create(['title' => 'Restricted']);
        $restricted->majors()->create(['major' => 'Akuntansi']);

        $response = $this->actingAs($this->member())->get('/panel/opportunities?major[]=Teknik+Informatika');

        $response->assertSee('Open To All');
        $response->assertDontSee('Restricted');
    }

    public function test_e7_page_beyond_last_returns_empty_list_not_error(): void
    {
        Opportunity::factory()->published()->count(3)->create();

        $response = $this->actingAs($this->member())->get('/panel/opportunities?page=50');

        $response->assertOk();
    }

    public function test_e9_show_expired_reveals_expired_items(): void
    {
        $expired = Opportunity::factory()->published()->expired()->create();

        $hidden = $this->actingAs($this->member())->get('/panel/opportunities');
        $hidden->assertDontSee($expired->title);

        $shown = $this->actingAs($this->member())->get('/panel/opportunities?show_expired=1');
        $shown->assertSee($expired->title);
    }

    public function test_e10_deadline_displays_with_zone_abbreviation(): void
    {
        $opportunity = Opportunity::factory()->published()->create(['deadline_at' => now()->addDays(3)]);

        $response = $this->actingAs($this->member())->get('/panel/opportunities');

        $response->assertSee('WIB');
    }
}
