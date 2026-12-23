<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ConfessionController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ResponseController;
use Illuminate\Support\Facades\Route;

// Public experience routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('pages.how-it-works');
Route::get('/atmosphere', [PageController::class, 'atmosphere'])->name('pages.atmosphere');
Route::get('/promise', [PageController::class, 'promise'])->name('pages.promise');
Route::get('/reflections', [PageController::class, 'reflections'])->name('pages.reflections');
Route::get('/confession', [ConfessionController::class, 'show'])->name('confession.show');
Route::post('/confession/respond', [ResponseController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('response.store');
Route::get('/response/submitted', [ResponseController::class, 'submitted'])->name('response.submitted');

// Operational health endpoint
Route::get('/health', HealthController::class)->name('health');

// Private administrator routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/live', [DashboardController::class, 'live'])->name('dashboard.live');
        Route::get('/responses', [DashboardController::class, 'responses'])->name('responses.index');
        Route::get('/responses/{id}', [DashboardController::class, 'showResponse'])
            ->whereNumber('id')
            ->name('responses.show');
        Route::delete('/responses/{id}', [DashboardController::class, 'destroyResponse'])
            ->whereNumber('id')
            ->name('responses.destroy');
        Route::delete('/visits', [DashboardController::class, 'clearVisits'])
            ->name('visits.clear');
    });
});
