@extends('layouts.fournisseur')

@section('page-title', 'Tableau de bord fournisseur')
@section('page-subtitle', 'Bienvenue sur votre espace fournisseur')

@section('content')
<div class="card">
    <h2>Bienvenue, {{ Auth::user()->name }} !</h2>
    <p>Vous avez accès à vos commandes et à votre profil.</p>
</div>
@endsection