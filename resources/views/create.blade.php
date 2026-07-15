<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle catégorie</h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                    @csrf
 
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nom *</label>
                        <input type="text" name="nom" value="{{ old('nom') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('nom') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
 
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
 
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('categories.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Annuler</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouveau médicament</h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('medicaments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
 
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom *</label>
                            <input type="text" name="nom" value="{{ old('nom') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('nom') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">DCI</label>
                            <input type="text" name="dci" value="{{ old('dci') }}"
                                   placeholder="Dénomination Commune Internationale"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('dci') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Forme</label>
                            <input type="text" name="forme" value="{{ old('forme') }}"
                                   placeholder="Comprimé, sirop, injectable..."
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('forme') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dosage</label>
                            <input type="text" name="dosage" value="{{ old('dosage') }}"
                                   placeholder="Ex : 500mg"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('dosage') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Laboratoire</label>
                            <input type="text" name="laboratoire" value="{{ old('laboratoire') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('laboratoire') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                            <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">— Aucune —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->nom }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Code-barre</label>
                            <input type="text" name="code_barre" value="{{ old('code_barre') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('code_barre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Seuil d'alerte stock *</label>
                            <input type="number" name="seuil_alerte" value="{{ old('seuil_alerte', 10) }}" min="0"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('seuil_alerte') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prix d'achat (FCFA) *</label>
                            <input type="number" step="0.01" name="prix_achat" value="{{ old('prix_achat') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('prix_achat') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
 
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prix de vente (FCFA) *</label>
                            <input type="number" step="0.01" name="prix_vente" value="{{ old('prix_vente') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('prix_vente') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
 
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Photo</label>
                        <input type="file" name="photo" accept="image/*"
                               class="mt-1 block w-full text-sm">
                        @error('photo') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
 
                    <div class="flex items-center gap-6 pt-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="ordonnance_requise" value="1" @checked(old('ordonnance_requise'))
                                   class="rounded border-gray-300 text-indigo-600">
                            <span class="text-sm text-gray-700">Ordonnance requise</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="actif" value="1" @checked(old('actif', true))
                                   class="rounded border-gray-300 text-indigo-600">
                            <span class="text-sm text-gray-700">Actif</span>
                        </label>
                    </div>
 
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('medicaments.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Annuler</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
 