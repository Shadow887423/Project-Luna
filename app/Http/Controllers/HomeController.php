<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the immersive moonlit landing experience.
     */
    public function index(): View
    {
        return view('home.index');
    }
}
