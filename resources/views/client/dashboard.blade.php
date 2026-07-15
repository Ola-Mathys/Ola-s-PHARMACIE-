@extends('layouts.client')

@section('page-title', 'Tableau de bord client')
@section('page-subtitle', 'Bienvenue sur votre espace client')

@section('content')
<div class="card">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Bienvenue, {{ Auth::user()->name }} !
    </h2>
    <p class="text-gray-600 dark:text-gray-400">
        Vous êtes connecté en tant que <strong>client</strong>.
    </p>
    <p class="text-gray-600 dark:text-gray-400 mt-2">
        Ici vous pourrez consulter vos commandes, vos factures et gérer votre profil.
    </p>
</div>
@endsection