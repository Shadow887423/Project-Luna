<?php

namespace App\Services;

use App\Models\LinkVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class LinkVisitTracker
{
    private const DEDUP_MINUTES = 5;

    /**
     * Record a genuine non-bot open of a public page without storing raw IP addresses.
     */
    public function record(Request $request, string $page, ?int $confessionId = null): ?LinkVisit
    {
        try {
            // Skip visits when the admin is checking the site while signed in.
            if (Auth::guard('admin')->check()) {
                return null;
            }

            $userAgent = (string) $request->userAgent();
            if ($this->isBot($userAgent)) {
                return null;
            }

            $visitorToken = $this->resolveVisitorToken($request, $userAgent);

            // Deduplicate rapid reloads/double-clicks from the same visitor on the same page.
            $recentExists = LinkVisit::query()
                ->where('page', $page)
                ->where('visitor_token', $visitorToken)
                ->where('opened_at', '>=', now()->subMinutes(self::DEDUP_MINUTES))
                ->exists();

            if ($recentExists) {
                return null;
            }

            $visit = LinkVisit::query()->create([
                'page' => $page,
                'confession_id' => $confessionId,
                'visitor_token' => $visitorToken,
                'device_type' => $this->parseDeviceType($userAgent),
                'browser' => $this->parseBrowser($userAgent),
                'referrer_host' => $this->parseReferrerHost($request),
                'opened_at' => now(),
            ]);

            $this->sendWebhookIfConfigured($visit);

            return $visit;
        } catch (Throwable $exception) {
            Log::warning('Unable to record link visit.', [
                'page' => $page,
                'exception' => $exception::class,
            ]);

            return null;
        }
    }

    private function resolveVisitorToken(Request $request, string $userAgent): string
    {
        $seed = ($request->ip() ?? 'unknown').'|'.$userAgent;

        return hash('sha256', 'luna-visit:'.$seed.'|'.config('app.key'));
    }

    private function isBot(string $userAgent): bool
    {
        if (trim($userAgent) === '') {
            return true;
        }

        return (bool) preg_match(
            '/bot|crawler|spider|preview|facebookexternalhit|facebot|twitterbot|discordbot|slackbot|whatsapp|telegrambot|linkedinbot|embedly|quora|pinterest|curl|wget|go-http-client|python-requests|httpclient|render\/|headlesschrome|lighthouse|uptime|pingdom/i',
            $userAgent
        );
    }

    private function parseDeviceType(string $userAgent): string
    {
        if (preg_match('/ipad|tablet|playbook|silk|(android(?!.*mobi))/i', $userAgent)) {
            return 'Tablet';
        }

        if (preg_match('/mobile|iphone|ipod|android|blackberry|iemobile|opera mini/i', $userAgent)) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    private function parseBrowser(string $userAgent): string
    {
        return match (true) {
            (bool) preg_match('/edg\//i', $userAgent) => 'Edge',
            (bool) preg_match('/opr\/|opera/i', $userAgent) => 'Opera',
            (bool) preg_match('/fban|fbav/i', $userAgent) => 'Facebook App',
            (bool) preg_match('/instagram/i', $userAgent) => 'Instagram App',
            (bool) preg_match('/firefox|fxios/i', $userAgent) => 'Firefox',
            (bool) preg_match('/chrome|crios/i', $userAgent) => 'Chrome',
            (bool) preg_match('/safari/i', $userAgent) => 'Safari',
            default => 'Other',
        };
    }

    private function parseReferrerHost(Request $request): ?string
    {
        $referrer = (string) $request->headers->get('referer', '');
        if ($referrer === '') {
            return 'Direct';
        }

        $host = parse_url($referrer, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return 'Direct';
        }

        $normalized = strtolower(substr($host, 0, 120));
        if ($normalized === strtolower($request->getHost())) {
            return 'In-App';
        }

        return $normalized;
    }

    private function sendWebhookIfConfigured(LinkVisit $visit): void
    {
        $webhookUrl = config('services.luna.notify_webhook_url');
        if (! is_string($webhookUrl) || trim($webhookUrl) === '') {
            return;
        }

        $timezone = (string) config('services.luna.display_timezone', 'Asia/Manila');
        $formattedTime = $visit->opened_at?->copy()->timezone($timezone)->format('M j, Y g:i A') ?? '';
        $isDiscord = str_contains($webhookUrl, 'discord.com/api/webhooks/')
            || str_contains($webhookUrl, 'discordapp.com/api/webhooks/');

        try {
            $payload = $isDiscord
                ? [
                    'content' => sprintf(
                        "🌙 **Project Luna** — Someone opened the **%s**\nDevice: `%s` · Browser: `%s` · From: `%s`\nTime: %s (%s)",
                        $visit->page_label,
                        $visit->device_type ?? 'Unknown',
                        $visit->browser ?? 'Unknown',
                        $visit->referrer_host ?? 'Direct',
                        $formattedTime,
                        $timezone
                    ),
                ]
                : [
                    'event' => 'link_opened',
                    'page' => $visit->page,
                    'page_label' => $visit->page_label,
                    'device_type' => $visit->device_type,
                    'browser' => $visit->browser,
                    'referrer_host' => $visit->referrer_host,
                    'opened_at' => $visit->opened_at?->toIso8601String(),
                ];

            Http::timeout(3)->post($webhookUrl, $payload);
        } catch (Throwable $exception) {
            Log::warning('Link visit webhook notification failed.', [
                'exception' => $exception::class,
            ]);
        }
    }
}
