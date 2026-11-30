<?php

namespace Tests\Feature\Panel;

use App\Models\Opportunity;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuggestedResourceTest extends TestCase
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

    private function moderator(): User
    {
        $user = User::factory()->create();
        $user->assignRole('moderator');

        return $user;
    }

    public function test_p1_member_suggests_link_then_moderator_approves_and_it_shows(): void
    {
        $opportunity = Opportunity::factory()->published()->create();
        $member = $this->member();

        $this->actingAs($member)->post("/panel/opportunities/{$opportunity->id}/resources", [
            'title' => 'Panduan Pendaftaran',
            'type' => 'link',
            'url' => 'https://example.test/panduan',
        ])->assertRedirect();

        $resource = Resource::first();
        $this->assertSame('pending', $resource->status);

        $this->actingAs($this->moderator())->post("/panel/moderation/resources/{$resource->id}/approve")
            ->assertRedirect();

        $this->assertSame('published', $resource->refresh()->status);

        $response = $this->actingAs($member)->get("/panel/opportunities/{$opportunity->id}");
        $response->assertSee('Panduan Pendaftaran');
    }

    public function test_p1_member_suggests_note(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($this->member())->post("/panel/opportunities/{$opportunity->id}/resources", [
            'title' => 'Catatan Pribadi',
            'type' => 'note',
            'body' => 'Isi catatan.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('resources', ['title' => 'Catatan Pribadi', 'type' => 'note', 'status' => 'pending']);
    }

    public function test_n1_non_http_url_is_rejected(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($this->member())
            ->from("/panel/opportunities/{$opportunity->id}")
            ->post("/panel/opportunities/{$opportunity->id}/resources", [
                'title' => 'Bad Link',
                'type' => 'link',
                'url' => 'javascript:alert(1)',
            ]);

        $response->assertSessionHasErrors('url');
    }

    public function test_n1_empty_note_is_rejected(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($this->member())
            ->from("/panel/opportunities/{$opportunity->id}")
            ->post("/panel/opportunities/{$opportunity->id}/resources", [
                'title' => 'Empty Note',
                'type' => 'note',
                'body' => '',
            ]);

        $response->assertSessionHasErrors('body');
    }

    public function test_n2_without_resources_suggest_permission_gets_403(): void
    {
        $noSuggestRole = \Spatie\Permission\Models\Role::create(['name' => 'no-suggest-role', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($noSuggestRole);

        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($user)->post("/panel/opportunities/{$opportunity->id}/resources", [
            'title' => 'X', 'type' => 'link', 'url' => 'https://example.test',
        ]);

        $response->assertForbidden();
    }

    public function test_e1_same_url_on_same_opportunity_is_rejected_as_duplicate(): void
    {
        $opportunity = Opportunity::factory()->published()->create();
        $member = $this->member();

        $this->actingAs($member)->post("/panel/opportunities/{$opportunity->id}/resources", [
            'title' => 'First', 'type' => 'link', 'url' => 'https://example.test/same',
        ]);

        $response = $this->actingAs($member)
            ->from("/panel/opportunities/{$opportunity->id}")
            ->post("/panel/opportunities/{$opportunity->id}/resources", [
                'title' => 'Second', 'type' => 'link', 'url' => 'https://example.test/same',
            ]);

        $response->assertSessionHasErrors('url');
        $this->assertSame(1, Resource::where('url', 'https://example.test/same')->count());
    }

    public function test_e2_removing_a_shared_resource_hides_it_from_all_linked_opportunities_keeping_history(): void
    {
        $resource = Resource::factory()->create(['title' => 'Shared Resource']);
        $opportunityA = Opportunity::factory()->published()->create();
        $opportunityB = Opportunity::factory()->published()->create();
        $opportunityA->resources()->attach($resource);
        $opportunityB->resources()->attach($resource);

        $this->actingAs($this->moderator())->delete("/panel/moderation/resources/{$resource->id}")
            ->assertRedirect();

        $member = $this->member();
        $this->actingAs($member)->get("/panel/opportunities/{$opportunityA->id}")->assertDontSee('Shared Resource');
        $this->actingAs($member)->get("/panel/opportunities/{$opportunityB->id}")->assertDontSee('Shared Resource');

        // History preserved: the row and its opportunity links still exist, just status=removed.
        $this->assertDatabaseHas('resources', ['id' => $resource->id, 'status' => 'removed']);
        $this->assertDatabaseHas('opportunity_resource', ['resource_id' => $resource->id, 'opportunity_id' => $opportunityA->id]);
        $this->assertDatabaseHas('opportunity_resource', ['resource_id' => $resource->id, 'opportunity_id' => $opportunityB->id]);
    }
}
