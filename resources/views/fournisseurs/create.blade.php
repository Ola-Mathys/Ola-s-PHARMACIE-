@extends('layouts.app')

@section('page-title', 'Ajouter un fournisseur')
@section('page-subtitle', 'Remplissez les informations')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-2xl">
        <form action="{{ route('fournisseurs.store') }}" method="POST">
            @csrf

            <div><label>Nom *</label><input type="text" name="nom" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label>Contact</label><input type="text" name="contact"></div>
                <div><label>Téléphone</label><input type="text" name="telephone"></div>
            </div>
            <div><label>Email</label><input type="email" name="email"></div>
            <div><label>Adresse</label><textarea name="adresse" rows="2"></textarea></div>
            <div><label>Notes</label><textarea name="notes" rows="2"></textarea></div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="btn-success"><i class="fas fa-save mr-2"></i> Enregistrer</button>
                <a href="{{ route('fournisseurs.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection