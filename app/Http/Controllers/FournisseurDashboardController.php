<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Support\Facades\Auth;

class FournisseurDashboardController extends Controller
{
    public function index()
    {
        $fournisseur = Auth::user()->fournisseur; // relation définie dans User
        $commandesRecues = Commande::where('fournisseur_id', $fournisseur->id)
                                   ->count();
        $commandesEnAttente = Commande::where('fournisseur_id', $fournisseur->id)
                                      ->where('statut', 'en_attente')
                                      ->count();
        $commandesLivrees = Commande::where('fournisseur_id', $fournisseur->id)
                                    ->where('statut', 'recue')
                                    ->count();

        return view('fournisseur.dashboard', compact(
            'commandesRecues',
            'commandesEnAttente',
            'commandesLivrees'
        ));
    }
}