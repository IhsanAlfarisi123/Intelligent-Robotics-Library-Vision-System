<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use Illuminate\Support\Facades\Log;

class StatsController extends Controller
{
    /**
     *  SUMMARY STATS
     * Endpoint: GET /api/scan/stats
     */
    public function index()
    {
        try {
            return response()->json([
                'total_scans' => ScanLog::count(),
                'total_found' => ScanLog::where('status', 'found')->count(),
                'total_not_found' => ScanLog::where('status', 'not_found')->count(),
                'today_scans' => ScanLog::whereDate('created_at', today())->count(),
            ]);
        } catch (\Throwable $e) {

            Log::error('STATS ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal mengambil statistik'
            ], 500);
        }
    }

    /**
     *  DATA GRAFIK HARIAN
     * Endpoint: GET /api/scan/daily
     */
    public function daily()
    {
        try {
            return ScanLog::selectRaw('DATE(created_at) as date, COUNT(*) as total')
                ->groupBy('date')
                ->orderBy('date')
                ->get();

        } catch (\Throwable $e) {

            Log::error('DAILY STATS ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal mengambil data harian'
            ], 500);
        }
    }

    /**
     *  RECENT SCANS
     * Endpoint: GET /api/scan/recent
     */
    public function recent()
    {
        try {
            return ScanLog::latest()
                ->limit(10)
                ->get([
                    'isbn',
                    'title',
                    'status',
                    'source',
                    'confidence',
                    'created_at'
                ]);

        } catch (\Throwable $e) {

            Log::error('RECENT STATS ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal mengambil data terbaru'
            ], 500);
        }
    }
}