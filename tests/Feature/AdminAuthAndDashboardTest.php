<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Confession;
use App\Models\ConfessionResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_protected_admin_routes(): void
    {
        $responseItem = ConfessionResponse::factory()->create();

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.responses.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.responses.show', $responseItem->id))->assertRedirect(route('admin.login'));

        $this->getJson(route('admin.dashboard'))->assertStatus(401);
    }

    public function test_default_web_guard_user_cannot_access_admin_dashboard(): void
    {
        $webUser = User::factory()->create();

        $this->actingAs($webUser, 'web')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_username_or_email_and_view_dashboard(): void
    {
        $admin = AdminUser::factory()->create([
            'username' => 'luna_keeper',
            'email' => 'keeper@projectluna.test',
            'password' => Hash::make('Moonlight#2026'),
        ]);

        $confession = Confession::factory()->create();
        $savedResponse = ConfessionResponse::factory()->create([
            'confession_id' => $confession->id,
            'response' => ConfessionResponse::RESPONSE_YES,
            'optional_message' => 'Yes, under the stars.',
        ]);

        // Login with username
        $loginResponse = $this->post(route('admin.login.submit'), [
            'login' => 'luna_keeper',
            'password' => 'Moonlight#2026',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Moonlight Overview');
        $dashboard->assertSee('luna_keeper');
        $dashboard->assertSee("Yes, I'd love to.");
        $this->assertStringContainsString('no-store', (string) $dashboard->headers->get('Cache-Control'));

        $this->get(route('admin.responses.index', ['response' => ConfessionResponse::RESPONSE_YES]))
            ->assertStatus(200)
            ->assertSee('Yes, under the stars.');

        $this->get(route('admin.responses.index', ['response' => ConfessionResponse::RESPONSE_NO]))
            ->assertStatus(200)
            ->assertDontSee('Yes, under the stars.');

        $this->get(route('admin.responses.show', $savedResponse->id))
            ->assertStatus(200)
            ->assertSee('Yes, under the stars.')
            ->assertSee($confession->title);

        // Logout invalidates session
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        // Login with email also succeeds
        $this->post(route('admin.login.submit'), [
            'login' => 'keeper@projectluna.test',
            'password' => 'Moonlight#2026',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_invalid_admin_credentials_are_rejected_and_rate_limited(): void
    {
        AdminUser::factory()->create([
            'username' => 'luna_admin',
            'password' => Hash::make('StrongPass#123'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $res = $this->from(route('admin.login'))->post(route('admin.login.submit'), [
                'login' => 'luna_admin',
                'password' => 'WrongPassword',
            ]);
            $res->assertRedirect(route('admin.login'));
            $res->assertSessionHasErrors('login');
            $this->assertGuest('admin');
        }

        // 6th attempt triggers rate limiting (429 / validation throttle)
        $lockedResponse = $this->postJson(route('admin.login.submit'), [
            'login' => 'luna_admin',
            'password' => 'WrongPassword',
        ]);
        $lockedResponse->assertStatus(429);
        $this->assertGuest('admin');
    }
}
