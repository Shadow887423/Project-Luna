<?php

namespace App\Http\Controllers;

use App\Models\LinkVisit;
use App\Services\LinkVisitTracker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the immersive moonlit landing experience.
     */
    public function index(Request $request, LinkVisitTracker $visitTracker): View
    {
        $visitTracker->record($request, LinkVisit::PAGE_LANDING);

        return view('home.index');
    }
}
