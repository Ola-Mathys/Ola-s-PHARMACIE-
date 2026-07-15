<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Client;
use App\Models\Medicament;
use App\Models\VenteDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\VentesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\FactureMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class VenteController extends Controller
{
    public function index()
    {
        $ventes = Vente::with(['client', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('ventes.index', compact('ventes'));
    }

    public function create()
    {
        $clients = Client::all();
        $medicaments = Medicament::where('quantite_stock', '>', 0)
            ->where('date_peremption', '>', now())
            ->orderBy('nom')
            ->get();
        return view('ventes.create', compact('clients', 'medicaments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'mode_paiement' => 'required|in:especes,carte,mobile_money,cheque',
            'items' => 'required|array|min:1',
            'items.*.medicament_id' => 'required|exists:medicaments,id',
            'items.*.quantite' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $total_ht = 0;
            $items = [];

            foreach ($request->items as $item) {
                $medicament = Medicament::findOrFail($item['medicament_id']);

                if ($medicament->quantite_stock < $item['quantite']) {
                    throw new \Exception("Stock insuffisant pour {$medicament->nom}");
                }

                $total = $medicament->prix_vente * $item['quantite'];
                $total_ht += $total;

                $items[] = [
                    'medicament_id' => $medicament->id,
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $medicament->prix_vente,
                    'total' => $total
                ];

                $medicament->quantite_stock -= $item['quantite'];
                $medicament->save();
            }

            $tva = $total_ht * 0.18;
            $total_ttc = $total_ht + $tva;

            $vente = Vente::create([
                'numero_facture' => 'FACT-' . date('Ymd') . '-' . str_pad(Vente::count() + 1, 4, '0', STR_PAD_LEFT),
                'client_id' => $request->client_id,
                'date_vente' => now(),
                'total_ht' => $total_ht,
                'tva' => $tva,
                'total_ttc' => $total_ttc,
                'mode_paiement' => $request->mode_paiement,
                'commentaire' => $request->commentaire,
                'user_id' => auth()->id()
            ]);

            foreach ($items as $item) {
                $item['vente_id'] = $vente->id;
                VenteDetail::create($item);
            }

            DB::commit();

            return redirect()->route('ventes.index')
                ->with('success', "Vente {$vente->numero_facture} enregistrée avec succès !");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $vente = Vente::with(['client', 'user', 'details.medicament'])
            ->findOrFail($id);
        return view('ventes.show', compact('vente'));
    }

    public function destroy($id)
    {
        $vente = Vente::findOrFail($id);
        $vente->delete();
        return redirect()->route('ventes.index')
            ->with('success', 'Vente supprimée avec succès !');
    }

    public function exportExcel()
    {
        return Excel::download(new VentesExport, 'ventes.xlsx');
    }

    public function generatePdf($id)
    {
        $vente = Vente::with(['client', 'user', 'details.medicament'])->findOrFail($id);
        $pdf = Pdf::loadView('ventes.pdf', compact('vente'));

        // Options supplémentaires (si besoin)
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        return $pdf->download('facture-'.$vente->numero_facture.'.pdf');
    }

    /**
     * Envoyer la facture par email au client ou à l'utilisateur connecté
     */
    public function sendFactureByEmail($id)
    {
        $vente = Vente::with(['client', 'user'])->findOrFail($id);

        // 1. Essayer d'utiliser l'email du client
        $email = null;
        if ($vente->client && filter_var($vente->client->email, FILTER_VALIDATE_EMAIL)) {
            $email = $vente->client->email;
        }
        // 2. Sinon, utiliser l'email de l'utilisateur connecté
        elseif (auth()->check() && filter_var(auth()->user()->email, FILTER_VALIDATE_EMAIL)) {
            $email = auth()->user()->email;
        }
        // 3. Sinon, email de secours (admin)
        else {
            $email = config('mail.from.address');
        }

        // Vérification finale
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::error('Email invalide pour l\'envoi de la facture : ' . $email);
            return back()->with('error', 'Impossible d\'envoyer la facture : adresse email invalide.');
        }

        try {
            // Générer le PDF (optionnel si vous voulez le joindre)
            $pdf = Pdf::loadView('ventes.pdf', compact('vente'));

            // Envoyer l'email avec la facture en pièce jointe (à adapter selon votre Mailable)
            Mail::to($email)->send(new FactureMail($vente));

            return back()->with('success', 'Facture envoyée par email à ' . $email);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de la facture : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi : ' . $e->getMessage());
        }
    }
}