<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScanLog;
use App\Services\BookLookupService;
use Illuminate\Support\Facades\Log;

class ScanController extends Controller
{
    protected $service;

    public function __construct(BookLookupService $service)
    {
        $this->service = $service;
    }

    /**
     *  STORE SCAN
     * POST /api/scan
     */
    public function store(Request $request)
    {
        try {

            Log::info('SCAN MASUK', $request->all());

            $validated = $request->validate([
                'isbn' => 'required|string',
                'confidence' => 'nullable|numeric|min:0|max:1'
            ]);

            $isbn = $this->sanitizeIsbn($validated['isbn']);

            if (!$isbn) {
                return response()->json([
                    'message' => 'ISBN tidak valid'
                ], 400);
            }

            $result = $this->service->find($isbn);

            if (!$result) {
                return response()->json([
                    'message' => 'Data buku tidak ditemukan'
                ], 404);
            }

            // simpan log
            ScanLog::create([
                'isbn' => $isbn,
                'title' => $result['title'] ?? '-',
                'source' => $result['source'] ?? 'unknown',
                'status' => $result['status'] ?? 'unknown',
                'confidence' => $validated['confidence'] ?? 1
            ]);

            return response()->json([
                'isbn' => $isbn,
                'status' => $result['status'],
                'source' => $result['source'],
                'data' => [
                    'title' => $result['title'] ?? '-',
                    'confidence' => $validated['confidence'] ?? 1
                ],
                'timestamp' => now(),
            ]);

        } catch (\Throwable $e) {

            Log::error('SCAN ERROR', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }

    /**
     *  STATS (DASHBOARD)
     * GET /api/scan/stats
     */
    public function stats()
    {
        try {
            return response()->json([
                'total_scans' => ScanLog::count(),
                'total_found' => ScanLog::where('status', 'found')->count(),
                'total_not_found' => ScanLog::where('status', 'not_found')->count(),
                'today_scans' => ScanLog::whereDate('created_at', now())->count(),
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
     *  RECENT SCANS
     * GET /api/scan/recent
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

            Log::error('RECENT ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal mengambil data terbaru'
            ], 500);
        }
    }

    /**
     *  DAILY CHART
     * GET /api/scan/daily
     */
    public function daily()
    {
        try {
            return ScanLog::selectRaw('DATE(created_at) as date, COUNT(*) as total')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        } catch (\Throwable $e) {

            Log::error('DAILY ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Gagal mengambil data grafik'
            ], 500);
        }
    }

    /**
     *  BOOK LIST
     * GET /api/scan/books
     */
    public function books()
        {
            try {
                return ScanLog::select(
                        'isbn',
                        'title',
                        'source',
                        'status',
                        'confidence',
                        'created_at'
                    )
                    ->orderBy('created_at', 'desc')
                    ->get();

            } catch (\Throwable $e) {

                Log::error('BOOKS ERROR', [
                    'message' => $e->getMessage()
                ]);

                return response()->json([
                    'message' => 'Gagal mengambil data buku'
                ], 500);
            }
        }
    /**
     *  HELPER ISBN
     */
    private function sanitizeIsbn(string $isbn): ?string
    {
        $clean = strtoupper(preg_replace('/[^0-9X]/', '', $isbn));
        return $clean ?: null;
    }
}