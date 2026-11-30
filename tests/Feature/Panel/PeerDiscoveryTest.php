<?php

namespace Tests\Feature\Panel;

use App\Models\Interest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeerDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function member(array $attrs = []): User
    {
        $user = User::factory()->create($attrs);
        $user->assignRole('member');

        return $user;
    }

    public function test_p1_peer_visible_users_sharing_major_or_interest_appear(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $peer = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true]);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertOk();
        $response->assertSee($peer->name);
    }

    public function test_p2_cards_show_name_major_year_and_shared_interests_contact_only_with_consent(): void
    {
        $interest = Interest::first();
        $viewer = $this->member();
        $viewer->interests()->attach($interest->id);

        $peer = $this->member([
            'peer_visible' => true,
            'year_of_study' => 3,
            'contact_consent' => true,
            'contact_method' => '0812-xxxx-xxxx',
        ]);
        $peer->interests()->attach($interest->id);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertSee($peer->name);
        $response->assertSee('0812-xxxx-xxxx');
    }

    public function test_p2_contact_hidden_without_consent(): void
    {
        $interest = Interest::first();
        $viewer = $this->member();
        $viewer->interests()->attach($interest->id);

        $peer = $this->member(['peer_visible' => true, 'contact_consent' => false, 'contact_method' => '0812-secret']);
        $peer->interests()->attach($interest->id);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertDontSee('0812-secret');
    }

    public function test_n1_peer_visible_false_never_appears(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $hidden = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => false, 'name' => 'Hidden Student']);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertDontSee('Hidden Student');
    }

    public function test_n2_a_user_never_sees_themselves(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true]);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertOk();
        // Only one other matching user would show "Same major"/shared-interest badges, and the
        // viewer themselves is the only match candidate here, so the list must come back empty.
        $response->assertSee(__('peers.empty_title'));
    }

    public function test_n3_response_never_includes_other_users_email(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $peer = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true, 'email' => 'secret-email@test.id']);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertDontSee('secret-email@test.id');
    }

    public function test_n4_user_without_peers_view_permission_gets_403(): void
    {
        // Spatie permissions are additive (role grant + direct grant); there's no "deny" lever on
        // a user who has the `member` role, since that role itself grants peers.view. To test the
        // gate honestly, create a role that genuinely lacks the permission and use that instead.
        $noPeersRole = \Spatie\Permission\Models\Role::create(['name' => 'no-peers-role', 'guard_name' => 'web']);
        $viewer = User::factory()->create();
        $viewer->assignRole($noPeersRole);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertForbidden();
    }

    public function test_e1_no_matches_shows_empty_state_inviting_visibility_or_interests(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertSee(__('peers.empty_title'));
    }

    public function test_e2_user_with_no_major_and_no_interests_is_asked_to_complete_profile(): void
    {
        $viewer = $this->member(['major' => null]);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertSee(__('peers.needs_profile_title'));
    }

    public function test_e3_turning_visibility_off_removes_user_immediately(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $peer = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true, 'name' => 'Visible Then Hidden']);

        $this->actingAs($viewer)->get('/panel/peers')->assertSee('Visible Then Hidden');

        $peer->update(['peer_visible' => false]);

        $this->actingAs($viewer)->get('/panel/peers')->assertDontSee('Visible Then Hidden');
    }

    public function test_e5_soft_deleted_users_never_appear(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $peer = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true, 'name' => 'Deleted Student']);
        $peer->delete();

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertDontSee('Deleted Student');
    }

    public function test_e5_deactivated_users_never_appear(): void
    {
        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $peer = $this->member([
            'major' => 'Teknik Informatika', 'peer_visible' => true,
            'name' => 'Deactivated Student', 'deactivated_at' => now(),
        ]);

        $response = $this->actingAs($viewer)->get('/panel/peers');

        $response->assertDontSee('Deactivated Student');
    }

    public function test_p3_sorted_by_shared_interest_count_then_same_major(): void
    {
        $interestA = Interest::factory()->create();
        $interestB = Interest::factory()->create();

        $viewer = $this->member(['major' => 'Teknik Informatika']);
        $viewer->interests()->attach([$interestA->id, $interestB->id]);

        $twoShared = $this->member(['major' => 'Akuntansi', 'peer_visible' => true, 'name' => 'Two Shared']);
        $twoShared->interests()->attach([$interestA->id, $interestB->id]);

        $oneSharedSameMajor = $this->member(['major' => 'Teknik Informatika', 'peer_visible' => true, 'name' => 'One Shared Same Major']);
        $oneSharedSameMajor->interests()->attach([$interestA->id]);

        $response = $this->actingAs($viewer)->get('/panel/peers');
        $content = $response->getContent();

        $this->assertLessThan(strpos($content, 'One Shared Same Major'), strpos($content, 'Two Shared'));
    }
}
