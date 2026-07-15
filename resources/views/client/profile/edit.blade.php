@extends('layouts.client')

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

    <form action="{{ route('client.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- ===== PHOTO DE PROFIL ===== -->
        <div class="flex justify-center mb-6">
            <div style="position: relative; display: inline-block; cursor: pointer;" onclick="document.getElementById('photo-upload').click();">
                @if($user->photo)
                    <img src="{{ asset('storage/avatars/'.$user->photo) }}"
                         alt="Photo de profil"
                         style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #3b82f6;">
                @else
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: #3b82f6; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 700; border: 4px solid #3b82f6;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <!-- Icône appareil photo -->
                <div style="position: absolute; bottom: 4px; right: 4px; background: white; border-radius: 50%; padding: 6px; border: 2px solid #f1f5f9; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15);">
                    <i class="fas fa-camera" style="font-size: 16px; color: #3b82f6;"></i>
                </div>
            </div>
        </div>

        <!-- Champ caché pour l'upload de la photo -->
        <input type="file" name="photo" id="photo-upload" accept="image/*" style="display:none;" onchange="this.form.submit();">

        <!-- ===== CHAMPS TEXTE ===== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom *</label>
                <input type="text" name="nom" value="{{ old('nom', $client->nom) }}"
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('nom') border-red-500 @enderror" required>
                @error('nom') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prénom *</label>
                <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}"
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('prenom') border-red-500 @enderror" required>
                @error('prenom') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom complet (affiché)</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('email') border-red-500 @enderror" required>
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Téléphone *</label>
            <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}"
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('telephone') border-red-500 @enderror" required>
            @error('telephone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse</label>
            <textarea name="adresse" rows="2"
                      class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 @error('adresse') border-red-500 @enderror">{{ old('adresse', $client->adresse) }}</textarea>
            @error('adresse') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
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
            <a href="{{ route('client.profile.index') }}" class="btn-outline">Annuler</a>
        </div>
    </form>

    <!-- Formulaire séparé pour l'upload de la photo (il utilise la route profile.photo.update) -->
    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" style="display:none;" id="photoForm">
        @csrf
        <input type="file" name="photo" id="photo-upload-hidden" accept="image/*" onchange="document.getElementById('photoForm').submit();">
    </form>
</div>

@push('scripts')
<script>
    // Pour que le clic sur le cercle déclenche le champ caché
    document.querySelector('[onclick="document.getElementById(\'photo-upload\').click();"]')?.addEventListener('click', function(e) {
        // On déclenche le champ caché qui enverra la photo séparément
        document.getElementById('photo-upload-hidden').click();
    });
</script>
@endpush
@endsection