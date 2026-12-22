<?php

namespace App\Http\Controllers;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\View\View;

class ConfessionController extends Controller
{
    /**
     * Render the sakura blooming sequence and published confession letter.
     */
    public function show(): View
    {
        $confession = Confession::published()
            ->latest('published_at')
            ->latest('id')
            ->first();

        abort_if($confession === null, 404);

        return view('confession.show', [
            'confession' => $confession,
            'responseOptions' => ConfessionResponse::OPTIONS,
            'alreadyResponded' => $confession->responses()->exists(),
        ]);
    }
}
