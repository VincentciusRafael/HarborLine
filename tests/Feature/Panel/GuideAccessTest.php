<?php

namespace Tests\Feature\Panel;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndMasterData();
        $this->withHeaders(['Accept-Language' => 'id']);
    }

    private function userWith(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_superadmin_sees_audit_log_and_maintenance_topics(): void
    {
        $response = $this->actingAs($this->userWith('superadmin'))->get('/panel/guides');

        $response->assertOk();
        $response->assertSee('Membaca Log Aktivitas');
        $response->assertSee('Mode Maintenance');
    }

    public function test_member_does_not_see_superadmin_only_topics(): void
    {
        $response = $this->actingAs($this->userWith('member'))->get('/panel/guides');

        $response->assertOk();
        $response->assertDontSee('Membaca Log Aktivitas');
        $response->assertDontSee('Mode Maintenance');
    }

    public function test_member_gets_404_for_superadmin_only_topic_url(): void
    {
        $this->actingAs($this->userWith('member'))->get('/panel/guides/audit-log')->assertNotFound();
        $this->actingAs($this->userWith('member'))->get('/panel/guides/maintenance')->assertNotFound();
    }

    public function test_superadmin_can_open_new_topics(): void
    {
        $admin = $this->userWith('superadmin');

        $this->actingAs($admin)->get('/panel/guides/audit-log')->assertOk();
        $this->actingAs($admin)->get('/panel/guides/maintenance')->assertOk();
    }
}
