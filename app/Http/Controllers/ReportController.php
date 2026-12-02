<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PlantsExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function getFilteredData(Request $request)
    {
        $query = Plant::where('user_id', Auth::id());

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('stock_status')) {
            $query->where('stock_status', $request->stock_status);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $plants = $this->getFilteredData($request);
        return view('reports.index', compact('plants'));
    }

    public function exportPdf(Request $request)
    {
        $plants = $this->getFilteredData($request);
        $pdf = Pdf::loadView('reports.pdf', compact('plants'));
        return $pdf->download('plant-inventory-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new PlantsExport($request->all()), 'plant-inventory-report.xlsx');
    }
}