<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Services\PdfService;
use App\Services\ReportBuilder;
use App\Services\SpreadsheetService;
use App\Support\Audit;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, ReportBuilder $builder)
    {
        $type = $request->input('type');
        $report = $type && isset(ReportBuilder::TYPES[$type]) ? $builder->build($type, $this->filters($request)) : null;

        return view('admin.reports.index', [
            'types' => ReportBuilder::TYPES,
            'type' => $type,
            'report' => $report,
            'games' => Game::orderBy('name')->get(),
        ]);
    }

    public function export(Request $request, ReportBuilder $builder, PdfService $pdf, SpreadsheetService $sheets)
    {
        $type = $request->input('type');
        abort_unless(isset(ReportBuilder::TYPES[$type]), 404);
        $report = $builder->build($type, $this->filters($request));
        $title = ReportBuilder::TYPES[$type];
        $filename = str_replace('_', '-', $type).'-'.now()->format('Ymd-His');
        Audit::log('report_exported', "Exported report: {$title} ({$request->format})");

        if ($request->format === 'pdf') {
            return $pdf->download('pdf.report', ['title' => $title, 'report' => $report, 'filters' => $this->filters($request)], $filename.'.pdf', 'landscape');
        }

        return $sheets->download($filename.'.xlsx', $report['headers'], $report['rows'], $title);
    }

    protected function filters(Request $request): array
    {
        return $request->only(['game_id', 'region', 'from', 'to']);
    }
}
