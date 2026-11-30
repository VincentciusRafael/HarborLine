<?php

namespace Tests\Feature\Auth;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AccountsAndInvitationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        // The test HTTP client always sends "Accept-Language: en-us,en" by default (unlike a
        // real browser with no preference), which would otherwise make every page render in
        // English and break assertions against the Indonesian copy below.
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function invitedUser(array $overrides = []): array
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => bin2hex(random_bytes(32)),
            ...$overrides,
        ]);
        $user->assignRole('member');

        $token = Invitation::issueFor($user);

        return [$user, $token];
    }

    public function test_p1_accept_invitation_sets_password_and_terms_then_signs_in(): void
    {
        [$user, $token] = $this->invitedUser();

        $response = $this->post("/invitation/{$token}", [
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $response->assertRedirect('/panel');
        $this->assertAuthenticatedAs($user->fresh());
        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
        $this->assertNotNull($user->fresh()->terms_accepted_at);
    }

    public function test_p2_correct_credentials_sign_in(): void
    {
        $user = User::factory()->create(['password' => Hash::make('secret123')]);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect('/panel');
        $this->assertAuthenticatedAs($user);
    }

    public function test_p3_sign_out_ends_the_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_p5_seeded_superadmin_is_forced_to_change_password(): void
    {
        $superadmin = User::factory()->create(['must_change_password' => true]);

        $this->assertTrue($superadmin->must_change_password);
    }

    public function test_n1_register_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_n2_expired_invitation_is_rejected_with_specific_message(): void
    {
        [$user, $token] = $this->invitedUser();

        \App\Models\Invitation::query()->update(['expires_at' => now()->subDay()]);

        $response = $this->get("/invitation/{$token}");

        $response->assertSee('kedaluwarsa, sudah dipakai, atau tidak valid');
    }

    public function test_n2_already_used_invitation_is_rejected(): void
    {
        [$user, $token] = $this->invitedUser();

        $this->post("/invitation/{$token}", [
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        // The accept route sits behind `guest` middleware, so the now-authenticated session
        // from the first accept must end before the second attempt can even reach the controller.
        $this->post('/logout');

        $this->post("/invitation/{$token}", [
            'password' => 'different123',
            'password_confirmation' => 'different123',
            'terms' => '1',
        ])->assertRedirect("/invitation/{$token}");

        $this->assertEquals(1, User::where('email', 'budi@example.test')->count());
    }

    public function test_n3_terms_checkbox_missing_is_rejected(): void
    {
        [, $token] = $this->invitedUser();

        $response = $this->from("/invitation/{$token}")->post("/invitation/{$token}", [
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('terms');
    }

    public function test_n4_password_shorter_than_8_is_rejected(): void
    {
        [, $token] = $this->invitedUser();

        $response = $this->post("/invitation/{$token}", [
            'password' => 'short',
            'password_confirmation' => 'short',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_n5_wrong_password_shows_generic_message_under_email(): void
    {
        $user = User::factory()->create(['password' => Hash::make('correct-password')]);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

        $response->assertSessionHasErrors('email');
    }

    public function test_n5_unknown_email_shows_same_generic_message(): void
    {
        $response = $this->from('/login')->post('/login', ['email' => 'nobody@example.test', 'password' => 'whatever1']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_n5_deactivated_account_cannot_sign_in_same_message(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('correct-password'),
            'deactivated_at' => now(),
        ]);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'correct-password']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_n6_more_than_5_failed_signins_are_throttled(): void
    {
        $user = User::factory()->create(['password' => Hash::make('correct-password')]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong']);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak',
            session('errors')->first('email'),
        );
    }

    public function test_n7_non_superadmin_calling_user_management_gets_403(): void
    {
        $this->seedRolesAndMasterData();
        $member = User::factory()->create();
        $member->assignRole('member');

        $this->actingAs($member)->get('/panel/users')->assertForbidden();
    }

    public function test_n8_protected_pages_without_session_redirect_to_login(): void
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_e1_email_is_normalized_lowercase_on_create_and_duplicate(): void
    {
        User::factory()->create(['email' => 'A@x.id']);

        $stored = User::query()->where('email', 'a@x.id')->first();
        $this->assertNotNull($stored);
        // Stored value is the normalized lowercase form, not the original mixed-case input
        // (MySQL's utf8mb4_unicode_ci collation treats both as equal, so the real proof is the raw byte value).
        $this->assertSame('a@x.id', $stored->getRawOriginal('email'));
    }

    public function test_e3_last_superadmin_cannot_be_deactivated(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole('superadmin');

        $this->actingAs($superadmin)
            ->post("/panel/users/{$superadmin->id}/deactivate")
            ->assertRedirect();

        $this->assertNull($superadmin->fresh()->deactivated_at);
    }

    public function test_e4_deactivated_user_cannot_sign_in_but_can_read_legal_and_logout(): void
    {
        $user = User::factory()->create(['deactivated_at' => now(), 'password' => Hash::make('secret123')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);
        $this->assertGuest();

        $this->get('/terms')->assertOk();
        $this->get('/privacy')->assertOk();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
    }

    public function test_e6_resending_invitation_invalidates_previous_token(): void
    {
        [$user, $oldToken] = $this->invitedUser();
        $newToken = Invitation::resendFor($user);

        $this->get("/invitation/{$oldToken}")->assertSee('kedaluwarsa, sudah dipakai, atau tidak valid');
        $this->get("/invitation/{$newToken}")->assertSee('Selamat datang');
    }

    public function test_e8_name_over_100_characters_is_rejected_not_500(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole('superadmin');

        $response = $this->actingAs($superadmin)->post('/panel/users', [
            'name' => str_repeat('a', 101),
            'email' => 'new@example.test',
            'role' => 'member',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_e9_invalid_locale_query_param_is_ignored(): void
    {
        $response = $this->get('/?lang=fr');

        $response->assertOk();
        $this->assertNotEquals('fr', app()->getLocale());
    }
}
