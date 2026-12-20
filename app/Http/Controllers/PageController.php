<?php

namespace App\Http\Controllers;

use App\Models\Confession;
use Illuminate\View\View;

class PageController extends Controller
{
    public function howItWorks(): View
    {
        return view('pages.how-it-works', [
            'hasPublishedConfession' => Confession::published()->exists(),
        ]);
    }

    public function atmosphere(): View
    {
        return view('pages.atmosphere', [
            'hasPublishedConfession' => Confession::published()->exists(),
        ]);
    }

    public function promise(): View
    {
        return view('pages.promise', [
            'hasPublishedConfession' => Confession::published()->exists(),
        ]);
    }

    public function reflections(): View
    {
        return view('pages.reflections', [
            'hasPublishedConfession' => Confession::published()->exists(),
        ]);
    }
}
