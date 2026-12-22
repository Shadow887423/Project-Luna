<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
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

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentResponses' => $recentResponses,
        ]);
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
}
