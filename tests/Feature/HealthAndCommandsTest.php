<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Confession;
use App\Services\DatabaseHealthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HealthAndCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_safe_operational_status(): void
    {
        $response = $this->get(route('health'));

        $response->assertStatus(200)
            ->assertExactJson([
                'status' => 'ok',
                'service' => 'project-luna',
            ]);
    }

    public function test_health_endpoint_returns_503_without_leaking_details_when_database_fails(): void
    {
        $this->mock(DatabaseHealthService::class, function ($mock): void {
            $mock->shouldReceive('check')
                ->once()
                ->with(false)
                ->andReturn([
                    'connected' => false,
                    'driver' => 'mysql',
                    'tls_active' => null,
                    'tls_cipher' => null,
                    'tables' => [],
                ]);
        });

        $response = $this->get(route('health'));

        $response->assertStatus(503)
            ->assertExactJson([
                'status' => 'degraded',
                'service' => 'project-luna',
            ]);
    }

    public function test_init_confession_command_is_idempotent(): void
    {
        $this->artisan('luna:init-confession')->assertExitCode(0);
        $this->assertDatabaseCount('confessions', 1);

        $existing = Confession::query()->firstOrFail();
        $existing->update(['title' => 'Custom Existing Title']);

        // Second invocation must not overwrite existing production records
        $this->artisan('luna:init-confession')->assertExitCode(0);
        $this->assertDatabaseCount('confessions', 1);
        $this->assertSame('Custom Existing Title', $existing->fresh()->title);
    }

    public function test_create_admin_command_creates_hashed_admin_user(): void
    {
        $_SERVER['LUNA_ADMIN_PASSWORD'] = 'Moonlight#9876';

        try {
            $this->artisan('luna:create-admin', [
                '--username' => 'starlight_admin',
                '--email' => 'starlight@example.com',
            ])->assertExitCode(0);
        } finally {
            unset($_SERVER['LUNA_ADMIN_PASSWORD']);
        }

        $admin = AdminUser::query()->where('username', 'starlight_admin')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('Moonlight#9876', $admin->password));
    }

    public function test_db_verify_command_succeeds_when_schema_is_migrated(): void
    {
        $this->artisan('luna:db-verify')->assertExitCode(0);
    }
}
