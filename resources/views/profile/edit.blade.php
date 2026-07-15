@extends('layouts.app')

@section('page-title', 'Modifier mon profil')
@section('page-subtitle', 'Mettez à jour vos informations personnelles')

@section('content')
<div class="card max-w-2xl mx-auto">
    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- ===== PHOTO DE PROFIL ===== -->
        <div class="flex justify-center mb-6">
            <div style="position: relative; display: inline-block; cursor: pointer;" onclick="document.getElementById('photo-upload-edit').click();">
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/avatars/'.Auth::user()->photo) }}"
                         alt="Photo de profil"
                         style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #3b82f6;">
                @else
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: #3b82f6; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 700; border: 4px solid #3b82f6;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <!-- Icône appareil photo -->
                <div style="position: absolute; bottom: 4px; right: 4px; background: white; border-radius: 50%; padding: 6px; border: 2px solid #f1f5f9; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15);">
                    <i class="fas fa-camera" style="font-size: 16px; color: #3b82f6;"></i>
                </div>
            </div>
        </div>

        <!-- Champ caché pour l'upload de la photo (soumission immédiate) -->
        <input type="file" name="photo" id="photo-upload-edit" accept="image/*" style="display:none;" onchange="this.form.submit();">

        <!-- ===== CHAMPS TEXTE ===== -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom complet *</label>
            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('name') border-red-500 @enderror" required>
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email *</label>
            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('email') border-red-500 @enderror" required>
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Téléphone</label>
            <input type="text" name="telephone" value="{{ old('telephone', Auth::user()->telephone ?? '') }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('telephone') border-red-500 @enderror">
            @error('telephone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <hr class="my-6 border-gray-200 dark:border-gray-700">

        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Changer le mot de passe</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Laissez vide pour ne pas modifier.</p>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laissez vide"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('password') border-red-500 @enderror">
            @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirmer</label>
            <input type="password" name="password_confirmation" placeholder="Confirmez"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i> Mettre à jour
            </button>
            <a href="{{ route('profile.index') }}" class="btn-outline">Annuler</a>
        </div>
    </form>
</div>
@endsection