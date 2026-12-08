<?php

namespace App\Http\Controllers;

use App\Exports\InspectionsExport;
use App\Models\MuralInspection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index', [
            'inspections' => $this->filtered($request),
            'muralCodes' => MuralInspection::distinct()->orderBy('mural_code')->pluck('mural_code'),
        ]);
    }

    public function exportPdf(Request $request)
    {
        $pdf = Pdf::loadView('reports.pdf', ['inspections' => $this->filtered($request)])
            ->setPaper('a4', 'landscape');

        return $pdf->download('mural-inspections.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new InspectionsExport($this->filtered($request)), 'mural-inspections.xlsx');
    }

    private function filtered(Request $request)
    {
        return MuralInspection::filter($request->only(['site_type', 'priority', 'mural_code']))
            ->orderByDesc('inspection_date')
            ->get();
    }
}