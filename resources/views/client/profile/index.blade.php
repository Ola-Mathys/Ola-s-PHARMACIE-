@extends('layouts.client')

@section('page-title', 'Mon profil')
@section('page-subtitle', 'Vos informations personnelles')

@section('content')
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</h2>
    <p class="text-gray-600 dark:text-gray-400">{{ $user->email }}</p>
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Nom :</strong>
            <span class="text-gray-800 dark:text-gray-200">{{ $client->nom }}</span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Prénom :</strong>
            <span class="text-gray-800 dark:text-gray-200">{{ $client->prenom }}</span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Téléphone :</strong>
            <span class="text-gray-800 dark:text-gray-200">{{ $client->telephone }}</span>
        </div>
        <div>
            <strong class="text-gray-700 dark:text-gray-300">Adresse :</strong>
            <span class="text-gray-800 dark:text-gray-200">{{ $client->adresse ?? 'Non renseignée' }}</span>
        </div>
    </div>
    <div class="mt-6">
        <a href="{{ route('client.profile.edit') }}" class="btn-primary">
            <i class="fas fa-edit mr-2"></i> Modifier mon profil
        </a>
    </div>
</div>
@endsection