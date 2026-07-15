<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use App\Exports\MedicamentsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MedicamentController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::orderBy('nom')->paginate(15);
        $fournisseurs = Fournisseur::all();
        return view('medicaments.index', compact('medicaments', 'fournisseurs'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::all();
        return view('medicaments.create', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:medicaments',
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'date_peremption' => 'required|date|after:today',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
        ]);

        Medicament::create($request->all());

        return redirect()->route('medicaments.index')
                         ->with('success', 'Médicament ajouté avec succès !');
    }

    public function edit($id)
    {
        $medicament = Medicament::findOrFail($id);
        $fournisseurs = Fournisseur::all();
        return view('medicaments.edit', compact('medicament', 'fournisseurs'));
    }

    public function show($id)
    {
        $medicament = Medicament::findOrFail($id);
        return view('medicaments.show', compact('medicament'));
    }

    public function update(Request $request, $id)
    {
        $medicament = Medicament::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'date_peremption' => 'required|date',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
        ]);

        $medicament->update($request->all());

        return redirect()->route('medicaments.index')
                         ->with('success', 'Médicament modifié avec succès !');
    }

    public function destroy($id)
    {
        $medicament = Medicament::findOrFail($id);
        $medicament->delete();
        return redirect()->route('medicaments.index')
                         ->with('success', 'Médicament supprimé !');
    }

    public function search(Request $request)
    {
        $query = Medicament::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('nom', 'LIKE', "%{$q}%")
                    ->orWhere('code', 'LIKE', "%{$q}%")
                    ->orWhere('categorie', 'LIKE', "%{$q}%");
            });
        }

        if ($request->has('stock_faible') && $request->stock_faible == 'on') {
            $query->where('quantite_stock', '<=', 10);
        }

        if ($request->has('perimes') && $request->perimes == 'on') {
            $query->where('date_peremption', '<', now());
        }

        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }

        $medicaments = $query->orderBy('nom')->paginate(15)->appends($request->all());
        $fournisseurs = Fournisseur::all();

        return view('medicaments.index', compact('medicaments', 'fournisseurs'));
    }

    public function exportExcel()
    {
        return Excel::download(new MedicamentsExport, 'medicaments.xlsx');
    }

    public function exportPdf()
    {
        $medicaments = Medicament::all();
        $pdf = Pdf::loadView('medicaments.pdf', compact('medicaments'));
        return $pdf->download('medicaments.pdf');
    }
}