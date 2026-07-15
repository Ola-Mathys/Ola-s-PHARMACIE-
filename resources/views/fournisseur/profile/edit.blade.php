@extends('layouts.fournisseur')

@section('page-title', 'Modifier mon profil')
@section('page-subtitle', 'Mettez à jour vos informations')

@section('content')
<div class="card max-w-2xl mx-auto">
    <form action="{{ route('fournisseur.profile.update') }}" method="POST">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label>Nom *</label>
                <input type="text" name="nom" value="{{ old('nom', $fournisseur->nom) }}" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
            <div>
                <label>Contact</label>
                <input type="text" name="contact" value="{{ old('contact', $fournisseur->contact) }}" class="w-full px-4 py-2 border rounded-xl">
            </div>
        </div>
        <div class="mt-4">
            <label>Nom complet (affiché)</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 border rounded-xl">
        </div>
        <div class="mt-4">
            <label>Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 border rounded-xl" required>
        </div>
        <div class="mt-4">
            <label>Téléphone *</label>
            <input type="text" name="telephone" value="{{ old('telephone', $fournisseur->telephone) }}" class="w-full px-4 py-2 border rounded-xl" required>
        </div>
        <div class="mt-4">
            <label>Adresse</label>
            <textarea name="adresse" rows="2" class="w-full px-4 py-2 border rounded-xl">{{ old('adresse', $fournisseur->adresse) }}</textarea>
        </div>

        <hr class="my-6">
        <h3>Changer le mot de passe</h3>
        <p class="text-sm text-gray-500">Laissez vide pour ne pas modifier.</p>
        <div class="mt-4">
            <label>Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laissez vide" class="w-full px-4 py-2 border rounded-xl">
        </div>
        <div class="mt-4">
            <label>Confirmer</label>
            <input type="password" name="password_confirmation" placeholder="Confirmez" class="w-full px-4 py-2 border rounded-xl">
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i> Mettre à jour</button>
            <a href="{{ route('fournisseur.profile.index') }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection