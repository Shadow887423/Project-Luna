<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Confession;
use App\Models\ConfessionResponse;
use App\Models\LinkVisit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $payload = $this->buildDashboardData();

        return view('admin.dashboard', $payload);
    }

    public function live(): JsonResponse
    {
        $data = $this->buildDashboardData();
        $timezone = $data['displayTimezone'];
        $tzLabel = $timezone === 'Asia/Manila' ? 'PHT' : $timezone;
        $lastOpen = $data['visitStats']['last_open'];

        return response()->json([
            'stats' => $data['stats'],
            'visit_stats' => [
                'total_opens' => $data['visitStats']['total_opens'],
                'letter_opens' => $data['visitStats']['letter_opens'],
                'unique_visitors' => $data['visitStats']['unique_visitors'],
                'last_open' => $lastOpen ? [
                    'page_label' => $lastOpen->page_label,
                    'opened_at_human' => $lastOpen->opened_at?->diffForHumans(),
                    'opened_at_formatted' => $lastOpen->opened_at?->copy()->timezone($timezone)->format('M j, Y g:i A'),
                ] : null,
            ],
            'tz_label' => $tzLabel,
            'recent_visits' => $data['recentVisits']->map(static fn (LinkVisit $visit): array => [
                'page' => $visit->page,
                'page_label' => $visit->page_label,
                'device_type' => $visit->device_type ?? 'Unknown',
                'browser' => $visit->browser ?? 'Unknown',
                'referrer_host' => $visit->referrer_host ?? 'Direct',
                'opened_at_formatted' => $visit->opened_at?->copy()->timezone($timezone)->format('M j, Y g:i A'),
                'opened_at_human' => $visit->opened_at?->diffForHumans(),
            ])->values(),
            'recent_responses' => $data['recentResponses']->map(static fn (ConfessionResponse $item): array => [
                'id' => $item->id,
                'response' => $item->response,
                'response_label' => $item->response_label,
                'confession_title' => $item->confession?->title ?? 'Unknown',
                'optional_message_preview' => $item->optional_message ? Str::limit($item->optional_message, 80) : null,
                'created_at_formatted' => $item->created_at?->format('M j, Y g:i A'),
                'detail_url' => route('admin.responses.show', $item->id),
            ])->values(),
            'updated_at' => now()->timezone($timezone)->format('g:i:s A'),
        ])->header('Cache-Control', 'no-store, private');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardData(): array
    {
        $countsByResponse = ConfessionResponse::query()
            ->selectRaw('response, COUNT(*) as aggregate')
            ->groupBy('response')
            ->pluck('aggregate', 'response');

        $accepted = (int) ($countsByResponse[ConfessionResponse::RESPONSE_YES] ?? 0);
        $declined = (int) ($countsByResponse[ConfessionResponse::RESPONSE_NO] ?? 0);
        $needTime = (int) ($countsByResponse[ConfessionResponse::RESPONSE_NEED_TIME] ?? 0);

        $stats = [
            'total_confessions' => Confession::query()->count(),
            'total_responses' => $accepted + $declined + $needTime,
            'accepted_responses' => $accepted,
            'declined_responses' => $declined,
            'need_time_responses' => $needTime,
        ];

        $recentResponses = ConfessionResponse::query()
            ->with('confession')
            ->latest()
            ->limit(5)
            ->get();

        $totalOpens = LinkVisit::query()->count();
        $letterOpens = LinkVisit::query()->where('page', LinkVisit::PAGE_CONFESSION)->count();
        $uniqueVisitors = LinkVisit::query()->whereNotNull('visitor_token')->distinct('visitor_token')->count('visitor_token');
        $lastOpen = LinkVisit::query()->latest('opened_at')->first();
        $recentVisits = LinkVisit::query()->latest('opened_at')->limit(15)->get();

        $visitStats = [
            'total_opens' => $totalOpens,
            'letter_opens' => $letterOpens,
            'unique_visitors' => $uniqueVisitors,
            'last_open' => $lastOpen,
        ];

        return [
            'stats' => $stats,
            'recentResponses' => $recentResponses,
            'visitStats' => $visitStats,
            'recentVisits' => $recentVisits,
            'displayTimezone' => (string) config('services.luna.display_timezone', 'Asia/Manila'),
            'webhookConfigured' => is_string(config('services.luna.notify_webhook_url')) && trim((string) config('services.luna.notify_webhook_url')) !== '',
        ];
    }

    public function responses(Request $request): View
    {
        $filter = $request->query('response');
        $allowed = ConfessionResponse::allowedValues();
        $activeFilter = is_string($filter) && in_array($filter, $allowed, true) ? $filter : null;

        $responses = ConfessionResponse::query()
            ->with('confession')
            ->when($activeFilter !== null, static function ($query) use ($activeFilter): void {
                $query->where('response', $activeFilter);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.responses.index', [
            'responses' => $responses,
            'responseOptions' => ConfessionResponse::OPTIONS,
            'activeFilter' => $activeFilter,
        ]);
    }

    public function showResponse(int $id): View
    {
        $response = ConfessionResponse::query()
            ->with('confession')
            ->findOrFail($id);

        return view('admin.responses.show', [
            'responseItem' => $response,
        ]);
    }

    public function destroyResponse(int $id): RedirectResponse
    {
        $response = ConfessionResponse::query()->findOrFail($id);
        $confessionId = $response->confession_id;
        $response->delete();

        Log::info('Confession response deleted by admin.', [
            'response_id' => $id,
            'confession_id' => $confessionId,
        ]);

        return redirect()
            ->route('admin.responses.index')
            ->with('status', 'Response deleted. The confession can now accept a new response.');
    }

    public function clearVisits(): RedirectResponse
    {
        LinkVisit::query()->delete();

        Log::info('Link visit history cleared by admin.');

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Link open history cleared.');
    }
}
