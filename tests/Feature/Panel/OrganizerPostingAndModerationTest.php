<?php

namespace Tests\Feature\Panel;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizerPostingAndModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function organizer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('organizer');

        return $user;
    }

    private function moderator(): User
    {
        $user = User::factory()->create();
        $user->assignRole('moderator');

        return $user;
    }

    private function member(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');

        return $user;
    }

    private function validPayload(array $overrides = []): array
    {
        return [
            'title' => 'Beasiswa Prestasi',
            'description' => 'Deskripsi beasiswa.',
            'category' => 'scholarship',
            'deadline_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            ...$overrides,
        ];
    }

    public function test_p1_organizer_creates_opportunity_as_pending(): void
    {
        $organizer = $this->organizer();

        $response = $this->actingAs($organizer)->post('/panel/opportunities', $this->validPayload());

        $response->assertRedirect('/panel/opportunities/mine');
        $this->assertDatabaseHas('opportunities', [
            'title' => 'Beasiswa Prestasi',
            'organizer_id' => $organizer->id,
            'status' => 'pending',
        ]);
    }

    public function test_p2_moderator_approves_and_it_appears_in_feed(): void
    {
        $organizer = $this->organizer();
        $this->actingAs($organizer)->post('/panel/opportunities', $this->validPayload());
        $opportunity = Opportunity::first();

        $moderator = $this->moderator();
        $this->actingAs($moderator)->post("/panel/moderation/opportunities/{$opportunity->id}/approve")
            ->assertRedirect();

        $this->assertSame('published', $opportunity->refresh()->status);

        $member = $this->member();
        $this->actingAs($member)->get('/panel/opportunities')->assertSee('Beasiswa Prestasi');
    }

    public function test_p3_editing_title_on_published_opportunity_reverts_to_pending(): void
    {
        $organizer = $this->organizer();
        $opportunity = Opportunity::factory()->published()->create(['organizer_id' => $organizer->id, 'title' => 'Original Title']);

        $response = $this->actingAs($organizer)->put("/panel/opportunities/{$opportunity->id}", $this->validPayload([
            'title' => 'Changed Title',
            'deadline_at' => $opportunity->deadline_at->format('Y-m-d\TH:i'),
        ]));

        $response->assertRedirect();
        $this->assertSame('pending', $opportunity->refresh()->status);
    }

    public function test_p3_editing_unrelated_field_on_published_stays_published(): void
    {
        $organizer = $this->organizer();
        $opportunity = Opportunity::factory()->published()->create([
            'organizer_id' => $organizer->id,
            'title' => 'Stable Title',
            'source_url' => 'https://example.test/original',
        ]);

        $response = $this->actingAs($organizer)->put("/panel/opportunities/{$opportunity->id}", $this->validPayload([
            'title' => 'Stable Title',
            'deadline_at' => $opportunity->deadline_at->format('Y-m-d\TH:i'),
            'source_url' => 'https://example.test/original',
            'location' => 'Aula Kampus',
        ]));

        $response->assertRedirect();
        $this->assertSame('published', $opportunity->refresh()->status);
    }

    public function test_n1_member_creating_gets_403(): void
    {
        $response = $this->actingAs($this->member())->post('/panel/opportunities', $this->validPayload());

        $response->assertForbidden();
    }

    public function test_n2_organizer_editing_another_organizers_post_gets_403(): void
    {
        $owner = $this->organizer();
        $other = $this->organizer();
        $opportunity = Opportunity::factory()->create(['organizer_id' => $owner->id]);

        $response = $this->actingAs($other)->put("/panel/opportunities/{$opportunity->id}", $this->validPayload());

        $response->assertForbidden();
    }

    public function test_n3_missing_required_fields_rejected_under_fields(): void
    {
        $response = $this->actingAs($this->organizer())->from('/panel/opportunities/create')->post('/panel/opportunities', [
            'category' => 'scholarship',
        ]);

        $response->assertSessionHasErrors(['title', 'description']);
    }

    public function test_n4_title_over_150_is_rejected(): void
    {
        $response = $this->actingAs($this->organizer())->from('/panel/opportunities/create')->post('/panel/opportunities', $this->validPayload([
            'title' => str_repeat('a', 151),
        ]));

        $response->assertSessionHasErrors('title');
    }

    public function test_n4_description_over_5000_is_rejected(): void
    {
        $response = $this->actingAs($this->organizer())->from('/panel/opportunities/create')->post('/panel/opportunities', $this->validPayload([
            'description' => str_repeat('a', 5001),
        ]));

        $response->assertSessionHasErrors('description');
    }

    public function test_n5_rejection_requires_a_reason(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->moderator())
            ->from('/panel/moderation')
            ->post("/panel/moderation/opportunities/{$opportunity->id}/reject", []);

        $response->assertSessionHasErrors('reason');
    }

    public function test_n6_non_moderator_approving_gets_403(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->member())->post("/panel/moderation/opportunities/{$opportunity->id}/approve");

        $response->assertForbidden();
    }

    public function test_n6_non_moderator_rejecting_gets_403(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->organizer())
            ->post("/panel/moderation/opportunities/{$opportunity->id}/reject", ['reason' => 'x']);

        $response->assertForbidden();
    }

    public function test_e1_deadline_in_the_past_on_creation_is_rejected(): void
    {
        $response = $this->actingAs($this->organizer())->from('/panel/opportunities/create')->post('/panel/opportunities', $this->validPayload([
            'deadline_at' => now()->subDay()->format('Y-m-d\TH:i'),
        ]));

        $response->assertSessionHasErrors('deadline_at');
    }

    public function test_e2_scholarship_requires_deadline(): void
    {
        $response = $this->actingAs($this->organizer())->from('/panel/opportunities/create')->post('/panel/opportunities', $this->validPayload([
            'category' => 'scholarship',
            'deadline_at' => null,
        ]));

        $response->assertSessionHasErrors('deadline_at');
    }

    public function test_e2_event_may_omit_deadline_and_have_event_start_after_it(): void
    {
        $response = $this->actingAs($this->organizer())->post('/panel/opportunities', [
            'title' => 'Seminar Karir',
            'description' => 'Deskripsi acara.',
            'category' => 'event',
            'event_start_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect('/panel/opportunities/mine');
        $this->assertDatabaseHas('opportunities', ['title' => 'Seminar Karir', 'deadline_at' => null]);
    }

    public function test_e3_near_duplicate_rejected_with_link_to_existing(): void
    {
        $organizer = $this->organizer();
        $payload = $this->validPayload();
        $this->actingAs($organizer)->post('/panel/opportunities', $payload);

        $response = $this->actingAs($organizer)->from('/panel/opportunities/create')->post('/panel/opportunities', $payload);

        $response->assertSessionHasErrors('title');
        $this->assertSame(1, Opportunity::count());
    }

    public function test_e4_approving_an_already_published_post_is_idempotent(): void
    {
        $opportunity = Opportunity::factory()->published()->create();
        $moderator = $this->moderator();

        $response = $this->actingAs($moderator)->post("/panel/moderation/opportunities/{$opportunity->id}/approve");

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertSame('published', $opportunity->refresh()->status);
    }

    public function test_e4_approving_a_rejected_post_requires_edit_first(): void
    {
        $opportunity = Opportunity::factory()->rejected()->create();
        $moderator = $this->moderator();

        $response = $this->actingAs($moderator)->post("/panel/moderation/opportunities/{$opportunity->id}/approve");

        $response->assertRedirect();
        $response->assertSessionHasErrors();
        $this->assertSame('rejected', $opportunity->refresh()->status);
    }

    public function test_e5_concurrent_approve_and_reject_the_later_one_is_refused(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();
        $moderator = $this->moderator();

        // Simulate the race: approve wins first (status flips to published outside this
        // request's original "pending" snapshot), then a reject attempt against the same
        // once-pending opportunity must be refused by the status-precondition update.
        $this->actingAs($moderator)->post("/panel/moderation/opportunities/{$opportunity->id}/approve");

        $response = $this->actingAs($moderator)
            ->post("/panel/moderation/opportunities/{$opportunity->id}/reject", ['reason' => 'too late']);

        $response->assertSessionHasErrors();
        $this->assertSame('published', $opportunity->refresh()->status);
    }

    public function test_e6_organizer_account_deleted_published_posts_stay_published(): void
    {
        $organizer = $this->organizer();
        $opportunity = Opportunity::factory()->published()->create(['organizer_id' => $organizer->id]);
        $organizer->delete();

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertOk();
        $this->assertSame('published', $opportunity->refresh()->status);
    }

    public function test_e8_reject_requires_server_side_reason_not_just_client_confirmation(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->moderator())
            ->from('/panel/moderation')
            ->post("/panel/moderation/opportunities/{$opportunity->id}/reject", ['reason' => '']);

        $response->assertSessionHasErrors('reason');
        $this->assertSame('pending', $opportunity->refresh()->status);
    }
}
