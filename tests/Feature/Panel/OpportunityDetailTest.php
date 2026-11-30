<?php

namespace Tests\Feature\Panel;

use App\Models\Opportunity;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityDetailTest extends TestCase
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

    public function test_p1_detail_shows_core_fields_and_resources(): void
    {
        $organizer = User::factory()->create(['name' => 'Himpunan Mahasiswa']);
        $opportunity = Opportunity::factory()->published()->create([
            'title' => 'Beasiswa Unggulan',
            'organizer_id' => $organizer->id,
            'source_url' => 'https://example.test/info',
        ]);
        $resource = Resource::factory()->create(['title' => 'Panduan Pendaftaran']);
        $opportunity->resources()->attach($resource);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertOk();
        $response->assertSee('Beasiswa Unggulan');
        $response->assertSee('Himpunan Mahasiswa');
        $response->assertSee('Panduan Pendaftaran');
    }

    public function test_p2_external_links_open_in_new_tab_with_noopener(): void
    {
        $opportunity = Opportunity::factory()->published()->create(['source_url' => 'https://example.test/info']);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertSee('rel="noopener noreferrer"', false);
        $response->assertSee('target="_blank"', false);
    }

    public function test_n1_unknown_id_returns_404(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/opportunities/999999');

        $response->assertNotFound();
    }

    public function test_n2_non_published_returns_404_for_members(): void
    {
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertNotFound();
    }

    public function test_n2_non_published_is_visible_to_its_organizer(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $opportunity = Opportunity::factory()->pending()->create(['organizer_id' => $organizer->id]);

        $response = $this->actingAs($organizer)->get("/panel/opportunities/{$opportunity->id}");

        $response->assertOk();
    }

    public function test_n2_non_published_is_visible_to_moderators(): void
    {
        $moderator = User::factory()->create();
        $moderator->assignRole('moderator');
        $opportunity = Opportunity::factory()->pending()->create();

        $response = $this->actingAs($moderator)->get("/panel/opportunities/{$opportunity->id}");

        $response->assertOk();
    }

    public function test_n3_pending_resources_are_hidden_from_members(): void
    {
        $opportunity = Opportunity::factory()->published()->create();
        $pendingResource = Resource::factory()->pending()->create(['title' => 'Belum Disetujui']);
        $opportunity->resources()->attach($pendingResource);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertDontSee('Belum Disetujui');
    }

    public function test_e1_no_resources_shows_empty_state(): void
    {
        $opportunity = Opportunity::factory()->published()->create();

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertSee(__('opportunities.detail_no_resources'));
    }

    public function test_e2_javascript_source_url_is_never_rendered_as_a_link(): void
    {
        $opportunity = Opportunity::factory()->published()->create(['source_url' => 'javascript:alert(1)']);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertDontSee('javascript:alert', false);
    }

    public function test_e2_http_and_https_source_urls_render_as_links(): void
    {
        $opportunity = Opportunity::factory()->published()->create(['source_url' => 'https://example.test/x']);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertSee('https://example.test/x', false);
    }

    public function test_e4_resource_linked_to_many_opportunities_shows_under_each_without_duplication(): void
    {
        $resource = Resource::factory()->create(['title' => 'Materi Bersama']);
        $opportunityA = Opportunity::factory()->published()->create();
        $opportunityB = Opportunity::factory()->published()->create();
        $opportunityA->resources()->attach($resource);
        $opportunityB->resources()->attach($resource);

        $member = $this->member();
        $responseA = $this->actingAs($member)->get("/panel/opportunities/{$opportunityA->id}");
        $responseB = $this->actingAs($member)->get("/panel/opportunities/{$opportunityB->id}");

        $responseA->assertSee('Materi Bersama');
        $responseB->assertSee('Materi Bersama');
        $this->assertSame(1, substr_count($responseA->getContent(), 'Materi Bersama'));
    }

    public function test_organizer_unavailable_shown_when_organizer_account_is_gone(): void
    {
        $opportunity = Opportunity::factory()->published()->create(['organizer_id' => null]);

        $response = $this->actingAs($this->member())->get("/panel/opportunities/{$opportunity->id}");

        $response->assertSee(__('opportunities.detail_organizer_unavailable'));
    }
}
