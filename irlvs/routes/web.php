<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\ExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔁 Redirect awal ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 🔐 Protected routes
Route::middleware(['auth'])->group(function () {

    // ✅ Dashboard (SPA style)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // 👤 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | 🖨️ PRINT ONLY (tetap di web)
    |--------------------------------------------------------------------------
    */

    Route::get('/print-report', [ExportController::class, 'printReport'])
        ->name('print.report');
});

require __DIR__.'/auth.php';