<?php

namespace Tests\Feature\Panel;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SavedOpportunityTest extends TestCase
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

    public function test_p1_save_and_unsave_work(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->create();

        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}")->assertRedirect();
        $this->assertDatabaseHas('saved_opportunities', ['user_id' => $user->id, 'opportunity_id' => $opportunity->id]);

        $this->actingAs($user)->delete("/panel/saved/{$opportunity->id}")->assertRedirect();
        $this->assertDatabaseMissing('saved_opportunities', ['user_id' => $user->id, 'opportunity_id' => $opportunity->id]);
    }

    public function test_p2_saved_list_sorted_by_nearest_deadline(): void
    {
        $user = $this->member();
        $far = Opportunity::factory()->published()->create(['title' => 'Far', 'deadline_at' => now()->addDays(30)]);
        $near = Opportunity::factory()->published()->create(['title' => 'Near', 'deadline_at' => now()->addDays(2)]);

        $user->savedOpportunities()->attach([$far->id, $near->id]);

        $response = $this->actingAs($user)->get('/panel/saved');

        $response->assertOk();
        $content = $response->getContent();
        $this->assertLessThan(strpos($content, 'Far'), strpos($content, 'Near'));
    }

    public function test_n1_saving_missing_opportunity_returns_404(): void
    {
        $response = $this->actingAs($this->member())->put('/panel/saved/999999');

        $response->assertNotFound();
    }

    public function test_n1_saving_non_published_opportunity_returns_404(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->member())->put("/panel/saved/{$opportunity->id}");

        $response->assertNotFound();
    }

    public function test_n2_saving_without_session_redirects_to_login(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->put("/panel/saved/{$opportunity->id}");

        $response->assertRedirect('/login');
    }

    public function test_e1_saving_twice_is_idempotent_one_row(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->create();

        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}");
        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}");

        $this->assertSame(1, DB::table('saved_opportunities')
            ->where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->count());
    }

    public function test_e1_unsaving_something_not_saved_is_not_an_error(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($user)->delete("/panel/saved/{$opportunity->id}");

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    public function test_e2_saved_opportunity_that_expires_stays_listed_as_ended(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->expired()->create(['title' => 'Expired Saved']);
        $user->savedOpportunities()->attach($opportunity->id);

        $response = $this->actingAs($user)->get('/panel/saved');

        $response->assertSee('Expired Saved');
        $response->assertSee(__('opportunities.deadline_ended'));
    }

    public function test_e2_saved_opportunity_that_becomes_archived_shows_no_longer_available(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->create(['title' => 'Will Archive']);
        $user->savedOpportunities()->attach($opportunity->id);
        $opportunity->update(['status' => 'archived']);

        $response = $this->actingAs($user)->get('/panel/saved');

        $response->assertSee('Will Archive');
        $response->assertSee(__('opportunities.saved_status_unavailable'));
    }

    public function test_e3_rapid_double_click_ends_in_consistent_state_no_duplicate_rows(): void
    {
        $user = $this->member();
        $opportunity = Opportunity::factory()->published()->create();

        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}");
        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}");
        $this->actingAs($user)->put("/panel/saved/{$opportunity->id}");

        $this->assertSame(1, DB::table('saved_opportunities')
            ->where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->count());
    }
}
