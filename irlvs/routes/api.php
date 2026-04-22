<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScanController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\ExportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('scan')->group(function () {

    // 📸 SCAN
    Route::post('/', [ScanController::class, 'store']);

    // 📊 DASHBOARD
    Route::get('/stats', [ScanController::class, 'stats']);
    Route::get('/daily', [ScanController::class, 'daily']);
    Route::get('/recent', [ScanController::class, 'recent']);

    // 📚 BOOKS
    Route::get('/books', [ScanController::class, 'books']);

    // 📦 EXPORT
    Route::get('/export/pdf', [ExportController::class, 'exportPdf']);
    Route::get('/export/excel', [ExportController::class, 'exportExcel']);
    Route::get('/export/csv', [ExportController::class, 'exportCsv']);
});