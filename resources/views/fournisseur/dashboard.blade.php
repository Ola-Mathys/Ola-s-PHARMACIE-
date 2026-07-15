@extends('layouts.fournisseur')

@section('page-title', 'Tableau de bord fournisseur')
@section('page-subtitle', 'Vue d\'ensemble de vos commandes')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="stat-card blue">
        <div class="flex items-center justify-between">
            <div>
                <div class="number">{{ $commandesRecues }}</div>
                <div class="label">Commandes reçues</div>
            </div>
            <div class="icon bg-blue-100 text-blue-600">
                <i class="fas fa-inbox text-xl"></i>
            </div>
        </div>
    </div>
    <div class="stat-card yellow">
        <div class="flex items-center justify-between">
            <div>
                <div class="number">{{ $commandesEnAttente }}</div>
                <div class="label">En attente</div>
            </div>
            <div class="icon bg-yellow-100 text-yellow-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
        </div>
    </div>
    <div class="stat-card green">
        <div class="flex items-center justify-between">
            <div>
                <div class="number">{{ $commandesLivrees }}</div>
                <div class="label">Livrées</div>
            </div>
            <div class="icon bg-green-100 text-green-600">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Dernières commandes</h3>
    @php
        $lastCommandes = App\Models\Commande::where('fournisseur_id', Auth::user()->fournisseur->id)
                                            ->orderBy('created_at', 'desc')
                                            ->limit(5)
                                            ->get();
    @endphp
    @forelse($lastCommandes as $cmd)
        <div class="flex items-center justify-between py-2 border-b dark:border-gray-700">
            <div>
                <p class="font-medium text-gray-800 dark:text-gray-200">{{ $cmd->numero_commande }}</p>
                <p class="text-sm text-gray-500">{{ $cmd->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <span class="badge 
                {{ $cmd->statut == 'recue' ? 'badge-success' : '' }}
                {{ $cmd->statut == 'en_attente' ? 'badge-warning' : '' }}
                {{ $cmd->statut == 'annulee' ? 'badge-danger' : '' }}">
                {{ ucfirst($cmd->statut) }}
            </span>
        </div>
    @empty
        <p class="text-gray-500 text-center py-4">Aucune commande pour le moment.</p>
    @endforelse
</div>
@endsection