<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\Client;
use App\Models\Vente;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // ← IMPORTANT

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques
        $totalMedicaments = Medicament::count();
        $totalClients = Client::count();
        $totalVentes = Vente::count();
        $stockFaible = Medicament::where('quantite_stock', '<=', 10)->count();
        $perimes = Medicament::where('date_peremption', '<', now())->count();

        $ventesAujourdhui = Vente::whereDate('date_vente', today())->sum('total_ttc');

        // Top 5 médicaments
        $topMedicaments = DB::table('vente_details')
            ->join('medicaments', 'vente_details.medicament_id', '=', 'medicaments.id')
            ->select('medicaments.nom', DB::raw('SUM(vente_details.quantite) as total_vendu'))
            ->groupBy('vente_details.medicament_id', 'medicaments.nom')
            ->orderBy('total_vendu', 'desc')
            ->limit(5)
            ->get();

        // Ventes des 7 derniers jours (graphique)
        $ventes7Jours = Vente::select(DB::raw('DATE(date_vente) as date'), DB::raw('SUM(total_ttc) as total'))
            ->whereDate('date_vente', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ✅ CORRECTION ICI : conversion de la chaîne en objet Carbon
        $dates = $ventes7Jours->pluck('date')->map(function($d) {
            return Carbon::parse($d)->format('d/m');
        });
        $totaux = $ventes7Jours->pluck('total');

        // Alertes
        $alertes = Medicament::where('quantite_stock', '<=', 10)
            ->orWhere('date_peremption', '<', now())
            ->limit(5)
            ->get();

        // Dernières ventes
        $recentVentes = Vente::with('client')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Marge brute
        $margeBrute = DB::table('vente_details')
            ->join('medicaments', 'vente_details.medicament_id', '=', 'medicaments.id')
            ->select(DB::raw('SUM((medicaments.prix_vente - medicaments.prix_achat) * vente_details.quantite) as marge'))
            ->value('marge') ?? 0;

        $caTotal = Vente::sum('total_ttc');

        // Ventes par mois
        $ventesParMois = DB::table('ventes')
            ->select(
                DB::raw('MONTH(date_vente) as mois'),
                DB::raw('YEAR(date_vente) as annee'),
                DB::raw('SUM(total_ttc) as total')
            )
            ->where('date_vente', '>=', now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        $moisLabels = $ventesParMois->map(function($item) {
            return date('M Y', mktime(0, 0, 0, $item->mois, 1, $item->annee));
        });
        $moisTotaux = $ventesParMois->pluck('total');

        // Répartition par catégorie
        $categories = Medicament::select('categorie', DB::raw('count(*) as total'))
            ->groupBy('categorie')
            ->get();

        $categorieLabels = $categories->pluck('categorie');
        $categorieCounts = $categories->pluck('total');

        return view('dashboard', compact(
            'totalMedicaments',
            'totalClients',
            'totalVentes',
            'stockFaible',
            'perimes',
            'ventesAujourdhui',
            'topMedicaments',
            'dates',
            'totaux',
            'alertes',
            'recentVentes',
            'margeBrute',
            'caTotal',
            'moisLabels',
            'moisTotaux',
            'categorieLabels',
            'categorieCounts'
        ));
    }
}