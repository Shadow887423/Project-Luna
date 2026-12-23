<?php

namespace App\Http\Controllers;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use App\Models\LinkVisit;
use App\Services\LinkVisitTracker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfessionController extends Controller
{
    /**
     * Render the sakura blooming sequence and published confession letter.
     */
    public function show(Request $request, LinkVisitTracker $visitTracker): View
    {
        $confession = Confession::published()
            ->latest('published_at')
            ->latest('id')
            ->first();

        abort_if($confession === null, 404);

        $visitTracker->record($request, LinkVisit::PAGE_CONFESSION, $confession->id);

        return view('confession.show', [
            'confession' => $confession,
            'responseOptions' => ConfessionResponse::OPTIONS,
            'alreadyResponded' => $confession->responses()->exists(),
        ]);
    }
}
