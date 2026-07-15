@extends('layouts.client')

@section('page-title', 'Modifier mon profil')
@section('page-subtitle', 'Mettez à jour vos informations')

@section('content')
<div class="card max-w-2xl mx-auto">
    <form action="{{ route('client.profile.update') }}" method="POST">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom *</label>
                <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prénom *</label>
                <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom complet (affiché)</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 border rounded-xl">
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 border rounded-xl" required>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Téléphone *</label>
            <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}" class="w-full px-4 py-2 border rounded-xl" required>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse</label>
            <textarea name="adresse" rows="2" class="w-full px-4 py-2 border rounded-xl">{{ old('adresse', $client->adresse) }}</textarea>
        </div>

        <hr class="my-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Changer le mot de passe</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Laissez vide pour ne pas modifier.</p>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laissez vide" class="w-full px-4 py-2 border rounded-xl">
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirmer</label>
            <input type="password" name="password_confirmation" placeholder="Confirmez" class="w-full px-4 py-2 border rounded-xl">
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i> Mettre à jour</button>
            <a href="{{ route('client.profile') }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection