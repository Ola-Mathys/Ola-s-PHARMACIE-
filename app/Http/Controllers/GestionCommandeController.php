<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeDetail;
use App\Models\Fournisseur;
use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CommandesExport;


class GestionCommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::whereNotNull('fournisseur_id')
                        ->with('fournisseur', 'user')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::all();
        $medicaments = Medicament::orderBy('nom')->get();
        return view('commandes.create', compact('fournisseurs', 'medicaments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_commande' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.medicament_id' => 'required|exists:medicaments,id',
            'items.*.quantite' => 'required|integer|min:1',
            'items.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $total_ht = 0;
            $items = [];

            foreach ($request->items as $item) {
                $medicament = Medicament::findOrFail($item['medicament_id']);
                $total = $item['prix_unitaire'] * $item['quantite'];
                $total_ht += $total;

                $items[] = [
                    'medicament_id' => $medicament->id,
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_unitaire'],
                    'total' => $total,
                ];
            }

            $tva = $total_ht * 0.18;
            $total_ttc = $total_ht + $tva;

            $commande = Commande::create([
                'numero_commande' => 'CMD-' . date('Ymd') . '-' . str_pad(Commande::count() + 1, 4, '0', STR_PAD_LEFT),
                'fournisseur_id' => $request->fournisseur_id,
                'date_commande' => $request->date_commande,
                'total_ht' => $total_ht,
                'tva' => $tva,
                'total_ttc' => $total_ttc,
                'statut' => 'en_attente',
                'commentaire' => $request->commentaire,
                'user_id' => auth()->id(),
            ]);

            foreach ($items as $item) {
                $item['commande_id'] = $commande->id;
                CommandeDetail::create($item);
            }

            DB::commit();

            return redirect()->route('commandes.index')
                ->with('success', "Commande {$commande->numero_commande} créée avec succès !");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $commande = Commande::with(['fournisseur', 'user', 'details.medicament'])
            ->findOrFail($id);
        return view('commandes.show', compact('commande'));
    }

    public function recevoir($id)
    {
        $commande = Commande::with('details.medicament')->findOrFail($id);

        if ($commande->statut === 'recue') {
            return back()->with('error', 'Cette commande a déjà été reçue.');
        }

        DB::beginTransaction();

        try {
            foreach ($commande->details as $detail) {
                $medicament = $detail->medicament;
                $medicament->quantite_stock += $detail->quantite;
                $medicament->save();
            }

            $commande->statut = 'recue';
            $commande->save();

            DB::commit();

            return redirect()->route('commandes.index')
                ->with('success', 'Commande reçue avec succès ! Le stock a été mis à jour.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la réception : ' . $e->getMessage());
        }
    }

    public function annuler($id)
    {
        $commande = Commande::findOrFail($id);

        if ($commande->statut === 'recue') {
            return back()->with('error', 'Impossible d\'annuler une commande déjà reçue.');
        }

        $commande->statut = 'annulee';
        $commande->save();

        return redirect()->route('commandes.index')
            ->with('success', 'Commande annulée.');
    }

    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        if ($commande->statut === 'recue') {
            return back()->with('error', 'Impossible de supprimer une commande reçue.');
        }
        $commande->delete();
        return redirect()->route('commandes.index')
            ->with('success', 'Commande supprimée.');
    }
        public function exportExcel()
        {
            return Excel::download(new CommandesExport, 'commandes.xlsx');
        }
}