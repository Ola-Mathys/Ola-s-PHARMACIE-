@extends('layouts.app')

@section('page-title', 'Détail du client')
@section('page-subtitle', 'Informations complètes')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-2xl">
        <div class="flex items-center justify-between border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">{{ $client->nom_complet }}</h2>
            <div>
                @if($client->est_fidele)
                    <span class="badge badge-success"><i class="fas fa-star"></i> Fidèle</span>
                @else
                    <span class="badge badge-warning">Non fidèle</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nom complet</dt>
                <dd class="text-gray-800">{{ $client->nom_complet }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="text-gray-800">{{ $client->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                <dd class="text-gray-800">{{ $client->telephone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                <dd class="text-gray-800">{{ $client->adresse ?? 'Non renseignée' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date de naissance</dt>
                <dd class="text-gray-800">{{ $client->date_naissance ? $client->date_naissance->format('d/m/Y') : 'Non renseignée' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Points de fidélité</dt>
                <dd class="text-gray-800 font-bold">{{ $client->points_fidelite }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Membre depuis</dt>
                <dd class="text-gray-800">{{ $client->created_at->format('d/m/Y H:i') }}</dd>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('clients.edit', $client) }}" class="btn-primary">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
            <a href="{{ route('clients.index') }}" class="btn-outline">
                <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
        </div>
    </div>
</div>
@endsection