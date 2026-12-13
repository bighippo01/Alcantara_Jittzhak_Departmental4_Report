<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MuralInspection;
use App\Exports\MuralInspectionExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function getFilteredInspections(Request $request)
    {
        $query = MuralInspection::query();

        if ($request->site_type) {
            $query->where('site_type', $request->site_type);
        }

        if ($request->priority) {
            $query->where('follow_up_priority', $request->priority);
        }

        if ($request->mural_code) {
            $query->where('mural_code', 'like', '%' . $request->mural_code . '%');
        }

        return $query->latest('inspection_date')->get();
    }

    public function index(Request $request)
    {
        $inspections = $this->getFilteredInspections($request);

        return view('reports.index', compact('inspections'));
    }

    public function exportPdf(Request $request)
    {
        $inspections = $this->getFilteredInspections($request);

        $pdf = Pdf::loadView('reports.pdf', compact('inspections'));

        return $pdf->download('mural-inspections.pdf');
    }

    public function exportExcel(Request $request)
    {
        $inspections = $this->getFilteredInspections($request);

        return Excel::download(
            new MuralInspectionExport($inspections),
            'mural-inspections.xlsx'
        );
    }
}
