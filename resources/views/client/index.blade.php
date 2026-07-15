@extends('layouts.client')

@section('page-title', 'Mon profil')
@section('page-subtitle', 'Vos informations personnelles')

@section('content')
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</h2>
    <p class="text-gray-600 dark:text-gray-400">{{ $user->email }}</p>
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><strong>Nom :</strong> {{ $client->nom }}</div>
        <div><strong>Prénom :</strong> {{ $client->prenom }}</div>
        <div><strong>Téléphone :</strong> {{ $client->telephone }}</div>
        <div><strong>Adresse :</strong> {{ $client->adresse ?? 'Non renseignée' }}</div>
    </div>
    <div class="mt-6">
        <a href="{{ route('client.profile.edit') }}" class="btn-primary">Modifier mon profil</a>
    </div>
</div>
@endsection