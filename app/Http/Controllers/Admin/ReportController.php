<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        [$periodStart, $periodEnd] = $this->reportService->resolvePeriod(
            is_string($request->query('period_start')) ? $request->query('period_start') : null,
            is_string($request->query('period_end')) ? $request->query('period_end') : null
        );

        $report = $this->reportService->buildBusinessReport($periodStart, $periodEnd);

        $savedSnapshots = Report::with('generator:id,name')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact('report', 'savedSnapshots'));
    }

    public function storeSnapshot(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ], [
            'period_start.required' => 'Tanggal awal periode laporan wajib diisi.',
            'period_end.required' => 'Tanggal akhir periode laporan wajib diisi.',
            'period_end.after_or_equal' => 'Tanggal akhir periode harus sama atau setelah tanggal awal.',
        ]);

        [$periodStart, $periodEnd] = $this->reportService->resolvePeriod(
            (string) $validated['period_start'],
            (string) $validated['period_end']
        );

        $snapshot = $this->reportService->saveSnapshot(
            $periodStart,
            $periodEnd,
            (int) $request->user()->id
        );

        return redirect()->route('admin.reports.index', [
            'period_start' => $snapshot->period_start->toDateString(),
            'period_end' => $snapshot->period_end->toDateString(),
        ])->with(
            'success',
            sprintf(
                'Arsip laporan periode %s s.d. %s berhasil disimpan (Estimasi Keuntungan: Rp %s).',
                $snapshot->period_start->format('d M Y'),
                $snapshot->period_end->format('d M Y'),
                number_format((float) $snapshot->estimated_profit, 0, ',', '.')
            )
        );
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$periodStart, $periodEnd] = $this->reportService->resolvePeriod(
            is_string($request->query('period_start')) ? $request->query('period_start') : null,
            is_string($request->query('period_end')) ? $request->query('period_end') : null
        );

        $report = $this->reportService->buildBusinessReport($periodStart, $periodEnd);

        return $this->reportService->exportCsv($report);
    }

    public function exportPdf(Request $request): Response
    {
        [$periodStart, $periodEnd] = $this->reportService->resolvePeriod(
            is_string($request->query('period_start')) ? $request->query('period_start') : null,
            is_string($request->query('period_end')) ? $request->query('period_end') : null
        );

        $report = $this->reportService->buildBusinessReport($periodStart, $periodEnd);

        return $this->reportService->exportPdf($report);
    }
}
