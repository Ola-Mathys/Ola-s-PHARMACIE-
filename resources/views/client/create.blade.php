@extends('layouts.app')

@section('page-title', 'Ajouter un client')
@section('page-subtitle', 'Remplissez les informations')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-2xl">
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div><label>Nom *</label><input type="text" name="nom" required></div>
                <div><label>Prénom *</label><input type="text" name="prenom" required></div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div><label>Email *</label><input type="email" name="email" required></div>
                <div><label>Téléphone *</label><input type="text" name="telephone" required></div>
            </div>

            <div><label>Adresse</label><textarea name="adresse" rows="2"></textarea></div>

            <div class="grid grid-cols-2 gap-4">
                <div><label>Date de naissance</label><input type="date" name="date_naissance"></div>
                <div>
                    <label>Client fidèle</label>
                    <select name="est_fidele">
                        <option value="0">Non</option>
                        <option value="1">Oui</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="btn-success"><i class="fas fa-save mr-2"></i> Enregistrer</button>
                <a href="{{ route('clients.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection