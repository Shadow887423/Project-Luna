<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Confession;
use App\Models\LinkVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LinkVisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_confession_opens_are_recorded_and_deduplicated(): void
    {
        $confession = Confession::factory()->create();
        $ua = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';

        $this->withHeaders([
            'User-Agent' => $ua,
            'Referer' => 'https://l.messenger.com/',
        ])->get(route('home'))->assertStatus(200);

        // Rapid refresh should not duplicate within 5 minutes
        $this->withHeaders([
            'User-Agent' => $ua,
        ])->get(route('home'))->assertStatus(200);

        $this->withHeaders([
            'User-Agent' => $ua,
            'Referer' => url('/'),
        ])->get(route('confession.show'))->assertStatus(200);

        $this->assertDatabaseCount('link_visits', 2);

        $this->assertDatabaseHas('link_visits', [
            'page' => LinkVisit::PAGE_LANDING,
            'device_type' => 'Mobile',
            'browser' => 'Safari',
            'referrer_host' => 'l.messenger.com',
        ]);

        $this->assertDatabaseHas('link_visits', [
            'page' => LinkVisit::PAGE_CONFESSION,
            'confession_id' => $confession->id,
            'device_type' => 'Mobile',
            'browser' => 'Safari',
            'referrer_host' => 'In-App',
        ]);
    }

    public function test_preview_bots_and_signed_in_admins_are_ignored(): void
    {
        Confession::factory()->create();

        $this->withHeaders([
            'User-Agent' => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
        ])->get(route('home'))->assertStatus(200);

        $this->withHeaders([
            'User-Agent' => 'Discordbot/2.0',
        ])->get(route('confession.show'))->assertStatus(200);

        $admin = AdminUser::factory()->create();
        $this->actingAs($admin, 'admin')
            ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0'])
            ->get(route('confession.show'))
            ->assertStatus(200);

        $this->assertDatabaseCount('link_visits', 0);
    }

    public function test_webhook_notification_is_sent_when_configured(): void
    {
        Http::fake();
        config(['services.luna.notify_webhook_url' => 'https://discord.com/api/webhooks/123456/secret-token']);

        Confession::factory()->create();

        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Safari/604.1',
            'Referer' => 'https://m.facebook.com/',
        ])->get(route('confession.show'))->assertStatus(200);

        Http::assertSent(static function ($request): bool {
            return str_contains($request->url(), 'discord.com/api/webhooks/123456/secret-token')
                && str_contains((string) ($request['content'] ?? ''), 'Confession Letter');
        });
    }

    public function test_admin_can_view_and_clear_link_open_history(): void
    {
        $admin = AdminUser::factory()->create();
        $confession = Confession::factory()->create();

        LinkVisit::query()->create([
            'page' => LinkVisit::PAGE_CONFESSION,
            'confession_id' => $confession->id,
            'visitor_token' => hash('sha256', 'visitor-1'),
            'device_type' => 'Mobile',
            'browser' => 'Safari',
            'referrer_host' => 'l.messenger.com',
            'opened_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Link Opens &amp; Activity', false)
            ->assertSee('l.messenger.com')
            ->assertSee('Safari')
            ->assertSee('Mobile');

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.visits.clear'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseCount('link_visits', 0);
    }

    public function test_live_dashboard_endpoint_requires_admin_and_returns_latest_data(): void
    {
        $this->getJson(route('admin.dashboard.live'))->assertStatus(401);

        $admin = AdminUser::factory()->create();
        $confession = Confession::factory()->create();

        LinkVisit::query()->create([
            'page' => LinkVisit::PAGE_CONFESSION,
            'confession_id' => $confession->id,
            'visitor_token' => hash('sha256', 'visitor-live'),
            'device_type' => 'Mobile',
            'browser' => 'Facebook App',
            'referrer_host' => 'l.messenger.com',
            'opened_at' => now(),
        ]);

        $this->actingAs($admin, 'admin')
            ->getJson(route('admin.dashboard.live'))
            ->assertStatus(200)
            ->assertJsonPath('visit_stats.total_opens', 1)
            ->assertJsonPath('visit_stats.letter_opens', 1)
            ->assertJsonPath('visit_stats.unique_visitors', 1)
            ->assertJsonPath('recent_visits.0.browser', 'Facebook App')
            ->assertJsonPath('recent_visits.0.referrer_host', 'l.messenger.com');
    }
}
