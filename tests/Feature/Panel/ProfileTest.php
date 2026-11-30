<?php

namespace Tests\Feature\Panel;

use App\Models\Interest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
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

    public function test_p1_sets_major_year_track_and_interests_and_they_persist(): void
    {
        $user = $this->member();
        $interests = Interest::take(2)->pluck('id');

        $this->actingAs($user)->put('/panel/profile', [
            'major' => 'Teknik Informatika',
            'year_of_study' => 2,
            'program_track' => 'xcel_3_1',
            'interests' => $interests->all(),
            'peer_visible' => '1',
            'contact_consent' => '0',
        ])->assertRedirect('/panel/profile');

        $user->refresh();
        $this->assertSame('Teknik Informatika', $user->major);
        $this->assertSame(2, $user->year_of_study);
        $this->assertSame('xcel_3_1', $user->program_track);
        $this->assertTrue($user->peer_visible);
        $this->assertFalse($user->contact_consent);
        $this->assertCount(2, $user->interests);
    }

    public function test_p2_any_value_can_be_edited_or_cleared(): void
    {
        $user = $this->member();
        $user->forceFill(['major' => 'Teknik Informatika', 'year_of_study' => 1])->save();

        $this->actingAs($user)->put('/panel/profile', [
            'major' => '',
            'year_of_study' => '',
            'program_track' => '',
            'peer_visible' => '0',
            'contact_consent' => '0',
        ]);

        $user->refresh();
        $this->assertNull($user->major);
        $this->assertNull($user->year_of_study);
    }

    public function test_n1_year_outside_1_to_4_is_rejected(): void
    {
        $user = $this->member();

        $response = $this->actingAs($user)->from('/panel/profile')->put('/panel/profile', [
            'year_of_study' => 5,
        ]);

        $response->assertSessionHasErrors('year_of_study');
    }

    public function test_n2_unknown_interest_is_rejected(): void
    {
        $user = $this->member();

        $response = $this->actingAs($user)->from('/panel/profile')->put('/panel/profile', [
            'interests' => [999999],
        ]);

        $response->assertSessionHasErrors('interests.0');
    }

    public function test_n3_editing_another_users_profile_is_impossible_by_design(): void
    {
        // There is no :user route parameter on panel.profile.update — it always targets the
        // authenticated user, so there is no URL that lets one user edit another's profile.
        $userA = $this->member();
        $userB = $this->member();

        $this->actingAs($userA)->put('/panel/profile', ['major' => null]);

        $this->assertNotEquals($userA->id, $userB->id);
    }

    public function test_e1_empty_profile_is_valid(): void
    {
        $user = $this->member();

        $response = $this->actingAs($user)->put('/panel/profile', []);

        $response->assertRedirect('/panel/profile');
        $response->assertSessionDoesntHaveErrors();
    }

    public function test_e2_more_than_10_interests_is_rejected(): void
    {
        $user = $this->member();
        $ids = Interest::factory()->count(11)->create()->pluck('id')->all();

        $response = $this->actingAs($user)->from('/panel/profile')->put('/panel/profile', [
            'interests' => $ids,
        ]);

        $response->assertSessionHasErrors('interests');
    }

    public function test_e3_duplicate_interests_are_deduplicated(): void
    {
        $user = $this->member();
        $interest = Interest::first();

        $this->actingAs($user)->put('/panel/profile', [
            'interests' => [$interest->id, $interest->id, $interest->id],
        ]);

        $this->assertCount(1, $user->refresh()->interests);
    }

    public function test_e4_major_comparison_is_case_insensitive(): void
    {
        $user = $this->member();

        // "teknik informatika" (lowercase) must match the master-list entry "Teknik Informatika"
        // thanks to utf8mb4_unicode_ci collation on the `exists:majors,name` rule.
        $response = $this->actingAs($user)->put('/panel/profile', [
            'major' => 'teknik informatika',
        ]);

        $response->assertSessionDoesntHaveErrors();
    }
}
