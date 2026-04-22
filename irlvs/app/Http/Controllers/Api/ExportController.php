<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ScanLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    // 🔹 CENTRAL QUERY (BIAR GAK NGULANG)
    private function getFilteredLogs(Request $request)
    {
        $query = ScanLog::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->start && $request->end) {
            $query->whereBetween('created_at', [
                $request->start . ' 00:00:00',
                $request->end . ' 23:59:59'
            ]);
        }

        return $query->latest()->get();
    }

    //  EXPORT CSV
    public function exportCsv(Request $request): StreamedResponse
    {
        $logs = $this->getFilteredLogs($request);

        $filename = "IRLVS_Scan_Report_" . now()->format('Ymd_His') . ".csv";

        return response()->stream(function () use ($logs) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ISBN',
                'Title',
                'Source',
                'Status',
                'Confidence',
                'Scan Time'
            ]);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->isbn,
                    $log->title,
                    strtoupper($log->source),
                    strtoupper($log->status),
                    $log->confidence,
                    $log->created_at
                ]);
            }

            fclose($file);

        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ]);
    }

    //  EXPORT PDF
    public function exportPdf(Request $request)
    {
        $logs = $this->getFilteredLogs($request);
        $summary = $this->generateSummary($logs);

        $pdf = Pdf::loadView('exports.scan_report', compact('logs', 'summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->download(
            'IRLVS_Scan_Report_' . now()->format('Ymd_His') . '.pdf'
        );
    }

    //  EXPORT EXCEL
    public function exportExcel(Request $request)
    {
        $logs = $this->getFilteredLogs($request);

        $filename = "IRLVS_Scan_Report_" . now()->format('Ymd_His') . ".xlsx";

        return Excel::download(new class($logs) implements
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings {

            protected $logs;

            public function __construct($logs)
            {
                $this->logs = $logs;
            }

            public function collection()
            {
                return $this->logs->map(function ($log) {
                    return [
                        $log->isbn,
                        $log->title,
                        strtoupper($log->source),
                        strtoupper($log->status),
                        $log->confidence,
                        $log->created_at
                    ];
                });
            }

            public function headings(): array
            {
                return [
                    'ISBN',
                    'Title',
                    'Source',
                    'Status',
                    'Confidence',
                    'Scan Time'
                ];
            }

        }, $filename);
    }

    //  PRINT
    public function printReport(Request $request)
    {
        $logs = $this->getFilteredLogs($request);
        $summary = $this->generateSummary($logs);

        $pdf = Pdf::loadView('exports.scan_report', compact('logs', 'summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('scan_report.pdf');
    }

    // 🔹 SUMMARY BIAR GAK DUPLIKASI
    private function generateSummary($logs)
    {
        return [
            'total' => $logs->count(),
            'found' => $logs->where('status', 'found')->count(),
            'not_found' => $logs->where('status', 'not_found')->count(),
            'generated_at' => now()
        ];
    }
}