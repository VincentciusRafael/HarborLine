<?php

namespace Tests\Feature\Panel;

use App\Models\LlmSetting;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function superadmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('superadmin');

        return $user;
    }

    private function member(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');

        return $user;
    }

    public function test_superadmin_can_update_platform_settings(): void
    {
        $response = $this->actingAs($this->superadmin())->put('/panel/settings', [
            'platform_name' => 'Harborline Pilot',
            'password_min_length' => 10,
            'default_timezone' => 'Asia/Jakarta',
        ]);

        $response->assertRedirect();
        $this->assertSame('Harborline Pilot', PlatformSetting::current()->platform_name);
        $this->assertSame(10, PlatformSetting::current()->password_min_length);
    }

    public function test_non_superadmin_cannot_access_settings(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/settings');

        $response->assertForbidden();
    }

    public function test_password_min_length_setting_is_enforced_on_invitation_accept(): void
    {
        PlatformSetting::current()->update(['password_min_length' => 12]);

        $user = User::factory()->create();
        $user->assignRole('member');
        $token = \App\Models\Invitation::issueFor($user);

        $response = $this->post("/invitation/{$token}", [
            'password' => 'short123', // 8 chars, now below the configured minimum of 12
            'password_confirmation' => 'short123',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_maintenance_mode_blocks_non_superadmin_but_not_superadmin(): void
    {
        PlatformSetting::current()->update(['maintenance_mode' => true]);

        $this->actingAs($this->superadmin())->get('/panel')->assertOk();
        $this->actingAs($this->member())->get('/panel')->assertStatus(503);
    }

    public function test_maintenance_mode_still_allows_login_page(): void
    {
        PlatformSetting::current()->update(['maintenance_mode' => true]);

        $this->get('/login')->assertOk();
    }

    public function test_superadmin_can_update_llm_settings_with_masked_key_on_reload(): void
    {
        $superadmin = $this->superadmin();

        $this->actingAs($superadmin)->put('/panel/settings/llm', [
            'provider' => 'openai',
            'mode' => 'cloud',
            'api_key' => 'sk-test-secret-key',
            'model_name' => 'gpt-test',
        ])->assertRedirect();

        $llm = LlmSetting::current();
        $this->assertSame('sk-test-secret-key', $llm->api_key);

        $response = $this->actingAs($superadmin)->get('/panel/settings');
        $response->assertDontSee('sk-test-secret-key');
        $response->assertSee('••••••••');
    }

    public function test_blank_api_key_on_llm_update_does_not_clear_stored_key(): void
    {
        $superadmin = $this->superadmin();
        LlmSetting::current()->update(['api_key' => 'original-key', 'mode' => 'cloud']);

        $this->actingAs($superadmin)->put('/panel/settings/llm', [
            'mode' => 'cloud',
            'model_name' => 'gpt-updated',
        ]);

        $this->assertSame('original-key', LlmSetting::current()->api_key);
        $this->assertSame('gpt-updated', LlmSetting::current()->model_name);
    }

    public function test_audit_log_records_settings_updates(): void
    {
        $superadmin = $this->superadmin();

        $this->actingAs($superadmin)->put('/panel/settings', ['password_min_length' => 9]);

        $response = $this->actingAs($superadmin)->get('/panel/audit-log');
        $response->assertOk();
        $this->assertDatabaseHas('activity_log', ['description' => 'settings.updated']);
    }

    public function test_non_superadmin_cannot_access_audit_log(): void
    {
        $response = $this->actingAs($this->member())->get('/panel/audit-log');

        $response->assertForbidden();
    }
}
