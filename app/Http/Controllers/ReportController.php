<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Afficher les rapports (bilan mensuel/annuel)
     */
    public function index(Request $request)
    {
        $year = $request->year ?? date('Y');
        $month = $request->month ?? date('m');

        $ventes = Vente::with('client')
            ->whereYear('date_vente', $year)
            ->whereMonth('date_vente', $month)
            ->orderBy('date_vente', 'desc')
            ->get();

        $totalCA = $ventes->sum('total_ttc');
        $totalVentes = $ventes->count();

        return view('reports.index', compact('ventes', 'totalCA', 'totalVentes', 'year', 'month'));
    }
    public function exportPdf(Request $request)
    {
        $year = $request->year ?? date('Y');
        $month = $request->month ?? date('m');

        $ventes = Vente::with('client')
            ->whereYear('date_vente', $year)
            ->whereMonth('date_vente', $month)
            ->orderBy('date_vente', 'desc')
            ->get();

        $totalCA = $ventes->sum('total_ttc');
        $totalVentes = $ventes->count();

        $pdf = Pdf::loadView('reports.pdf', compact('ventes', 'totalCA', 'totalVentes', 'year', 'month'));
            return $pdf->download('rapport-' . $year . '-' . $month . '.pdf');
        }

}