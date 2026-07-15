@extends('layouts.app')

@section('page-title', 'Modifier un fournisseur')
@section('page-subtitle', 'Mettez à jour les informations')

@section('content')
<div class="flex items-center justify-center min-h-[calc(100vh-200px)]">
    <div class="card w-full max-w-2xl">
        <form action="{{ route('fournisseurs.update', $fournisseur) }}" method="POST">
            @csrf @method('PUT')

            <div><label>Nom *</label><input type="text" name="nom" value="{{ $fournisseur->nom }}" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label>Contact</label><input type="text" name="contact" value="{{ $fournisseur->contact }}"></div>
                <div><label>Téléphone</label><input type="text" name="telephone" value="{{ $fournisseur->telephone }}"></div>
            </div>
            <div><label>Email</label><input type="email" name="email" value="{{ $fournisseur->email }}"></div>
            <div><label>Adresse</label><textarea name="adresse" rows="2">{{ $fournisseur->adresse }}</textarea></div>
            <div><label>Notes</label><textarea name="notes" rows="2">{{ $fournisseur->notes }}</textarea></div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i> Mettre à jour</button>
                <a href="{{ route('fournisseurs.index') }}" class="btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection