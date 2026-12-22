<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConfessionResponseRequest;
use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ResponseController extends Controller
{
    /**
     * Persist a voluntary recipient response (supporting follow-up or updated replies).
     */
    public function store(StoreConfessionResponseRequest $request): RedirectResponse|JsonResponse
    {
        $confession = Confession::published()->findOrFail($request->integer('confession_id'));
        $optionalMessage = $request->validated('optional_message');

        ConfessionResponse::query()->create([
            'confession_id' => $confession->id,
            'response' => $request->validated('response'),
            'optional_message' => is_string($optionalMessage) ? trim($optionalMessage) : null,
        ]);

        // Log only non-sensitive metadata; never log private optional messages.
        Log::info('Confession response saved.', [
            'confession_id' => $confession->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Your response has been saved privately.',
                'status' => 'saved',
            ], 201);
        }

        return redirect()
            ->route('response.submitted')
            ->with('luna_response_status', 'saved');
    }

    /**
     * Display the private submission confirmation page.
     */
    public function submitted(Request $request): View
    {
        $status = $request->session()->get('luna_response_status', 'saved');

        return view('response.submitted', [
            'isDuplicate' => $status === 'duplicate',
        ]);
    }
}
